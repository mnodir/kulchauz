(function () {
    var cfg = window.KULCHA_CHECKOUT || {};
    var modal = document.getElementById("orderModal");
    var checkoutBtn = document.getElementById("checkoutBtn");
    if (!modal || !checkoutBtn) {
        return;
    }

    var formView = document.getElementById("orderFormView");
    var doneView = document.getElementById("orderDoneView");
    var nameInput = document.getElementById("ofName");
    var phoneInput = document.getElementById("ofPhone");
    var addrInput = document.getElementById("ofAddr");
    var addrWrap = document.getElementById("ofAddrWrap");
    var noteInput = document.getElementById("ofNote");
    var summary = document.getElementById("ofSummary");
    var totalEl = document.getElementById("ofTotal");
    var submitBtn = document.getElementById("ofSubmit");
    var deliveryMode = "delivery";
    var payMode = "cash";
    var latitude = null;
    var longitude = null;
    var mapState = { map: null, lat: null, lng: null, addr: "", req: 0, pick: null };
    var leafletPromise = null;
    window.__kulchaPickupBranch = "oratepalik";
    window.__kulchaTimingMode = "now";

    function money(value) {
        return new Intl.NumberFormat("uz-UZ").format(Math.round(value)) + " so'm";
    }

    function toast(message) {
        var box = document.getElementById("toasts");
        if (!box) {
            return;
        }
        box.innerHTML = "";
        var el = document.createElement("div");
        el.className = "toast";
        el.textContent = message;
        box.appendChild(el);
        window.setTimeout(function () {
            el.classList.add("out");
        }, 1700);
    }

    function readCart() {
        try {
            var items = JSON.parse(localStorage.getItem("kulcha-cart") || "[]");
            return Array.isArray(items) ? items : [];
        } catch (e) {
            return [];
        }
    }

    function productById(id) {
        var list = window.ALL_PRODUCTS || [];
        for (var i = 0; i < list.length; i++) {
            if (Number(list[i].id) === Number(id)) {
                return list[i];
            }
        }
        return null;
    }

    function onSale(product) {
        var now = new Date();
        var minutes = (now.getUTCHours() * 60 + now.getUTCMinutes() + 5 * 60) % 1440;
        return minutes >= 18 * 60 && minutes < 24 * 60 && Number(product.promo_price) > 0 && Number(product.promo_price) < Number(product.price);
    }

    function priceOf(product) {
        return onSale(product) ? Number(product.promo_price) : Number(product.price);
    }

    function cartLines() {
        return readCart().map(function (item) {
            var product = productById(item.id);
            if (!product) {
                return null;
            }
            return {
                product: product,
                quantity: Number(item.quantity) || 0,
                price: priceOf(product)
            };
        }).filter(function (line) {
            return line && line.quantity > 0;
        });
    }

    function subtotal() {
        return cartLines().reduce(function (sum, line) {
            return sum + line.price * line.quantity;
        }, 0);
    }

    function deliveryCost(sum) {
        if (deliveryMode === "pickup") {
            return 0;
        }
        return sum >= Number(cfg.freeDeliveryFrom || 0) ? 0 : Number(cfg.deliveryFee || 0);
    }

    function renderSummary() {
        var lines = cartLines();
        var sum = subtotal();
        var fee = deliveryCost(sum);
        var discount = window.kulchaDiscount ? window.kulchaDiscount.render(sum, money, renderSummary) : { html: "", total: 0 };
        if (summary) {
            summary.innerHTML = lines.map(function (line) {
                return '<div class="of-line"><span>' + line.product.name + " × " + line.quantity + "</span><b>" + money(line.price * line.quantity) + "</b></div>";
            }).join("") + discount.html + (fee > 0 ? '<div class="of-line"><span>Yetkazib berish</span><b>' + money(fee) + "</b></div>" : "");
        }
        if (totalEl) {
            totalEl.textContent = money(sum - discount.total + fee);
        }
    }

    function returnHere() {
        return encodeURIComponent(window.location.pathname + window.location.search + window.location.hash);
    }

    function redirectToLogin() {
        toast("Buyurtma berish uchun hisobingizga kiring");
        window.location.href = cfg.loginUrl + "?checkout=1&return_to=" + returnHere();
    }

    function openModal() {
        if (!cartLines().length) {
            toast("Savatingiz bo'sh");
            return;
        }
        if (!cfg.auth) {
            redirectToLogin();
            return;
        }
        if (subtotal() < Number(cfg.minOrder || 0)) {
            toast("Minimal buyurtma: " + money(cfg.minOrder));
            return;
        }
        formView.hidden = false;
        doneView.hidden = true;
        renderSummary();
        modal.classList.add("open");
        modal.setAttribute("aria-hidden", "false");
        document.body.style.overflow = "hidden";
        if (window.kulchaAddresses && deliveryMode === "delivery") {
            window.kulchaAddresses.opened();
        }
    }

    function closeModal() {
        modal.classList.remove("open");
        modal.setAttribute("aria-hidden", "true");
        document.body.style.overflow = "";
    }

    function shortAddress(data) {
        var address = (data && data.address) || {};
        var parts = [address.city || address.town || address.village || "", address.suburb || address.neighbourhood || "", address.road || "", address.house_number || ""].filter(Boolean);
        return parts.length ? parts.join(", ") : String((data && data.display_name) || "").split(",").slice(0, 3).join(", ");
    }

    function loadLeaflet() {
        if (window.L) {
            return Promise.resolve();
        }
        if (leafletPromise) {
            return leafletPromise;
        }
        leafletPromise = new Promise(function (resolve, reject) {
            if (!document.getElementById("leaflet-css")) {
                var css = document.createElement("link");
                css.id = "leaflet-css";
                css.rel = "stylesheet";
                css.href = "https://unpkg.com/leaflet@1.9.4/dist/leaflet.css";
                document.head.appendChild(css);
            }
            var script = document.createElement("script");
            script.src = "https://unpkg.com/leaflet@1.9.4/dist/leaflet.js";
            script.onload = function () { resolve(); };
            script.onerror = function () { reject(new Error("Leaflet yuklanmadi")); };
            document.head.appendChild(script);
        });
        return leafletPromise;
    }

    function applyPoint(lat, lng, address) {
        latitude = lat;
        longitude = lng;
        addrInput.value = address || (lat + ", " + lng);
        addrWrap.classList.remove("of-invalid");
        var link = document.getElementById("ofMapLink");
        if (link) {
            link.href = "https://www.google.com/maps?q=" + lat + "," + lng;
            link.hidden = false;
        }
        var status = document.getElementById("ofLocationStatus");
        if (status) {
            status.textContent = "Manzil tanlandi. Kerak bo'lsa uy/xonadon raqamini qo'shing.";
        }
        if (window.kulchaAddresses) {
            window.kulchaAddresses.clear();
        }
    }

    function ensurePin() {
        var wrap = document.getElementById("kmapMap");
        if (!wrap || wrap.querySelector(".kmap-center-pin")) {
            return;
        }
        var dot = document.createElement("div");
        dot.className = "kmap-center-dot";
        var pin = document.createElement("div");
        pin.className = "kmap-center-pin";
        pin.innerHTML = '<svg width="36" height="44" viewBox="0 0 36 44" fill="none"><path d="M18 2C9.7 2 3 8.7 3 17c0 11.2 15 25 15 25s15-13.8 15-25C33 8.7 26.3 2 18 2Z" fill="#8E1B12" stroke="#FFF9F0" stroke-width="2.5"/><circle cx="18" cy="17" r="5.5" fill="#E7B15A"/></svg>';
        wrap.appendChild(dot);
        wrap.appendChild(pin);
    }

    function reverse(lat, lng) {
        var id = ++mapState.req;
        var addrEl = document.getElementById("kmapAddr");
        var confirmBtn = document.getElementById("kmapConfirm");
        addrEl.textContent = "Manzil aniqlanmoqda...";
        confirmBtn.disabled = true;
        fetch("https://nominatim.openstreetmap.org/reverse?format=jsonv2&addressdetails=1&zoom=18&accept-language=uz&lat=" + lat + "&lon=" + lng, { headers: { Accept: "application/json" } })
            .then(function (res) { return res.json(); })
            .then(function (data) {
                if (id !== mapState.req) {
                    return;
                }
                mapState.addr = shortAddress(data) || (lat.toFixed(5) + ", " + lng.toFixed(5));
                addrEl.textContent = mapState.addr;
                confirmBtn.disabled = false;
            })
            .catch(function () {
                if (id !== mapState.req) {
                    return;
                }
                mapState.addr = lat.toFixed(5) + ", " + lng.toFixed(5);
                addrEl.textContent = mapState.addr;
                confirmBtn.disabled = false;
            });
    }

    function openMap() {
        loadLeaflet().then(function () {
            var modalEl = document.getElementById("kmapModal");
            modalEl.classList.add("open");
            modalEl.setAttribute("aria-hidden", "false");
            ensurePin();
            if (!mapState.map) {
                mapState.map = L.map("kmapMap", { dragging: true, touchZoom: true });
                L.tileLayer("https://tile.openstreetmap.org/{z}/{x}/{y}.png", { maxZoom: 19, attribution: "&copy; OpenStreetMap" }).addTo(mapState.map);
                mapState.map.on("moveend", function () {
                    var center = mapState.map.getCenter();
                    mapState.lat = center.lat;
                    mapState.lng = center.lng;
                    reverse(center.lat, center.lng);
                });
            }
            window.setTimeout(function () {
                mapState.map.invalidateSize();
                var startLat = latitude || 40.14001;
                var startLng = longitude || 67.83093;
                mapState.map.setView([startLat, startLng], 16);
            }, 60);
        }).catch(function () {
            toast("Xarita yuklanmadi");
        });
    }

    function closeMap() {
        var modalEl = document.getElementById("kmapModal");
        modalEl.classList.remove("open");
        modalEl.setAttribute("aria-hidden", "true");
    }

    checkoutBtn.addEventListener("click", openModal);
    document.getElementById("orderClose").addEventListener("click", closeModal);
    document.getElementById("ofDone").addEventListener("click", closeModal);
    document.getElementById("ofAgain").addEventListener("click", function () {
        window.location.href = "/mahsulotlar";
    });
    modal.addEventListener("click", function (event) {
        if (event.target === modal) {
            closeModal();
        }
    });

    document.querySelectorAll("[data-delivery]").forEach(function (btn) {
        btn.addEventListener("click", function () {
            deliveryMode = btn.getAttribute("data-delivery") || "delivery";
            document.querySelectorAll("[data-delivery]").forEach(function (item) {
                item.classList.toggle("active", item === btn);
            });
            addrWrap.hidden = deliveryMode !== "delivery";
            document.getElementById("ofBranchWrap").hidden = deliveryMode !== "pickup";
            renderSummary();
        });
    });
    document.querySelectorAll("[data-branch]").forEach(function (btn) {
        btn.addEventListener("click", function () {
            window.__kulchaPickupBranch = btn.getAttribute("data-branch") || "oratepalik";
            document.querySelectorAll("[data-branch]").forEach(function (item) {
                item.classList.toggle("active", item === btn);
            });
        });
    });
    document.querySelectorAll("[data-pay]").forEach(function (btn) {
        btn.addEventListener("click", function () {
            payMode = btn.getAttribute("data-pay") || "cash";
            document.querySelectorAll("[data-pay]").forEach(function (item) {
                item.classList.toggle("active", item === btn);
            });
        });
    });
    document.querySelectorAll("[data-timing]").forEach(function (btn) {
        btn.addEventListener("click", function () {
            window.__kulchaTimingMode = btn.getAttribute("data-timing") || "now";
            document.querySelectorAll("[data-timing]").forEach(function (item) {
                item.classList.toggle("active", item === btn);
            });
            document.getElementById("ofPreorderWrap").hidden = window.__kulchaTimingMode !== "preorder";
        });
    });

    document.getElementById("ofPickMap").addEventListener("click", openMap);
    document.getElementById("kmapClose").addEventListener("click", closeMap);
    document.getElementById("kmapCancel").addEventListener("click", closeMap);
    document.getElementById("kmapConfirm").addEventListener("click", function () {
        if (mapState.lat == null) {
            return;
        }
        applyPoint(mapState.lat, mapState.lng, mapState.addr);
        closeMap();
    });
    document.getElementById("kmapSearchBtn").addEventListener("click", function () {
        var query = document.getElementById("kmapSearchInput").value.trim();
        var results = document.getElementById("kmapResults");
        if (query.length < 3) {
            toast("Kamida 3 ta harf kiriting");
            return;
        }
        results.hidden = false;
        results.textContent = "Qidirilmoqda...";
        fetch("https://nominatim.openstreetmap.org/search?format=jsonv2&limit=6&addressdetails=1&accept-language=uz&countrycodes=uz&q=" + encodeURIComponent(query))
            .then(function (res) { return res.json(); })
            .then(function (rows) {
                results.innerHTML = "";
                (rows || []).forEach(function (row) {
                    var button = document.createElement("button");
                    button.type = "button";
                    button.className = "kmap-result";
                    button.textContent = row.display_name;
                    button.addEventListener("click", function () {
                        results.hidden = true;
                        mapState.map.setView([Number(row.lat), Number(row.lon)], 17);
                    });
                    results.appendChild(button);
                });
            });
    });
    document.getElementById("kmapGps").addEventListener("click", function () {
        if (!navigator.geolocation || !mapState.map) {
            return;
        }
        navigator.geolocation.getCurrentPosition(function (pos) {
            mapState.map.setView([pos.coords.latitude, pos.coords.longitude], 17);
        });
    });
    document.getElementById("ofGetLocation").addEventListener("click", function () {
        if (!navigator.geolocation) {
            toast("Brauzeringiz joylashuvni aniqlashni qo'llab-quvvatlamaydi");
            return;
        }
        navigator.geolocation.getCurrentPosition(function (pos) {
            var lat = Number(pos.coords.latitude.toFixed(7));
            var lng = Number(pos.coords.longitude.toFixed(7));
            fetch("https://nominatim.openstreetmap.org/reverse?format=jsonv2&lat=" + lat + "&lon=" + lng + "&accept-language=uz")
                .then(function (res) { return res.json(); })
                .then(function (data) { applyPoint(lat, lng, shortAddress(data)); })
                .catch(function () { applyPoint(lat, lng, lat + ", " + lng); });
        }, function () {
            toast("Joylashuvni aniqlab bo'lmadi");
        }, { enableHighAccuracy: true, timeout: 15000 });
    });

    if (window.kulchaAddresses) {
        window.kulchaAddresses.connect({
            read: function () {
                return latitude !== null && longitude !== null && addrInput.value.trim().length >= 4
                    ? { address: addrInput.value.trim(), latitude: latitude, longitude: longitude }
                    : null;
            },
            apply: function (point) {
                applyPoint(point.latitude, point.longitude, point.address);
            },
            reset: function () {
                latitude = longitude = null;
                addrInput.value = "";
            }
        });
    }

    window.__kulchaScheduledAt = function () {
        if (window.__kulchaTimingMode !== "preorder") {
            return null;
        }
        var date = (document.getElementById("ofPreDate").value || "").trim();
        var time = (document.getElementById("ofPreTime").value || "18:00").trim();
        return date ? date + " " + time : null;
    };

    submitBtn.addEventListener("click", function () {
        if (submitBtn.disabled) {
            return;
        }
        var name = nameInput.value.trim();
        var phone = phoneInput.value.trim();
        var address = addrInput.value.trim();
        document.querySelectorAll("#orderFormView .of-invalid").forEach(function (box) {
            box.classList.remove("of-invalid");
        });
        var missing = [];
        if (name.length < 2) {
            missing.push(nameInput.closest(".of-field"));
        }
        if (phone.replace(/\D/g, "").length < 9) {
            missing.push(phoneInput.closest(".of-field"));
        }
        if (deliveryMode === "delivery" && (latitude === null || longitude === null || address.length < 4)) {
            missing.push(addrWrap);
        }
        if (missing.length) {
            missing.forEach(function (box) { box.classList.add("of-invalid"); });
            toast("Mana shu joyni to'ldirmadingiz");
            return;
        }
        var lines = cartLines();
        if (!lines.length) {
            toast("Savatingiz bo'sh");
            return;
        }
        var csrf = document.querySelector('meta[name="csrf-token"]');
        submitBtn.disabled = true;
        submitBtn.textContent = "Yuborilmoqda...";
        fetch("/orders", {
            method: "POST",
            headers: {
                "Content-Type": "application/json",
                Accept: "application/json",
                "X-CSRF-TOKEN": csrf ? csrf.content : ""
            },
            body: JSON.stringify({
                customer_name: name,
                customer_phone: phone,
                address: deliveryMode === "delivery" ? address : null,
                latitude: deliveryMode === "delivery" ? latitude : null,
                longitude: deliveryMode === "delivery" ? longitude : null,
                note: noteInput.value.trim(),
                scheduled_at: window.__kulchaScheduledAt(),
                delivery_type: deliveryMode,
                pickup_branch: deliveryMode === "pickup" ? window.__kulchaPickupBranch : null,
                payment_method: payMode,
                promo_code: window.kulchaDiscount ? window.kulchaDiscount.payload().promo_code : null,
                use_bonus: window.kulchaDiscount ? window.kulchaDiscount.payload().use_bonus : false,
                website: (document.getElementById("ofWebsite") || {}).value || "",
                items: lines.map(function (line) {
                    return {
                        name: line.product.name,
                        price: line.price,
                        quantity: line.quantity,
                        product_id: line.product.id,
                        set_id: null
                    };
                })
            })
        }).then(function (response) {
            return response.json().catch(function () { return {}; }).then(function (result) {
                if (response.status === 401 && result.auth_required) {
                    redirectToLogin();
                    return;
                }
                if (!response.ok || !result.success || !result.order_number) {
                    var first = result.errors ? Object.values(result.errors).flat()[0] : null;
                    throw new Error(first || result.message || "Buyurtma yuborilmadi");
                }
                document.getElementById("ofCode").textContent = result.order_number;
                document.getElementById("ofTrackLink").href = "/buyurtma-holati?code=" + encodeURIComponent(result.order_number);
                document.getElementById("ofTelegramLink").href = "/buyurtma-bot?code=" + encodeURIComponent(result.order_number);
                formView.hidden = true;
                doneView.hidden = false;
                localStorage.setItem("kulcha-cart", "[]");
                if (typeof window.kulchaRenderProductCart === "function") {
                    window.kulchaRenderProductCart();
                }
                document.getElementById("cartPanel").classList.remove("open");
                document.getElementById("overlay").classList.remove("open");
            });
        }).catch(function (error) {
            toast(error.message || "Buyurtma yuborilmadi");
        }).finally(function () {
            submitBtn.disabled = false;
            submitBtn.textContent = "Buyurtma berish";
        });
    });

    if (cfg.auth && new URLSearchParams(window.location.search).get("open_checkout") === "1") {
        var kept = new URL(window.location.href);
        kept.searchParams.delete("open_checkout");
        history.replaceState(null, "", kept.pathname + kept.search + kept.hash);
        window.setTimeout(function () {
            if (cartLines().length) {
                openModal();
            }
        }, 250);
    }
})();

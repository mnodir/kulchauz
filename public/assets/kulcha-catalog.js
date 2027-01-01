(function () {
    var root = document.getElementById("catalog");
    if (!root) {
        return;
    }

    var categories = [];
    try {
        categories = JSON.parse(document.getElementById("kulchaCatalogCategories").textContent || "[]");
    } catch (e) {
        categories = [];
    }

    var products = [];
    var menuMode = "categories";
    var activeCat = categories.length ? String(categories[0].id) : "";

    function lang() {
        var code = document.documentElement.lang || "uz";
        return code === "ru" || code === "en" ? code : "uz";
    }

    function loc(obj, field) {
        if (!obj) {
            return "";
        }
        var code = lang();
        if (code !== "uz" && obj[field + "_" + code]) {
            return obj[field + "_" + code];
        }
        return obj[field] || "";
    }

    function money(value) {
        var code = lang();
        var suffix = code === "ru" ? " сум" : (code === "en" ? " UZS" : " so'm");
        return new Intl.NumberFormat("uz-UZ").format(value) + suffix;
    }

    function promoWindow() {
        var now = new Date();
        var minutes = (now.getUTCHours() * 60 + now.getUTCMinutes() + 5 * 60) % 1440;
        return minutes >= 18 * 60 && minutes < 24 * 60;
    }

    function onSale(product) {
        return promoWindow() && product.promoPrice > 0 && product.promoPrice < product.price;
    }

    function salePct(product) {
        return Math.max(1, Math.round((1 - product.promoPrice / product.price) * 100));
    }

    function readJson(id) {
        var node = document.getElementById(id);
        if (!node) {
            return [];
        }
        try {
            return JSON.parse(node.textContent || "[]");
        } catch (e) {
            return [];
        }
    }

    function readProducts() {
        var raw = readJson("kulchaCatalogProducts");
        var sets = readJson("kulchaCatalogSets");
        products = raw.map(function (product) {
            return {
                id: Number(product.id),
                cat: String(product.cat || ""),
                name: product.name || "",
                name_ru: product.name_ru || product.name || "",
                name_en: product.name_en || product.name || "",
                description: product.description || "",
                description_ru: product.description_ru || product.description || "",
                description_en: product.description_en || product.description || "",
                price: Number(product.price) || 0,
                promoPrice: Number(product.promo_price || product.promoPrice || 0),
                image: product.image || "",
                label: product.category || product.label || ""
            };
        }).filter(function (product) {
            return product.id > 0;
        });

        if (sets.length) {
            categories = [{
                id: "sets",
                name: "To‘plamlar",
                name_ru: "Наборы",
                name_en: "Sets",
                image: sets[0].image || ""
            }].concat(categories.filter(function (category) {
                return String(category.id) !== "sets";
            }));
            sets.forEach(function (set) {
                products.push({
                    id: Number(set.cart_id),
                    cat: "sets",
                    name: set.name || "",
                    name_ru: set.name_ru || set.name || "",
                    name_en: set.name_en || set.name || "",
                    description: set.description || "",
                    description_ru: set.description_ru || set.description || "",
                    description_en: set.description_en || set.description || "",
                    price: Number(set.price) || 0,
                    promoPrice: 0,
                    image: set.image || "",
                    label: "To‘plam"
                });
            });
        }
    }

    function greeting() {
        var hour = new Date().getHours();
        var text = hour >= 5 && hour < 12 ? "Xayrli tong" : (hour >= 12 && hour < 18 ? "Xayrli kun" : "Xayrli kech");
        var node = document.getElementById("samiGreeting");
        if (node) {
            node.textContent = text;
        }
        var back = document.getElementById("backToCatsLabel");
        if (back) {
            back.textContent = lang() === "ru" ? "Главная" : (lang() === "en" ? "Home" : "Bosh ekran");
        }
        root.querySelectorAll("[data-lang-pill]").forEach(function (button) {
            button.classList.toggle("active", button.getAttribute("data-lang-pill") === lang());
        });
    }

    function photo(category) {
        if (category && category.image) {
            return category.image;
        }
        var match = products.find(function (product) {
            return product.cat === String(category.id) && product.image;
        });
        return match ? match.image : "/assets/images/galery1.jpg";
    }

    function cartApi() {
        if (window.cartControls) {
            return window.cartControls;
        }
        if (typeof cartControls !== "undefined") {
            return cartControls;
        }
        return null;
    }

    function syncCart() {
        var api = cartApi();
        if (!api) {
            return;
        }
        var items = [];
        try {
            items = JSON.parse(localStorage.getItem("kulcha-cart") || "[]");
        } catch (e) {
            items = [];
        }
        api.sync(Array.isArray(items) ? items : []);
    }

    function renderCategories() {
        var grid = document.getElementById("samiCatGrid");
        if (!grid) {
            return;
        }
        greeting();
        if (!categories.length) {
            grid.innerHTML = "<p>Hozircha kategoriyalar yo'q.</p>";
            return;
        }
        grid.innerHTML = categories.map(function (category, index) {
            var count = products.filter(function (product) {
                return product.cat === String(category.id);
            }).length;
            var name = loc(category, "name");
            return '<button type="button" class="sami-cat-card" data-sami-cat="' + category.id + '" style="animation-delay:' + Math.min(index, 12) * 65 + 'ms">' +
                '<img src="' + photo(category) + '" alt="' + name + '" loading="' + (index < 4 ? "eager" : "lazy") + '" decoding="async">' +
                '<span class="sami-cat-label"><span class="sami-cat-name">' + name + "</span></span>" +
                '<span class="sami-cat-badge">' + count + " ta</span></button>";
        }).join("");
        grid.querySelectorAll("img").forEach(function (img) {
            if (img.complete && img.naturalWidth > 0) {
                img.classList.add("is-loaded");
            }
            img.addEventListener("load", function () {
                img.classList.add("is-loaded");
            }, { once: true });
        });
    }

    function renderProducts() {
        var category = categories.find(function (item) {
            return String(item.id) === String(activeCat);
        });
        var items = products.filter(function (product) {
            return product.cat === String(activeCat);
        });
        var cake = category && String(category.name || "").toLowerCase().indexOf("tort") !== -1;
        var title = document.getElementById("catName");
        var count = document.getElementById("catCount");
        var grid = document.getElementById("grid");
        if (title) {
            title.textContent = category ? loc(category, "name") : "Mahsulotlar";
        }
        if (count) {
            count.textContent = items.length + " ta mahsulot";
        }
        if (!grid) {
            return;
        }
        grid.innerHTML = items.length ? items.map(function (product, index) {
            var sale = onSale(product);
            return '<article class="card' + (cake ? " is-cake" : "") + '" style="animation-delay:' + Math.min(index, 12) * 70 + 'ms">' +
                '<div class="card-img"><img src="' + product.image + '" alt="' + product.name + '" loading="' + (index < 4 ? "eager" : "lazy") + '" decoding="async">' +
                (product.label ? '<span class="label">' + product.label + "</span>" : "") +
                (sale ? '<span class="sale-flag">−' + salePct(product) + "%</span>" : "") +
                "</div><div class=\"card-body\"><h3>" + loc(product, "name") + "</h3>" +
                (cake ? "" : "<p>" + loc(product, "description") + "</p>") +
                '<div class="price">' + (sale ? '<s class="old-price">' + money(product.price) + "</s> " + money(product.promoPrice) : money(product.price)) + "</div>" +
                '<div class="card-foot">' + (cartApi() ? cartApi().markup(product.id) : "") + "</div>" +
                (cake ? '<a class="btn-detail" href="/mahsulotlar/' + product.id + '">Batafsil</a>' : "") +
                "</div></article>";
        }).join("") : "<p>Bu kategoriyada hozircha mahsulot yo'q.</p>";
        grid.querySelectorAll("img").forEach(function (img) {
            var ready = function () {
                img.classList.add("is-loaded");
                if (img.parentElement) {
                    img.parentElement.classList.add("img-ready");
                }
            };
            if (img.complete && img.naturalWidth > 0) {
                ready();
            }
            img.addEventListener("load", ready, { once: true });
        });
        syncCart();
    }

    function setMode(mode, catId) {
        menuMode = mode;
        if (catId) {
            activeCat = String(catId);
        }
        var showcase = document.getElementById("catShowcase");
        var productsWrap = document.getElementById("catProductsWrap");
        var heroHome = document.getElementById("samiHeroHome");
        var heroBack = document.getElementById("samiHeroBack");
        if (mode === "products") {
            if (showcase) {
                showcase.hidden = true;
            }
            if (productsWrap) {
                productsWrap.hidden = false;
            }
            if (heroHome) {
                heroHome.hidden = true;
            }
            if (heroBack) {
                heroBack.hidden = false;
            }
            renderProducts();
        } else {
            if (showcase) {
                showcase.hidden = false;
            }
            if (productsWrap) {
                productsWrap.hidden = true;
            }
            if (heroHome) {
                heroHome.hidden = false;
            }
            if (heroBack) {
                heroBack.hidden = true;
            }
            renderCategories();
        }
        greeting();
        window.scrollTo(0, 0);
    }

    window.kulchaCatalog = {
        showCategories: function () {
            setMode("categories");
        },
        refresh: function () {
            if (menuMode === "products") {
                renderProducts();
            } else {
                renderCategories();
            }
        }
    };

    root.addEventListener("click", function (event) {
        var card = event.target.closest("[data-sami-cat]");
        if (card) {
            setMode("products", card.getAttribute("data-sami-cat"));
            return;
        }
        var pill = event.target.closest("[data-lang-pill]");
        if (pill) {
            var item = document.querySelector('.lang-item[data-lang="' + pill.getAttribute("data-lang-pill") + '"]');
            if (item) {
                item.click();
            }
            window.setTimeout(function () {
                window.kulchaCatalog.refresh();
            }, 0);
            return;
        }
        if (event.target.closest("#backToCatsBtn")) {
            setMode("categories");
        }
    });

    if ("MutationObserver" in window) {
        new MutationObserver(function () {
            window.kulchaCatalog.refresh();
        }).observe(document.documentElement, { attributes: true, attributeFilter: ["lang"] });
    }

    function openHashCategory() {
        var hash = (location.hash || "").replace("#", "");
        if (!hash || hash === "catalog" || !categories.some(function (category) { return String(category.id) === hash; })) {
            return;
        }
        setMode("products", hash);
    }

    function boot() {
        readProducts();
        renderCategories();
        openHashCategory();
    }

    if (document.readyState === "loading") {
        document.addEventListener("DOMContentLoaded", boot);
    } else {
        boot();
    }
    window.addEventListener("load", function () {
        readProducts();
        window.kulchaCatalog.refresh();
        syncCart();
    });
    window.addEventListener("hashchange", openHashCategory);
})();

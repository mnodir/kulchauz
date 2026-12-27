{{-- Admin panel: kun-tun almashadigan jonli osmon va ob-havo banneri --}}
<style>
.wx-banner{position:relative;overflow:hidden;margin-bottom:24px;padding:84px 32px 32px;min-height:220px;border-radius:24px;color:#fff;background:#1d2a3a;box-shadow:var(--shadow);display:flex;align-items:flex-end;animation:wxRise .5s ease both}
.wx-video{position:absolute;inset:0;z-index:0;width:100%;height:100%;object-fit:cover;pointer-events:none}
.wx-scrim{position:absolute;top:0;bottom:0;left:0;z-index:5;width:48%;max-width:520px;pointer-events:none;background:linear-gradient(90deg,rgba(12,16,24,.42) 0%,rgba(12,16,24,.18) 55%,rgba(12,16,24,0) 100%);backdrop-filter:blur(3.5px);-webkit-backdrop-filter:blur(3.5px);mask-image:linear-gradient(90deg,#000 0%,#000 45%,transparent 100%);-webkit-mask-image:linear-gradient(90deg,#000 0%,#000 45%,transparent 100%)}
.wx-body{position:relative;z-index:10;max-width:640px;text-shadow:0 1px 8px rgba(0,0,0,.35)}
.wx-body h2{margin:10px 0 6px;font:600 30px/1.2 var(--f-head);letter-spacing:-.02em;color:#fff}
.wx-body p{margin:0;font-size:14px;color:rgba(255,255,255,.85)}
.wx-date{display:inline-flex;align-items:center;padding:4px 10px;border-radius:12px;background:rgba(255,255,255,.2);color:#fff;font-size:12px;font-weight:600;text-shadow:none}
.wx-chip{position:absolute;top:10px;right:20px;z-index:20;display:inline-flex;align-items:center;gap:16px;max-width:calc(100% - 24px);padding:10px 16px;border-radius:16px;border:1px solid rgba(255,255,255,.35);background:rgba(2,6,23,.5);backdrop-filter:blur(24px);-webkit-backdrop-filter:blur(24px);box-shadow:0 8px 28px rgba(0,0,0,.35),inset 0 0 0 1px rgba(255,255,255,.1);color:#fff}
.wx-chip svg{flex-shrink:0}
.wx-status{display:flex;align-items:center;gap:8px;height:40px;font-size:12px;font-weight:500;white-space:nowrap}
.wx-status button{border:0;background:none;padding:0;color:#fff;font-size:11px;font-weight:500;text-decoration:underline;text-underline-offset:2px;cursor:pointer}
.wx-spin{animation:wxSpin 1s linear infinite}
.wx-temp{display:flex;align-items:flex-start;line-height:1;font-size:30px;font-weight:600;letter-spacing:-.02em}
.wx-temp small{margin-top:2px;font-size:14px;font-weight:600;opacity:.9}
.wx-sep{width:1px;height:32px;background:rgba(255,255,255,.3)}
.wx-place{min-width:0}
.wx-city{display:flex;align-items:center;gap:4px;font-size:11px;font-weight:500;color:rgba(255,255,255,.9)}
.wx-city span{max-width:9rem;overflow:hidden;text-overflow:ellipsis;white-space:nowrap}
.wx-label{font-size:12px;font-weight:600;white-space:nowrap}
.wx-feels{font-size:11px;font-weight:500;color:rgba(255,255,255,.8);white-space:nowrap}
.wx-extra{font-size:11px;font-weight:500;line-height:1.35;white-space:nowrap;color:rgba(255,255,255,.9)}
.wx-rays{transform-origin:32px 32px;animation:wxSpin 28s linear infinite}
@keyframes wxSpin{to{transform:rotate(360deg)}}
@keyframes wxRise{from{opacity:0;transform:translateY(20px)}to{opacity:1;transform:none}}
@media(max-width:767px){.wx-extra,.wx-sep-wide{display:none}}
@media(max-width:640px){
  .wx-banner{margin-bottom:14px;padding:76px 18px 20px;min-height:190px;border-radius:18px}
  .wx-body h2{font-size:22px}
  .wx-body p{font-size:12.5px}
  .wx-chip{right:12px;top:8px;gap:12px;padding:8px 14px}
  .wx-temp{font-size:24px}
  .wx-sep{display:none}
  .wx-city span{max-width:7rem}
}
@media(prefers-reduced-motion:reduce){.wx-banner,.wx-rays{animation:none}}
</style>

<div class="wx-banner" id="adminWeather">
    <video class="wx-video" id="wxVideo" muted playsinline preload="auto" aria-hidden="true"
        data-day="{{ asset('assets/weather/quyosh_video.mp4') }}?v=2"
        data-night="{{ asset('assets/weather/kecha_video.mp4') }}?v=2"></video>
    <div class="wx-scrim" aria-hidden="true"></div>
    <div class="wx-chip" id="wxChip" aria-live="polite"></div>
    <div class="wx-body">
        <div class="wx-date" id="todayDate"></div>
        <h2>Xush kelibsiz, {{ auth()->user()->name ?? 'Admin' }}!</h2>
        <p>Bugungi holat va so‘nggi yangiliklar shu yerda.</p>
    </div>
</div>

<script>
(function () {
    const video = document.getElementById('wxVideo');
    const chip = document.getElementById('wxChip');
    @php $weatherBranch = $activeBranch ?? ($branches[0] ?? ['lat' => 40.1400, 'lng' => 67.8309]); @endphp
    const place = { lat: @json(round((float) $weatherBranch['lat'], 3)), lon: @json(round((float) $weatherBranch['lng'], 3)), city: 'Jizzax' };
    const CACHE_KEY = 'kulcha-weather-' + place.lat + '-' + place.lon;
    const HOUR = 3600000;
    const DAY = 24 * HOUR;
    let weather = null;
    let sky = null;
    let failed = false;
    let progress = 0;

    const icons = {
        partly: '<path d="M12 2v2M4.93 4.93l1.41 1.41M20 12h2M19.07 4.93l-1.41 1.41M15.947 12.65a4 4 0 0 0-5.925-4.128"/><path d="M13 22H7a5 5 0 1 1 4.9-6H13a3 3 0 0 1 0 6Z"/>',
        cloud: '<path d="M17.5 19H9a7 7 0 1 1 6.71-9h1.79a4.5 4.5 0 1 1 0 9Z"/>',
        fog: '<path d="M4 14.9A7 7 0 1 1 15.7 8h1.8a4.5 4.5 0 0 1 2.5 8.2"/><path d="M16 17H7"/><path d="M17 21H9"/>',
        drizzle: '<path d="M4 14.9A7 7 0 1 1 15.7 8h1.8a4.5 4.5 0 0 1 2.5 8.2"/><path d="M8 19v1M8 14v1M16 19v1M16 14v1M12 21v1M12 16v1"/>',
        rain: '<path d="M4 14.9A7 7 0 1 1 15.7 8h1.8a4.5 4.5 0 0 1 2.5 8.2"/><path d="M16 14v6M8 14v6M12 16v6"/>',
        snow: '<path d="M4 14.9A7 7 0 1 1 15.7 8h1.8a4.5 4.5 0 0 1 2.5 8.2"/><path d="M8 15h.01M8 19h.01M12 17h.01M12 21h.01M16 15h.01M16 19h.01"/>',
        storm: '<path d="M6 16.3A7 7 0 1 1 15.7 8h1.8a4.5 4.5 0 0 1 .5 9"/><path d="m13 12-3 5h4l-3 5"/>',
        pin: '<path d="M20 10c0 5-5.5 10.2-7.4 11.8a1 1 0 0 1-1.2 0C9.5 20.2 4 15 4 10a8 8 0 0 1 16 0"/><circle cx="12" cy="10" r="3"/>',
        refresh: '<path d="M3 12a9 9 0 0 1 9-9 9.75 9.75 0 0 1 6.74 2.74L21 8"/><path d="M21 3v5h-5"/><path d="M21 12a9 9 0 0 1-9 9 9.75 9.75 0 0 1-6.74-2.74L3 16"/><path d="M8 16H3v5"/>'
    };
    const icon = (name, size, cls = '') => `<svg class="${cls}" width="${size}" height="${size}" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">${icons[name]}</svg>`;
    const rays = Array.from({ length: 8 }, (_, i) => {
        const a = i * Math.PI / 4;
        return `<line x1="${32 + Math.cos(a) * 20}" y1="${32 + Math.sin(a) * 20}" x2="${32 + Math.cos(a) * 28}" y2="${32 + Math.sin(a) * 28}" stroke="#FFD56A" stroke-width="3" stroke-linecap="round" opacity=".85"/>`;
    }).join('');
    const sun = `<svg width="36" height="36" viewBox="0 0 64 64" style="overflow:visible;filter:drop-shadow(0 2px 8px rgba(255,200,80,.45))" aria-hidden="true"><defs><radialGradient id="wxSunCore"><stop offset="0%" stop-color="#FFE9A8"/><stop offset="55%" stop-color="#FFC94A"/><stop offset="100%" stop-color="#F5A623"/></radialGradient></defs><g class="wx-rays">${rays}</g><circle cx="32" cy="32" r="12" fill="url(#wxSunCore)"/></svg>`;
    const moon = '<svg width="36" height="36" viewBox="0 0 64 64" style="overflow:visible;filter:drop-shadow(0 2px 10px rgba(180,200,255,.45))" aria-hidden="true"><defs><radialGradient id="wxMoonCore" cx="38%" cy="35%" r="55%"><stop offset="0%" stop-color="#F7F9FC"/><stop offset="55%" stop-color="#D8DEE8"/><stop offset="100%" stop-color="#A8B4C8"/></radialGradient></defs><circle cx="32" cy="32" r="22" fill="rgba(180,200,255,.22)"/><circle cx="32" cy="32" r="14" fill="url(#wxMoonCore)"/><circle cx="40" cy="28" r="12" fill="rgba(12,18,32,.55)"/></svg>';

    function describe(code, cloud) {
        if (code <= 3) {
            if (cloud < 20) return ['Ochiq', 'clear'];
            if (cloud < 45) return ['Kam bulutli', 'partly'];
            if (cloud < 80) return ['Qisman bulutli', 'partly'];
            return ['Bulutli', 'cloud'];
        }
        if (code <= 48) return ['Tumanli', 'fog'];
        if (code <= 57) return ['Mayda yomg‘ir', 'drizzle'];
        if (code === 61 || code === 80) return ['Yengil yomg‘ir', 'rain'];
        if (code === 65 || code === 82) return ['Kuchli yomg‘ir', 'rain'];
        if (code === 66 || code === 67) return ['Muzli yomg‘ir', 'rain'];
        if (code <= 63 || code === 81) return ['Yomg‘ir', 'rain'];
        if (code === 71 || code === 85) return ['Yengil qor', 'snow'];
        if (code === 75 || code === 86) return ['Kuchli qor', 'snow'];
        if (code <= 86) return ['Qor', 'snow'];
        if (code >= 95) return ['Momaqaldiroq', 'storm'];
        return ['O‘zgaruvchan', 'cloud'];
    }

    function parseTime(iso, offset) {
        if (typeof iso !== 'string' || !iso) return null;
        const t = Date.parse(iso + 'Z');
        return Number.isFinite(t) ? t - offset * 1000 : null;
    }

    function solarWindow(now) {
        if (sky && sky.sunrise != null && sky.sunset != null) {
            const shift = Math.floor((now - sky.dayStart) / DAY) * DAY;
            return { rise: sky.sunrise + shift, set: sky.sunset + shift };
        }
        const offset = 5 * HOUR;
        const local = new Date(now + offset);
        const dayStart = Date.UTC(local.getUTCFullYear(), local.getUTCMonth(), local.getUTCDate()) - offset;
        const dayOfYear = (dayStart + offset - Date.UTC(local.getUTCFullYear(), 0, 0)) / DAY;
        const rad = Math.PI / 180;
        const decl = -23.44 * Math.cos(2 * Math.PI * (dayOfYear + 10) / 365) * rad;
        const lat = place.lat * rad;
        const half = Math.acos(Math.max(-1, Math.min(1, -Math.tan(lat) * Math.tan(decl)))) / rad / 15;
        const noon = 12 + (75 - place.lon) / 15;
        return { rise: dayStart + (noon - half) * HOUR, set: dayStart + (noon + half) * HOUR };
    }

    function dayToVideo(now, rise, set) {
        if (set <= rise || now <= rise) return 0;
        if (now >= set) return 1;
        const golden = 25 * 60000;
        const afterRise = now - rise;
        const toSet = set - now;
        if (afterRise < HOUR) return (afterRise / HOUR) * .22;
        if (toSet <= golden) {
            const u = 1 - toSet / golden;
            return .88 + u * u * .12;
        }
        if (toSet < HOUR) return .78 + ((HOUR - toSet) / (HOUR - golden)) * .1;
        const start = rise + HOUR;
        const end = set - HOUR;
        if (end > start) return .22 + ((now - start) / (end - start)) * .56;
        return Math.min(.88, ((now - rise) / (set - rise)) * .78);
    }

    let activeSrc = '';
    let blobUrl = '';

    async function useSeekableCopy() {
        const src = activeSrc;
        if (blobUrl || !src) return;
        blobUrl = 'pending';
        try {
            const blob = await (await fetch(src)).blob();
            if (src !== activeSrc) return;
            blobUrl = URL.createObjectURL(blob);
            video.src = blobUrl;
        } catch (error) {
            if (src === activeSrc) blobUrl = 'failed';
        }
    }

    function seek() {
        const duration = video.duration;
        if (!Number.isFinite(duration) || duration <= 0) return;
        if (video.seekable.length && video.seekable.end(0) === 0) {
            useSeekableCopy();
            return;
        }
        const last = Math.max(0, duration - .04);
        const target = progress >= .999 ? last : Math.min(last, Math.max(0, progress * duration));
        video.pause();
        if (Math.abs(video.currentTime - target) >= .12) video.currentTime = target;
    }

    function isDayNow(now) {
        const { rise, set } = solarWindow(now);
        return now >= rise && now <= set;
    }

    let skyReady = false;

    function updateSky() {
        if (!skyReady || document.documentElement.dataset.banner) return;
        const now = Date.now();
        const { rise, set } = solarWindow(now);
        const day = now >= rise && now <= set;
        if (day) {
            progress = dayToVideo(now, rise, set);
        } else {
            const from = now > set ? set : set - DAY;
            const to = now > set ? rise + DAY : rise;
            progress = Math.min(1, Math.max(0, (now - from) / (to - from)));
        }
        const src = day ? video.dataset.day : video.dataset.night;
        if (activeSrc !== src) {
            if (blobUrl.startsWith('blob:')) URL.revokeObjectURL(blobUrl);
            blobUrl = '';
            activeSrc = src;
            video.src = src;
            setTimeout(seek, 150);
            setTimeout(seek, 600);
        }
        seek();
    }

    function render() {
        if (!weather) {
            chip.innerHTML = failed
                ? `<div class="wx-status">${icon('cloud', 16)}<span>Yuklanmadi</span><button type="button">Qayta</button></div>`
                : `<div class="wx-status">${icon('refresh', 16, 'wx-spin')}<span>Ob-havo...</span></div>`;
            chip.querySelector('button')?.addEventListener('click', load);
            return;
        }
        const [label, kind] = describe(weather.code, weather.cloud);
        const day = isDayNow(Date.now());
        const glyph = kind === 'clear' ? (day ? sun : moon) : icon(kind === 'partly' && !day ? 'cloud' : kind, 36);
        chip.innerHTML = `${glyph}<div class="wx-temp">${weather.temp}<small>°</small></div><div class="wx-sep"></div>`
            + `<div class="wx-place"><div class="wx-city">${icon('pin', 12)}<span></span></div><div class="wx-label">${label}</div><div class="wx-feels">His qilinishi ${weather.feels}°</div></div>`
            + `<div class="wx-sep wx-sep-wide"></div><div class="wx-extra"><div>↑ ${weather.high}° · ↓ ${weather.low}°</div><div>Namlik ${weather.humidity}% · ${weather.wind} m/s</div></div>`;
        chip.title = `His qilinishi ${weather.feels}° · Bulutlilik ${weather.cloud}% · Quyosh ${clock(sky?.rise)} – ${clock(sky?.set)}`;
        chip.querySelector('.wx-city span').textContent = weather.city;
    }

    const clock = (t) => Number.isFinite(t) ? new Date(t).toLocaleTimeString('ru-RU', { hour: '2-digit', minute: '2-digit', timeZone: 'Asia/Tashkent' }) : '—';
    const round = (v) => Math.round(v) || 0;
    const avg = (a, b) => Number.isFinite(b) ? (a + b) / 2 : a;

    async function getJson(url) {
        const ctrl = new AbortController();
        const timer = setTimeout(() => ctrl.abort(), 8000);
        try {
            const res = await fetch(url, { signal: ctrl.signal });
            if (!res.ok) throw new Error('weather');
            return await res.json();
        } finally {
            clearTimeout(timer);
        }
    }

    function metCode(symbol) {
        if (!symbol) return null;
        if (symbol.includes('thunder')) return 95;
        if (symbol.includes('snow') || symbol.includes('sleet')) return symbol.startsWith('light') ? 71 : symbol.startsWith('heavy') ? 75 : 73;
        if (symbol.includes('rain')) return symbol.startsWith('light') ? 61 : symbol.startsWith('heavy') ? 65 : 63;
        if (symbol === 'fog') return 45;
        return 0;
    }

    function readMet(data) {
        const series = data?.properties?.timeseries || [];
        const now = Date.now();
        const i = series.findIndex((row) => Date.parse(row.time) > now);
        if (i < 1) return null;
        const a = series[i - 1];
        const b = series[i];
        const f = (now - Date.parse(a.time)) / (Date.parse(b.time) - Date.parse(a.time));
        const pick = (k) => a.data.instant.details[k] + (b.data.instant.details[k] - a.data.instant.details[k]) * f;
        return {
            temp: pick('air_temperature'),
            humidity: pick('relative_humidity'),
            wind: pick('wind_speed'),
            cloud: pick('cloud_area_fraction'),
            code: metCode(a.data.next_1_hours?.summary?.symbol_code),
        };
    }

    function restore() {
        try {
            const saved = JSON.parse(localStorage.getItem(CACHE_KEY) || 'null');
            if (saved && Date.now() - saved.at < 3 * HOUR) {
                weather = saved.weather;
                sky = saved.sky;
                return saved.at;
            }
        } catch (_) {}
        return 0;
    }

    async function load() {
        failed = false;
        render();
        const { lat, lon, city } = place;
        const url = `https://api.open-meteo.com/v1/forecast?latitude=${lat}&longitude=${lon}`
            + '&current=temperature_2m,apparent_temperature,relative_humidity_2m,weather_code,wind_speed_10m,cloud_cover'
            + '&daily=temperature_2m_max,temperature_2m_min,sunrise,sunset&wind_speed_unit=ms&timezone=Asia%2FTashkent&forecast_days=1';
        const [primary, secondary] = await Promise.allSettled([
            getJson(url + '&models=ecmwf_ifs').catch(() => getJson(url)),
            getJson(`https://api.met.no/weatherapi/locationforecast/2.0/compact?lat=${lat}&lon=${lon}`),
        ]);
        try {
            if (primary.status !== 'fulfilled') throw new Error('weather');
            const data = primary.value;
            const c = data.current;
            if (!Number.isFinite(c?.temperature_2m)) throw new Error('weather');
            const met = secondary.status === 'fulfilled' ? readMet(secondary.value) : null;
            const offset = Number(data.utc_offset_seconds ?? 18000);
            const temp = avg(c.temperature_2m, met?.temp);
            const cloud = round(avg(c.cloud_cover ?? 0, met?.cloud));
            let code = Number(c.weather_code);
            if (met && met.code !== null && code > 3 && met.code === 0) code = 3;
            weather = {
                city,
                temp: round(temp),
                feels: round(temp + ((c.apparent_temperature ?? c.temperature_2m) - c.temperature_2m)),
                humidity: round(avg(c.relative_humidity_2m, met?.humidity)),
                wind: round(avg(c.wind_speed_10m, met?.wind)),
                cloud,
                code,
                high: Math.max(round(temp), round(data.daily.temperature_2m_max[0])),
                low: Math.min(round(temp), round(data.daily.temperature_2m_min[0]))
            };
            const rise = parseTime(data.daily.sunrise[0], offset);
            const set = parseTime(data.daily.sunset[0], offset);
            sky = {
                dayStart: parseTime(data.daily.time[0] + 'T00:00', offset),
                sunrise: rise,
                sunset: set,
                rise,
                set
            };
            try { localStorage.setItem(CACHE_KEY, JSON.stringify({ at: Date.now(), weather, sky })); } catch (_) {}
        } catch (error) {
            failed = true;
        }
        updateSky();
        render();
    }

    ['loadedmetadata', 'loadeddata', 'canplay'].forEach((event) => video.addEventListener(event, seek));
    video.addEventListener('seeked', () => video.pause());
    let wasDay = isDayNow(Date.now());
    const startSky = () => setTimeout(() => { skyReady = true; updateSky(); }, 250);
    if (document.readyState === 'complete') startSky(); else window.addEventListener('load', startSky, { once: true });
    new MutationObserver(updateSky).observe(document.documentElement, { attributes: true, attributeFilter: ['data-banner'] });
    const savedAt = restore();
    render();
    if (Date.now() - savedAt > 10 * 60000) load();
    setInterval(load, 10 * 60000);
    setInterval(() => {
        updateSky();
        const day = isDayNow(Date.now());
        if (day !== wasDay) {
            wasDay = day;
            render();
        }
    }, 15000);
})();
</script>

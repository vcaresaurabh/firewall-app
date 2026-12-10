/*
 * live-data.js — demo numbers that move, so designers and developers can see the UI "with data".
 * LIVE-VERSION only. Declarative: add data-live="…" to an existing element; markup structure never changes.
 * Full reference with examples: docs/live-reskin.md › Dynamic numbers.
 *
 *   data-live="counter"  ticks up like events arriving       data-step="1-3" data-interval="2500-6000" data-max
 *   data-live="value"    random walk inside a range          data-min data-max data-decimals data-jitter data-interval
 *   data-live="percent"  value in 0–100 (+ "%")              same as value
 *   data-live="countup"  counts up once when the page opens (if on screen), then stays
 *   data-live="series"   children are bars (style height %); shifts left every interval, new bar on the right
 *                        data-min="25" data-max="95" data-interval="2500" data-peak (marks the tallest .is-peak)
 *                        data-live-out="#el" data-out-scale="0.03" data-out-decimals="1" (writes latest bar × scale)
 *   data-live="time"     HH:MM(:SS) relative to now          data-offset="-74" (seconds) data-tick (keeps running)
 *   data-live="feed"     prepends a row every interval       data-feed="threats" data-interval="6000-12000" data-max
 *                        first element child (or <template data-live-template>) is the row; [data-slot] get filled
 *                        data-bump="#counterA,#counterB" (+1 on those counters per new row)
 *
 *   Common: data-prefix / data-suffix (else kept from the text), data-flash (fade-in on change),
 *           count-up from 0 on load for numbers on screen (data-countup="off" to skip, data-from, data-countup-ms),
 *           data-live-bar="#fill" (+ data-bar-max) sets that bar's width %, event "live:change" {value, previous}.
 *
 * Only the first text node that holds digits is rewritten ("2.4 <span>GB/s</span>" keeps its span).
 * Never touches REAL data: elements with data-real (or inside one) and the known network/speed-test ids are refused.
 * Reduced motion: no count-up, no tweening, rows appear without animation (values still update).
 * Hidden tab: every timer stops and resumes on return.
 */

const REAL_IDS = new Set([
    'ip-display', 'isp-display', 'location-display', 'country-display', 'coords-display', 'geo-source',
    'download-speed', 'upload-speed', 'latency-display', 'connection-type', 'speed-status', 'speed-btn',
    'net-ip', 'net-isp', 'net-location', 'net-country', 'dl-speed', 'ul-speed', 'lat-val',
]);

const motionQuery = window.matchMedia ? window.matchMedia('(prefers-reduced-motion: reduce)') : { matches: false };
const reduced = () => motionQuery.matches;

/* ---------- random helpers (Math.random, so review tools can seed it) ---------- */
const rnd = {
    float: (a, b) => a + Math.random() * (b - a),
    int: (a, b) => Math.floor(a + Math.random() * (b - a + 1)),
    pick: (list) => list[Math.floor(Math.random() * list.length)],
    range(spec, fallback) {
        // "2000-5000" | "3000" | undefined -> [a, b]
        if (spec == null || spec === '') return fallback;
        const m = String(spec).split('-').map(Number).filter((n) => !Number.isNaN(n));
        if (!m.length) return fallback;
        return [m[0], m.length > 1 ? m[1] : m[0]];
    },
    // Plausible public source addresses for demo rows (documentation ranges + common hosting blocks)
    ip() {
        const pools = [[203, 0, 113], [198, 51, 100], [192, 0, 2], [45], [185], [91], [103], [77], [146], [62], [176], [5]];
        const p = rnd.pick(pools);
        const o = p.slice();
        while (o.length < 3) o.push(rnd.int(1, 254));
        o.push(rnd.int(2, 254));
        return o.join('.');
    },
};

const pad = (n) => String(n).padStart(2, '0');
function clock(date, withSeconds = true) {
    return pad(date.getHours()) + ':' + pad(date.getMinutes()) + (withSeconds ? ':' + pad(date.getSeconds()) : '');
}

/* ---------- number parsing / formatting that keeps the original look ---------- */
const NUM_RE = /^([^\d-]*?)(-?(?:\d{1,3}(?:,\d{3})+|\d+)(?:\.\d+)?)([\s\S]*)$/;

function numberNode(el) {
    const walker = document.createTreeWalker(el, NodeFilter.SHOW_TEXT);
    let n;
    while ((n = walker.nextNode())) if (/\d/.test(n.nodeValue)) return n;
    return null;
}

function parseText(text) {
    const m = NUM_RE.exec(text);
    if (!m) return null;
    const raw = m[2];
    const dot = raw.indexOf('.');
    return {
        prefix: m[1],
        value: parseFloat(raw.replace(/,/g, '')),
        decimals: dot >= 0 ? raw.length - dot - 1 : 0,
        comma: raw.includes(','),
        suffix: m[3],
    };
}

function format(value, { decimals = 0, comma = false } = {}) {
    if (comma) return value.toLocaleString('en-US', { minimumFractionDigits: decimals, maximumFractionDigits: decimals });
    return value.toFixed(decimals);
}

const clamp = (v, a, b) => Math.min(b, Math.max(a, v));
const num = (v, d) => (v === undefined || v === null || v === '' || Number.isNaN(Number(v)) ? d : Number(v));

/* ---------- scheduler (pauses with the tab) ---------- */
const jobs = new Set();
let paused = typeof document !== 'undefined' && document.hidden;

function every(rangeMs, fn) {
    const job = { rangeMs, fn, t: null };
    jobs.add(job);
    if (!paused) arm(job);
    return job;
}
function arm(job) {
    clearTimeout(job.t);
    job.t = setTimeout(() => { if (!paused) { job.fn(); arm(job); } }, rnd.int(job.rangeMs[0], job.rangeMs[1]));
}
function pauseAll() { paused = true; jobs.forEach((j) => clearTimeout(j.t)); }
function resumeAll() { if (!paused) return; paused = false; jobs.forEach(arm); }
document.addEventListener('visibilitychange', () => (document.hidden ? pauseAll() : resumeAll()));

/* ---------- items ---------- */
const items = new WeakMap();

function isReal(el) {
    return (el.id && REAL_IDS.has(el.id)) || !!el.closest('[data-real]');
}

function render(item, value) {
    item.shown = value;
    const txt = item.prefix + format(value, item) + item.suffix;
    if (item.node.nodeValue !== txt) item.node.nodeValue = txt;
}

function setBar(item) {
    if (!item.bar) return;
    const pct = item.type === 'percent' ? item.value : (item.value / item.barMax) * 100;
    item.bar.style.width = clamp(pct, 0, 100).toFixed(1).replace(/\.0$/, '') + '%';
}

function tweenTo(item, to, ms = 700) {
    const from = item.shown;
    cancelAnimationFrame(item.raf);
    if (reduced() || from === to || ms <= 0) { render(item, to); return; }
    const t0 = performance.now();
    const step = (t) => {
        const k = clamp((t - t0) / ms, 0, 1);
        const e = 1 - Math.pow(1 - k, 3);
        render(item, k >= 1 ? to : from + (to - from) * e);
        if (k < 1) item.raf = requestAnimationFrame(step);
    };
    item.raf = requestAnimationFrame(step);
}

function commit(item, next) {
    const previous = item.value;
    const factor = Math.pow(10, item.decimals);
    item.value = Math.round(next * factor) / factor;
    if (item.value === previous) return;
    tweenTo(item, item.value);
    setBar(item);
    if (item.flash && !reduced()) {
        item.el.classList.remove('lv-flash'); void item.el.offsetWidth; item.el.classList.add('lv-flash');
    }
    item.el.dispatchEvent(new CustomEvent('live:change', { bubbles: true, detail: { value: item.value, previous } }));
}

function setupNumber(el, type) {
    const node = numberNode(el);
    if (!node) return null;
    const parsed = parseText(node.nodeValue);
    if (!parsed) return null;
    const d = el.dataset;
    const v = parsed.value;
    const item = {
        el, type, node,
        prefix: d.prefix ?? parsed.prefix,
        suffix: d.suffix ?? parsed.suffix,
        decimals: num(d.decimals, parsed.decimals),
        comma: d.comma === 'off' ? false : (parsed.comma || d.comma === 'on'),
        value: v, shown: v, raf: 0,
        flash: 'flash' in d,
    };
    if (type === 'counter') {
        item.min = num(d.min, v); item.max = num(d.max, Infinity);
        item.step = rnd.range(d.step, [1, 3]);
        item.interval = rnd.range(d.interval, [2500, 6000]);
    } else if (type === 'percent') {
        item.min = num(d.min, Math.max(0, v - 4)); item.max = num(d.max, Math.min(100, v + 4));
        item.interval = rnd.range(d.interval, [2200, 4200]);
        item.jitter = num(d.jitter, 0.18);
    } else if (type === 'value') {
        const span = Math.max(Math.abs(v) * 0.12, Math.pow(10, -item.decimals) * 4);
        item.min = num(d.min, v - span); item.max = num(d.max, v + span);
        item.interval = rnd.range(d.interval, [2000, 4000]);
        item.jitter = num(d.jitter, 0.12);
    }
    item.home = v;
    item.bar = d.liveBar ? document.querySelector(d.liveBar) : null;
    item.barMax = num(d.barMax, item.max !== undefined && Number.isFinite(item.max) ? item.max : 100);
    el.style.fontVariantNumeric = 'tabular-nums';
    return item;
}

function tick(item) {
    if (item.type === 'counter') {
        if (item.value >= item.max) return;
        const factor = Math.pow(10, item.decimals);
        const inc = item.decimals ? rnd.float(item.step[0], item.step[1]) : rnd.int(item.step[0], item.step[1]);
        commit(item, Math.min(item.max, item.value + Math.round(inc * factor) / factor));
    } else {
        // mean-reverting random walk: plausible wiggle that stays near the designed value
        const span = item.max - item.min;
        const drift = (item.home - item.value) * 0.25;
        const next = clamp(item.value + drift + (Math.random() * 2 - 1) * item.jitter * span, item.min, item.max);
        commit(item, next);
    }
}

// Count-up from 0 (or data-from) for numbers that are on screen when the page opens. Numbers below the
// fold keep their real value (never a stuck 0 in a screenshot or an unscrolled panel) and just tick.
function countUp(item, done) {
    const el = item.el;
    const from = num(el.dataset.from, 0);
    const ms = num(el.dataset.countupMs, 1200);
    const r = el.getBoundingClientRect();
    const onScreen = r.width > 0 && r.bottom > 0 && r.top < window.innerHeight && r.right > 0 && r.left < window.innerWidth;
    if (reduced() || el.dataset.countup === 'off' || from === item.value || !onScreen) { done(); return; }
    render(item, from);
    if (item.bar) item.bar.style.width = '0%';
    requestAnimationFrame(() => { tweenTo(item, item.value, ms); setBar(item); });
    setTimeout(done, ms + 50);
}

/* ---------- series (bar charts) ---------- */
function setupSeries(el) {
    const d = el.dataset;
    const bars = Array.from(el.children);
    if (!bars.length) return null;
    const min = num(d.min, 25), max = num(d.max, 95);
    const values = bars.map((b) => num(parseFloat(b.style.height), rnd.int(min, max)));
    const item = { el, type: 'series', bars, values, min, max, interval: rnd.range(d.interval, [2500, 2500]) };
    item.out = d.liveOut ? document.querySelector(d.liveOut) : null;
    if (item.out) {
        item.outItem = setupNumber(item.out, 'value');
        item.outScale = num(d.outScale, 1);
        if (item.outItem && d.outDecimals !== undefined) item.outItem.decimals = num(d.outDecimals, item.outItem.decimals);
    }
    paintSeries(item, true);
    return item;
}
function paintSeries(item, first) {
    const peak = item.values.indexOf(Math.max(...item.values));
    item.bars.forEach((b, i) => {
        b.style.height = item.values[i] + '%';
        if ('peak' in item.el.dataset) b.classList.toggle('is-peak', i === peak);
    });
    if (item.outItem && !first) commit(item.outItem, item.values[item.values.length - 1] * item.outScale);
}
function tickSeries(item) {
    const last = item.values[item.values.length - 1];
    const span = item.max - item.min;
    // new sample anywhere in the range, smoothed a little towards the previous bar
    const next = clamp(Math.round(last * 0.3 + (item.min + Math.random() * span) * 0.7), item.min, item.max);
    item.values.shift();
    item.values.push(next);
    paintSeries(item, false);
    item.el.dispatchEvent(new CustomEvent('live:change', { bubbles: true, detail: { value: next, values: item.values.slice() } }));
}

/* ---------- time ---------- */
function setupTime(el) {
    const d = el.dataset;
    const node = numberNode(el) || el.appendChild(document.createTextNode(''));
    const withSeconds = d.format ? /ss/i.test(d.format) : (node.nodeValue.match(/:/g) || []).length !== 1;
    const offset = num(d.offset, 0) * 1000;
    const base = Date.now();
    const paint = () => {
        const t = 'tick' in d ? new Date(Date.now() + offset) : new Date(base + offset);
        node.nodeValue = node.nodeValue.replace(/\d{1,2}:\d{2}(:\d{2})?/, clock(t, withSeconds)) || clock(t, withSeconds);
    };
    paint();
    el.style.fontVariantNumeric = 'tabular-nums';
    if ('tick' in d) every([1000, 1000], paint);
    return { el, type: 'time' };
}

/* ---------- feed ---------- */
const generators = {
    threats() {
        return {
            time: clock(new Date()),
            attack: rnd.pick(['DDoS Attack', 'SQL Injection', 'Port Scanning', 'Brute Force', 'XSS Attack', 'Botnet Callback', 'Malware C2 Beacon', 'SSH Brute Force', 'DNS Tunneling', 'Credential Stuffing', 'Path Traversal', 'RDP Probe']),
            ip: rnd.ip(),
            status: 'BLOCKED',
            port: String(rnd.pick([22, 23, 80, 443, 445, 3389, 8080, 3306, 5900, 21])),
        };
    },
};

function setupFeed(el) {
    const d = el.dataset;
    const tpl = el.querySelector(':scope > template[data-live-template]');
    const rows = () => Array.from(el.children).filter((c) => c.tagName !== 'TEMPLATE');
    const first = tpl ? tpl.content.firstElementChild : rows()[0];
    if (!first) return null;
    const item = {
        el, type: 'feed', tpl, proto: first.cloneNode(true),
        max: num(d.max, Math.max(rows().length, 1)),
        interval: rnd.range(d.interval, [6000, 12000]),
        gen: generators[d.feed || 'threats'] || generators.threats,
        bump: (d.bump || '').split(',').map((s) => s.trim()).filter(Boolean),
    };
    // Existing rows: make their times recent (newest first) so the list reads as "now"
    if (d.retime !== 'off') {
        let ago = rnd.int(4, 12);
        rows().forEach((r) => {
            r.querySelectorAll('[data-slot="time"]').forEach((t) => { t.textContent = clock(new Date(Date.now() - ago * 1000)); });
            ago += rnd.int(35, 140);
        });
    }
    return item;
}

function pushRow(item, record) {
    const rec = record || item.gen();
    const row = item.proto.cloneNode(true);
    row.querySelectorAll('[data-slot]').forEach((s) => { if (rec[s.dataset.slot] !== undefined) s.textContent = rec[s.dataset.slot]; });
    row.removeAttribute('id');
    const firstRow = Array.from(item.el.children).find((c) => c.tagName !== 'TEMPLATE');
    item.el.insertBefore(row, firstRow || null);
    if (!reduced()) row.classList.add('lv-feed-in');
    const rows = Array.from(item.el.children).filter((c) => c.tagName !== 'TEMPLATE');
    rows.slice(item.max).forEach((r) => r.remove());
    item.bump.forEach((sel) => document.querySelectorAll(sel).forEach((t) => {
        const it = items.get(t);
        if (it && it.type === 'counter') commit(it, Math.min(it.max, it.value + 1));
    }));
    item.el.dispatchEvent(new CustomEvent('live:change', { bubbles: true, detail: { row, record: rec } }));
    return row;
}

/* ---------- init ---------- */
function setup(el) {
    if (items.has(el)) return items.get(el);
    if (isReal(el)) { console.warn('[live-data] refused: real data element', el); return null; }
    const type = el.dataset.live;
    let item = null;
    if (type === 'counter' || type === 'value' || type === 'percent' || type === 'countup') {
        item = setupNumber(el, type);
        if (!item) return null;
        items.set(el, item);
        setBar(item);
        countUp(item, () => { if (type !== 'countup') every(item.interval, () => tick(item)); });
        return item;
    }
    if (type === 'series') { item = setupSeries(el); if (item) every(item.interval, () => tickSeries(item)); }
    else if (type === 'time') item = setupTime(el);
    else if (type === 'feed') { item = setupFeed(el); if (item) every(item.interval, () => pushRow(item)); }
    if (item) items.set(el, item);
    return item;
}

function init(root = document) {
    root.querySelectorAll('[data-live]').forEach(setup);
}

const LiveData = {
    init,
    get: (el) => (items.get(el) || {}).value,
    set(el, value) { const it = items.get(el) || setup(el); if (it && 'value' in it) commit(it, value); },
    push(el, record) { const it = items.get(el) || setup(el); return it && it.type === 'feed' ? pushRow(it, record) : null; },
    register(name, fn) { generators[name] = fn; },
    pause: pauseAll,
    resume: resumeAll,
    random: rnd,
    clock,
    format,
    reduced,
};
window.LiveData = LiveData;

function boot() {
    init(document);
    document.dispatchEvent(new CustomEvent('live:ready'));
}
if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', boot);
else boot();

export default LiveData;

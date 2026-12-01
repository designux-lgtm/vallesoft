<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Certificates Slider</title>

<style>
    *,
    *::before,
    *::after { margin: 0; padding: 0; box-sizing: border-box; }

    :root {
        --accent: #00bfa6;
        --bg: #111;
    }

    body {
        background:
            radial-gradient(60% 50% at 50% 38%, rgba(0, 191, 166, 0.14), transparent 70%),
            var(--bg);
        color: #fff;
        font-family: system-ui, -apple-system, "Segoe UI", Roboto, sans-serif;
        min-height: 100vh;
        min-height: 100dvh;
        overflow-x: hidden;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 20px 16px;
    }

    .slider-wrap {
        width: 100%;
        max-width: 1400px;
        margin-inline: auto;
    }

    /* ---------- STAGE ---------- */
    .cards-slider {
        position: relative;
        width: 100%;
        height: 560px;                 /* real height is set by JS */
        touch-action: pan-y;
        user-select: none;
        -webkit-user-select: none;
    }

    /* card width/height are set by JS so every card has EXACTLY the shape of its certificate */
    .card {
        position: absolute;
        top: 50%;
        left: 50%;
        border-radius: clamp(10px, 1.6vw, 16px);
        overflow: hidden;
        cursor: pointer;
        background: #fff;
        border: 1px solid rgba(255, 255, 255, 0.1);
        box-shadow: 0 20px 40px rgba(0, 0, 0, 0.45);
        will-change: transform, opacity, filter;
        transform-origin: center center;
        transition: box-shadow 0.5s ease, border-color 0.5s ease;
    }

    .card img {
        width: 100%;
        height: 100%;
        object-fit: contain;
        display: block;
        pointer-events: none;
        -webkit-user-drag: none;
    }

    /* light sweep on the active card */
    .card::after {
        content: "";
        position: absolute;
        inset: 0;
        background: linear-gradient(115deg, transparent 35%, rgba(255, 255, 255, 0.35) 50%, transparent 65%);
        transform: translateX(-120%);
        pointer-events: none;
    }

    .card.is-active {
        cursor: crosshair;
        border-color: rgba(0, 191, 166, 0.7);
        box-shadow: 0 0 0 1px rgba(0, 191, 166, 0.3),
                    0 0 60px rgba(0, 191, 166, 0.3),
                    0 30px 60px rgba(0, 0, 0, 0.55);
    }

    .card.is-active::after { animation: shine 1.4s 0.35s ease-out 1 forwards; }

    @keyframes shine { to { transform: translateX(120%); } }

    /* ---------- MAGNIFIER LENS (desktop hover) ---------- */
    .lens {
        position: absolute;
        width: 200px;
        height: 200px;
        border-radius: 50%;
        border: 3px solid var(--accent);
        background-color: #fff;
        background-repeat: no-repeat;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.45), inset 0 0 0 2px rgba(255, 255, 255, 0.6);
        pointer-events: none;
        display: none;
        z-index: 5;
    }

    /* ---------- CAPTION ---------- */
    .caption {
        text-align: center;
        margin-top: 10px;
        min-height: 92px;
    }

    .caption .count {
        display: block;
        font-size: 14px;
        letter-spacing: 0.12em;
        color: var(--accent);
        font-variant-numeric: tabular-nums;
    }

    .caption h2 {
        margin-top: 6px;
        font-size: clamp(18px, 3.2vw, 26px);
        font-weight: 600;
        line-height: 1.25;
    }

    .caption p {
        margin-top: 4px;
        font-size: clamp(12px, 2vw, 14px);
        color: rgba(255, 255, 255, 0.6);
    }

    .caption .hint {
        margin-top: 8px;
        font-size: 12px;
        color: rgba(255, 255, 255, 0.4);
    }

    .hint .touch { display: none; }

    @media (hover: none) {
        .hint .mouse { display: none; }
        .hint .touch { display: inline; }
    }

    /* ---------- CONTROLS ---------- */
    .controls {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 16px;
        width: 100%;
        margin-top: 14px;
    }

    .slider-btn {
        flex: none;
        width: 52px;
        height: 52px;
        border: 1px solid rgba(255, 255, 255, 0.2);
        border-radius: 50%;
        background: linear-gradient(145deg, #252525, #111111);
        color: #fff;
        font-size: 25px;
        display: flex;
        justify-content: center;
        align-items: center;
        cursor: pointer;
        transition: background 0.35s ease, border-color 0.35s ease, transform 0.35s ease, box-shadow 0.35s ease;
        box-shadow: 0 5px 18px rgba(0, 0, 0, 0.2);
        -webkit-tap-highlight-color: transparent;
    }

    .slider-btn:hover {
        background: var(--accent);
        border-color: var(--accent);
        transform: scale(1.12);
        box-shadow: 0 5px 20px rgba(0, 191, 166, 0.35);
    }

    .slider-btn:active { transform: scale(0.92); }
    .slider-btn:focus-visible,
    .dot:focus-visible,
    .lb-close:focus-visible { outline: 2px solid var(--accent); outline-offset: 3px; }
    .slider-btn span { display: block; line-height: 1; }

    .dots {
        display: flex;
        flex-wrap: wrap;
        justify-content: center;
        gap: 8px;
    }

    .dot {
        width: 9px;
        height: 9px;
        padding: 0;
        border: 0;
        border-radius: 999px;
        background: rgba(255, 255, 255, 0.28);
        cursor: pointer;
        transition: width 0.4s ease, background 0.4s ease;
    }

    .dot.is-active { width: 28px; background: var(--accent); }

    .progress {
        height: 2px;
        margin-top: 16px;
        background: rgba(255, 255, 255, 0.1);
        border-radius: 2px;
        overflow: hidden;
    }

    .progress span {
        display: block;
        width: 100%;
        height: 100%;
        background: var(--accent);
        transform: scaleX(0);
        transform-origin: left center;
    }

    /* ---------- LIGHTBOX (click to read, click image again to zoom) ---------- */
    .lightbox {
        position: fixed;
        inset: 0;
        z-index: 100;
        display: none;
        padding: 20px;
        background: rgba(0, 0, 0, 0.9);
        backdrop-filter: blur(8px);
        -webkit-backdrop-filter: blur(8px);
        overflow: auto;
        cursor: zoom-out;
    }

    .lightbox.open { display: flex; }

    .lightbox img {
        margin: auto;
        max-width: 100%;
        max-height: calc(100vh - 40px);
        max-height: calc(100dvh - 40px);
        border-radius: 8px;
        box-shadow: 0 30px 80px rgba(0, 0, 0, 0.6);
        background: #fff;
        cursor: zoom-in;
        flex: none;
    }

    .lightbox.zoomed img {
        max-width: none;
        max-height: none;
        cursor: zoom-out;
    }

    .lb-close {
        position: fixed;
        top: 16px;
        right: 16px;
        z-index: 2;
        width: 46px;
        height: 46px;
        border-radius: 50%;
        border: 1px solid rgba(255, 255, 255, 0.3);
        background: rgba(0, 0, 0, 0.65);
        color: #fff;
        font-size: 22px;
        cursor: pointer;
    }

    .lb-tip {
        position: fixed;
        bottom: 14px;
        left: 50%;
        transform: translateX(-50%);
        z-index: 2;
        padding: 6px 14px;
        border-radius: 999px;
        background: rgba(0, 0, 0, 0.65);
        font-size: 12px;
        color: rgba(255, 255, 255, 0.75);
        pointer-events: none;
        white-space: nowrap;
    }

    /* ---------- RESPONSIVE ---------- */
    @media (max-width: 640px) {
        body { padding: 14px 10px; }
        .slider-btn { width: 44px; height: 44px; font-size: 21px; }
        .caption { min-height: 84px; }
        .dot { width: 7px; height: 7px; }
        .dot.is-active { width: 20px; }
    }

    @media (hover: none) {
        .slider-btn:hover {
            background: linear-gradient(145deg, #252525, #111111);
            border-color: rgba(255, 255, 255, 0.2);
            transform: none;
            box-shadow: 0 5px 18px rgba(0, 0, 0, 0.2);
        }
        .slider-btn:active { background: var(--accent); transform: scale(0.92); }
        .card.is-active { cursor: pointer; }
    }

    @media (prefers-reduced-motion: reduce) {
        .card.is-active::after { animation: none; }
    }
</style>
</head>

<body>
<div class="slider-wrap">

    <!-- data-ratio = image width / image height -->
    <div class="cards-slider" id="slider" role="region" aria-roledescription="carousel" aria-label="Company certificates">

        <figure class="card" data-ratio="0.5625" data-title="Certificate of Incorporation" data-sub="Registrar of Companies, NCT of Delhi &amp; Haryana">
            <img src="assets/images/certificate-1.jpg" alt="Certificate of Incorporation" draggable="false">
        </figure>

        <figure class="card" data-ratio="1.594" data-title="PAN Card" data-sub="Income Tax Department, Govt. of India">
            <img src="assets/images/certificate-2.jpg" alt="PAN Card" draggable="false">
        </figure>

        <figure class="card" data-ratio="1.115" data-title="Udyog Aadhaar (MSME)" data-sub="Ministry of Micro, Small &amp; Medium Enterprises">
            <img src="assets/images/certificate-3.jpg" alt="Udyog Aadhaar Registration Certificate" draggable="false">
        </figure>

        <figure class="card" data-ratio="0.712" data-title="NSIC Store Details Certificate" data-sub="National Small Industries Corporation Ltd.">
            <img src="assets/images/certificate-4.jpg" alt="NSIC Store Details Certificate" draggable="false">
        </figure>

        <figure class="card" data-ratio="0.715" data-title="Government Purchase Enlistment" data-sub="National Small Industries Corporation Ltd.">
            <img src="assets/images/certificate-5.jpg" alt="NSIC Government Purchase Enlistment Certificate" draggable="false">
        </figure>

        <figure class="card" data-ratio="1.175" data-title="GST Registration" data-sub="Government of India &amp; Government of Delhi">
            <img src="assets/images/certificate-6.jpg" alt="GST Certificate of Provisional Registration" draggable="false">
        </figure>

        <figure class="card" data-ratio="0.985" data-title="ISO 9001:2015" data-sub="Quality Management System">
            <img src="assets/images/ISO-9001-2015-VS-Design.png" alt="ISO 9001:2015 Certificate" draggable="false">
        </figure>

        <figure class="card" data-ratio="1.023" data-title="ISO/IEC 27001:2013" data-sub="Information Security Management System">
            <img src="assets/images/ISO-IEC-27001-2013-VS-Design.png" alt="ISO/IEC 27001:2013 Certificate" draggable="false">
        </figure>
    </div>

    <div class="caption" aria-live="polite">
        <span class="count" id="count"></span>
        <h2 id="title"></h2>
        <p id="sub"></p>
        <p class="hint">
            <span class="mouse">Hover to magnify · Click to open full size</span>
            <span class="touch">Tap the certificate to read it full size</span>
        </p>
    </div>

    <div class="controls">
        <button id="leftBtn" class="slider-btn" aria-label="Previous certificate" type="button"><span>←</span></button>
        <div class="dots" id="dots"></div>
        <button id="rightBtn" class="slider-btn" aria-label="Next certificate" type="button"><span>→</span></button>
    </div>

    <div class="progress" aria-hidden="true"><span id="bar"></span></div>
</div>

<div class="lightbox" id="lightbox" role="dialog" aria-modal="true" aria-label="Certificate preview">
    <button class="lb-close" id="lbClose" type="button" aria-label="Close preview">✕</button>
    <img id="lbImg" src="" alt="">
    <div class="lb-tip" id="lbTip">Click the certificate to zoom in</div>
</div>

<script src="https://cdn.jsdelivr.net/npm/gsap@3.12.5/dist/gsap.min.js"></script>
<script>
(function () {
    const slider   = document.getElementById("slider");
    const cards    = [...slider.querySelectorAll(".card")];
    const total    = cards.length;
    const titleEl  = document.getElementById("title");
    const subEl    = document.getElementById("sub");
    const countEl  = document.getElementById("count");
    const dotsEl   = document.getElementById("dots");
    const bar      = document.getElementById("bar");
    const lightbox = document.getElementById("lightbox");
    const lbImg    = document.getElementById("lbImg");
    const lbTip    = document.getElementById("lbTip");

    const reduceMotion = window.matchMedia("(prefers-reduced-motion: reduce)").matches;
    const canHover     = window.matchMedia("(hover: hover) and (pointer: fine)").matches;
    const AUTOPLAY_MS  = 6000;          // a bit longer so people can read
    const LENS_SIZE    = 200;
    const LENS_ZOOM    = 2.6;

    let active  = 0;
    let boxW    = 600;                   // biggest card width (used for slot spacing)
    let prevD   = cards.map(() => 99);
    let autoTween = null;
    let paused  = false;

    gsap.set(cards, { xPercent: -50, yPercent: -50 });

    /* ---------- BIG cards: each card fits its certificate's own shape ---------- */
    function sizeCards() {
        const vw = window.innerWidth;
        const vh = window.innerHeight;
        const mobile = vw <= 640;

        const BW = mobile ? vw * 0.82 : Math.min(720, vw * 0.55);
        const BH = mobile ? Math.max(260, Math.min(vh * 0.46, 480))
                          : Math.max(360, Math.min(vh * 0.68, 740));

        boxW = BW;

        cards.forEach(card => {
            const r = parseFloat(card.dataset.ratio);
            let w = BW;
            let h = w / r;
            if (h > BH) { h = BH; w = h * r; }
            card.style.width  = Math.round(w) + "px";
            card.style.height = Math.round(h) + "px";
        });

        slider.style.height = Math.round(BH + 24) + "px";
    }

    /* ---------- dots ---------- */
    const dots = cards.map((_, i) => {
        const b = document.createElement("button");
        b.type = "button";
        b.className = "dot";
        b.setAttribute("aria-label", `Show certificate ${i + 1}`);
        b.addEventListener("click", () => goTo(i));
        dotsEl.appendChild(b);
        return b;
    });

    function distance(i) {
        let d = ((i - active) % total + total) % total;
        if (d > total / 2) d -= total;
        return d;
    }

    /* look of every slot: center / near / far / hidden.
       Side cards are pushed further away and tilted less, so the center one stays the star */
    function slotStyle(d) {
        const mobile = window.innerWidth <= 640;
        const a      = Math.abs(d);
        const s      = Math.sign(d);
        const maxVis = mobile ? 1 : 2;

        if (a === 0) {
            return { x: 0, scale: 1, rotationY: 0, opacity: 1, zIndex: 10, filter: "blur(0px)" };
        }
        if (a > maxVis) {
            return { x: s * boxW * (mobile ? 0.9 : 1.4), scale: 0.5, rotationY: -s * 50,
                     opacity: 0, zIndex: 0, filter: "blur(4px)" };
        }

        const offset = mobile ? [0, 0.78]      : [0, 0.95, 1.4];
        const scale  = mobile ? [1, 0.68]      : [1, 0.62, 0.46];
        const rotate = mobile ? [0, 30]        : [0, 32, 40];
        const alpha  = [1, 0.7, 0.35];
        const blur   = [0, 2, 4];

        return { x: s * boxW * offset[a], scale: scale[a], rotationY: -s * rotate[a],
                 opacity: alpha[a], zIndex: 10 - a * 3, filter: `blur(${blur[a]}px)` };
    }

    function render(animate = true) {
        const hiddenLimit = window.innerWidth <= 640 ? 1 : 2;

        cards.forEach((card, i) => {
            const d      = distance(i);
            const style  = slotStyle(d);
            const hidden = style.opacity === 0;

            card.classList.toggle("is-active", d === 0);
            card.setAttribute("aria-hidden", String(d !== 0));

            const stayHidden = hidden && prevD[i] !== 99 && Math.abs(prevD[i]) > hiddenLimit;

            if (!animate || reduceMotion || stayHidden) {
                gsap.set(card, { ...style, transformPerspective: 1300 });
            } else {
                gsap.to(card, {
                    ...style,
                    transformPerspective: 1300,
                    duration: 1,
                    ease: "power3.inOut",
                    overwrite: true
                });
            }
            prevD[i] = d;
        });

        dots.forEach((dot, i) => dot.classList.toggle("is-active", i === active));
        updateCaption(animate);
        restartAutoplay();
    }

    function updateCaption(animate) {
        const card = cards[active];
        countEl.textContent = `${String(active + 1).padStart(2, "0")} / ${String(total).padStart(2, "0")}`;
        titleEl.textContent = card.dataset.title;
        subEl.innerHTML     = card.dataset.sub;

        if (animate && !reduceMotion) {
            gsap.fromTo([countEl, titleEl, subEl],
                { y: 14, opacity: 0 },
                { y: 0, opacity: 1, duration: 0.6, ease: "power2.out", stagger: 0.07, overwrite: true });
        }
    }

    function goTo(i) { active = ((i % total) + total) % total; render(true); }
    function next()  { goTo(active + 1); }
    function prev()  { goTo(active - 1); }

    /* ---------- Autoplay ---------- */
    function restartAutoplay() {
        if (autoTween) autoTween.kill();
        gsap.set(bar, { scaleX: 0 });
        if (reduceMotion) return;

        autoTween = gsap.to(bar, {
            scaleX: 1,
            duration: AUTOPLAY_MS / 1000,
            ease: "none",
            onComplete: next
        });
        if (paused) autoTween.pause();
    }

    function pauseAuto()  { paused = true;  if (autoTween) autoTween.pause(); }
    function resumeAuto() { paused = false; if (autoTween && !lightbox.classList.contains("open")) autoTween.resume(); }

    slider.addEventListener("mouseenter", pauseAuto);
    slider.addEventListener("mouseleave", resumeAuto);

    /* ---------- Buttons / keyboard ---------- */
    document.getElementById("leftBtn").addEventListener("click", prev);
    document.getElementById("rightBtn").addEventListener("click", next);

    document.addEventListener("keydown", (e) => {
        if (lightbox.classList.contains("open")) {
            if (e.key === "Escape") closeLightbox();
            return;
        }
        if (e.key === "ArrowLeft")  prev();
        if (e.key === "ArrowRight") next();
    });

    /* ---------- Swipe / drag ---------- */
    let startX = null;
    let moved  = false;

    slider.addEventListener("pointerdown", (e) => { startX = e.clientX; moved = false; pauseAuto(); });

    window.addEventListener("pointerup", (e) => {
        if (startX === null) return;
        const diff = e.clientX - startX;
        startX = null;

        if (Math.abs(diff) > 50) {
            moved = true;
            diff < 0 ? next() : prev();
        }
        if (!slider.matches(":hover")) resumeAuto();
    });

    window.addEventListener("pointercancel", () => { startX = null; });

    /* ---------- Click: side card -> center, center card -> full size ---------- */
    cards.forEach((card, i) => {
        card.addEventListener("click", () => {
            if (moved) { moved = false; return; }
            if (i === active) openLightbox();
            else goTo(i);
        });
    });

    /* ---------- Magnifier lens (mouse only) ---------- */
    if (canHover) {
        const lens = document.createElement("div");
        lens.className = "lens";
        lens.style.width = lens.style.height = LENS_SIZE + "px";

        cards.forEach(card => {
            const img = card.querySelector("img");

            card.addEventListener("mousemove", (e) => {
                if (!card.classList.contains("is-active")) return;

                const r = card.getBoundingClientRect();
                const x = e.clientX - r.left;
                const y = e.clientY - r.top;

                if (lens.parentNode !== card) card.appendChild(lens);

                lens.style.display = "block";
                lens.style.left = (x - LENS_SIZE / 2) + "px";
                lens.style.top  = (y - LENS_SIZE / 2) + "px";
                lens.style.backgroundImage    = `url("${img.getAttribute("src")}")`;
                lens.style.backgroundSize     = `${r.width * LENS_ZOOM}px ${r.height * LENS_ZOOM}px`;
                lens.style.backgroundPosition = `${-(x * LENS_ZOOM - LENS_SIZE / 2)}px ${-(y * LENS_ZOOM - LENS_SIZE / 2)}px`;
            });

            card.addEventListener("mouseleave", () => { lens.style.display = "none"; });
        });
    }

    /* ---------- Lightbox: fit to screen, click image to zoom to full resolution ---------- */
    function openLightbox() {
        const img = cards[active].querySelector("img");
        lbImg.src = img.src;
        lbImg.alt = img.alt;
        lbImg.style.width = "";
        lightbox.classList.remove("zoomed");
        lbTip.textContent = "Click the certificate to zoom in";
        lightbox.classList.add("open");
        lightbox.scrollTo(0, 0);
        pauseAuto();

        if (!reduceMotion) {
            gsap.fromTo(lightbox, { opacity: 0 }, { opacity: 1, duration: 0.3 });
            gsap.fromTo(lbImg, { scale: 0.88, y: 20 }, { scale: 1, y: 0, duration: 0.45, ease: "power3.out" });
        }
        document.getElementById("lbClose").focus();
    }

    function toggleZoom(e) {
        const rect = lbImg.getBoundingClientRect();
        const fx = (e.clientX - rect.left) / rect.width;
        const fy = (e.clientY - rect.top) / rect.height;

        if (lightbox.classList.contains("zoomed")) {
            lightbox.classList.remove("zoomed");
            lbImg.style.width = "";
            lbTip.textContent = "Click the certificate to zoom in";
            return;
        }

        lightbox.classList.add("zoomed");
        lbImg.style.width = Math.max(lbImg.naturalWidth, window.innerWidth * 1.8) + "px";
        lbTip.textContent = "Scroll or drag to read · Click to zoom out";

        /* keep the clicked spot in the middle of the screen */
        const w = lbImg.getBoundingClientRect().width;
        const h = lbImg.getBoundingClientRect().height;
        lightbox.scrollLeft = fx * w - window.innerWidth / 2;
        lightbox.scrollTop  = fy * h - window.innerHeight / 2;
    }

    function closeLightbox() {
        const done = () => {
            lightbox.classList.remove("open", "zoomed");
            lbImg.style.width = "";
            resumeAuto();
        };
        if (reduceMotion) return done();
        gsap.to(lightbox, { opacity: 0, duration: 0.25, onComplete: done });
    }

    lightbox.addEventListener("click", (e) => {
        if (e.target === lbImg) toggleZoom(e);
        else closeLightbox();
    });

    document.getElementById("lbClose").addEventListener("click", (e) => { e.stopPropagation(); closeLightbox(); });

    /* ---------- Resize ---------- */
    let resizeTimer;
    window.addEventListener("resize", () => {
        clearTimeout(resizeTimer);
        resizeTimer = setTimeout(() => { sizeCards(); render(false); }, 120);
    });

    /* ---------- Intro ---------- */
    sizeCards();
    render(false);

    if (!reduceMotion) {
        gsap.from(cards, {
            x: 0, scale: 0.4, rotationY: 0, opacity: 0,
            duration: 1.1,
            ease: "power3.out",
            stagger: { each: 0.07, from: "center" }
        });
        gsap.from(".controls, .progress", { y: 20, opacity: 0, duration: 0.7, delay: 0.5 });
    }
})();
</script>
</body>
</html>

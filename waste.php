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
        --card-w: min(calc(58vh * 0.78), 400px, 66vw);   /* responsive card width */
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
        padding: 24px 16px;
    }

    .slider-wrap {
        width: 100%;
        max-width: 1200px;
        margin-inline: auto;
    }

    /* ---------- STAGE ---------- */
    .cards-slider {
        position: relative;
        width: 100%;
        height: calc(var(--card-w) / 0.78 + 24px);
        touch-action: pan-y;
        user-select: none;
        -webkit-user-select: none;
    }

    .card {
        position: absolute;
        top: 50%;
        left: 50%;
        width: var(--card-w);
        aspect-ratio: 0.78 / 1;
        margin-left: calc(var(--card-w) / -2);
        margin-top: calc(var(--card-w) / 0.78 / -2);
        border-radius: clamp(14px, 2.2vw, 22px);
        overflow: hidden;
        cursor: pointer;
        background: #1a1a1a;
        border: 1px solid rgba(255, 255, 255, 0.08);
        box-shadow: 0 20px 40px rgba(0, 0, 0, 0.45);
        will-change: transform, opacity, filter;
        transform-origin: center center;
        transition: box-shadow 0.5s ease, border-color 0.5s ease;
    }

    /* blurred copy of the same certificate fills empty space (any aspect ratio looks good) */
    .card::before {
        content: "";
        position: absolute;
        inset: -20px;
        background: var(--bg-img) center / cover no-repeat;
        filter: blur(22px) brightness(0.55) saturate(1.2);
    }

    .card img {
        position: relative;
        width: 100%;
        height: 100%;
        object-fit: contain;
        display: block;
        padding: 10px;
        pointer-events: none;
        -webkit-user-drag: none;
    }

    /* glossy light sweep on the active card */
    .card::after {
        content: "";
        position: absolute;
        inset: 0;
        background: linear-gradient(115deg, transparent 35%, rgba(255, 255, 255, 0.16) 50%, transparent 65%);
        transform: translateX(-120%);
        pointer-events: none;
    }

    .card.is-active {
        cursor: zoom-in;
        border-color: rgba(0, 191, 166, 0.55);
        box-shadow: 0 0 0 1px rgba(0, 191, 166, 0.25),
                    0 0 60px rgba(0, 191, 166, 0.28),
                    0 30px 60px rgba(0, 0, 0, 0.55);
    }

    .card.is-active::after { animation: shine 1.4s 0.35s ease-out 1 forwards; }

    @keyframes shine { to { transform: translateX(120%); } }

    /* ---------- CAPTION ---------- */
    .caption {
        text-align: center;
        margin-top: 14px;
        min-height: 72px;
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

    /* ---------- CONTROLS ---------- */
    .controls {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 16px;
        width: 100%;
        margin-top: 18px;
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
        margin-top: 18px;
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

    /* ---------- LIGHTBOX ---------- */
    .lightbox {
        position: fixed;
        inset: 0;
        z-index: 100;
        display: none;
        align-items: center;
        justify-content: center;
        padding: 20px;
        background: rgba(0, 0, 0, 0.88);
        backdrop-filter: blur(8px);
        -webkit-backdrop-filter: blur(8px);
        cursor: zoom-out;
    }

    .lightbox.open { display: flex; }

    .lightbox img {
        max-width: 100%;
        max-height: 100%;
        border-radius: 10px;
        box-shadow: 0 30px 80px rgba(0, 0, 0, 0.6);
        background: #fff;
    }

    .lb-close {
        position: absolute;
        top: 16px;
        right: 16px;
        width: 44px;
        height: 44px;
        border-radius: 50%;
        border: 1px solid rgba(255, 255, 255, 0.25);
        background: rgba(0, 0, 0, 0.5);
        color: #fff;
        font-size: 22px;
        cursor: pointer;
    }

    /* ---------- RESPONSIVE ---------- */
    @media (max-width: 640px) {
        :root { --card-w: min(calc(52vh * 0.78), 68vw); }
        .slider-btn { width: 44px; height: 44px; font-size: 21px; }
        .controls { margin-top: 12px; }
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
    }

    @media (prefers-reduced-motion: reduce) {
        .card.is-active::after { animation: none; }
    }
</style>
</head>

<body>
<div class="slider-wrap">

    <div class="cards-slider" id="slider" role="region" aria-roledescription="carousel" aria-label="Company certificates">

        <figure class="card" data-title="Certificate of Incorporation" data-sub="Registrar of Companies, NCT of Delhi &amp; Haryana">
            <img src="assets/images/certificate-1.jpg" alt="Certificate of Incorporation" draggable="false">
        </figure>

        <figure class="card" data-title="PAN Card" data-sub="Income Tax Department, Govt. of India">
            <img src="assets/images/certificate-2.jpg" alt="PAN Card" draggable="false">
        </figure>

        <figure class="card" data-title="Udyog Aadhaar (MSME)" data-sub="Ministry of Micro, Small &amp; Medium Enterprises">
            <img src="assets/images/certificate-3.jpg" alt="Udyog Aadhaar Registration Certificate" draggable="false">
        </figure>

        <figure class="card" data-title="NSIC Store Details Certificate" data-sub="National Small Industries Corporation Ltd.">
            <img src="assets/images/certificate-4.jpg" alt="NSIC Store Details Certificate" draggable="false">
        </figure>

        <figure class="card" data-title="Government Purchase Enlistment" data-sub="National Small Industries Corporation Ltd.">
            <img src="assets/images/certificate-5.jpg" alt="NSIC Government Purchase Enlistment Certificate" draggable="false">
        </figure>

        <figure class="card" data-title="GST Registration" data-sub="Government of India &amp; Government of Delhi">
            <img src="assets/images/certificate-6.jpg" alt="GST Certificate of Provisional Registration" draggable="false">
        </figure>

        <figure class="card" data-title="ISO 9001:2015" data-sub="Quality Management System">
            <img src="assets/images/ISO-9001-2015-VS-Design.png" alt="ISO 9001:2015 Certificate" draggable="false">
        </figure>

        <figure class="card" data-title="ISO/IEC 27001:2013" data-sub="Information Security Management System">
            <img src="assets/images/ISO-IEC-27001-2013-VS-Design.png" alt="ISO/IEC 27001:2013 Certificate" draggable="false">
        </figure>
    </div>

    <div class="caption" aria-live="polite">
        <span class="count" id="count"></span>
        <h2 id="title"></h2>
        <p id="sub"></p>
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

    const reduceMotion = window.matchMedia("(prefers-reduced-motion: reduce)").matches;
    const AUTOPLAY_MS  = 4500;

    let active = 0;
    let prevD  = cards.map(() => 99);
    let autoTween = null;
    let paused = false;

    /* blurred background copy for every card */
    cards.forEach(card => {
        const src = card.querySelector("img").getAttribute("src");
        card.style.setProperty("--bg-img", `url("${src}")`);
    });

    /* dots */
    const dots = cards.map((_, i) => {
        const b = document.createElement("button");
        b.type = "button";
        b.className = "dot";
        b.setAttribute("aria-label", `Show certificate ${i + 1}`);
        b.addEventListener("click", () => goTo(i));
        dotsEl.appendChild(b);
        return b;
    });

    /* shortest signed distance from active card (-4 ... +3 for 8 cards) */
    function distance(i) {
        let d = ((i - active) % total + total) % total;
        if (d > total / 2) d -= total;
        return d;
    }

    /* look of every slot: center / near sides / far sides / hidden */
    function slotStyle(d) {
        const W      = cards[0].offsetWidth;
        const mobile = window.innerWidth <= 640;
        const a      = Math.abs(d);
        const s      = Math.sign(d);
        const maxVis = mobile ? 1 : 2;

        if (a === 0) {
            return { x: 0, scale: 1, rotationY: 0, opacity: 1, zIndex: 10, filter: "blur(0px)" };
        }
        if (a > maxVis) {
            return { x: s * W * (mobile ? 0.85 : 1.35), scale: 0.5, rotationY: -s * 50,
                     opacity: 0, zIndex: 0, filter: "blur(4px)" };
        }

        const offset = mobile ? [0, 0.66]        : [0, 0.76, 1.18];
        const scale  = mobile ? [1, 0.78]        : [1, 0.82, 0.64];
        const rotate = mobile ? [0, 34]          : [0, 34, 44];
        const alpha  = [1, 0.8, 0.45];
        const blur   = [0, 1.5, 3];

        return { x: s * W * offset[a], scale: scale[a], rotationY: -s * rotate[a],
                 opacity: alpha[a], zIndex: 10 - a * 3, filter: `blur(${blur[a]}px)` };
    }

    function render(animate = true) {
        cards.forEach((card, i) => {
            const d      = distance(i);
            const style  = slotStyle(d);
            const hidden = style.opacity === 0;

            card.classList.toggle("is-active", d === 0);
            card.setAttribute("aria-hidden", String(d !== 0));

            /* cards that stay hidden are only repositioned (no flying across the stage) */
            const stayHidden = hidden && prevD[i] !== 99 && Math.abs(prevD[i]) > (window.innerWidth <= 640 ? 1 : 2);

            if (!animate || reduceMotion || stayHidden) {
                gsap.set(card, { ...style, transformPerspective: 1100 });
            } else {
                gsap.to(card, {
                    ...style,
                    transformPerspective: 1100,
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

    function goTo(i)  { active = ((i % total) + total) % total; render(true); }
    function next()   { goTo(active + 1); }
    function prev()   { goTo(active - 1); }

    /* ---------- Autoplay with progress bar ---------- */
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
        if (e.key === "Enter" && document.activeElement === document.body) openLightbox();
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

    /* ---------- Click: side card -> center, center card -> zoom ---------- */
    cards.forEach((card, i) => {
        card.addEventListener("click", () => {
            if (moved) { moved = false; return; }
            if (i === active) openLightbox();
            else goTo(i);
        });
    });

    /* ---------- Lightbox ---------- */
    function openLightbox() {
        const img = cards[active].querySelector("img");
        lbImg.src = img.src;
        lbImg.alt = img.alt;
        lightbox.classList.add("open");
        pauseAuto();
        if (!reduceMotion) {
            gsap.fromTo(lightbox, { opacity: 0 }, { opacity: 1, duration: 0.3 });
            gsap.fromTo(lbImg, { scale: 0.85, y: 20 }, { scale: 1, y: 0, duration: 0.45, ease: "power3.out" });
        }
        document.getElementById("lbClose").focus();
    }

    function closeLightbox() {
        const done = () => { lightbox.classList.remove("open"); resumeAuto(); };
        if (reduceMotion) return done();
        gsap.to(lightbox, { opacity: 0, duration: 0.25, onComplete: done });
    }

    lightbox.addEventListener("click", closeLightbox);
    document.getElementById("lbClose").addEventListener("click", (e) => { e.stopPropagation(); closeLightbox(); });

    /* ---------- Resize ---------- */
    let resizeTimer;
    window.addEventListener("resize", () => {
        clearTimeout(resizeTimer);
        resizeTimer = setTimeout(() => render(false), 120);
    });

    /* ---------- Intro: cards fly out from the center once ---------- */
    function intro() {
        render(false);
        if (reduceMotion) return;

        gsap.from(cards, {
            x: 0, scale: 0.4, rotationY: 0, opacity: 0,
            duration: 1.1,
            ease: "power3.out",
            stagger: { each: 0.07, from: "center" }
        });
        gsap.from(".controls, .progress", { y: 20, opacity: 0, duration: 0.7, delay: 0.5 });
    }

    intro();
})();
</script>
</body>
</html>

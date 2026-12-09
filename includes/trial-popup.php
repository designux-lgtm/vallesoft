<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>VSCRM Free Trial Popup</title>
  <link rel="stylesheet" href="assets/css/custom.css">

  <style>
    :root {
      --brand: #e0531a;
      --brand-2: #ff7a3d;
      --dark: #4a1a07;
      --dark-2: #2a0e04;
      --ink: #1d1410;
      --muted: #6b5a52;
      --line: #e7dcd6;
      --ok: #2e9d5b;
      --bad: #d32f2f;
      --font: "Segoe UI", Arial, Helvetica, sans-serif;
    }

    * {
      box-sizing: border-box
    }


    .open-btn {
      padding: 12px 22px;
      border: 0;
      border-radius: 99px;
      background: var(--brand);
      color: #fff;
      font: 600 15px var(--font);
      cursor: pointer
    }

    /* ===== Bootstrap Modal wrapper ===== */
    #vs.modal {
      padding: 12px 0;
    }

    #vs .modal-dialog {
      width: calc(100% - 24px);
      max-width: 900px;
      margin: 12px auto;
    }

    #vs .modal-content {
      background: transparent;
      border: 0;
      border-radius: 24px;
      overflow: visible;
    }

    #vs.fade .modal-dialog {
      transform: translateY(30px) scale(.94);
      transition: transform .55s cubic-bezier(.2, .9, .25, 1.15);
    }

    #vs.show .modal-dialog {
      transform: none;
    }

    .modal-backdrop.show {
      opacity: 1;
      background: radial-gradient(circle at 50% 40%, rgba(90, 32, 10, .7), rgba(15, 5, 1, .85));
      backdrop-filter: blur(10px);
    }

    .card {
      width: 100%;
      margin: 0;
      position: relative;
      display: grid;
      grid-template-columns: 1fr 1.08fr;
      border-radius: 24px;
      overflow: hidden;
      background: #fff;
      box-shadow: 0 50px 100px -20px rgba(0, 0, 0, .65), 0 0 0 1px rgba(255, 255, 255, .1);
      max-height: calc(100dvh - 24px);
      overflow-y: auto
    }

    .x {
      position: absolute;
      top: -14px;
      right: -6px;
      z-index: 5;
      width: 38px;
      height: 38px;
      border: 0;
      border-radius: 50%;
      background: #fff;
      color: var(--brand);
      box-shadow: 0 6px 18px rgba(0, 0, 0, .3);
      cursor: pointer;
      display: grid;
      place-items: center;
      transition: transform .3s, background .2s, color .2s
    }

    .x:hover {
      transform: rotate(90deg);
      background: var(--brand);
      color: #fff
    }

    .x svg {
      width: 18px;
      height: 18px
    }


    .info {
      position: relative;
      isolation: isolate;
      padding: 34px 30px;
      color: #fff;
      overflow: hidden;
      display: flex;
      flex-direction: column;
      background: #101a2b;

    }

    .info::before,
    .info::after {
      content: "";
      position: absolute;
      z-index: -2;
      border-radius: 50%;
      filter: blur(50px);
      animation: drift 9s ease-in-out infinite alternate
    }

    @keyframes drift {
      to {
        transform: translate(-30px, 30px) scale(1.15)
      }
    }



    .grid-popup {
      position: absolute;
      inset: 0;
      z-index: -1;
      opacity: .07;
      pointer-events: none;
      background: linear-gradient(#fff 1px, transparent 1px) 0 0/26px 26px, linear-gradient(90deg, #fff 1px, transparent 1px) 0 0/26px 26px;
      mask: linear-gradient(#000, transparent 75%)
    }

    .logo {
      display: inline-flex;
      align-items: center;
      gap: 10px;
      margin-bottom: 22px
    }

    .logo b {
      display: grid;
      place-items: center;
      width: 44px;
      height: 44px;
      border-radius: 12px;
      background: linear-gradient(135deg, var(--brand-2), var(--brand));
      font: 800 18px var(--font);
      letter-spacing: -1px;
      box-shadow: 0 8px 20px -6px rgba(255, 122, 61, .8)
    }

    .logo span {
      font: 800 24px var(--font);
      letter-spacing: 3px
    }

    .info h2 {
      margin: 0 0 16px;
      font-size: 17px;
      line-height: 1.4;
      font-weight: 600;
      color: #ffe9de
    }

    .pill {

      margin-bottom: 16px
    }

    .pill i {
      width: 8px;
      height: 8px;
      border-radius: 50%;
      background: #fff;
      animation: pulse 1.6s infinite
    }

    @keyframes pulse {
      0% {
        box-shadow: 0 0 0 0 rgba(255, 255, 255, .8)
      }

      100% {
        box-shadow: 0 0 0 10px rgba(255, 255, 255, 0)
      }
    }

    .info p {
      margin: 0 0 10px;
      font-size: 14px;
      line-height: 1.6;
      color: #f6d9cb
    }

    .devices {
      display: flex;
      gap: 8px;
      margin: 14px 0 18px;
      flex-wrap: wrap
    }

    .devices span {
      display: flex;
      align-items: center;
      gap: 6px;
      padding: 6px 12px;
      border-radius: 99px;
      font-size: 12px;
      font-weight: 600;
      background: rgba(255, 255, 255, .1);
      border: 1px solid rgba(255, 255, 255, .18);
      backdrop-filter: blur(6px)
    }

    .devices svg {
      width: 14px;
      height: 14px
    }



    @keyframes float {
      50% {
        transform: translateY(-8px)
      }
    }

    @keyframes grow {
      from {
        transform: scaleY(.6)
      }
    }

    /* ===== Right ===== */
    .form-side {
      position: relative;
      padding: 40px 34px 30px;
      background: linear-gradient(180deg, #fff, #fff8f4);
      align-content: center;
    }

    .prog {
      position: absolute;
      left: 0;
      top: 0;
      height: 4px;
      width: 100%;
      background: #f3e4dc
    }

    .prog i {
      display: block;
      height: 100%;
      width: 0;
      background: linear-gradient(90deg, var(--brand), var(--brand-2));
      border-radius: 0 4px 4px 0;
      transition: width .45s cubic-bezier(.3, .9, .3, 1)
    }

    .form-side h3 {
      margin: 0 0 4px;
      font-size: 25px;
      font-weight: 800;
      letter-spacing: -.3px;
      color: var(--dark)
    }

    .form-side h3::after {
      content: "";
      display: block;
      width: 54px;
      height: 4px;
      border-radius: 4px;
      margin-top: 8px;
      background: linear-gradient(90deg, var(--brand), var(--brand-2))
    }

    #vs form {
      margin-top: 22px
    }

    .f {
      position: relative;
      margin-bottom: 14px;
      animation: rise .55s cubic-bezier(.2, .9, .3, 1) both;
      animation-delay: calc(var(--i, 0)*70ms + 150ms)
    }

    @keyframes rise {
      from {
        opacity: 0;
        transform: translateY(14px)
      }
    }

    .f input {
      width: 100%;
      height: 52px;
      padding: 18px 44px 0 46px;
      font: 500 15px var(--font);
      color: var(--ink);
      background: #fff;
      border: 1.5px solid var(--line);
      border-radius: 14px;
      transition: border-color .2s, box-shadow .2s;
      outline: 0
    }

    .f label {
      position: absolute;
      left: 46px;
      top: 16px;
      font-size: 15px;
      color: #948279;
      pointer-events: none;
      transition: .2s;
      transform-origin: left;
      white-space: nowrap
    }

    .f input:focus+label,
    .f input:not(:placeholder-shown)+label {
      transform: translateY(-10px) scale(.74);
      color: var(--brand);
      font-weight: 600
    }

    .f input:focus {
      border-color: var(--brand);
      box-shadow: 0 0 0 4px rgba(224, 83, 26, .15)
    }

    .f .ic {
      position: absolute;
      left: 15px;
      top: 15px;
      width: 21px;
      height: 21px;
      color: #b3a29a;
      transition: color .2s, transform .3s
    }

    .f input:focus~.ic {
      color: var(--brand);
      transform: scale(1.12)
    }

    .f .ck {
      position: absolute;
      right: 14px;
      top: 16px;
      width: 20px;
      height: 20px;
      color: var(--ok);
      opacity: 0;
      transform: scale(.4);
      transition: .25s
    }

    .f.touched input:valid~.ck {
      opacity: 1;
      transform: none
    }

    .f.touched input:invalid {
      border-color: var(--bad)
    }

    .err {
      display: none;
      margin: 4px 0 0 4px;
      font-size: 12px;
      color: var(--bad)
    }

    .f.touched input:invalid~.err {
      display: block
    }

    .hp {
      position: absolute !important;
      left: -9999px;
      width: 1px;
      height: 1px;
      opacity: 0
    }

    .cap {
      display: grid;
      grid-template-columns: 1fr 112px 48px;
      gap: 10px;
      align-items: start;
      margin-bottom: 6px
    }

    .cap .f {
      margin: 0
    }

    .cap .f input {
      padding-left: 16px
    }

    .cap .f label {
      left: 16px
    }

    .cap canvas {
      width: 112px;
      height: 52px;
      border-radius: 14px;
      border: 1.5px solid var(--line);
      background: #f6e6de
    }

    .rf {
      width: 48px;
      height: 52px;
      border: 0;
      border-radius: 14px;
      background: var(--dark);
      color: #fff;
      cursor: pointer;
      display: grid;
      place-items: center;
      transition: background .2s
    }

    .rf:hover {
      background: var(--brand)
    }

    .rf svg {
      width: 22px;
      height: 22px;
      transition: transform .5s
    }

    .rf.spin svg {
      transform: rotate(360deg)
    }

    .go {
      position: relative;
      display: flex;
      align-items: center;
      justify-content: center;
      gap: 10px;
      width: 100%;
      margin-top: 18px;
      height: 56px;
      border: 0;
      border-radius: 99px;
      overflow: hidden;
      cursor: pointer;
      font: 700 16px var(--font);
      color: #fff;
      background: linear-gradient(135deg, var(--brand-2), var(--brand) 55%, #c13e0d);
      box-shadow: 0 14px 28px -10px rgba(224, 83, 26, .85);
      transition: transform .2s, box-shadow .2s;
      animation: rise .55s .5s both
    }

    .go::before {
      content: "";
      position: absolute;
      inset: 0;
      background: linear-gradient(110deg, transparent 30%, rgba(255, 255, 255, .45) 50%, transparent 70%);
      transform: translateX(-120%);
      animation: sheen 3.2s 1.2s infinite
    }

    @keyframes sheen {

      40%,
      100% {
        transform: translateX(120%)
      }
    }

    .go:hover {
      transform: translateY(-2px);
      box-shadow: 0 18px 32px -10px rgba(224, 83, 26, .95)
    }

    .go:active {
      transform: scale(.985)
    }

    .go svg {
      width: 20px;
      height: 20px;
      transition: transform .25s
    }

    .go:hover svg {
      transform: translateX(5px)
    }

    .go.busy {
      pointer-events: none;
      opacity: .85
    }

    .go.busy svg {
      display: none
    }

    .go.busy::after {
      content: "";
      width: 20px;
      height: 20px;
      border-radius: 50%;
      border: 3px solid rgba(255, 255, 255, .4);
      border-top-color: #fff;
      animation: sp .7s linear infinite
    }

    @keyframes sp {
      to {
        transform: rotate(360deg)
      }
    }

    .safe {
      margin: 14px 0 0;
      text-align: center;
      font-size: 12px;
      color: var(--muted)
    }

    .shake {
      animation: shake .45s
    }

    @keyframes shake {

      20%,
      60% {
        transform: translateX(-8px)
      }

      40%,
      80% {
        transform: translateX(8px)
      }
    }

    /* Success */
    .done {
      display: none;
      text-align: center;
      padding:10px 24px;
    }

    .done.show {
      display: block;
      animation: pop .5s cubic-bezier(.2, .9, .3, 1.3);
      justify-items: center;
    }

    @keyframes pop {
      from {
        opacity: 0;
        transform: scale(.85)
      }
    }

    .done svg {
      width: 96px;
      height: 96px
    }

    .done circle {
      fill: none;
      stroke: var(--ok);
      stroke-width: 4;
      stroke-dasharray: 166;
      stroke-dashoffset: 166;
      animation: dr .7s .1s forwards
    }

    .done path {
      fill: none;
      stroke: var(--ok);
      stroke-width: 5;
      stroke-linecap: round;
      stroke-linejoin: round;
      stroke-dasharray: 50;
      stroke-dashoffset: 50;
      animation: dr .4s .7s forwards
    }

    @keyframes dr {
      to {
        stroke-dashoffset: 0
      }
    }

    .done h4 {
      margin: 14px 0 6px;
      font-size: 23px;
      color: var(--dark)
    }

    .done p {
      margin: 0;
      color: var(--muted);
      line-height: 1.6;
      font-size: 14px
    }

    .form-side.ok form,
    .form-side.ok h3 {
      display: none
    }

    #fx {
      position: absolute;
      inset: 0;
      width: 100%;
      height: 100%;
      pointer-events: none;
      z-index: 4
    }

    @media(max-width:760px) {
      #vs .modal-dialog {
        width: calc(100% - 20px);
        margin: 10px auto;
      }

      .card {
        grid-template-columns: 1fr
      }

      .info {
        padding: 24px 22px
      }


      .devices {
        margin-bottom: 0
      }

      .form-side {
        padding: 32px 22px 24px;
        
      }

      .x {
        top: -12px;
        right: 0
      }
    }

    @media(prefers-reduced-motion:reduce) {

      *,
      *::before,
      *::after {
        animation: none !important;
        transition-duration: .01ms !important
      }
    }
  </style>
</head>

<body>
  <div class="modal fade" id="vs" tabindex="-1" aria-labelledby="t" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
      <div class="modal-content">
        <button class="x" type="button" aria-label="Close" data-bs-dismiss="modal"><svg viewBox="0 0 24 24" fill="none"
            stroke="currentColor" stroke-width="3" stroke-linecap="round">
            <path d="M5 5l14 14M19 5L5 19" />
          </svg></button>
        <div class="card" id="card">
          <canvas id="fx"></canvas>

          <aside class="info" id="info">
            <div class="grid-popup"></div>
            <div class="logo">
              <img class="" src="assets/images/vscrm-logo-new.png" alt="" style="width: 50%;">
            </div>
            <h2 id="t">ValleSoft Customer Relationship Management (VSCRM)</h2>
            <div class="pill"> <span class="w-75 inline-flex items-center gap-2 px-3 py-1.5 rounded-full text-xs font-semibold tracking-[0.18em] uppercase bg-white/5 text-primary border border-[#ffffff1a]">
                <span class="w-1.5 h-1.5 rounded-full bg-primary animate-pulse-glow">
                </span>30 Days Free Trial
              </span></div>
            <p>VSCRM : A fully Customizable customer relationship management software specially for beauty &amp; wellness
              sector</p>
            <p>Work on any device like Desktop, Mobile &amp; Tablet.</p>
            <div class="devices" aria-hidden="true">
              <span><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                  <rect x="3" y="4" width="18" height="12" rx="2" />
                  <path d="M8 20h8M12 16v4" />
                </svg>Desktop</span>
              <span><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                  <rect x="7" y="2" width="10" height="20" rx="2" />
                  <path d="M11 18h2" />
                </svg>Mobile</span>
              <span><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                  <rect x="4" y="3" width="16" height="18" rx="2" />
                  <path d="M11 18h2" />
                </svg>Tablet</span>
            </div>

          </aside>

          <section class="form-side" id="side">
            <div class="stage" aria-hidden="true">
              <div class="laptop" id="lap">
                <div class="screen">
                  <div class="bar"></div>
                  <div class="stats">
                    <div></div>
                    <div></div>
                    <div></div>
                  </div>
                  <div class="chart"><i></i><i></i><i></i><i></i><i></i><i></i></div>
                </div>
                <div class="base"></div>
              </div>
            </div>
            <h3>Register For Free Trial !</h3>
            <form id="f" novalidate>
              <div class="f" style="--i:0">
                <input id="n" name="name" type="text" placeholder=" " autocomplete="name" minlength="2" required>
                <label for="n">Name</label>
                <svg class="ic" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                  stroke-linecap="round">
                  <circle cx="12" cy="8" r="4" />
                  <path d="M4 21c0-4 4-6 8-6s8 2 8 6" />
                </svg>
                <svg class="ck" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3"
                  stroke-linecap="round" stroke-linejoin="round">
                  <path d="M5 13l4 4L19 7" />
                </svg>
                <div class="err">Please enter your name.</div>
              </div>
              <div class="f" style="--i:1">
                <input id="e" name="email" type="email" placeholder=" " autocomplete="email" required>
                <label for="e">Email ID</label>
                <svg class="ic" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                  stroke-linecap="round" stroke-linejoin="round">
                  <rect x="3" y="5" width="18" height="14" rx="2" />
                  <path d="M3 7l9 6 9-6" />
                </svg>
                <svg class="ck" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3"
                  stroke-linecap="round" stroke-linejoin="round">
                  <path d="M5 13l4 4L19 7" />
                </svg>
                <div class="err">Please enter a valid email.</div>
              </div>
              <div class="f" style="--i:2">
                <input id="p" name="phone" type="tel" placeholder=" " autocomplete="tel" pattern="[+0-9\s\-]{8,15}"
                  inputmode="tel" required>
                <label for="p">Phone no</label>
                <svg class="ic" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                  stroke-linecap="round" stroke-linejoin="round">
                  <path d="M5 4h4l2 5-2.5 1.5a11 11 0 0 0 5 5L15 13l5 2v4a2 2 0 0 1-2 2A16 16 0 0 1 3 6a2 2 0 0 1 2-2z" />
                </svg>
                <svg class="ck" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3"
                  stroke-linecap="round" stroke-linejoin="round">
                  <path d="M5 13l4 4L19 7" />
                </svg>
                <div class="err">Please enter a valid phone number.</div>
              </div>
              <input class="hp" name="website" tabindex="-1" autocomplete="off" aria-hidden="true">

              <div class="cap">
                <div class="f" style="--i:3">
                  <input id="c" name="captcha" type="text" placeholder=" " autocomplete="off" required>
                  <label for="c">Enter Captcha</label>
                  <div class="err">Captcha does not match.</div>
                </div>
                <canvas id="cv" width="224" height="104" role="img" aria-label="Captcha image"></canvas>
                <button class="rf" id="rf" type="button" aria-label="Refresh captcha"><svg viewBox="0 0 24 24" fill="none"
                    stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M21 12a9 9 0 0 1-15.5 6.2L3 16" />
                    <path d="M3 12a9 9 0 0 1 15.5-6.2L21 8" />
                    <path d="M21 3v5h-5M3 21v-5h5" />
                  </svg></button>
              </div>

              <button class="go" id="go" type="submit"><span>Start Your Trial</span><svg viewBox="0 0 24 24" fill="none"
                  stroke="currentColor" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round">
                  <path d="M5 12h14M13 6l6 6-6 6" />
                </svg></button>
              <p class="safe">🔒 Your details are safe with us.</p>
            </form>

            <div class="done" id="done" role="status">
              <svg viewBox="0 0 52 52" class="mb-5">
                <circle cx="26" cy="26" r="24" />
                <path d="M14 27l8 8 16-17" />
              </svg>
              <h4>You're all set!</h4>
              <p>Your 30 days free trial request has been received.<br>Our team will contact you shortly.</p>
            </div>
          </section>
        </div>
      </div>
    </div>
  </div>

  <script src="assets/js/bootstrap.bundle.min.js"></script>

  <script>
    const AUTO_OPEN_MS = 3000;
    const ONCE_PER_SESSION = false;
    const SUBMIT_URL = '';

    const $ = id => document.getElementById(id),
      vs = $('vs'),
      f = $('f'),
      cv = $('cv'),
      cin = $('c'),
      side = $('side');
    const popup = bootstrap.Modal.getOrCreateInstance(vs);
    let code = '';

    const fields = Array.from(f.querySelectorAll('.f input'));

    function touch(input) {
      const wrap = input.closest('.f');
      if (wrap) wrap.classList.add('touched');
    }

    function progress() {
      // No progress bar is displayed in this popup design.
    }

    /* Demo captcha. Production me PHP session captcha use karo (canvas ki jagah <img src="captcha.php">) */
    function newCaptcha() {
      const set = 'ABCDEFGHJKLMNPQRSTUVWXYZabcdefghjkmnpqrstuvwxyz23456789';
      code = Array.from({
        length: 6
      }, () => set[Math.random() * set.length | 0]).join('');
      const x = cv.getContext('2d');
      x.fillStyle = '#f6e6de';
      x.fillRect(0, 0, 224, 104);
      for (let i = 0; i < 7; i++) {
        x.strokeStyle = 'rgba(74,26,7,.3)';
        x.lineWidth = 2;
        x.beginPath();
        x.moveTo(Math.random() * 224, Math.random() * 104);
        x.bezierCurveTo(60, Math.random() * 104, 150, Math.random() * 104, Math.random() * 224, Math.random() * 104);
        x.stroke()
      }
      x.font = 'bold 54px Arial';
      x.textBaseline = 'middle';
      [...code].forEach((ch, i) => {
        x.save();
        x.translate(14 + i * 35, 54 + (Math.random() * 10 - 5));
        x.rotate(Math.random() * .6 - .3);
        x.fillStyle = '#4a1a07';
        x.fillText(ch, 0, 0);
        x.restore()
      });
      cin.value = '';
      cin.setCustomValidity('Mismatch');
      progress();
    }
    cin.addEventListener('input', () => cin.setCustomValidity(cin.value === code ? '' : 'Mismatch'));
    $('rf').onclick = e => {
      const b = e.currentTarget;
      b.classList.add('spin');
      setTimeout(() => b.classList.remove('spin'), 500);
      newCaptcha()
    };



    /* Submit */
    f.addEventListener('submit', async e => {
      e.preventDefault();
      fields.forEach(touch);
      const bad = f.querySelector('input:invalid');
      if (bad) {
        side.classList.remove('shake');
        void side.offsetWidth;
        side.classList.add('shake');
        bad.focus();
        return
      }
      const b = $('go');
      b.classList.add('busy');
      try {
        if (f.website.value === '') { // honeypot khali ho tabhi bhejo (bots ko chup-chap ignore)
          if (SUBMIT_URL) {
            const r = await fetch(SUBMIT_URL, {
              method: 'POST',
              body: new FormData(f)
            });
            if (!r.ok) throw 0
          } else await new Promise(r => setTimeout(r, 900));
        }
        side.classList.add('ok');
        $('done').classList.add('show');
        confetti();
        setTimeout(() => popup.hide(), 2000);
      } catch (_) {
        alert('Something went wrong. Please try again.')
      } finally {
        b.classList.remove('busy')
      }
    });

    function confetti() {
      const c = $('fx'),
        x = c.getContext('2d'),
        r = $('card').getBoundingClientRect();
      c.width = r.width;
      c.height = r.height;
      const cols = ['#e0531a', '#ff7a3d', '#4a1a07', '#ffd2bd', '#2e9d5b'];
      const ps = Array.from({
        length: 90
      }, () => ({
        x: c.width * .75,
        y: c.height * .45,
        vx: (Math.random() - .5) * 14,
        vy: -Math.random() * 13 - 3,
        s: Math.random() * 7 + 4,
        a: Math.random() * 6,
        va: Math.random() * .3 - .15,
        c: cols[Math.random() * 5 | 0]
      }));
      let n = 0;
      (function tick() {
        x.clearRect(0, 0, c.width, c.height);
        ps.forEach(p => {
          p.vy += .35;
          p.x += p.vx;
          p.y += p.vy;
          p.a += p.va;
          x.save();
          x.translate(p.x, p.y);
          x.rotate(p.a);
          x.fillStyle = p.c;
          x.fillRect(-p.s / 2, -p.s / 4, p.s, p.s / 2);
          x.restore()
        });
        if (++n < 140) requestAnimationFrame(tick);
        else x.clearRect(0, 0, c.width, c.height)
      })();
    }



    /* Open / close using Bootstrap Modal */
    vs.addEventListener('shown.bs.modal', () => {
      f.reset();
      f.querySelectorAll('.touched').forEach(n => n.classList.remove('touched'));
      side.classList.remove('ok', 'shake');
      $('done').classList.remove('show');
      newCaptcha();
    });

    if (AUTO_OPEN_MS !== null && !(ONCE_PER_SESSION && sessionStorage.getItem('vscrmSeen'))) {
      setTimeout(() => {
        if (!vs.classList.contains('show')) {
          popup.show();
          sessionStorage.setItem('vscrmSeen', '1');
        }
      }, AUTO_OPEN_MS);
    }
  </script>
</body>

</html>
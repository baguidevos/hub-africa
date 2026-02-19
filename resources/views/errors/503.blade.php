<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Maintenance en cours</title>
  <link href="https://fonts.googleapis.com/css2?family=Syne:wght@400;700;800&family=Space+Mono:ital@0;1&display=swap" rel="stylesheet"/>
  <style>
    *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

    :root {
      --bg: #0a0a0f;
      --surface: #111118;
      --accent: #f0e040;
      --accent2: #ff6b35;
      --text: #e8e8f0;
      --muted: #55556a;
      --glow: rgba(240,224,64,0.15);
    }

    html, body {
      height: 100%;
      background: var(--bg);
      color: var(--text);
      font-family: 'Space Mono', monospace;
      overflow: hidden;
    }

    /* Grain overlay */
    body::before {
      content: '';
      position: fixed;
      inset: 0;
      background-image: url("data:image/svg+xml,%3Csvg viewBox='0 0 256 256' xmlns='http://www.w3.org/2000/svg'%3E%3Cfilter id='noise'%3E%3CfeTurbulence type='fractalNoise' baseFrequency='0.9' numOctaves='4' stitchTiles='stitch'/%3E%3C/filter%3E%3Crect width='100%25' height='100%25' filter='url(%23noise)' opacity='0.04'/%3E%3C/svg%3E");
      pointer-events: none;
      z-index: 100;
      opacity: 0.6;
    }

    /* Scanlines */
    body::after {
      content: '';
      position: fixed;
      inset: 0;
      background: repeating-linear-gradient(
        0deg,
        transparent,
        transparent 2px,
        rgba(0,0,0,0.07) 2px,
        rgba(0,0,0,0.07) 4px
      );
      pointer-events: none;
      z-index: 99;
    }

    .wrapper {
      height: 100vh;
      display: grid;
      grid-template-columns: 1fr 1fr;
      position: relative;
    }

    /* LEFT PANEL */
    .left {
      display: flex;
      flex-direction: column;
      justify-content: center;
      padding: 5vw;
      position: relative;
      z-index: 10;
    }

    .tag {
      font-size: 0.65rem;
      letter-spacing: 0.3em;
      text-transform: uppercase;
      color: var(--accent);
      border: 1px solid var(--accent);
      display: inline-block;
      padding: 4px 10px;
      margin-bottom: 2.5rem;
      animation: fadeSlideIn 0.6s ease both;
    }

    h1 {
      font-family: 'Syne', sans-serif;
      font-size: clamp(2.8rem, 5vw, 5.5rem);
      font-weight: 800;
      line-height: 1.0;
      margin-bottom: 0.2em;
      animation: fadeSlideIn 0.7s ease 0.1s both;
    }

    h1 span {
      color: var(--accent);
      display: block;
      position: relative;
    }

    h1 span::after {
      content: '';
      position: absolute;
      bottom: 2px;
      left: 0;
      width: 100%;
      height: 3px;
      background: var(--accent2);
      transform: scaleX(0);
      transform-origin: left;
      animation: underlineIn 0.8s ease 1s both;
    }

    .subtitle {
      margin-top: 1.5rem;
      font-size: 0.82rem;
      line-height: 1.9;
      color: var(--muted);
      max-width: 380px;
      animation: fadeSlideIn 0.7s ease 0.2s both;
    }

    .countdown {
      margin-top: 3rem;
      display: flex;
      gap: 1.5rem;
      animation: fadeSlideIn 0.7s ease 0.35s both;
    }

    .count-block {
      text-align: center;
    }

    .count-block .num {
      font-family: 'Syne', sans-serif;
      font-size: 2.4rem;
      font-weight: 800;
      color: var(--text);
      display: block;
      line-height: 1;
    }

    .count-block .label {
      font-size: 0.55rem;
      letter-spacing: 0.2em;
      text-transform: uppercase;
      color: var(--muted);
      margin-top: 4px;
    }

    .sep { color: var(--accent); font-size: 2rem; margin-top: 4px; line-height: 1.5; }

    .status-bar {
      margin-top: 3rem;
      animation: fadeSlideIn 0.7s ease 0.45s both;
    }

    .status-bar-label {
      font-size: 0.6rem;
      letter-spacing: 0.2em;
      text-transform: uppercase;
      color: var(--muted);
      margin-bottom: 8px;
      display: flex;
      justify-content: space-between;
    }

    .bar-track {
      height: 4px;
      background: #1e1e2e;
      border-radius: 2px;
      overflow: hidden;
      width: 320px;
    }

    .bar-fill {
      height: 100%;
      width: 0%;
      background: linear-gradient(90deg, var(--accent2), var(--accent));
      border-radius: 2px;
      animation: barGrow 3s cubic-bezier(.4,0,.2,1) 1s forwards;
    }

    /* RIGHT PANEL */
    .right {
      display: flex;
      align-items: center;
      justify-content: center;
      position: relative;
    }

    .right::before {
      content: '';
      position: absolute;
      inset: 0;
      background: radial-gradient(circle at 60% 50%, var(--glow) 0%, transparent 70%);
    }

    /* GEAR SVG SCENE */
    .scene {
      position: relative;
      width: 440px;
      height: 440px;
    }

    .scene svg {
      width: 100%;
      height: 100%;
    }

    /* Gear rotations */
    .gear-big { transform-origin: 50% 50%; animation: rotateCW 6s linear infinite; }
    .gear-med { transform-origin: 50% 50%; animation: rotateCCW 4s linear infinite; }
    .gear-small { transform-origin: 50% 50%; animation: rotateCW 3s linear infinite; }

    /* Pulse ring */
    .pulse-ring {
      transform-origin: 50% 50%;
      animation: pulseRing 2s ease-in-out infinite;
    }

    /* Wrench wiggle */
    .wrench { animation: wrenchWiggle 2.5s ease-in-out infinite; transform-origin: 50% 80%; }

    /* Sparks */
    .spark { animation: sparkFly 1.5s ease-out infinite; }
    .spark:nth-child(2) { animation-delay: 0.5s; }
    .spark:nth-child(3) { animation-delay: 1s; }

    /* Glitch effect on the dot */
    .dot-blink { animation: blink 1.2s step-start infinite; }

    @keyframes rotateCW { to { transform: rotate(360deg); } }
    @keyframes rotateCCW { to { transform: rotate(-360deg); } }
    @keyframes pulseRing {
      0%, 100% { opacity: 0.2; transform: scale(1); }
      50% { opacity: 0.6; transform: scale(1.04); }
    }
    @keyframes wrenchWiggle {
      0%, 100% { transform: rotate(-12deg); }
      50% { transform: rotate(12deg); }
    }
    @keyframes sparkFly {
      0% { opacity: 1; transform: translate(0,0) scale(1); }
      100% { opacity: 0; transform: translate(var(--dx, 20px), var(--dy, -30px)) scale(0); }
    }
    @keyframes blink { 0%, 100% { opacity: 1; } 50% { opacity: 0; } }
    @keyframes barGrow { to { width: 72%; } }
    @keyframes fadeSlideIn {
      from { opacity: 0; transform: translateY(16px); }
      to { opacity: 1; transform: translateY(0); }
    }
    @keyframes underlineIn {
      to { transform: scaleX(1); }
    }

    /* vertical line deco */
    .vline {
      position: absolute;
      left: 50%;
      top: 10%;
      bottom: 10%;
      width: 1px;
      background: linear-gradient(to bottom, transparent, var(--muted) 30%, var(--muted) 70%, transparent);
      opacity: 0.25;
    }

    /* corner deco */
    .corner {
      position: absolute;
      width: 40px;
      height: 40px;
      border-color: var(--accent);
      border-style: solid;
      opacity: 0.4;
    }
    .corner.tl { top: 30px; left: 30px; border-width: 2px 0 0 2px; }
    .corner.br { bottom: 30px; right: 30px; border-width: 0 2px 2px 0; }

    /* footer */
    .footer {
      position: fixed;
      bottom: 24px;
      left: 0;
      right: 0;
      text-align: center;
      font-size: 0.6rem;
      letter-spacing: 0.2em;
      color: var(--muted);
      text-transform: uppercase;
      z-index: 10;
    }

    /* Terminal blinker */
    .terminal {
      margin-top: 2.5rem;
      font-size: 0.72rem;
      color: var(--accent);
      animation: fadeSlideIn 0.7s ease 0.55s both;
    }
    .terminal span { color: var(--muted); }

    @media (max-width: 768px) {
      .wrapper { grid-template-columns: 1fr; }
      .right { display: none; }
      .left { align-items: center; text-align: center; }
      .subtitle { max-width: 100%; }
      .bar-track { width: 100%; }
      .countdown { justify-content: center; }
    }
  </style>
</head>
<body>

<div class="vline"></div>
<div class="corner tl"></div>
<div class="corner br"></div>

<div class="wrapper">
  <!-- LEFT -->
  <div class="left">
    <div class="tag">⬤&nbsp; Maintenance système</div>

    <h1>En train<br>de<br><span>réparer.</span></h1>

    <p class="subtitle">
      Nos ingénieurs travaillent activement à améliorer l'application.<br>
      Merci pour votre patience — nous revenons très bientôt.
    </p>

    <div class="countdown">
      <div class="count-block">
        <span class="num" id="hh">00</span>
        <span class="label">heures</span>
      </div>
      <div class="sep">:</div>
      <div class="count-block">
        <span class="num" id="mm">00</span>
        <span class="label">minutes</span>
      </div>
      <div class="sep">:</div>
      <div class="count-block">
        <span class="num" id="ss">00</span>
        <span class="label">secondes</span>
      </div>
    </div>

    <div class="status-bar">
      <div class="status-bar-label">
        <span>Progression</span>
        <span id="pct">0%</span>
      </div>
      <div class="bar-track">
        <div class="bar-fill" id="bar"></div>
      </div>
    </div>

    {{-- <div class="terminal">
      <span>$ </span>php artisan down --retry=60 <span class="dot-blink">█</span>
    </div> --}}
  </div>

  <!-- RIGHT -->
  <div class="right">
    <div class="scene">
      <svg viewBox="0 0 440 440" fill="none" xmlns="http://www.w3.org/2000/svg">
        <defs>
          <radialGradient id="gGlow" cx="50%" cy="50%" r="50%">
            <stop offset="0%" stop-color="#f0e040" stop-opacity="0.12"/>
            <stop offset="100%" stop-color="#f0e040" stop-opacity="0"/>
          </radialGradient>
          <linearGradient id="gGear" x1="0" y1="0" x2="1" y2="1">
            <stop offset="0%" stop-color="#2a2a3a"/>
            <stop offset="100%" stop-color="#1a1a28"/>
          </linearGradient>
          <linearGradient id="gWrench" x1="0" y1="0" x2="0" y2="1">
            <stop offset="0%" stop-color="#ff6b35"/>
            <stop offset="100%" stop-color="#f0a030"/>
          </linearGradient>
          <filter id="gf" x="-50%" y="-50%" width="200%" height="200%">
            <feGaussianBlur stdDeviation="8" result="blur"/>
            <feComposite in="SourceGraphic" in2="blur" operator="over"/>
          </filter>
          <filter id="glow-small">
            <feGaussianBlur stdDeviation="3"/>
          </filter>
        </defs>

        <!-- Background glow -->
        <ellipse cx="220" cy="220" rx="180" ry="180" fill="url(#gGlow)"/>

        <!-- Pulse rings -->
        <circle class="pulse-ring" cx="220" cy="220" r="155" stroke="#f0e040" stroke-width="1" stroke-dasharray="6 10" opacity="0.3"/>
        <circle class="pulse-ring" cx="220" cy="220" r="130" stroke="#ff6b35" stroke-width="0.5" stroke-dasharray="3 12" opacity="0.2" style="animation-delay:0.5s"/>

        <!-- BIG GEAR (center) -->
        <g class="gear-big" transform="translate(220,220)">
          <!-- Gear body -->
          <circle r="62" fill="url(#gGear)" stroke="#f0e040" stroke-width="1.5"/>
          <circle r="20" fill="#0a0a0f" stroke="#f0e040" stroke-width="1.5"/>
          <circle r="6" fill="#f0e040"/>

          <!-- Teeth (12 teeth) -->
          <g stroke="none">
            <rect x="-8" y="-80" width="16" height="22" rx="3" fill="#2a2a3a" stroke="#f0e040" stroke-width="1.2" transform="rotate(0)"/>
            <rect x="-8" y="-80" width="16" height="22" rx="3" fill="#2a2a3a" stroke="#f0e040" stroke-width="1.2" transform="rotate(30)"/>
            <rect x="-8" y="-80" width="16" height="22" rx="3" fill="#2a2a3a" stroke="#f0e040" stroke-width="1.2" transform="rotate(60)"/>
            <rect x="-8" y="-80" width="16" height="22" rx="3" fill="#2a2a3a" stroke="#f0e040" stroke-width="1.2" transform="rotate(90)"/>
            <rect x="-8" y="-80" width="16" height="22" rx="3" fill="#2a2a3a" stroke="#f0e040" stroke-width="1.2" transform="rotate(120)"/>
            <rect x="-8" y="-80" width="16" height="22" rx="3" fill="#2a2a3a" stroke="#f0e040" stroke-width="1.2" transform="rotate(150)"/>
            <rect x="-8" y="-80" width="16" height="22" rx="3" fill="#2a2a3a" stroke="#f0e040" stroke-width="1.2" transform="rotate(180)"/>
            <rect x="-8" y="-80" width="16" height="22" rx="3" fill="#2a2a3a" stroke="#f0e040" stroke-width="1.2" transform="rotate(210)"/>
            <rect x="-8" y="-80" width="16" height="22" rx="3" fill="#2a2a3a" stroke="#f0e040" stroke-width="1.2" transform="rotate(240)"/>
            <rect x="-8" y="-80" width="16" height="22" rx="3" fill="#2a2a3a" stroke="#f0e040" stroke-width="1.2" transform="rotate(270)"/>
            <rect x="-8" y="-80" width="16" height="22" rx="3" fill="#2a2a3a" stroke="#f0e040" stroke-width="1.2" transform="rotate(300)"/>
            <rect x="-8" y="-80" width="16" height="22" rx="3" fill="#2a2a3a" stroke="#f0e040" stroke-width="1.2" transform="rotate(330)"/>
          </g>

          <!-- Spokes -->
          <line x1="0" y1="-20" x2="0" y2="-62" stroke="#f0e040" stroke-width="1" opacity="0.4"/>
          <line x1="0" y1="-20" x2="0" y2="-62" stroke="#f0e040" stroke-width="1" opacity="0.4" transform="rotate(60)"/>
          <line x1="0" y1="-20" x2="0" y2="-62" stroke="#f0e040" stroke-width="1" opacity="0.4" transform="rotate(120)"/>
          <line x1="0" y1="-20" x2="0" y2="-62" stroke="#f0e040" stroke-width="1" opacity="0.4" transform="rotate(180)"/>
          <line x1="0" y1="-20" x2="0" y2="-62" stroke="#f0e040" stroke-width="1" opacity="0.4" transform="rotate(240)"/>
          <line x1="0" y1="-20" x2="0" y2="-62" stroke="#f0e040" stroke-width="1" opacity="0.4" transform="rotate(300)"/>
        </g>

        <!-- MEDIUM GEAR (top-right) -->
        <g class="gear-med" transform="translate(330,128)">
          <circle r="40" fill="url(#gGear)" stroke="#ff6b35" stroke-width="1.2"/>
          <circle r="13" fill="#0a0a0f" stroke="#ff6b35" stroke-width="1.2"/>
          <circle r="4" fill="#ff6b35"/>
          <rect x="-5" y="-52" width="10" height="15" rx="2" fill="#2a2a3a" stroke="#ff6b35" stroke-width="1" transform="rotate(0)"/>
          <rect x="-5" y="-52" width="10" height="15" rx="2" fill="#2a2a3a" stroke="#ff6b35" stroke-width="1" transform="rotate(40)"/>
          <rect x="-5" y="-52" width="10" height="15" rx="2" fill="#2a2a3a" stroke="#ff6b35" stroke-width="1" transform="rotate(80)"/>
          <rect x="-5" y="-52" width="10" height="15" rx="2" fill="#2a2a3a" stroke="#ff6b35" stroke-width="1" transform="rotate(120)"/>
          <rect x="-5" y="-52" width="10" height="15" rx="2" fill="#2a2a3a" stroke="#ff6b35" stroke-width="1" transform="rotate(160)"/>
          <rect x="-5" y="-52" width="10" height="15" rx="2" fill="#2a2a3a" stroke="#ff6b35" stroke-width="1" transform="rotate(200)"/>
          <rect x="-5" y="-52" width="10" height="15" rx="2" fill="#2a2a3a" stroke="#ff6b35" stroke-width="1" transform="rotate(240)"/>
          <rect x="-5" y="-52" width="10" height="15" rx="2" fill="#2a2a3a" stroke="#ff6b35" stroke-width="1" transform="rotate(280)"/>
          <rect x="-5" y="-52" width="10" height="15" rx="2" fill="#2a2a3a" stroke="#ff6b35" stroke-width="1" transform="rotate(320)"/>
        </g>

        <!-- SMALL GEAR (bottom-left) -->
        <g class="gear-small" transform="translate(118,320)">
          <circle r="28" fill="url(#gGear)" stroke="#a0e0ff" stroke-width="1"/>
          <circle r="9" fill="#0a0a0f" stroke="#a0e0ff" stroke-width="1"/>
          <circle r="3" fill="#a0e0ff"/>
          <rect x="-4" y="-36" width="8" height="10" rx="2" fill="#2a2a3a" stroke="#a0e0ff" stroke-width="0.8" transform="rotate(0)"/>
          <rect x="-4" y="-36" width="8" height="10" rx="2" fill="#2a2a3a" stroke="#a0e0ff" stroke-width="0.8" transform="rotate(45)"/>
          <rect x="-4" y="-36" width="8" height="10" rx="2" fill="#2a2a3a" stroke="#a0e0ff" stroke-width="0.8" transform="rotate(90)"/>
          <rect x="-4" y="-36" width="8" height="10" rx="2" fill="#2a2a3a" stroke="#a0e0ff" stroke-width="0.8" transform="rotate(135)"/>
          <rect x="-4" y="-36" width="8" height="10" rx="2" fill="#2a2a3a" stroke="#a0e0ff" stroke-width="0.8" transform="rotate(180)"/>
          <rect x="-4" y="-36" width="8" height="10" rx="2" fill="#2a2a3a" stroke="#a0e0ff" stroke-width="0.8" transform="rotate(225)"/>
          <rect x="-4" y="-36" width="8" height="10" rx="2" fill="#2a2a3a" stroke="#a0e0ff" stroke-width="0.8" transform="rotate(270)"/>
          <rect x="-4" y="-36" width="8" height="10" rx="2" fill="#2a2a3a" stroke="#a0e0ff" stroke-width="0.8" transform="rotate(315)"/>
        </g>

        <!-- WRENCH -->
        <g class="wrench" transform="translate(255,260)">
          <!-- Handle -->
          <rect x="-5" y="-10" width="10" height="70" rx="5" fill="url(#gWrench)"/>
          <!-- Head -->
          <ellipse cx="0" cy="-18" rx="14" ry="10" fill="url(#gWrench)"/>
          <ellipse cx="0" cy="-18" rx="7" ry="5" fill="#0a0a0f"/>
          <!-- Notch -->
          <rect x="-6" y="-24" width="4" height="8" rx="2" fill="url(#gWrench)"/>
          <rect x="2" y="-24" width="4" height="8" rx="2" fill="url(#gWrench)"/>
        </g>

        <!-- Sparks around wrench -->
        <g transform="translate(262,250)">
          <circle class="spark" r="2.5" fill="#f0e040" style="--dx:18px;--dy:-20px"/>
          <circle class="spark" r="2" fill="#ff6b35" style="--dx:-12px;--dy:-28px; animation-delay:0.5s"/>
          <circle class="spark" r="1.5" fill="#f0e040" style="--dx:8px;--dy:-35px; animation-delay:1s"/>
        </g>

        <!-- Connecting dots (visual circuit feel) -->
        <line x1="220" y1="140" x2="296" y2="128" stroke="#f0e040" stroke-width="0.5" opacity="0.15" stroke-dasharray="4 6"/>
        <line x1="148" y1="220" x2="118" y2="292" stroke="#a0e0ff" stroke-width="0.5" opacity="0.15" stroke-dasharray="4 6"/>

        <!-- Status indicator -->
        <circle cx="220" cy="380" r="4" fill="#ff6b35">
          <animate attributeName="opacity" values="1;0.3;1" dur="1.5s" repeatCount="indefinite"/>
        </circle>
        <text x="232" y="384" font-family="Space Mono, monospace" font-size="9" fill="#55556a" letter-spacing="2">MAINTENANCE MODE</text>
      </svg>
    </div>
  </div>
</div>

<div class="footer">HUB-AFRICA &nbsp;·&nbsp; Maintenance activé &nbsp;·&nbsp; <span id="now"></span></div>

<script>
  // Countdown (2h target)
  const target = new Date(Date.now() + 6 * 60 * 60 * 1000);

  function pad(n) { return String(n).padStart(2, '0'); }

  function updateTimer() {
    const diff = Math.max(0, target - Date.now());
    const h = Math.floor(diff / 3600000);
    const m = Math.floor((diff % 3600000) / 60000);
    const s = Math.floor((diff % 60000) / 1000);
    document.getElementById('hh').textContent = pad(h);
    document.getElementById('mm').textContent = pad(m);
    document.getElementById('ss').textContent = pad(s);
  }
  setInterval(updateTimer, 1000);
  updateTimer();

  // Progress bar pct label
  const bar = document.getElementById('bar');
  const pct = document.getElementById('pct');
  let p = 0;
  const pctInterval = setInterval(() => {
    p = Math.min(72, p + 0.4);
    pct.textContent = Math.round(p) + '%';
    if (p >= 72) clearInterval(pctInterval);
  }, 40);

  // Clock
  function updateClock() {
    document.getElementById('now').textContent = new Date().toLocaleTimeString('fr-FR');
  }
  setInterval(updateClock, 1000);
  updateClock();
</script>
</body>
</html>
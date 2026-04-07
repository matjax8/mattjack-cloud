<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>Matt Jack</title>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&family=JetBrains+Mono:wght@400;500;600;700&display=swap" rel="stylesheet">
<style>
:root{
  --bg:#06080d;
  --surface:#0c1017;
  --surface2:#0f1520;
  --border:#1e293b;
  --border2:#263348;
  --text:#f1f5f9;
  --text2:#cbd5e1;
  --dim:#64748b;
  --green:#10b981;
  --green-b:#34d399;
  --red:#f43f5e;
  --yellow:#f59e0b;
  --amber:#d97706;
  --gold:#fbbf24;
  --cyan:#06b6d4;
  --indigo:#6366f1;
  --purple:#a855f7;
  --orange:#f97316;
}
*{margin:0;padding:0;box-sizing:border-box}
body{font-family:'Inter',-apple-system,sans-serif;background:var(--bg);color:var(--text);min-height:100vh;-webkit-font-smoothing:antialiased}

/* ── HERO ── */
.hero{position:relative;min-height:100vh;display:flex;flex-direction:column;align-items:center;justify-content:center;overflow:hidden}
.hero-bg{position:absolute;inset:0;background:
  radial-gradient(ellipse 80% 50% at 50% -20%,rgba(99,102,241,.13),transparent),
  radial-gradient(ellipse 60% 40% at 80% 80%,rgba(6,182,212,.07),transparent),
  radial-gradient(ellipse 40% 30% at 20% 60%,rgba(251,191,36,.04),transparent)}
.hero-grid{
  position:absolute;inset:0;
  background-image:
    linear-gradient(rgba(255,255,255,.025) 1px,transparent 1px),
    linear-gradient(90deg,rgba(255,255,255,.025) 1px,transparent 1px);
  background-size:48px 48px;
  mask-image:radial-gradient(ellipse 70% 60% at 50% 50%,black 30%,transparent 70%);
  -webkit-mask-image:radial-gradient(ellipse 70% 60% at 50% 50%,black 30%,transparent 70%)}

/* terminal ticker strip */
.hero-ticker{
  position:absolute;top:0;left:0;right:0;
  background:rgba(10,15,25,.85);
  border-bottom:1px solid var(--border);
  padding:8px 0;overflow:hidden;
  font-family:'JetBrains Mono',monospace;font-size:11px;
  z-index:3}
.ticker-inner{display:flex;gap:0;white-space:nowrap;animation:tickerScroll 30s linear infinite}
.ticker-item{padding:0 28px;color:var(--dim);display:flex;align-items:center;gap:8px;border-right:1px solid var(--border)}
.ticker-sym{color:var(--text);font-weight:700;letter-spacing:.05em}
.ticker-up{color:var(--green-b)}
.ticker-dn{color:var(--red)}
.ticker-neutral{color:var(--amber)}
@keyframes tickerScroll{from{transform:translateX(0)}to{transform:translateX(-50%)}}

.hero-content{position:relative;z-index:2;text-align:center;padding:2rem;max-width:860px}
.hero-label{
  font-family:'JetBrains Mono',monospace;font-size:11px;font-weight:600;
  letter-spacing:.2em;text-transform:uppercase;
  color:var(--gold);
  margin-bottom:20px;
  opacity:0;animation:fadeUp .8s ease forwards .1s;
  display:inline-flex;align-items:center;gap:8px}
.hero-label::before,.hero-label::after{content:'';display:block;width:28px;height:1px;background:var(--amber);opacity:.5}
.hero-name{
  font-size:clamp(3.5rem,10vw,7rem);font-weight:900;letter-spacing:-.03em;line-height:1;
  margin-bottom:1rem;
  background:linear-gradient(135deg,var(--text) 0%,rgba(241,245,249,.6) 100%);
  -webkit-background-clip:text;-webkit-text-fill-color:transparent;background-clip:text;
  opacity:0;animation:fadeUp 1s ease forwards .2s}
.hero-sub{
  font-size:clamp(1rem,2.5vw,1.25rem);font-weight:400;
  color:var(--dim);letter-spacing:.05em;
  margin-bottom:3rem;
  opacity:0;animation:fadeUp 1s ease forwards .5s}
@keyframes fadeUp{from{opacity:0;transform:translateY(20px)}to{opacity:1;transform:translateY(0)}}

.hero-badges{display:flex;gap:10px;justify-content:center;flex-wrap:wrap;opacity:0;animation:fadeUp 1s ease forwards .8s}
.hero-badge{
  padding:9px 18px;border-radius:8px;font-weight:600;font-size:13px;
  text-decoration:none;transition:all .2s;letter-spacing:.03em;
  font-family:'JetBrains Mono',monospace}
.hero-badge:hover{transform:translateY(-2px)}
.badge-cyan{background:rgba(6,182,212,.08);border:1px solid rgba(6,182,212,.3);color:var(--cyan)}
.badge-cyan:hover{background:rgba(6,182,212,.16);border-color:rgba(6,182,212,.5)}
.badge-green{background:rgba(16,185,129,.08);border:1px solid rgba(16,185,129,.3);color:var(--green-b)}
.badge-green:hover{background:rgba(16,185,129,.16);border-color:rgba(16,185,129,.5)}
.badge-purple{background:rgba(168,85,247,.08);border:1px solid rgba(168,85,247,.3);color:var(--purple)}
.badge-purple:hover{background:rgba(168,85,247,.16);border-color:rgba(168,85,247,.5)}
.badge-dot{display:inline-block;width:6px;height:6px;border-radius:50%;background:currentColor;margin-right:4px;animation:pulse-dot 2s ease-in-out infinite}
@keyframes pulse-dot{0%,100%{opacity:.4}50%{opacity:1}}

.surfer-img{
  position:absolute;bottom:0;right:0;
  width:clamp(260px,33vw,500px);height:clamp(300px,52vh,580px);
  object-fit:cover;object-position:center top;
  filter:grayscale(100%) contrast(1.1) brightness(0.4);
  mask-image:linear-gradient(to left,black 40%,transparent 100%),linear-gradient(to top,black 50%,transparent 95%);
  -webkit-mask-image:linear-gradient(to left,black 40%,transparent 100%),linear-gradient(to top,black 50%,transparent 95%);
  mask-composite:intersect;-webkit-mask-composite:destination-in;
  pointer-events:none;z-index:1;
  opacity:0;animation:fadeUp 1.2s ease forwards 1.4s}
@media(max-width:600px){.surfer-img{width:60vw;opacity:.5}}

.scroll-indicator{
  position:absolute;bottom:2.5rem;left:50%;transform:translateX(-50%);
  z-index:2;display:flex;flex-direction:column;align-items:center;gap:8px;
  opacity:0;animation:fadeUp 1s ease forwards 1.2s;cursor:pointer}
.scroll-indicator span{font-size:10px;font-weight:600;letter-spacing:3px;text-transform:uppercase;color:var(--dim);font-family:'JetBrains Mono',monospace}
.scroll-line{width:1px;height:32px;background:linear-gradient(180deg,var(--dim),transparent);animation:linePulse 2.5s ease-in-out infinite}
@keyframes linePulse{0%,100%{opacity:.25}50%{opacity:.9}}

/* ── PROJECTS SECTION ── */
.projects-section{padding:6rem 2rem 4rem;max-width:1120px;margin:0 auto}
.section-header{text-align:center;margin-bottom:4rem}
.section-label{
  font-size:11px;font-weight:700;letter-spacing:3px;text-transform:uppercase;
  color:var(--cyan);margin-bottom:14px;
  font-family:'JetBrains Mono',monospace;
  display:flex;align-items:center;justify-content:center;gap:12px}
.section-label::before,.section-label::after{content:'';display:block;width:40px;height:1px;background:var(--border2)}
.section-title{font-size:clamp(1.9rem,5vw,2.9rem);font-weight:800;letter-spacing:-.025em;margin-bottom:16px}
.section-desc{font-size:15px;color:var(--dim);max-width:580px;margin:0 auto;line-height:1.75}

.project-grid{display:flex;flex-direction:column;gap:20px}

/* ── PROJECT CARD ── */
.project-card{
  display:grid;grid-template-columns:1fr 1fr;
  background:var(--surface);
  border:1px solid var(--border);
  border-radius:14px;
  overflow:hidden;
  transition:all .3s;
  text-decoration:none;color:inherit;
  position:relative}
/* top accent line */
.project-card::before{
  content:'';position:absolute;top:0;left:0;right:0;height:1px;
  background:var(--card-accent,var(--border2));
  opacity:0;transition:opacity .3s}
.project-card:hover::before{opacity:1}
.project-card:hover{transform:translateY(-4px);box-shadow:0 24px 64px rgba(0,0,0,.5),0 0 0 1px var(--card-accent,var(--border2))}
.project-card.no-link{cursor:default}
.project-card.no-link:hover{transform:none;box-shadow:none}
.project-card.no-link:hover::before{opacity:0}

.project-visual{
  position:relative;min-height:280px;
  display:flex;align-items:center;justify-content:center;
  overflow:hidden}

.project-info{
  padding:36px 40px;
  display:flex;flex-direction:column;justify-content:center;
  border-left:1px solid var(--border)}

.project-tag{
  display:inline-flex;align-items:center;gap:6px;
  padding:4px 12px;border-radius:6px;
  font-size:10px;font-weight:700;letter-spacing:.8px;text-transform:uppercase;
  width:fit-content;margin-bottom:16px;
  font-family:'JetBrains Mono',monospace}
.project-title{
  font-size:22px;font-weight:800;margin-bottom:10px;
  letter-spacing:-.015em;line-height:1.2}
.project-desc{font-size:13.5px;color:var(--text2);line-height:1.8;margin-bottom:20px}
.project-tech{display:flex;flex-wrap:wrap;gap:5px;margin-bottom:20px}
.tech-pill{
  padding:3px 9px;border-radius:5px;
  font-size:10.5px;font-weight:600;
  background:rgba(255,255,255,.04);
  border:1px solid var(--border);
  color:var(--dim);
  font-family:'JetBrains Mono',monospace;
  letter-spacing:.02em}
.project-link{
  display:inline-flex;align-items:center;gap:7px;
  font-size:12.5px;font-weight:600;color:var(--cyan);
  transition:gap .2s;font-family:'JetBrains Mono',monospace}
.project-card:hover .project-link{gap:11px}
.project-link svg{width:14px;height:14px;transition:transform .2s}
.project-card:hover .project-link svg{transform:translateX(2px)}

/* ── VISUAL PANEL BACKGROUNDS ── */
.visual-money{background:linear-gradient(135deg,#060d1a 0%,#091422 50%,#061018 100%)}
.visual-game{background:linear-gradient(135deg,#06100a 0%,#0a1a10 50%,#061208 100%)}
.visual-teambot{background:linear-gradient(135deg,#0a0614 0%,#120a1e 50%,#0d0618 100%)}
.visual-slack{background:linear-gradient(135deg,#06100a 0%,#0a1a10 50%,#061208 100%)}
.visual-guide{background:linear-gradient(135deg,#080614 0%,#0f0a22 50%,#090614 100%)}

/* ── SVG LOGO WRAPPERS ── */
.logo-wrap{
  display:flex;align-items:center;justify-content:center;
  width:100%;height:100%;min-height:280px;
  padding:20px}
.logo-wrap svg{filter:drop-shadow(0 0 24px var(--logo-glow,rgba(6,182,212,.3)))}

/* ── FOOTER ── */
.footer{
  text-align:center;padding:4rem 2rem 2.5rem;
  color:var(--dim);font-size:12px;
  border-top:1px solid var(--border);
  font-family:'JetBrains Mono',monospace;letter-spacing:.05em}
.footer a{color:var(--dim);text-decoration:none;transition:color .2s}
.footer a:hover{color:var(--cyan)}

/* ── RESPONSIVE ── */
@media(max-width:800px){
  .project-card{grid-template-columns:1fr}
  .project-visual{min-height:220px}
  .project-info{padding:24px;border-left:none;border-top:1px solid var(--border)}
}

/* ── REVEAL ── */
.reveal{opacity:0;transform:translateY(30px);transition:all .65s ease}
.reveal.visible{opacity:1;transform:translateY(0)}
</style>
</head>
<body>

<!-- ═══════════════════════════════ HERO ═══════════════════════════════ -->
<section class="hero">
<div class="hero-bg"></div>
<div class="hero-grid"></div>

<!-- ticker -->
<div class="hero-ticker">
  <div class="ticker-inner">
    <!-- first copy -->
    <div class="ticker-item"><span class="ticker-sym">BTC</span> <span class="ticker-up">$83,420 +2.1%</span></div>
    <div class="ticker-item"><span class="ticker-sym">ETH</span> <span class="ticker-up">$2,080 +1.4%</span></div>
    <div class="ticker-item"><span class="ticker-sym">SOL</span> <span class="ticker-dn">$119.30 -0.8%</span></div>
    <div class="ticker-item"><span class="ticker-sym">F&amp;G</span> <span class="ticker-dn">22 · Extreme Fear</span></div>
    <div class="ticker-item"><span class="ticker-sym">HYPE</span> <span class="ticker-up">$14.22 +5.3%</span></div>
    <div class="ticker-item"><span class="ticker-sym">LINK</span> <span class="ticker-neutral">$12.14 +0.0%</span></div>
    <div class="ticker-item"><span class="ticker-sym">FUNDING</span> <span class="ticker-up">0.012% · Longs pay</span></div>
    <div class="ticker-item"><span class="ticker-sym">OI</span> <span class="ticker-neutral">$24.8B</span></div>
    <!-- duplicate for seamless loop -->
    <div class="ticker-item"><span class="ticker-sym">BTC</span> <span class="ticker-up">$83,420 +2.1%</span></div>
    <div class="ticker-item"><span class="ticker-sym">ETH</span> <span class="ticker-up">$2,080 +1.4%</span></div>
    <div class="ticker-item"><span class="ticker-sym">SOL</span> <span class="ticker-dn">$119.30 -0.8%</span></div>
    <div class="ticker-item"><span class="ticker-sym">F&amp;G</span> <span class="ticker-dn">22 · Extreme Fear</span></div>
    <div class="ticker-item"><span class="ticker-sym">HYPE</span> <span class="ticker-up">$14.22 +5.3%</span></div>
    <div class="ticker-item"><span class="ticker-sym">LINK</span> <span class="ticker-neutral">$12.14 +0.0%</span></div>
    <div class="ticker-item"><span class="ticker-sym">FUNDING</span> <span class="ticker-up">0.012% · Longs pay</span></div>
    <div class="ticker-item"><span class="ticker-sym">OI</span> <span class="ticker-neutral">$24.8B</span></div>
  </div>
</div>

<div class="hero-content">
  <div class="hero-label">Market Intelligence</div>
  <h1 class="hero-name">Matt Jack</h1>
  <p class="hero-sub">Building things that make markets make sense</p>
  <div class="hero-badges">
    <a href="https://dashboard.mattjack.cloud" class="hero-badge badge-cyan">
      <span class="badge-dot"></span>Smart Money
    </a>
    <a href="/game/" class="hero-badge badge-green">Trading Floor</a>
    <a href="https://teambot.mattjack.cloud" class="hero-badge badge-purple">AI Project Team</a>
  </div>
</div>

<img class="surfer-img" src="https://images.unsplash.com/photo-1502680390469-be75c86b636f?w=800&q=80" alt="Surfer">

<div class="scroll-indicator" onclick="document.getElementById('projects').scrollIntoView({behavior:'smooth'})">
  <span>Scroll</span>
  <div class="scroll-line"></div>
</div>
</section>

<!-- ═══════════════════════════════ PROJECTS ═══════════════════════════════ -->
<section class="projects-section" id="projects">
  <div class="section-header reveal">
    <div class="section-label">Portfolio</div>
    <h2 class="section-title">Projects &amp; Services</h2>
    <p class="section-desc">Live tools and platforms spanning quantitative trading, market intelligence, and AI-powered project management.</p>
  </div>

  <div class="project-grid">

    <!-- ── 1. Smart Money Follows ── -->
    <a href="https://dashboard.mattjack.cloud" class="project-card reveal" style="--card-accent:rgba(6,182,212,.4)">
      <div class="project-visual visual-money">
        <div class="logo-wrap" style="--logo-glow:rgba(6,182,212,.35)">
          <svg width="120" height="120" viewBox="0 0 120 120" fill="none" xmlns="http://www.w3.org/2000/svg">
            <!-- sine wave morphing into candlestick chart -->
            <!-- sine wave left half -->
            <path d="M4 72 C14 72 16 42 26 42 C36 42 38 72 48 72 C58 72 60 42 70 42" stroke="#06b6d4" stroke-width="2.5" stroke-linecap="round" fill="none" opacity="0.9"/>
            <!-- candlesticks right half (morphed from wave) -->
            <!-- candle 1 -->
            <line x1="82" y1="36" x2="82" y2="78" stroke="#06b6d4" stroke-width="1.5" opacity="0.5"/>
            <rect x="77" y="44" width="10" height="22" rx="1.5" fill="rgba(6,182,212,.25)" stroke="#06b6d4" stroke-width="1.5"/>
            <!-- candle 2 -->
            <line x1="100" y1="30" x2="100" y2="74" stroke="#06b6d4" stroke-width="1.5" opacity="0.5"/>
            <rect x="95" y="38" width="10" height="26" rx="1.5" fill="rgba(6,182,212,.35)" stroke="#06b6d4" stroke-width="1.5"/>
            <!-- transition connector -->
            <path d="M70 42 C73 42 75 44 77 44" stroke="#06b6d4" stroke-width="2" stroke-linecap="round" opacity="0.6"/>
            <!-- glow dots on wave peaks -->
            <circle cx="26" cy="42" r="3" fill="#06b6d4" opacity="0.7"/>
            <circle cx="70" cy="42" r="3" fill="#06b6d4" opacity="0.7"/>
            <!-- label -->
            <text x="60" y="105" text-anchor="middle" font-family="JetBrains Mono,monospace" font-size="8" font-weight="700" fill="#06b6d4" opacity="0.7" letter-spacing="2">SIGNAL</text>
          </svg>
        </div>
      </div>
      <div class="project-info">
        <div class="project-tag" style="background:rgba(6,182,212,.08);color:var(--cyan);border:1px solid rgba(6,182,212,.25)">Live Dashboard</div>
        <h3 class="project-title">Smart Money Follows</h3>
        <p class="project-desc">Real-time signal engine tracking where smart money flows. Aggregates Nansen wallet analytics, Hyperliquid funding rates, and the Fear &amp; Greed Index into composite trading signals. Paper trades automatically on Kraken when signals cross thresholds.</p>
        <div class="project-tech">
          <span class="tech-pill">TypeScript</span>
          <span class="tech-pill">Nansen API</span>
          <span class="tech-pill">Hyperliquid</span>
          <span class="tech-pill">Kraken</span>
          <span class="tech-pill">SSE</span>
          <span class="tech-pill">Express</span>
        </div>
        <div class="project-link">Open dashboard <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/></svg></div>
      </div>
    </a>

    <!-- ── 2. The Trading Floor ── -->
    <a href="/game/" class="project-card reveal" style="--card-accent:rgba(52,211,153,.4)">
      <div class="project-visual visual-game">
        <div class="logo-wrap" style="--logo-glow:rgba(16,185,129,.35)">
          <svg width="120" height="120" viewBox="0 0 120 120" fill="none" xmlns="http://www.w3.org/2000/svg">
            <!-- trading pit: concentric rings -->
            <circle cx="60" cy="60" r="50" stroke="#10b981" stroke-width="1" opacity="0.15"/>
            <circle cx="60" cy="60" r="38" stroke="#10b981" stroke-width="1.5" opacity="0.25"/>
            <circle cx="60" cy="60" r="26" stroke="#10b981" stroke-width="1.5" opacity="0.4"/>
            <circle cx="60" cy="60" r="14" stroke="#10b981" stroke-width="2" opacity="0.6"/>
            <!-- buy arrow (up, green) -->
            <line x1="60" y1="44" x2="60" y2="22" stroke="#34d399" stroke-width="2.5" stroke-linecap="round"/>
            <polyline points="52,30 60,22 68,30" stroke="#34d399" stroke-width="2.5" stroke-linejoin="round" stroke-linecap="round" fill="none"/>
            <!-- sell arrow (down, red) -->
            <line x1="60" y1="76" x2="60" y2="98" stroke="#f43f5e" stroke-width="2.5" stroke-linecap="round"/>
            <polyline points="52,90 60,98 68,90" stroke="#f43f5e" stroke-width="2.5" stroke-linejoin="round" stroke-linecap="round" fill="none"/>
            <!-- side arrows -->
            <line x1="16" y1="60" x2="38" y2="60" stroke="#10b981" stroke-width="1.5" stroke-linecap="round" opacity="0.5"/>
            <line x1="82" y1="60" x2="104" y2="60" stroke="#10b981" stroke-width="1.5" stroke-linecap="round" opacity="0.5"/>
            <!-- centre dot -->
            <circle cx="60" cy="60" r="4" fill="#34d399" opacity="0.9"/>
            <!-- BUY/SELL micro labels -->
            <text x="60" y="16" text-anchor="middle" font-family="JetBrains Mono,monospace" font-size="7" font-weight="700" fill="#34d399" letter-spacing="1.5">BUY</text>
            <text x="60" y="115" text-anchor="middle" font-family="JetBrains Mono,monospace" font-size="7" font-weight="700" fill="#f43f5e" letter-spacing="1">SELL</text>
          </svg>
        </div>
      </div>
      <div class="project-info">
        <div class="project-tag" style="background:rgba(16,185,129,.08);color:var(--green-b);border:1px solid rgba(16,185,129,.25)">Interactive Game</div>
        <h3 class="project-title">The Trading Floor</h3>
        <p class="project-desc">A fast-paced options trading simulator built for HFT interview prep. Read live market conditions, manage risk, and compete for the highest P&amp;L across 10 rounds. Features dynamic volatility, breaking news events, and a global leaderboard.</p>
        <div class="project-tech">
          <span class="tech-pill">JavaScript</span>
          <span class="tech-pill">PHP</span>
          <span class="tech-pill">MySQL</span>
          <span class="tech-pill">Game Theory</span>
        </div>
        <div class="project-link" style="color:var(--green-b)">Play now <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/></svg></div>
      </div>
    </a>

    <!-- ── 3. AI Project Team ── -->
    <a href="https://teambot.mattjack.cloud" class="project-card reveal" style="--card-accent:rgba(168,85,247,.4)">
      <div class="project-visual visual-teambot">
        <div class="logo-wrap" style="--logo-glow:rgba(168,85,247,.35)">
          <svg width="120" height="120" viewBox="0 0 120 120" fill="none" xmlns="http://www.w3.org/2000/svg">
            <!-- neural network: 5 nodes in sequence with connections -->
            <!-- connection lines (drawn first, behind nodes) -->
            <line x1="20" y1="60" x2="40" y2="32" stroke="#a855f7" stroke-width="1.5" opacity="0.4"/>
            <line x1="20" y1="60" x2="40" y2="60" stroke="#a855f7" stroke-width="1.5" opacity="0.4"/>
            <line x1="20" y1="60" x2="40" y2="88" stroke="#a855f7" stroke-width="1.5" opacity="0.4"/>
            <line x1="40" y1="32" x2="80" y2="32" stroke="#a855f7" stroke-width="1.5" opacity="0.5"/>
            <line x1="40" y1="60" x2="80" y2="60" stroke="#a855f7" stroke-width="2" opacity="0.6"/>
            <line x1="40" y1="88" x2="80" y2="88" stroke="#a855f7" stroke-width="1.5" opacity="0.5"/>
            <line x1="80" y1="32" x2="100" y2="60" stroke="#a855f7" stroke-width="1.5" opacity="0.4"/>
            <line x1="80" y1="60" x2="100" y2="60" stroke="#a855f7" stroke-width="1.5" opacity="0.4"/>
            <line x1="80" y1="88" x2="100" y2="60" stroke="#a855f7" stroke-width="1.5" opacity="0.4"/>
            <!-- cross-connections -->
            <line x1="40" y1="32" x2="80" y2="60" stroke="#a855f7" stroke-width="1" opacity="0.2"/>
            <line x1="40" y1="60" x2="80" y2="32" stroke="#a855f7" stroke-width="1" opacity="0.2"/>
            <line x1="40" y1="60" x2="80" y2="88" stroke="#a855f7" stroke-width="1" opacity="0.2"/>
            <line x1="40" y1="88" x2="80" y2="60" stroke="#a855f7" stroke-width="1" opacity="0.2"/>
            <!-- input node -->
            <circle cx="20" cy="60" r="9" fill="rgba(168,85,247,.15)" stroke="#a855f7" stroke-width="2"/>
            <!-- hidden layer nodes -->
            <circle cx="40" cy="32" r="7" fill="rgba(168,85,247,.12)" stroke="#a855f7" stroke-width="1.5"/>
            <circle cx="40" cy="60" r="7" fill="rgba(168,85,247,.2)" stroke="#a855f7" stroke-width="2"/>
            <circle cx="40" cy="88" r="7" fill="rgba(168,85,247,.12)" stroke="#a855f7" stroke-width="1.5"/>
            <!-- second hidden layer -->
            <circle cx="80" cy="32" r="7" fill="rgba(168,85,247,.12)" stroke="#a855f7" stroke-width="1.5"/>
            <circle cx="80" cy="60" r="7" fill="rgba(168,85,247,.2)" stroke="#a855f7" stroke-width="2"/>
            <circle cx="80" cy="88" r="7" fill="rgba(168,85,247,.12)" stroke="#a855f7" stroke-width="1.5"/>
            <!-- output node -->
            <circle cx="100" cy="60" r="9" fill="rgba(168,85,247,.2)" stroke="#a855f7" stroke-width="2.5"/>
            <circle cx="100" cy="60" r="4" fill="#a855f7" opacity="0.8"/>
            <!-- active pulses on main path -->
            <circle cx="20" cy="60" r="4" fill="#a855f7" opacity="0.9"/>
            <circle cx="40" cy="60" r="3.5" fill="#a855f7" opacity="0.7"/>
            <circle cx="80" cy="60" r="3.5" fill="#a855f7" opacity="0.7"/>
            <!-- label -->
            <text x="60" y="112" text-anchor="middle" font-family="JetBrains Mono,monospace" font-size="7.5" font-weight="700" fill="#a855f7" opacity="0.7" letter-spacing="1.5">AGENTS</text>
          </svg>
        </div>
      </div>
      <div class="project-info">
        <div class="project-tag" style="background:rgba(168,85,247,.08);color:var(--purple);border:1px solid rgba(168,85,247,.25)">AI Platform</div>
        <h3 class="project-title">AI Project Team</h3>
        <p class="project-desc">Enterprise AI project analysis platform powered by a 5-agent Claude pipeline. Paste a brief, choose fast or detailed mode, and watch a virtual PM, Researcher, Report Creator, Scheduler, and Critic work through it sequentially — fully ISO 21500:2021 compliant.</p>
        <div class="project-tech">
          <span class="tech-pill">Python</span>
          <span class="tech-pill">FastAPI</span>
          <span class="tech-pill">Claude</span>
          <span class="tech-pill">SSE</span>
          <span class="tech-pill">ISO 21500</span>
        </div>
        <div class="project-link" style="color:var(--purple)">Open app <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/></svg></div>
      </div>
    </a>

    <!-- ── 4. Slackbot (no link) ── -->
    <div class="project-card no-link reveal">
      <div class="project-visual visual-slack">
        <div class="logo-wrap" style="--logo-glow:rgba(52,211,153,.3)">
          <svg width="120" height="120" viewBox="0 0 120 120" fill="none" xmlns="http://www.w3.org/2000/svg">
            <!-- chat bubble -->
            <path d="M18 22 C18 17 22 14 27 14 L93 14 C98 14 102 17 102 22 L102 72 C102 77 98 80 93 80 L44 80 L28 96 L28 80 L27 80 C22 80 18 77 18 72 Z"
              fill="rgba(16,185,129,.1)" stroke="#34d399" stroke-width="2" stroke-linejoin="round"/>
            <!-- lightning bolt inside bubble -->
            <path d="M65 30 L52 55 L62 55 L55 82 L72 50 L62 50 Z"
              fill="#34d399" opacity="0.9"/>
            <!-- glow on bolt -->
            <path d="M65 30 L52 55 L62 55 L55 82 L72 50 L62 50 Z"
              fill="none" stroke="rgba(52,211,153,.4)" stroke-width="1.5"/>
            <!-- label -->
            <text x="60" y="112" text-anchor="middle" font-family="JetBrains Mono,monospace" font-size="7.5" font-weight="700" fill="#34d399" opacity="0.7" letter-spacing="1.5">SLACK</text>
          </svg>
        </div>
      </div>
      <div class="project-info">
        <div class="project-tag" style="background:rgba(16,185,129,.08);color:var(--green-b);border:1px solid rgba(16,185,129,.25)">Slack Bot</div>
        <h3 class="project-title">Slackbot</h3>
        <p class="project-desc">The original 4-agent project analysis bot, living natively in Slack. Post a brief in #project-briefs and a virtual PM, Researcher, Report Creator, and Critic respond in-thread — no web UI needed, just your workspace.</p>
        <div class="project-tech">
          <span class="tech-pill">Python</span>
          <span class="tech-pill">Slack Bolt</span>
          <span class="tech-pill">Claude</span>
          <span class="tech-pill">Socket Mode</span>
        </div>
        <div class="project-link" style="color:var(--dim)">Slack-native &mdash; no web UI</div>
      </div>
    </div>

    <!-- ── 5. The HFT Crash Course ── -->
    <a href="/guide/" class="project-card reveal" style="--card-accent:rgba(99,102,241,.4)">
      <div class="project-visual visual-guide">
        <div class="logo-wrap" style="--logo-glow:rgba(99,102,241,.35)">
          <svg width="120" height="120" viewBox="0 0 120 120" fill="none" xmlns="http://www.w3.org/2000/svg">
            <!-- open book base -->
            <!-- left page -->
            <path d="M14 28 C14 24 17 22 21 22 L58 22 L58 92 L20 92 C16 92 14 90 14 86 Z"
              fill="rgba(99,102,241,.1)" stroke="#6366f1" stroke-width="1.8" stroke-linejoin="round"/>
            <!-- right page -->
            <path d="M62 22 L99 22 C103 22 106 24 106 28 L106 86 C106 90 103 92 99 92 L62 92 Z"
              fill="rgba(99,102,241,.08)" stroke="#6366f1" stroke-width="1.8" stroke-linejoin="round"/>
            <!-- spine line -->
            <line x1="60" y1="22" x2="60" y2="92" stroke="#6366f1" stroke-width="2" opacity="0.6"/>
            <!-- left page lines -->
            <line x1="24" y1="38" x2="54" y2="38" stroke="#6366f1" stroke-width="1" opacity="0.3"/>
            <line x1="24" y1="46" x2="54" y2="46" stroke="#6366f1" stroke-width="1" opacity="0.3"/>
            <line x1="24" y1="54" x2="54" y2="54" stroke="#6366f1" stroke-width="1" opacity="0.3"/>
            <line x1="24" y1="62" x2="44" y2="62" stroke="#6366f1" stroke-width="1" opacity="0.3"/>
            <!-- sigma on right page, centred -->
            <text x="84" y="72" text-anchor="middle" font-family="Georgia,serif" font-size="42" font-weight="700" fill="#6366f1" opacity="0.85">&#x3A3;</text>
            <!-- subtle glow behind sigma -->
            <circle cx="84" cy="58" r="22" fill="rgba(99,102,241,.08)"/>
            <!-- label -->
            <text x="60" y="112" text-anchor="middle" font-family="JetBrains Mono,monospace" font-size="7.5" font-weight="700" fill="#6366f1" opacity="0.7" letter-spacing="1.5">STUDY</text>
          </svg>
        </div>
      </div>
      <div class="project-info">
        <div class="project-tag" style="background:rgba(99,102,241,.08);color:var(--indigo);border:1px solid rgba(99,102,241,.25)">Study Guide</div>
        <h3 class="project-title">The HFT Crash Course</h3>
        <p class="project-desc">A comprehensive interview preparation guide for high-frequency trading firms. Covers options theory, the Greeks, volatility trading, game theory, probability puzzles, EV-based decision making, and what HFT firms actually look for in candidates.</p>
        <div class="project-tech">
          <span class="tech-pill">Options</span>
          <span class="tech-pill">Game Theory</span>
          <span class="tech-pill">Probability</span>
          <span class="tech-pill">Mental Math</span>
          <span class="tech-pill">EV Thinking</span>
        </div>
        <div class="project-link" style="color:var(--indigo)">Read the guide <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/></svg></div>
      </div>
    </a>

  </div>
</section>

<div class="footer">
  <p>&copy; 2026 Matt Jack &middot; <a href="https://github.com/matjax8" target="_blank">GitHub</a></p>
</div>

<script>
const observer = new IntersectionObserver((entries) => {
  entries.forEach((entry, i) => {
    if (entry.isIntersecting) {
      setTimeout(() => entry.target.classList.add('visible'), i * 120);
      observer.unobserve(entry.target);
    }
  });
}, { threshold: 0.1 });
document.querySelectorAll('.reveal').forEach(el => observer.observe(el));
</script>
</body>
</html>

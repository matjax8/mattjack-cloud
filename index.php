<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>Matt Jack</title>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&family=JetBrains+Mono:wght@400;500;600;700&display=swap" rel="stylesheet">
<style>
:root{--bg:#06080d;--surface:#0c1017;--border:#1e293b;--text:#f1f5f9;--text2:#cbd5e1;--dim:#64748b;--green:#10b981;--green-b:#34d399;--red:#f43f5e;--yellow:#f59e0b;--cyan:#06b6d4;--indigo:#6366f1;--purple:#a855f7;--orange:#f97316}
*{margin:0;padding:0;box-sizing:border-box}
body{font-family:'Inter',-apple-system,sans-serif;background:var(--bg);color:var(--text);min-height:100vh;-webkit-font-smoothing:antialiased}

/* HERO */
.hero{position:relative;min-height:100vh;display:flex;flex-direction:column;align-items:center;justify-content:center;overflow:hidden}
.hero-bg{position:absolute;inset:0;background:radial-gradient(ellipse 80% 50% at 50% -20%,rgba(99,102,241,.15),transparent),radial-gradient(ellipse 60% 40% at 80% 80%,rgba(6,182,212,.08),transparent)}
.hero-grid{position:absolute;inset:0;background-image:linear-gradient(rgba(255,255,255,.02) 1px,transparent 1px),linear-gradient(90deg,rgba(255,255,255,.02) 1px,transparent 1px);background-size:60px 60px;mask-image:radial-gradient(ellipse 70% 60% at 50% 50%,black 30%,transparent 70%);-webkit-mask-image:radial-gradient(ellipse 70% 60% at 50% 50%,black 30%,transparent 70%)}
.hero-content{position:relative;z-index:2;text-align:center;padding:2rem;max-width:800px}
.hero-name{font-size:clamp(3.5rem,10vw,7rem);font-weight:900;letter-spacing:-.03em;line-height:1;margin-bottom:1rem;background:linear-gradient(135deg,var(--text),var(--dim));-webkit-background-clip:text;-webkit-text-fill-color:transparent;background-clip:text;opacity:0;animation:fadeUp 1s ease forwards .2s}
.hero-sub{font-size:clamp(1rem,2.5vw,1.3rem);font-weight:400;color:var(--dim);letter-spacing:.1em;margin-bottom:3rem;opacity:0;animation:fadeUp 1s ease forwards .5s}
@keyframes fadeUp{from{opacity:0;transform:translateY(20px)}to{opacity:1;transform:translateY(0)}}
.hero-badges{display:flex;gap:12px;justify-content:center;flex-wrap:wrap;opacity:0;animation:fadeUp 1s ease forwards .8s}
.hero-badge{padding:10px 20px;border-radius:10px;font-weight:600;font-size:14px;text-decoration:none;transition:all .2s;letter-spacing:.02em}
.hero-badge:hover{transform:translateY(-2px)}
.badge-cyan{background:rgba(6,182,212,.1);border:1px solid rgba(6,182,212,.25);color:var(--cyan)}
.badge-cyan:hover{background:rgba(6,182,212,.2)}
.badge-green{background:rgba(16,185,129,.1);border:1px solid rgba(16,185,129,.25);color:var(--green-b)}
.badge-green:hover{background:rgba(16,185,129,.2)}
.badge-purple{background:rgba(168,85,247,.1);border:1px solid rgba(168,85,247,.25);color:var(--purple)}
.badge-purple:hover{background:rgba(168,85,247,.2)}
.hero-note{margin-top:20px;opacity:0;animation:fadeUp 1s ease forwards 1s;font-size:12px;color:var(--dim);letter-spacing:.15em;text-transform:uppercase;display:flex;align-items:center;justify-content:center;gap:6px}
.surfer-img{position:absolute;bottom:0;right:0;width:clamp(280px,35vw,520px);height:clamp(320px,55vh,600px);object-fit:cover;object-position:center top;filter:grayscale(100%) contrast(1.1) brightness(0.45);mask-image:linear-gradient(to left,black 40%,transparent 100%),linear-gradient(to top,black 50%,transparent 95%);-webkit-mask-image:linear-gradient(to left,black 40%,transparent 100%),linear-gradient(to top,black 50%,transparent 95%);mask-composite:intersect;-webkit-mask-composite:destination-in;pointer-events:none;z-index:1;opacity:0;animation:fadeUp 1.2s ease forwards 1.4s}
@media(max-width:600px){.surfer-img{width:60vw;opacity:.6}}
.scroll-indicator{position:absolute;bottom:2.5rem;left:50%;transform:translateX(-50%);z-index:2;display:flex;flex-direction:column;align-items:center;gap:8px;opacity:0;animation:fadeUp 1s ease forwards 1.2s;cursor:pointer}
.scroll-indicator span{font-size:11px;font-weight:500;letter-spacing:2px;text-transform:uppercase;color:var(--dim)}
.scroll-line{width:1px;height:32px;background:linear-gradient(180deg,var(--dim),transparent);animation:pulse 2.5s ease-in-out infinite}
@keyframes pulse{0%,100%{opacity:.3}50%{opacity:1}}

/* PROJECTS */
.projects-section{padding:6rem 2rem 4rem;max-width:1100px;margin:0 auto}
.section-header{text-align:center;margin-bottom:4rem}
.section-label{font-size:12px;font-weight:700;letter-spacing:3px;text-transform:uppercase;color:var(--cyan);margin-bottom:12px}
.section-title{font-size:clamp(2rem,5vw,3rem);font-weight:800;letter-spacing:-.02em;margin-bottom:16px}
.section-desc{font-size:16px;color:var(--dim);max-width:600px;margin:0 auto;line-height:1.7}
.project-grid{display:flex;flex-direction:column;gap:24px}

/* PROJECT CARD */
.project-card{display:grid;grid-template-columns:1fr 1fr;background:var(--surface);border:1px solid var(--border);border-radius:16px;overflow:hidden;transition:all .3s;text-decoration:none;color:inherit}
.project-card:hover{transform:translateY(-4px);box-shadow:0 20px 60px rgba(0,0,0,.4)}
.project-visual{position:relative;min-height:280px;display:flex;align-items:center;justify-content:center;overflow:hidden}
.project-info{padding:40px;display:flex;flex-direction:column;justify-content:center}
.project-tag{display:inline-flex;align-items:center;gap:6px;padding:4px 12px;border-radius:20px;font-size:11px;font-weight:700;letter-spacing:.5px;text-transform:uppercase;width:fit-content;margin-bottom:16px}
.project-title{font-size:24px;font-weight:800;margin-bottom:12px;letter-spacing:-.01em;line-height:1.2}
.project-desc{font-size:14px;color:var(--text2);line-height:1.8;margin-bottom:20px}
.project-tech{display:flex;flex-wrap:wrap;gap:6px;margin-bottom:20px}
.tech-pill{padding:3px 10px;border-radius:6px;font-size:11px;font-weight:600;background:rgba(255,255,255,.05);border:1px solid var(--border);color:var(--dim);font-family:'JetBrains Mono',monospace}
.project-link{display:inline-flex;align-items:center;gap:8px;font-size:13px;font-weight:600;color:var(--cyan);transition:gap .2s}
.project-card:hover .project-link{gap:12px}
.project-link svg{width:16px;height:16px;transition:transform .2s}
.project-card:hover .project-link svg{transform:translateX(2px)}
.no-link .project-link{color:var(--dim)}

/* CARD — no-link variant (Slack-only) */
.project-card.no-link{cursor:default}
.project-card.no-link:hover{transform:none;box-shadow:none}

/* VISUALS */
.visual-game{background:linear-gradient(135deg,#0a1628,#112240)}
.visual-money{background:linear-gradient(135deg,#0a0e17,#111827)}
.visual-guide{background:linear-gradient(135deg,#0f0f23,#1a1040)}
.visual-teambot{background:linear-gradient(135deg,#0a0f1e,#0d1a2e)}
.visual-teambot-v1{background:linear-gradient(135deg,#0f1a0a,#182e0d)}

/* GAME PREVIEW */
.game-preview{text-align:center;padding:20px}
.game-screen{background:#0d1b2a;border:1px solid rgba(0,255,136,.2);border-radius:12px;padding:20px;width:260px;box-shadow:0 0 40px rgba(0,255,136,.05)}
.game-hud{display:flex;justify-content:space-between;font-family:'JetBrains Mono',monospace;font-size:11px;margin-bottom:12px;color:var(--dim)}
.game-hud .val{color:var(--green-b);font-weight:700}
.game-chart{height:80px;margin-bottom:12px}
.game-chart svg{width:100%;height:100%}
.game-buttons{display:flex;gap:8px}
.game-btn{flex:1;padding:8px;border-radius:6px;font-size:12px;font-weight:800;text-align:center}
.game-btn.buy{background:rgba(16,185,129,.2);color:var(--green-b);border:1px solid rgba(16,185,129,.3)}
.game-btn.sell{background:rgba(244,63,94,.2);color:var(--red);border:1px solid rgba(244,63,94,.3)}

/* SMART MONEY PREVIEW */
.money-preview{padding:20px}
.money-screen{background:#0a0e17;border:1px solid rgba(6,182,212,.2);border-radius:12px;padding:16px;width:280px;box-shadow:0 0 40px rgba(6,182,212,.05)}
.money-header{font-size:10px;font-weight:700;letter-spacing:1.5px;text-transform:uppercase;color:var(--cyan);margin-bottom:12px}
.money-tokens{display:flex;flex-direction:column;gap:6px}
.money-row{display:flex;align-items:center;justify-content:space-between;padding:6px 8px;background:rgba(255,255,255,.02);border-radius:6px;font-family:'JetBrains Mono',monospace;font-size:11px}
.money-row .sym{font-weight:700;color:var(--text)}
.money-row .price{color:var(--dim)}
.money-badge{padding:2px 6px;border-radius:4px;font-size:9px;font-weight:800;letter-spacing:.5px}
.money-badge.buy{background:rgba(16,185,129,.15);color:var(--green)}
.money-badge.sell{background:rgba(244,63,94,.15);color:var(--red)}
.money-badge.neutral{background:rgba(245,158,11,.15);color:var(--yellow)}
.money-fg{display:flex;align-items:center;gap:8px;margin-top:10px;padding:8px;background:rgba(244,63,94,.05);border:1px solid rgba(244,63,94,.15);border-radius:6px}
.money-fg .num{font-size:22px;font-weight:900;font-family:'JetBrains Mono',monospace;color:var(--red)}
.money-fg .lbl{font-size:10px;color:var(--dim)}

/* GUIDE PREVIEW */
.guide-preview{padding:20px;text-align:center}
.guide-screen{background:#0f1117;border:1px solid rgba(99,102,241,.2);border-radius:12px;padding:20px;width:260px;box-shadow:0 0 40px rgba(99,102,241,.05);text-align:left}
.guide-title-mini{font-size:13px;font-weight:800;color:var(--indigo);margin-bottom:12px}
.guide-topics{display:flex;flex-direction:column;gap:6px}
.guide-topic{display:flex;align-items:center;gap:8px;padding:6px 8px;background:rgba(99,102,241,.05);border-radius:6px;font-size:11px;color:var(--text2)}
.guide-topic .num{width:18px;height:18px;border-radius:50%;background:rgba(99,102,241,.15);color:var(--indigo);display:flex;align-items:center;justify-content:center;font-size:9px;font-weight:800;flex-shrink:0}

/* TEAM BOT PREVIEW */
.teambot-preview{padding:20px;text-align:center}
.teambot-screen{background:#080e1a;border:1px solid rgba(168,85,247,.2);border-radius:12px;padding:16px;width:280px;box-shadow:0 0 40px rgba(168,85,247,.05);text-align:left}
.teambot-header{font-size:10px;font-weight:700;letter-spacing:1.5px;text-transform:uppercase;color:var(--purple);margin-bottom:12px}
.teambot-agents{display:flex;flex-direction:column;gap:5px}
.agent-row{display:flex;align-items:center;gap:8px;padding:5px 8px;background:rgba(255,255,255,.02);border-radius:6px;font-size:11px}
.agent-icon{width:20px;height:20px;border-radius:50%;display:flex;align-items:center;justify-content:center;font-size:10px;flex-shrink:0}
.agent-name{font-weight:600;color:var(--text);flex:1}
.agent-status{font-size:9px;font-weight:700;padding:2px 6px;border-radius:4px}
.status-done{background:rgba(16,185,129,.15);color:var(--green)}
.status-active{background:rgba(168,85,247,.2);color:var(--purple)}
.status-wait{background:rgba(255,255,255,.05);color:var(--dim)}
.teambot-footer{margin-top:10px;padding:7px 8px;background:rgba(168,85,247,.05);border:1px solid rgba(168,85,247,.15);border-radius:6px;font-size:10px;color:var(--dim)}
.teambot-footer span{color:var(--purple);font-weight:700}

/* TEAM BOT V1 PREVIEW */
.teambot-v1-preview{padding:20px;text-align:center}
.slack-screen{background:#0a0f08;border:1px solid rgba(16,185,129,.2);border-radius:12px;padding:16px;width:280px;box-shadow:0 0 40px rgba(16,185,129,.05);text-align:left}
.slack-header{font-size:10px;font-weight:700;letter-spacing:1.5px;text-transform:uppercase;color:var(--green-b);margin-bottom:12px}
.slack-msg{display:flex;flex-direction:column;gap:6px}
.slack-bubble{padding:7px 10px;border-radius:8px;font-size:10px;line-height:1.5}
.slack-user{background:rgba(255,255,255,.04);border:1px solid var(--border);color:var(--text2)}
.slack-bot{background:rgba(16,185,129,.06);border:1px solid rgba(16,185,129,.15);color:var(--text2)}
.slack-bot-label{font-size:9px;font-weight:700;color:var(--green-b);margin-bottom:3px}
.slack-typing{display:flex;gap:3px;padding:4px 0}
.slack-dot{width:5px;height:5px;border-radius:50%;background:var(--green-b);opacity:.5;animation:blink 1.4s ease-in-out infinite}
.slack-dot:nth-child(2){animation-delay:.2s}
.slack-dot:nth-child(3){animation-delay:.4s}
@keyframes blink{0%,80%,100%{opacity:.2}40%{opacity:1}}

/* UTIL */
.footer{text-align:center;padding:4rem 2rem 2rem;color:var(--dim);font-size:12px}
.footer a{color:var(--dim);text-decoration:none;transition:color .2s}
.footer a:hover{color:var(--cyan)}
@media(max-width:800px){.project-card{grid-template-columns:1fr}.project-visual{min-height:200px}.project-info{padding:24px}}
.reveal{opacity:0;transform:translateY(30px);transition:all .6s ease}
.reveal.visible{opacity:1;transform:translateY(0)}
</style>
</head>
<body>

<section class="hero">
<div class="hero-bg"></div>
<div class="hero-grid"></div>
<div class="hero-content">
  <h1 class="hero-name">Matt Jack</h1>
  <p class="hero-sub">Building things that make markets make sense</p>
  <div class="hero-badges">
    <a href="https://dashboard.mattjack.cloud" class="hero-badge badge-cyan">&#x1F4CA; Smart Money</a>
    <a href="/game/" class="hero-badge badge-green">&#x1F3AE; Trading Floor</a>
    <a href="https://teambot.mattjack.cloud" class="hero-badge badge-purple">&#x1F916; Team Bot</a>
  </div>
  <div class="hero-note">&#x1F916; Built using an AI project office</div>
</div>
<img class="surfer-img" src="https://images.unsplash.com/photo-1502680390469-be75c86b636f?w=800&q=80" alt="Surfer">
<div class="scroll-indicator" onclick="document.getElementById('projects').scrollIntoView({behavior:'smooth'})">
  <span>Projects</span>
  <div class="scroll-line"></div>
</div>
</section>

<section class="projects-section" id="projects">
  <div class="section-header reveal">
    <div class="section-label">Portfolio</div>
    <h2 class="section-title">Projects &amp; Services</h2>
    <p class="section-desc">Live tools and platforms spanning quantitative trading, market intelligence, and AI-powered project management.</p>
  </div>

  <div class="project-grid">

    <!-- Smart Money Follows -->
    <a href="https://dashboard.mattjack.cloud" class="project-card reveal">
      <div class="project-visual visual-money">
        <div class="money-preview"><div class="money-screen">
          <div class="money-header">&#x1F4E1; Smart Money Signals</div>
          <div class="money-tokens">
            <div class="money-row"><span class="sym">ETH</span><span class="price">$2,100</span><span class="money-badge buy">BUY</span></div>
            <div class="money-row"><span class="sym">BTC</span><span class="price">$68,050</span><span class="money-badge buy">BUY</span></div>
            <div class="money-row"><span class="sym">SOL</span><span class="price">$82.89</span><span class="money-badge neutral">NEUTRAL</span></div>
            <div class="money-row"><span class="sym">LINK</span><span class="price">$8.77</span><span class="money-badge sell">SELL</span></div>
          </div>
          <div class="money-fg"><span class="num">11</span><div><div style="color:var(--red);font-size:11px;font-weight:700">Extreme Fear</div><div class="lbl">Fear &amp; Greed Index</div></div></div>
        </div></div>
      </div>
      <div class="project-info">
        <div class="project-tag" style="background:rgba(6,182,212,.1);color:var(--cyan);border:1px solid rgba(6,182,212,.2)">&#x1F4CA; Live Dashboard</div>
        <h3 class="project-title">Smart Money Follows</h3>
        <p class="project-desc">Real-time signal engine tracking where smart money flows. Aggregates Nansen wallet analytics, Hyperliquid funding rates, and the Fear &amp; Greed Index into composite trading signals. Paper trades automatically on Kraken when signals cross thresholds.</p>
        <div class="project-tech"><span class="tech-pill">TypeScript</span><span class="tech-pill">Nansen API</span><span class="tech-pill">Hyperliquid</span><span class="tech-pill">Kraken</span><span class="tech-pill">SSE</span><span class="tech-pill">Express</span></div>
        <div class="project-link">Open dashboard <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/></svg></div>
      </div>
    </a>

    <!-- The Trading Floor -->
    <a href="/game/" class="project-card reveal">
      <div class="project-visual visual-game">
        <div class="game-preview"><div class="game-screen">
          <div class="game-hud"><div>P&amp;L: <span class="val">+$2,340</span></div><div>Round <span class="val">3/10</span></div></div>
          <div class="game-chart"><svg viewBox="0 0 220 80" preserveAspectRatio="none"><polyline fill="none" stroke="rgba(16,185,129,0.4)" stroke-width="1.5" points="0,60 20,55 40,58 60,40 80,45 100,30 120,35 140,20 160,25 180,15 200,22 220,10"/><polyline fill="url(#gfill)" stroke="none" points="0,60 20,55 40,58 60,40 80,45 100,30 120,35 140,20 160,25 180,15 200,22 220,10 220,80 0,80"/><defs><linearGradient id="gfill" x1="0" y1="0" x2="0" y2="1"><stop offset="0%" stop-color="rgba(16,185,129,0.15)"/><stop offset="100%" stop-color="rgba(16,185,129,0)"/></linearGradient></defs></svg></div>
          <div class="game-buttons"><div class="game-btn buy">&#x1F4C8; BUY</div><div class="game-btn sell">&#x1F4C9; SELL</div></div>
        </div></div>
      </div>
      <div class="project-info">
        <div class="project-tag" style="background:rgba(16,185,129,.1);color:var(--green-b);border:1px solid rgba(16,185,129,.2)">&#x1F3AE; Interactive Game</div>
        <h3 class="project-title">The Trading Floor</h3>
        <p class="project-desc">A fast-paced options trading simulator built for HFT interview prep. Read live market conditions, manage risk, and compete for the highest P&amp;L across 10 rounds. Features dynamic volatility, breaking news events, and a global leaderboard.</p>
        <div class="project-tech"><span class="tech-pill">JavaScript</span><span class="tech-pill">Canvas</span><span class="tech-pill">PHP</span><span class="tech-pill">MySQL</span><span class="tech-pill">Game Theory</span></div>
        <div class="project-link">Play now <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/></svg></div>
      </div>
    </a>

    <!-- Project Team Bot v3 -->
    <a href="https://teambot.mattjack.cloud" class="project-card reveal">
      <div class="project-visual visual-teambot">
        <div class="teambot-preview"><div class="teambot-screen">
          <div class="teambot-header">&#x1F916; 5-Agent Pipeline</div>
          <div class="teambot-agents">
            <div class="agent-row"><div class="agent-icon" style="background:rgba(6,182,212,.15)">&#x1F4CB;</div><span class="agent-name">Project Manager</span><span class="agent-status status-done">Done</span></div>
            <div class="agent-row"><div class="agent-icon" style="background:rgba(245,158,11,.15)">&#x1F50D;</div><span class="agent-name">Researcher</span><span class="agent-status status-done">Done</span></div>
            <div class="agent-row"><div class="agent-icon" style="background:rgba(168,85,247,.15)">&#x1F4DD;</div><span class="agent-name">Report Creator</span><span class="agent-status status-active">Writing...</span></div>
            <div class="agent-row"><div class="agent-icon" style="background:rgba(16,185,129,.15)">&#x1F4C5;</div><span class="agent-name">Scheduler</span><span class="agent-status status-wait">Waiting</span></div>
            <div class="agent-row"><div class="agent-icon" style="background:rgba(244,63,94,.15)">&#x1F9E0;</div><span class="agent-name">Critic &amp; Reviewer</span><span class="agent-status status-wait">Waiting</span></div>
          </div>
          <div class="teambot-footer">ISO 21500:2021 &bull; <span>Streaming</span> via SSE</div>
        </div></div>
      </div>
      <div class="project-info">
        <div class="project-tag" style="background:rgba(168,85,247,.1);color:var(--purple);border:1px solid rgba(168,85,247,.2)">&#x1F916; AI Platform</div>
        <h3 class="project-title">Project Team Bot v3</h3>
        <p class="project-desc">Enterprise AI project analysis platform powered by a 5-agent Claude pipeline. Paste a brief, choose fast or detailed mode, and watch a virtual PM, Researcher, Report Creator, Scheduler, and Critic work through it sequentially — fully ISO 21500:2021 compliant.</p>
        <div class="project-tech"><span class="tech-pill">Python</span><span class="tech-pill">FastAPI</span><span class="tech-pill">Claude</span><span class="tech-pill">SSE</span><span class="tech-pill">ISO 21500</span></div>
        <div class="project-link">Open app <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/></svg></div>
      </div>
    </a>

    <!-- Project Team Bot v1 (Slack) -->
    <div class="project-card no-link reveal">
      <div class="project-visual visual-teambot-v1">
        <div class="teambot-v1-preview"><div class="slack-screen">
          <div class="slack-header"># project-briefs</div>
          <div class="slack-msg">
            <div class="slack-bubble slack-user">Build a customer data pipeline. Timeline: 6 weeks. Team: 3 engineers.</div>
            <div class="slack-bubble slack-bot">
              <div class="slack-bot-label">&#x1F916; ProjectTeamBot</div>
              Running 4-agent analysis...
              <div class="slack-typing"><div class="slack-dot"></div><div class="slack-dot"></div><div class="slack-dot"></div></div>
            </div>
          </div>
        </div></div>
      </div>
      <div class="project-info">
        <div class="project-tag" style="background:rgba(16,185,129,.1);color:var(--green-b);border:1px solid rgba(16,185,129,.2)">&#x1F4AC; Slack Bot</div>
        <h3 class="project-title">Project Team Bot v1</h3>
        <p class="project-desc">The original 4-agent project analysis bot, living natively in Slack. Post a brief in #project-briefs and a virtual PM, Researcher, Report Creator, and Critic respond in-thread — no web UI needed, just your workspace.</p>
        <div class="project-tech"><span class="tech-pill">Python</span><span class="tech-pill">Slack Bolt</span><span class="tech-pill">Claude</span><span class="tech-pill">Socket Mode</span></div>
        <div class="project-link" style="color:var(--dim)">Slack-native &mdash; no web UI</div>
      </div>
    </div>

    <!-- HFT Crash Course -->
    <a href="/guide/" class="project-card reveal">
      <div class="project-visual visual-guide">
        <div class="guide-preview"><div class="guide-screen">
          <div class="guide-title-mini">&#x1F4D6; The HFT Crash Course</div>
          <div class="guide-topics">
            <div class="guide-topic"><span class="num">1</span> Options &amp; Greeks Deep Dive</div>
            <div class="guide-topic"><span class="num">2</span> Game Theory &amp; EV Thinking</div>
            <div class="guide-topic"><span class="num">3</span> Market Making Mechanics</div>
            <div class="guide-topic"><span class="num">4</span> Probability &amp; Mental Math</div>
            <div class="guide-topic"><span class="num">5</span> HFT Culture &amp; Process</div>
          </div>
        </div></div>
      </div>
      <div class="project-info">
        <div class="project-tag" style="background:rgba(99,102,241,.1);color:var(--indigo);border:1px solid rgba(99,102,241,.2)">&#x1F4D6; Study Guide</div>
        <h3 class="project-title">The HFT Crash Course</h3>
        <p class="project-desc">A comprehensive interview preparation guide for high-frequency trading firms. Covers options theory, the Greeks, volatility trading, game theory, probability puzzles, EV-based decision making, and what HFT firms actually look for in candidates.</p>
        <div class="project-tech"><span class="tech-pill">Options</span><span class="tech-pill">Game Theory</span><span class="tech-pill">Probability</span><span class="tech-pill">Mental Math</span><span class="tech-pill">EV Thinking</span></div>
        <div class="project-link">Read the guide <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/></svg></div>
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

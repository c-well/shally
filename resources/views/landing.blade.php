<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
    <link rel="icon" type="image/png" sizes="32x32" href="/favicon-32.png?v=2">
    <link rel="apple-touch-icon" sizes="180x180" href="/apple-touch-icon.png?v=2">
    <link rel="shortcut icon" href="/favicon.ico?v=2">
    @include('partials.dark-mode')
<meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
@include('partials.seo-head', [
  'title'       => 'The Church of Peace · Shalom SDA Church · Bronx, NY',
  'description' => 'Shalom Seventh-day Adventist Church in the Bronx — Sabbath worship at 11 AM, weekly bulletin, Sabbath School lesson, sermon archive, and prayer meetings on Zoom.',
  'path'        => '/',
])
@include('partials.church-schema')
<meta name="description" content="Shalom Seventh-day Adventist Church · The Church of Peace · 3323 White Plains Rd, Bronx, NY. Sabbath School, worship service, prayer meetings, podcast, and the weekly bulletin.">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,400;0,500;1,500&family=Instrument+Sans:wght@500;600;700&family=Poppins:wght@300;400;500;600&family=JetBrains+Mono:wght@500&display=swap" rel="stylesheet">
<style>
  *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
  html, body { background: var(--parchment); color: var(--ink); font-family: 'Poppins', system-ui, sans-serif; min-height: 100dvh; -webkit-font-smoothing: antialiased; }
  *:focus-visible { outline: 2px solid var(--teal); outline-offset: 2px; border-radius: 3px; }
  a { color: var(--teal); text-decoration: none; }

  /* Font sizer hooks (Granny accessibility) */
  html.font-large body { font-size: 18px; }
  html.font-large h1 { font-size: clamp(70px, 11vw, 130px) !important; }
  html.font-large h2 { font-size: clamp(34px, 4.4vw, 46px) !important; }
  html.font-large .lede, html.font-large p { font-size: 18px; }
  html.font-xlarge body { font-size: 21px; }
  html.font-xlarge h1 { font-size: clamp(86px, 13vw, 156px) !important; }
  html.font-xlarge h2 { font-size: clamp(40px, 5vw, 54px) !important; }
  html.font-xlarge .lede, html.font-xlarge p { font-size: 20px; }

  /* ── Top nav strip ─────────────────────────────────────── */
  .navbar {
    padding: 22px clamp(20px, 5vw, 48px);
    display: flex; align-items: center; justify-content: space-between;
    border-bottom: 1px solid var(--line);
    background: color-mix(in srgb, var(--parchment) 96%, transparent);
    backdrop-filter: blur(6px);
    position: sticky; top: 0; z-index: 50;
  }
  /* Brand wordmark — same Xtreem treatment as the bulletin (app.thechurchofpeace.org) */
  .brand {
    display: inline-block;
    font-family: 'Xtreem', 'Cormorant Garamond', serif;
    font-style: normal; font-weight: 500;
    font-size: 88px;
    letter-spacing: -0.02em;
    line-height: 0.95;
    color: var(--teal);
    text-decoration: none;
    text-transform: lowercase;
  }
  .brand .sub {
    display: block; margin-top: 6px;
    font-family: 'Instrument Sans', sans-serif; font-style: normal;
    font-size: 9px; font-weight: 600; letter-spacing: 0.28em;
    text-transform: uppercase; color: var(--ink-soft);
  }
  .nav-links {
    display: flex; gap: 28px; align-items: center;
    font-family: 'Instrument Sans', sans-serif;
    font-size: 11px; font-weight: 700;
    letter-spacing: 0.22em; text-transform: uppercase;
  }
  .nav-links a {
    color: var(--ink-soft); padding: 8px 0;
    border-bottom: 2px solid transparent;
    transition: color 0.15s, border-color 0.15s;
  }
  .nav-links a:hover { color: var(--ink); border-bottom-color: var(--teal); }
  .nav-links a:focus-visible {
    color: var(--ink);
    border-bottom-color: var(--teal);
    outline: 2px solid var(--teal);
    outline-offset: 4px;
    border-radius: 2px;
  }
  .nav-links .has-menu:focus-visible {
    outline: 2px solid var(--teal);
    outline-offset: 4px;
    border-radius: 4px;
  }
  /* WCAG 2.2 AA — 2.4.11 Focus Not Obscured: ensure focused elements aren't
     hidden under the sticky navbar when scrolling lands on them. */
  :target, :focus-visible { scroll-margin-top: 100px; }
  .nav-links .has-menu { position: relative; }
  .nav-links .has-menu > a::after { content: ' ▾'; opacity: 0.5; font-size: 9px; }
  .nav-links .submenu {
    position: absolute; top: 100%; right: 0; margin-top: 8px;
    background: #fff; border: 1px solid var(--line); border-radius: 6px;
    padding: 8px; min-width: 220px;
    display: none; flex-direction: column;
    box-shadow: 0 18px 36px -16px color-mix(in srgb, var(--ink) 25%, transparent);
  }
  .nav-links .has-menu:hover .submenu,
  .nav-links .has-menu:focus-within .submenu,
  .nav-links .submenu.open { display: flex; }
  .nav-links .submenu a { padding: 10px 14px; border-bottom: 0; border-radius: 4px; }
  .nav-links .submenu a:hover { background: color-mix(in srgb, var(--teal) 8%, transparent); color: var(--teal); }

  /* Submenu sections — when About Us has multiple groupings */
  .submenu.submenu-wide { min-width: 240px; padding: 14px 8px; }
  .submenu.submenu-wide a { padding: 9px 14px; font-size: 14px; line-height: 1.3; }
  .submenu-eyebrow {
    display: block;
    font-family: 'Instrument Sans', sans-serif;
    font-size: 9px; font-weight: 700;
    letter-spacing: 0.22em; text-transform: uppercase;
    color: var(--ink-soft);
    opacity: 0.55;
    padding: 12px 14px 4px;
  }
  .submenu-eyebrow:first-child { padding-top: 4px; }

  /* Nav tools — search + text-size icons in the header chrome */
  .nav-tool {
    display: inline-flex; align-items: center; justify-content: center;
    width: 32px; height: 32px;
    padding: 0;
    margin-left: 4px;
    background: transparent;
    border: 1px solid var(--line);
    border-radius: 999px;
    color: var(--ink-soft);
    cursor: pointer;
    transition: color 0.15s, border-color 0.15s, background 0.15s;
  }
  .nav-tool:hover { color: var(--teal); border-color: var(--teal); }
  .nav-tool:focus-visible { outline: 2px solid var(--teal); outline-offset: 2px; }
  .nav-tool-aa {
    font-family: 'Cormorant Garamond', serif;
    font-size: 14px; font-weight: 500;
    letter-spacing: -0.5px; line-height: 1;
  }
  html.font-large .nav-tool-aa { font-size: 16px; }
  html.font-xlarge .nav-tool-aa { font-size: 18px; }
  html.dark .nav-tool { color: #9e9e9e; border-color: rgba(255,255,255,0.18); }
  html.dark .nav-tool:hover { color: #4fb8d4; border-color: #4fb8d4; }

  
  /* Tools cluster — search + text size + hamburger. Always visible. */
  .nav-tools {
    display: flex; align-items: center; gap: 6px;
  }
  /* On desktop the cluster sits inside the navbar's flex row, after .nav-links.
     The .nav-mobile-toggle is hidden (existing rule already does this).
     On mobile the cluster collapses to just the icons + hamburger; the
     hamburger toggles .nav-links visibility independently. */
  @media (max-width: 720px) {
    .nav-tools .nav-tool { width: 36px; height: 36px; }
  }

  
  /* Accordion mobile drawer — convert About Us hover-dropdown into a
     collapsible accordion when nav-links is opened on mobile. */
  @media (max-width: 720px) {
    /* When drawer is open, About Us submenu expands inline (not floating) */
    .nav-links.open .has-menu {
      display: block;
      width: 100%;
    }
    .nav-links.open .has-menu > a {
      display: block;
      padding: 14px 18px;
      font-size: 14px;
      letter-spacing: 0.18em;
    }
    /* Default: submenu collapsed on mobile */
    .nav-links.open .submenu {
      display: none !important;
      position: static !important;
      box-shadow: none;
      border: 0;
      padding: 0 0 8px 18px;
      background: transparent !important;
    }
    /* When About Us is "active" (we'll toggle via JS), expand as a column */
    .nav-links.open .has-menu.is-expanded .submenu {
      display: flex !important;
      flex-direction: column !important;
    }
    .nav-links.open .has-menu.is-expanded .submenu a,
    .nav-links.open .has-menu.is-expanded .submenu .submenu-eyebrow {
      display: block;
      width: 100%;
    }
    .nav-links.open .has-menu.is-expanded > a::after {
      content: ' ▴';
    }
    .nav-links.open .submenu a {
      padding: 8px 14px !important;
      font-size: 13px !important;
      letter-spacing: 0.10em;
    }
    .nav-links.open .submenu-eyebrow {
      padding: 10px 14px 4px;
      font-size: 9px;
    }
  }

    .nav-mobile-toggle {
    display: none; background: none; border: 0; cursor: pointer;
    padding: 8px; color: var(--ink);
  }
  @media (max-width: 820px) {
    .nav-links { display: none; }
    .nav-mobile-toggle { display: inline-flex; }
    .nav-links.open {
      display: flex; flex-direction: column; align-items: stretch;
      position: absolute; top: 100%; left: 0; right: 0;
      background: #fff; border-bottom: 1px solid var(--line);
      padding: 14px 22px 22px; gap: 14px;
    }
    .nav-links.open .submenu { position: static; box-shadow: none; border: 0; padding-left: 18px; padding-right: 0; display: flex; }
    .nav-links.open .has-menu > a::after { display: none; }
  }

  /* ── HERO ─────────────────────────────────────────────── */
  .hero {
    text-align: center;
    padding: clamp(48px, 9vh, 104px) clamp(20px, 5vw, 32px) clamp(56px, 10vh, 96px);
    max-width: 1100px; margin: 0 auto;
  }
  .hero-eyebrow {
    font-family: 'Instrument Sans', sans-serif;
    font-size: 11px; font-weight: 700; letter-spacing: 0.36em;
    text-transform: uppercase; color: var(--teal);
    margin-bottom: 22px; text-wrap: balance;
  }
  .hero h1 {
    font-family: 'Cormorant Garamond', serif;
    font-style: italic;
    font-size: clamp(56px, 9vw, 108px);
    font-weight: 500; line-height: 1.02;
    letter-spacing: -0.035em;
    color: var(--ink);
    max-width: 900px; margin: 0 auto;
  }
  .hero h1 em {
    font-style: normal; color: var(--teal);
    font-weight: 500;
  }
  .hero .lede {
    margin: 28px auto 36px;
    max-width: 580px;
    font-size: clamp(15px, 1.6vw, 17px);
    line-height: 1.65; color: var(--ink-soft);
  }
  /* The lede is THREE separate thoughts — a verse, what we do, and an
     invitation to a newcomer — and every <p> inside it was margin:0, so they
     ran together as one centred wall that nobody finishes reading. Give them
     real air, and let the verse look like a verse. */
  .hero .lede p { margin: 0 0 1.05em; }
  .hero .lede p:last-child { margin-bottom: 0; }
  .hero .lede p:first-child {
    font-family: 'Lora', 'Cormorant Garamond', Georgia, serif;
    font-size: 1.18em;
    line-height: 1.5;
    color: var(--ink);
    margin-bottom: 1.35em;
  }
  .hero .lede p:first-child em { font-style: italic; }
  /* The newcomer line is the one that asks for something, so it sits slightly
     apart and quieter — an aside, not another claim. */
  .hero .lede p:last-child {
    font-size: .94em;
    color: var(--ink-faint, rgba(26,35,50,.52));
    padding-top: .5em;
  }
  .hero-cta {
    display: inline-flex; align-items: center; justify-content: center;
    background: var(--teal); color: #fff;
    border: 1px solid var(--teal);
    padding: 16px 36px; border-radius: 5px;
    font-family: 'Instrument Sans', sans-serif;
    font-size: 12px; font-weight: 700;
    letter-spacing: 0.22em; text-transform: uppercase;
    transition: background 0.15s;
  }
  .hero-cta:hover { background: var(--teal-dark); border-color: var(--teal-dark); }
  .hero-cta-secondary {
    display: inline-flex; align-items: center; justify-content: center;
    margin-left: 12px;
    color: var(--ink-soft); border: 1px solid var(--line);
    padding: 16px 28px; border-radius: 5px;
    font-family: 'Instrument Sans', sans-serif;
    font-size: 12px; font-weight: 700;
    letter-spacing: 0.22em; text-transform: uppercase;
    transition: color 0.15s, border-color 0.15s;
  }
  .hero-cta-secondary:hover { color: var(--teal); border-color: var(--teal); }

  /* ── Section header ───────────────────────────────────── */
  section.block { padding: clamp(56px, 10vh, 96px) clamp(20px, 5vw, 32px); max-width: 1080px; margin: 0 auto; }
  .section-eyebrow {
    text-align: center;
    font-family: 'Instrument Sans', sans-serif;
    font-size: 11px; font-weight: 700; letter-spacing: 0.32em;
    text-transform: uppercase; color: var(--teal);
    margin-bottom: 16px;
  }
  h2 {
    text-align: center;
    font-family: 'Cormorant Garamond', serif;
    font-size: clamp(32px, 4vw, 42px); font-weight: 500;
    letter-spacing: -0.025em; line-height: 1.1;
    color: var(--ink);
    max-width: 720px; margin: 0 auto;
  }
  .section-sub { text-align: center; margin-top: 18px; max-width: 540px; margin-left: auto; margin-right: auto; font-size: 15px; line-height: 1.6; color: var(--ink-soft); }

  /* ── Schedule cards ───────────────────────────────────── */
  .schedule {
    margin-top: 56px;
    display: flex; flex-wrap: wrap; gap: 14px;
    justify-content: center;   /* an orphan card on a wrapped row centers instead of hugging left */
  }
  .schedule .svc-card { flex: 0 1 240px; min-width: 200px; }
  .svc-card {
    background: #fff; border: 1px solid var(--line); border-radius: 8px;
    padding: 24px 22px;
    text-align: center;
    transition: border-color 0.15s, transform 0.12s, box-shadow 0.15s;
  }
  .svc-card:hover { border-color: var(--teal); transform: translateY(-2px); box-shadow: 0 12px 28px -16px color-mix(in srgb, var(--teal) 25%, transparent); }
  .svc-card .svc-name {
    font-family: 'Cormorant Garamond', serif;
    font-size: 22px; font-weight: 500;
    color: var(--ink); margin-bottom: 6px;
    letter-spacing: -0.012em;
  }
  .svc-card .svc-when {
    font-family: 'JetBrains Mono', monospace;
    font-size: 12px; letter-spacing: 0.04em;
    color: var(--teal); margin-bottom: 6px;
  }
  .svc-card .svc-where {
    font-family: 'Instrument Sans', sans-serif;
    font-size: 10px; letter-spacing: 0.18em; text-transform: uppercase;
    color: var(--ink-soft); font-weight: 600;
  }
  .svc-card .svc-where.zoom { color: var(--brass); }

  /* ── Cards row (Bulletin / Lesson / Podcast) ──────────── */
  .feature-row {
    margin-top: 56px;
    display: grid; gap: 18px;
    grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
  }
  .feature-card {
    background: #fff; border: 1px solid var(--line); border-radius: 10px;
    padding: 28px 26px;
    display: flex; flex-direction: column;
    transition: border-color 0.15s, transform 0.12s, box-shadow 0.15s;
  }
  .feature-card:hover { border-color: var(--teal); transform: translateY(-2px); box-shadow: 0 12px 28px -16px color-mix(in srgb, var(--teal) 25%, transparent); }
  .feature-card .fc-eyebrow {
    font-family: 'Instrument Sans', sans-serif;
    font-size: 10px; font-weight: 700; letter-spacing: 0.28em;
    text-transform: uppercase; color: var(--teal); margin-bottom: 12px;
  }
  .feature-card .fc-title {
    font-family: 'Cormorant Garamond', serif;
    font-size: 30px; font-weight: 500; color: var(--ink);
    letter-spacing: -0.02em; line-height: 1.1; margin-bottom: 10px;
  }
  .feature-card .fc-sub {
    color: var(--ink-soft); font-size: 14px; line-height: 1.55;
    margin-bottom: 18px; flex: 1;
  }
  .feature-card .fc-arrow {
    font-family: 'Instrument Sans', sans-serif;
    font-size: 11px; font-weight: 700; letter-spacing: 0.22em;
    text-transform: uppercase; color: var(--teal);
  }

  /* ── YouTube section ──────────────────────────────────── */
  .youtube-wrap {
    margin: 40px auto 0;
    max-width: 880px; aspect-ratio: 16 / 9;
    border: 1px solid var(--line); border-radius: 10px; overflow: hidden;
    box-shadow: 0 18px 40px -20px color-mix(in srgb, var(--ink) 25%, transparent);
    background: #000;
  }
  .youtube-wrap iframe { width: 100%; height: 100%; border: 0; display: block; }

  /* ── Connect block ────────────────────────────────────── */
  /* Four tiles, so four across, or two by two when there is not room.
     Never 3 + 1: auto-fit left Facebook alone on a second row. */
  .connect-row {
    margin-top: 40px;
    display: grid; gap: 14px;
    grid-template-columns: repeat(4, minmax(0, 1fr));
    max-width: 960px; margin-left: auto; margin-right: auto;
  }
  @media (max-width: 820px) {
    .connect-row { grid-template-columns: repeat(2, minmax(0, 1fr)); max-width: 520px; }
  }
  .connect-tile {
    display: flex; flex-direction: column; align-items: center; gap: 10px;
    padding: 22px 18px;
    background: #fff; border: 1px solid var(--line); border-radius: 8px;
    text-align: center;
    transition: border-color 0.15s, transform 0.12s;
    color: var(--ink);
  }
  .connect-tile:hover { border-color: var(--teal); transform: translateY(-2px); }
  .connect-tile svg { width: 28px; height: 28px; color: var(--teal); }
  .connect-tile .ct-name {
    font-family: 'Instrument Sans', sans-serif;
    font-size: 11px; font-weight: 700; letter-spacing: 0.22em;
    text-transform: uppercase;
  }
  .connect-tile .ct-sub {
    font-size: 12px; color: var(--ink-soft);
  }

  /* ── Donate band ──────────────────────────────────────── */
  .donate-band {
    margin: 64px auto 0; padding: 56px 32px;
    max-width: 840px;
    background: var(--teal); color: #fff;
    border-radius: 12px;
    text-align: center;
    box-shadow: 0 24px 48px -22px color-mix(in srgb, var(--teal) 40%, transparent);
  }
  .donate-band h3 {
    font-family: 'Cormorant Garamond', serif;
    font-size: clamp(28px, 4vw, 38px); font-weight: 500;
    letter-spacing: -0.02em; line-height: 1.1;
    margin-bottom: 14px;
  }
  .donate-band p { color: rgba(255,255,255,0.85); margin-bottom: 26px; max-width: 480px; margin-left: auto; margin-right: auto; }
  .donate-band a {
    display: inline-block;
    background: #fff; color: var(--teal);
    padding: 16px 36px; border-radius: 5px;
    font-family: 'Instrument Sans', sans-serif;
    font-size: 12px; font-weight: 700;
    letter-spacing: 0.22em; text-transform: uppercase;
    transition: background 0.15s;
  }
  .donate-band a:hover { background: var(--parchment); }

  /* ── Footer ───────────────────────────────────────────── */
  footer.site {
    margin-top: 64px;
    padding: 48px clamp(20px, 5vw, 40px) 64px;
    text-align: center;
    border-top: 1px solid var(--line);
    color: var(--ink-soft);
  }
  footer.site .footer-brand {
    font-family: 'Xtreem', 'Cormorant Garamond', serif;
    font-size: 72px; font-weight: 500; font-style: normal; text-transform: lowercase; line-height: 0.95;
    color: var(--teal); margin-bottom: 8px; letter-spacing: -0.02em;
  }
  footer.site address {
    font-style: normal;
    font-family: 'Instrument Sans', sans-serif;
    font-size: 11px; letter-spacing: 0.18em;
    text-transform: uppercase; line-height: 1.85;
    color: var(--ink-soft); margin-bottom: 24px;
  }
  footer.site address a { color: var(--ink-soft); border-bottom: 1px solid transparent; transition: color 0.15s, border-color 0.15s; }
  footer.site address a:hover { color: var(--teal); border-bottom-color: var(--teal); }
  footer.site .socials { display: flex; gap: 16px; justify-content: center; margin-bottom: 24px; }
  footer.site .socials a {
    width: 40px; height: 40px;
    display: inline-flex; align-items: center; justify-content: center;
    border: 1px solid var(--line); border-radius: 50%;
    color: var(--ink-soft);
    transition: color 0.15s, border-color 0.15s;
  }
  footer.site .socials a:hover { color: var(--teal); border-color: var(--teal); }
  footer.site .socials svg { width: 16px; height: 16px; }
  footer.site .copy {
    font-family: 'JetBrains Mono', monospace;
    font-size: 10px; letter-spacing: 0.16em; text-transform: uppercase;
    color: var(--ink-soft); opacity: 0.7;
  }

  /* ── Font sizer (bottom-right floating) ───────────────── */
  .font-toggle {
    position: fixed; bottom: 22px; right: 22px;
    display: inline-flex; align-items: center; gap: 6px;
    padding: 10px 14px;
    background: #fff; border: 1px solid var(--line); border-radius: 999px;
    box-shadow: 0 6px 18px -8px color-mix(in srgb, var(--ink) 25%, transparent);
    cursor: pointer; user-select: none;
    font-family: 'Instrument Sans', sans-serif;
    font-size: 11px; font-weight: 700;
    letter-spacing: 0.18em; text-transform: uppercase;
    color: var(--ink-soft); z-index: 100;
    transition: border-color 0.15s, color 0.15s;
  }
  .font-toggle:hover { border-color: var(--teal); color: var(--teal); }
  .font-toggle .aa { font-family: 'Cormorant Garamond', serif; font-size: 18px; line-height: 1; letter-spacing: -0.5px; }

  @media (max-width: 600px) {
    .hero { padding-top: 40px; padding-bottom: 40px; }
    .hero h1 { font-size: 44px; }
    .hero-eyebrow { letter-spacing: 0.24em; line-height: 1.7; margin-bottom: 16px; }
    .hero .lede { margin-top: 24px; }
    .hero-cta-secondary { margin-left: 0; margin-top: 12px; }
    .donate-band { padding: 40px 24px; margin-top: 48px; }
  }

  /* ── Hero photo slider ─────────────────────────────────── */
  /* Fixed-dimension slider: the container height is locked so the page layout doesn't
     jump as slides change. Images fit INSIDE that area with `object-fit: contain` — they
     shrink to fit without cropping. The letterbox space is parchment so it reads as a
     framed photograph rather than empty void. Previously used `cover` which guaranteed
     fills but cropped portrait shots (heads cut off). */
  .slider-section { padding: 0; max-width: 100%; margin: 0; background: var(--parchment); }
  /* Editable intro block above the slider — admin-managed at /admin/pages @include('partials._ar') slider-intro.
     Stays out of the slider's fixed dimensions; sits above on its own row. */
  .slider-intro { max-width: 760px; margin: 0 auto; padding: 56px 24px 32px; text-align: center; }
  .slider-intro-eyebrow {
    font-family: 'Instrument Sans', sans-serif;
    font-size: 11px; letter-spacing: 0.22em; text-transform: uppercase;
    color: var(--ink-soft); margin-bottom: 14px;
  }
  .slider-intro-title {
    font-family: 'Cormorant Garamond', serif; font-weight: 500;
    font-size: clamp(28px, 4vw, 42px); color: var(--ink);
    line-height: 1.15; margin-bottom: 14px; letter-spacing: -0.015em;
  }
  .slider-intro-body { color: var(--ink-soft); font-size: 16px; line-height: 1.65; }
  .slider-intro-body p { margin-bottom: 12px; }
  .slider-intro-body p:last-child { margin-bottom: 0; }
  @media (max-width: 600px) {
    .slider-intro { padding: 40px 20px 24px; }
  }
  .slider {
    position: relative; width: 100%; height: clamp(360px, 60vh, 620px);
    overflow: hidden; background: var(--parchment);
  }
  .slider-track {
    display: flex; height: 100%; width: 100%;
    transition: transform 1.1s cubic-bezier(0.7, 0, 0.3, 1);
    /* (When the JS snaps back to a cloned slide for seamless looping, it temporarily
       overrides this with `transition: none` to make the snap invisible.) */
  }
  .slide { position: relative; flex: 0 0 100%; height: 100%; background: var(--parchment); }
  .slide img { width: 100%; height: 100%; object-fit: contain; object-position: center center; display: block; }
  .slide-overlay {
    position: absolute; inset: 0;
    background: linear-gradient(180deg, rgba(0,0,0,0) 30%, rgba(0,0,0,0.65) 100%);
    display: flex; flex-direction: column; justify-content: flex-end;
    padding: clamp(28px, 5vw, 56px);
    color: #fff;
  }
  .slide-caption {
    font-family: 'Cormorant Garamond', serif;
    font-size: clamp(28px, 4.5vw, 52px); font-weight: 500;
    font-style: italic; letter-spacing: -0.02em;
    line-height: 1.05; max-width: 720px;
  }
  .slide-subcaption {
    margin-top: 12px;
    font-family: 'Instrument Sans', sans-serif;
    font-size: 11px; font-weight: 700;
    letter-spacing: 0.28em; text-transform: uppercase;
    opacity: 0.85;
  }
  .slider-dots {
    position: absolute; bottom: 18px; left: 50%; transform: translateX(-50%);
    display: flex; gap: 8px; z-index: 5;
  }
  .slider-dots button {
    width: 8px; height: 8px; border-radius: 50%;
    background: rgba(255,255,255,0.4); border: 0; padding: 0; cursor: pointer;
    transition: background 0.2s, transform 0.2s;
  }
  .slider-dots button.active { background: #fff; transform: scale(1.3); }
  .slider-arrow {
    position: absolute; top: 50%; transform: translateY(-50%);
    width: 44px; height: 44px; border-radius: 50%;
    background: rgba(0,0,0,0.4); border: 0; cursor: pointer;
    color: #fff; font-size: 22px; line-height: 0;
    display: flex; align-items: center; justify-content: center;
    z-index: 5; transition: background 0.2s;
  }
  .slider-arrow:hover { background: rgba(0,0,0,0.65); }
  .slider-arrow.prev { left: 18px; }
  .slider-arrow.next { right: 18px; }
  @media (max-width: 600px) { .slider-arrow { display: none; } }


  /* Scripture-of-the-day swap — CSS grid stacks both layers in the same cell so
     the stage auto-sizes to whichever paragraph is taller (no clipping, no jump). */
  /* ── Apple Stack hero (Layouts shelf: cwell-bible/layouts/apple-stack) ──
     A title, one line, two buttons, a big photo. Nothing fades or swaps. */
  .apple-stack {
    background: var(--parchment, #f5f0fb); color: var(--ink);
    display: flex; flex-direction: column; align-items: center; text-align: center;
    padding: clamp(64px, 9vw, 120px) clamp(20px, 3vw, 40px) 0;
    overflow: hidden;
  }
  .apple-stack__text { max-width: 760px; min-width: 0; }
  .lay-title {
    margin: 0;
    font-family: 'Cormorant Garamond', Georgia, serif;
    font-weight: 500; font-style: normal;
    font-size: clamp(44px, 6.6vw, 84px);
    line-height: 1.02; letter-spacing: -0.012em;
    color: var(--ink); text-wrap: balance;
  }
  .lay-sub {
    margin: clamp(12px, 1.4vw, 16px) 0 0;
    font-family: 'Poppins', system-ui, sans-serif;
    font-weight: 300; font-size: clamp(19px, 1.9vw, 24px);
    line-height: 1.4; letter-spacing: -0.005em;
    color: #4a5568; text-wrap: balance;
  }
  .lay-actions {
    display: flex; flex-wrap: wrap; justify-content: center;
    gap: 14px; margin-top: clamp(28px, 2.8vw, 34px);
  }
  .lay-actions + .lay-actions { margin-top: 14px; }
  .lay-btn {
    display: inline-flex; align-items: center; justify-content: center; gap: 10px;
    min-height: 44px; padding: 0 22px; box-sizing: border-box;
    border-radius: 6px; border: 1px solid var(--teal);
    background: var(--teal); color: #fff;
    font: 500 15px/1.2 'Poppins', system-ui, sans-serif;
    text-decoration: none; text-align: center;
    transition: background .2s, color .2s, border-color .2s;
  }
  .lay-btn:hover { background: var(--teal-dark, #4f3768); border-color: var(--teal-dark, #4f3768); color: #fff; }
  .lay-btn--ghost { background: transparent; color: var(--teal); border-color: color-mix(in srgb, var(--teal) 55%, transparent); }
  .lay-btn--ghost:hover { background: color-mix(in srgb, var(--teal) 8%, transparent); color: var(--teal); border-color: var(--teal); }
  .lay-btn:focus-visible { outline: 2px solid var(--teal); outline-offset: 3px; }
  .lay-btn .live-cta-dot { flex: none; }
  .apple-stack__media {
    display: block; width: min(1040px, 100%); height: auto;
    aspect-ratio: 1040 / 540; object-fit: cover; object-position: center 30%;
    margin-top: clamp(48px, 5.6vw, 72px);
    border-radius: 16px 16px 0 0;
    background: color-mix(in srgb, var(--teal) 10%, #fff);
  }
  @media (max-width: 600px) {
    .lay-actions { flex-direction: column; align-items: stretch; max-width: 340px; margin-inline: auto; }
    .apple-stack__media { aspect-ratio: 4 / 3; border-radius: 12px 12px 0 0; }
  }
  /* Text-size control: the one line grows with the rest of the page. */
  html.font-large .lay-sub { font-size: 24px; }
  html.font-xlarge .lay-sub { font-size: 27px; }

  .lede-stage { display: grid; max-width: 580px; margin: 0 auto; }
  .lede-stage > .lede {
    grid-area: 1 / 1;   /* same cell — stacked */
    transition: opacity 0.9s ease, transform 0.9s ease;
  }
  .lede-stage .lede-welcome { opacity: 1; transform: translateY(0); }
  .lede-stage .lede-verse   { opacity: 0; transform: translateY(8px); pointer-events: none; }
  .lede-stage.swapped .lede-welcome { opacity: 0; transform: translateY(-8px); pointer-events: none; }
  .lede-stage.swapped .lede-verse   { opacity: 1; transform: translateY(0); pointer-events: auto; }
  .lede-verse .verse-text {
    font-family: 'Cormorant Garamond', serif;
    font-style: italic; font-weight: 500;
    font-size: 22px; line-height: 1.5;
    color: var(--ink); letter-spacing: -0.005em;
    margin: 0;
  }
  .lede-verse .verse-ref {
    margin-top: 12px;
    font-family: 'Cormorant Garamond', serif;
    font-style: normal; font-weight: 500;
    font-size: 14px; color: var(--ink-soft);
    letter-spacing: 0.04em;
  }
  /* Breathing space between lede and CTAs */
  .hero-cta, .hero-cta-secondary { margin-top: 36px; }
  .verse-toggle-wrap { display: block; text-align: center; margin-top: 22px; }
  .verse-toggle {
    display: inline-flex; align-items: center; gap: 8px;
    padding: 6px 4px;
    background: transparent; border: 0; cursor: pointer;
    font-family: 'Instrument Sans', sans-serif;
    font-size: 11px; font-weight: 700; letter-spacing: 0.18em; text-transform: uppercase;
    color: #2d8659;
    transition: color 0.15s, opacity 0.4s;
  }
  .verse-toggle:hover { color: #1f6843; }
  .verse-toggle.hidden { opacity: 0; pointer-events: none; }
  .verse-toggle-dot { width: 6px; height: 6px; border-radius: 50%; background: #2d8659; }

  /* ── zoom schedule cards (join affordance + live pulse) ── */
  .svc-join { margin-top: 10px; font: 700 11px 'Instrument Sans', sans-serif; letter-spacing: 0.1em; text-transform: uppercase; color: var(--teal, #03617A); }
  /* Service takeover: the on-now card owns the stage in deep green */
  .svc-hero { display: block; max-width: 560px; margin: 56px auto 0; background: #1f6843; color: #fff; border-radius: 14px; padding: 34px 36px; text-align: center; text-decoration: none; box-shadow: 0 18px 44px -18px rgba(31,104,67,.55); }
  a.svc-hero:hover { filter: brightness(1.06); }
  .svc-hero-now { font: 700 11px 'Instrument Sans', sans-serif; letter-spacing: 0.2em; text-transform: uppercase; opacity: .85; animation: pbPulse 2.2s ease-in-out infinite; }
  .svc-hero-name { font-family: 'Cormorant Garamond', serif; font-size: clamp(30px, 5vw, 40px); font-weight: 500; margin-top: 10px; line-height: 1.1; }
  .svc-hero-cta { display: inline-block; margin-top: 18px; font: 700 12px 'Instrument Sans', sans-serif; letter-spacing: 0.12em; text-transform: uppercase; border: 1px solid rgba(255,255,255,.5); border-radius: 8px; padding: 12px 20px; }
  .svc-hero-stack { display: inline-flex; flex-direction: column; align-items: stretch; max-width: 100%; }
  .svc-hero-stack .svc-hero-cta { margin-top: 18px; }
  .svc-hero-sub { margin-top: 12px; font: 500 11.5px 'Instrument Sans', sans-serif; letter-spacing: 0.04em; opacity: .85; line-height: 1.5; width: 0; min-width: 100%; }
  .svc-others { margin-top: 22px; text-align: center; font: 500 13px 'Instrument Sans', sans-serif; color: var(--ink-soft); display: flex; gap: 10px 14px; justify-content: center; flex-wrap: wrap; }
  .svc-others a { color: var(--teal); text-decoration: none; }
  .svc-others a:hover { text-decoration: underline; }
  .svc-others .dotsep { color: var(--ink-faint, #6b7280); }
  @media (prefers-reduced-motion: reduce) { .svc-hero-now { animation: none; } }
  .svc-card.svc-live { border-color: var(--teal, #03617A); box-shadow: 0 0 0 3px color-mix(in srgb, var(--teal, #03617A) 15%, transparent); }
  .svc-card.svc-live .svc-join { animation: pbPulse 2s ease-in-out infinite; }
  @keyframes pbPulse { 0%, 100% { opacity: 1; } 50% { opacity: 0.55; } }
  @media (prefers-reduced-motion: reduce) { .svc-card.svc-live .svc-join { animation: none; } }

    /* LIVE_HERO — appears only when YouTube channel is broadcasting */
  .hero-cta.live-cta {
    background: var(--brass, #7a3e9a);
    color: #fff;
    border: 0;
    display: inline-flex; align-items: center; gap: 10px;
    box-shadow: 0 10px 32px rgba(122,62,154,0.25);
  }
  .hero-cta.live-cta:hover { background: color-mix(in srgb, var(--brass, #7a3e9a) 88%, #fff); }
  .live-cta-dot {
    width: 7px; height: 7px; background: #fff; border-radius: 50%;
    animation: liveDotPulse 2.2s ease-in-out infinite;
  }
  @keyframes liveDotPulse {
    0% { box-shadow: 0 0 0 0 rgba(255,255,255,0.55); }
    70% { box-shadow: 0 0 0 7px rgba(255,255,255,0); }
    100% { box-shadow: 0 0 0 0 rgba(255,255,255,0); }
  }
  .hero-live-links {
    margin-top: 24px;
    font-family: 'Instrument Sans', sans-serif;
    font-size: 11px; letter-spacing: 0.16em; text-transform: uppercase; font-weight: 600;
  }
  .hero-live-links a {
    color: var(--ink-soft, #5a6478);
    text-decoration: none;
    border-bottom: 1px solid color-mix(in srgb, var(--brass, #7a3e9a) 45%, transparent);
    padding-bottom: 2px;
    margin: 0 12px;
    transition: color 0.18s, border-color 0.18s;
  }
  .hero-live-links a:hover { color: var(--ink, #1a2332); border-color: var(--brass, #7a3e9a); }
  .hero-live-links span { color: var(--ink-soft, #c4bed1); }

  /* LIGHTBOX — YouTube live embed modal */
  .lb-backdrop {
    position: fixed; inset: 0;
    background: rgba(10,10,18,0.88);
    display: none;
    align-items: center; justify-content: center;
    z-index: 9999;
    padding: 20px;
    backdrop-filter: blur(4px);
  }
  .lb-backdrop.open { display: flex; animation: lbFade 0.18s ease; }
  @keyframes lbFade { from { opacity: 0; } to { opacity: 1; } }
  .lb-frame {
    position: relative;
    width: 100%; max-width: 1080px;
    aspect-ratio: 16/9;
    background: #000;
    border-radius: 6px; overflow: hidden;
    box-shadow: 0 24px 80px rgba(0,0,0,0.5);
  }
  .lb-frame iframe { width: 100%; height: 100%; border: 0; }
  .lb-close {
    position: absolute; top: -44px; right: 0;
    background: transparent; border: 0;
    color: #fff; font-size: 28px; line-height: 1;
    cursor: pointer; padding: 4px 10px;
    font-family: inherit; opacity: 0.7;
    transition: opacity 0.15s;
  }
  .lb-close:hover { opacity: 1; }
  body.lb-open { overflow: hidden; }

  /* ── PLAN 1: section titles (KC 2026-11-12). The display serif is for the
     big headlines only; section titles are plain bold sans, and the small
     spaced-out capital labels above them are gone. ── */
  section.block .section-eyebrow { display: none; }
  section.block { padding-top: clamp(72px, 9vw, 112px); padding-bottom: clamp(72px, 9vw, 112px); }
  section.block > h2 {
    font-family: 'Poppins', system-ui, sans-serif; font-weight: 600;
    font-size: clamp(28px, 3.2vw, 40px); letter-spacing: -0.025em; line-height: 1.1;
    max-width: 760px; text-wrap: balance;
  }
  section.block > .section-sub {
    margin-top: 12px; max-width: 600px;
    font-family: 'Poppins', system-ui, sans-serif; font-weight: 300;
    font-size: clamp(18px, 1.8vw, 21px); line-height: 1.45; color: #4a5568; text-wrap: balance;
  }

  /* ── PLAN 3: Every week. Even cards, one row (two by two on a phone). ── */
  .schedule {
    margin-top: 40px; display: grid; gap: 16px;
    grid-template-columns: repeat(var(--n, 4), minmax(0, 1fr));
    max-width: 1040px; margin-left: auto; margin-right: auto;
  }
  @media (max-width: 820px) { .schedule { grid-template-columns: repeat(2, minmax(0, 1fr)); } }
  .schedule .svc-card { min-width: 0; }
  .svc-card {
    display: flex; flex-direction: column; gap: 6px; min-height: 160px;
    background: #fff; border: 0; border-radius: 14px; padding: 24px 22px;
    text-align: left; color: var(--ink); text-decoration: none;
  }
  .svc-card:hover { transform: translateY(-2px); box-shadow: 0 14px 30px -18px color-mix(in srgb, var(--ink) 35%, transparent); }
  .svc-card .svc-name { font-family: 'Poppins', system-ui, sans-serif; font-weight: 600; font-size: 19px; letter-spacing: -0.02em; margin: 0; }
  .svc-card .svc-when { font-family: 'Poppins', system-ui, sans-serif; font-size: 15px; letter-spacing: 0; color: #4a5568; margin: 0; }
  .svc-card .svc-where, .svc-card .svc-join {
    margin-top: auto; font-family: 'Poppins', system-ui, sans-serif; font-size: 14px; font-weight: 500;
    letter-spacing: 0; text-transform: none; color: var(--teal);
  }
  .svc-hero { background: var(--teal); border-radius: 16px; box-shadow: 0 18px 44px -18px color-mix(in srgb, var(--teal) 55%, transparent); }
  .svc-hero-now, .svc-hero-cta, .svc-hero-sub { font-family: 'Poppins', system-ui, sans-serif; letter-spacing: 0; text-transform: none; }
  .svc-hero-now { font-size: 14px; font-weight: 500; }
  .svc-hero-name { font-family: 'Poppins', system-ui, sans-serif; font-weight: 600; letter-spacing: -0.02em; }
  .svc-hero-cta { font-size: 15px; font-weight: 500; border-radius: 6px; }
  .svc-others { font-family: 'Poppins', system-ui, sans-serif; font-size: 14px; }
  .svc-others a { color: var(--teal); }

  /* ── PLAN 4: Photos. Contained, rounded, plain arrows. ── */
  .slider-section { background: transparent; padding: 0 clamp(20px, 5vw, 48px) clamp(56px, 7vw, 88px); }
  .slider { max-width: 1120px; margin: 0 auto; border-radius: 16px; background: transparent; }
  .slide { background: transparent; }
  /* The frame is 3:2, the shape most of the photos are, so they fill it whole.
     A portrait or near-square photo shows complete over a blurred copy of itself
     (class .fit, set by the script at the end of the page), never cropped, never on a flat band. */
  .slider { height: auto; aspect-ratio: 3 / 2; }
  .slide { position: relative; overflow: hidden; }
  .slide img { position: relative; z-index: 1; object-fit: cover; object-position: center 25%; }
  .slide.fit img { object-fit: contain; object-position: center; }
  .slide.fit::before { content: ''; position: absolute; inset: -40px; background: var(--slide-bg) center / cover no-repeat; filter: blur(30px) saturate(1.1) brightness(0.8); }
  .slider-intro-eyebrow { display: none; }
  .slider-intro-title { font-family: 'Poppins', system-ui, sans-serif; font-weight: 600; font-size: clamp(28px, 3.2vw, 40px); letter-spacing: -0.025em; }
  .slide-caption { font-family: 'Poppins', system-ui, sans-serif; font-style: normal; font-weight: 600; font-size: clamp(22px, 3vw, 34px); letter-spacing: -0.02em; }
  .slide-subcaption { font-family: 'Poppins', system-ui, sans-serif; font-size: 15px; font-weight: 400; letter-spacing: 0; text-transform: none; }
  .slider-arrow { background: rgba(255,255,255,0.82); color: var(--ink); }
  .slider-arrow:hover { background: #fff; }
  .slider-arrow svg { width: 18px; height: 18px; }
  @media (max-width: 600px) { .slider { height: auto; aspect-ratio: 3 / 2; } }

  /* ── PLAN 5: This week at Shalom. Cards you swipe sideways; they move only
     when the visitor moves them. Arrows are CSS ::scroll-button where the
     browser has it; everywhere else the row still swipes. ── */
  .week-row { padding: clamp(72px, 9vw, 104px) 0; overflow: hidden; }
  .week-row__head { max-width: 1120px; margin: 0 auto 32px; padding: 0 clamp(20px, 5vw, 48px); display: flex; align-items: baseline; justify-content: space-between; gap: 16px; }
  .week-row__head h2 { margin: 0; text-align: left; font-family: 'Poppins', system-ui, sans-serif; font-weight: 600; font-size: clamp(28px, 3.2vw, 40px); letter-spacing: -0.025em; }
  .week-row__head a { font-size: 15px; color: var(--teal); white-space: nowrap; }
  .week-row__track {
    display: flex; gap: 20px; overflow-x: auto; overscroll-behavior-x: contain;
    scroll-snap-type: x mandatory; scrollbar-width: none; max-width: 100%;
    padding: 0 max(clamp(20px, 5vw, 48px), calc((100% - 1120px) / 2 + 48px)) 4px;
    scroll-padding-inline: max(clamp(20px, 5vw, 48px), calc((100% - 1120px) / 2 + 48px));
  }
  .week-row__track::-webkit-scrollbar { display: none; }
  .week-card {
    flex: none; width: clamp(270px, 28vw, 340px); aspect-ratio: 340 / 440;
    position: relative; overflow: hidden; scroll-snap-align: start;
    border-radius: 16px; background: #fff; color: var(--ink); text-decoration: none;
    transition: transform .4s cubic-bezier(.2,0,0,1);
  }
  .week-card:hover { transform: scale(1.012); }
  .week-card--accent { background: var(--teal); color: #fff; }
  .week-card--dark { background: #2a1f3a; color: #fff; }
  .week-card--soft { background: #efe8f7; }
  .week-card__text { position: absolute; inset: 28px 26px auto; display: flex; flex-direction: column; gap: 6px; }
  .week-card__when { font-size: 13px; font-weight: 500; color: var(--teal); }
  .week-card--accent .week-card__when, .week-card--dark .week-card__when { color: rgba(255,255,255,.8); }
  .week-card__title { margin: 0; font-family: 'Poppins', system-ui, sans-serif; font-weight: 600; font-size: 24px; line-height: 1.2; letter-spacing: -0.02em; }
  .week-card__body { margin: 8px 0 0; font-weight: 300; font-size: 16px; line-height: 1.5; opacity: .85; }
  .week-card__verse { margin: 6px 0 0; font-weight: 300; font-size: 18px; line-height: 1.55; }
  .week-card__foot { position: absolute; left: 26px; bottom: 26px; font-size: 14px; font-weight: 500; }
  .week-card__play { position: absolute; left: 26px; bottom: 26px; width: 52px; height: 52px; border-radius: 50%; background: #fff; color: #2a1f3a; display: flex; align-items: center; justify-content: center; }
  @supports selector(::scroll-button(*)) {
    .week-row { position: relative; padding-bottom: calc(clamp(72px, 9vw, 104px) + 64px); }
    .week-row__track { scroll-behavior: smooth; anchor-name: --week-row; }
    .week-row__track::scroll-button(*) {
      position: absolute; position-anchor: --week-row; top: calc(anchor(bottom) + 24px);
      width: 44px; height: 44px; padding: 0; border: 0; border-radius: 50%;
      background-color: rgba(210,210,215,.64); background-repeat: no-repeat; background-position: center; background-size: 18px 18px; cursor: pointer;
    }
    .week-row__track::scroll-button(*):hover { background-color: rgba(210,210,215,.9); }
    .week-row__track::scroll-button(*):disabled { opacity: .42; cursor: default; }
    .week-row__track::scroll-button(left)  { content: '' / 'Previous'; right: calc(max(clamp(20px, 5vw, 48px), (100% - 1120px) / 2 + 48px) + 58px); background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='none' stroke='%231a2332' stroke-width='2.2' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpath d='M15 5l-7 7 7 7'/%3E%3C/svg%3E"); }
    .week-row__track::scroll-button(right) { content: '' / 'Next'; right: max(clamp(20px, 5vw, 48px), (100% - 1120px) / 2 + 48px); background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='none' stroke='%231a2332' stroke-width='2.2' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpath d='M9 5l7 7-7 7'/%3E%3C/svg%3E"); }
  }

  /* ── PLAN 6: Watch our latest service. Title, one line, a button, the video. ── */
  #watch { text-align: center; }
  #watch .watch-btn { display: inline-flex; align-items: center; justify-content: center; min-height: 44px; padding: 0 22px; margin-top: 28px; border-radius: 6px; background: var(--teal); color: #fff; font: 500 15px 'Poppins', system-ui, sans-serif; text-decoration: none; }
  #watch .watch-btn:hover { background: var(--teal-dark, #4f3768); }
  .youtube-wrap { max-width: 1040px; margin-top: 48px; border: 0; border-radius: 16px; }

  /* ── PLAN 7: Join us between Sabbaths. Four even tiles, plain titles. ── */
  .connect-tile { border: 0; border-radius: 14px; padding: 28px 22px; gap: 12px; }
  .connect-tile:hover { border: 0; box-shadow: 0 14px 30px -18px color-mix(in srgb, var(--ink) 35%, transparent); }
  .connect-tile .ct-name { font-family: 'Poppins', system-ui, sans-serif; font-weight: 600; font-size: 18px; letter-spacing: -0.02em; text-transform: none; }
  .connect-tile .ct-sub { font-size: 15px; color: #4a5568; }

  /* ── PLAN 8: Support the ministry. Dark band, one button. ── */
  .donate-band { max-width: 1120px; background: #2a1f3a; border-radius: 16px; padding: clamp(56px, 7vw, 88px) 32px; box-shadow: none; margin-top: 0; }
  .donate-band h3 { font-family: 'Poppins', system-ui, sans-serif; font-weight: 600; font-size: clamp(28px, 3.2vw, 40px); letter-spacing: -0.025em; margin-bottom: 12px; }
  .donate-band p { font-weight: 300; font-size: clamp(17px, 1.7vw, 20px); line-height: 1.45; color: rgba(255,255,255,.78); margin-bottom: 28px; }
  .donate-band a { display: inline-flex; align-items: center; gap: 8px; min-height: 44px; padding: 0 22px; border-radius: 6px; font: 500 15px 'Poppins', system-ui, sans-serif; letter-spacing: 0; text-transform: none; color: var(--ink); }
  .donate-band a:hover { background: #efe8f7; }
</style>
@include('partials.theme-vars')
</head>
<body data-theme="{{ \App\Models\AppSetting::get('site_theme', 'default') }}">

@include('partials.site-menu')

{{-- ── Hero ── --}}
  @php
    // Weekday-dawn prayer window (shared with the schedule cards below)
    $heroNy = now('America/New_York');
    $heroHopLive = $heroNy->isWeekday() && $heroNy->between($heroNy->copy()->setTime(4,45), $heroNy->copy()->setTime(6,15));
    $heroPmLive  = $heroNy->isWednesday() && $heroNy->between($heroNy->copy()->setTime(18,45), $heroNy->copy()->setTime(20,15));
    $heroZoom    = $heroHopLive ? 'Hour of Prayer' : ($heroPmLive ? 'Prayer Meeting' : null);
  @endphp
  @php
    // LIVE_STATE — read from cache only (peace:check-live cron writes every 5 min).
    // Fail-safe: stale (>15 min) or missing @include('partials._ar') treat as not live.
    $liveCheckedAt = \App\Models\AppSetting::get('is_live_checked_at');
    $isLiveCacheFresh = $liveCheckedAt && \Carbon\Carbon::parse($liveCheckedAt)->gt(now()->subMinutes(15));
    $isLive = $isLiveCacheFresh && \App\Models\AppSetting::get('is_live') === '1';
  @endphp
@php
  // Which header the front page shows. Switched by the church in the admin
  // hub ("Front page header") so going back never needs a developer.
  $heroLayout = \App\Models\AppSetting::get('hero_layout', 'apple-stack');
@endphp
@if ($heroLayout === 'classic')
  @include('landing.hero-classic')
@else
  @include('landing.hero-apple-stack')
@endif
@include('landing.event-takeover')

{{-- ── Schedule ── --}}
<section class="block" id="schedule">
  @php
    // The section's words and its cards are both editable at /admin/services.
    // The words are a Page row (slug schedule-intro), the same pattern
    // slider-intro uses for a landing block that has no route of its own.
    $svcIntro = \App\Models\Page::where('slug', 'schedule-intro')->first();

    // These four used to be a hardcoded array right here, complete with a
    // closure per service deciding "is it on now" — which meant a time change
    // or a new Zoom link needed a developer. They are rows now; the shape below
    // is kept identical so the markup underneath did not have to change.
    $svcs = \App\Models\ServiceTime::published()->map(fn ($s) => [
        'name'  => $s->name,
        'when'  => $s->when_label,
        'where' => $s->where_label,
        'zoom'  => $s->zoom_url,
        'on'    => $s->isLiveNow(),
    ])->all();

    $svcActive = \App\Models\AppSetting::get('living_schedule', '1') === '1'
        ? collect($svcs)->firstWhere('on', true)
        : null;
    $svcRest   = collect($svcs)->where('name', '!=', $svcActive['name'] ?? '')->values();
  @endphp

  <div class="section-eyebrow">{{ $svcIntro?->eyebrow ?: 'Each week' }}</div>
  <h2>{{ $svcIntro?->title ?: 'Our service schedule.' }}</h2>
  @if (trim((string) ($svcIntro?->body_md ?? '')) !== '')
    <p class="section-sub">{{ $svcIntro->body_md }}</p>
  @endif

  @if ($svcActive)
    {{-- A service is ON — its card owns the stage; the rest wait as a quiet line. --}}
    @if ($svcActive['zoom'])
      <a class="svc-hero" href="{{ $svcActive['zoom'] }}" target="_blank" rel="noopener">
        <div class="svc-hero-now">● Happening now</div>
        <div class="svc-hero-name">{{ $svcActive['name'] }}</div>
        <div class="svc-hero-cta">Join on Zoom @include('partials._ar')</div>
      </a>
    @else
      <a class="svc-hero" href="https://www.youtube.com/@gotoshalom/live" target="_blank" rel="noopener">
        <div class="svc-hero-now">● Happening now</div>
        <div class="svc-hero-name">{{ $svcActive['name'] }}</div>
        <span class="svc-hero-stack">
          <span class="svc-hero-cta">Watch Live Now @include('partials._ar')</span>
          <span class="svc-hero-sub">We're gathered — 3323 White Plains Rd, Bronx</span>
        </span>
      </a>
    @endif
    <div class="svc-others">
      @foreach ($svcRest as $r)
        @if ($r['zoom'])<a href="{{ $r['zoom'] }}" target="_blank" rel="noopener">{{ $r['name'] }} · {{ $r['when'] }}</a>@else<span>{{ $r['name'] }} · {{ $r['when'] }}</span>@endif
        @if (! $loop->last)<span class="dotsep" aria-hidden="true">·</span>@endif
      @endforeach
    </div>
  @else
    <div class="schedule" style="--n: {{ max(1, min(4, count($svcs))) }}">
      @foreach ($svcs as $c)
        @if ($c['zoom'])
          <a href="{{ $c['zoom'] }}" target="_blank" rel="noopener" class="svc-card" title="Join on Zoom">
            <div class="svc-name">{{ $c['name'] }}</div>
            <div class="svc-when">{{ $c['when'] }}</div>
            <div class="svc-join">Join on Zoom @include('partials._ar')</div>
          </a>
        @else
          <div class="svc-card">
            <div class="svc-name">{{ $c['name'] }}</div>
            <div class="svc-when">{{ $c['when'] }}</div>
            <div class="svc-where">{{ $c['where'] }}</div>
          </div>
        @endif
      @endforeach
    </div>
  @endif
</section>

{{-- ── Hero photo slider (admin-managed via /admin/slides) ── --}}
@if (isset($slides) && count($slides) > 0)
<section class="slider-section">
  @if (!empty($sliderIntro?->title) || !empty($sliderIntro?->body_html))
    <div class="slider-intro">
      @if (!empty($sliderIntro->eyebrow))
        <div class="slider-intro-eyebrow">{{ $sliderIntro->eyebrow }}</div>
      @endif
      @if (!empty($sliderIntro->title))
        <h2 class="slider-intro-title">{{ $sliderIntro->title }}</h2>
      @endif
      @if (!empty($sliderIntro->body_html))
        <div class="slider-intro-body">{!! \Str::arrowize($sliderIntro->body_html) !!}</div>
      @endif
    </div>
  @endif
  <div class="slider" id="hero-slider" data-count="{{ count($slides) }}">
    <div class="slider-track">
      @foreach ($slides as $i => $s)
        <div class="slide">
          @if ($s->link_url)
            <a href="{{ $s->link_url }}" target="_blank" rel="noopener" style="position:absolute;inset:0;z-index:3;"></a>
          @endif
          <img src="{{ $s->imageUrl() }}" alt="{{ $s->caption ?? '' }}" loading="{{ $i === 0 ? 'eager' : 'lazy' }}">
          @if ($s->caption || $s->subcaption)
            <div class="slide-overlay">
              @if ($s->caption)<div class="slide-caption">{{ $s->caption }}</div>@endif
              @if ($s->subcaption)<div class="slide-subcaption">{{ $s->subcaption }}</div>@endif
            </div>
          @endif
        </div>
      @endforeach
    </div>
    @if (count($slides) > 1)
      <button type="button" class="slider-arrow prev" aria-label="Previous slide"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M15 5l-7 7 7 7"></path></svg></button>
      <button type="button" class="slider-arrow next" aria-label="Next slide"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M9 5l7 7-7 7"></path></svg></button>
      <div class="slider-dots">
        @foreach ($slides as $i => $s)
          <button type="button" data-i="{{ $i }}" class="{{ $i === 0 ? 'active' : '' }}" aria-label="Slide {{ $i + 1 }}"></button>
        @endforeach
      </div>
    @endif
  </div>
</section>
@endif

{{-- ── This week at Shalom (swipe row; Layouts shelf: this-week-row) ── --}}
<section class="week-row" aria-labelledby="week-title">
  <div class="week-row__head">
    <h2 id="week-title">This week at Shalom.</h2>
    <a href="{{ route('calendar') }}">Calendar ›</a>
  </div>
  <div class="week-row__track">
    <a href="{{ url('/welcome') }}" class="week-card week-card--accent">
      <span class="week-card__text"><span class="week-card__when">This Sabbath</span><span class="week-card__title">The bulletin</span><span class="week-card__body">Order of service, who’s leading, and the announcements.</span></span>
      <span class="week-card__foot">Read ›</span>
    </a>
    <a href="{{ route('lesson.show') }}" class="week-card">
      <span class="week-card__text"><span class="week-card__when">Sabbath School</span><span class="week-card__title">This quarter’s lesson</span><span class="week-card__body">Follow the daily readings, or download the guide.</span></span>
      <span class="week-card__foot" style="color: var(--teal);">Open ›</span>
    </a>
    <a href="{{ route('peace-notes') }}" class="week-card week-card--dark">
      <span class="week-card__text"><span class="week-card__when">Podcast</span><span class="week-card__title">Peace Notes</span><span class="week-card__body">Conversations from the pulpit and beyond.</span></span>
      <span class="week-card__play" aria-hidden="true"><svg width="20" height="20" viewBox="0 0 24 24" fill="currentColor"><path d="M8 5v14l11-7z"></path></svg></span>
    </a>
    <div class="week-card week-card--soft">
      <span class="week-card__text"><span class="week-card__when">Memory verse</span><span class="week-card__verse">“For God so loved the world, that he gave his only begotten Son, that whosoever believeth in him should not perish, but have everlasting life.”</span></span>
      <span class="week-card__foot" style="color: #4a5568; font-weight: 400;">John 3:16</span>
    </div>
  </div>
</section>

{{-- ── Watch latest service (YouTube embed) ── --}}
<section class="block" id="watch">
  <div class="section-eyebrow">Live & on demand</div>
  <h2>Watch our latest service.</h2>
  <p class="section-sub">Streaming every Sabbath. Catch up on any week you missed.</p>
  <a class="watch-btn" href="https://www.youtube.com/c/ShalomSDAChurchBX/videos" target="_blank" rel="noopener">More on YouTube</a>

  <div class="youtube-wrap">
    @php $latestVid = \App\Models\AppSetting::get('latest_service_video_id'); @endphp
  <iframe src="{{ $latestVid ? 'https://www.youtube.com/embed/'.$latestVid.'?rel=0' : 'https://www.youtube.com/embed/videoseries?list=UUe0XMb5MrFYVqV4OyUNkBmw' }}"
            title="Shalom SDA latest service"
            allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
            allowfullscreen
            loading="lazy"></iframe>
  </div>
</section>

{{-- ── Connect ── --}}
<section class="block" id="connect">
  <div class="section-eyebrow">Stay connected</div>
  <h2>Join us between Sabbaths.</h2>
  <p class="section-sub">Prayer, Zoom, and every service online.</p>

  <div class="connect-row">
    <a href="{{ route('prayer.show') }}" class="connect-tile">
      <svg aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 21.35l-1.45-1.32C5.4 15.36 2 12.28 2 8.5 2 5.42 4.42 3 7.5 3c1.74 0 3.41.81 4.5 2.09C13.09 3.81 14.76 3 16.5 3 19.58 3 22 5.42 22 8.5c0 3.78-3.4 6.86-8.55 11.54L12 21.35z"/></svg>
      <span class="ct-name">Prayer</span>
      <span class="ct-sub">Send a request</span>
    </a>
    <a href="https://us02web.zoom.us/j/83002967327?pwd=dk13eXhDeUU1QjJ0TklqMjVtUWk0UT09" target="_blank" rel="noopener" class="connect-tile">
      <svg aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="6" width="14" height="12" rx="2"/><path d="m22 8-6 4 6 4z"/></svg>
      <span class="ct-name">Zoom</span>
      <span class="ct-sub">Join a meeting</span>
    </a>
    <a href="https://www.youtube.com/c/ShalomSDAChurchBX/videos" target="_blank" rel="noopener" class="connect-tile">
      <svg aria-hidden="true" viewBox="0 0 24 24" fill="currentColor"><path d="M23 12s0-3.7-.5-5.4c-.3-.9-1-1.6-1.9-1.9C18.9 4.2 12 4.2 12 4.2s-6.9 0-8.6.5c-.9.3-1.6 1-1.9 1.9C1 8.3 1 12 1 12s0 3.7.5 5.4c.3.9 1 1.6 1.9 1.9 1.7.5 8.6.5 8.6.5s6.9 0 8.6-.5c.9-.3 1.6-1 1.9-1.9.5-1.7.5-5.4.5-5.4zM9.7 15.4V8.6l5.8 3.4-5.8 3.4z"/></svg>
      <span class="ct-name">YouTube</span>
      <span class="ct-sub">Watch services</span>
    </a>
    <a href="https://www.facebook.com/thechurchofpeace" target="_blank" rel="noopener" class="connect-tile">
      <svg aria-hidden="true" viewBox="0 0 24 24" fill="currentColor"><path d="M22 12c0-5.5-4.5-10-10-10S2 6.5 2 12c0 5 3.7 9.1 8.4 9.9v-7H7.9V12h2.5V9.8c0-2.5 1.5-3.9 3.8-3.9 1.1 0 2.2.2 2.2.2v2.5h-1.3c-1.2 0-1.6.8-1.6 1.6V12h2.8l-.5 2.9h-2.3v7c4.7-.8 8.4-4.9 8.4-9.9z"/></svg>
      <span class="ct-name">Facebook</span>
      <span class="ct-sub">Follow us</span>
    </a>
  </div>
</section>

{{-- ── Donate ── --}}
<section class="block" style="padding-top:0;">
  <div class="donate-band">
    <h3>Support the ministry.</h3>
    <p>Tithes, offerings and gifts, given securely through Adventist Giving.</p>
    <a href="https://adventistgiving.org/#/org/AN48SH/envelope/start" target="_blank" rel="noopener">Give now @include('partials._arup')</a>
  </div>
</section>

{{-- ── Footer ── --}}
@include("partials.footer")

{{-- Font sizer --}}
<button type="button" class="font-toggle" id="font-toggle" aria-label="Change text size">
  <span class="aa" id="font-toggle-icon">A</span>
  <span id="font-toggle-label">Text size</span>
</button>

<script>
(function () {
  // Mobile nav — toggle drawer + sync aria-expanded for screen readers
  const tog = document.getElementById('nav-toggle');
  const nav = document.getElementById('nav-links');
  if (tog && nav) {
    tog.addEventListener('click', () => {
      const isOpen = nav.classList.toggle('open');
      tog.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
    });
    // Esc closes the drawer + returns focus to toggle (WCAG 2.2 AA dismissible)
    document.addEventListener('keydown', (e) => {
      if (e.key === 'Escape' && nav.classList.contains('open')) {
        nav.classList.remove('open');
        tog.setAttribute('aria-expanded', 'false');
        tog.focus();
      }
    });
  }

  // Font sizer (persists across pages via localStorage)
  const html = document.documentElement;
  const ftBtn = document.getElementById('font-toggle');
  const ftIcon = document.getElementById('font-toggle-icon');
  const ftLabel = document.getElementById('font-toggle-label');
  const states = ['normal', 'large', 'xlarge'];
  const labels = { normal: 'Text size', large: 'Larger', xlarge: 'Largest' };

  function apply(state) {
    html.classList.remove('font-normal', 'font-large', 'font-xlarge');
    html.classList.add('font-' + state);
    ftLabel.textContent = labels[state];
    try { localStorage.setItem('cop_font_size', state); } catch (e) {}
  }
  let cur = 'normal';
  try { cur = localStorage.getItem('cop_font_size') || 'normal'; } catch (e) {}
  apply(cur);
  ftBtn.addEventListener('click', () => {
    cur = states[(states.indexOf(cur) + 1) % states.length];
    apply(cur);
  });
})();
</script>

<script>
/* ───────────────────────────────────────────────────────────────────────────
   Hero slider — seamless infinite loop with auto-advance.

   The trick: clone the first slide and append it at the end, clone the last
   slide and prepend it at the start. The track now has count+2 children.
   When we slide PAST the real last slide we land on the cloned-first (which
   looks identical to slide 0). After that transition completes, we silently
   snap (transition: none) back to the real slide 0. Same logic in reverse.

   Result: clicking next on the last slide brings the first slide in from the
   right — never a long rewind back to position 0.

   Drop-in: requires `.slider`, `.slider-track`, `.slide`, `.slider-dots button`,
   `.slider-arrow.prev`, `.slider-arrow.next`, and `data-count` on the wrapper.
   ─────────────────────────────────────────────────────────────────────────── */
(function () {
  var slider = document.getElementById("hero-slider");
  if (!slider) return;
  var track = slider.querySelector(".slider-track");
  var dots  = slider.querySelectorAll(".slider-dots button");
  var prev  = slider.querySelector(".slider-arrow.prev");
  var next  = slider.querySelector(".slider-arrow.next");
  var count = parseInt(slider.dataset.count, 10);
  if (!count || count < 2) return; // single slide → no loop logic needed

  // Clone first → append at end. Clone last → prepend at start.
  var slides = track.children;
  var firstClone = slides[0].cloneNode(true);
  var lastClone  = slides[count - 1].cloneNode(true);
  firstClone.setAttribute("aria-hidden", "true");
  lastClone.setAttribute("aria-hidden", "true");
  track.appendChild(firstClone);
  track.insertBefore(lastClone, slides[0]);
  // Track structure now: [lastClone, slide0, slide1, ..., slide(N-1), firstClone]
  // Real slide 0 is at track index 1; real slide N-1 is at track index N.

  var i = 1;            // start showing real slide 0 (track index 1)
  var animating = false;

  function moveTo(idx, animate) {
    track.style.transition = animate
      ? "transform 1.1s cubic-bezier(0.7, 0, 0.3, 1)"
      : "none";
    track.style.transform = "translateX(-" + (idx * 100) + "%)";
  }
  function syncDots() {
    // Real slide index from track position (handles both clones gracefully)
    var real = ((i - 1) % count + count) % count;
    dots.forEach(function (d, idx) { d.classList.toggle("active", idx === real); });
  }

  // Initial: snap to real slide 0 without animation
  moveTo(i, false);
  syncDots();

  function step(direction) {
    if (animating) return;
    animating = true;
    i += direction;
    moveTo(i, true);
    syncDots();
  }
  function jumpTo(realIdx) {
    if (animating) return;
    animating = true;
    i = realIdx + 1; // map real index → track index (offset by lastClone)
    moveTo(i, true);
    syncDots();
  }

  // After each transition, if we're sitting on a clone, snap silently to its real twin.
  track.addEventListener("transitionend", function () {
    animating = false;
    if (i === count + 1) { i = 1;       moveTo(i, false); }   // came off firstClone → snap to real 0
    if (i === 0)         { i = count;   moveTo(i, false); }   // came off lastClone  → snap to real N-1
  });

  // Wire controls
  dots.forEach(function (d) { d.addEventListener("click", function () { jumpTo(parseInt(d.dataset.i, 10)); resetAuto(); }); });
  if (prev) prev.addEventListener("click", function () { step(-1); resetAuto(); });
  if (next) next.addEventListener("click", function () { step( 1); resetAuto(); });

  // Auto-advance — pauses when tab is hidden so we don't burn cycles in background
  var timer;
  function resetAuto() {
    clearInterval(timer);
    timer = setInterval(function () { if (!document.hidden) step(1); }, 6500);
  }
  resetAuto();

  // Keyboard support — left/right arrows when slider is focused
  slider.tabIndex = 0;
  slider.addEventListener("keydown", function (e) {
    if (e.key === "ArrowLeft")  { step(-1); resetAuto(); e.preventDefault(); }
    if (e.key === "ArrowRight") { step( 1); resetAuto(); e.preventDefault(); }
  });

  // Respect prefers-reduced-motion — hold first slide, no auto-advance
  if (window.matchMedia("(prefers-reduced-motion: reduce)").matches) {
    clearInterval(timer);
  }
})();
</script>

@include('partials.search-float')

<script>
// Nav tools — search + text size in the landing header chrome.
// Replaces the floating search-float and per-page font-toggle for the
// landing page. The text size cycles normal/large/xlarge and persists
// across pages via localStorage (key 'cop_font_size'), so reading pages
// honor the choice.
(function () {
  // Search — opens /welcome?open-search=1 just like the floating button did
  var searchBtn = document.getElementById('nav-search-btn');
  if (searchBtn) {
    searchBtn.addEventListener('click', function () {
      try { sessionStorage.setItem('cop_open_search', '1'); } catch (e) {}
      window.location.href = '/welcome?open-search=1';
    });
  }

  // Text size — same cycling pattern as the lesson page font-toggle
  var fontBtn = document.getElementById('nav-font-btn');
  if (fontBtn) {
    var html = document.documentElement;
    var states = ['normal', 'large', 'xlarge'];
    function applyFont(state) {
      html.classList.remove('font-normal', 'font-large', 'font-xlarge');
      html.classList.add('font-' + state);
      try { localStorage.setItem('cop_font_size', state); } catch (e) {}
    }
    var current = 'normal';
    try { current = localStorage.getItem('cop_font_size') || 'normal'; } catch (e) {}
    applyFont(current);
    fontBtn.addEventListener('click', function () {
      var idx = states.indexOf(current);
      current = states[(idx + 1) % states.length];
      applyFont(current);
    });
  }
})();
</script>

<script>
// WCAG 2.2 AA — About Us submenu accessibility wiring.
// Manages aria-expanded as the menu opens/closes (hover, focus, click, keyboard).
// Esc dismisses and returns focus to the trigger (1.4.13 Dismissible).
(function () {
  document.addEventListener('DOMContentLoaded', function () {
    var trigger = document.getElementById('about-menu-trigger');
    var submenu = document.getElementById('about-menu-submenu');
    if (!trigger || !submenu) return;

    function setExpanded(state) {
      trigger.setAttribute('aria-expanded', state ? 'true' : 'false');
    }

    function open()  { submenu.classList.add('open');    setExpanded(true); }
    function close() { submenu.classList.remove('open'); setExpanded(false); }

    // Hover/focus already drive visibility via CSS. Hook same lifecycle to aria.
    trigger.addEventListener('mouseenter', function () { setExpanded(true); });
    trigger.addEventListener('mouseleave', function () {
      // Don't close immediately; if focus is inside submenu, keep it open
      setTimeout(function () {
        if (!submenu.contains(document.activeElement) && !trigger.matches(':hover')) {
          setExpanded(false);
        }
      }, 100);
    });
    trigger.addEventListener('focusin', function () { setExpanded(true); });
    submenu.addEventListener('focusout', function (e) {
      // Only close if focus is leaving the menu region entirely
      setTimeout(function () {
        if (!submenu.contains(document.activeElement) && document.activeElement !== trigger) {
          setExpanded(false);
        }
      }, 0);
    });

    // Click on the trigger SPAN (not the inner <a>) toggles the menu.
    // Click on the inner <a href=/about> still navigates to /about as expected.
    trigger.addEventListener('click', function (e) {
      // Don't intercept clicks on the inner link OR on submenu items
      if (e.target.tagName === 'A') return;
      e.preventDefault();
      var isOpen = trigger.getAttribute('aria-expanded') === 'true';
      setExpanded(!isOpen);
    });

    // Esc to dismiss + return focus to trigger (1.4.13 Dismissible)
    document.addEventListener('keydown', function (e) {
      if (e.key === 'Escape' && trigger.getAttribute('aria-expanded') === 'true') {
        setExpanded(false);
        trigger.focus();
      }
    });

    // Keyboard: Enter/Space on the trigger SPAN opens submenu
    trigger.addEventListener('keydown', function (e) {
      if ((e.key === 'Enter' || e.key === ' ') && e.target === trigger) {
        e.preventDefault();
        var isOpen = trigger.getAttribute('aria-expanded') === 'true';
        setExpanded(!isOpen);
        if (!isOpen) {
          // Move focus to first menu item
          var first = submenu.querySelector('[role="menuitem"]');
          if (first) setTimeout(function () { first.focus(); }, 50);
        }
      }
    });
  });
})();
</script>

<script>
// Mobile accordion — tap About Us inside open drawer to expand its submenu
(function () {
  document.addEventListener('DOMContentLoaded', function () {
    var navLinks = document.getElementById('nav-links');
    var trigger  = document.getElementById('about-menu-trigger');
    if (!navLinks || !trigger) return;
    var triggerLink = trigger.querySelector('a');
    if (!triggerLink) return;
    triggerLink.addEventListener('click', function (e) {
      // Only intercept when drawer is open AND we are on mobile width
      if (!navLinks.classList.contains('open')) return;
      if (window.innerWidth > 720) return;
      e.preventDefault();
      trigger.classList.toggle('is-expanded');
    });
  });
})();
</script>


{{-- LIVE_LIGHTBOX — only rendered when channel is currently live. --}}
@if (!empty($isLive) && $isLive)
<div class="lb-backdrop" id="liveLightbox" role="dialog" aria-modal="true" aria-label="Live service">
  <div class="lb-frame">
    <button class="lb-close" aria-label="Close">×</button>
    <iframe
      id="liveLightboxIframe"
      src=""
      title="Live service"
      allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
      referrerpolicy="strict-origin-when-cross-origin"
      allowfullscreen></iframe>
  </div>
</div>
<script>
(function () {
  const backdrop = document.getElementById('liveLightbox');
  if (!backdrop) return;
  const iframe   = document.getElementById('liveLightboxIframe');
  const closeBtn = backdrop.querySelector('.lb-close');
  const channelId = @json(config('services.youtube.channel_id'));
  const LIVE_EMBED = `https://www.youtube.com/embed/live_stream?channel=${channelId}&autoplay=1`;

  function open() {
    iframe.src = LIVE_EMBED;
    backdrop.classList.add('open');
    document.body.classList.add('lb-open');
  }
  function close() {
    backdrop.classList.remove('open');
    document.body.classList.remove('lb-open');
    iframe.src = '';
  }

  document.querySelectorAll('[data-live-cta]').forEach(el => {
    el.addEventListener('click', e => { e.preventDefault(); open(); });
  });
  closeBtn.addEventListener('click', close);
  backdrop.addEventListener('click', e => { if (e.target === backdrop) close(); });
  document.addEventListener('keydown', e => { if (e.key === 'Escape' && backdrop.classList.contains('open')) close(); });
})();
</script>
@endif
@include('partials._event-tracker')
<script>
/* Slider: a photo far from the 3:2 frame shows whole over a blurred copy of itself. */
(() => {
  const mark = (img) => {
    const r = img.naturalWidth / img.naturalHeight;
    if (!r) return;
    const slide = img.closest('.slide');
    if (r < 1.3 || r > 1.8) { slide.classList.add('fit'); slide.style.setProperty('--slide-bg', 'url("' + img.currentSrc.replace(/"/g, '%22') + '")'); }
  };
  document.querySelectorAll('.slide img').forEach(img => img.complete ? mark(img) : img.addEventListener('load', () => mark(img), { once: true }));
})();
</script>
</body>
</html>

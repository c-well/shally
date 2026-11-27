<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
@include('partials.dark-mode')
<meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
<meta name="csrf-token" content="{{ csrf_token() }}">
<title>Peace · Admin · The Church of Peace</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Instrument+Sans:wght@500;600;700&family=Poppins:wght@300;400;500&family=JetBrains+Mono:wght@500&display=swap" rel="stylesheet">
<style>
  *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
  html, body { background: var(--parchment); color: var(--ink); font-family: 'Poppins', system-ui, sans-serif; min-height: 100dvh; }
  *:focus-visible { outline: 2px solid var(--teal); outline-offset: 2px; }
  .top { padding: 22px 32px; display: flex; align-items: center; justify-content: space-between; }
  .top a { font-family: 'Instrument Sans', sans-serif; font-size: 11px; font-weight: 600; letter-spacing: 0.18em; text-transform: uppercase; text-decoration: none; color: var(--ink-soft); }
  .top a:hover { color: var(--teal); }
  .top .meta { font-family: 'JetBrains Mono', monospace; font-size: 11px; letter-spacing: 0.14em; color: var(--ink-soft); opacity: 0.65; }
  main { max-width: 980px; margin: 0 auto; padding: 0 32px 80px; }
  h1 { font-family: 'Instrument Sans', sans-serif; font-size: clamp(28px, 4vw, 38px); font-weight: 500; line-height: 1.05; margin-bottom: 8px; }
  .lede { font-size: 15px; color: var(--ink-soft); max-width: 600px; margin-bottom: 32px; }
  .status { padding: 14px 18px; background: color-mix(in srgb, var(--teal) 8%, transparent); border-left: 4px solid var(--teal); border-radius: 0 6px 6px 0; margin-bottom: 24px; font-size: 14px; }
  .sermon-row { display: grid; grid-template-columns: 90px 1fr auto auto; gap: 18px; align-items: center; padding: 18px 0; border-bottom: 1px solid var(--line); }
  .sermon-row:last-child { border-bottom: 0; }
  .sermon-date { font-family: 'JetBrains Mono', monospace; font-size: 11px; color: var(--ink-soft); letter-spacing: 0.08em; text-transform: uppercase; }
  .sermon-title { font-family: 'Instrument Sans', sans-serif; font-size: 19px; font-weight: 500; }
  .sermon-title a { color: var(--ink); text-decoration: none; }
  .sermon-title a:hover { color: var(--teal); }
  .sermon-speaker { font-size: 13px; color: var(--ink-soft); margin-top: 2px; }
  .sermon-counts { font-family: 'JetBrains Mono', monospace; font-size: 11px; color: var(--ink-soft); letter-spacing: 0.06em; }
  .sermon-flags { display: inline-flex; gap: 4px; }
  .flag { font-size: 9px; font-weight: 700; letter-spacing: 0.18em; text-transform: uppercase; padding: 3px 7px; border-radius: 3px; }
  .flag-pub { background: rgba(45,134,89,0.12); color: #2d8659; }
  .flag-rev { background: color-mix(in srgb, var(--brass) 15%, transparent); color: var(--brass); }
  .flag-offsite { background: rgba(168,42,31,0.12); color: #a82a1f; }
  .flag-nosermon { background: color-mix(in srgb, var(--ink) 8%, transparent); color: var(--ink-soft); }
  .edit-btn { padding: 7px 14px; background: var(--teal); color: #fff; text-decoration: none; border-radius: 4px; font-family: 'Instrument Sans', sans-serif; font-size: 11px; font-weight: 700; letter-spacing: 0.18em; text-transform: uppercase; transition: background 0.15s; }
  .edit-btn:hover { background: var(--teal-dark); }
  /* Ministry toolbar — one uniform rank, wraps to a clean grid on phones */
  .pm-tools { display: grid; grid-template-columns: repeat(auto-fit, minmax(150px, 1fr)); gap: 9px; margin: -8px 0 34px; }
  .pmt { display: inline-flex; align-items: center; justify-content: center; gap: 8px; padding: 13px 10px; border: 1px solid var(--line); background: #fff; color: var(--teal); border-radius: 8px; font-family: 'Instrument Sans', sans-serif; font-size: 11px; font-weight: 700; letter-spacing: 0.13em; text-transform: uppercase; text-decoration: none; text-align: center; }
  .pmt:hover { border-color: var(--teal); }
  .pmt.gold { background: var(--brass); border-color: var(--brass); color: #fff; }
  .pmt-n { background: #fff; color: var(--brass); border-radius: 6px; padding: 1px 7px; font-size: 11px; }

  /* Bookends readable + tappable on every device (Karlon 2026-07-04) */
  .top { padding: 24px 28px; }
  .top a { font-size: 13.5px !important; padding: 10px 12px; margin: -10px -12px; }
  .top .meta { font-size: 12.5px !important; }
  @media (max-width: 700px) { .top { padding: 16px 16px; } }

  /* Publishing is the one action on this page that changes what the public
     sees, so it does not look like the link next to it. */
  .pub-btn { font: inherit; cursor: pointer; border: 1px solid var(--teal); background: var(--teal); color: #fff; }
  .pub-btn:hover { background: var(--teal-dark, #024357); border-color: var(--teal-dark, #024357); }
  .pub-btn.is-live { background: transparent; color: var(--ink-soft); border-color: var(--line, rgba(26,35,50,.15)); }
  .pub-btn.is-live:hover { color: var(--red, #a82a1f); border-color: var(--red, #a82a1f); background: transparent; }
</style>
@include('partials.theme-vars')
@include('admin.partials._typography')
</head>
<body data-theme="{{ \App\Models\AppSetting::get('site_theme', 'default') }}">

@include('partials.site-menu')

<header class="top">
  <a href="{{ route('admin.hub') }}">@include('partials._arl') Admin</a>
  <span class="meta">peace ministry</span>
</header>

<main>
  <h1>Peace.</h1>
  <p class="lede">Sermons in the Finding Peace ministry. Click any title to edit fields, Q&As, scriptures, or flag as offsite / no-sermon.</p>
  {{-- Step 2 of the sermon review: one text with the review link. Reply YES approves. --}}
  <form method="post" action="{{ route('admin.peace.reviewer') }}" style="display:flex;flex-wrap:wrap;gap:10px;align-items:flex-end;margin:-12px 0 28px;padding:16px 18px;border:1px solid var(--line);border-radius:12px;background:#fff;max-width:600px;">
    @csrf
    <label style="flex:1 1 220px;font-size:15px;font-weight:500;">Sermon review texts go to
      <input type="tel" name="phone" inputmode="tel" value="{{ \App\Models\AppSetting::get('peace_reviewer_phone', '') }}" placeholder="Mobile number" style="display:block;width:100%;margin-top:6px;padding:10px 12px;font:400 16px inherit;border:1px solid var(--line);border-radius:8px;">
    </label>
    <button type="submit" style="min-height:44px;padding:0 18px;border:0;border-radius:6px;background:var(--teal);color:#fff;font:500 15px inherit;cursor:pointer;">Save</button>
    @error('phone')<p style="flex-basis:100%;margin:0;color:#8a2a1f;font-size:14px;">{{ $message }}</p>@enderror
  </form>
  <div class="pm-tools">
    <a class="pmt" href="{{ route('admin.peace.polls.index') }}">Manage polls</a>
    <a class="pmt" href="{{ route('admin.peace.schedule') }}">Schedule</a>
    <a class="pmt" href="{{ route('admin.peace.analytics') }}">Analytics</a>
    <a class="pmt" href="{{ route('admin.peace.subscribers') }}">Subscribers</a>
    <a class="pmt" href="{{ route('admin.peace.news.index') }}">Peace Notes News</a>
    @php $pendingSubs = \App\Models\PeaceUserSubmission::where('status','pending')->count(); @endphp
    <a class="pmt {{ $pendingSubs > 0 ? 'gold' : '' }}" href="{{ route('admin.peace.submissions') }}">Submissions @if($pendingSubs > 0)<span class="pmt-n">{{ $pendingSubs }}</span>@endif</a>
  </div>

  @if (session('status'))
    <div class="status">{{ session('status') }}</div>
  @endif

  @forelse($sermons as $sermon)
    <div class="sermon-row">
      <span class="sermon-date">{{ strtoupper($sermon->sermon_date->format('M j Y')) }}</span>
      <div>
        <div class="sermon-title"><a href="{{ route('admin.peace.edit', $sermon->slug) }}">{{ $sermon->title }}</a></div>
        @if($sermon->speaker) <div class="sermon-speaker">{{ $sermon->speaker }}</div> @endif
      </div>
      <div class="sermon-counts">{{ $sermon->qa_pairs_count }} q · {{ $sermon->scriptures_count }} scr</div>
      <div class="sermon-flags">
        @if($sermon->processing_status === 'published')
          <span class="flag flag-pub">Live</span>
        @elseif($sermon->processing_status === 'needs_review')
          <span class="flag flag-rev">Review</span>
        @endif
        @if($sermon->is_offsite ?? false) <span class="flag flag-offsite">Offsite</span> @endif
        @if($sermon->is_no_sermon ?? false) <span class="flag flag-nosermon">No Sermon</span> @endif
        <form method="POST" action="{{ route('admin.peace.publish', $sermon->slug) }}" style="display:inline">
          @csrf
          <input type="hidden" name="live" value="{{ $sermon->processing_status === 'published' ? 0 : 1 }}">
          <button type="submit" class="edit-btn pub-btn {{ $sermon->processing_status === 'published' ? 'is-live' : '' }}">
            {{ $sermon->processing_status === 'published' ? 'Unpublish' : 'Publish' }}
          </button>
        </form>
        <a href="{{ route('admin.peace.edit', $sermon->slug) }}" class="edit-btn">Edit</a>
      </div>
    </div>
  @empty
    <p style="padding: 40px 0; text-align:center; color: var(--ink-soft);">No sermons processed yet.</p>
  @endforelse
</main>

</body>
</html>

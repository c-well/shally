<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
<meta name="robots" content="noindex, nofollow">
<title>Review · {{ $sermon->title }}</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,600;1,500&family=Instrument+Sans:wght@400;500;600&display=swap" rel="stylesheet">
<style>
  :root { --ink: #1a2332; --soft: #5f6876; --line: rgba(26,35,50,.12); --bg: #f6f4ef; --card: #fff; --teal: #03617A; --ok: #1f6b45; --warn: #8a2a1f; }
  *, *::before, *::after { box-sizing: border-box; }
  html, body { margin: 0; background: var(--bg); color: var(--ink); font-family: 'Instrument Sans', system-ui, sans-serif; -webkit-font-smoothing: antialiased; overflow-x: clip; }
  main { max-width: 640px; margin: 0 auto; padding: 28px calc(18px + env(safe-area-inset-right)) 160px calc(18px + env(safe-area-inset-left)); }
  .kicker { margin: 0; font-size: 15px; font-weight: 500; color: var(--teal); }
  h1 { margin: 6px 0 4px; font-family: 'Cormorant Garamond', serif; font-weight: 600; font-size: clamp(32px, 7vw, 42px); line-height: 1.08; letter-spacing: -0.01em; text-wrap: balance; }
  .by { margin: 0; font-size: 15px; color: var(--soft); }
  .note { margin: 18px 0 0; padding: 12px 14px; border-radius: 10px; font-size: 15px; line-height: 1.5; }
  .note.ok { background: #e7f4ec; color: var(--ok); }
  .note.err, .note.warn { background: #fdeee9; color: var(--warn); }
  .note.info { background: #eef3f6; color: #24495a; }
  section { margin-top: 18px; padding: 18px 18px 6px; border-radius: 14px; background: var(--card); border: 1px solid var(--line); }
  section h2 { margin: 0 0 10px; font-size: 13px; font-weight: 600; color: var(--soft); }
  .heart { margin: 0 0 12px; font-size: 19px; font-weight: 600; line-height: 1.4; }
  section p { margin: 0 0 12px; font-size: 16px; line-height: 1.6; }
  ol { margin: 0 0 12px; padding-left: 20px; }
  ol li { margin: 0 0 8px; font-size: 16px; line-height: 1.5; }
  .quote { margin: 0 0 12px; padding-left: 12px; border-left: 0; font-family: 'Cormorant Garamond', serif; font-style: italic; font-size: 19px; line-height: 1.4; color: #334455; }
  .label { display: block; margin: 0 0 4px; font-size: 13px; font-weight: 600; color: var(--soft); }
  .muted { font-size: 14px; color: var(--soft); }
  /* The decision sits at the bottom of the screen, always in reach. */
  .bar { position: fixed; left: 0; right: 0; bottom: 0; z-index: 10; padding: 12px calc(18px + env(safe-area-inset-right)) calc(12px + env(safe-area-inset-bottom)) calc(18px + env(safe-area-inset-left)); background: rgba(246,244,239,.92); -webkit-backdrop-filter: blur(14px); backdrop-filter: blur(14px); border-top: 1px solid var(--line); }
  .bar-in { max-width: 640px; margin: 0 auto; display: grid; gap: 8px; }
  .row { display: flex; gap: 8px; }
  .row .btn { flex: 1 1 0; min-width: 0; }
  form { margin: 0; display: contents; }
  .btn { display: inline-flex; align-items: center; justify-content: center; min-height: 48px; padding: 0 14px; border-radius: 10px; border: 1px solid var(--line); background: #fff; color: var(--ink); font: 600 16px 'Instrument Sans', system-ui, sans-serif; text-decoration: none; cursor: pointer; text-align: center; }
  .btn.go { background: var(--ok); border-color: var(--ok); color: #fff; font-size: 17px; }
  .btn.small { min-height: 42px; font-size: 15px; font-weight: 500; }
  .btn.bin { color: var(--warn); }
  .btn:disabled { opacity: .6; }
</style>
</head>
<body>
<main>
  <p class="kicker">Sermon review</p>
  <h1>{{ $sermon->title }}</h1>
  <p class="by">{{ $sermon->speaker ?: 'Speaker not named' }}@if ($sermon->sermon_date) · {{ \Illuminate\Support\Carbon::parse($sermon->sermon_date)->format('F j') }}@endif</p>

  @if (session('ok'))<p class="note ok" role="status">{{ session('ok') }}</p>@endif
  @if (session('err'))<p class="note err" role="alert">{{ session('err') }}</p>@endif
  @if ($state === 'waiting' && $sermon->processing_status !== 'pending_review')
    <p class="note warn">The automatic checks flagged this one, so read it closely before approving.</p>
  @elseif ($state === 'live')
    <p class="note info">This is live{{ $sermon->approved_via ? ' (approved by ' . strtolower($sermon->approved_via) . ')' : '' }}. <a href="{{ route('find-peace.show', $sermon->slug) }}">See the sermon page ›</a></p>
  @elseif ($state === 'trash')
    <p class="note info">In the Trash since {{ optional($sermon->discarded_at)->format('M j') }}. It clears itself after 30 days unless you restore it.</p>
  @elseif ($state === 'gone')
    <p class="note info">This sermon was removed from the Trash.</p>
  @endif

  <section>
    <h2>On the sermon page</h2>
    @if ($sermon->heart_line)<p class="heart">{{ $sermon->heart_line }}</p>@endif
    @foreach ((array) $sermon->summary_paragraphs as $p)<p>{{ $p }}</p>@endforeach
  </section>

  @if ($issue)
    <section>
      <h2>Peace Notes News · {{ $issue->status === 'sent' ? 'sent' : 'goes out ' . $issue->send_after->timezone('America/New_York')->format('l g:i A') }}</h2>
      <span class="label">This week, ask yourself</span>
      <ol>@foreach ((array) $issue->questions as $q)<li>{{ $q }}</li>@endforeach</ol>
      @if ($issue->opening_summary)<span class="label">How it opens</span><p>{{ $issue->opening_summary }}</p>@endif
      @if ($issue->opening_quote)<p class="quote">&ldquo;{{ $issue->opening_quote }}&rdquo;</p>@endif
      @if ($issue->closing_summary)<span class="label">How it closes</span><p>{{ $issue->closing_summary }}</p>@endif
      @if ($issue->closing_quote)<p class="quote">&ldquo;{{ $issue->closing_quote }}&rdquo;</p>@endif
      @if (! empty($issue->checks))<p class="muted">Worth a look: {{ implode(' ', (array) $issue->checks) }}</p>@endif
    </section>
  @elseif ($state === 'waiting')
    <p class="muted" style="margin-top: 14px;">No newsletter this time: its Sunday has already passed.</p>
  @endif
</main>

<div class="bar">
  <div class="bar-in">
    @if ($state === 'waiting')
      <form method="post" action="{{ route('peace.review.act', $token) }}">@csrf
        <button class="btn go" name="action" value="approve">Approve and publish</button>
      </form>
      <div class="row">
        <form method="post" action="{{ route('peace.review.act', $token) }}" data-wait="Rewriting…">@csrf
          <button class="btn small" name="action" value="plain">No AI</button>
        </form>
        @if ($sermon->original_copy)
          <form method="post" action="{{ route('peace.review.act', $token) }}">@csrf
            <button class="btn small" name="action" value="undo">Put the original back</button>
          </form>
        @else
          <a class="btn small" href="{{ route('admin.peace.edit', $sermon->slug) }}">Fix something</a>
        @endif
        <form method="post" action="{{ route('peace.review.act', $token) }}">@csrf
          <button class="btn small bin" name="action" value="discard">Discard</button>
        </form>
      </div>
    @elseif ($state === 'trash')
      <form method="post" action="{{ route('peace.review.act', $token) }}">@csrf
        <button class="btn go" name="action" value="restore">Restore</button>
      </form>
    @else
      <a class="btn" href="{{ route('admin.peace.edit', $sermon->slug) }}">Open in the admin</a>
    @endif
  </div>
</div>
<script>
  /* The rewrite takes a few seconds; say so on the button. */
  document.querySelectorAll('form[data-wait]').forEach(f => f.addEventListener('submit', () => {
    const b = f.querySelector('button'); b.textContent = f.dataset.wait; setTimeout(() => b.disabled = true, 0);
  }));
</script>
</body>
</html>

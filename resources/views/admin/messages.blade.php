<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
@include('partials.dark-mode')
<meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
<meta name="csrf-token" content="{{ csrf_token() }}">
<title>Messages — Admin · The Church of Peace</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Instrument+Sans:wght@500;600;700&family=Poppins:wght@300;400;500&family=JetBrains+Mono:wght@500&display=swap" rel="stylesheet">
<style>
  *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
  html, body { background: var(--parchment); color: var(--ink); font-family: 'Instrument Sans', system-ui, sans-serif; min-height: 100dvh; overflow-x: clip; }
  *:focus-visible { outline: 2px solid var(--teal); outline-offset: 2px; border-radius: 4px; }

  .top { max-width: 820px; margin: 0 auto; padding: 18px calc(18px + env(safe-area-inset-right)) 0 calc(18px + env(safe-area-inset-left)); }
  .top a { display: inline-flex; align-items: center; gap: 6px; font-size: 15px; font-weight: 500; text-decoration: none; color: var(--ink-soft); }
  .top a:hover { color: var(--teal); }

  main { max-width: 820px; margin: 0 auto; padding: 18px calc(18px + env(safe-area-inset-right)) 64px calc(18px + env(safe-area-inset-left)); }
  h1 { font-size: clamp(28px, 4vw, 34px); font-weight: 600; letter-spacing: -0.02em; line-height: 1.1; }
  .lede { margin-top: 4px; font-size: 15px; line-height: 1.5; color: var(--ink-soft); }

  /* Tabs: a quiet segmented control, sentence case. */
  .tabs { display: inline-flex; gap: 4px; margin: 20px 0 16px; padding: 4px; border-radius: 10px; background: color-mix(in srgb, var(--ink) 6%, transparent); max-width: 100%; overflow-x: auto; }
  .tab { display: inline-flex; align-items: center; gap: 6px; min-height: 36px; padding: 0 14px; border: 0; border-radius: 7px; background: transparent; color: var(--ink-soft); font: 500 15px 'Instrument Sans', system-ui, sans-serif; cursor: pointer; white-space: nowrap; }
  .tab.active { background: #fff; color: var(--ink); box-shadow: 0 1px 2px rgba(26,35,50,.12); }
  .tab .badge { display: inline-flex; align-items: center; justify-content: center; min-width: 20px; height: 20px; padding: 0 6px; border-radius: 999px; background: var(--teal); color: #fff; font-size: 12px; font-weight: 600; }
  .tab .badge.muted { background: var(--ink-soft); }

  .tab-panel { display: none; }
  .tab-panel.active { display: flex; flex-direction: column; gap: 8px; }

  /* One message = one compact card. Unread reads bolder with a small dot; no side bar. */
  .msg { padding: 14px 16px; border-radius: 12px; background: color-mix(in srgb, #fff 55%, var(--parchment)); border: 1px solid var(--line); }
  .msg.unread { background: #fff; box-shadow: 0 1px 3px rgba(26,35,50,.06); }
  .msg-row { display: flex; align-items: baseline; justify-content: space-between; gap: 12px; }
  .msg-name { min-width: 0; font-size: 16px; font-weight: 500; color: var(--ink); overflow-wrap: anywhere; }
  .msg.unread .msg-name { font-weight: 600; }
  .msg.unread .msg-name::before { content: ''; display: inline-block; width: 8px; height: 8px; margin-right: 8px; border-radius: 50%; background: var(--teal); vertical-align: 2px; }
  .msg-meta { flex: none; font-size: 13px; color: var(--ink-soft); white-space: nowrap; }
  .msg-flags { display: flex; flex-wrap: wrap; gap: 6px; margin-top: 6px; }
  .flag { display: inline-flex; align-items: center; min-height: 24px; padding: 0 9px; border-radius: 6px; background: color-mix(in srgb, var(--ink) 6%, transparent); color: var(--ink-soft); font-size: 13px; text-decoration: none; overflow-wrap: anywhere; }
  a.flag:hover { color: var(--teal); }
  .flag.danger { background: rgba(168,42,31,.08); color: #8a2a1f; }
  .msg-body { margin-top: 8px; font-size: 15px; line-height: 1.55; color: var(--ink); white-space: pre-wrap; overflow-wrap: anywhere; display: -webkit-box; -webkit-line-clamp: 3; -webkit-box-orient: vertical; overflow: hidden; }
  .msg.open .msg-body { display: block; -webkit-line-clamp: unset; }
  .more { margin-top: 4px; padding: 0; border: 0; background: none; color: var(--teal); font: 500 14px 'Instrument Sans', system-ui, sans-serif; cursor: pointer; }
  .msg-actions { display: flex; flex-wrap: wrap; align-items: center; gap: 8px; margin-top: 10px; }
  .msg-actions form { display: contents; }
  .msg-actions a, .msg-actions button { display: inline-flex; align-items: center; min-height: 32px; padding: 0 12px; border-radius: 6px; border: 1px solid var(--line); background: transparent; color: var(--ink); font: 500 14px 'Instrument Sans', system-ui, sans-serif; text-decoration: none; cursor: pointer; }
  .msg-actions a:hover, .msg-actions button:hover { border-color: var(--teal); color: var(--teal); }
  .msg-actions .primary { background: var(--teal); border-color: var(--teal); color: #fff; }
  .msg-actions .primary:hover { color: #fff; filter: brightness(1.08); }
  .msg-actions .delete { margin-left: auto; border-color: transparent; color: #8a2a1f; }
  .msg-actions .delete:hover { border-color: #8a2a1f; color: #8a2a1f; }
  .msg-actions .read-note { font-size: 13px; color: var(--ink-soft); }
  .msg.trashed { opacity: .8; }

  /* The shared admin type sheet loads after this one; these win over it so name and time stay on one line. */
  main .msg-row { flex-wrap: nowrap; }
  main .msg-name { flex: 1 1 auto; width: auto; display: block; }
  main .msg-meta { flex: none; display: block; }
  @media (max-width: 560px) { .msg { padding: 12px 14px; } }
  .empty { padding: 40px 0; text-align: center; color: var(--ink-soft); font-size: 15px; }
</style>
@include('partials.theme-vars')
@include('admin.partials._typography')
</head>
<body data-theme="{{ \App\Models\AppSetting::get('site_theme', 'default') }}">

@include('partials.site-menu')

<header class="top"><a href="{{ route('admin.hub') }}">@include('partials._arl') Admin</a></header>

<main>
  <h1>Messages</h1>
  <p class="lede">Prayer requests and contact-form messages. Mark each one read once it's handled.</p>

  <div class="tabs" role="tablist">
    <button class="tab active" data-target="prayers" role="tab">
      Prayer
      @if ($unreadPrayers > 0)
        <span class="badge">{{ $unreadPrayers }}</span>
      @endif
    </button>
    <button class="tab" data-target="contacts" role="tab">
      Contact
      @if ($unreadContacts > 0)
        <span class="badge">{{ $unreadContacts }}</span>
      @endif
    </button>
    <button class="tab" data-target="trash" role="tab">
      Trash
      @if (($trashCount ?? 0) > 0)
        <span class="badge muted">{{ $trashCount }}</span>
      @endif
    </button>
  </div>

  {{-- Prayer requests --}}
  <section class="tab-panel active" id="prayers" role="tabpanel">
    @forelse ($prayers as $p)
      <div class="msg @if(!$p->read_at) unread @endif" data-msg-row>
        <div class="msg-row">
          <span class="msg-name">{{ $p->name ?: 'Anonymous' }}</span>
          <span class="msg-meta" title="{{ $p->created_at->format('M j, Y g:ia') }}">{{ $p->created_at->diffForHumans(short: true) }}</span>
        </div>
        @if ($p->email || $p->phone || $p->want_followup || $p->keep_private)
          <div class="msg-flags">
            @if ($p->want_followup)<span class="flag danger">Wants a follow-up</span>@endif
            @if ($p->keep_private)<span class="flag">Prayer team only</span>@else<span class="flag">OK to share</span>@endif
            @if ($p->email)<a class="flag" href="mailto:{{ $p->email }}">{{ $p->email }}</a>@endif
            @if ($p->phone)<a class="flag" href="tel:{{ preg_replace('/[^0-9+]/', '', $p->phone) }}">{{ $p->phone }}</a>@endif
          </div>
        @endif
        <div class="msg-body">{{ $p->body }}</div>
        <div class="msg-actions">
          @if (!$p->read_at)
            <form method="POST" action="{{ route('admin.messages.prayer.read', $p->id) }}">@csrf
              <button type="submit" class="primary">Mark read</button>
            </form>
          @else
            <span class="read-note">Read {{ $p->read_at->diffForHumans() }}</span>
          @endif
          @if ($p->email)
            <a href="mailto:{{ $p->email }}?subject=Your%20prayer%20request">Reply</a>
          @endif
          <form method="POST" action="{{ route('admin.messages.prayer.delete', $p->id) }}"
                data-confirm-ajax="Move this prayer request to trash? You can restore it for 30 days.">@csrf
            <button type="submit" class="delete">Delete</button>
          </form>
        </div>
      </div>
    @empty
      <div class="empty">No prayer requests yet.</div>
    @endforelse
  </section>

  {{-- Contact messages --}}
  <section class="tab-panel" id="contacts" role="tabpanel">
    @forelse ($contacts as $c)
      <div class="msg @if(!$c->read_at) unread @endif" data-msg-row>
        <div class="msg-row">
          <span class="msg-name">{{ $c->name }}</span>
          <span class="msg-meta" title="{{ $c->created_at->format('M j, Y g:ia') }}">{{ $c->created_at->diffForHumans(short: true) }}</span>
        </div>
        <div class="msg-flags"><a class="flag" href="mailto:{{ $c->email }}">{{ $c->email }}</a></div>
        <div class="msg-body">{{ $c->message }}</div>
        <div class="msg-actions">
          @if (!$c->read_at)
            <form method="POST" action="{{ route('admin.messages.contact.read', $c->id) }}">@csrf
              <button type="submit" class="primary">Mark read</button>
            </form>
          @else
            <span class="read-note">Read {{ $c->read_at->diffForHumans() }}</span>
          @endif
          <a href="mailto:{{ $c->email }}?subject=Re%3A%20your%20message">Reply</a>
          <form method="POST" action="{{ route('admin.messages.contact.delete', $c->id) }}"
                data-confirm-ajax="Move this message to trash? You can restore it for 30 days.">@csrf
            <button type="submit" class="delete">Delete</button>
          </form>
        </div>
      </div>
    @empty
      <div class="empty">No contact messages yet.</div>
    @endforelse
  </section>

  {{-- Trash — soft-deleted prayers + contacts, restorable. Auto-swept spam is
       hard-pruned after 30 days; manual deletes stay until you empty them. --}}
  <section class="tab-panel" id="trash" role="tabpanel">
    @if (($trashCount ?? 0) === 0)
      <div class="empty">Trash is empty.</div>
    @else
      <p class="lede" style="margin-bottom: 8px;">Deleted messages can be restored here. Spam the site caught on its own is removed for good after 30 days.</p>

      @foreach ($trashedContacts as $c)
        <div class="msg trashed" data-msg-row>
          <div class="msg-row">
            <span class="msg-name">{{ $c->name ?: 'No name' }}</span>
            <span class="msg-meta">Contact · deleted {{ $c->deleted_at->diffForHumans(short: true) }}@if($c->spam_swept_at) · spam @endif</span>
          </div>
          <div class="msg-flags"><span class="flag">{{ $c->email }}</span></div>
          <div class="msg-body">{{ \Illuminate\Support\Str::limit($c->message, 200) }}</div>
          <div class="msg-actions">
            <form method="POST" action="{{ route('admin.messages.contact.restore', $c->id) }}"
                  data-confirm-ajax="Restore this message to the inbox?" data-confirm-ok="Restore" data-restore>@csrf
              <button type="submit" class="primary">Restore</button>
            </form>
          </div>
        </div>
      @endforeach

      @foreach ($trashedPrayers as $p)
        <div class="msg trashed" data-msg-row>
          <div class="msg-row">
            <span class="msg-name">{{ $p->name ?: 'Anonymous' }}</span>
            <span class="msg-meta">Prayer · deleted {{ $p->deleted_at->diffForHumans(short: true) }}</span>
          </div>
          <div class="msg-body">{{ \Illuminate\Support\Str::limit($p->body, 200) }}</div>
          <div class="msg-actions">
            <form method="POST" action="{{ route('admin.messages.prayer.restore', $p->id) }}"
                  data-confirm-ajax="Restore this prayer request to the inbox?" data-confirm-ok="Restore" data-restore>@csrf
              <button type="submit" class="primary">Restore</button>
            </form>
          </div>
        </div>
      @endforeach
    @endif
  </section>
</main>

<script>
  document.querySelectorAll('.tab').forEach(t => t.addEventListener('click', () => {
    document.querySelectorAll('.tab').forEach(x => x.classList.remove('active'));
    document.querySelectorAll('.tab-panel').forEach(x => x.classList.remove('active'));
    t.classList.add('active');
    document.getElementById(t.dataset.target).classList.add('active');
  }));
  /* Long messages show three lines; "More" opens the rest. Measured when a tab is shown. */
  function addMore(root) {
    root.querySelectorAll('.msg-body').forEach(b => {
      if (b.dataset.measured || !b.clientHeight) return;
      b.dataset.measured = '1';
      if (b.scrollHeight <= b.clientHeight + 2) return;
      const btn = document.createElement('button');
      btn.type = 'button'; btn.className = 'more'; btn.textContent = 'More';
      btn.addEventListener('click', () => { const m = b.closest('.msg'); m.classList.toggle('open'); btn.textContent = m.classList.contains('open') ? 'Less' : 'More'; });
      b.after(btn);
    });
  }
  addMore(document.querySelector('.tab-panel.active'));
  document.querySelectorAll('.tab').forEach(t => t.addEventListener('click', () => addMore(document.getElementById(t.dataset.target))));
</script>

@include('partials._confirm')
</body>
</html>

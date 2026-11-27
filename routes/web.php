<?php

use App\Http\Controllers\BulletinController;
use App\Http\Controllers\EventController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

// Apex / homepage = landing (hero slider + marketing). NOT the bulletin.
// Bulletin moved to /welcome (admin-edit + public-view via the same controller).
Route::get('/', fn () => view('landing', [
    'heroPage'    => App\Models\Page::bySlug('landing'),
    'sliderIntro' => App\Models\Page::bySlug('slider-intro'),
    'slides'      => App\Models\Slide::active()->get(),
    'liveEvent'   => App\Models\Event::happeningNow(),   // e.g. Crusade tonight → Tune In CTA
]))->name('home');
Route::get('/welcome', [BulletinController::class, 'home'])->name('welcome');
Route::get('/bulletin/{bulletin}', [BulletinController::class, 'show'])->name('bulletins.show');
Route::get('/bulletin/{bulletin}/pdf', [BulletinController::class, 'downloadPdf'])->name('bulletins.pdf');
Route::get('/bulletin/{bulletin}/booklet', [BulletinController::class, 'booklet'])->name('bulletins.booklet');
Route::post('/bulletin/{bulletin}/booklet/respond', [\App\Http\Controllers\BookletResponseController::class, 'store'])->middleware('throttle:10,1')->name('bulletins.booklet.respond');
Route::get('/announcements', [BulletinController::class, 'announcementsPage'])->name('announcements');
Route::get('/calendar', [\App\Http\Controllers\CalendarController::class, 'index'])->name('calendar');
Route::get('/lesson',          [\App\Http\Controllers\LessonController::class, 'show'])->name('lesson.show');
Route::get('/lesson/{lesson}', [\App\Http\Controllers\LessonController::class, 'show'])->whereNumber('lesson')->name('lesson.week');

// Public pages — content editable from /admin/pages
// Peace Notes News — weekly issue from Sabbath's sermon (before /peace-notes/{slug}).
Route::get ('/peace-notes/news',               [\App\Http\Controllers\PeaceNewsController::class, 'index'])->name('peace.news.index');
Route::get ('/peace-notes/news/{slug}',        [\App\Http\Controllers\PeaceNewsController::class, 'show'])
     ->middleware('seeker')->where('slug', '[A-Za-z0-9-]+')->name('peace.news.show');
Route::post('/peace-notes/news/{slug}/answer', [\App\Http\Controllers\PeaceNewsController::class, 'answer'])
     ->middleware(['seeker', 'throttle:10,1'])->where('slug', '[A-Za-z0-9-]+')->name('peace.news.answer');
Route::get ('/peace/news/review/{token}',      [\App\Http\Controllers\PeaceNewsController::class, 'review'])->where('token', '[a-f0-9]{64}')->name('peace.news.review');
Route::post('/peace/news/review/{token}',      [\App\Http\Controllers\PeaceNewsController::class, 'reviewAct'])->middleware('throttle:20,1')->where('token', '[a-f0-9]{64}')->name('peace.news.review.act');
Route::get ('/peace/news/unsubscribe/{subscriber}',  [\App\Http\Controllers\PeaceNewsController::class, 'unsubscribe'])->middleware('signed')->name('peace.news.unsubscribe');
Route::post('/peace/news/unsubscribe/{subscriber}',  [\App\Http\Controllers\PeaceNewsController::class, 'unsubscribeConfirm'])->middleware('signed')->name('peace.news.unsubscribe.confirm');
Route::get ('/peace-notes',         [\App\Http\Controllers\SermonController::class, 'index'])->name('peace-notes');
Route::get ('/peace-notes/{slug}',  [\App\Http\Controllers\SermonController::class, 'show'])
     ->where('slug', '[A-Za-z0-9-]+')->name('peace-notes.show');
Route::get ('/about',       fn () => view('about',       ['page' => \App\Models\Page::bySlug('about')]))->name('about');
Route::get ('/beliefs',     fn () => view('beliefs',     ['page' => \App\Models\Page::bySlug('beliefs')]))->name('beliefs');
Route::get ('/visit',       fn () => view('visit',       ['page' => \App\Models\Page::bySlug('visit')]))->name('visit');
Route::view('/privacy', 'privacy')->name('privacy');
Route::view('/bible',   'bible')->name('bible');
// ESV lives outside the web root (Crossway copyright) -- the page searches it
// through here and gets a capped page of verses back, never the corpus.
// KJV is public domain and still loads client-side from /lib/kjv.json.
Route::get('/api/bible/esv', [\App\Http\Controllers\BibleSearchController::class, 'esv'])
    ->middleware('throttle:40,1')
    ->name('bible.esv');
Route::view('/hymnal',  'hymnal')->name('hymnal');
Route::middleware('seeker:optional')->group(function () {
    Route::get('/find-peace',                   [\App\Http\Controllers\FindPeaceController::class, 'index'])->name('find-peace.index');
    Route::get('/find-peace/search-messages',    [\App\Http\Controllers\FindPeaceController::class, 'searchMessages'])->middleware('throttle:30,1')->name('find-peace.search-messages');
    Route::get('/find-peace/saved',             [\App\Http\Controllers\FindPeaceController::class, 'saved'])->middleware('seeker:required')->name('find-peace.saved');
    Route::get('/find-peace/topic/{slug}',      [\App\Http\Controllers\FindPeaceController::class, 'topic'])->name('find-peace.topic')->where('slug', '[A-Za-z0-9-]+');
    Route::get ('/find-peace/share',            [\App\Http\Controllers\PeaceShareController::class, 'show'])->middleware('seeker:required')->name('peace.share.show');
    Route::post('/find-peace/share',            [\App\Http\Controllers\PeaceShareController::class, 'store'])->middleware('seeker:required')->name('peace.share.submit');
    Route::get('/find-peace/{slug}',            [\App\Http\Controllers\FindPeaceController::class, 'show'])->name('find-peace.show')->where('slug', '[A-Za-z0-9-]+');
});
Route::post('/peace/saved/{qa}', [\App\Http\Controllers\FindPeaceController::class, 'savedToggle'])->middleware(['seeker:required'])->where('qa', '[0-9]+')->name('peace.saved.toggle');
Route::post('/find-peace/poll', [\App\Http\Controllers\PeacePollController::class, 'submit'])->middleware('throttle:30,1')->name('find-peace.poll.submit');

// Peace seeker accounts — magic-link, passwordless, separate guard from admin.
Route::post('/peace/auth/request',         [\App\Http\Controllers\PeaceAuthController::class, 'request'])
     ->middleware(['throttle:10,60', \App\Http\Middleware\BlockAbusiveIps::class])
     ->name('peace.auth.request');
Route::get ('/peace/auth/verify/{token}',  [\App\Http\Controllers\PeaceAuthController::class, 'verify'])
     ->where('token', '[a-f0-9]{64}')
     ->name('peace.auth.verify');
Route::post('/peace/auth/logout',          [\App\Http\Controllers\PeaceAuthController::class, 'logout'])
     ->name('peace.auth.logout');

// Public, signed-token review actions (no login — token is the secret).
// Routes match Saturday-3pm cron emails.
// Sermon review in three steps: the page the review text links to, its buttons, and the reply-YES door.
Route::get ('/peace/review/{token}', [\App\Http\Controllers\SermonReviewController::class, 'page'])->where('token', '[a-f0-9]{64}')->name('peace.review.page');
Route::post('/peace/review/{token}', [\App\Http\Controllers\SermonReviewController::class, 'act'])->middleware('throttle:20,1')->where('token', '[a-f0-9]{64}')->name('peace.review.act');
Route::post('/peace/review/sms',     [\App\Http\Controllers\SermonReviewController::class, 'sms'])->middleware('throttle:30,1')->name('peace.review.sms');
Route::get('/peace/review/{token}/approve',        [\App\Http\Controllers\PeaceReviewController::class, 'approve'])->where('token','[a-f0-9]{64}')->name('peace.review.approve');
Route::get('/peace/review/{token}/discard',        [\App\Http\Controllers\PeaceReviewController::class, 'discard'])->where('token','[a-f0-9]{64}')->name('peace.review.discard');
Route::get('/peace/review/{token}/restore',        [\App\Http\Controllers\PeaceReviewController::class, 'restore'])->where('token','[a-f0-9]{64}')->name('peace.review.restore');
Route::get('/peace/review/{token}/confirm-delete', [\App\Http\Controllers\PeaceReviewController::class, 'confirmDelete'])->where('token','[a-f0-9]{64}')->name('peace.review.confirm-delete');
Route::get ('/search',  [\App\Http\Controllers\SearchController::class, 'index'])->name('search');
Route::get('/api/search-corpus', [\App\Http\Controllers\SearchController::class, 'corpus'])->name('search.corpus');
Route::get ('/contact',  [\App\Http\Controllers\ContactController::class, 'show'])->name('contact.show');
Route::get ('/messages', [\App\Http\Controllers\MessagesController::class, 'index'])->name('messages');
Route::get ('/messages/{slug}', [\App\Http\Controllers\MessagesController::class, 'show'])->name('messages.show')->where('slug', '[A-Za-z0-9-]+');
Route::post('/messages/{slug}/comments', [\App\Http\Controllers\MessagesController::class, 'storeComment'])
     ->middleware(['auth', 'honeypot', 'throttle:5,1'])->name('messages.comments.store');
Route::get ('/sermons/{slug}', fn (string $slug) => redirect()->route('messages.show', $slug, 301))->where('slug', '[A-Za-z0-9-]+');
Route::get ('/kids', [\App\Http\Controllers\KidsController::class, 'index'])->name('kids');
Route::get ('/kids/play/{level}', [\App\Http\Controllers\KidsController::class, 'play'])->name('kids.play');
Route::post('/kids/register', [\App\Http\Controllers\KidsController::class, 'register'])->middleware('throttle:20,10')->name('kids.register');
Route::post('/kids/begin', [\App\Http\Controllers\KidsController::class, 'begin'])->middleware('throttle:60,10')->name('kids.begin');
Route::post('/kids/profile', [\App\Http\Controllers\KidsController::class, 'profile'])->middleware('throttle:60,1')->name('kids.profile');
Route::post('/kids/save', [\App\Http\Controllers\KidsController::class, 'save'])->middleware('throttle:600,1')->name('kids.save');
Route::get ('/kids/leaderboard', [\App\Http\Controllers\KidsController::class, 'leaderboard'])->name('kids.leaderboard');
Route::get ('/youth',                         [\App\Http\Controllers\MysteryGameController::class, 'landing'])->name('youth');
Route::post('/youth/room',                    [\App\Http\Controllers\MysteryGameController::class, 'createRoom'])->middleware('throttle:30,1')->name('youth.room.create');
Route::get ('/youth/host/{code}',            [\App\Http\Controllers\MysteryGameController::class, 'hostView'])->name('youth.host');
Route::get ('/youth/play/{code}',            [\App\Http\Controllers\MysteryGameController::class, 'playView'])->name('youth.play');
Route::post('/youth/room/{code}/start',      [\App\Http\Controllers\MysteryGameController::class, 'start']);
Route::post('/youth/room/{code}/join',       [\App\Http\Controllers\MysteryGameController::class, 'join'])->middleware('throttle:60,1');
Route::post('/youth/room/{code}/answer',     [\App\Http\Controllers\MysteryGameController::class, 'answer'])->middleware('throttle:120,1');
Route::post('/youth/room/{code}/guess',      [\App\Http\Controllers\MysteryGameController::class, 'guess'])->middleware('throttle:400,1');
Route::post('/youth/room/{code}/investigate',[\App\Http\Controllers\MysteryGameController::class, 'investigate']);
Route::post('/youth/room/{code}/accuse',     [\App\Http\Controllers\MysteryGameController::class, 'accuse']);
Route::post('/youth/room/{code}/advance',    [\App\Http\Controllers\MysteryGameController::class, 'advance']);
Route::get ('/youth/room/{code}/state',      [\App\Http\Controllers\MysteryGameController::class, 'state'])->middleware('throttle:1200,1')->name('youth.state');
Route::post('/contact',  [\App\Http\Controllers\ContactController::class, 'send'])
     ->middleware(['throttle:5,60', 'honeypot'])->name('contact.send');

Route::get ('/intake/{form}', [\App\Http\Controllers\IntakeController::class, 'show'])->name('intake.show');
Route::post('/intake/{form}', [\App\Http\Controllers\IntakeController::class, 'submit'])->middleware(['throttle:10,60', 'honeypot'])->name('intake.submit');
Route::get ('/connect',  [\App\Http\Controllers\GuestController::class, 'show'])->name('connect');/* Music day: the link André texts to singers. The 32-char token is the permission. */
Route::get ('/music/{token}', [\App\Http\Controllers\MusicController::class, 'show'])->where('token', '[A-Za-z0-9]{32}')->name('music.show');
Route::post('/music/{token}', [\App\Http\Controllers\MusicController::class, 'store'])->where('token', '[A-Za-z0-9]{32}')
     ->middleware(['throttle:20,60', 'honeypot'])->name('music.store');

Route::post('/connect',  [\App\Http\Controllers\GuestController::class, 'store'])
     ->middleware(['throttle:5,60', 'honeypot'])->name('connect.store');
Route::get ('/prayer',   [\App\Http\Controllers\PrayerController::class, 'show'])->name('prayer.show');
Route::post('/prayer',   [\App\Http\Controllers\PrayerController::class, 'send'])
     ->middleware(['throttle:3,60', 'honeypot'])->name('prayer.send');

// Handouts — private, expiring one-off pages handed out by link/QR.
// Deliberately NOT registered in sitemap.xml and disallowed in robots.txt:
// see App\Http\Controllers\HandoutController for why all three layers exist.
Route::get('/h/{token}/og.png', [\App\Http\Controllers\HandoutController::class, 'og'])
     ->where('token', '[a-z0-9]{6,16}')
     ->middleware('throttle:120,1')
     ->name('handout.og');
Route::get('/h/{token}', [\App\Http\Controllers\HandoutController::class, 'show'])
     ->where('token', '[a-z0-9]{6,16}')
     ->middleware('throttle:120,1')
     ->name('handout.show');

// SEO infrastructure — full site indexing
Route::get('/sitemap.xml', [\App\Http\Controllers\SitemapController::class, 'index'])->name('sitemap');
Route::get('/robots.txt',  [\App\Http\Controllers\SitemapController::class, 'robots'])->name('robots');

// Native event tracking — accepts batched interaction events from the in-page tracker.
// Public (no auth), rate-limited per session_id, CSRF-exempt for cross-context
// fetch+sendBeacon compatibility. Bot + DNT filtered in the controller.
Route::post('/api/events', [\App\Http\Controllers\EventIngestController::class, 'ingest'])
     ->withoutMiddleware([\Illuminate\Foundation\Http\Middleware\ValidateCsrfToken::class])
     ->middleware('throttle:60,1')
     ->name('events.ingest');

Route::middleware(['auth', 'role:clerk'])->group(function () {
    Route::get('/guide', fn () => view('guide'))->name('guide');   // Field Guide for Rosharde & Andre

    // Bulletin meta + lines + announcements + publish
    Route::patch('/bulletins/{bulletin}',           [BulletinController::class, 'updateMeta'])->name('bulletins.update');
    Route::delete('/bulletins/{bulletin}',          [BulletinController::class, 'destroy'])->name('bulletins.destroy');
    Route::post ('/bulletins/{bulletinId}/restore', [BulletinController::class, 'restoreBulletin'])->where('bulletinId', '[0-9]+')->name('bulletins.restore');
    Route::post ('/bulletins/{bulletin}/publish',   [BulletinController::class, 'publish'])->name('bulletins.publish');
    Route::post ('/bulletins/next-week',            [BulletinController::class, 'startNextWeek'])->name('bulletins.next-week');
    Route::post ('/bulletins/event-series',         [BulletinController::class, 'createEventSeries'])->name('bulletins.event-series');
    Route::get  ('/api/bulletins/list',             [BulletinController::class, 'listBulletins'])->name('bulletins.list');
    Route::post ('/bulletins/{bulletin}/load-standard-order', [BulletinController::class, 'loadStandardOrder'])->name('bulletins.load-standard');

    // ── "Our normal week" ────────────────────────────────────────────────
    // A floor to land on after a few weeks of adding. load-standard-order
    // above stays as-is so nothing that calls it breaks, but it is now the
    // fallback seed only — once a real week is saved, these win.
    // role:clerk (this group) already widens to super_admin via EnsureRole,
    // so this is Andre, Karlon, Rosharde, and any future clerk.
    Route::get   ('/bulletins/{bulletin}/default',          [\App\Http\Controllers\AdminBulletinDefaultController::class, 'show'])->name('bulletins.default.show');
    Route::post  ('/bulletins/{bulletin}/default',          [\App\Http\Controllers\AdminBulletinDefaultController::class, 'save'])->name('bulletins.default.save');
    Route::post  ('/bulletins/{bulletin}/default/restore',  [\App\Http\Controllers\AdminBulletinDefaultController::class, 'restore'])->name('bulletins.default.restore');
    Route::post  ('/bulletins/{bulletin}/default/undo',     [\App\Http\Controllers\AdminBulletinDefaultController::class, 'undo'])->name('bulletins.default.undo');
    // ── Music day — André, Karlon, Rosharde, any clerk ──
    Route::get   ('/admin/whats-new', fn () => view('admin.whats-new', ['items' => \App\Support\WhatsNew::items()]))->name('admin.whats-new');
    Route::get   ('/admin/music',                          [\App\Http\Controllers\AdminMusicController::class, 'index'])->name('admin.music');
    Route::post  ('/admin/music/days',                     [\App\Http\Controllers\AdminMusicController::class, 'store'])->name('admin.music.store');
    Route::get   ('/admin/music/days/{day}/state',         [\App\Http\Controllers\AdminMusicController::class, 'state'])->name('admin.music.state');
    Route::post  ('/admin/music/days/{day}/toggle',        [\App\Http\Controllers\AdminMusicController::class, 'toggle'])->name('admin.music.toggle');
    Route::post  ('/admin/music/days/{day}/order',         [\App\Http\Controllers\AdminMusicController::class, 'reorder'])->name('admin.music.order');
    Route::get   ('/admin/music/days/{day}/zip',           [\App\Http\Controllers\AdminMusicController::class, 'zip'])->name('admin.music.zip');
    Route::patch ('/admin/music/entries/{entry}',          [\App\Http\Controllers\AdminMusicController::class, 'update'])->name('admin.music.update');
    Route::delete('/admin/music/entries/{entry}',          [\App\Http\Controllers\AdminMusicController::class, 'destroy'])->name('admin.music.destroy');
    Route::post  ('/admin/music/entries/{entry}/retry',    [\App\Http\Controllers\AdminMusicController::class, 'retry'])->name('admin.music.retry');
    Route::post  ('/admin/music/entries/{entry}/received', [\App\Http\Controllers\AdminMusicController::class, 'received'])->name('admin.music.received');
    Route::get   ('/admin/music/entries/{entry}/track',    [\App\Http\Controllers\AdminMusicController::class, 'track'])->name('admin.music.track');
    Route::get   ('/admin/music/entries/{entry}/download', [\App\Http\Controllers\AdminMusicController::class, 'download'])->name('admin.music.download');
    Route::post  ('/bulletins/default/rollback',            [\App\Http\Controllers\AdminBulletinDefaultController::class, 'rollback'])->name('bulletins.default.rollback');

    Route::post  ('/bulletins/{bulletin}/lines',      [BulletinController::class, 'storeLine'])->name('bulletins.lines.store');
    Route::patch ('/bulletins/{bulletin}/lines/reorder', [BulletinController::class, 'reorderLines'])->name('bulletins.lines.reorder');
    Route::patch ('/bulletins/{bulletin}/announcements/reorder', [BulletinController::class, 'reorderAnnouncements'])->name('bulletins.announcements.reorder');
    Route::post  ('/bulletins/{bulletin}/lines/restore', [BulletinController::class, 'restoreLines'])->name('bulletins.lines.restore');
    Route::patch ('/bulletins/{bulletin}/lines/{line}',  [BulletinController::class, 'updateLine'])->name('bulletins.lines.update');
    Route::delete('/bulletins/{bulletin}/lines/{line}',  [BulletinController::class, 'destroyLine'])->name('bulletins.lines.destroy');

    Route::post  ('/bulletins/{bulletin}/announcements', [BulletinController::class, 'storeAnnouncement'])->name('bulletins.announcements.store');
    Route::patch ('/bulletins/{bulletin}/announcements/{announcement}', [BulletinController::class, 'updateAnnouncement'])->name('bulletins.announcements.update');
    Route::delete('/bulletins/{bulletin}/announcements/{announcement}', [BulletinController::class, 'destroyAnnouncement'])->name('bulletins.announcements.destroy');
    Route::post  ('/bulletins/{bulletin}/announcements/{announcement}/image', [BulletinController::class, 'uploadAnnouncementImage'])->name('bulletins.announcements.image');
    Route::delete('/bulletins/{bulletin}/announcements/{announcement}/image', [BulletinController::class, 'removeAnnouncementImage'])->name('bulletins.announcements.image.remove');

    // Event editing (inline on home page)
    Route::post  ('/events',              [EventController::class, 'store'])->name('events.store');
    Route::post  ('/events/smart-parse',   [EventController::class, 'smartParse'])->name('events.smart-parse');
    Route::patch ('/events/{event}',      [EventController::class, 'update'])->name('events.update');
    Route::delete('/events/{event}',      [EventController::class, 'destroy'])->name('events.destroy');
    Route::post  ('/events/{eventId}/restore', [EventController::class, 'restoreEvent'])->whereNumber('eventId')->name('events.restore');
    Route::post  ('/events/{event}/flyer',[EventController::class, 'uploadFlyer'])->name('events.flyer.upload');
    Route::delete('/events/{event}/flyer',[EventController::class, 'removeFlyer'])->name('events.flyer.remove');

    Route::get('/admin/events', [\App\Http\Controllers\AdminEventsController::class, 'index'])->name('admin.events');

    // Service schedule — the home page's "Each week" cards, previously a
    // hardcoded array inside landing.blade.php.
    Route::get   ('/admin/services',                 [\App\Http\Controllers\AdminServicesController::class, 'index'])->name('admin.services');
    Route::post  ('/admin/services',                 [\App\Http\Controllers\AdminServicesController::class, 'store'])->name('admin.services.store');
    Route::patch ('/admin/services/intro',           [\App\Http\Controllers\AdminServicesController::class, 'updateIntro'])->name('admin.services.intro');
    Route::post  ('/admin/services/reorder',         [\App\Http\Controllers\AdminServicesController::class, 'reorder'])->name('admin.services.reorder');
    Route::patch ('/admin/services/{service}',       [\App\Http\Controllers\AdminServicesController::class, 'update'])->name('admin.services.update');
    Route::delete('/admin/services/{service}',       [\App\Http\Controllers\AdminServicesController::class, 'destroy'])->name('admin.services.destroy');
    Route::post  ('/admin/services/{serviceId}/restore', [\App\Http\Controllers\AdminServicesController::class, 'restore'])->whereNumber('serviceId')->name('admin.services.restore');

    // Handouts — the clerk mints/kills them; the public side is the /h/ route above.
    Route::get   ('/admin/handouts',                [\App\Http\Controllers\AdminHandoutsController::class, 'index'])->name('admin.handouts');
    Route::post  ('/admin/handouts',                [\App\Http\Controllers\AdminHandoutsController::class, 'store'])->name('admin.handouts.store');
    Route::patch ('/admin/handouts/{handout}',      [\App\Http\Controllers\AdminHandoutsController::class, 'update'])->name('admin.handouts.update');
    Route::delete('/admin/handouts/{handout}',      [\App\Http\Controllers\AdminHandoutsController::class, 'destroy'])->name('admin.handouts.destroy');
    Route::post  ('/admin/handouts/{handoutId}/restore', [\App\Http\Controllers\AdminHandoutsController::class, 'restore'])->whereNumber('handoutId')->name('admin.handouts.restore');
    Route::post  ('/admin/handouts/{handout}/keep', [\App\Http\Controllers\AdminHandoutsController::class, 'keep'])->name('admin.handouts.keep');
    Route::get   ('/admin/handouts/{handout}/qr',   [\App\Http\Controllers\AdminHandoutsController::class, 'qr'])->name('admin.handouts.qr');

    Route::get ('/admin/bulletin',        [\App\Http\Controllers\AdminBulletinController::class, 'index'])->name('admin.bulletin');
    Route::post('/admin/bulletin/prefer', [\App\Http\Controllers\AdminBulletinController::class, 'prefer'])->name('admin.bulletin.prefer');

    Route::get   ('/schedule',                                 [\App\Http\Controllers\ScheduleController::class, 'index'])->name('schedule.index');

    // All chatty XHR endpoints — throttle to 120/min per authenticated user (generous for drag-edit)
    Route::middleware('throttle:120,1')->group(function () {
        Route::get   ('/api/suggestions',     [BulletinController::class, 'suggestions'])->name('suggestions');
        Route::get   ('/api/people',          [BulletinController::class, 'listPeople'])->name('people.list');
        Route::post  ('/api/people',          [BulletinController::class, 'addPerson'])->name('people.add');
        Route::patch ('/api/people',          [BulletinController::class, 'renamePerson'])->name('people.rename');
        Route::post  ('/api/people/block',    [BulletinController::class, 'blockPerson'])->name('people.block');
        Route::post  ('/api/people/unblock',  [BulletinController::class, 'unblockPerson'])->name('people.unblock');

        Route::get   ('/api/schedule/{deptId}',                    [\App\Http\Controllers\ScheduleController::class, 'data'])->whereNumber('deptId');
        Route::post  ('/api/schedule/{deptId}/members',            [\App\Http\Controllers\ScheduleController::class, 'storeMember'])->whereNumber('deptId');
        Route::patch ('/api/schedule/members/{member}',            [\App\Http\Controllers\ScheduleController::class, 'updateMember']);
        Route::delete('/api/schedule/members/{member}',            [\App\Http\Controllers\ScheduleController::class, 'deleteMember']);
        Route::post  ('/api/schedule/assignments',                 [\App\Http\Controllers\ScheduleController::class, 'storeAssignment']);
        Route::patch ('/api/schedule/assignments/{assignment}',    [\App\Http\Controllers\ScheduleController::class, 'updateAssignment']);
        Route::delete('/api/schedule/assignments/{assignment}',    [\App\Http\Controllers\ScheduleController::class, 'deleteAssignment']);
    });
});

Route::middleware('auth')->group(function () {
    Route::get   ('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch ('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Admin hub + tools (super_admin only)
    Route::middleware('role:super_admin')->group(function () {
        Route::view  ('/admin',                        'admin.hub')->name('admin.hub');

        // ── The mail room ────────────────────────────────────────────────
        // Reads the copy of the mailboxes that mail:sync keeps in the
        // database. Nothing here talks to Dovecot: the FPM pools have exec
        // disabled on purpose, so anything that changes a message is written
        // to mail_actions and applied by mail:apply on the scheduler.
        Route::get ('/admin/mail',                     [\App\Http\Controllers\AdminMailController::class, 'index'])->name('admin.mail');
        Route::get ('/admin/mail/api/boxes',           [\App\Http\Controllers\AdminMailController::class, 'boxes'])->name('admin.mail.boxes');
        Route::get ('/admin/mail/api/messages',        [\App\Http\Controllers\AdminMailController::class, 'messages'])->name('admin.mail.messages');
        Route::get ('/admin/mail/api/delta',           [\App\Http\Controllers\AdminMailController::class, 'delta'])->name('admin.mail.delta');
        Route::get ('/admin/mail/api/message/{message}', [\App\Http\Controllers\AdminMailController::class, 'show'])->name('admin.mail.show');
        Route::post('/admin/mail/api/act',             [\App\Http\Controllers\AdminMailController::class, 'act'])->name('admin.mail.act');
        Route::post('/admin/mail/api/send',             [\App\Http\Controllers\AdminMailController::class, 'send'])->name('admin.mail.send');
        Route::get ('/admin/mail/file/{attachment}',   [\App\Http\Controllers\AdminMailController::class, 'file'])->name('admin.mail.file');
        Route::post  ('/admin/push/subscribe', function (\Illuminate\Http\Request $r) {
            $d = $r->validate(['endpoint' => 'required|string|max:1000', 'keys.p256dh' => 'required|string|max:255', 'keys.auth' => 'required|string|max:255']);
            \DB::table('push_subscriptions')->updateOrInsert(
                ['endpoint_hash' => hash('sha256', $d['endpoint'])],
                ['user_id' => $r->user()->id, 'endpoint' => $d['endpoint'],
                 'p256dh' => $d['keys']['p256dh'], 'auth' => $d['keys']['auth'],
                 'updated_at' => now(), 'created_at' => now()]);
            \App\Models\AuditLog::record(event: 'push_subscribed', description: $r->user()->name . ' enabled push notifications on a device');
            return response()->json(['ok' => true]);
        })->name('admin.push.subscribe');
        Route::post  ('/admin/push/test', function () {
            $n = app(\App\Services\PushService::class)->toClerks('🔔 Test from Shalom', 'Push is alive — this arrived with the app closed.', '/admin');
            \App\Models\AuditLog::record(event: 'push_test', description: auth()->user()->name . " sent a test push ({$n} devices)");
            return response()->json(['ok' => true, 'sent' => $n]);
        })->name('admin.push.test');
        Route::get   ('/admin/badge-count', function () {
            return response()->json(['n' =>
                \App\Models\ContactMessage::whereNull('read_at')->count()
              + \App\Models\PrayerRequest::whereNull('read_at')->count()]);
        })->name('admin.badge-count');
        Route::get   ('/admin/guests', [\App\Http\Controllers\AdminGuestsController::class, 'index'])->name('admin.guests');
        Route::patch ('/admin/guests/followups/{followup}', [\App\Http\Controllers\AdminGuestsController::class, 'updateFollowup'])->name('admin.guests.followups.update');
        Route::post  ('/admin/guests/followups/{followup}/send', [\App\Http\Controllers\AdminGuestsController::class, 'sendFollowup'])->name('admin.guests.followups.send');
        Route::get   ('/admin/notes', [\App\Http\Controllers\AdminNotesController::class, 'index'])->name('admin.notes');
        Route::post  ('/admin/notes', [\App\Http\Controllers\AdminNotesController::class, 'store'])->name('admin.notes.store');
        Route::patch ('/admin/notes/{note}', [\App\Http\Controllers\AdminNotesController::class, 'update'])->name('admin.notes.update');
        Route::delete('/admin/notes/{note}', [\App\Http\Controllers\AdminNotesController::class, 'destroy'])->name('admin.notes.destroy');
        Route::get   ('/admin/menu',  [\App\Http\Controllers\AdminMenuController::class, 'show'])->name('admin.menu');
        Route::patch ('/admin/menu',  [\App\Http\Controllers\AdminMenuController::class, 'save'])->name('admin.menu.save');
        Route::get   ('/admin/stack', fn () => response(file_get_contents(base_path('docs/STACK.md')), 200, ['Content-Type' => 'text/plain; charset=utf-8']))->name('admin.stack');
        Route::post  ('/admin/system/living-schedule', function () {
            $now = \App\Models\AppSetting::get('living_schedule', '1') === '1' ? '0' : '1';
            \App\Models\AppSetting::set('living_schedule', $now);
            \App\Models\AuditLog::record(event: 'living_schedule_toggled', description: auth()->user()->name . ' turned the living schedule ' . ($now === '1' ? 'ON' : 'OFF'));
            return response()->json(['ok' => true, 'on' => $now === '1']);
        })->name('admin.system.living-schedule');
        Route::get   ('/admin/system/updates',         [\App\Http\Controllers\AdminSystemController::class, 'updates'])->name('admin.system.updates');
        // Hush-latch usage learning: one row per (user, card); '__visits' counts hub loads.
        Route::post('/admin/hub/track', function (\Illuminate\Http\Request $r) {
            $key = substr((string) $r->input('key'), 0, 64);
            if (str_starts_with($key, '__view:')) {
                // View preference (default|groups|smart) — one row per user, latest wins.
                \DB::table('admin_hub_usage')->where('user_id', auth()->id())->where('item_key', 'like', '__view:%')->delete();
                \DB::table('admin_hub_usage')->insert(['user_id' => auth()->id(), 'item_key' => $key, 'clicks' => 1, 'created_at' => now(), 'updated_at' => now()]);
            } elseif ($key !== '') {
                $row = \DB::table('admin_hub_usage')->where(['user_id' => auth()->id(), 'item_key' => $key])->first();
                if ($row) {
                    \DB::table('admin_hub_usage')->where('id', $row->id)->update(['clicks' => $row->clicks + 1, 'updated_at' => now()]);
                } else {
                    \DB::table('admin_hub_usage')->insert(['user_id' => auth()->id(), 'item_key' => $key, 'clicks' => 1, 'created_at' => now(), 'updated_at' => now()]);
                }
            }
            return response()->json(['ok' => true]);
        })->name('admin.hub.track');
        Route::view  ('/admin/names',                  'admin.names')->name('admin.names');
        Route::get   ('/admin/logs',                   [\App\Http\Controllers\AdminLogsController::class, 'index'])->name('admin.logs');
        Route::get   ('/admin/security',                          [\App\Http\Controllers\AdminSecurityController::class, 'index'])->name('admin.security');
        Route::post  ('/admin/security/block',                    [\App\Http\Controllers\AdminSecurityController::class, 'block'])->name('admin.security.block');
        Route::post  ('/admin/security/unblock/{id}',             [\App\Http\Controllers\AdminSecurityController::class, 'unblock'])->name('admin.security.unblock')->where('id', '[0-9]+');
        Route::get   ('/admin/users',                  [\App\Http\Controllers\AdminUsersController::class, 'index'])->name('admin.users');
        Route::post  ('/admin/users',                  [\App\Http\Controllers\AdminUsersController::class, 'store'])->name('admin.users.store');
        Route::patch ('/admin/users/{user}/pin',       [\App\Http\Controllers\AdminUsersController::class, 'updatePin'])->name('admin.users.pin');
        Route::delete('/admin/users/{user}/pin',       [\App\Http\Controllers\AdminUsersController::class, 'clearPin'])->name('admin.users.pin.clear');
        // Editable site pages (markdown-backed, image-uploadable)
        Route::get   ('/admin/pages',                   [\App\Http\Controllers\AdminPagesController::class, 'index'])->name('admin.pages.index');
        Route::post  ('/admin/settings/theme', function (\Illuminate\Http\Request $request) {
            $data = $request->validate(['theme' => 'required|in:default,communion,easter,christmas,mothers,thanksgiving']);
            \App\Models\AppSetting::set('site_theme', $data['theme']);
            \App\Models\AuditLog::record(event: 'site_theme_changed', userId: auth()->id(), description: 'Site theme set to: ' . $data['theme']);
            return response()->json(['ok' => true, 'theme' => $data['theme']]);
        })->name('admin.settings.theme');
        // Which type scheme the admin renders in. Both live in
        // admin/partials/_typography.blade.php; this only chooses. Kept as a
        // setting rather than an edit so a revert needs no deploy.
        Route::post  ('/admin/settings/admin-type', function (\Illuminate\Http\Request $request) {
            $data = $request->validate(['scheme' => 'required|in:house,legacy']);
            \App\Models\AppSetting::set('admin_type', $data['scheme']);
            \App\Models\AuditLog::record(event: 'admin_type_changed', userId: auth()->id(), description: 'Admin type set to: ' . $data['scheme']);
            return response()->json(['ok' => true, 'scheme' => $data['scheme']]);
        })->name('admin.settings.admin-type');
        // Which front-page header visitors see. Both live in
        // resources/views/landing/; this only chooses, so switching back
        // after an event week is a click, not a deploy.
        Route::post  ('/admin/settings/hero', function (\Illuminate\Http\Request $request) {
            $data = $request->validate(['layout' => 'required|in:apple-stack,classic']);
            \App\Models\AppSetting::set('hero_layout', $data['layout']);
            \App\Models\AuditLog::record(event: 'hero_layout_changed', userId: auth()->id(), description: 'Front page header set to: ' . $data['layout']);
            return response()->json(['ok' => true, 'layout' => $data['layout']]);
        })->name('admin.settings.hero');
        // The dark event block under the front-page header in an event week.
        Route::post  ('/admin/settings/event-takeover', function (\Illuminate\Http\Request $request) {
            $data = $request->validate(['on' => 'required|in:0,1']);
            \App\Models\AppSetting::set('event_takeover', $data['on']);
            \App\Models\AuditLog::record(event: 'event_takeover_changed', userId: auth()->id(), description: 'Front page event block turned ' . ($data['on'] === '1' ? 'on' : 'off'));
            return response()->json(['ok' => true, 'on' => $data['on'] === '1']);
        })->name('admin.settings.event-takeover');
        Route::get   ('/admin/anthropic-usage', function () {
            $now = \Carbon\Carbon::now('America/New_York');
            $startToday = $now->copy()->startOfDay()->setTimezone('UTC');
            $start7d    = $now->copy()->subDays(7)->setTimezone('UTC');
            $startMonth = $now->copy()->startOfMonth()->setTimezone('UTC');
            $start30d   = $now->copy()->subDays(30)->setTimezone('UTC');
            return view('admin.anthropic-usage', [
                'totalToday'  => \App\Models\AnthropicUsageLog::totalSpend($startToday),
                'callsToday'  => \App\Models\AnthropicUsageLog::where('created_at','>=',$startToday)->count(),
                'total7d'     => \App\Models\AnthropicUsageLog::totalSpend($start7d),
                'calls7d'     => \App\Models\AnthropicUsageLog::where('created_at','>=',$start7d)->count(),
                'totalMonth'  => \App\Models\AnthropicUsageLog::totalSpend($startMonth),
                'callsMonth'  => \App\Models\AnthropicUsageLog::where('created_at','>=',$startMonth)->count(),
                'totalAll'    => (float) \App\Models\AnthropicUsageLog::sum('cost_usd'),
                'callsAll'    => \App\Models\AnthropicUsageLog::count(),
                'bySource'    => \App\Models\AnthropicUsageLog::spendBySource($start30d),
                'byModel'     => \App\Models\AnthropicUsageLog::spendByModel($start30d),
                'recent'      => \App\Models\AnthropicUsageLog::orderByDesc('created_at')->limit(50)->get(),
            ]);
        })->name('admin.anthropic-usage');
        Route::get ('/admin/changelog',                  [\App\Http\Controllers\AdminChangelogController::class, 'index'])->name('admin.changelog');
        Route::post('/admin/changelog/checkpoint',        [\App\Http\Controllers\AdminChangelogController::class, 'checkpoint'])->name('admin.changelog.checkpoint');
        Route::post('/admin/changelog/{id}/restore',      [\App\Http\Controllers\AdminChangelogController::class, 'restore'])->name('admin.changelog.restore')->whereNumber('id');
        Route::get ('/admin/changes',                    [\App\Http\Controllers\AdminChangesController::class, 'index'])->name('admin.changes');
        Route::post('/admin/changes/{revision}/restore', [\App\Http\Controllers\AdminChangesController::class, 'restore'])->name('admin.changes.restore');
        Route::get ('/admin/intake/builder',      [\App\Http\Controllers\AdminIntakeController::class, 'create'])->name('admin.intake.create');
    Route::post('/admin/intake/builder',      [\App\Http\Controllers\AdminIntakeController::class, 'save'])->name('admin.intake.store');
    Route::get ('/admin/intake/{form}/builder', [\App\Http\Controllers\AdminIntakeController::class, 'builderEdit'])->name('admin.intake.builder.edit');
    Route::post('/admin/intake/{form}/builder', [\App\Http\Controllers\AdminIntakeController::class, 'save'])->name('admin.intake.builder.update');
    Route::get ('/admin/intake',                       [\App\Http\Controllers\AdminIntakeController::class, 'index'])->name('admin.intake.index');
        Route::get ('/admin/intake/{form}',                [\App\Http\Controllers\AdminIntakeController::class, 'submissions'])->name('admin.intake.submissions');
        Route::get ('/admin/intake/{form}/bulk',           [\App\Http\Controllers\AdminIntakeController::class, 'bulkDownload'])->name('admin.intake.bulk');
        Route::get ('/admin/intake-sub/{submission}/download',[\App\Http\Controllers\AdminIntakeController::class, 'download'])->name('admin.intake.download');
        Route::post('/admin/intake-sub/{submission}/toggle', [\App\Http\Controllers\AdminIntakeController::class, 'toggleText'])->name('admin.intake.toggle');
        Route::post('/admin/intake-sub/{submission}/remove', [\App\Http\Controllers\AdminIntakeController::class, 'remove'])->name('admin.intake.remove');
        Route::post('/admin/intake-sub/{submission}/restore',[\App\Http\Controllers\AdminIntakeController::class, 'restore'])->name('admin.intake.restore');
        Route::post('/admin/intake/{form}/menu', [\App\Http\Controllers\AdminIntakeController::class, 'toggleMenu'])->name('admin.intake.menu');
        Route::get('/admin/games/players', [\App\Http\Controllers\AdminGamePlayersController::class, 'index'])->name('admin.games.players');
        Route::patch('/admin/games/players/{player}', [\App\Http\Controllers\AdminGamePlayersController::class, 'update'])->name('admin.games.players.update');
        Route::get   ('/admin/games',                 [\App\Http\Controllers\AdminGameLevelsController::class, 'index'])->name('admin.games');
        Route::post  ('/admin/games',                 [\App\Http\Controllers\AdminGameLevelsController::class, 'store'])->name('admin.games.store');
        Route::patch ('/admin/games/{level}',         [\App\Http\Controllers\AdminGameLevelsController::class, 'update'])->name('admin.games.update');
        Route::post  ('/admin/games/{level}/toggle',  [\App\Http\Controllers\AdminGameLevelsController::class, 'toggle'])->name('admin.games.toggle');
        Route::delete('/admin/games/{level}',         [\App\Http\Controllers\AdminGameLevelsController::class, 'destroy'])->name('admin.games.destroy');
        Route::get   ('/admin/mystery',                  [\App\Http\Controllers\AdminMysteryController::class, 'index'])->name('admin.mystery');
        Route::post  ('/admin/mystery',                  [\App\Http\Controllers\AdminMysteryController::class, 'store'])->name('admin.mystery.store');
        Route::patch ('/admin/mystery/{question}',       [\App\Http\Controllers\AdminMysteryController::class, 'update'])->name('admin.mystery.update');
        Route::post  ('/admin/mystery/{question}/toggle',[\App\Http\Controllers\AdminMysteryController::class, 'toggle'])->name('admin.mystery.toggle');
        Route::delete('/admin/mystery/{question}',       [\App\Http\Controllers\AdminMysteryController::class, 'destroy'])->name('admin.mystery.destroy');
        Route::post('/admin/intake-sub/{submission}/edit', [\App\Http\Controllers\AdminIntakeController::class, 'editSubmission'])->name('admin.intake.edit');
        Route::post('/admin/intake-sub/{submission}/adjust', [\App\Http\Controllers\AdminIntakeController::class, 'adjust'])->name('admin.intake.adjust');
        Route::post('/admin/intake/{form}/bulk-text', [\App\Http\Controllers\AdminIntakeController::class, 'bulkText'])->name('admin.intake.bulktext');

        Route::get   ('/admin/pages/{slug}/edit',       [\App\Http\Controllers\AdminPagesController::class, 'edit'])->name('admin.pages.edit');
        Route::patch ('/admin/pages/{slug}',            [\App\Http\Controllers\AdminPagesController::class, 'update'])->name('admin.pages.update');
        Route::post  ('/admin/pages/upload-image',      [\App\Http\Controllers\AdminPagesController::class, 'uploadImage'])->name('admin.pages.upload-image');

        // Peace ministry admin (edit any sermon field, Q&As, scriptures)
        Route::get   ('/admin/peace',                            [\App\Http\Controllers\AdminPeaceController::class, 'index'])->name('admin.peace.index');
        Route::post  ('/admin/peace/reviewer',                   [\App\Http\Controllers\AdminPeaceController::class, 'reviewer'])->name('admin.peace.reviewer');
        // Peace Notes News: issues, edit, approve/hold, readers' answers
        Route::get   ('/admin/peace/news',                       [\App\Http\Controllers\AdminPeaceNewsController::class, 'index'])->name('admin.peace.news.index');
        // Prayer team: who gets prayer-request texts and can sign in at /intercessors
        Route::get   ('/admin/prayer-team',                      [\App\Http\Controllers\AdminPrayerTeamController::class, 'index'])->name('admin.prayer-team');
        Route::post  ('/admin/prayer-team',                      [\App\Http\Controllers\AdminPrayerTeamController::class, 'store'])->middleware('throttle:30,1')->name('admin.prayer-team.store');
        Route::post  ('/admin/prayer-team/{intercessor}',        [\App\Http\Controllers\AdminPrayerTeamController::class, 'update'])->whereNumber('intercessor')->middleware('throttle:30,1')->name('admin.prayer-team.update');
        // Your Sabbath: what people shared under the web booklet
        Route::get   ('/admin/sabbath-responses',                [\App\Http\Controllers\BookletResponseController::class, 'index'])->name('admin.booklet.responses');
        Route::get   ('/admin/peace/news/{issue}',               [\App\Http\Controllers\AdminPeaceNewsController::class, 'edit'])->whereNumber('issue')->name('admin.peace.news.edit');
        Route::post  ('/admin/peace/news/{issue}',               [\App\Http\Controllers\AdminPeaceNewsController::class, 'update'])->whereNumber('issue')->name('admin.peace.news.update');
        Route::post  ('/admin/peace/news/{issue}/status',        [\App\Http\Controllers\AdminPeaceNewsController::class, 'status'])->whereNumber('issue')->name('admin.peace.news.status');
        Route::post  ('/admin/peace/news/answers/{answer}',      [\App\Http\Controllers\AdminPeaceNewsController::class, 'answer'])->whereNumber('answer')->name('admin.peace.news.answer');
        Route::get   ('/admin/peace/schedule',                   [\App\Http\Controllers\AdminPeaceController::class, 'schedule'])->name('admin.peace.schedule');
        Route::get   ('/admin/peace/analytics',                  [\App\Http\Controllers\AdminPeaceController::class, 'analytics'])->name('admin.peace.analytics');
        Route::get   ('/admin/peace/subscribers',                [\App\Http\Controllers\AdminPeaceController::class, 'subscribers'])->name('admin.peace.subscribers');
        Route::get ('/admin/peace/submissions',                  [\App\Http\Controllers\AdminPeaceController::class, 'submissions'])->name('admin.peace.submissions');
        Route::post('/admin/peace/submissions/{id}',             [\App\Http\Controllers\AdminPeaceController::class, 'submissionsUpdate'])->name('admin.peace.submissions.update')->where('id', '[0-9]+');
        Route::post  ('/admin/peace/schedule/trigger',           [\App\Http\Controllers\AdminPeaceController::class, 'scheduleTrigger'])->name('admin.peace.schedule.trigger');
        Route::get   ('/admin/peace/{slug}/edit',                [\App\Http\Controllers\AdminPeaceController::class, 'edit'])->name('admin.peace.edit');
        Route::post  ('/admin/peace/{slug}',                     [\App\Http\Controllers\AdminPeaceController::class, 'update'])->name('admin.peace.update');
        Route::post  ('/admin/peace/{slug}/publish',             [\App\Http\Controllers\AdminPeaceController::class, 'publish'])->name('admin.peace.publish');
        Route::post  ('/admin/peace/{slug}/qa',                  [\App\Http\Controllers\AdminPeaceController::class, 'addQa'])->name('admin.peace.qa.add');
        Route::patch ('/admin/peace/{slug}/qa/{qa}',             [\App\Http\Controllers\AdminPeaceController::class, 'updateQa'])->name('admin.peace.qa.update');
        Route::delete('/admin/peace/{slug}/qa/{qa}',             [\App\Http\Controllers\AdminPeaceController::class, 'destroyQa'])->name('admin.peace.qa.destroy');
        Route::post  ('/admin/peace/{slug}/scripture',           [\App\Http\Controllers\AdminPeaceController::class, 'addScripture'])->name('admin.peace.scripture.add');
        Route::delete('/admin/peace/{slug}/scripture/{id}',      [\App\Http\Controllers\AdminPeaceController::class, 'destroyScripture'])->name('admin.peace.scripture.destroy');
        Route::post  ('/admin/peace/{slug}/trim',                [\App\Http\Controllers\AdminPeaceController::class, 'trim'])->name('admin.peace.trim');
        Route::post  ("/admin/peace/{slug}/boundaries",        [\App\Http\Controllers\AdminPeaceController::class, "setBoundaries"])->name("admin.peace.boundaries");
        Route::post  ('/admin/peace/{slug}/recompress',          [\App\Http\Controllers\AdminPeaceController::class, 'recompress'])->name('admin.peace.recompress');

        // Peace polls — David-style multiple choice that ties feelings back to scripture
        Route::get   ('/admin/peace/polls',                       [\App\Http\Controllers\AdminPeacePollsController::class, 'index'])->name('admin.peace.polls.index');
        Route::get   ('/admin/peace/polls/create',                [\App\Http\Controllers\AdminPeacePollsController::class, 'create'])->name('admin.peace.polls.create');
        Route::post  ('/admin/peace/polls',                       [\App\Http\Controllers\AdminPeacePollsController::class, 'store'])->name('admin.peace.polls.store');
        Route::get   ('/admin/peace/polls/{poll}/edit',           [\App\Http\Controllers\AdminPeacePollsController::class, 'edit'])->name('admin.peace.polls.edit');
        Route::post  ('/admin/peace/polls/{poll}',                [\App\Http\Controllers\AdminPeacePollsController::class, 'update'])->name('admin.peace.polls.update');
        Route::delete('/admin/peace/polls/{poll}',                [\App\Http\Controllers\AdminPeacePollsController::class, 'destroy'])->name('admin.peace.polls.destroy');

        Route::get   ("/admin/slides",                 [\App\Http\Controllers\AdminSlidesController::class, "index"])->name("admin.slides.index");
        Route::post  ("/admin/slides",                 [\App\Http\Controllers\AdminSlidesController::class, "store"])->name("admin.slides.store");
        Route::patch ("/admin/slides/{slide}",         [\App\Http\Controllers\AdminSlidesController::class, "update"])->name("admin.slides.update");
        Route::delete("/admin/slides/{slide}",         [\App\Http\Controllers\AdminSlidesController::class, "destroy"])->name("admin.slides.destroy");
        // Sermon archive (Peace Notes)
        Route::get   ('/admin/sermons',                 [\App\Http\Controllers\AdminSermonsController::class, 'index'])->name('admin.sermons.index');
        Route::get   ('/admin/sermons/create',          [\App\Http\Controllers\AdminSermonsController::class, 'create'])->name('admin.sermons.create');
        Route::post  ('/admin/sermons',                 [\App\Http\Controllers\AdminSermonsController::class, 'store'])->name('admin.sermons.store');
        Route::get   ('/admin/sermons/{sermon}/edit',   [\App\Http\Controllers\AdminSermonsController::class, 'edit'])->name('admin.sermons.edit');
        Route::patch ('/admin/sermons/{sermon}',        [\App\Http\Controllers\AdminSermonsController::class, 'update'])->name('admin.sermons.update');
        Route::delete('/admin/sermons/{sermon}',        [\App\Http\Controllers\AdminSermonsController::class, 'destroy'])->name('admin.sermons.destroy');
        Route::post  ('/admin/sermons/upload-image',    [\App\Http\Controllers\AdminSermonsController::class, 'uploadImage'])->name('admin.sermons.upload-image');

        // Media library — central pool of uploaded images + audio with picker integration
        Route::get   ('/admin/media',                   [\App\Http\Controllers\AdminMediaController::class, 'index'])->name('admin.media.index');
        Route::post  ('/admin/media',                   [\App\Http\Controllers\AdminMediaController::class, 'store'])->name('admin.media.store');
        Route::delete('/admin/media/{media}',           [\App\Http\Controllers\AdminMediaController::class, 'destroy'])->name('admin.media.destroy');

        // First-party analytics — page_views aggregated dashboard
        Route::get   ('/admin/analytics',               [\App\Http\Controllers\AdminAnalyticsController::class, 'index'])->name('admin.analytics');

        // Proposals — staging area for previewing UX changes before they ship.
        Route::get  ('/proposals/bulletin-week-mode', [\App\Http\Controllers\ProposalsController::class, 'bulletinWeekMode'])->name('proposals.bulletin-week-mode');
        Route::post ('/proposals/bulletin-week-mode/vote', [\App\Http\Controllers\ProposalsController::class, 'voteBulletinWeekMode'])->name('proposals.bulletin-week-mode.vote');
        Route::get   ('/admin/inbox',                   [\App\Http\Controllers\AdminInboxController::class, 'index'])->name('admin.inbox');
    Route::get  ('/admin/messages',                  [\App\Http\Controllers\AdminMessagesController::class, 'index'])->name('admin.messages');
    Route::post ('/admin/messages/prayer/{id}/read', [\App\Http\Controllers\AdminMessagesController::class, 'markPrayerRead'])->name('admin.messages.prayer.read')->whereNumber('id');
    Route::post ('/admin/messages/contact/{id}/read',[\App\Http\Controllers\AdminMessagesController::class, 'markContactRead'])->name('admin.messages.contact.read')->whereNumber('id');
        Route::post ("/admin/messages/prayer/{id}/delete",  [\App\Http\Controllers\AdminMessagesController::class, "deletePrayer"])->name("admin.messages.prayer.delete")->whereNumber("id");
        Route::post ("/admin/messages/contact/{id}/delete", [\App\Http\Controllers\AdminMessagesController::class, "deleteContact"])->name("admin.messages.contact.delete")->whereNumber("id");
        Route::post ("/admin/messages/prayer/{id}/restore", [\App\Http\Controllers\AdminMessagesController::class, "restorePrayer"])->name("admin.messages.prayer.restore")->whereNumber("id");
        Route::post ("/admin/messages/contact/{id}/restore",[\App\Http\Controllers\AdminMessagesController::class, "restoreContact"])->name("admin.messages.contact.restore")->whereNumber("id");
        Route::patch ('/admin/inbox/{ticket}/close',    [\App\Http\Controllers\AdminInboxController::class, 'close'])->name('admin.inbox.close');

        Route::get   ('/admin/lessons',                [\App\Http\Controllers\AdminLessonsController::class, 'index'])->name('admin.lessons');
        Route::post  ('/admin/lessons',                [\App\Http\Controllers\AdminLessonsController::class, 'store'])->name('admin.lessons.store');
        Route::post  ('/admin/lessons/{lesson}/sync',  [\App\Http\Controllers\AdminLessonsController::class, 'sync'])->name('admin.lessons.sync');
        Route::delete('/admin/lessons/{lesson}',       [\App\Http\Controllers\AdminLessonsController::class, 'destroy'])->name('admin.lessons.destroy');
    });

    // Direct line — feedback form + ticket history
    Route::get   ('/feedback', [\App\Http\Controllers\FeedbackController::class, 'index'])->name('feedback.index');
    Route::post  ('/feedback', [\App\Http\Controllers\FeedbackController::class, 'store'])->middleware('throttle:10,1')->name('feedback.store');
    Route::get   ('/feedback/{ticket}/attach/{idx}', [\App\Http\Controllers\FeedbackController::class, 'attachment'])->where('idx', '[0-9]+')->name('feedback.attachment');
    // Admin-only ticket actions: gated at the middleware layer (defense-in-depth — controller also re-checks)
    Route::middleware('role:clerk')->group(function () {
        Route::patch ('/feedback/{ticket}/close',  [\App\Http\Controllers\FeedbackController::class, 'close'])->name('feedback.close');
        Route::patch ('/feedback/{ticket}/reopen', [\App\Http\Controllers\FeedbackController::class, 'reopen'])->name('feedback.reopen');
    });
});

// ── INTERCESSORS (prayer team) ──
Route::prefix('intercessors')->group(function () {
    Route::get   ('/',              [\App\Http\Controllers\IntercessorController::class, 'signIn'])->name('intercessors.signIn');
    // Sign in by a link texted to the phone the church has on file (no public name list, no PIN).
    Route::post  ('/send-link',     [\App\Http\Controllers\IntercessorController::class, 'sendLink'])->middleware('throttle:10,10')->name('intercessors.sendLink');
    Route::get   ('/in/{token}',    [\App\Http\Controllers\IntercessorController::class, 'linkLanding'])->where('token', '[a-f0-9]{48}')->name('intercessors.link');
    Route::post  ('/in/{token}',    [\App\Http\Controllers\IntercessorController::class, 'linkSignIn'])->middleware('throttle:20,10')->where('token', '[a-f0-9]{48}')->name('intercessors.link.signIn');
    Route::post  ('/sign-out',      [\App\Http\Controllers\IntercessorController::class, 'signOut'])->name('intercessors.signOut');

    Route::middleware('intercessor')->group(function () {
        Route::get ('/dashboard',                   [\App\Http\Controllers\IntercessorController::class, 'dashboard'])->name('intercessors.dashboard');
        Route::post('/pray/{prayer}',               [\App\Http\Controllers\IntercessorController::class, 'togglePrayed'])->name('intercessors.togglePrayed');
    });
});

require __DIR__.'/auth.php';

require __DIR__.'/little-light.php';

require __DIR__.'/david-escape.php';

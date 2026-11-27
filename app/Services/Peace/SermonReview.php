<?php

namespace App\Services\Peace;

use App\Models\AppSetting;
use App\Models\PeaceNewsIssue;
use App\Models\PeaceSermon;
use App\Services\Intake\TwilioNotifier;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

/**
 * The sermon review in three steps (2026-11-27):
 *   1. Catch: the scanner processes Saturday's sermon. Nothing goes public.
 *   2. Review: one text to the reviewer with a link to the review page. They approve
 *      there with one tap, or by texting back YES.
 *   3. Publish: approval puts the sermon page live and lines up Peace Notes News
 *      for Sunday 8 AM.
 * Discard moves a sermon to the Trash for 30 days. KC is emailed only when
 * something goes wrong.
 */
class SermonReview
{
    public const WAITING = ['pending_review', 'needs_review', 'short_message_review'];
    public const ESCALATE_TO = 'contact@c-wellpics.com';

    public function __construct(private TwilioNotifier $twilio) {}

    /** The reviewer's mobile, set in Admin → Finding Peace. */
    public static function reviewerPhone(): ?string
    {
        $p = trim((string) AppSetting::get('peace_reviewer_phone', ''));
        return $p !== '' ? $p : null;
    }

    public function ensureToken(PeaceSermon $s): string
    {
        if (! preg_match('/^[a-f0-9]{64}$/', (string) $s->review_token)) {
            $s->review_token = bin2hex(random_bytes(32));
            $s->save();
        }
        return $s->review_token;
    }

    public function link(PeaceSermon $s): string
    {
        return rtrim(config('app.url'), '/') . '/peace/review/' . $this->ensureToken($s);
    }

    /** Step 2: the one text. Returns false when there is no number or the text failed. */
    public function text(PeaceSermon $s, bool $reminder = false): bool
    {
        $to = self::reviewerPhone();
        if (! $to || ! $this->twilio->configured()) {
            $this->escalate($s, 'The sermon review text could not be sent: ' . (! $to ? 'no reviewer phone is set in Admin, Finding Peace.' : 'texting is not set up on the church site.'));
            return false;
        }
        $title = $s->title ?: 'This week\'s sermon';
        $body = $reminder
            ? "Shalom: \"{$title}\" is still waiting for your OK. Review: " . $this->link($s) . ' Reply YES to publish.'
            : "Shalom: \"{$title}\" is ready to review. " . $this->link($s) . ' Reply YES to publish it.';
        $ok = $this->twilio->send($to, $body);
        if ($ok) {
            $s->forceFill($reminder ? ['review_reminded_at' => now()] : ['review_texted_at' => now()])->save();
        }
        return $ok;
    }

    /** Step 3: publish the page and line up the newsletter. */
    public function approve(PeaceSermon $s, string $via): void
    {
        $s->forceFill([
            'processing_status' => 'published',
            'published_at'      => $s->published_at ?: now(),
            'review_deadline'   => null,
            'discarded_at'      => null,
            'approved_via'      => mb_substr($via, 0, 60),
        ])->save();

        $issue = PeaceNewsIssue::where('sermon_id', $s->id)->whereIn('status', ['draft', 'held'])->first();
        if ($issue) {
            $issue->forceFill(['status' => 'approved', 'approved_by' => mb_substr($via, 0, 60), 'approved_at' => now()])->save();
        }

        try {
            app(SearchIndexPinger::class)->pingAll(route('find-peace.show', $s->slug));
        } catch (\Throwable $e) { /* search ping is a nicety */ }
    }

    /** Trash for 30 days; restorable from the review page or the admin. */
    public function discard(PeaceSermon $s): void
    {
        $s->forceFill(['processing_status' => 'soft_discarded', 'discarded_at' => now(), 'published_at' => null])->save();
        PeaceNewsIssue::where('sermon_id', $s->id)->whereIn('status', ['draft', 'approved'])->update(['status' => 'held']);
    }

    public function restore(PeaceSermon $s): void
    {
        $s->forceFill(['processing_status' => 'pending_review', 'discarded_at' => null, 'published_at' => null])->save();
        PeaceNewsIssue::where('sermon_id', $s->id)->where('status', 'held')->update(['status' => 'draft']);
    }

    /** The newest sermon waiting on the reviewer, if any. */
    public static function waiting(): ?PeaceSermon
    {
        return PeaceSermon::whereIn('processing_status', self::WAITING)
            ->whereNull('discarded_at')
            ->whereNotNull('review_texted_at')
            ->orderByDesc('sermon_date')->first();
    }

    /** Tell KC something went wrong. Only for real problems. */
    public function escalate(?PeaceSermon $s, string $what): void
    {
        try {
            $subject = 'Shalom sermon review: needs you' . ($s ? ' (' . $s->title . ')' : '');
            $body = $what . "\n\n" . ($s ? 'Review page: ' . $this->link($s) . "\nAdmin: " . route('admin.peace.edit', $s->slug) . "\n" : '')
                  . "\nThis email only comes when something is wrong.";
            Mail::raw($body, fn ($m) => $m->to(self::ESCALATE_TO)->subject($subject));
        } catch (\Throwable $e) {
            Log::warning('SermonReview escalate failed', ['err' => $e->getMessage()]);
        }
    }
}

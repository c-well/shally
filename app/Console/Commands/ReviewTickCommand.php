<?php

namespace App\Console\Commands;

use App\Models\AppSetting;
use App\Models\PeaceSermon;
use App\Services\Peace\SermonReview;
use Illuminate\Console\Command;
use Illuminate\Support\Carbon;

/**
 * Hourly. Keeps the three-step sermon review moving (2026-11-27):
 *   - Sunday 8 AM: one reminder text if the sermon still waits.
 *   - Sunday 6 PM: email KC if it still waits.
 *   - Sunday 10 AM: email KC if no sermon was caught for Saturday at all.
 *   - Trash: a discarded sermon clears itself after 30 days (kept in the
 *     database as 'trashed', never shown again).
 * Nothing here publishes or takes a page down.
 */
class ReviewTickCommand extends Command
{
    protected $signature = 'peace:review-tick {--dry-run : Report only, do not text, email or change anything}';
    protected $description = 'Hourly: reminder text, KC alerts, and the 30-day Trash for sermon review';

    public function handle(SermonReview $review): int
    {
        $dry = (bool) $this->option('dry-run');
        $now = now('America/New_York');

        foreach (PeaceSermon::whereIn('processing_status', SermonReview::WAITING)->whereNull('discarded_at')->whereNotNull('review_texted_at')->get() as $s) {
            /* A sermon texted late (after its Sunday) gets its reminder a day after the text. */
            $texted = $s->review_texted_at->copy()->timezone('America/New_York');
            $sunday = PeaceNewsDraftCommand::sendSunday($s)->timezone('America/New_York');
            $remindAt = $texted->lt($sunday) ? $sunday : $texted->copy()->addHours(20);
            $escalateAt = $remindAt->copy()->addHours(10);
            if (! $s->review_reminded_at && $now->gte($remindAt)) {
                $this->line("Reminder: {$s->title}");
                if (! $dry) $review->text($s, reminder: true);
            }
            if (! $s->review_escalated_at && $s->review_reminded_at && $now->gte($escalateAt)) {
                $this->line("Escalate: {$s->title}");
                if (! $dry) {
                    $review->escalate($s, "\"{$s->title}\" is still waiting for approval, and the reminder text has gone out. It is not on the site and Peace Notes News has not gone out.");
                    $s->forceFill(['review_escalated_at' => now()])->save();
                }
            }
        }

        if ($now->isSunday() && $now->hour >= 10) {
            $saturday = $now->copy()->subDay()->toDateString();
            $caught = PeaceSermon::whereBetween('sermon_date', [$saturday, $now->toDateString() . ' 23:59:59'])->exists();
            if (! $caught && AppSetting::get('peace_missing_alert_for', '') !== $saturday) {
                $this->line("No sermon caught for {$saturday}");
                if (! $dry) {
                    $review->escalate(null, 'No sermon was caught for Saturday ' . Carbon::parse($saturday)->format('M j') . '. If it was a special program (like Pathfinder Day) you can ignore this. Otherwise the YouTube stream may not have captions yet, or the scanner hit a problem.');
                    AppSetting::set('peace_missing_alert_for', $saturday);
                }
            }
        }

        $old = PeaceSermon::where('processing_status', 'soft_discarded')->where('discarded_at', '<=', now()->subDays(30))->get();
        foreach ($old as $s) {
            $this->line("Trash cleared: {$s->title}");
            if (! $dry) $s->forceFill(['processing_status' => 'trashed', 'published_at' => null])->save();
        }
        return self::SUCCESS;
    }
}

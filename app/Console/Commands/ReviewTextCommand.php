<?php

namespace App\Console\Commands;

use App\Models\PeaceNewsIssue;
use App\Models\PeaceSermon;
use App\Services\Peace\SermonReview;
use Illuminate\Console\Command;

/**
 * Step 2 of the sermon review: text the reviewer once a sermon is ready.
 * Waits until the Peace Notes News draft exists (or 75 minutes have passed)
 * so the review page shows the newsletter too.
 */
class ReviewTextCommand extends Command
{
    protected $signature = 'peace:review-text {--dry-run : Show who would be texted, send nothing}';
    protected $description = 'Text the reviewer a link when a sermon is ready to review';

    public function handle(SermonReview $review): int
    {
        $ready = PeaceSermon::whereIn('processing_status', SermonReview::WAITING)
            ->whereNull('discarded_at')->whereNull('review_texted_at')
            ->where('sermon_date', '>=', now()->subDays(14))
            ->orderBy('sermon_date')->get();

        foreach ($ready as $s) {
            $hasIssue = PeaceNewsIssue::where('sermon_id', $s->id)->exists();
            if (! $hasIssue && $s->updated_at->gt(now()->subMinutes(75))) {
                $this->line("Waiting on the newsletter draft: {$s->title}");
                continue;
            }
            if ($this->option('dry-run')) { $this->line("Would text: {$s->title}"); continue; }
            $this->line(($review->text($s) ? 'Texted: ' : 'Text failed: ') . $s->title);
        }
        return self::SUCCESS;
    }
}

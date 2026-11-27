<?php

namespace App\Http\Controllers;

use App\Models\PeaceNewsIssue;
use App\Models\PeaceSermon;
use App\Models\Intercessor;
use App\Services\Peace\PlainWords;
use App\Services\Peace\SermonReview;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * The review page the text links to, its buttons, and the reply-YES door that
 * Eagle forwards church texts to. The page is reached by its secret link; every
 * change is a POST, so link previews in a text app cannot approve anything.
 */
class SermonReviewController extends Controller
{
    public function page(string $token): View
    {
        $s = $this->find($token);
        $issue = PeaceNewsIssue::where('sermon_id', $s->id)->latest('id')->first();
        return view('peace.review.page', [
            'sermon' => $s,
            'issue'  => $issue,
            'state'  => $this->state($s),
            'token'  => $token,
        ]);
    }

    public function act(Request $request, string $token, SermonReview $review, PlainWords $plain): RedirectResponse
    {
        $s = $this->find($token);
        $back = redirect()->route('peace.review.page', $token);
        switch ($request->input('action')) {
            case 'approve':
                if (in_array($s->processing_status, SermonReview::WAITING, true)) $review->approve($s, 'Review page');
                return $back->with('ok', 'Approved. The sermon page is live.');
            case 'plain':
                return $plain->rewrite($s)
                    ? $back->with('ok', 'Rewritten in plain words. Read it over, then approve. "Put the original back" undoes it.')
                    : $back->with('err', 'The rewrite did not work this time. Nothing was changed. Try again in a minute.');
            case 'undo':
                $plain->undo($s);
                return $back->with('ok', 'The original wording is back.');
            case 'discard':
                $review->discard($s);
                return $back->with('ok', 'Moved to the Trash. You can restore it for 30 days.');
            case 'restore':
                $review->restore($s);
                return $back->with('ok', 'Restored. It is waiting for review again.');
        }
        abort(422);
    }

    /** Eagle forwards church texts here. Handles a YES from the reviewer while a sermon waits. */
    public function sms(Request $request, SermonReview $review): JsonResponse
    {
        $key = (string) config('services.peace.sms_key');
        if ($key === '' || ! hash_equals($key, (string) $request->header('X-Internal-Key'))) {
            return response()->json(['handled' => false], 403);
        }
        $from = Intercessor::normalizePhone((string) $request->input('from'));
        $phone = SermonReview::reviewerPhone();
        $body = (string) $request->input('body');
        if (! $phone || $from !== Intercessor::normalizePhone($phone) || ! preg_match('/^\s*(yes|yep|yeah|approve|approved|ok|okay)\b/i', $body)) {
            return response()->json(['handled' => false]);
        }
        $s = SermonReview::waiting();
        if (! $s) return response()->json(['handled' => false]);

        $review->approve($s, 'Text reply YES');
        $issue = PeaceNewsIssue::where('sermon_id', $s->id)->where('status', 'approved')->first();
        $reply = "Thank you. \"{$s->title}\" is live on the site." . ($issue ? ' Peace Notes News goes out Sunday at 8 AM.' : '');
        return response()->json(['handled' => true, 'reply' => $reply]);
    }

    private function find(string $token): PeaceSermon
    {
        return PeaceSermon::where('review_token', $token)->firstOrFail();
    }

    private function state(PeaceSermon $s): string
    {
        return match (true) {
            in_array($s->processing_status, SermonReview::WAITING, true) => 'waiting',
            $s->processing_status === 'soft_discarded' => 'trash',
            $s->processing_status === 'trashed' => 'gone',
            default => 'live',
        };
    }
}

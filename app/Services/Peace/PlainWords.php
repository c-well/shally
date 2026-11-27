<?php

namespace App\Services\Peace;

use Anthropic\Client;
use App\Models\PeaceNewsIssue;
use App\Models\PeaceSermon;
use Illuminate\Support\Facades\Log;
use Throwable;

/**
 * The "No AI" button on the review page. Rewrites the reader-facing words of a
 * sermon (heart line, summary) and its Peace Notes News issue (questions, how it
 * opens and closes) in a plain, human voice. Quotes from the preacher are never
 * touched. The first rewrite keeps the original so it can be put back.
 */
class PlainWords
{
    private const MODEL = 'claude-opus-5-5';

    public function rewrite(PeaceSermon $s): bool
    {
        $key = config('services.anthropic.key');
        if (! $key) return false;

        $issue = PeaceNewsIssue::where('sermon_id', $s->id)->whereIn('status', ['draft', 'held', 'approved'])->first();
        $input = [
            'heart_line' => (string) $s->heart_line,
            'summary_paragraphs' => array_values((array) $s->summary_paragraphs),
        ];
        if ($issue) {
            $input['questions'] = array_values((array) $issue->questions);
            $input['opening_summary'] = (string) $issue->opening_summary;
            $input['closing_summary'] = (string) $issue->closing_summary;
        }

        try {
            $client = new Client(apiKey: $key);
            $res = $client->messages->create(
                model: self::MODEL,
                maxTokens: 3000,
                system: [['type' => 'text', 'text' => $this->rules()]],
                messages: [['role' => 'user', 'content' => "Sermon: {$s->title}" . ($s->speaker ? " ({$s->speaker})" : '') . "\n\nRewrite these fields. Return only JSON with the same keys:\n" . json_encode($input, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT)]],
            );
            try {
                \App\Models\AnthropicUsageLog::track(['source' => 'peace.plain_words', 'model' => self::MODEL,
                    'input_tokens' => $res->usage->inputTokens ?? 0, 'output_tokens' => $res->usage->outputTokens ?? 0,
                    'request_id' => $res->id ?? null, 'outcome' => 'ok']);
            } catch (Throwable $e) {}

            $text = '';
            foreach ($res->content as $b) { if ($b->type === 'text') { $text = $b->text; break; } }
            $clean = preg_replace('/^```(?:json)?\s*|\s*```$/m', '', trim($text));
            $out = json_decode($clean, true);
            if (! is_array($out) && preg_match('/\{.*\}/s', $clean, $m)) $out = json_decode($m[0], true);
            if (! is_array($out) || empty($out['summary_paragraphs']) || ! is_array($out['summary_paragraphs'])) {
                Log::warning('PlainWords: unusable reply', ['raw' => substr($text, 0, 1500)]);
                return false;
            }
        } catch (Throwable $e) {
            Log::warning('PlainWords failed', ['err' => $e->getMessage()]);
            return false;
        }

        if (! $s->original_copy) {
            $s->original_copy = array_merge($input, ['saved_at' => now()->toIso8601String()]);
        }
        $s->heart_line = trim((string) ($out['heart_line'] ?? $s->heart_line)) ?: $s->heart_line;
        $s->summary_paragraphs = array_values(array_filter(array_map('trim', $out['summary_paragraphs']), 'strlen'));
        $s->save();

        if ($issue) {
            $qs = array_values(array_filter(array_map('trim', (array) ($out['questions'] ?? [])), 'strlen'));
            $issue->forceFill([
                'questions' => count($qs) === count((array) $issue->questions) ? $qs : $issue->questions,
                'opening_summary' => trim((string) ($out['opening_summary'] ?? '')) ?: $issue->opening_summary,
                'closing_summary' => trim((string) ($out['closing_summary'] ?? '')) ?: $issue->closing_summary,
            ])->save();
        }
        return true;
    }

    /** Put back the words from before the first rewrite. */
    public function undo(PeaceSermon $s): bool
    {
        $o = $s->original_copy;
        if (! is_array($o)) return false;
        $s->heart_line = $o['heart_line'] ?? $s->heart_line;
        $s->summary_paragraphs = $o['summary_paragraphs'] ?? $s->summary_paragraphs;
        $s->original_copy = null;
        $s->save();
        if (isset($o['questions'])) {
            PeaceNewsIssue::where('sermon_id', $s->id)->whereIn('status', ['draft', 'held', 'approved'])->update([
                'questions' => json_encode($o['questions'], JSON_UNESCAPED_UNICODE),
                'opening_summary' => $o['opening_summary'] ?? null,
                'closing_summary' => $o['closing_summary'] ?? null,
            ]);
        }
        return true;
    }

    private function rules(): string
    {
        return <<<'TXT'
You edit church writing so it sounds like a thoughtful person from the congregation wrote it, not a machine.
Keep every fact, scripture reference and the meaning of each line. Keep the same number of paragraphs and questions.
Write plainly and warmly. Say "God" plainly. Use short, concrete sentences; vary their length.
Remove these signs of machine writing:
- em dashes (use commas, periods or "and" instead)
- inflated words: delve, tapestry, testament, journey, profound, powerful, transformative, navigate, embrace, unpack, resonate, beacon, realm, vibrant, pivotal
- lists of three for rhythm, "not just X but Y", "it's not about X, it's about Y"
- vague claims ("many believe"), filler ("in today's world", "ultimately", "at its core")
- rhetorical openers ("Have you ever wondered"), exclamation marks, emojis
- summaries that restate what was just said
Questions stay questions a person could answer honestly in a sentence or two.
Return only JSON with exactly the keys you were given. Use straight double quotes for JSON and curly quotes inside text.
TXT;
    }
}

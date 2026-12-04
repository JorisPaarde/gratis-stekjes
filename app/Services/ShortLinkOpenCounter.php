<?php

declare(strict_types=1);

namespace App\Services;

use App\Models\PostLog;
use App\Support\BotUserAgent;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Throwable;

/**
 * Telt hoe vaak een /s/{code}-link door een mens wordt geopend, per post en per dag
 * (Europe/Amsterdam). Bewaart alleen aantallen. Een fout hier mag de redirect nooit breken.
 */
final class ShortLinkOpenCounter
{
    public const TABLE = 'post_link_opens';

    public static function shouldCount(Request $request): bool
    {
        if (! $request->isMethod('GET')) {
            return false;
        }

        // Geen browser stuurt een lege user-agent; dat zijn scripts en monitors.
        if (trim((string) $request->userAgent()) === '') {
            return false;
        }

        if (BotUserAgent::isBot($request)) {
            return false;
        }

        // Link-previews en prefetch zijn geen echte opens.
        $purpose = strtolower((string) $request->headers->get('Purpose', '').' '.(string) $request->headers->get('Sec-Purpose', ''));
        if (str_contains($purpose, 'prefetch') || str_contains($purpose, 'preview')) {
            return false;
        }

        return true;
    }

    public static function record(PostLog $post, Request $request, ?Carbon $now = null): void
    {
        try {
            if (! self::shouldCount($request)) {
                return;
            }

            $dag = ($now ?? Carbon::now('Europe/Amsterdam'))->timezone('Europe/Amsterdam')->toDateString();
            $where = ['post_log_id' => $post->id, 'dag' => $dag];

            if (DB::table(self::TABLE)->where($where)->increment('opens') > 0) {
                return;
            }

            try {
                DB::table(self::TABLE)->insert($where + ['opens' => 1]);
            } catch (Throwable) {
                // Gelijktijdige eerste open van die dag: rij bestaat nu, dus ophogen.
                DB::table(self::TABLE)->where($where)->increment('opens');
            }
        } catch (Throwable $e) {
            Log::warning('short_link_opens: teller mislukt', ['error' => $e->getMessage()]);
        }
    }

    /**
     * @param  iterable<int>  $postIds
     * @return array<int, array{totaal: int, vandaag: int, laatste7: int, dagen: array<string, int>}>
     */
    public static function summary(iterable $postIds, ?Carbon $now = null): array
    {
        $ids = collect($postIds)->map(fn ($id) => (int) $id)->unique()->values()->all();
        if ($ids === []) {
            return [];
        }

        try {
            $today = ($now ?? Carbon::now('Europe/Amsterdam'))->timezone('Europe/Amsterdam')->startOfDay();
            $todayStr = $today->toDateString();
            $weekStart = $today->copy()->subDays(6)->toDateString();

            $out = [];
            $rows = DB::table(self::TABLE)->whereIn('post_log_id', $ids)->orderBy('dag')->get(['post_log_id', 'dag', 'opens']);
            foreach ($rows as $row) {
                $id = (int) $row->post_log_id;
                $dag = substr((string) $row->dag, 0, 10);
                $n = (int) $row->opens;
                $out[$id] ??= ['totaal' => 0, 'vandaag' => 0, 'laatste7' => 0, 'dagen' => []];
                $out[$id]['totaal'] += $n;
                $out[$id]['dagen'][$dag] = $n;
                if ($dag === $todayStr) {
                    $out[$id]['vandaag'] += $n;
                }
                if ($dag >= $weekStart && $dag <= $todayStr) {
                    $out[$id]['laatste7'] += $n;
                }
            }

            return $out;
        } catch (Throwable) {
            return [];
        }
    }
}

<?php

namespace App\Services;

use App\Models\CategoryCounter;
use App\Models\GameAwarenessLog;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Process;
use InvalidArgumentException;
use RuntimeException;

class AwarenessLoggerService
{
    public const STATUS_IN_PROGRESS = 'in_progress';
    public const STATUS_COMPLETED = 'completed';

    /**
     * Buat sesi peserta anonim baru dengan ID berurutan per kategori (M1, D1, S1, dst.)
     * menggunakan database transaction dan row-level locking (lockForUpdate).
     */
    public function startAnonymousSession(string $category, ?string $recentToken = null): GameAwarenessLog
    {
        $normalized = strtolower(trim($category));
        if (! isset(CategoryCounter::PREFIXES[$normalized])) {
            throw new InvalidArgumentException("Kategori tidak valid: {$category}");
        }

        // Lindungi dari double-submit cepat dalam 3 detik dengan kategori yang sama
        if ($recentToken !== null && $recentToken !== '') {
            $recent = GameAwarenessLog::query()
                ->where('session_token', $recentToken)
                ->where('category', $normalized)
                ->where('status', self::STATUS_IN_PROGRESS)
                ->first();

            if ($recent && $recent->created_at && $recent->created_at->gt(now()->subSeconds(3))) {
                return $recent;
            }
        }

        $prefix = CategoryCounter::PREFIXES[$normalized];

        return DB::transaction(function () use ($normalized, $prefix, $recentToken): GameAwarenessLog {
            CategoryCounter::query()->firstOrCreate(
                ['category' => $normalized],
                ['prefix' => $prefix, 'last_number' => 0]
            );

            /** @var CategoryCounter $counter */
            $counter = CategoryCounter::query()
                ->where('category', $normalized)
                ->lockForUpdate()
                ->firstOrFail();

            $nextNumber = $counter->last_number + 1;
            $anonymousId = $prefix . $nextNumber;

            while (GameAwarenessLog::query()->where('anonymous_id', $anonymousId)->exists()) {
                $nextNumber++;
                $anonymousId = $prefix . $nextNumber;
            }

            $counter->last_number = $nextNumber;
            $counter->save();

            $candidateToken = trim((string) $recentToken);
            $sessionToken = ($candidateToken !== '' && strlen($candidateToken) <= 64
                && ! GameAwarenessLog::query()->where('session_token', $candidateToken)->exists())
                ? $candidateToken
                : bin2hex(random_bytes(32));

            return GameAwarenessLog::query()->create([
                'anonymous_id' => $anonymousId,
                'session_token' => $sessionToken,
                'category' => $normalized,
                'status' => self::STATUS_IN_PROGRESS,
                'stage1_score' => 0,
                'stage2_score' => 0,
                'stage3_score' => 0,
                'stage4_score' => 0,
                'total_score' => 0,
                'average_score' => 0,
                'completed_stages' => 0,
                'is_aware' => false,
                'awareness_category' => 'Belum Selesai',
                'awareness_level' => 'Menunggu Skor Stage',
                'stage_details' => null,
                'completed_at' => null,
            ]);
        }, 5);
    }

    public function findBySessionToken(?string $sessionToken): ?GameAwarenessLog
    {
        $token = trim((string) $sessionToken);
        if ($token === '') {
            return null;
        }

        return GameAwarenessLog::query()
            ->where('session_token', $token)
            ->first();
    }

    public function logParticipant(array $participant, ?string $sessionToken = null): array
    {
        $category = (string) ($participant['category'] ?? 'mahasiswa');
        $existing = $this->findBySessionToken($sessionToken);
        if (! $existing) {
            $existing = $this->startAnonymousSession($category, $sessionToken);
        }

        return [
            'ok' => true,
            'log_id' => $existing->id,
            'anonymous_id' => $existing->anonymous_id,
            'session_token' => $existing->session_token,
            'category' => $existing->category,
            'status' => $existing->status,
        ];
    }

    public function logScores(
        array $participant,
        string $sessionToken,
        ?int $logId,
        array $scores,
        array $done = [],
        bool $isFinal = false,
        array $reviews = []
    ): array {
        $category = strtolower(trim((string) ($participant['category'] ?? 'mahasiswa')));
        if (! isset(CategoryCounter::PREFIXES[$category])) {
            $category = 'mahasiswa';
        }

        return DB::transaction(function () use ($category, $sessionToken, $logId, $scores, $done, $isFinal, $reviews): array {
            $record = null;
            if ($sessionToken !== '') {
                $record = GameAwarenessLog::query()
                    ->where('session_token', $sessionToken)
                    ->lockForUpdate()
                    ->first();
            }
            if (! $record && $logId) {
                $record = GameAwarenessLog::query()
                    ->where('id', $logId)
                    ->lockForUpdate()
                    ->first();
            }
            if (! $record) {
                $record = $this->startAnonymousSession($category);
                $record = GameAwarenessLog::query()
                    ->where('id', $record->id)
                    ->lockForUpdate()
                    ->firstOrFail();
            }

            $existingDetails = is_array($record->stage_details) ? $record->stage_details : [];
            $existingStages = isset($existingDetails['stages']) && is_array($existingDetails['stages'])
                ? $existingDetails['stages']
                : [];

            $mergedScores = [];
            $mergedDone = [];
            foreach ([1, 2, 3, 4] as $s) {
                $key = (string) $s;
                $incomingScore = $scores[$key] ?? $scores[$s] ?? null;
                $mergedScores[$key] = $incomingScore !== null
                    ? (int) round((float) $incomingScore)
                    : (int) $record->{"stage{$s}_score"};

                $incomingDone = $done[$key] ?? $done[$s] ?? null;
                if ($incomingDone !== null) {
                    $mergedDone[$key] = (bool) $incomingDone;
                } elseif (isset($existingStages[$key]['done'])) {
                    $mergedDone[$key] = (bool) $existingStages[$key]['done'];
                }
            }

            $eval = $this->runPython(['--mode', 'evaluate'], [
                'scores' => empty($mergedScores) ? (object) [] : $mergedScores,
                'done' => empty($mergedDone) ? (object) [] : $mergedDone,
                'reviews' => empty($reviews) ? (object) [] : $reviews,
                'is_final' => $isFinal,
            ]);

            $isCompleted = $isFinal || (($eval['completed_stages'] ?? 0) >= 4);

            $attributes = [
                'stage1_score' => $eval['stage1_score'] ?? 0,
                'stage2_score' => $eval['stage2_score'] ?? 0,
                'stage3_score' => $eval['stage3_score'] ?? 0,
                'stage4_score' => $eval['stage4_score'] ?? 0,
                'total_score' => $eval['total_score'] ?? 0,
                'average_score' => $eval['average_score'] ?? 0,
                'completed_stages' => $eval['completed_stages'] ?? 0,
                'is_aware' => (bool) ($eval['is_aware'] ?? false),
                'awareness_category' => $eval['awareness_category'] ?? 'Belum Selesai',
                'awareness_level' => $eval['awareness_level'] ?? null,
                'stage_details' => $eval['stage_details'] ?? null,
                'status' => $isCompleted ? self::STATUS_COMPLETED : self::STATUS_IN_PROGRESS,
            ];

            if ($isCompleted && ! $record->completed_at) {
                $attributes['completed_at'] = now();
            }

            $record->update($attributes);

            return array_merge($eval, [
                'ok' => true,
                'log_id' => $record->id,
                'anonymous_id' => $record->anonymous_id,
                'session_token' => $record->session_token,
                'category' => $record->category,
                'status' => $record->status,
            ]);
        }, 5);
    }

    public function listLogs(int $limit = 50): array
    {
        $safeLimit = max(1, min(200, $limit));

        $logs = GameAwarenessLog::query()
            ->latest('id')
            ->limit($safeLimit)
            ->get([
                'id',
                'anonymous_id',
                'category',
                'status',
                'stage1_score',
                'stage2_score',
                'stage3_score',
                'stage4_score',
                'total_score',
                'average_score',
                'completed_stages',
                'is_aware',
                'awareness_category',
                'awareness_level',
                'stage_details',
                'completed_at',
                'created_at',
                'updated_at',
            ])
            ->map(fn (GameAwarenessLog $row) => $row->toArray())
            ->all();

        return [
            'ok' => true,
            'summary' => [
                'total' => GameAwarenessLog::count(),
                'in_progress_count' => GameAwarenessLog::where('status', self::STATUS_IN_PROGRESS)->count(),
                'completed_count' => GameAwarenessLog::where('status', self::STATUS_COMPLETED)->count(),
                'aware_count' => GameAwarenessLog::where('awareness_category', 'Aware')->count(),
                'not_aware_count' => GameAwarenessLog::where('awareness_category', 'Tidak Aware')->count(),
                'pending_count' => GameAwarenessLog::where('awareness_category', 'Belum Selesai')->count(),
            ],
            'logs' => $logs,
        ];
    }

    private function runPython(array $args, ?array $payload = null): array
    {
        $binary = (string) config('services.python.binary', 'python');
        $script = (string) config('services.python.script', base_path('python/awareness_logger.py'));

        if (! is_file($script)) {
            throw new RuntimeException("Python awareness script not found at: {$script}");
        }

        $command = array_merge([$binary, $script], $args);
        $pending = Process::timeout(15)->env([
            'SystemRoot' => getenv('SystemRoot') ?: 'C:\\Windows',
            'PYTHONHASHSEED' => '0',
        ]);
        if ($payload !== null) {
            $command[] = '--stdin';
            $json = json_encode($payload, JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR);
            $pending = $pending->input($json);
        }

        $result = $pending->run($command);

        if (! $result->successful()) {
            $err = trim($result->errorOutput() ?: $result->output());
            throw new RuntimeException("Python awareness_logger.py failed (exit {$result->exitCode()}): {$err}");
        }

        $decoded = json_decode(trim($result->output()), true);
        if (! is_array($decoded) || empty($decoded['ok'])) {
            throw new RuntimeException('Invalid JSON returned by Python awareness_logger.py: ' . $result->output());
        }

        return $decoded;
    }
}

<?php

namespace App\Services;

use App\Models\GameAwarenessLog;
use Illuminate\Support\Facades\Process;
use RuntimeException;

class AwarenessLoggerService
{
    public function logParticipant(array $participant, string $sessionToken): array
    {
        return $this->saveViaPython([
            'session_token' => $sessionToken,
            'category' => $participant['category'] ?? 'mahasiswa',
            'name' => $participant['name'] ?? '',
            'jurusan' => $participant['jurusan'] ?? null,
            'program_studi' => $participant['program_studi'] ?? null,
            'scores' => (object) [],
            'done' => (object) [],
            'is_final' => false,
        ]);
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
        return $this->saveViaPython([
            'log_id' => $logId,
            'session_token' => $sessionToken,
            'category' => $participant['category'] ?? 'mahasiswa',
            'name' => $participant['name'] ?? '',
            'jurusan' => $participant['jurusan'] ?? null,
            'program_studi' => $participant['program_studi'] ?? null,
            'scores' => empty($scores) ? (object) [] : $scores,
            'done' => empty($done) ? (object) [] : $done,
            'reviews' => empty($reviews) ? (object) [] : $reviews,
            'is_final' => $isFinal,
        ]);
    }

    public function listLogs(int $limit = 50): array
    {
        $safeLimit = max(1, min(200, $limit));
        $dbPath = $this->sqliteDbPath();

        if ($dbPath !== null) {
            return $this->runPython([
                '--mode', 'list',
                '--db', $dbPath,
                '--limit', (string) $safeLimit,
            ]);
        }

        $logs = GameAwarenessLog::query()
            ->latest('id')
            ->limit($safeLimit)
            ->get()
            ->map(fn (GameAwarenessLog $row) => $row->toArray())
            ->all();

        return [
            'ok' => true,
            'summary' => [
                'total' => GameAwarenessLog::count(),
                'aware_count' => GameAwarenessLog::where('awareness_category', 'Aware')->count(),
                'not_aware_count' => GameAwarenessLog::where('awareness_category', 'Tidak Aware')->count(),
                'pending_count' => GameAwarenessLog::where('awareness_category', 'Belum Selesai')->count(),
            ],
            'logs' => $logs,
        ];
    }

    private function saveViaPython(array $payload): array
    {
        $dbPath = $this->sqliteDbPath();

        if ($dbPath !== null) {
            return $this->runPython([
                '--mode', 'save',
                '--db', $dbPath,
            ], $payload);
        }

        $eval = $this->runPython(['--mode', 'evaluate'], $payload);

        $attributes = [
            'session_token' => $payload['session_token'] ?? null,
            'category' => $payload['category'] ?? 'mahasiswa',
            'name' => $payload['name'] ?? '',
            'jurusan' => $payload['jurusan'] ?? null,
            'program_studi' => $payload['program_studi'] ?? null,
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
        ];

        $isFinal = (bool) ($payload['is_final'] ?? false);
        if ($isFinal || ($attributes['completed_stages'] >= 4)) {
            $attributes['completed_at'] = now();
        }

        $record = ! empty($payload['log_id'])
            ? GameAwarenessLog::find($payload['log_id'])
            : null;

        if ($record) {
            $record->update($attributes);
        } else {
            $record = GameAwarenessLog::updateOrCreate(
                ['session_token' => $attributes['session_token']],
                $attributes
            );
        }

        return array_merge($eval, [
            'ok' => true,
            'log_id' => $record->id,
            'session_token' => $record->session_token,
            'category' => $record->category,
            'name' => $record->name,
            'jurusan' => $record->jurusan,
            'program_studi' => $record->program_studi,
        ]);
    }

    private function sqliteDbPath(): ?string
    {
        if (config('database.default') !== 'sqlite') {
            return null;
        }

        $dbPath = (string) config('database.connections.sqlite.database');
        if ($dbPath === '' || $dbPath === ':memory:') {
            return null;
        }

        return $dbPath;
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

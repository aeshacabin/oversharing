<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations without dropping existing table or data.
     */
    public function up(): void
    {
        if (! Schema::hasTable('game_awareness_logs')) {
            return;
        }

        Schema::table('game_awareness_logs', function (Blueprint $table) {
            if (! Schema::hasColumn('game_awareness_logs', 'anonymous_id')) {
                $table->string('anonymous_id', 20)->nullable()->after('id');
            }

            if (! Schema::hasColumn('game_awareness_logs', 'status')) {
                $table->enum('status', ['in_progress', 'completed'])
                    ->default('in_progress')
                    ->index()
                    ->after('category');
            }

            if (Schema::hasColumn('game_awareness_logs', 'name')) {
                $table->string('name', 150)->nullable()->change();
            }
        });

        // Backfill legacy rows safely before applying NOT NULL + UNIQUE on anonymous_id
        $prefixes = [
            'mahasiswa' => 'M',
            'dosen' => 'D',
            'staf' => 'S',
        ];

        $counters = [
            'mahasiswa' => 0,
            'dosen' => 0,
            'staf' => 0,
        ];

        if (Schema::hasTable('category_counters')) {
            foreach (DB::table('category_counters')->get() as $cRow) {
                $counters[$cRow->category] = (int) $cRow->last_number;
            }
        }

        $usedIds = [];
        $usedTokens = [];
        $rows = DB::table('game_awareness_logs')->orderBy('id')->get();

        foreach ($rows as $row) {
            if (! empty($row->anonymous_id)) {
                $usedIds[$row->anonymous_id] = true;
                $cat = strtolower((string) $row->category);
                if (isset($prefixes[$cat]) && preg_match('/^' . preg_quote($prefixes[$cat], '/') . '(\d+)$/', (string) $row->anonymous_id, $m)) {
                    $counters[$cat] = max($counters[$cat], (int) $m[1]);
                }
            }
        }

        foreach ($rows as $row) {
            $updates = [];
            $cat = strtolower((string) $row->category);
            if (! isset($prefixes[$cat])) {
                $cat = 'mahasiswa';
            }

            if (empty($row->anonymous_id)) {
                do {
                    $counters[$cat]++;
                    $candidate = $prefixes[$cat] . $counters[$cat];
                } while (isset($usedIds[$candidate]));

                $usedIds[$candidate] = true;
                $updates['anonymous_id'] = $candidate;
            }

            $token = trim((string) ($row->session_token ?? ''));
            if ($token === '' || isset($usedTokens[$token])) {
                $token = bin2hex(random_bytes(32));
                $updates['session_token'] = $token;
            }
            $usedTokens[$token] = true;

            $isCompleted = $row->completed_at !== null || (int) $row->completed_stages >= 4;
            $expectedStatus = $isCompleted ? 'completed' : 'in_progress';
            if (($row->status ?? null) !== $expectedStatus) {
                $updates['status'] = $expectedStatus;
            }

            if (! empty($updates)) {
                DB::table('game_awareness_logs')
                    ->where('id', $row->id)
                    ->update($updates);
            }
        }

        if (Schema::hasTable('category_counters')) {
            $now = now();
            foreach ($counters as $cat => $lastNum) {
                DB::table('category_counters')
                    ->where('category', $cat)
                    ->update([
                        'last_number' => $lastNum,
                        'updated_at' => $now,
                    ]);
            }
        }

        Schema::table('game_awareness_logs', function (Blueprint $table) {
            $table->string('anonymous_id', 20)->nullable(false)->change();

            if (! Schema::hasIndex('game_awareness_logs', 'game_awareness_logs_anonymous_id_unique')) {
                $table->unique('anonymous_id', 'game_awareness_logs_anonymous_id_unique');
            }

            if (! Schema::hasIndex('game_awareness_logs', 'game_awareness_logs_session_token_unique')) {
                $table->unique('session_token', 'game_awareness_logs_session_token_unique');
            }
        });
    }

    /**
     * Reverse the migrations cleanly without deleting core table data.
     */
    public function down(): void
    {
        if (! Schema::hasTable('game_awareness_logs')) {
            return;
        }

        Schema::table('game_awareness_logs', function (Blueprint $table) {
            if (Schema::hasIndex('game_awareness_logs', 'game_awareness_logs_anonymous_id_unique')) {
                $table->dropUnique('game_awareness_logs_anonymous_id_unique');
            }
            if (Schema::hasIndex('game_awareness_logs', 'game_awareness_logs_session_token_unique')) {
                $table->dropUnique('game_awareness_logs_session_token_unique');
            }
            if (Schema::hasColumn('game_awareness_logs', 'status')) {
                $table->dropColumn('status');
            }
            if (Schema::hasColumn('game_awareness_logs', 'anonymous_id')) {
                $table->dropColumn('anonymous_id');
            }
        });
    }
};

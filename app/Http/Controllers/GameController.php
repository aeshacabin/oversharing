<?php

namespace App\Http\Controllers;

use App\Services\AwarenessLoggerService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class GameController extends Controller
{
    private const CATEGORIES = [
        'mahasiswa' => 'Mahasiswa',
        'dosen' => 'Dosen',
        'staf' => 'Staf',
    ];

    public function categories(Request $request)
    {
        $request->session()->forget(['participant', 'game_log_id', 'game_log_token']);

        return view('onboarding.categories', [
            'categories' => self::CATEGORIES,
        ]);
    }

    public function identityForm(string $category)
    {
        abort_unless(array_key_exists($category, self::CATEGORIES), 404);

        return view('onboarding.identity', [
            'category' => $category,
            'categoryLabel' => self::CATEGORIES[$category],
        ]);
    }

    public function storeIdentity(Request $request, AwarenessLoggerService $awarenessLogger)
    {
        $validated = $request->validate([
            'category' => ['required', Rule::in(array_keys(self::CATEGORIES))],
            'name' => ['required', 'string', 'max:150'],
            'jurusan' => ['required_if:category,mahasiswa', 'nullable', 'string', 'max:150'],
            'program_studi' => ['required_if:category,mahasiswa', 'nullable', 'string', 'max:150'],
        ]);

        $participant = [
            'category' => $validated['category'],
            'name' => $validated['name'],
        ];

        if ($validated['category'] === 'mahasiswa') {
            $participant['jurusan'] = $validated['jurusan'];
            $participant['program_studi'] = $validated['program_studi'];
        }

        $sessionToken = Str::uuid()->toString();
        $request->session()->put('participant', $participant);
        $request->session()->put('game_log_token', $sessionToken);
        $request->session()->forget('game_log_id');

        try {
            $logged = $awarenessLogger->logParticipant($participant, $sessionToken);
            if (! empty($logged['log_id'])) {
                $request->session()->put('game_log_id', (int) $logged['log_id']);
            }
        } catch (\Throwable $e) {
            Log::warning('Gagal mencatat identitas awal ke log Python: ' . $e->getMessage());
        }

        return redirect()->route('welcome')->with('start_story', true);
    }

    public function show(Request $request, int $stage)
    {
        if (! $this->hasParticipant($request)) {
            return redirect()->route('onboarding.category');
        }

        if ($stage < 1 || $stage > 4) {
            return redirect()->route('stage.show', ['stage' => 1]);
        }

        return view("stages.stage{$stage}", [
            'currentStage' => $stage,
            'totalStages' => 4,
        ]);
    }

    public function showStage4Coba(Request $request)
    {
        if (! $this->hasParticipant($request)) {
            return redirect()->route('onboarding.category');
        }

        return view('stages.stage4coba', [
            'currentStage' => 4,
            'totalStages' => 4,
        ]);
    }

    public function result(Request $request)
    {
        if (! $this->hasParticipant($request)) {
            return redirect()->route('onboarding.category');
        }

        return view('stages.result', [
            'currentStage' => 4,
            'totalStages' => 4,
        ]);
    }

    public function storeStageLog(Request $request, AwarenessLoggerService $awarenessLogger)
    {
        if (! $this->hasParticipant($request)) {
            return response()->json([
                'ok' => false,
                'message' => 'Identitas peserta belum diisi.',
            ], 401);
        }

        $validated = $request->validate([
            'scores' => ['required', 'array'],
            'scores.*' => ['nullable', 'numeric', 'min:0', 'max:100'],
            'done' => ['nullable', 'array'],
            'reviews' => ['nullable', 'array'],
            'is_final' => ['nullable', 'boolean'],
        ]);

        $participant = $request->session()->get('participant');
        $sessionToken = (string) ($request->session()->get('game_log_token') ?: Str::uuid()->toString());
        $request->session()->put('game_log_token', $sessionToken);
        $logId = $request->session()->get('game_log_id');

        $result = $awarenessLogger->logScores(
            participant: $participant,
            sessionToken: $sessionToken,
            logId: $logId ? (int) $logId : null,
            scores: $validated['scores'],
            done: $validated['done'] ?? [],
            isFinal: (bool) ($validated['is_final'] ?? false),
            reviews: $validated['reviews'] ?? []
        );

        if (! empty($result['log_id'])) {
            $request->session()->put('game_log_id', (int) $result['log_id']);
        }

        return response()->json($result);
    }

    public function logs(Request $request, AwarenessLoggerService $awarenessLogger)
    {
        $limit = max(1, min(200, (int) $request->query('limit', 50)));

        return response()->json($awarenessLogger->listLogs($limit));
    }

    private function hasParticipant(Request $request): bool
    {
        $participant = $request->session()->get('participant');

        return is_array($participant)
            && in_array($participant['category'] ?? null, array_keys(self::CATEGORIES), true)
            && filled($participant['name'] ?? null);
    }
}

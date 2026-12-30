<?php

namespace App\Http\Controllers;

use App\Services\AwarenessLoggerService;
use Illuminate\Http\Request;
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
        $request->session()->forget(['participant', 'game_log_id', 'game_log_token', 'temp_scores']);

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

    public function storeIdentity(Request $request)
    {
        $validated = $request->validate([
            'category' => ['required', Rule::in(array_keys(self::CATEGORIES))],
        ]);

        $request->session()->put('participant', [
            'category' => $validated['category'],
        ]);
        $request->session()->forget(['game_log_id', 'game_log_token', 'temp_scores']);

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

        $existingTemp = $request->session()->get('temp_scores', []);
        $tempScores = [
            'scores' => array_replace(
                is_array($existingTemp['scores'] ?? null) ? $existingTemp['scores'] : [],
                $validated['scores']
            ),
            'done' => array_replace(
                is_array($existingTemp['done'] ?? null) ? $existingTemp['done'] : [],
                $validated['done'] ?? []
            ),
            'reviews' => array_replace(
                is_array($existingTemp['reviews'] ?? null) ? $existingTemp['reviews'] : [],
                $validated['reviews'] ?? []
            ),
        ];

        $request->session()->put('temp_scores', $tempScores);

        $isFinal = (bool) ($validated['is_final'] ?? false);
        if (! $isFinal) {
            return response()->json([
                'ok' => true,
                'saved_to_db' => false,
            ]);
        }

        $participant = $request->session()->get('participant');
        $sessionToken = (string) ($request->session()->get('game_log_token') ?: '');
        $logId = $request->session()->get('game_log_id');

        if ($sessionToken === '' || ! $logId) {
            $sessionToken = Str::uuid()->toString();
            $logged = $awarenessLogger->logParticipant($participant, $sessionToken);
            $sessionToken = (string) ($logged['session_token'] ?? $sessionToken);
            $logId = ! empty($logged['log_id']) ? (int) $logged['log_id'] : null;

            if (! empty($logged['anonymous_id'])) {
                $participant['anonymous_id'] = $logged['anonymous_id'];
            }
            $request->session()->put('game_log_token', $sessionToken);
            if ($logId !== null) {
                $request->session()->put('game_log_id', $logId);
            }
            $request->session()->put('participant', $participant);
        }

        $result = $awarenessLogger->logScores(
            participant: $participant,
            sessionToken: $sessionToken,
            logId: $logId ? (int) $logId : null,
            scores: $tempScores['scores'],
            done: $tempScores['done'],
            isFinal: true,
            reviews: $tempScores['reviews']
        );

        if (! empty($result['log_id'])) {
            $request->session()->put('game_log_id', (int) $result['log_id']);
        }
        if (! empty($result['anonymous_id'])) {
            $participant['anonymous_id'] = $result['anonymous_id'];
            $request->session()->put('participant', $participant);
        }

        $request->session()->forget('temp_scores');

        return response()->json(array_merge($result, [
            'saved_to_db' => true,
        ]));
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
            && in_array($participant['category'] ?? null, array_keys(self::CATEGORIES), true);
    }
}

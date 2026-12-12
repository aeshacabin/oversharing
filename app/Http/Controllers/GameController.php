<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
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
        $request->session()->forget('participant');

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

        $request->session()->put('participant', $participant);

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

    private function hasParticipant(Request $request): bool
    {
        $participant = $request->session()->get('participant');

        return is_array($participant)
            && in_array($participant['category'] ?? null, array_keys(self::CATEGORIES), true)
            && filled($participant['name'] ?? null);
    }
}

<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class GameController extends Controller
{
    public function show(int $stage)
    {
        if ($stage < 1 || $stage > 4) {
            return redirect()->route('stage.show', ['stage' => 1]);
        }

        return view("stages.stage{$stage}", [
            'currentStage' => $stage,
            'totalStages' => 4,
        ]);
    }

    public function result()
    {
        return view('stages.result', [
            'currentStage' => 4,
            'totalStages' => 4,
        ]);
    }
}

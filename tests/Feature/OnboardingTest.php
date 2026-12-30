<?php

namespace Tests\Feature;

use App\Models\CategoryCounter;
use App\Models\GameAwarenessLog;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class OnboardingTest extends TestCase
{
    use RefreshDatabase;

    public function test_starting_onboarding_shows_the_three_categories(): void
    {
        $this->get(route('onboarding.category'))
            ->assertOk()
            ->assertSee('Mahasiswa')
            ->assertSee('Dosen')
            ->assertSee('Staf')
            ->assertDontSee('name="jurusan"', false)
            ->assertDontSee('name="program_studi"', false);
    }

    public function test_store_identity_only_stores_category_in_session_without_writing_database(): void
    {
        $this->post(route('onboarding.store'), ['category' => 'mahasiswa'])
            ->assertRedirect(route('welcome'))
            ->assertSessionHas('participant', ['category' => 'mahasiswa'])
            ->assertSessionHas('start_story', true)
            ->assertSessionMissing('game_log_id')
            ->assertSessionMissing('game_log_token')
            ->assertSessionMissing('temp_scores');

        $this->assertSame(0, GameAwarenessLog::count());
    }

    public function test_non_final_stage_log_saves_to_temp_scores_without_writing_database(): void
    {
        $this->withSession(['participant' => ['category' => 'mahasiswa']])
            ->postJson(route('game.log.score'), [
                'scores' => [1 => 85],
                'done' => [1 => true],
                'is_final' => false,
            ])
            ->assertOk()
            ->assertExactJson([
                'ok' => true,
                'saved_to_db' => false,
            ])
            ->assertSessionHas('temp_scores.scores.1', 85);

        $this->assertSame(0, GameAwarenessLog::count());
    }

    public function test_final_stage_log_generates_anonymous_id_persists_to_db_and_clears_temp_scores(): void
    {
        $this->withSession(['participant' => ['category' => 'mahasiswa']])
            ->postJson(route('game.log.score'), [
                'scores' => [1 => 80, 2 => 90, 3 => 75],
                'done' => [1 => true, 2 => true, 3 => true],
                'is_final' => false,
            ])
            ->assertOk();

        $this->assertSame(0, GameAwarenessLog::count());

        $this->postJson(route('game.log.score'), [
            'scores' => [1 => 80, 2 => 90, 3 => 75, 4 => 100],
            'done' => [1 => true, 2 => true, 3 => true, 4 => true],
            'is_final' => true,
        ])
            ->assertOk()
            ->assertJsonPath('saved_to_db', true)
            ->assertJsonPath('anonymous_id', 'M1')
            ->assertJsonPath('status', 'completed')
            ->assertJsonPath('total_score', 345)
            ->assertSessionMissing('temp_scores')
            ->assertSessionHas('participant.anonymous_id', 'M1');

        $log = GameAwarenessLog::firstOrFail();
        $this->assertSame('M1', $log->anonymous_id);
        $this->assertSame('completed', $log->status);
        $this->assertNotEmpty($log->session_token);
        $this->assertSame(1, CategoryCounter::where('category', 'mahasiswa')->value('last_number'));
    }

    public function test_invalid_category_is_rejected(): void
    {
        $this->from(route('onboarding.category'))
            ->post(route('onboarding.store'), [
                'category' => 'tamu',
            ])
            ->assertRedirect(route('onboarding.category'))
            ->assertSessionHasErrors('category');
    }

    public function test_stage_and_result_require_an_onboarding_category(): void
    {
        $this->get(route('stage.show', 1))
            ->assertRedirect(route('onboarding.category'));

        $this->get(route('game.result'))
            ->assertRedirect(route('onboarding.category'));
    }

    public function test_completed_onboarding_can_access_the_game(): void
    {
        $this->withSession([
            'participant' => [
                'category' => 'dosen',
            ],
        ])->get(route('stage.show', 1))->assertOk();

        $this->withSession([
            'participant' => [
                'category' => 'staf',
            ],
        ])->get(route('game.result'))->assertOk();
    }
}

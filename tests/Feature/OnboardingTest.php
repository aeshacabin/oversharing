<?php

namespace Tests\Feature;

use Tests\TestCase;

class OnboardingTest extends TestCase
{
    public function test_starting_onboarding_shows_the_three_categories(): void
    {
        $this->get(route('onboarding.category'))
            ->assertOk()
            ->assertSee('Mahasiswa')
            ->assertSee('Dosen')
            ->assertSee('Staf');
    }

    public function test_student_identity_requires_department_and_program(): void
    {
        $this->from(route('onboarding.form', 'mahasiswa'))
            ->post(route('onboarding.store'), [
                'category' => 'mahasiswa',
                'name' => 'Ayu Contoh',
            ])
            ->assertRedirect(route('onboarding.form', 'mahasiswa'))
            ->assertSessionHasErrors(['jurusan', 'program_studi']);
    }

    public function test_student_identity_is_saved_in_session_and_starts_story(): void
    {
        $this->post(route('onboarding.store'), [
            'category' => 'mahasiswa',
            'name' => 'Ayu Contoh',
            'jurusan' => 'Teknik',
            'program_studi' => 'Informatika',
        ])
            ->assertRedirect(route('welcome'))
            ->assertSessionHas('participant', [
                'category' => 'mahasiswa',
                'name' => 'Ayu Contoh',
                'jurusan' => 'Teknik',
                'program_studi' => 'Informatika',
            ])
            ->assertSessionHas('start_story', true);
    }

    public function test_lecturer_and_staff_only_need_a_name(): void
    {
        foreach (['dosen', 'staf'] as $category) {
            $this->post(route('onboarding.store'), [
                'category' => $category,
                'name' => 'Nama Pengunjung',
            ])
                ->assertRedirect(route('welcome'))
                ->assertSessionHas('participant', [
                    'category' => $category,
                    'name' => 'Nama Pengunjung',
                ]);
        }
    }

    public function test_invalid_category_is_rejected(): void
    {
        $this->from(route('onboarding.category'))
            ->post(route('onboarding.store'), [
                'category' => 'tamu',
                'name' => 'Nama Pengunjung',
            ])
            ->assertRedirect(route('onboarding.category'))
            ->assertSessionHasErrors('category');
    }

    public function test_stage_and_result_require_an_onboarding_identity(): void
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
                'name' => 'Dosen Contoh',
            ],
        ])->get(route('stage.show', 1))->assertOk();

        $this->withSession([
            'participant' => [
                'category' => 'staf',
                'name' => 'Staf Contoh',
            ],
        ])->get(route('game.result'))->assertOk();
    }
}
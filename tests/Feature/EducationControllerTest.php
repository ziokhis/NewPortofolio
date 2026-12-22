<?php

namespace Tests\Feature;

use App\Models\Education;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class EducationControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_education_changes_require_a_verified_pin(): void
    {
        $education = Education::query()->firstOrFail();
        $response = $this->delete(route('owner.education.destroy', $education));

        $response->assertRedirect(route('owner'))
            ->assertSessionHas('pin_required', true);
        $this->assertModelExists($education);
    }

    public function test_owner_can_add_update_and_delete_education_with_a_verified_pin(): void
    {
        $createResponse = $this->withSession(['owner_pin_verified' => true])
            ->post(route('owner.education.store'), [
                'institution' => 'Example University',
                'program' => 'Computer Science',
                'period' => '2024–2028',
            ]);

        $createResponse->assertRedirect(route('owner'));
        $this->assertDatabaseHas('education', [
            'institution' => 'Example University',
            'program' => 'Computer Science',
            'period' => '2024–2028',
            'sort_order' => 2,
        ]);

        $education = Education::query()->where('institution', 'Example University')->firstOrFail();
        $updateResponse = $this->withSession(['owner_pin_verified' => true])
            ->put(route('owner.education.update', $education), [
                'education' => [
                    $education->id => [
                        'institution' => 'Updated University',
                        'program' => 'Software Engineering',
                        'period' => '2024–2029',
                    ],
                ],
            ]);

        $updateResponse->assertRedirect(route('owner'));
        $this->assertDatabaseHas('education', [
            'id' => $education->id,
            'institution' => 'Updated University',
            'program' => 'Software Engineering',
            'period' => '2024–2029',
        ]);

        $deleteResponse = $this->withSession(['owner_pin_verified' => true])
            ->delete(route('owner.education.destroy', $education));

        $deleteResponse->assertRedirect(route('owner'));
        $this->assertDatabaseMissing('education', ['id' => $education->id]);
    }

    public function test_invalid_education_update_preserves_saved_data(): void
    {
        $education = Education::query()->firstOrFail();
        $response = $this->withSession(['owner_pin_verified' => true])
            ->put(route('owner.education.update', $education), [
                'education' => [
                    $education->id => [
                        'institution' => '',
                        'program' => 'Updated program',
                        'period' => '2024–2028',
                    ],
                ],
            ]);

        $response->assertSessionHasErrors('education.'.$education->id.'.institution');
        $this->assertDatabaseHas('education', [
            'id' => $education->id,
            'institution' => $education->institution,
            'program' => $education->program,
        ]);
    }
}

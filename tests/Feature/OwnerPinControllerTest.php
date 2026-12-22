<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class OwnerPinControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_first_owner_pin_can_be_set_from_localhost(): void
    {
        $response = $this->postJson(route('owner.pin.setup'), [
            'pin' => '2468',
            'pin_confirmation' => '2468',
        ]);

        $response->assertOk()
            ->assertJsonPath('pin_verified', true)
            ->assertSessionHas('owner_pin_verified', true);

        $pinHash = DB::table('owner_pin_settings')->where('id', 1)->value('pin_hash');

        $this->assertTrue(Hash::check('2468', $pinHash));
    }

    public function test_first_owner_pin_cannot_be_set_from_a_remote_address(): void
    {
        $response = $this->withServerVariables(['REMOTE_ADDR' => '192.0.2.1'])
            ->postJson(route('owner.pin.setup'), [
                'pin' => '2468',
                'pin_confirmation' => '2468',
            ]);

        $response->assertForbidden();
        $this->assertDatabaseCount('owner_pin_settings', 0);
    }

    public function test_owner_pin_setup_rejects_more_than_six_digits(): void
    {
        $response = $this->postJson(route('owner.pin.setup'), [
            'pin' => '1234567',
            'pin_confirmation' => '1234567',
        ]);

        $response->assertUnprocessable()
            ->assertJsonValidationErrors('pin');
        $this->assertDatabaseCount('owner_pin_settings', 0);
    }

    public function test_correct_owner_pin_marks_the_session_as_verified(): void
    {
        DB::table('owner_pin_settings')->insert([
            'id' => 1,
            'pin_hash' => Hash::make('2468'),
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $response = $this->postJson(route('owner.pin.verify'), ['pin' => '2468']);

        $response->assertOk()
            ->assertJsonPath('pin_verified', true)
            ->assertSessionHas('owner_pin_verified', true);
    }

    public function test_owner_pin_verification_rejects_an_incorrect_pin(): void
    {
        DB::table('owner_pin_settings')->insert([
            'id' => 1,
            'pin_hash' => Hash::make('2468'),
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $response = $this->postJson(route('owner.pin.verify'), ['pin' => '0000']);

        $response->assertUnprocessable()
            ->assertJsonPath('message', 'PIN tidak sesuai.')
            ->assertSessionMissing('owner_pin_verified');
    }

    public function test_owner_pin_can_be_changed_after_session_verification(): void
    {
        DB::table('owner_pin_settings')->insert([
            'id' => 1,
            'pin_hash' => Hash::make('2468'),
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $response = $this->withSession(['owner_pin_verified' => true])
            ->postJson(route('owner.pin.update'), [
                'pin' => '567890',
                'pin_confirmation' => '567890',
            ]);

        $response->assertOk();

        $pinHash = DB::table('owner_pin_settings')->where('id', 1)->value('pin_hash');

        $this->assertTrue(Hash::check('567890', $pinHash));
    }
}

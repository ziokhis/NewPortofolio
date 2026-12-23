<?php

namespace Tests\Feature;

use App\Models\Education;
use App\Models\ProfileSetting;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProfileSettingControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_home_renders_saved_profile_education_and_contacts(): void
    {
        ProfileSetting::query()->findOrFail(1)->update([
            'about_text' => '<b>Updated biography</b>',
            'contact_email' => 'hello@example.com',
            'instagram_handle' => '@sample.user',
            'whatsapp_number' => '+62 812-3456-7890',
        ]);
        Education::query()->create([
            'institution' => 'Example University',
            'program' => 'Computer Science',
            'period' => '2024–2028',
            'sort_order' => 3,
        ]);

        $response = $this->get('/');

        $response->assertOk()
            ->assertViewIs('home')
            ->assertSee('&lt;b&gt;Updated biography&lt;/b&gt;', false)
            ->assertSee('Example University')
            ->assertSee('Computer Science')
            ->assertSee('mailto:hello@example.com', false)
            ->assertSee('@sample.user')
            ->assertSee('https://instagram.com/sample.user', false)
            ->assertSee('https://wa.me/6281234567890', false);
    }

    public function test_forwarded_https_is_used_for_generated_assets_and_form_actions(): void
    {
        $response = $this->withHeaders([
            'X-Forwarded-Host' => 'portfolio.example.test',
            'X-Forwarded-Proto' => 'https',
        ])->get('/');

        $response->assertOk()
            ->assertSee('https://portfolio.example.test/image/Pas-Foto.jpeg', false)
            ->assertSee('action="https://portfolio.example.test/owner/pin/verify"', false);
    }

    public function test_home_path_redirects_to_the_portfolio_root(): void
    {
        $response = $this->get('/home');

        $response->assertRedirect('/');
    }

    public function test_owner_profile_update_requires_a_verified_pin(): void
    {
        $response = $this->put(route('owner.profile-settings.update'), [
            'about_text' => 'Updated biography.',
            'contact_email' => 'hello@example.com',
            'instagram_handle' => 'sample.user',
            'whatsapp_number' => '+62 812-3456-7890',
        ]);

        $response->assertRedirect(route('owner'))
            ->assertSessionHas('pin_required', true);
        $this->assertDatabaseMissing('profile_settings', [
            'contact_email' => 'hello@example.com',
        ]);
    }

    public function test_owner_can_update_profile_and_contacts_with_a_verified_pin(): void
    {
        $response = $this->withSession(['owner_pin_verified' => true])
            ->put(route('owner.profile-settings.update'), [
                'about_text' => 'Updated biography.',
                'contact_email' => 'hello@example.com',
                'instagram_handle' => '@sample.user',
                'whatsapp_number' => '+62 812-3456-7890',
            ]);

        $response->assertRedirect(route('owner'));
        $this->assertDatabaseHas('profile_settings', [
            'id' => 1,
            'about_text' => 'Updated biography.',
            'contact_email' => 'hello@example.com',
            'instagram_handle' => '@sample.user',
            'whatsapp_number' => '+62 812-3456-7890',
        ]);
    }

    public function test_invalid_contact_email_does_not_update_profile(): void
    {
        $response = $this->withSession(['owner_pin_verified' => true])
            ->put(route('owner.profile-settings.update'), [
                'about_text' => 'Updated biography.',
                'contact_email' => 'not-an-email',
                'instagram_handle' => 'sample.user',
                'whatsapp_number' => '+62 812-3456-7890',
            ]);

        $response->assertSessionHasErrors('contact_email');
        $this->assertDatabaseMissing('profile_settings', [
            'about_text' => 'Updated biography.',
        ]);
    }
}

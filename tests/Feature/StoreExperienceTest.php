<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class StoreExperienceTest extends TestCase
{
    use RefreshDatabase;

    public function test_valid_experience_submission_is_saved_and_shows_success(): void
    {
        Storage::fake('public');

        $response = $this->withSession(['_token' => 'test-token', 'owner_pin_verified' => true])
            ->from(route('owner'))
            ->followingRedirects()
            ->post(route('store-owner'), [
                '_token' => 'test-token',
                'judul' => 'PT ABC',
                'title' => 'Crew Store',
                'kategori' => 'Pengalaman Kerja',
                'deskripsi' => 'Pengalaman kerja di toko.',
                'foto' => UploadedFile::fake()->image('portfolio.jpg'),
            ]);

        $response->assertOk()->assertSee('Data berhasil disimpan.');
        $this->assertDatabaseHas('experiences', [
            'judul' => 'PT ABC',
            'title' => 'Crew Store',
            'kategori' => 'Pengalaman Kerja',
        ]);
    }

    public function test_experience_can_be_saved_without_a_photo(): void
    {
        $response = $this->withSession(['_token' => 'test-token', 'owner_pin_verified' => true])
            ->from(route('owner'))
            ->followingRedirects()
            ->post(route('store-owner'), [
                '_token' => 'test-token',
                'judul' => 'PT ABC',
                'title' => 'Crew Store',
                'kategori' => 'Pengalaman Kerja',
                'deskripsi' => 'Pengalaman kerja di toko.',
            ]);

        $response->assertOk()->assertSee('Data berhasil disimpan.');
        $this->assertDatabaseHas('experiences', [
            'judul' => 'PT ABC',
            'foto' => null,
        ]);
    }

    public function test_owner_can_save_an_experience_after_pin_verification_with_database_sessions(): void
    {
        config(['session.driver' => 'database']);

        DB::table('owner_pin_settings')->insert([
            'id' => 1,
            'pin_hash' => Hash::make('2468'),
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $verificationResponse = $this->postJson(route('owner.pin.verify'), ['pin' => '2468']);

        $verificationResponse->assertOk()
            ->assertJsonPath('pin_verified', true);

        $response = $this->post(route('store-owner'), [
            'judul' => 'Project Pribadi',
            'title' => 'Website Portofolio',
            'kategori' => 'Project',
            'deskripsi' => 'Project untuk menguji sesi owner yang tersimpan.',
        ]);

        $response->assertRedirectToRoute('owner');
        $this->assertDatabaseHas('experiences', [
            'judul' => 'Project Pribadi',
            'title' => 'Website Portofolio',
        ]);
    }

    public function test_invalid_experience_submission_shows_errors_without_saving(): void
    {
        Storage::fake('public');

        $response = $this->withSession(['_token' => 'test-token', 'owner_pin_verified' => true])
            ->from(route('owner'))
            ->followingRedirects()
            ->post(route('store-owner'), [
                '_token' => 'test-token',
                'judul' => 'PT ABC',
                'title' => 'Crew Store',
                'kategori' => 'disabled selected',
                'deskripsi' => 'Pengalaman kerja di toko.',
                'foto' => UploadedFile::fake()->image('portfolio.jpg'),
            ]);

        $response->assertOk()->assertSee('The selected kategori is invalid.');
        $this->assertDatabaseCount('experiences', 0);
    }

    public function test_photos_larger_than_twenty_megabytes_are_accepted(): void
    {
        Storage::fake('public');

        $response = $this->withSession(['owner_pin_verified' => true])
            ->from(route('owner'))
            ->followingRedirects()
            ->post(route('store-owner'), [
                'judul' => 'Portofolio Foto Besar',
                'title' => 'Project',
                'kategori' => 'Project',
                'deskripsi' => 'Foto dengan ukuran maksimum.',
                'foto' => UploadedFile::fake()->image('portfolio.jpg')->size(25 * 1024),
            ]);

        $response->assertOk()->assertSee('Data berhasil disimpan.');
        $this->assertDatabaseHas('experiences', [
            'judul' => 'Portofolio Foto Besar',
        ]);
    }

    public function test_failed_php_photo_upload_reports_the_upload_cause(): void
    {
        Storage::fake('public');

        $failedUpload = new UploadedFile(__FILE__, 'portfolio.jpg', 'image/jpeg', UPLOAD_ERR_CANT_WRITE, true);

        $response = $this->withSession(['owner_pin_verified' => true])
            ->from(route('owner'))
            ->post(route('store-owner'), [
                'judul' => 'Portofolio Gagal',
                'title' => 'Project',
                'kategori' => 'Project',
                'deskripsi' => 'Upload foto gagal.',
                'foto' => $failedUpload,
            ]);

        $response->assertRedirect(route('owner'))
            ->assertSessionHasErrors(['foto' => 'PHP tidak dapat menulis file upload sementara.']);
        $this->assertDatabaseCount('experiences', 0);
    }
}

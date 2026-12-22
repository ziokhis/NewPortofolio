<?php

namespace Tests\Feature;

use App\Models\Experience;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ExperienceControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_edit_page_requires_a_verified_owner_pin(): void
    {
        $experience = Experience::create([
            'judul' => 'PT ABC',
            'title' => 'Crew Store',
            'kategori' => 'Pengalaman Kerja',
            'deskripsi' => 'Pengalaman kerja.',
        ]);

        $response = $this->get(route('experiences.edit', $experience));

        $response->assertRedirect(route('owner'))
            ->assertSessionHas('pin_required', true);
    }

    public function test_deletion_requires_a_verified_owner_pin(): void
    {
        $experience = Experience::create([
            'judul' => 'PT ABC',
            'title' => 'Crew Store',
            'kategori' => 'Pengalaman Kerja',
            'deskripsi' => 'Pengalaman kerja.',
        ]);

        $response = $this->delete(route('experiences.destroy', $experience));

        $response->assertRedirect(route('owner'));
        $this->assertModelExists($experience);
    }

    public function test_experience_can_be_updated_without_replacing_its_photo(): void
    {
        Storage::fake('public');
        Storage::disk('public')->put('foto/current.jpg', 'existing photo');

        $experience = Experience::create([
            'judul' => 'PT ABC',
            'title' => 'Crew Store',
            'kategori' => 'Pengalaman Kerja',
            'deskripsi' => 'Deskripsi lama.',
            'foto' => 'foto/current.jpg',
        ]);

        $response = $this->withSession(['owner_pin_verified' => true])
            ->put(route('experiences.update', $experience), [
                'judul' => 'PT XYZ',
                'title' => 'Supervisor',
                'kategori' => 'Pengalaman Kerja',
                'deskripsi' => 'Deskripsi baru.',
            ]);

        $response->assertRedirect(route('owner'));
        $this->assertDatabaseHas('experiences', [
            'id' => $experience->id,
            'judul' => 'PT XYZ',
            'foto' => 'foto/current.jpg',
        ]);
        Storage::disk('public')->assertExists('foto/current.jpg');
    }

    public function test_replacing_an_experience_photo_removes_the_previous_file(): void
    {
        Storage::fake('public');
        Storage::disk('public')->put('foto/old.jpg', 'old photo');

        $experience = Experience::create([
            'judul' => 'PT ABC',
            'title' => 'Crew Store',
            'kategori' => 'Pengalaman Kerja',
            'deskripsi' => 'Deskripsi lama.',
            'foto' => 'foto/old.jpg',
        ]);

        $response = $this->withSession(['owner_pin_verified' => true])
            ->put(route('experiences.update', $experience), [
                'judul' => 'PT ABC',
                'title' => 'Crew Store',
                'kategori' => 'Pengalaman Kerja',
                'deskripsi' => 'Deskripsi terbaru.',
                'foto' => UploadedFile::fake()->image('new-photo.jpg'),
            ]);

        $response->assertRedirect(route('owner'));

        $updatedExperience = $experience->fresh();

        $this->assertNotSame('foto/old.jpg', $updatedExperience->foto);
        Storage::disk('public')->assertMissing('foto/old.jpg');
        Storage::disk('public')->assertExists($updatedExperience->foto);
    }

    public function test_experience_can_be_deleted_with_its_photo(): void
    {
        Storage::fake('public');
        Storage::disk('public')->put('foto/to-delete.jpg', 'existing photo');

        $experience = Experience::create([
            'judul' => 'PT ABC',
            'title' => 'Crew Store',
            'kategori' => 'Pengalaman Kerja',
            'deskripsi' => 'Pengalaman kerja.',
            'foto' => 'foto/to-delete.jpg',
        ]);

        $response = $this->withSession(['owner_pin_verified' => true])
            ->delete(route('experiences.destroy', $experience));

        $response->assertRedirect(route('owner'));
        $this->assertDatabaseMissing('experiences', ['id' => $experience->id]);
        Storage::disk('public')->assertMissing('foto/to-delete.jpg');
    }
}

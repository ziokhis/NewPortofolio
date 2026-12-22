<?php

namespace App\Http\Controllers;

use App\Models\Experience;
use App\Models\Education;
use App\Models\ProfileSetting;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;
use RuntimeException;

class ExperienceController extends Controller
{
    public function home(): View
    {
        $data = Experience::all();
        $profileSetting = ProfileSetting::query()->findOrFail(1);
        $education = Education::query()->orderBy('sort_order')->orderBy('id')->get();

        return view('home', compact('data', 'profileSetting', 'education'));
    }

    public function index(): View
    {
        $data = Experience::all();
        $pinConfigured = DB::table('owner_pin_settings')->where('id', 1)->exists();
        $profileSetting = ProfileSetting::query()->findOrFail(1);
        $education = Education::query()->orderBy('sort_order')->orderBy('id')->get();

        return view('owner', compact('data', 'pinConfigured', 'profileSetting', 'education'));
    }

    public function store(Request $request): RedirectResponse
    {
        $this->ensurePhotoUploadIsValid($request);

        $data = $request->validate([
            'judul' => 'required|string|max:255',
            'title' => 'required|string|max:255',
            'kategori' => 'required|in:Pengalaman Kerja,Prestasi,Project',
            'deskripsi' => 'required|string',
            'foto' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:102400',
        ]);

        $data['foto'] = null;

        if ($request->hasFile('foto')) {
            $photoPath = $request->file('foto')->store('foto', 'public');

            if ($photoPath === false) {
                throw new RuntimeException('Foto portofolio gagal disimpan.');
            }

            $data['foto'] = $photoPath;
        }

        Experience::create($data);

        return redirect()->route('owner')->with('success', 'Data berhasil disimpan.');
    }

    public function edit(Experience $experience): View
    {
        return view('experience-edit', compact('experience'));
    }

    public function update(Request $request, Experience $experience): RedirectResponse
    {
        $this->ensurePhotoUploadIsValid($request);

        $data = $request->validate([
            'judul' => 'required|string|max:255',
            'title' => 'required|string|max:255',
            'kategori' => 'required|in:Pengalaman Kerja,Prestasi,Project',
            'deskripsi' => 'required|string',
            'foto' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:102400',
        ]);

        $oldPhotoPath = $experience->foto;

        if ($request->hasFile('foto')) {
            $photoPath = $request->file('foto')->store('foto', 'public');

            if ($photoPath === false) {
                throw new RuntimeException('Foto portofolio gagal disimpan.');
            }

            $data['foto'] = $photoPath;
        } else {
            unset($data['foto']);
        }

        if (! $experience->update($data)) {
            throw new RuntimeException('Data portofolio gagal diperbarui.');
        }

        if ($request->hasFile('foto') && $oldPhotoPath !== $experience->foto) {
            $this->deletePhotoIfPresent($oldPhotoPath);
        }

        return redirect()->route('owner')->with('success', 'Data portofolio berhasil diperbarui.');
    }

    public function destroy(Experience $experience): RedirectResponse
    {
        $photoPath = $experience->foto;

        if (! $experience->delete()) {
            throw new RuntimeException('Data portofolio gagal dihapus.');
        }

        $this->deletePhotoIfPresent($photoPath);

        return redirect()->route('owner')->with('success', 'Data portofolio berhasil dihapus.');
    }

    private function deletePhotoIfPresent(?string $photoPath): void
    {
        if ($photoPath === null || ! Storage::disk('public')->exists($photoPath)) {
            return;
        }

        if (! Storage::disk('public')->delete($photoPath)) {
            throw new RuntimeException('Foto portofolio gagal dihapus dari penyimpanan.');
        }
    }

    private function ensurePhotoUploadIsValid(Request $request): void
    {
        $photo = $request->file('foto');

        if (! $photo instanceof UploadedFile || $photo->isValid()) {
            return;
        }

        $message = match ($photo->getError()) {
            UPLOAD_ERR_INI_SIZE => 'Ukuran foto melewati batas upload_max_filesize PHP.',
            UPLOAD_ERR_FORM_SIZE => 'Ukuran foto melewati batas maksimum form.',
            UPLOAD_ERR_PARTIAL => 'Foto hanya terunggah sebagian. Silakan coba lagi.',
            UPLOAD_ERR_NO_TMP_DIR => 'PHP tidak menemukan folder sementara untuk upload.',
            UPLOAD_ERR_CANT_WRITE => 'PHP tidak dapat menulis file upload sementara.',
            UPLOAD_ERR_EXTENSION => 'Upload dihentikan oleh konfigurasi extension PHP.',
            default => 'Upload foto gagal dengan kode PHP '.$photo->getError().'.',
        };

        throw ValidationException::withMessages(['foto' => $message]);
    }
}

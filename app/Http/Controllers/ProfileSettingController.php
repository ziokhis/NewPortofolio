<?php

namespace App\Http\Controllers;

use App\Models\ProfileSetting;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use RuntimeException;

class ProfileSettingController extends Controller
{
    public function update(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'about_text' => ['nullable', 'string', 'max:5000'],
            'contact_email' => ['nullable', 'email', 'max:255'],
            'instagram_handle' => ['nullable', 'string', 'max:30', 'regex:/^@?[A-Za-z0-9._]+$/'],
            'whatsapp_number' => ['nullable', 'string', 'max:40', 'regex:/^[0-9+\s().-]+$/'],
        ]);

        $profileSetting = ProfileSetting::query()->findOrFail(1);

        if (! $profileSetting->update($validated)) {
            throw new RuntimeException('Profil gagal diperbarui.');
        }

        return redirect()->route('owner')->with('success', 'Tentang saya dan kontak berhasil diperbarui.');
    }
}

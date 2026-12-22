<?php

namespace App\Http\Controllers;

use App\Models\Education;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use RuntimeException;

class EducationController extends Controller
{
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'institution' => ['required', 'string', 'max:255'],
            'program' => ['nullable', 'string', 'max:255'],
            'period' => ['required', 'string', 'max:100'],
        ]);

        $validated['sort_order'] = (int) Education::query()->max('sort_order') + 1;

        Education::query()->create($validated);

        return redirect()->route('owner')->with('success', 'Pendidikan berhasil ditambahkan.');
    }

    public function update(Request $request, Education $education): RedirectResponse
    {
        $fieldPrefix = 'education.'.$education->id;
        $validated = $request->validate([
            $fieldPrefix.'.institution' => ['required', 'string', 'max:255'],
            $fieldPrefix.'.program' => ['nullable', 'string', 'max:255'],
            $fieldPrefix.'.period' => ['required', 'string', 'max:100'],
        ]);

        if (! $education->update($validated['education'][$education->id])) {
            throw new RuntimeException('Data pendidikan gagal diperbarui.');
        }

        return redirect()->route('owner')->with('success', 'Pendidikan berhasil diperbarui.');
    }

    public function destroy(Education $education): RedirectResponse
    {
        if (! $education->delete()) {
            throw new RuntimeException('Data pendidikan gagal dihapus.');
        }

        return redirect()->route('owner')->with('success', 'Pendidikan berhasil dihapus.');
    }
}

<?php

namespace App\Http\Controllers;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class OwnerPinController extends Controller
{
    public function verify(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'pin' => ['required', 'string', 'regex:/^[0-9]{4,6}$/'],
        ]);

        $pinHash = DB::table('owner_pin_settings')->where('id', 1)->value('pin_hash');

        if (! is_string($pinHash) || ! Hash::check($validated['pin'], $pinHash)) {
            return response()->json(['message' => 'PIN tidak sesuai.'], 422);
        }

        $request->session()->regenerate();
        $request->session()->put('owner_pin_verified', true);

        return response()->json([
            'message' => 'PIN berhasil diverifikasi.',
            'csrf_token' => $request->session()->token(),
            'pin_verified' => true,
        ]);
    }

    public function store(Request $request): JsonResponse
    {
        abort_unless(
            app()->environment(['local', 'testing'])
                && in_array($request->server('REMOTE_ADDR'), ['127.0.0.1', '::1'], true),
            403,
            'PIN owner pertama hanya dapat dibuat dari localhost.',
        );

        $validated = $request->validate([
            'pin' => ['required', 'string', 'regex:/^[0-9]{4,6}$/', 'confirmed'],
        ]);

        $inserted = DB::table('owner_pin_settings')->insertOrIgnore([
            'id' => 1,
            'pin_hash' => Hash::make($validated['pin']),
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        if ($inserted !== 1) {
            return response()->json(['message' => 'PIN owner sudah pernah dibuat.'], 409);
        }

        $request->session()->regenerate();
        $request->session()->put('owner_pin_verified', true);

        return response()->json([
            'message' => 'PIN owner berhasil dibuat.',
            'csrf_token' => $request->session()->token(),
            'pin_verified' => true,
        ]);
    }

    public function update(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'pin' => ['required', 'string', 'regex:/^[0-9]{4,6}$/', 'confirmed'],
        ]);

        $updated = DB::table('owner_pin_settings')->where('id', 1)->update([
            'pin_hash' => Hash::make($validated['pin']),
            'updated_at' => now(),
        ]);

        if ($updated !== 1) {
            return response()->json(['message' => 'PIN owner belum dikonfigurasi.'], 409);
        }

        return response()->json(['message' => 'PIN owner berhasil diubah.']);
    }
}

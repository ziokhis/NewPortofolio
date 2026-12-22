<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureOwnerPinIsVerified
{
    public function handle(Request $request, Closure $next): Response
    {
        if ($request->session()->get('owner_pin_verified', false) === true) {
            return $next($request);
        }

        if ($request->expectsJson()) {
            return response()->json(['message' => 'Masukkan PIN owner terlebih dahulu.'], 423);
        }

        return redirect()->route('owner')->with('pin_required', true);
    }
}

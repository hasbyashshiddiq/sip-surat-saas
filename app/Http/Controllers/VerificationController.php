<?php

namespace App\Http\Controllers;

use App\Models\Letter;
use Illuminate\Http\Request;

class VerificationController extends Controller
{
    public function show(Request $request, ?string $hash = null)
    {
        $queryHash = strtoupper(trim($hash ?: $request->query('kode', '')));
        $letter = null;
        $searched = $queryHash !== '';

        if ($searched) {
            $letter = Letter::with(['school', 'students', 'audits'])
                ->where('tte_hash', $queryHash)
                ->where('status', 'Disahkan')
                ->first();
        }

        return view('verify', compact('queryHash', 'letter', 'searched'));
    }
}
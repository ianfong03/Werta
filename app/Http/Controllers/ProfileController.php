<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class ProfileController extends Controller
{
    public function showComplete()
    {
        return view('auth.complete-profile');
    }

    public function complete(Request $request)
    {
        $validated = $request->validate([
            'role'         => ['required', Rule::in(User::REGISTRABLE_ROLES)],
            'pdpa_consent' => ['accepted'],
        ]);

        $user = Auth::user();
        $user->update([
            'role'            => $validated['role'],
            'pdpa_consent_at' => $user->pdpa_consent_at ?? now(),
        ]);

        return redirect('/')->with('success', 'Welcome to Werta, ' . $user->name . '!');
    }
}

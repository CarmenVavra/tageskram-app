<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Http\Requests\UpdatePasswordRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AccountController extends Controller
{
    public function edit(Request $request): View
    {
        $user = $request->user();

        return view('account.edit', compact('user'));
    }

    public function updatePassword(UpdatePasswordRequest $request): RedirectResponse
    {
        $password = $request->validated('password');
        $request->user()->update(['password' => $password]);

        // Andere Geräte abmelden, diese Sitzung bleibt aktiv
        Auth::logoutOtherDevices($password);
        $request->session()->regenerate();

        return redirect()->route('account.edit')->with('toast', ['message' => 'Passwort geändert']);
    }
}

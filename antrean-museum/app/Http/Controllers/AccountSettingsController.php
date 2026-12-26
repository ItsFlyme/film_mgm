<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class AccountSettingsController extends Controller
{
    public function edit(): View
    {
        return view('queue.account-settings');
    }

    public function updateProfile(Request $request): RedirectResponse
    {
        $user = $request->user();
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'username' => [
                'required', 'string', 'alpha_dash', 'min:3', 'max:50',
                Rule::unique('users', 'username')->ignore($user->id),
            ],
        ]);

        $user->name = $validated['name'];
        $user->username = $validated['username'];
        $user->email = $validated['username'].'@staff.local';
        $user->save();

        return redirect()->route('queue.account-settings.edit')
            ->with('profile_success', 'Informasi akun berhasil diperbarui.');
    }

    public function generateRecoveryCode(Request $request): RedirectResponse
    {
        $request->validate([
            'current_password' => ['required', 'current_password'],
        ]);

        $recoveryCode = Str::upper(Str::random(40));
        $user = $request->user();
        $user->password_recovery_code = Hash::make($recoveryCode);
        $user->save();

        return redirect()->route('queue.account-settings.edit')
            ->with('recovery_code', $recoveryCode);
    }

    public function updatePassword(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'current_password' => ['required', 'current_password'],
            'password' => ['required', 'string', 'min:8', 'confirmed', 'different:current_password'],
        ]);

        $user = $request->user();
        $user->password = $validated['password'];
        $user->setRememberToken(Str::random(60));
        $user->save();

        if (config('session.driver') === 'database') {
            DB::connection(config('session.connection'))
                ->table(config('session.table'))
                ->where('user_id', $user->getKey())
                ->where('id', '!=', $request->session()->getId())
                ->delete();
        }

        return redirect()->route('queue.account-settings.edit')
            ->with('password_success', 'Password berhasil diperbarui.');
    }
}

<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Auth;

class PasswordController extends Controller
{
    public function check_password(Request $request)
    {
        $user = Auth::user();

        if (!$user || !Hash::check($request->password, $user->password)) {
            return response()->json(['correct' => false]);
        }

        return response()->json(['correct' => true]);
    }

    public function check_new_password(Request $request)
    {
        $user = Auth::user();

        if (!$user || !Hash::check($request->password, $user->password)) {
            return response()->json(['newPassword' => true]);
        }

        return response()->json(['newPassword' => false]);
    }

    /**
     * Update the user's password.
     */
    public function update(Request $request): RedirectResponse
    {
        $validated = $request->validateWithBag('updatePassword', [
            'password' => ['required', Password::min(8)
                ->letters()
                ->mixedCase()
                ->symbols(), 'confirmed', Rule::notIn([$request->user()->password])],
        ]);

        $request->user()->update([
            'password' => Hash::make($validated['password']),
            'updated_at' => now()
        ]);

        if ($request->user()->role === "admin") {
            return redirect('admin/profile')->with('status', 'password-updated');
        }

        if ($request->user()->role === "employee") {
            return redirect('employee/profile')->with('status', 'password-updated');
        }

        if ($request->user()->role === "partner") {
            return redirect('partner/profile')->with('status', 'password-updated');
        }

        return redirect('profile')->with('status', 'password-updated');
    }
}

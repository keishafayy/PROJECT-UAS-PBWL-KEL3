<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Password;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;
use Inertia\Inertia;
use Inertia\Response;

class PasswordResetLinkController extends Controller
{
    /**
     * Display the password reset link request view.
     */
    public function create(): Response
    {
        return Inertia::render('Auth/ForgotPassword', [
            'step' => session('step', 1),
            'verifiedEmail' => session('verifiedEmail', ''),
        ]);
    }

    /**
     * Verify that the email exists in the users table (instant reset step 1).
     *
     * @throws ValidationException
     */
    public function checkEmail(Request $request): RedirectResponse
    {
        $request->validate([
            'email' => ['required', 'email', 'exists:users,email'],
        ]);

        return redirect('/forgot-password')
            ->with(['step' => 2, 'verifiedEmail' => $request->email]);
    }

    /**
     * Reset password instantly without sending email (demo flow).
     *
     * @throws ValidationException
     */
    public function resetPassword(Request $request): RedirectResponse
    {
        try {
            $request->validate([
                'email' => ['required', 'email', 'exists:users,email'],
                'password' => ['required', 'confirmed', 'min:8'],
            ]);
        } catch (\Illuminate\Validation\ValidationException $e) {
            return redirect('/forgot-password')
                ->withErrors($e->errors())
                ->withInput()
                ->with(['step' => 2, 'verifiedEmail' => $request->email]);
        }

        $user = User::where('email', $request->email)->firstOrFail();
        $user->update([
            'password' => Hash::make($request->password),
        ]);

        return redirect('/login')
            ->with('status', 'Kata sandi berhasil diperbarui. Silakan masuk dengan kata sandi baru Anda.');
    }

    /**
     * Handle an incoming password reset link request (legacy email flow).
     *
     * @throws ValidationException
     */
    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'email' => ['required', 'email'],
        ]);

        $status = Password::sendResetLink(
            $request->only('email')
        );

        return $status == Password::RESET_LINK_SENT
                    ? back()->with('status', __($status))
                    : back()->withInput($request->only('email'))
                        ->withErrors(['email' => __($status)]);
    }
}

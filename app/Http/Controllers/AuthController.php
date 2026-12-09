<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    /**
     * Handle user login authentication (Support form POST & AJAX/Fetch).
     */
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'login' => ['required', 'string'],
            'password' => ['required', 'string'],
        ], [
            'login.required' => 'Email atau Username wajib diisi.',
            'password.required' => 'Kata sandi wajib diisi.',
        ]);

        $loginInput = trim($credentials['login']);
        $password = $credentials['password'];
        $remember = $request->boolean('remember', false);

        // Cari berdasarkan email, nama lengkap, atau nama desa
        $cleanDesaInput = strtoupper(preg_replace('/^(desa|kelurahan)\s+/i', '', $loginInput));
        $user = User::where('email', $loginInput)
            ->orWhere('name', $loginInput)
            ->orWhere('desa', $cleanDesaInput)
            ->first();

        // Dukungan alias email format DESCAN (misal: admin.kamisi@descan.bps.go.id)
        if (!$user && str_contains($loginInput, '@descan.bps.go.id')) {
            $prefix = explode('@', $loginInput)[0];
            $slug = str_replace('admin.', '', $prefix);
            $user = User::where('desa', strtoupper($slug))->first();
        }

        if ($user && Hash::check($password, $user->password)) {
            Auth::login($user, $remember);
            $request->session()->regenerate();
            $redirectUrl = $this->resolveRedirectForUser($user);

            $redirectTo = $request->input('redirect_to');
            if (!$redirectTo) {
                $referer = (string) $request->header('referer', '');
                if ($request->input('source') === 'descan' || str_contains($referer, '/descan')) {
                    if ($user->isAgentDesa() && !empty($user->desa)) {
                        $desaSlug = $user->desaSlug() ?? strtolower(str_replace([' ', '-'], '', (string) $user->desa));
                        $redirectTo = url("/descan/admin?desa={$desaSlug}&tab=mikrolearning");
                    } elseif ($user->isOperatorDesa() && !empty($user->desa)) {
                        $desaSlug = $user->desaSlug() ?? strtolower(str_replace([' ', '-'], '', (string) $user->desa));
                        $redirectTo = url("/descan/admin?desa={$desaSlug}&tab=profile");
                    } elseif ($user->isAdminBps()) {
                        $redirectTo = url('/descan/admin');
                    } else {
                        $redirectTo = url('/descan/admin');
                    }
                } else {
                    $redirectTo = $redirectUrl;
                }
            }

            if ($request->expectsJson() || $request->ajax()) {
                return response()->json([
                    'success' => true,
                    'message' => "Selamat datang kembali, {$user->name}!",
                    'user' => [
                        'id' => $user->id,
                        'name' => $user->name,
                        'email' => $user->email,
                        'role' => $user->role,
                        'kecamatan' => $user->kecamatan,
                        'desa' => $user->desa,
                        'desa_slug' => $user->desaSlug(),
                    ],
                    'redirect' => $redirectTo,
                ]);
            }

            return redirect()->to($redirectTo)->with('success', "Selamat datang kembali, {$user->name}!");
        }

        $errorMessage = 'Email / username atau kata sandi yang Anda masukkan salah.';

        if ($request->expectsJson() || $request->ajax()) {
            return response()->json([
                'success' => false,
                'message' => $errorMessage,
            ], 422);
        }

        return back()->withErrors(['login' => $errorMessage])->withInput($request->only('login'));
    }

    /**
     * Handle user logout.
     */
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        if ($request->expectsJson() || $request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => 'Anda telah berhasil keluar.',
                'redirect' => url('/portal'),
            ]);
        }

        return redirect('/portal')->with('info', 'Anda telah keluar dari sesi.');
    }

    /**
     * Check current authentication status.
     */
    public function checkAuth()
    {
        if (Auth::check()) {
            $user = Auth::user();
            return response()->json([
                'authenticated' => true,
                'user' => [
                    'id' => $user->id,
                    'name' => $user->name,
                    'email' => $user->email,
                    'role' => $user->role,
                    'kecamatan' => $user->kecamatan,
                    'desa' => $user->desa,
                    'desa_slug' => $user->desaSlug(),
                ],
                'redirect' => $this->resolveRedirectForUser($user),
            ]);
        }

        return response()->json([
            'authenticated' => false,
        ]);
    }

    /**
     * Resolve landing route based on user role.
     */
    private function resolveRedirectForUser(User $user): string
    {
        if ($user->isAdminBps()) {
            return url('/descan/bps');
        }

        if ($user->isAgentDesa()) {
            $slug = $user->desaSlug() ?? 'kamisi';

            return url('/descan/admin?desa=' . $slug . '&tab=mikrolearning');
        }

        if ($user->isOperatorDesa()) {
            $slug = $user->desaSlug() ?? 'kamisi';

            return url('/descan/admin?desa=' . $slug . '&tab=profile');
        }

        return url('/admin');
    }
}


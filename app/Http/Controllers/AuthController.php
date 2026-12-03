<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cookie;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;
use App\Models\User;

class AuthController extends Controller
{
    public function showLogin()
    {
        if (Auth::check()) {
            return redirect()->to(DashboardController::homeUrlFor(Auth::user()));
        }

        $users = User::all();
        $kaprodi = User::where('role', 'kaprodi')->first();
        $admin = User::where('email', 'admin.informatika@trunojoyo.ac.id')->first() ?? $kaprodi;
        $dosen = User::where('role', 'dosen_wali')->first();
        $students = User::where('role', 'mahasiswa')->get();
        $activeStudent = $students->first();

        return view('auth.login', compact('users', 'kaprodi', 'admin', 'dosen', 'students', 'activeStudent'));
    }

    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|string',
            'password' => 'required',
        ]);

        $loginId = trim($request->input('email'));
        $user = User::where('email', $loginId)
            ->orWhere('identifier', $loginId)
            ->first();

        if ($user && Hash::check($request->input('password'), $user->password)) {
            Auth::login($user);
            $request->session()->regenerate();
            $targetUrl = $this->resolvePostLoginRedirect($request, $user);
            if ($request->wantsJson()) {
                return response()->json([
                    'success' => true,
                    'message' => 'Login berhasil!',
                    'redirect' => $targetUrl
                ]);
            }
            return redirect()->to($targetUrl);
        }

        if ($request->wantsJson()) {
            return response()->json([
                'success' => false,
                'message' => 'Email / NIM / NIP atau kata sandi tidak sesuai dengan pangkalan data SIAKAD UTM.'
            ], 422);
        }

        return back()->withErrors([
            'email' => 'Email / NIM / NIP atau kata sandi tidak valid.',
        ])->withInput($request->only('email'));
    }

    public function quickLogin(Request $request)
    {
        $request->validate([
            'email' => 'required|email|exists:users,email'
        ]);

        $user = User::where('email', $request->email)->first();
        Auth::login($user);
        $request->session()->regenerate();
        $targetUrl = DashboardController::homeUrlFor($user);

        if ($request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Login sebagai ' . $user->name,
                'redirect' => $targetUrl
            ]);
        }

        return redirect()->to($targetUrl);
    }

    public function logout(Request $request)
    {
        $user = Auth::user();
        $oldSessionId = $request->session()->getId();

        Auth::guard('web')->logout();

        $request->session()->flush();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        if (config('session.driver') === 'database') {
            $sessionTable = config('session.table', 'sessions');
            if (Schema::hasTable($sessionTable)) {
                DB::table($sessionTable)
                    ->where('id', $oldSessionId)
                    ->when($user, fn ($query) => $query->orWhere('user_id', $user->id))
                    ->delete();
            }
        }

        Cookie::queue(Cookie::forget(Auth::guard('web')->getRecallerName()));

        if ($request->wantsJson() || $request->expectsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Anda telah keluar dan sesi berhasil direset.',
                'redirect' => route('login')
            ]);
        }

        return redirect()->route('login')->with('status', 'Anda telah keluar dan sesi berhasil direset.');
    }

    /**
     * Resolve intended URL only if it matches the authenticated user's role portal.
     */
    private function resolvePostLoginRedirect(Request $request, User $user): string
    {
        $homeUrl = DashboardController::homeUrlFor($user);
        $intended = $request->session()->pull('url.intended');
        if (!$intended) {
            return $homeUrl;
        }

        $path = parse_url($intended, PHP_URL_PATH) ?: '';
        $allowedPrefixes = match ($user->role) {
            'mahasiswa' => ['/mahasiswa/', '/student/'],
            'dosen_wali' => ['/dosen-wali/', '/advisor/'],
            'kaprodi' => ['/kaprodi/', '/admin/'],
            'admin' => ['/admin/', '/kaprodi/'],
            default => [],
        };

        foreach ($allowedPrefixes as $prefix) {
            if (str_starts_with($path, $prefix)) {
                return $intended;
            }
        }

        return $homeUrl;
    }
}


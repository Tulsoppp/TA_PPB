<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;
use App\Models\User;

class DashboardController extends Controller
{
    /**
     * Resolve the default home route name for a given user role.
     */
    public static function homeRouteNameFor(?User $user): ?string
    {
        if (!$user) {
            return null;
        }

        return match ($user->role) {
            'mahasiswa' => 'mahasiswa.beranda',
            'dosen_wali' => 'dosen.antrean',
            'kaprodi' => 'kaprodi.kuota',
            'admin' => 'admin.masa_krs',
            default => null,
        };
    }

    /**
     * Resolve the default home URL for a given user role.
     */
    public static function homeUrlFor(?User $user): string
    {
        $routeName = self::homeRouteNameFor($user);

        return $routeName ? route($routeName) : route('login');
    }

    /**
     * Redirect legacy /dashboard visits directly to the user's informative role URL.
     */
    public function index()
    {
        $user = Auth::user();
        if (!$user) {
            return redirect()->route('login');
        }

        $routeName = self::homeRouteNameFor($user);
        if (!$routeName) {
            Auth::logout();
            return redirect()->route('login');
        }

        return redirect()->route($routeName);
    }
}

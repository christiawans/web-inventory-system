<?php

namespace App\Http\Middleware;

use App\Models\SystemSetting;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class ActiveUserMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if ($user) {
            if (! $user->is_active) {
                Auth::guard('web')->logout();
                $request->session()->invalidate();
                $request->session()->regenerateToken();

                return redirect()->route('login')
                    ->withErrors(['login' => 'Akun Anda telah dinonaktifkan oleh Administrator.']);
            }

            $timeoutMinutes = (int) (SystemSetting::query()->value('session_timeout_minutes') ?? 120);
            if ($timeoutMinutes > 0) {
                $lastActivity = $request->session()->get('last_activity_at');
                if ($lastActivity && (now()->timestamp - $lastActivity) > ($timeoutMinutes * 60)) {
                    $user->update(['last_logout_at' => now()]);
                    Auth::guard('web')->logout();
                    $request->session()->invalidate();
                    $request->session()->regenerateToken();

                    return redirect()->route('login')
                        ->with('status', 'Sesi Anda telah berakhir karena tidak ada aktivitas.');
                }
                $request->session()->put('last_activity_at', now()->timestamp);
            }
        }

        return $next($request);
    }
}

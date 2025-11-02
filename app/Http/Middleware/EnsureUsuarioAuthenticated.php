<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

class EnsureUsuarioAuthenticated
{
    public function handle(Request $request, Closure $next)
    {
        $sessionUserId = $request->session()->get('usuario_id');

        if (! $sessionUserId) {
            return redirect()->route('login');
        }

        $sessionToken = $request->session()->get('session_token');
        $storedToken = Cache::get('user_session_'.$sessionUserId);

        // Si no hay token almacenado o no coincide => sesión inválida (otro logout/login)
        if (! $storedToken || $sessionToken !== $storedToken) {
            // Limpiar la sesión actual y redirigir a login
            $request->session()->forget(['usuario_id', 'usuario_nombre', 'session_token']);
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return redirect()->route('login');
        }

        return $next($request);
    }
}

<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Usuario;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

class AuthController extends Controller
{
    public function showLoginForm()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'usuario' => 'required|string',
            'password' => 'required|string',
        ]);

        $user = Usuario::where('usuario', $request->usuario)->first();

        if (!$user) {
            return back()->withErrors(['usuario' => 'Credenciales inválidas'])->withInput();
        }

        $valid = false;

        // Si la contraseña en DB está hasheada, usar Hash::check, si no comparar en claro
        if (!empty($user->contrasena) && Hash::check($request->password, $user->contrasena)) {
            $valid = true;
        } elseif ($user->contrasena === $request->password) {
            $valid = true;
        }

        if (! $valid) {
            return back()->withErrors(['usuario' => 'Credenciales inválidas'])->withInput();
        }

        // Generar token único de sesión
        $sessionToken = bin2hex(random_bytes(16));

        // Obtener nombre del tipo de usuario de forma robusta:
        // 1) intenta relación tipoUsuario->tipousuario
        // 2) fallback: consulta directa JOIN a la tabla tipousuario
        $tipoNombre = optional($user->tipoUsuario)->tipousuario ?? null;

        if (empty($tipoNombre)) {
            try {
                $tipoNombre = DB::table('tipousuario')
                    ->join('usuario', 'tipousuario.id', '=', 'usuario.fktipousuario')
                    ->where('usuario.id', $user->id)
                    ->value('tipousuario');
            } catch (\Throwable $e) {
                $tipoNombre = null;
            }
        }

        // Guardar datos en sesión incluyendo el tipo
        session([
            'usuario_id'     => $user->id,
            'usuario_nombre' => $user->usuario,
            'usuario_tipo'   => $tipoNombre,
            'session_token'  => $sessionToken
        ]);

        // Guardar token asociado al usuario en cache (para invalidar otras sesiones)
        Cache::put('user_session_'.$user->id, $sessionToken);

        return redirect()->intended(route('admin.dashboard'));
    }

    public function logout(Request $request)
    {
        $userId = $request->session()->get('usuario_id');

        if ($userId) {
            Cache::forget('user_session_'.$userId);
        }

        // Eliminar claves de sesión (incluye usuario_tipo)
        $request->session()->forget(['usuario_id', 'usuario_nombre', 'usuario_tipo', 'session_token']);
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}

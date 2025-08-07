<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Usuario;

class LoginController extends Controller
{
    public function showLoginForm()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'username' => 'required|string',
            'password' => 'required|string',
        ]);

        // 🔧 SOLUCIÓN: Login manual sin actualizaciones automáticas
        $usuario = Usuario::where('username', $credentials['username'])->first();
        
        if ($usuario && \Hash::check($credentials['password'], $usuario->password_hash)) {
            // Login manual sin triggers automáticos
            Auth::loginUsingId($usuario->id_usuario, false);
            $request->session()->regenerate();
            
            // Actualizar último acceso manualmente (opcional)
            $usuario->update(['ultimo_acceso' => now()]);
            
            return redirect()->intended('/dashboard');
        }

        return back()->withErrors([
            'username' => 'Las credenciales no coinciden.',
        ])->onlyInput('username');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/login');
    }
}
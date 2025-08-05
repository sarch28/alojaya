<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class AuthController extends Controller
{
    /* ─────────── 1. VISTAS ─────────── */

    public function showLogin() // muestra el formulario de inicio de sesión
    {
        return view('auth.login');
    }

    public function showRegister() // muestra el formulario de registro
    {
        return view('auth.register');
    }



    /* ─────────── 2. LOGIN ─────────── */

    public function login(Request $request) // maneja el inicio de sesión
    {
        /* A)  VALIDAR formato  */
        $request->validate([
            'email'    => ['required','email'],
            'password' => ['required','string'],
        ]);

        /* B)  INTENTAR autenticación  */
        $ok = Auth::attempt(
            $request->only('email','password'),
            $request->boolean('remember')          // ← “recuérdame”
        );

        /* C)  SI FALLA → mensaje flash + vuelve al form  */
        if (! $ok) {
            return back()
                ->withInput($request->only('email'))       // mantiene email escrito
                ->with('error','Correo o contraseña incorrectos'); // flash
        }

        /* D)  SI FUNCIONA → redirección según rol */
        $user = Auth::user();

        if ($user->tipo === 'admin') {
            return redirect()->route('admin.dashboard');
        }

        return redirect()->route('home');   // cliente normal
    }



    /* ─────────── 3. REGISTRO ─────────── */

    public function register(Request $request)
    {
        $request->validate([
            'name'                  => ['required','string','max:255'],
            'email'                 => ['required','email','unique:users'],
            'password'              => ['required','confirmed','min:6'],
        ]);

        User::create([
            'name'     => $request->name, // nombre del usuario
            'email'    => $request->email, // único en la tabla “users”
            'tipo'     => 'user',                  // ó “cliente”, pero mantén la misma palabra en toda tu app
            'password' => Hash::make($request->password), // encriptar contraseña
        ]);

        /* después de registrarse, lo enviamos a login */
        return redirect()->route('login') // redirige a la ruta de login
               ->with('success','Registro exitoso. Inicia sesión.'); // mensaje flash
    }



    /* ─────────── 4. LOGOUT ─────────── */

    public function logout()
    {
        Auth::logout(); // cerrar sesión
        return redirect()->route('login'); // redirigir a login
    }
}

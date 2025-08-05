<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

class UserController extends Controller
{
    /**
     * Lista todos los usuarios.
     */
    public function index(Request $request)
{
    if (!Auth::check() || Auth::user()->tipo !== 'admin') {
        abort(403, 'Acceso denegado. Solo administradores.');
    }

    $query = User::query();

    if ($request->filled('nombre')) {
        $query->where('name', 'like', '%' . $request->nombre . '%');
    }

    if ($request->filled('email')) {
        $query->where('email', 'like', '%' . $request->email . '%');
    }

    if ($request->filled('tipo')) {
        $query->where('tipo', $request->tipo);
    }

    $usuarios = $query->paginate(10)->withQueryString(); // ✅ Paginar resultados

    return view('admin.usuarios.index', compact('usuarios'));
}

    /**
     * Muestra el formulario de edición de un usuario.
     */
    public function edit($id)
    {
        if (!Auth::check() || Auth::user()->tipo !== 'admin') {
            abort(403, 'Acceso denegado. Solo administradores.');
        }

        $usuario = User::findOrFail($id);
        return view('admin.usuarios.edit', compact('usuario'));
    }

    /**
     * Actualiza un usuario.
     */
    public function update(Request $request, $id)
    {
        if (!Auth::check() || Auth::user()->tipo !== 'admin') {
            abort(403, 'Acceso denegado. Solo administradores.');
        }

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'tipo' => 'required|in:admin,user',
        ]);

        $usuario = User::findOrFail($id);
        $usuario->update($request->only(['name', 'email', 'tipo']));

        return redirect()->route('admin.usuarios.index')->with('success', 'Usuario actualizado correctamente.');
    }

    /**
     * Elimina un usuario.
     */
    public function destroy($id)
    {
        if (!Auth::check() || Auth::user()->tipo !== 'admin') {
            abort(403, 'Acceso denegado. Solo administradores.');
        }

        $usuario = User::findOrFail($id);
        $usuario->delete();

        return redirect()->route('admin.usuarios.index')->with('success', 'Usuario eliminado correctamente.');
    }

    public function create()
{
    if (!Auth::check() || Auth::user()->tipo !== 'admin') {
        abort(403, 'Acceso denegado. Solo administradores.');
    }

    return view('admin.usuarios.create');
}

/**
 * Almacena un nuevo usuario en la base de datos.
 */
public function store(Request $request)
{
    if (!Auth::check() || Auth::user()->tipo !== 'admin') {
        abort(403, 'Acceso denegado. Solo administradores.');
    }

    $request->validate([
        'name' => 'required|string|max:255',
        'email' => 'required|email|unique:users,email',
        'password' => 'required|string|min:6|confirmed',
        'tipo' => 'required|in:admin,user',
    ]);

    User::create([
        'name' => $request->name,
        'email' => $request->email,
        'password' => bcrypt($request->password),
        'tipo' => $request->tipo,
    ]);

    return redirect()->route('admin.usuarios.index')->with('success', 'Usuario creado correctamente.');
}
}

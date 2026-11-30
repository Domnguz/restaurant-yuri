<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class UsuarioController extends Controller
{
    public function index(): View
    {
        $usuarios = User::withCount('pedidos')
            ->orderByRaw("CASE WHEN role = 'admin' THEN 0 ELSE 1 END")
            ->orderBy('name')
            ->get();

        return view('admin.usuarios.index', compact('usuarios'));
    }

    public function create(): View
    {
        return view('admin.usuarios.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $datos = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:160', 'unique:users,email'],
            'role' => ['required', 'in:admin,mesero'],
            'password' => ['required', 'string', 'min:6', 'confirmed'],
        ]);

        User::create([
            'name' => trim($datos['name']),
            'email' => $datos['email'],
            'role' => $datos['role'],
            'password' => Hash::make($datos['password']),
            'email_verified_at' => now(),
        ]);

        return redirect()
            ->route('admin.usuarios.index')
            ->with('success', 'Usuario creado correctamente.');
    }

    public function edit(User $usuario): View
    {
        return view('admin.usuarios.edit', compact('usuario'));
    }

    public function update(Request $request, User $usuario): RedirectResponse
    {
        $datos = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:160', Rule::unique('users', 'email')->ignore($usuario->id)],
            'role' => ['required', 'in:admin,mesero'],
            'password' => ['nullable', 'string', 'min:6', 'confirmed'],
        ]);

        if ($usuario->role === 'admin' && $datos['role'] !== 'admin' && User::where('role', 'admin')->count() <= 1) {
            throw ValidationException::withMessages([
                'role' => 'No puedes quitar el rol de administrador al único administrador del sistema.',
            ]);
        }

        $actualizacion = [
            'name' => trim($datos['name']),
            'email' => $datos['email'],
            'role' => $datos['role'],
        ];

        if (! empty($datos['password'])) {
            $actualizacion['password'] = Hash::make($datos['password']);
        }

        $usuario->update($actualizacion);

        return redirect()
            ->route('admin.usuarios.index')
            ->with('success', 'Datos y rol del usuario actualizados correctamente.');
    }

    public function destroy(Request $request, User $usuario): RedirectResponse
    {
        if ($request->user()->id === $usuario->id) {
            return redirect()
                ->route('admin.usuarios.index')
                ->with('error', 'No puedes eliminar tu propia cuenta desde este listado.');
        }

        if ($usuario->role === 'admin' && User::where('role', 'admin')->count() <= 1) {
            return redirect()
                ->route('admin.usuarios.index')
                ->with('error', 'No se puede eliminar al único administrador del restaurante.');
        }

        if ($usuario->pedidos()->exists()) {
            return redirect()
                ->route('admin.usuarios.index')
                ->with('error', 'No se puede eliminar este usuario porque tiene pedidos registrados en el historial.');
        }

        $usuario->delete();

        return redirect()
            ->route('admin.usuarios.index')
            ->with('success', 'Usuario eliminado correctamente.');
    }

    public function cerrarSesion(User $usuario): RedirectResponse
    {
        $usuario->clearActiveSession();

        return redirect()
            ->route('admin.usuarios.index')
            ->with('success', 'La sesión activa de '.$usuario->name.' fue liberada correctamente.');
    }
}

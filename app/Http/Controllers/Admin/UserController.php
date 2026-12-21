<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Services\AdminActivityLogger;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class UserController extends Controller
{
    /**
     * Mostrar usuarios registrados.
     */
    public function index(Request $request)
    {
        $query = User::query()->orderBy('id');

        // Los administradores normales solo ven usuarios normales.
        if (!$request->user()->isOwner()) {
            $query->where('role', 'user');
        }

        $users = $query->paginate(15);

        return view('admin.users.index', compact('users'));
    }

    /**
     * Actualizar el rol de un usuario.
     */
    public function updateRole(
        Request $request,
        User $user,
        AdminActivityLogger $activityLogger
    ) {
        $currentUser = $request->user();

        if ($currentUser->is($user)) {
            abort(403, 'No puedes modificar tu propio rol.');
        }

        if (!$currentUser->isOwner()) {
            if ($user->role !== 'user') {
                abort(403, 'Solo el propietario puede modificar administradores.');
            }

            abort(403, 'No tienes permisos para cambiar roles.');
        }

        $validated = $request->validate([
            'role' => ['required', Rule::in(['user', 'admin'])],
        ]);

        $oldRole = $user->role;
        $newRole = $validated['role'];

        if ($oldRole !== $newRole) {
            $user->role = $newRole;
            $user->save();

            $activityLogger->log(
                actor: $currentUser,
                action: 'user.role_updated',
                subjectType: User::class,
                subjectId: $user->id,
                description: "Se cambió el rol de {$user->name}.",
                oldValues: ['role' => $oldRole],
                newValues: ['role' => $newRole]
            );
        }

        return redirect()
            ->route('admin.users.index')
            ->with('success', 'Rol actualizado correctamente.');
    }
}
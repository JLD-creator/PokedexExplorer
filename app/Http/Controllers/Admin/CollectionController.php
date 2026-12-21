<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Collection;
use App\Services\AdminActivityLogger;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;

class CollectionController extends Controller
{
    /**
     * Mostrar las colecciones para moderación.
     */
    public function index(Request $request): View
    {
        $query = Collection::with('user')
            ->withCount('pokemons')
            ->latest();

        // Los administradores normales solo pueden consultar
        // colecciones públicas.
        if (!$request->user()->isOwner()) {
            $query->where('is_public', true);
        }

        $collections = $query->paginate(15);

        return view('admin.collections.index', compact('collections'));
    }

    /**
     * Ocultar una colección pública.
     */
    public function hide(
        Request $request,
        Collection $collection,
        AdminActivityLogger $activityLogger
    ): RedirectResponse {
        abort_unless(
            $collection->is_public,
            403,
            'Solo se pueden ocultar colecciones públicas.'
        );

        $oldHidden = $collection->is_hidden;

        if (!$oldHidden) {
            $collection->update([
                'is_hidden' => true,
            ]);

            $activityLogger->log(
                actor: $request->user(),
                action: 'collection.hidden',
                subjectType: Collection::class,
                subjectId: $collection->id,
                description: "Se ocultó la colección {$collection->name}.",
                oldValues: ['is_hidden' => false],
                newValues: ['is_hidden' => true]
            );
        }

        return redirect()
            ->route('admin.collections.index')
            ->with('success', 'Colección ocultada correctamente.');
    }

    /**
     * Restaurar una colección.
     */
    public function restore(
        Request $request,
        Collection $collection,
        AdminActivityLogger $activityLogger
    ): RedirectResponse {
        abort_unless(
            $collection->is_public,
            403,
            'Esta colección no es pública.'
        );

        $oldHidden = $collection->is_hidden;

        if ($oldHidden) {
            $collection->update([
                'is_hidden' => false,
            ]);

            $activityLogger->log(
                actor: $request->user(),
                action: 'collection.restored',
                subjectType: Collection::class,
                subjectId: $collection->id,
                description: "Se restauró la colección {$collection->name}.",
                oldValues: ['is_hidden' => true],
                newValues: ['is_hidden' => false]
            );
        }

        return redirect()
            ->route('admin.collections.index')
            ->with('success', 'Colección restaurada correctamente.');
    }
}
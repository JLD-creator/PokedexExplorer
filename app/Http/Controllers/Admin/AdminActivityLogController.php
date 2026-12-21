<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AdminActivityLog;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AdminActivityLogController extends Controller
{
    /**
     * Mostrar el historial de actividad administrativa.
     */
    public function index(Request $request): View
    {
        abort_unless(
            $request->user()->isOwner(),
            403,
            'Solo el propietario puede consultar el historial administrativo.'
        );

        $logs = AdminActivityLog::with('user')
            ->latest()
            ->paginate(20);

        return view('admin.activity-logs.index', compact('logs'));
    }
}

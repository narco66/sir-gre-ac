<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class AuditLogController extends Controller
{
    public function index(Request $request): View
    {
        \Gate::authorize('view-audit-logs');

        $query = AuditLog::with(['user'])
            ->latest();

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('auditable_type', 'ilike', "%{$search}%")
                  ->orWhere('event', 'ilike', "%{$search}%");
            });
        }

        if ($request->filled('event')) {
            $query->where('event', $request->event);
        }

        if ($request->filled('auditable_type')) {
            $query->where('auditable_type', $request->auditable_type);
        }

        if ($request->filled('user_id')) {
            $query->where('user_id', $request->user_id);
        }

        if ($request->filled('date_from')) {
            $query->whereDate('created_at', '>=', $request->date_from);
        }

        if ($request->filled('date_to')) {
            $query->whereDate('created_at', '<=', $request->date_to);
        }

        $logs = $query->paginate(50)->withQueryString();

        // Types d'entités auditées
        $auditableTypes = AuditLog::select('auditable_type')
            ->distinct()
            ->pluck('auditable_type')
            ->map(fn($type) => class_basename($type));

        return view('admin.audit.index', [
            'logs' => $logs,
            'events' => ['created', 'updated', 'deleted'],
            'auditableTypes' => $auditableTypes,
        ]);
    }

    public function show(AuditLog $auditLog): View
    {
        \Gate::authorize('view-audit-logs');

        $auditLog->load(['user']);

        return view('admin.audit.show', [
            'log' => $auditLog,
        ]);
    }

    public function export(Request $request): StreamedResponse
    {
        \Gate::authorize('view-audit-logs');

        $query = AuditLog::with(['user'])->latest();

        if ($request->filled('date_from')) {
            $query->whereDate('created_at', '>=', $request->date_from);
        }

        if ($request->filled('date_to')) {
            $query->whereDate('created_at', '<=', $request->date_to);
        }

        return response()->streamDownload(function () use ($query) {
            $output = fopen('php://output', 'w');

            // En-tête
            fputcsv($output, [
                'Date/Heure',
                'Utilisateur',
                'Événement',
                'Type',
                'ID',
                'IP',
                'User Agent',
            ]);

            // Données
            $query->chunk(500, function ($logs) use ($output) {
                foreach ($logs as $log) {
                    fputcsv($output, [
                        $log->created_at->format('Y-m-d H:i:s'),
                        $log->user?->name ?? 'Système',
                        $log->event,
                        class_basename($log->auditable_type),
                        $log->auditable_id,
                        $log->ip_address,
                        $log->user_agent,
                    ]);
                }
            });

            fclose($output);
        }, 'audit-logs-' . now()->format('Y-m-d') . '.csv', [
            'Content-Type' => 'text/csv',
        ]);
    }
}

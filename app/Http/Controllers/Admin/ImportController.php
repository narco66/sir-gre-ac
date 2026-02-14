<?php

namespace App\Http\Controllers\Admin;

use App\Enums\ImportStatus;
use App\Http\Controllers\Controller;
use App\Jobs\ProcessImportBatch;
use App\Models\Dataset;
use App\Models\ImportBatch;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ImportController extends Controller
{
    public function index(Request $request): View
    {
        $this->authorize('viewAny', ImportBatch::class);

        $query = ImportBatch::with(['dataset', 'triggeredBy'])->latest();

        if ($request->filled('dataset_id')) {
            $query->where('dataset_id', $request->dataset_id);
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if (!auth()->user()->hasRole('admin_technical')) {
            $query->whereHas('dataset', function ($q) {
                $q->where('institution_id', auth()->user()->institution_id);
            });
        }

        return view('admin.imports.index', [
            'imports' => $query->paginate(20)->withQueryString(),
            'datasets' => Dataset::orderBy('title')->get(),
            'statuses' => ImportStatus::cases(),
        ]);
    }

    public function create(Request $request): View
    {
        $this->authorize('create', ImportBatch::class);

        return view('admin.imports.create', [
            'datasets' => Dataset::where('institution_id', auth()->user()->institution_id)
                ->orderBy('title')
                ->get(),
            'selectedDataset' => $request->dataset_id ? Dataset::find($request->dataset_id) : null,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $this->authorize('create', ImportBatch::class);

        $validated = $request->validate([
            'dataset_id' => 'required|exists:datasets,id',
            'file' => 'required|file|mimes:csv,xlsx,xls|max:51200',
            'file_format' => 'required|in:csv,excel,xlsx,xls',
            'mapping' => 'nullable|array',
            'skip_header' => 'boolean',
            'date_format' => 'nullable|string|max:50',
        ]);

        $path = $request->file('file')->store('imports', 'local');
        $fileType = $validated['file_format'] === 'excel' ? 'xlsx' : $validated['file_format'];

        $import = ImportBatch::create([
            'dataset_id' => $validated['dataset_id'],
            'triggered_by_user_id' => auth()->id(),
            'file_path' => $path,
            'original_filename' => $request->file('file')->getClientOriginalName(),
            'file_type' => $fileType,
            'status' => ImportStatus::PENDING,
            'import_config' => [
                'mapping' => $validated['mapping'] ?? [],
                'skip_header' => $validated['skip_header'] ?? true,
                'date_format' => $validated['date_format'] ?? 'Y-m-d H:i:s',
            ],
            'rows_total' => 0,
            'rows_processed' => 0,
            'rows_inserted' => 0,
            'rows_updated' => 0,
            'rows_skipped' => 0,
            'rows_error' => 0,
        ]);

        ProcessImportBatch::dispatch($import);

        return redirect()
            ->route('admin.imports.show', $import)
            ->with('success', 'Import demarre. Le traitement est en cours.');
    }

    public function show(ImportBatch $import): View
    {
        $this->authorize('view', $import);
        $import->load(['dataset', 'triggeredBy']);

        return view('admin.imports.show', ['import' => $import]);
    }

    public function cancel(ImportBatch $import): RedirectResponse
    {
        $this->authorize('cancel', $import);

        if ($import->isComplete()) {
            return back()->with('error', 'Cet import est deja termine.');
        }

        $import->update([
            'status' => ImportStatus::CANCELLED,
            'completed_at' => now(),
        ]);

        return back()->with('success', 'Import annule.');
    }

    public function retry(ImportBatch $import): RedirectResponse
    {
        $this->authorize('retry', $import);

        if (!$import->status->isTerminal()) {
            return back()->with('error', 'Cet import est encore en cours.');
        }

        $import->update([
            'status' => ImportStatus::PENDING,
            'rows_processed' => 0,
            'rows_inserted' => 0,
            'rows_updated' => 0,
            'rows_skipped' => 0,
            'rows_error' => 0,
            'error_summary' => null,
            'completed_at' => null,
        ]);

        ProcessImportBatch::dispatch($import);

        return back()->with('success', 'Import relance.');
    }

    public function downloadErrors(ImportBatch $import): StreamedResponse
    {
        $this->authorize('view', $import);

        if (empty($import->error_summary)) {
            abort(404, 'Aucune erreur a telecharger.');
        }

        return response()->streamDownload(function () use ($import) {
            $output = fopen('php://output', 'w');
            fputcsv($output, ['Ligne', 'Colonne', 'Message', 'Valeur']);

            foreach ($import->error_summary as $error) {
                fputcsv($output, [
                    $error['row'] ?? '-',
                    $error['column'] ?? '-',
                    $error['message'] ?? 'Erreur inconnue',
                    $error['value'] ?? '-',
                ]);
            }

            fclose($output);
        }, "import-{$import->id}-errors.csv", ['Content-Type' => 'text/csv']);
    }
}

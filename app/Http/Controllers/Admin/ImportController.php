<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Dataset;
use App\Models\ImportBatch;
use App\Jobs\ProcessImportBatch;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ImportController extends Controller
{
    public function index(Request $request): View
    {
        $this->authorize('viewAny', ImportBatch::class);

        $query = ImportBatch::with(['dataset', 'triggeredBy'])
            ->latest();

        if ($request->filled('dataset_id')) {
            $query->where('dataset_id', $request->dataset_id);
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Filtrer par institution si non admin technique
        if (!auth()->user()->hasRole('admin_technical')) {
            $query->whereHas('dataset', function ($q) {
                $q->where('institution_id', auth()->user()->institution_id);
            });
        }

        $imports = $query->paginate(20)->withQueryString();

        return view('admin.imports.index', [
            'imports' => $imports,
            'datasets' => Dataset::orderBy('title')->get(),
            'statuses' => \App\Enums\ImportStatus::cases(),
        ]);
    }

    public function create(Request $request): View
    {
        $this->authorize('create', ImportBatch::class);

        return view('admin.imports.create', [
            'datasets' => Dataset::where('institution_id', auth()->user()->institution_id)
                ->orWhereHas('institution', fn($q) => $q->whereNull('id'))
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
            'file' => 'required|file|mimes:csv,xlsx,xls|max:51200', // 50MB max
            'file_format' => 'required|in:csv,excel',
            'mapping' => 'nullable|array',
            'skip_header' => 'boolean',
            'date_format' => 'nullable|string|max:50',
        ], [
            'dataset_id.required' => 'Le dataset est obligatoire.',
            'dataset_id.exists' => 'Le dataset sélectionné est invalide.',
            'file.required' => 'Le fichier d’import est obligatoire.',
            'file.file' => 'Le fichier d’import est invalide.',
            'file.mimes' => 'Le fichier doit être au format CSV ou Excel.',
            'file.max' => 'Le fichier ne doit pas dépasser 50 Mo.',
            'file_format.required' => 'Le format de fichier est obligatoire.',
            'file_format.in' => 'Le format de fichier est invalide.',
            'mapping.array' => 'Le mapping doit être un tableau.',
            'skip_header.boolean' => 'Le champ entête doit être un booléen.',
            'date_format.string' => 'Le format de date doit être du texte.',
            'date_format.max' => 'Le format de date ne doit pas dépasser 50 caractères.',
        ]);

        // Stocker le fichier
        $path = $request->file('file')->store('imports', 'local');

        // Créer le batch d'import
        $import = ImportBatch::create([
            'dataset_id' => $validated['dataset_id'],
            'triggered_by_user_id' => auth()->id(),
            'file_path' => $path,
            'file_name' => $request->file('file')->getClientOriginalName(),
            'file_format' => $validated['file_format'],
            'status' => \App\Enums\ImportStatus::PENDING,
            'config' => [
                'mapping' => $validated['mapping'] ?? [],
                'skip_header' => $validated['skip_header'] ?? true,
                'date_format' => $validated['date_format'] ?? 'Y-m-d H:i:s',
            ],
            'rows_total' => 0,
            'rows_processed' => 0,
            'rows_success' => 0,
            'rows_failed' => 0,
        ]);

        // Lancer le job de traitement
        ProcessImportBatch::dispatch($import);

        return redirect()
            ->route('admin.imports.show', $import)
            ->with('success', 'Import démarré. Vous serez notifié une fois le traitement terminé.');
    }

    public function show(ImportBatch $import): View
    {
        $this->authorize('view', $import);

        $import->load(['dataset', 'triggeredBy']);

        return view('admin.imports.show', [
            'import' => $import,
        ]);
    }

    public function cancel(ImportBatch $import): RedirectResponse
    {
        $this->authorize('cancel', $import);

        if ($import->isComplete()) {
            return back()->with('error', 'Cet import est déjà terminé.');
        }

        $import->update([
            'status' => \App\Enums\ImportStatus::CANCELLED,
            'completed_at' => now(),
        ]);

        return back()->with('success', 'Import annulé.');
    }

    public function retry(ImportBatch $import): RedirectResponse
    {
        $this->authorize('retry', $import);

        if (!$import->status->isTerminal()) {
            return back()->with('error', 'Cet import est encore en cours.');
        }

        // Réinitialiser le batch
        $import->update([
            'status' => \App\Enums\ImportStatus::PENDING,
            'rows_processed' => 0,
            'rows_success' => 0,
            'rows_failed' => 0,
            'errors' => null,
            'completed_at' => null,
        ]);

        // Relancer le job
        ProcessImportBatch::dispatch($import);

        return back()->with('success', 'Import relancé.');
    }

    public function downloadErrors(ImportBatch $import): StreamedResponse
    {
        $this->authorize('view', $import);

        if (empty($import->errors)) {
            abort(404, 'Aucune erreur à télécharger.');
        }

        return response()->streamDownload(function () use ($import) {
            $output = fopen('php://output', 'w');

            // En-tête
            fputcsv($output, ['Ligne', 'Colonne', 'Message', 'Valeur']);

            // Erreurs
            foreach ($import->errors as $error) {
                fputcsv($output, [
                    $error['row'] ?? '-',
                    $error['column'] ?? '-',
                    $error['message'] ?? 'Erreur inconnue',
                    $error['value'] ?? '-',
                ]);
            }

            fclose($output);
        }, "import-{$import->id}-errors.csv", [
            'Content-Type' => 'text/csv',
        ]);
    }
}

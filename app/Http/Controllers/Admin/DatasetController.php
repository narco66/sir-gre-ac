<?php

namespace App\Http\Controllers\Admin;

use App\Enums\DataClassification;
use App\Enums\WorkflowState;
use App\Http\Controllers\Controller;
use App\Http\Requests\DatasetRequest;
use App\Models\Dataset;
use App\Models\Institution;
use Illuminate\Http\Request;

/**
 * ContrÃ´leur CRUD pour les Datasets
 */
class DatasetController extends Controller
{
    public function __construct()
    {
        $this->authorizeResource(Dataset::class, 'dataset');
    }

    /**
     * Liste des datasets
     */
    public function index(Request $request)
    {
        $query = Dataset::with(['institution', 'currentMetadata'])
            ->withCount('measurements');

        // Filtres
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('classification')) {
            $query->where('classification', $request->classification);
        }

        if ($request->filled('institution_id')) {
            $query->where('institution_id', $request->institution_id);
        }

        if ($request->filled('search')) {
            $query->search($request->search);
        }

        // Tri
        $sortField = $request->get('sort', 'updated_at');
        $sortDirection = $request->get('direction', 'desc');
        $query->orderBy($sortField, $sortDirection);

        $datasets = $query->paginate(25)->withQueryString();

        $institutions = Institution::active()->orderBy('name')->get();
        $statuses = WorkflowState::cases();
        $classifications = DataClassification::cases();

        return view('admin.datasets.index', compact(
            'datasets',
            'institutions',
            'statuses',
            'classifications'
        ));
    }

    /**
     * Formulaire de crÃ©ation
     */
    public function create()
    {
        $institutions = Institution::active()->orderBy('name')->get();
        $classifications = DataClassification::cases();

        return view('admin.datasets.create', compact('institutions', 'classifications'));
    }

    /**
     * Enregistrement d'un nouveau dataset
     */
    public function store(DatasetRequest $request)
    {
        $dataset = Dataset::create($request->validated());

        // CrÃ©er la premiÃ¨re version de mÃ©tadonnÃ©es
        $dataset->metadataVersions()->create([
            'version' => 1,
            'producer' => $request->input('metadata.producer'),
            'collection_method' => $request->input('metadata.collection_method'),
            'keywords' => $request->input('metadata.keywords', []),
            'created_by' => auth()->id(),
        ]);

        return redirect()
            ->route('admin.datasets.show', $dataset)
            ->with('success', 'Dataset crÃ©Ã© avec succÃ¨s.');
    }

    /**
     * Affichage d'un dataset
     */
    public function show(Dataset $dataset)
    {
        $dataset->load([
            'institution',
            'currentMetadata',
            'metadataVersions' => fn($q) => $q->orderByDesc('version'),
            'importBatches' => fn($q) => $q->orderByDesc('created_at')->limit(10),
            'qualityScores' => fn($q) => $q->orderByDesc('assessed_date')->limit(1),
            'currentWorkflow.actions' => fn($q) => $q->orderByDesc('performed_at'),
            'gisLayers',
        ]);

        // IncrÃ©menter le compteur de vues
        $dataset->incrementViewCount();

        return view('admin.datasets.show', compact('dataset'));
    }

    /**
     * Formulaire d'Ã©dition
     */
    public function edit(Dataset $dataset)
    {
        $institutions = Institution::active()->orderBy('name')->get();
        $classifications = DataClassification::cases();

        $dataset->load('currentMetadata');

        return view('admin.datasets.edit', compact('dataset', 'institutions', 'classifications'));
    }

    /**
     * Mise Ã  jour d'un dataset
     */
    public function update(DatasetRequest $request, Dataset $dataset)
    {
        $dataset->update($request->validated());

        // CrÃ©er une nouvelle version de mÃ©tadonnÃ©es si modifiÃ©es
        if ($request->has('metadata')) {
            $dataset->metadataVersions()->create([
                'version' => $dataset->getNextMetadataVersion(),
                'producer' => $request->input('metadata.producer'),
                'collection_method' => $request->input('metadata.collection_method'),
                'keywords' => $request->input('metadata.keywords', []),
                'created_by' => auth()->id(),
            ]);
        }

        return redirect()
            ->route('admin.datasets.show', $dataset)
            ->with('success', 'Dataset mis Ã  jour avec succÃ¨s.');
    }

    /**
     * Suppression d'un dataset
     */
    public function destroy(Dataset $dataset)
    {
        $dataset->delete();

        return redirect()
            ->route('admin.datasets.index')
            ->with('success', 'Dataset supprimÃ© avec succÃ¨s.');
    }

    /**
     * Export d'un dataset
     */
    public function export(Request $request, Dataset $dataset)
    {
        $this->authorize('export', $dataset);

        $format = $request->get('format', 'csv');

        $dataset->load(['institution', 'currentMetadata']);

        // Récupérer les mesures avec leurs relations
        $measurements = $dataset->measurements()
            ->with(['station', 'parameter', 'unit'])
            ->orderBy('measured_at')
            ->get();

        $filename = "dataset-{$dataset->code}-" . now()->format('Y-m-d');

        if ($format === 'json') {
            return response()->streamDownload(function () use ($dataset, $measurements) {
                echo json_encode([
                    'dataset' => [
                        'code' => $dataset->code,
                        'title' => $dataset->title,
                        'institution' => $dataset->institution?->name,
                        'status' => $dataset->status->value,
                        'exported_at' => now()->toIso8601String(),
                    ],
                    'metadata' => $dataset->currentMetadata?->toArray(),
                    'measurements' => $measurements->map(fn($m) => [
                        'station' => $m->station?->code,
                        'parameter' => $m->parameter?->code,
                        'value' => $m->value,
                        'unit' => $m->unit?->symbol,
                        'measured_at' => $m->measured_at?->toIso8601String(),
                        'quality_flag' => $m->quality_flag,
                    ])->toArray(),
                ], JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
            }, "{$filename}.json", ['Content-Type' => 'application/json']);
        }

        // Export CSV par défaut
        return response()->streamDownload(function () use ($dataset, $measurements) {
            $output = fopen('php://output', 'w');

            // En-tête avec métadonnées
            fputcsv($output, ['# Dataset:', $dataset->title]);
            fputcsv($output, ['# Code:', $dataset->code]);
            fputcsv($output, ['# Institution:', $dataset->institution?->name ?? '-']);
            fputcsv($output, ['# Exporté le:', now()->format('d/m/Y H:i')]);
            fputcsv($output, []);

            // En-tête des colonnes
            fputcsv($output, [
                'Station',
                'Paramètre',
                'Valeur',
                'Unité',
                'Date/Heure',
                'Flag Qualité',
                'Commentaire',
            ]);

            // Données
            foreach ($measurements as $measurement) {
                fputcsv($output, [
                    $measurement->station?->code ?? '-',
                    $measurement->parameter?->code ?? '-',
                    $measurement->value,
                    $measurement->unit?->symbol ?? '-',
                    $measurement->measured_at?->format('Y-m-d H:i:s'),
                    $measurement->quality_flag ?? '-',
                    $measurement->comment ?? '',
                ]);
            }

            fclose($output);
        }, "{$filename}.csv", ['Content-Type' => 'text/csv; charset=UTF-8']);
    }

    /**
     * Data quality issues for a dataset
     */
    public function quality(Dataset $dataset)
    {
        $dataset->load(['institution', 'currentMetadata']);

        $issues = $dataset->qualityIssues()
            ->with('rule')
            ->orderByDesc('created_at')
            ->paginate(20)
            ->withQueryString();

        return view('admin.datasets.quality', [
            'dataset' => $dataset,
            'issues' => $issues,
        ]);
    }

    /**
     * Submit dataset via GET (non recommande)
     */
    public function submitGet(Request $request, Dataset $dataset, \App\Services\WorkflowService $workflowService)
    {
        return $this->submit($request, $dataset, $workflowService);
    }

    /**
     * Submit dataset for validation
     */
    public function submit(Request $request, Dataset $dataset, \App\Services\WorkflowService $workflowService)
    {
        $this->authorize('submit', $dataset);

        try {
            $workflowService->submit($dataset, $request->user(), $request->input('comment'));
            return back()->with('success', 'Dataset soumis pour validation.');
        } catch (\Throwable $e) {
            return back()->with('error', $e->getMessage());
        }
    }

    /**
     * Validate dataset
     */
    public function validateDataset(Request $request, Dataset $dataset, \App\Services\WorkflowService $workflowService)
    {
        $this->authorize('validate', $dataset);

        try {
            $workflowService->validate($dataset, $request->user(), $request->input('comment'));
            return back()->with('success', 'Dataset valide.');
        } catch (\Throwable $e) {
            return back()->with('error', $e->getMessage());
        }
    }

    /**
     * Reject dataset
     */
    public function reject(Request $request, Dataset $dataset, \App\Services\WorkflowService $workflowService)
    {
        $this->authorize('validate', $dataset);

        $validated = $request->validate([
            'comment' => 'required|string|max:500',
        ]);

        try {
            $workflowService->reject($dataset, $request->user(), $validated['comment']);
            return back()->with('success', 'Dataset rejete.');
        } catch (\Throwable $e) {
            return back()->with('error', $e->getMessage());
        }
    }

    /**
     * Publish dataset
     */
    public function publish(Request $request, Dataset $dataset, \App\Services\WorkflowService $workflowService)
    {
        $this->authorize('publish', $dataset);

        try {
            $workflowService->publish($dataset, $request->user(), $request->input('comment'));
            return back()->with('success', 'Dataset publie.');
        } catch (\Throwable $e) {
            return back()->with('error', $e->getMessage());
        }
    }

    /**
     * Retire dataset
     */
    public function retire(Request $request, Dataset $dataset, \App\Services\WorkflowService $workflowService)
    {
        $this->authorize('retire', $dataset);

        try {
            $workflowService->retire($dataset, $request->user(), $request->input('comment'));
            return back()->with('success', 'Dataset retire.');
        } catch (\Throwable $e) {
            return back()->with('error', $e->getMessage());
        }
    }
}


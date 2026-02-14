<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\GisLayer;
use App\Models\GisStyle;
use App\Models\GisStyleVersion;
use App\Services\GeoServerService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class GisStyleController extends Controller
{
    public function __construct(
        private readonly GeoServerService $geoServerService
    ) {}

    public function index(Request $request): View
    {
        abort_unless(auth()->user()?->can('gis_layers.view_any'), 403);

        $query = GisStyle::query()->withCount('versions')->latest();

        if ($request->filled('q')) {
            $term = (string) $request->string('q');
            $query->where(function ($builder) use ($term) {
                $builder->where('name', 'like', "%{$term}%")
                    ->orWhere('code', 'like', "%{$term}%")
                    ->orWhere('geometry_type', 'like', "%{$term}%");
            });
        }

        return view('admin.styles.index', [
            'styles' => $query->paginate(20)->withQueryString(),
        ]);
    }

    public function create(): View
    {
        abort_unless(auth()->user()?->can('gis_layers.update'), 403);

        return view('admin.styles.create', [
            'geometryTypes' => config('sirgre.gis.geometry_types', []),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        abort_unless(auth()->user()?->can('gis_layers.update'), 403);

        $validated = $this->validatePayload($request);

        $style = GisStyle::create($validated);
        $style->createVersion(auth()->id(), ['action' => 'create']);

        return redirect()
            ->route('admin.styles.show', $style)
            ->with('success', 'Style SIG cree avec succes.');
    }

    public function show(Request $request, GisStyle $style): View
    {
        abort_unless(auth()->user()?->can('gis_layers.view_any'), 403);

        $style->load(['versions.creator']);
        $allVersions = $style->versions()->orderByDesc('version')->get();

        $previewLayers = GisLayer::query()
            ->where('status', 'active')
            ->where('wms_enabled', true)
            ->where(function ($query) use ($style) {
                $geometryType = strtoupper((string) $style->geometry_type);
                if ($geometryType === 'GEOMETRY') {
                    return;
                }

                $query->where('geometry_type', $geometryType);
            })
            ->orderBy('name')
            ->get();

        $selectedLayer = $previewLayers->firstWhere('id', $request->integer('preview_layer_id')) ?? $previewLayers->first();

        $selectedBefore = $allVersions->firstWhere('id', $request->integer('before_version_id'));
        if (!$selectedBefore) {
            $selectedBefore = $allVersions->count() > 1 ? $allVersions->values()->get(1) : $allVersions->first();
        }

        $afterVersionRaw = (string) $request->string('after_version_id', 'current');
        $selectedAfter = $afterVersionRaw === 'current'
            ? null
            : $allVersions->firstWhere('id', (int) $afterVersionRaw);

        $beforeXml = $selectedBefore?->sld_content ?? $style->sld_content;
        $afterXml = $selectedAfter?->sld_content ?? $style->sld_content;

        $prettyBeforeXml = $this->prettyXml($beforeXml);
        $prettyAfterXml = $this->prettyXml($afterXml);
        $diffData = $this->buildDiffData($prettyBeforeXml, $prettyAfterXml);

        $previewBeforeUrl = $selectedLayer
            ? $this->buildWmsPreviewUrl($selectedLayer->full_layer_name, $selectedLayer->geoserver_workspace ?: config('geoserver.workspace'), $beforeXml)
            : null;
        $previewAfterUrl = $selectedLayer
            ? $this->buildWmsPreviewUrl($selectedLayer->full_layer_name, $selectedLayer->geoserver_workspace ?: config('geoserver.workspace'), $afterXml)
            : null;

        return view('admin.styles.show', [
            'style' => $style,
            'versions' => $style->versions()->latest('version')->paginate(15),
            'allVersions' => $allVersions,
            'previewLayers' => $previewLayers,
            'selectedLayer' => $selectedLayer,
            'selectedBefore' => $selectedBefore,
            'selectedAfter' => $selectedAfter,
            'previewBeforeUrl' => $previewBeforeUrl,
            'previewAfterUrl' => $previewAfterUrl,
            'prettyBeforeXml' => $prettyBeforeXml,
            'prettyAfterXml' => $prettyAfterXml,
            'xmlDiff' => $diffData['unified'],
            'xmlDiffSideBySide' => $diffData['side_by_side'],
            'geoserverUrl' => rtrim((string) config('geoserver.url'), '/'),
            'workspace' => (string) config('geoserver.workspace'),
        ]);
    }

    public function exportDiff(Request $request, GisStyle $style)
    {
        abort_unless(auth()->user()?->can('gis_layers.view_any'), 403);

        $allVersions = $style->versions()->orderByDesc('version')->get();

        $selectedBefore = $allVersions->firstWhere('id', $request->integer('before_version_id'));
        if (!$selectedBefore) {
            $selectedBefore = $allVersions->count() > 1 ? $allVersions->values()->get(1) : $allVersions->first();
        }

        $afterVersionRaw = (string) $request->string('after_version_id', 'current');
        $selectedAfter = $afterVersionRaw === 'current'
            ? null
            : $allVersions->firstWhere('id', (int) $afterVersionRaw);

        $beforeXml = $selectedBefore?->sld_content ?? $style->sld_content;
        $afterXml = $selectedAfter?->sld_content ?? $style->sld_content;

        $diffData = $this->buildDiffData($this->prettyXml($beforeXml), $this->prettyXml($afterXml));
        $diffText = $this->renderUnifiedDiffAsText($diffData['unified']);

        $filename = sprintf(
            '%s_diff_v%s_to_%s.diff',
            $style->code,
            $selectedBefore?->version ?? 'current',
            $selectedAfter?->version ?? 'current'
        );

        return response($diffText, 200, [
            'Content-Type' => 'text/plain; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
        ]);
    }

    public function edit(GisStyle $style): View
    {
        abort_unless(auth()->user()?->can('gis_layers.update'), 403);

        return view('admin.styles.edit', [
            'style' => $style,
            'geometryTypes' => config('sirgre.gis.geometry_types', []),
        ]);
    }

    public function update(Request $request, GisStyle $style): RedirectResponse
    {
        abort_unless(auth()->user()?->can('gis_layers.update'), 403);

        $validated = $this->validatePayload($request, $style);
        $beforeHash = $style->currentHash();

        $style->update($validated);

        if ($beforeHash !== $style->fresh()->currentHash()) {
            $style->fresh()->createVersion(auth()->id(), ['action' => 'update']);
        }

        return redirect()
            ->route('admin.styles.show', $style)
            ->with('success', 'Style SIG mis a jour.');
    }

    public function destroy(GisStyle $style): RedirectResponse
    {
        abort_unless(auth()->user()?->can('gis_layers.delete'), 403);

        $style->delete();

        return redirect()
            ->route('admin.styles.index')
            ->with('success', 'Style SIG supprime.');
    }

    public function publish(GisStyle $style): RedirectResponse
    {
        abort_unless(auth()->user()?->can('gis_layers.sync'), 403);

        if (!$this->geoServerService->ensureStyle($style)) {
            return back()->with('error', 'Echec publication style vers GeoServer.');
        }

        return back()->with('success', 'Style publie sur GeoServer.');
    }

    public function rollback(GisStyle $style, GisStyleVersion $version): RedirectResponse
    {
        abort_unless(auth()->user()?->can('gis_layers.update'), 403);

        if ($version->gis_style_id !== $style->id) {
            abort(404);
        }

        $style->update([
            'sld_content' => $version->sld_content,
        ]);

        $style->createVersion(auth()->id(), [
            'action' => 'rollback',
            'source_version' => $version->version,
        ]);

        return back()->with('success', "Rollback effectue vers la version {$version->version}.");
    }

    private function validatePayload(Request $request, ?GisStyle $existing = null): array
    {
        $codeRule = 'unique:gis_styles,code';
        if ($existing) {
            $codeRule .= ',' . $existing->id;
        }

        return $request->validate([
            'code' => ['required', 'string', 'max:50', $codeRule],
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'geometry_type' => 'required|string|max:30',
            'sld_content' => [
                'required',
                'string',
                function (string $attribute, mixed $value, \Closure $fail) {
                    $doc = new \DOMDocument();
                    if (!is_string($value) || !$doc->loadXML($value)) {
                        $fail('Le contenu SLD doit etre un XML valide.');
                    }
                },
            ],
            'preview_config' => 'nullable|array',
            'is_default' => 'nullable|boolean',
            'is_active' => 'nullable|boolean',
        ]);
    }

    private function buildWmsPreviewUrl(string $fullLayerName, string $workspace, string $sldBody): string
    {
        $baseUrl = rtrim((string) config('geoserver.url'), '/');

        return "{$baseUrl}/{$workspace}/wms?" . http_build_query([
            'service' => 'WMS',
            'version' => '1.1.1',
            'request' => 'GetMap',
            'layers' => $fullLayerName,
            'bbox' => '-20,-15,35,25',
            'width' => 900,
            'height' => 450,
            'srs' => 'EPSG:4326',
            'format' => 'image/png',
            'transparent' => 'true',
            'SLD_BODY' => $sldBody,
        ]);
    }

    /**
     * @param  array<int, array{type:string,line:string,before_line:?int,after_line:?int,skipped?:int}>  $rows
     */
    private function renderUnifiedDiffAsText(array $rows): string
    {
        $lines = [];
        foreach ($rows as $row) {
            $prefix = match ($row['type']) {
                'added' => '+',
                'removed' => '-',
                'skipped' => '~',
                default => ' ',
            };

            $before = str_pad((string) ($row['before_line'] ?? ''), 5, ' ', STR_PAD_LEFT);
            $after = str_pad((string) ($row['after_line'] ?? ''), 5, ' ', STR_PAD_LEFT);
            $line = $row['line'];

            if ($row['type'] === 'skipped' && isset($row['skipped'])) {
                $line = "... {$row['skipped']} lignes identiques masquees ...";
            }

            $lines[] = "{$prefix} {$before} {$after} {$line}";
        }

        return implode("\n", $lines) . "\n";
    }

    private function prettyXml(string $xml): string
    {
        $doc = new \DOMDocument('1.0', 'UTF-8');
        $doc->preserveWhiteSpace = false;
        $doc->formatOutput = true;

        if (@$doc->loadXML($xml)) {
            return trim((string) $doc->saveXML());
        }

        return trim($xml);
    }

    /**
     * @return array{
     *   unified: array<int, array{type:string,line:string,before_line:?int,after_line:?int,skipped?:int}>,
     *   side_by_side: array<int, array{type:string,before_line:?int,before_text:string,after_line:?int,after_text:string,skipped?:int}>
     * }
     */
    private function buildDiffData(string $before, string $after): array
    {
        $a = preg_split("/\r\n|\n|\r/", $before) ?: [];
        $b = preg_split("/\r\n|\n|\r/", $after) ?: [];
        $n = count($a);
        $m = count($b);

        $lcs = array_fill(0, $n + 1, array_fill(0, $m + 1, 0));
        for ($i = $n - 1; $i >= 0; $i--) {
            for ($j = $m - 1; $j >= 0; $j--) {
                if ($a[$i] === $b[$j]) {
                    $lcs[$i][$j] = $lcs[$i + 1][$j + 1] + 1;
                } else {
                    $lcs[$i][$j] = max($lcs[$i + 1][$j], $lcs[$i][$j + 1]);
                }
            }
        }

        $i = 0;
        $j = 0;
        $beforeLine = 1;
        $afterLine = 1;
        $unified = [];
        $sideBySide = [];

        while ($i < $n && $j < $m) {
            if ($a[$i] === $b[$j]) {
                $unified[] = [
                    'type' => 'same',
                    'line' => $a[$i],
                    'before_line' => $beforeLine,
                    'after_line' => $afterLine,
                ];
                $sideBySide[] = [
                    'type' => 'same',
                    'before_line' => $beforeLine,
                    'before_text' => $a[$i],
                    'after_line' => $afterLine,
                    'after_text' => $b[$j],
                ];
                $i++;
                $j++;
                $beforeLine++;
                $afterLine++;
                continue;
            }

            if ($lcs[$i + 1][$j] >= $lcs[$i][$j + 1]) {
                $unified[] = [
                    'type' => 'removed',
                    'line' => $a[$i],
                    'before_line' => $beforeLine,
                    'after_line' => null,
                ];
                $sideBySide[] = [
                    'type' => 'removed',
                    'before_line' => $beforeLine,
                    'before_text' => $a[$i],
                    'after_line' => null,
                    'after_text' => '',
                ];
                $i++;
                $beforeLine++;
            } else {
                $unified[] = [
                    'type' => 'added',
                    'line' => $b[$j],
                    'before_line' => null,
                    'after_line' => $afterLine,
                ];
                $sideBySide[] = [
                    'type' => 'added',
                    'before_line' => null,
                    'before_text' => '',
                    'after_line' => $afterLine,
                    'after_text' => $b[$j],
                ];
                $j++;
                $afterLine++;
            }
        }

        while ($i < $n) {
            $unified[] = [
                'type' => 'removed',
                'line' => $a[$i],
                'before_line' => $beforeLine,
                'after_line' => null,
            ];
            $sideBySide[] = [
                'type' => 'removed',
                'before_line' => $beforeLine,
                'before_text' => $a[$i],
                'after_line' => null,
                'after_text' => '',
            ];
            $i++;
            $beforeLine++;
        }

        while ($j < $m) {
            $unified[] = [
                'type' => 'added',
                'line' => $b[$j],
                'before_line' => null,
                'after_line' => $afterLine,
            ];
            $sideBySide[] = [
                'type' => 'added',
                'before_line' => null,
                'before_text' => '',
                'after_line' => $afterLine,
                'after_text' => $b[$j],
            ];
            $j++;
            $afterLine++;
        }

        return [
            'unified' => $this->collapseStableSections($unified),
            'side_by_side' => $this->collapseStableSectionsSideBySide($sideBySide),
        ];
    }

    /**
     * @param  array<int, array{type:string,line:string,before_line:?int,after_line:?int}>  $rows
     * @return array<int, array{type:string,line:string,before_line:?int,after_line:?int,skipped?:int}>
     */
    private function collapseStableSections(array $rows): array
    {
        $context = 2;
        $collapsed = [];
        $i = 0;
        $count = count($rows);

        while ($i < $count) {
            if ($rows[$i]['type'] !== 'same') {
                $collapsed[] = $rows[$i];
                $i++;
                continue;
            }

            $start = $i;
            while ($i < $count && $rows[$i]['type'] === 'same') {
                $i++;
            }
            $end = $i - 1;
            $sameCount = $end - $start + 1;

            if ($sameCount <= ($context * 2 + 1)) {
                for ($k = $start; $k <= $end; $k++) {
                    $collapsed[] = $rows[$k];
                }
                continue;
            }

            for ($k = $start; $k < $start + $context; $k++) {
                $collapsed[] = $rows[$k];
            }

            $collapsed[] = [
                'type' => 'skipped',
                'line' => '... lignes identiques masquees ...',
                'before_line' => null,
                'after_line' => null,
                'skipped' => $sameCount - ($context * 2),
            ];

            for ($k = $end - $context + 1; $k <= $end; $k++) {
                $collapsed[] = $rows[$k];
            }
        }

        return $collapsed;
    }

    /**
     * @param  array<int, array{type:string,before_line:?int,before_text:string,after_line:?int,after_text:string}>  $rows
     * @return array<int, array{type:string,before_line:?int,before_text:string,after_line:?int,after_text:string,skipped?:int}>
     */
    private function collapseStableSectionsSideBySide(array $rows): array
    {
        $context = 2;
        $collapsed = [];
        $i = 0;
        $count = count($rows);

        while ($i < $count) {
            if ($rows[$i]['type'] !== 'same') {
                $collapsed[] = $rows[$i];
                $i++;
                continue;
            }

            $start = $i;
            while ($i < $count && $rows[$i]['type'] === 'same') {
                $i++;
            }
            $end = $i - 1;
            $sameCount = $end - $start + 1;

            if ($sameCount <= ($context * 2 + 1)) {
                for ($k = $start; $k <= $end; $k++) {
                    $collapsed[] = $rows[$k];
                }
                continue;
            }

            for ($k = $start; $k < $start + $context; $k++) {
                $collapsed[] = $rows[$k];
            }

            $collapsed[] = [
                'type' => 'skipped',
                'before_line' => null,
                'before_text' => '... lignes identiques masquees ...',
                'after_line' => null,
                'after_text' => '... lignes identiques masquees ...',
                'skipped' => $sameCount - ($context * 2),
            ];

            for ($k = $end - $context + 1; $k <= $end; $k++) {
                $collapsed[] = $rows[$k];
            }
        }

        return $collapsed;
    }
}

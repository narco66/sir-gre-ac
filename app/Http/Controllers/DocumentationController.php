<?php

namespace App\Http\Controllers;

use Illuminate\View\View;

class DocumentationController extends Controller
{
    /**
     * Slug aliases for English-friendly URLs.
     */
    private array $slugAliases = [
        'submission' => 'soumission-dataset',
        'metadata' => 'modele-metadonnees',
        'validation' => 'validation-qualite',
        'api' => 'guide-api',
    ];

    public function index(): View
    {
        return view('public.documentation', [
            'guides' => $this->guides(),
        ]);
    }

    public function show(string $guide): View
    {
        // Resolve alias to canonical slug
        $slug = $this->slugAliases[$guide] ?? $guide;

        $guides = $this->guides();
        $current = collect($guides)->firstWhere('slug', $slug);

        if (! $current) {
            abort(404);
        }

        // Get related guides (all except current)
        $relatedGuides = collect($guides)->filter(fn ($g) => $g['slug'] !== $slug)->values()->all();

        return view('public.documentation-guide', [
            'guide' => $current,
            'relatedGuides' => $relatedGuides,
        ]);
    }

    public function download(string $guide)
    {
        $slug = $this->slugAliases[$guide] ?? $guide;

        $guides = $this->guides();
        $current = collect($guides)->firstWhere('slug', $slug);

        if (! $current || empty($current['downloadable'])) {
            abort(404);
        }

        $file = public_path("docs/{$slug}.pdf");
        if (! file_exists($file)) {
            abort(404);
        }

        return response()->download($file, "{$slug}.pdf");
    }

    private function guides(): array
    {
        return [
            [
                'slug' => 'soumission-dataset',
                'key' => 'submission',
                'icon' => 'upload',
                'color' => 'blue',
                'title' => __('portal.documentation.guides.pages.submission.title'),
                'intro' => __('portal.documentation.guides.pages.submission.intro'),
                'version' => '2.0',
                'updated' => '2025-01-15',
                'sections' => $this->getSubmissionSections(),
                'cta' => __('portal.documentation.guides.pages.submission.cta'),
                'downloadable' => true,
            ],
            [
                'slug' => 'modele-metadonnees',
                'key' => 'metadata',
                'icon' => 'document-text',
                'color' => 'emerald',
                'title' => __('portal.documentation.guides.pages.metadata.title'),
                'intro' => __('portal.documentation.guides.pages.metadata.intro'),
                'version' => '1.5',
                'updated' => '2025-01-10',
                'sections' => $this->getMetadataSections(),
                'cta' => __('portal.documentation.guides.pages.metadata.cta'),
                'downloadable' => true,
            ],
            [
                'slug' => 'validation-qualite',
                'key' => 'validation',
                'icon' => 'check-badge',
                'color' => 'amber',
                'title' => __('portal.documentation.guides.pages.validation.title'),
                'intro' => __('portal.documentation.guides.pages.validation.intro'),
                'version' => '1.2',
                'updated' => '2025-01-08',
                'sections' => $this->getValidationSections(),
                'cta' => __('portal.documentation.guides.pages.validation.cta'),
                'downloadable' => true,
            ],
            [
                'slug' => 'guide-api',
                'key' => 'api',
                'icon' => 'code-bracket',
                'color' => 'violet',
                'title' => __('portal.documentation.guides.pages.api.title'),
                'intro' => __('portal.documentation.guides.pages.api.intro'),
                'version' => '3.1',
                'updated' => '2025-01-20',
                'sections' => $this->getApiSections(),
                'cta' => __('portal.documentation.guides.pages.api.cta'),
                'downloadable' => true,
            ],
        ];
    }

    private function getSubmissionSections(): array
    {
        return [
            [
                'id' => 'prerequisites',
                'title' => __('portal.docs.submission.sections.prerequisites.title'),
                'icon' => 'clipboard-document-check',
                'content' => __('portal.docs.submission.sections.prerequisites.content'),
                'items' => __('portal.docs.submission.sections.prerequisites.items'),
            ],
            [
                'id' => 'formats',
                'title' => __('portal.docs.submission.sections.formats.title'),
                'icon' => 'document-duplicate',
                'content' => __('portal.docs.submission.sections.formats.content'),
                'table' => [
                    'headers' => ['Format', 'Extension', 'Taille max', 'Usage'],
                    'rows' => [
                        ['CSV', '.csv', '100 Mo', 'Donnees tabulaires'],
                        ['GeoJSON', '.geojson', '50 Mo', 'Donnees spatiales'],
                        ['Shapefile', '.shp (zip)', '200 Mo', 'Couches SIG'],
                        ['Excel', '.xlsx', '50 Mo', 'Donnees structurees'],
                        ['NetCDF', '.nc', '500 Mo', 'Donnees climatiques'],
                    ],
                ],
            ],
            [
                'id' => 'process',
                'title' => __('portal.docs.submission.sections.process.title'),
                'icon' => 'arrow-path',
                'content' => __('portal.docs.submission.sections.process.content'),
                'steps' => __('portal.docs.submission.sections.process.steps'),
            ],
            [
                'id' => 'quality',
                'title' => __('portal.docs.submission.sections.quality.title'),
                'icon' => 'shield-check',
                'content' => __('portal.docs.submission.sections.quality.content'),
                'items' => __('portal.docs.submission.sections.quality.items'),
            ],
            [
                'id' => 'tracking',
                'title' => __('portal.docs.submission.sections.tracking.title'),
                'icon' => 'eye',
                'content' => __('portal.docs.submission.sections.tracking.content'),
                'statuses' => [
                    ['name' => 'DRAFT', 'color' => 'slate', 'desc' => 'Brouillon en preparation'],
                    ['name' => 'PROPOSED', 'color' => 'blue', 'desc' => 'Soumis pour validation'],
                    ['name' => 'IN_REVIEW', 'color' => 'amber', 'desc' => 'En cours d\'examen'],
                    ['name' => 'VALIDATED', 'color' => 'emerald', 'desc' => 'Valide, pret a publier'],
                    ['name' => 'PUBLISHED', 'color' => 'green', 'desc' => 'Publie et accessible'],
                    ['name' => 'REJECTED', 'color' => 'red', 'desc' => 'Refuse, corrections requises'],
                ],
            ],
        ];
    }

    private function getMetadataSections(): array
    {
        return [
            [
                'id' => 'overview',
                'title' => __('portal.docs.metadata.sections.overview.title'),
                'icon' => 'information-circle',
                'content' => __('portal.docs.metadata.sections.overview.content'),
            ],
            [
                'id' => 'mandatory',
                'title' => __('portal.docs.metadata.sections.mandatory.title'),
                'icon' => 'exclamation-triangle',
                'content' => __('portal.docs.metadata.sections.mandatory.content'),
                'fields' => [
                    ['name' => 'title', 'type' => 'string', 'required' => true, 'desc' => 'Titre du jeu de donnees'],
                    ['name' => 'description', 'type' => 'text', 'required' => true, 'desc' => 'Description detaillee'],
                    ['name' => 'keywords', 'type' => 'array', 'required' => true, 'desc' => 'Mots-cles (min. 3)'],
                    ['name' => 'spatial_coverage', 'type' => 'geometry', 'required' => true, 'desc' => 'Emprise spatiale'],
                    ['name' => 'temporal_coverage', 'type' => 'daterange', 'required' => true, 'desc' => 'Periode couverte'],
                    ['name' => 'license', 'type' => 'enum', 'required' => true, 'desc' => 'Licence de diffusion'],
                    ['name' => 'contact_email', 'type' => 'email', 'required' => true, 'desc' => 'Email du responsable'],
                ],
            ],
            [
                'id' => 'optional',
                'title' => __('portal.docs.metadata.sections.optional.title'),
                'icon' => 'plus-circle',
                'content' => __('portal.docs.metadata.sections.optional.content'),
                'fields' => [
                    ['name' => 'lineage', 'type' => 'text', 'required' => false, 'desc' => 'Historique de production'],
                    ['name' => 'accuracy', 'type' => 'number', 'required' => false, 'desc' => 'Precision spatiale (m)'],
                    ['name' => 'update_frequency', 'type' => 'enum', 'required' => false, 'desc' => 'Frequence de MAJ'],
                    ['name' => 'access_constraints', 'type' => 'text', 'required' => false, 'desc' => 'Restrictions d\'acces'],
                    ['name' => 'related_resources', 'type' => 'array', 'required' => false, 'desc' => 'Ressources liees'],
                ],
            ],
            [
                'id' => 'iso19115',
                'title' => __('portal.docs.metadata.sections.iso19115.title'),
                'icon' => 'globe-alt',
                'content' => __('portal.docs.metadata.sections.iso19115.content'),
                'items' => __('portal.docs.metadata.sections.iso19115.items'),
            ],
            [
                'id' => 'best-practices',
                'title' => __('portal.docs.metadata.sections.best_practices.title'),
                'icon' => 'light-bulb',
                'content' => __('portal.docs.metadata.sections.best_practices.content'),
                'items' => __('portal.docs.metadata.sections.best_practices.items'),
            ],
        ];
    }

    private function getValidationSections(): array
    {
        return [
            [
                'id' => 'overview',
                'title' => __('portal.docs.validation.sections.overview.title'),
                'icon' => 'information-circle',
                'content' => __('portal.docs.validation.sections.overview.content'),
            ],
            [
                'id' => 'automatic',
                'title' => __('portal.docs.validation.sections.automatic.title'),
                'icon' => 'cpu-chip',
                'content' => __('portal.docs.validation.sections.automatic.content'),
                'checks' => [
                    ['name' => 'Schema', 'desc' => 'Verification de la structure et des types de champs'],
                    ['name' => 'Completude', 'desc' => 'Verification des champs obligatoires'],
                    ['name' => 'Coherence', 'desc' => 'Verification des plages de valeurs'],
                    ['name' => 'Doublons', 'desc' => 'Detection des enregistrements dupliques'],
                    ['name' => 'Spatial', 'desc' => 'Validation des geometries et projections'],
                    ['name' => 'Temporel', 'desc' => 'Coherence des dates et periodes'],
                ],
            ],
            [
                'id' => 'manual',
                'title' => __('portal.docs.validation.sections.manual.title'),
                'icon' => 'user-group',
                'content' => __('portal.docs.validation.sections.manual.content'),
                'items' => __('portal.docs.validation.sections.manual.items'),
            ],
            [
                'id' => 'workflow',
                'title' => __('portal.docs.validation.sections.workflow.title'),
                'icon' => 'arrow-path',
                'content' => __('portal.docs.validation.sections.workflow.content'),
                'workflow' => [
                    ['state' => 'Soumission', 'actor' => 'Contributeur', 'action' => 'Depot du dataset'],
                    ['state' => 'Controle auto', 'actor' => 'Systeme', 'action' => 'Verification technique'],
                    ['state' => 'Revue metier', 'actor' => 'Validateur', 'action' => 'Analyse qualitative'],
                    ['state' => 'Decision', 'actor' => 'Administrateur', 'action' => 'Approbation/Rejet'],
                    ['state' => 'Publication', 'actor' => 'Systeme', 'action' => 'Mise en ligne'],
                ],
            ],
            [
                'id' => 'quality-scores',
                'title' => __('portal.docs.validation.sections.quality_scores.title'),
                'icon' => 'chart-bar',
                'content' => __('portal.docs.validation.sections.quality_scores.content'),
                'dimensions' => [
                    ['name' => 'Validite', 'weight' => '20%', 'desc' => 'Conformite au schema'],
                    ['name' => 'Completude', 'weight' => '25%', 'desc' => 'Taux de remplissage'],
                    ['name' => 'Coherence', 'weight' => '20%', 'desc' => 'Integrite des relations'],
                    ['name' => 'Actualite', 'weight' => '15%', 'desc' => 'Fraicheur des donnees'],
                    ['name' => 'Precision', 'weight' => '20%', 'desc' => 'Exactitude spatiale'],
                ],
            ],
        ];
    }

    private function getApiSections(): array
    {
        return [
            [
                'id' => 'overview',
                'title' => __('portal.docs.api.sections.overview.title'),
                'icon' => 'information-circle',
                'content' => __('portal.docs.api.sections.overview.content'),
                'features' => __('portal.docs.api.sections.overview.features'),
            ],
            [
                'id' => 'authentication',
                'title' => __('portal.docs.api.sections.authentication.title'),
                'icon' => 'key',
                'content' => __('portal.docs.api.sections.authentication.content'),
                'code' => [
                    'language' => 'bash',
                    'example' => "curl -H \"Authorization: Bearer YOUR_API_KEY\" \\\n     -H \"Accept: application/json\" \\\n     https://api.sir-gre-ac.org/v1/datasets",
                ],
            ],
            [
                'id' => 'endpoints',
                'title' => __('portal.docs.api.sections.endpoints.title'),
                'icon' => 'link',
                'content' => __('portal.docs.api.sections.endpoints.content'),
                'endpoints' => [
                    ['method' => 'GET', 'path' => '/v1/datasets', 'desc' => 'Liste des jeux de donnees'],
                    ['method' => 'GET', 'path' => '/v1/datasets/{id}', 'desc' => 'Detail d\'un dataset'],
                    ['method' => 'GET', 'path' => '/v1/stations', 'desc' => 'Liste des stations'],
                    ['method' => 'GET', 'path' => '/v1/stations/{id}/measurements', 'desc' => 'Mesures d\'une station'],
                    ['method' => 'GET', 'path' => '/v1/basins', 'desc' => 'Liste des bassins'],
                    ['method' => 'GET', 'path' => '/v1/indicators', 'desc' => 'Indicateurs regionaux'],
                    ['method' => 'POST', 'path' => '/v1/datasets', 'desc' => 'Creer un dataset (auth)'],
                ],
            ],
            [
                'id' => 'filtering',
                'title' => __('portal.docs.api.sections.filtering.title'),
                'icon' => 'funnel',
                'content' => __('portal.docs.api.sections.filtering.content'),
                'params' => [
                    ['name' => 'page', 'type' => 'int', 'desc' => 'Numero de page (defaut: 1)'],
                    ['name' => 'per_page', 'type' => 'int', 'desc' => 'Elements par page (max: 100)'],
                    ['name' => 'sort', 'type' => 'string', 'desc' => 'Champ de tri (ex: -created_at)'],
                    ['name' => 'filter[field]', 'type' => 'mixed', 'desc' => 'Filtrage par champ'],
                    ['name' => 'include', 'type' => 'string', 'desc' => 'Relations a inclure'],
                    ['name' => 'fields[type]', 'type' => 'string', 'desc' => 'Champs a retourner'],
                ],
                'code' => [
                    'language' => 'bash',
                    'example' => "# Filtrer les datasets par bassin et trier par date\ncurl \"https://api.sir-gre-ac.org/v1/datasets?filter[basin_id]=1&sort=-updated_at&per_page=20\"",
                ],
            ],
            [
                'id' => 'rate-limits',
                'title' => __('portal.docs.api.sections.rate_limits.title'),
                'icon' => 'clock',
                'content' => __('portal.docs.api.sections.rate_limits.content'),
                'limits' => [
                    ['tier' => 'Public', 'requests' => '100/heure', 'burst' => '10/min'],
                    ['tier' => 'Authentifie', 'requests' => '1000/heure', 'burst' => '60/min'],
                    ['tier' => 'Partenaire', 'requests' => '10000/heure', 'burst' => '300/min'],
                ],
            ],
            [
                'id' => 'errors',
                'title' => __('portal.docs.api.sections.errors.title'),
                'icon' => 'exclamation-circle',
                'content' => __('portal.docs.api.sections.errors.content'),
                'codes' => [
                    ['code' => '400', 'name' => 'Bad Request', 'desc' => 'Requete mal formee'],
                    ['code' => '401', 'name' => 'Unauthorized', 'desc' => 'Authentification requise'],
                    ['code' => '403', 'name' => 'Forbidden', 'desc' => 'Acces refuse'],
                    ['code' => '404', 'name' => 'Not Found', 'desc' => 'Ressource introuvable'],
                    ['code' => '429', 'name' => 'Too Many Requests', 'desc' => 'Limite de taux depassee'],
                    ['code' => '500', 'name' => 'Server Error', 'desc' => 'Erreur interne'],
                ],
            ],
        ];
    }
}

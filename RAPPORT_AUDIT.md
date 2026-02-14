# RAPPORT_AUDIT.md

## Phase A - Audit structure de l'existant SIR-GRE-AC

Date d'audit: 2026-02-13  
Périmètre: dépôt `C:\laragon\www\SIR-GRE-AC`

## 1) Synthèse exécutive

L'application est une base Laravel 12 + PostgreSQL/PostGIS déjà orientée SIG, avec:
- migrations PostGIS et géométries (`stations`, `basins`, `sub_basins`, `river_segments`, `admin_units`, `infrastructures`),
- stack cartographique Leaflet déjà intégrée,
- module `gis_layers` + `gis_styles`,
- service GeoServer + commande de synchronisation,
- RBAC Spatie + policies + audit log + workflow datasets.

Le niveau global est **fonctionnel mais partiel**, avec un point critique: **décalages structurels entre schéma DB et code applicatif sur des modules clés (GIS/API/import)**. Avant toute extension SIG, une passe de stabilisation est nécessaire pour éviter de casser l'existant.

## 2) Constat critique (bloquants)

1. **Décalage modèle/migration sur `gis_layers`**
- La migration crée des colonnes `code`, `source_table`, `status`, `geoserver_layer_name`, etc.
- Plusieurs contrôleurs/resources utilisent `layer_name`, `layer_type`, `is_active`, `geoserver_published`, `style_name`, `table_name` (non alignés).
- Impact: risque d'erreurs runtime, sync GeoServer fragile, API couches incohérente.

2. **Décalage modèle/migration sur `import_batches`**
- Migration/modèle: `original_filename`, `file_type`, `import_config`, `rows_inserted`, `rows_error`, etc.
- Contrôleur/job/tests utilisent `file_name`, `file_format`, `config`, `rows_success`, `rows_failed`, `errors`.
- Impact: import partiellement cassé, forte dette technique avant extension SHP/GeoJSON/GPKG.

3. **Incohérences API stations/datasets**
- Usage de `is_active` côté API stations alors que le modèle persiste surtout `status`.
- Appels `withCount('stations')` et `->stations()` sur `Dataset` sans relation explicite disponible.
- Impact: endpoints potentiellement instables pour tableaux de bord et cartes avancées.

## 3) Architecture observée

- Backend: Laravel 12, PHP 8.3, Sanctum, Spatie Permission, jobs/queues.
- DB: PostgreSQL + PostGIS activé via migration et init Docker.
- SIG serveur: GeoServer présent en Docker, config dédiée (`config/geoserver.php`), commande `sirgre:geoserver:sync`.
- Front carto: Leaflet + markercluster (pas OpenLayers).
- UI carto existante: carte publique unique `public.map` avec WMS toggles et marqueurs stations.
- Gouvernance: workflow dataset (draft -> ... -> published), audit log immuable (triggers DB + modèle).

## 4) Matrice d'évaluation des dispositions

| Disposition | Existant | Fichiers concernés | Manques | Risques | Actions |
|---|---|---|---|---|---|
| Référentiels pays | Oui | `database/migrations/2024_01_01_000015_create_countries_table.php`, `database/seeders/CountriesSeeder.php` | Géométrie pays absente | Limites pays indisponibles en carte native DB | Ajouter `geom MULTIPOLYGON` + index GIST + seed géométries |
| Divisions admin hiérarchiques | Oui | `database/migrations/2024_01_01_000020_create_admin_units_table.php`, `database/seeders/GeographySeeder.php` | Géométries non seedées | couches admin vides en carto | importer contours admin réels |
| Bassins hydro | Oui | `database/migrations/2024_01_01_000025_create_basins_tables.php`, `database/seeders/BasinsSeeder.php` | pas d’emprises seedées | publication carto limitée | charger géométries officielles |
| Réseau hydro (cours d'eau) | Partiel | `river_segments` migration + seeder | géométries non seedées | couche vide malgré structure prête | charger hydrographie réelle + QA topo |
| Corridors/sites/aires spécifiques | Non | n/a | tables et UI absentes | besoins institutionnels non couverts | ajouter modèle + couches + pages |
| Zones de risques de référence | Non | n/a | tables `type_risque/risque_zone` absentes | incapacité de suivi multi-risques | implémenter modèle spatial risques |
| Stations hydrométriques | Oui | `stations` migration/modèle, seeders, API | popup métier enrichi manquant (dernière mesure/alerte) | valeur décisionnelle limitée | enrichir API/joins temps réel |
| Pluviométrie | Partiel | `StationType`, `measurements` | pas de module dédié pluie | confusion hydrométrie/pluie | vues et KPI spécialisés |
| Qualité de l’eau | Partiel | `measurements`, `quality_rules`, `quality_results` | pas de carte qualité dédiée | lecture terrain insuffisante | couches qualité + légende seuils |
| Nappes/aquifères | Non | n/a | table/couche/page absentes | lacune stratégique eaux souterraines | créer `nappe_aquifere` + publication |
| Ouvrages hydrauliques | Oui | `infrastructures` migration/modèle/CRUD | typologie avancée et KPI ouvrages incomplets | gouvernance ouvrages partielle | spécialiser types barrages/prises/stations |
| Zones inondables | Non | n/a | table/couche/page absentes | prévention crue incomplète | ajouter `zone_inondable` + styles sévérité |
| Catalogue datasets | Oui | `datasets`, `dataset_metadata_versions`, `CatalogueController` | portail public basé sur données statiques `PublicData` | divergence entre portail et DB | brancher catalogue public sur DB |
| Catalogue couches/styles | Partiel | `gis_layers`, `gis_styles`, admin CRUD | incohérence schéma/code sur champs clés | erreurs runtime et sync | sprint de stabilisation mapping |
| Métadonnées ISO 19115 | Partiel | `dataset_metadata_versions` | couverture ISO simplifiée (pas profil complet) | conformité institutionnelle partielle | étendre schéma métadonnées |
| Publication GeoServer workspace/datastore | Partiel | `config/geoserver.php`, `GeoServerService`, `SirgreGeoServerSync` | normalisation couche et provisioning robuste à finir | publication non fiable | unifier contrat DB->GeoServer + tests |
| Services WMS/WFS | Partiel | config + API capabilities + map WMS | tests GetCapabilities absents; incohérences champs couche | régressions silencieuses | tests automatiques + healthcheck admin |
| Services WMTS | Non | n/a | non implémenté | performance tuiles limitée | activer GeoWebCache/WMTS |
| Services WCS | Partiel | flag config existant | pas de flux raster opérationnel | couverture raster inexistante | ajouter pipeline raster si besoin |
| Styles SLD | Partiel | `gis_styles` table + seeds placeholders | SLD réels métier absents | cartographie peu lisible | créer librairie SLD versionnée |
| Carto visualisation | Oui | `MapController`, `resources/views/public/map.blade.php` | une seule carte générique | besoins multi-pages non couverts | livrer 6 pages carto demandées |
| Filtres/superposition/légende | Partiel | `public.map` | pas de GetFeatureInfo / filtres avancés server-side | UX limitée | module JS `map-core/layers/wms/wfs/popups` |
| Requêtes attributaires | Partiel | popups stations, WMS toggles | pas d’interrogation WFS structurée | faible analyse exploratoire | intégrer requêtes attributaires WFS |
| Dashboard indicateurs territorialisés | Partiel | `IndicatorsController`, `public/indicators.blade.php` | données mockées, pas de KPIs réels | décisions basées sur pseudo-data | brancher sur agrégats `measurements` |
| Séries temporelles | Partiel | API measurements + aggregates table | pas de vue décisionnelle consolidée | adoption faible | API timeseries + graphiques par territoire |
| Export PDF carte | Non | n/a | non implémenté | reporting institutionnel incomplet | ajouter export serveur (carte+légende+meta) |
| Sécurité RBAC | Oui | Spatie + policies + tests permissions | menus admin pas tous conditionnés par permissions fines | exposition UX de fonctions non autorisées | durcir navigation par `@can` systématique |
| Audit log / traçabilité | Oui | `audit_logs` migration, `Auditable`, `AuditLog` | logs métiers SIG spécifiques à enrichir | traçabilité publication partielle | journaliser import/validation/publication couches |
| Workflow validation des couches SIG | Non | workflow appliqué aux datasets | pas d’état brouillon->validé->publié pour couches | publication non gouvernée | créer workflow couche + rôle validateur SIG |
| Import SHP/GeoJSON/GPKG | Partiel | config autorise, controller/job non | upload actuel CSV/XLSX; Excel pas implémenté | non-conformité aux exigences SIG | pipeline GDAL/ogr2ogr sécurisé |
| Contrôle qualité géospatial | Partiel | quality rules génériques | pas de QA EPSG/géométrie invalide dédiée | données spatiales corrompues possibles | contrôles ST_IsValid/ST_SRID/ST_MakeValid |
| Versioning style/couche | Partiel | metadata versions dataset | pas d’historique hash couche/style complet | rollback difficile | ajouter versioning couche/style |
| Open data public avec filtrage | Partiel | pages publiques existantes | anonymisation/filtrage non implémentés | fuite potentielle de données sensibles | politique d’exposition par classification |
| Performance DB spatiale (GIST) | Oui | migrations PostGIS | pas de vues matérialisées de simplification | performances dégradées sur gros polygones | vues généralisées + stratégie scale |
| Pagination WFS | Non | n/a | pas de paramétrage/pagination WFS côté app | surcharge client/GeoServer | implémenter paging/filter server-side |
| Cache tuiles | Partiel | config cache, GeoServer docker | WMTS/GeoWebCache non industrialisé | latence carto | activer cache tuiles et invalidation |
| Monitoring GeoServer/DB/queue | Partiel | `/api/health`, docker healthchecks | pas de page healthcheck admin consolidée | détection incident tardive | créer module healthcheck OGC/DB/queue |

## 5) Priorisation recommandée

### Priorité P0 (immédiat, avant extension fonctionnelle)
- Stabiliser les contrats DB <-> modèles <-> contrôleurs pour `gis_layers`, `import_batches`, API stations/datasets.
- Ajouter tests de non-régression ciblant ces contrats.
- Geler le schéma de référence pour l’intégration SIG.

### Priorité P1 (capacité SIG institutionnelle minimale)
- Mettre en production le module OGC robuste (healthcheck, capabilities testées, provisioning GeoServer fiable).
- Livrer les pages cartes thématiques prioritaires (référence, stations, ouvrages, risques/inondations, nappes, projets).
- Implémenter workflow validation des couches + journalisation complète.

### Priorité P2 (industrialisation)
- Pipeline import géospatial complet (SHP/GeoJSON/GPKG + QA EPSG/validité géométries).
- WMTS/cache tuiles + simplification géométrique + vues matérialisées.
- Dashboard décideur branché sur mesures réelles + export PDF cartographique.

## 6) Conclusion

Le socle est solide pour une intégration progressive GeoServer/PostGIS/Leaflet, mais l’étape incontournable est une **stabilisation technique des modules SIG existants** avant d’ajouter les nouvelles capacités demandées. Sans cette passe, les développements ultérieurs risquent des régressions importantes.

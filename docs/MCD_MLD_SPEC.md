# Dossier de conformité CdC — MCD/MLD Spec

Date: 2026-02-14

## 1) MCD (conceptuel) — Entités majeures
- `Institution`, `User`, `Role`, `Permission`
- `Country`, `AdminUnit`, `Basin`, `SubBasin`, `RiverSegment`
- `Station`, `Infrastructure`
- `Dataset`, `DatasetMetadata`, `DataSource`, `ImportBatch`
- `QualityRule`, `QualityResult`
- `ValidationWorkflow`, `WorkflowAction`
- `Measurement`, `MeasurementCorrection`, `MeasurementAggregate`
- `GisLayer`, `GisStyle`, `GisStyleVersion`, `MapLayer`, `CountryLayer`
- `AuditLog`, `SigImport`

## 2) Cardinalités de référence
- `Institution` 1—N `User`
- `Country` 1—N `AdminUnit`, `Station`, `Infrastructure`
- `Basin` 1—N `SubBasin`, `RiverSegment`, `Station`, `Infrastructure`
- `Dataset` 1—N `ImportBatch`, `QualityResult`, `Measurement`, `GisLayer`, `ValidationWorkflow`
- `Station` 1—N `Measurement`
- `Parameter` 1—N `Measurement`
- `GisStyle` 1—N `GisStyleVersion`
- `GisLayer` N—N `GisStyle` (pivot `gis_layer_style`)
- `Country` N—N `MapLayer` (pivot `country_layers`)

## 3) MLD (logique relationnel) — Tables clés implémentées
## Gouvernance / sécurité
- `users`, `roles`, `permissions`, pivots Spatie
- `audit_logs`

## Référentiels
- `countries`
- `admin_units`
- `basins`, `sub_basins`, `river_segments`
- `parameters`, `units`

## Métier eau
- `stations`
- `infrastructures`
- `datasets`
- `measurements`, `measurement_corrections`, `measurement_aggregates`

## Data pipeline / qualité / workflow
- `data_sources`
- `import_batches`, `import_staging`
- `quality_rules`, `quality_results`
- `validation_workflows`, `workflow_actions`, `workflow_transitions`

## SIG / OGC
- `gis_layers`, `gis_styles`, `gis_style_versions`, `gis_layer_style`
- `map_layers`, `country_layers`
- `sig_imports`

## 4) Contraintes et règles de modélisation
- PK/FK sur toutes les entités cœur.
- Workflow dataset explicite (`draft/proposed/in_review/validated/published/retired`).
- Classification data (`public/shared/sensitive/restricted`) portée par datasets/couches.
- Traçabilité import/qualité via `import_batches`, `quality_results`, `audit_logs`.

## 5) Spécificités géospatiales
- PostgreSQL + PostGIS.
- Géométries: `POINT`, `MULTILINESTRING`, `MULTIPOLYGON` selon table.
- Index GIST sur géométries principales.
- Vues matérialisées simplifiées (`sirgre_mv.mv_gis_*`) pour performance multi-zoom.

## 6) Écarts MCD/MLD à fermer
- Formaliser un diagramme graphique signé (Merise/UML) pour comité DATI.
- Uniformiser certains noms métiers (ex: `Station` vs `StationMesure`) dans la doc contractuelle.
- Compléter la cartographie officielle “table ↔ module CdC” en annexe.

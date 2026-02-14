# Dossier de conformité CdC — Data Dictionary (version courte)

Date: 2026-02-14

## 1) Référentiels
## `countries`
- `id`: PK
- `code_iso2`, `code_iso3`: codes pays normalisés
- `name`, `name_en`, `capital`
- `slug`: identifiant URL
- `bbox`: emprise cartographique `[minx,miny,maxx,maxy]`
- `is_ceeac_member`, `is_active`

## `admin_units`
- `country_id`: FK pays
- `parent_id`: FK auto-référence hiérarchie
- `level`, `level_order`, `code`, `name`

## `basins`
- `code`, `name`
- `countries`: JSON codes ISO2 des pays concernés
- `geom`: géométrie bassin

## 2) Données métier eau
## `stations`
- `code`, `name`, `type`
- `country_id`, `basin_id`, `institution_id`
- `longitude`, `latitude`, `geom`
- `status` (`active`, `inactive`, etc.)

## `infrastructures`
- `code`, `name`, `type`
- `country_id`, `basin_id`, `institution_id`
- `status`, `geom`

## `measurements`
- `dataset_id`, `station_id`, `parameter_id`, `unit_id`
- `measured_at`: timestamp mesure
- `value`, `validation_status`
- `import_batch_id`: traçabilité lot

## 3) Gouvernance des données
## `datasets`
- `code`, `title`
- `classification`: `public/shared/sensitive/restricted`
- `status`: workflow publication
- `institution_id`: propriétaire

## `data_sources`
- `name`, `type`, `connection`/métadonnées source

## `import_batches`
- `source_id`, `dataset_id`, `status`
- compteurs lignes, erreurs, logs

## `quality_rules`, `quality_results`
- règles de contrôle
- résultats par lot/dataset avec sévérité

## `audit_logs`
- `event_type`, `auditable_type`, `auditable_id`
- `before`, `after`, `actor`, `created_at`

## 4) SIG / OGC
## `gis_layers`
- `code`, `name`, `geometry_type`
- `source_table`, `geometry_column`, `srid`
- `geoserver_workspace`, `geoserver_layer_name`
- `wms_enabled`, `wfs_enabled`, `wcs_enabled`

## `gis_styles`, `gis_style_versions`
- styles SLD et versioning (hash + auteur + metadata)

## `map_layers`, `country_layers`
- catalogue thématique page pays
- association couches ↔ pays

## `sig_imports`
- registre import SIG (source, type, fichier, statut)

## 5) Domaines de valeurs (minimum)
- `classification`: `public`, `shared`, `sensitive`, `restricted`
- `dataset.status`: `draft`, `proposed`, `in_review`, `validated`, `published`, `retired`
- `service_type` (`map_layers`): `WMS`, `WMTS`, `WFS`
- `sig_imports.status`: `draft`, `uploaded`, `processing`, `published`, `failed`

## 6) Règles qualité minimales
- Unicité codes métiers (`countries`, `datasets`, `gis_layers`, `map_layers`).
- FK obligatoires sur entités de référence.
- Aucune publication dataset sans métadonnées minimales.
- Toute donnée importée doit conserver la source et le lot.

# Performance SIG - guide rapide

Date: 2026-02-13

## 1) Pagination WFS (serveur)
- Configuration:
  - `GEOSERVER_WFS_DEFAULT_PAGE_SIZE` (defaut: 100)
  - `GEOSERVER_WFS_MAX_PAGE_SIZE` (defaut: 1000)
- Les capacites couche (`/api/v1/gis-layers/{id}/capabilities`) bornent `count` au maximum.
- Objectif: eviter les extractions massives non controlees.

## 1.b) Bascule source par zoom
- Endpoint: `GET /api/v1/gis-layers/{id}/zoom-source?zoom={z}`
- Retour:
  - `source_table` (table de base ou vue materialisee)
  - `mode` (`table` / `materialized_view`)
  - `matched_rule` (plage de zoom active)
- Strategie:
  - profil explicite via `gis_layers.metadata.zoom_sources`
  - sinon profil par defaut selon `source_table` (ex: `basins`, `river_segments`, `admin_units`).

## 2) Catalogue couches
- Endpoint: `/api/v1/layer-catalog`
- Pagination deja active avec `per_page` borne a 100.
- Retour inclut `wfs_constraints` pour guider le front.

## 3) Cache WMTS
- Recommande: activer GeoWebCache cote GeoServer.
- Invalidation:
  - invalider apres publication d'une couche critique.
  - conserver un cycle planifie pour couches stables.

## 4) Geometries lourdes
- Recommande:
  - vues materialisees simplifiees (`ST_SimplifyPreserveTopology`)
  - seuils de simplification par niveau de zoom.
- Publier la vue simplifiee comme couche de rendu et garder la couche source pour analyses.

Migrations fournies:
- `database/migrations/2026_02_13_220000_create_gis_simplified_materialized_views.php`
  - schema `sirgre_mv`
  - vues `mv_gis_*` par plage de zoom

## 5) Controle operationnel
- Verifier `GET /admin/geoserver/health`:
  - OGC
  - base
  - queue
- En cas de degradation:
  - reduire `count` max WFS
  - verifier backlog queue
  - verifier temps de reponse GeoServer.

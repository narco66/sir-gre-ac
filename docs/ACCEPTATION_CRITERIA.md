# Critères d'acceptation SIG/OGC

Date: 2026-02-13

## 1) Administration GeoServer
- Route `GET /admin/geoserver` accessible uniquement avec `gis_layers.sync`.
- Route `GET /admin/geoserver/health` retourne un JSON avec:
  - `data.status`
  - `data.ogc`
  - `data.database`
  - `data.queue`
- Le statut HTTP est `200` si `status=ok`, sinon `503`.

## 2) Catalogue de couches
- Route `GET /admin/layers` filtrable par texte et statut.
- API `GET /api/v1/layer-catalog` retourne:
  - visibilité, opacité, style, attribution, emprise.
- Un utilisateur sans droit SIG reçoit `403`.

## 3) Gestion des styles SLD
- CRUD complet via `admin/styles`.
- Toute création/mise à jour/rollback crée une entrée `gis_style_versions`.
- Publication manuelle vers GeoServer possible via `POST /admin/styles/{style}/publish`.
- Détail style supporte:
  - comparaison `before_version_id` / `after_version_id`
  - diff XML unifié + côte-à-côte
  - export fichier diff `GET /admin/styles/{style}/diff-export`
  - prévisualisation WMS avant/après + slider visuel.

## 4) Wizard liaison style/couche
- `GET /admin/styles-wizard` liste couches actives + styles actifs.
- `POST /admin/styles-wizard` applique liaison style/couche.
- Option de style par défaut disponible.

## 5) Workflow de publication
- À la transition dataset vers `published`, les couches liées actives sont provisionnées/publiées GeoServer.
- En cas d'échec GeoServer, rollback transactionnel + journalisation d'erreur.

## 6) RBAC minimal attendu
- Rôles SIG disponibles: `admin_sig`, `editeur_sig`, `validateur_sig`, `analyste`, `public`.
- Rôles historiques conservés pour rétrocompatibilité: `admin_technical`, `admin_functional`, `validator`, `expert`, `reader`.
- Les routes admin SIG doivent répondre `403` en absence de permission.

## 7) Jeux de tests obligatoires
- `Tests\Feature\Api\OgcServicesApiTest`
- `Tests\Feature\Api\GisLayerCapabilitiesApiTest`
- `Tests\Feature\Admin\OgcAdminHealthTest`
- `Tests\Feature\Admin\GisStyleManagementTest`
- `Tests\Feature\Admin\StyleBindingWizardTest`
- `Tests\Feature\WorkflowGeoServerPublishTest`
- `Tests\Feature\RbacSigRolesTest`

## 8) Performance WFS
- Les réponses de capacités couche (`/api/v1/gis-layers/{id}/capabilities`) exposent:
  - `wfs.pagination.default_count`
  - `wfs.pagination.max_count`
  - `wfs.pagination.count` plafonné au max configuré
  - `wfs.get_feature_url` avec `startIndex` et `count` bornés.

## 9) Bascule zoom -> source simplifiée
- Route `GET /api/v1/gis-layers/{id}/zoom-source?zoom={z}` disponible.
- Pour `basins`:
  - zoom 0..6 -> `sirgre_mv.mv_gis_basins_z0_6`
  - zoom 7..10 -> `sirgre_mv.mv_gis_basins_z7_10`
  - zoom >=11 -> `basins`
- `gis_layers.metadata.zoom_sources` peut surcharger le profil par défaut.

# Styles SLD institutionnels

## Styles livres
- `sirgre_hydro_blue`: reseau hydro + bassins.
- `sirgre_risk_gradient`: zones risques, severite 1..5.
- `sirgre_station`: symboles stations + libelle code.
- `sirgre_infrastructure`: symboles ouvrages.

## Versioning
- Table: `gis_style_versions`.
- Champs clefs: `version`, `hash`, `sld_content`, `metadata`, `created_by`.
- Toute creation, mise a jour ou rollback ajoute une version.

## UI admin
- Liste: `GET /admin/styles`
- Creation: `GET|POST /admin/styles/create`
- Edition: `GET|PUT /admin/styles/{style}/edit`
- Detail + historique: `GET /admin/styles/{style}`
- Publication GeoServer: `POST /admin/styles/{style}/publish`
- Rollback version: `POST /admin/styles/{style}/rollback/{version}`
- Wizard liaison style/couche: `GET|POST /admin/styles-wizard`

## Diff et preview
- Comparaison multi-versions (`before_version_id`, `after_version_id`, incluant `current`).
- Diff XML lisible (vue unifiee et cote-a-cote).
- Export du diff XML: `GET /admin/styles/{style}/diff-export`.
- Preview WMS avant/apres et slider visuel sur la meme emprise.

## RBAC applique
- Lecture: `gis_layers.view_any`
- Edition/versioning: `gis_layers.update`
- Publication GeoServer: `gis_layers.sync`
- Suppression: `gis_layers.delete`

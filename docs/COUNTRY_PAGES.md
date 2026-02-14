# Pages Etats membres (GeoServer + Laravel)

## Routes
- Footer: liens dynamiques vers `GET /etats/{slug}`
- Page pays: `states.show`

## Donnees
- `countries`: slug, capitale, bbox, workspace/prefix GeoServer
- `map_layers`: catalogue de couches thematiques GeoServer
- `country_layers`: association pays-couches optionnelle
- `sig_imports`: registre d'import SIG (pipeline PostGIS)

## Ajouter un pays
1. Inserer/mettre a jour `countries` avec `slug` et `bbox`.
2. Activer `is_ceeac_member` + `is_active`.
3. Verifier `http://127.0.0.1:8000/etats/{slug}`.

## Ajouter une couche
1. Inserer dans `map_layers`:
   - `category`
   - `geoserver_layer_name` (`workspace:layer`)
   - `service_type` (`WMS` ou `WMTS`)
2. Optionnel:
   - `country_filter_field` pour CQL_FILTER (ex `country_iso3`)
   - associer via `country_layers` pour scope specifique.

## GeoServer
- Variables `.env`:
  - `GEOSERVER_BASE_URL` / `GEOSERVER_URL`
  - `GEOSERVER_WORKSPACE`
  - `GEOSERVER_USER` / `GEOSERVER_USERNAME`
  - `GEOSERVER_PASS` / `GEOSERVER_PASSWORD`
- Service: `App\Services\GeoServerService`
  - `getWmsTileUrl`
  - `getLegendUrl`
  - `getCapabilitiesUrl`

## Tests
- `php artisan test --filter CountryPageTest`
- `php artisan test --filter CountriesSeederTest`

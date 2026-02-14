# GeoServer Setup (Sprint 1)

## Target configuration
- Workspace: `sir_gre_ac`
- Datastore: `postgis_sir_gre_ac`
- PostGIS database: reuse Laravel PostgreSQL connection
- OGC services: `WMS`, `WFS`, `WMTS` (`WCS` optional)

## Required env vars
Add/update in `.env`:

```env
GEOSERVER_URL=http://localhost:8080/geoserver
GEOSERVER_USERNAME=admin
GEOSERVER_PASSWORD=geoserver
GEOSERVER_WORKSPACE=sir_gre_ac
GEOSERVER_DATASTORE=postgis_sir_gre_ac
```

## Laravel integration delivered
- Admin health page: `GET /admin/geoserver`
- Admin health JSON: `GET /admin/geoserver/health` (OGC + DB + queue)
- Admin layer catalog page: `GET /admin/layers`
- API services registry: `GET /api/v1/ogc/services`
- API healthcheck: `GET /api/v1/ogc/health`
- API capabilities validation: `GET /api/v1/ogc/capabilities/{service}`
- API layer catalog: `GET /api/v1/layer-catalog`
- API zoom source switch: `GET /api/v1/gis-layers/{id}/zoom-source?zoom=8`
- Workflow auto-publication: on dataset `publish`, active linked `gis_layers` are provisioned/published via GeoServer REST.

## Provisioning scripts
- PowerShell: `scripts/geoserver/provision.ps1`
- Bash/curl: `scripts/geoserver/provision.sh`
- Publication map: `config/geoserver/publication.yaml`
- Artisan command: `php artisan sirgre:geoserver:sync`

## Quick validation
1. Run provisioning script.
2. Open `GET /admin/geoserver`.
3. Confirm `WMS`, `WFS`, `WMTS` are `OK` and DB/queue checks are green.
4. Call `GET /api/v1/layer-catalog` and verify layer metadata is returned.

## Sprint 2 REST scope
- Workspace provisioning (REST)
- PostGIS datastore provisioning (REST)
- SLD styles provisioning from `gis_styles` table (REST)
- Layer publication/update from `gis_layers` table (REST)
- Auto publication on workflow transition `validated -> published`

# Sync GeoServer

## Variables .env

```env
GEOSERVER_BASE_URL=http://localhost:8080/geoserver
GEOSERVER_USER=admin
GEOSERVER_PASSWORD=geoserver
GEOSERVER_WORKSPACE_DEFAULT=sirgre_ac
GEOSERVER_CONNECT_TIMEOUT=10
GEOSERVER_REQUEST_TIMEOUT=30
GEOSERVER_SYNC_RETRY_TIMES=3
GEOSERVER_SYNC_RETRY_SLEEP_MS=300
GEOSERVER_SYNC_DEFAULT_PAGE_SIZE=500
GEOSERVER_SYNC_MAX_PAGES=10000
GEOSERVER_SYNC_QUEUE=sync
```

## Migrations

```bash
php artisan migrate
```

Tables créées:
- `geoserver_sources`
- `sync_runs`
- `sync_run_items`
- `sync_cursors`
- `geoserver_features`

## Ajouter une couche à synchroniser

Option admin (recommandé):
- Menu `Sync GeoServer` > pays cible > vérifier les sources.

Option seeder / DB:
- Ajouter une ligne dans `geoserver_sources` avec:
  - `country_code`, `theme`, `workspace`, `layer_name`
  - `service_type` (`WFS`/`DB_DIRECT`/`REST_META`)
  - `strategy` (`FULL_REFRESH`/`INCREMENTAL`)
  - `incremental_field` si incrémental

## Lancer une synchronisation

### Interface
- `GET /admin/sync`
- choisir pays
- bouton `Synchroniser maintenant`

### CLI
```bash
php artisan sync:country GA
```

## Suivi

- UI run: `GET /admin/sync/runs/{run_id}`
- JSON polling: `GET /api/sync/runs/{run_id}`

## Idempotence

Clé d'unicité:
- `unique(country_code, layer_name, external_id)` sur `geoserver_features`.

Un relancement n'insère pas de doublons:
- upsert par clé stable `external_id`
- `FULL_REFRESH`: marquage supprimé puis réactivation des features reçues
- `INCREMENTAL`: filtre CQL basé sur `sync_cursors.last_sync_at`

## Queue

Utiliser une queue worker dédiée:

```bash
php artisan queue:work --queue=sync,default
```

Jobs:
- `SyncCountryJob`
- `SyncLayerJob`

## Logs

Channel dédié: `sync`
- fichier: `storage/logs/sync-*.log`

## Smoke tests

1. `php artisan migrate`
2. `php artisan db:seed --class=GeoServerSourcesSeeder`
3. `php artisan sync:country GA`
4. Vérifier `sync_runs` et `sync_run_items`
5. Ouvrir `/admin/sync/runs/{run_id}` et vérifier progression
6. Relancer la synchro, vérifier absence de doublons dans `geoserver_features`

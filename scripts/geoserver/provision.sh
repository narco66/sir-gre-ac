#!/usr/bin/env bash
set -euo pipefail

GEOSERVER_URL="${GEOSERVER_URL:-http://localhost:8080/geoserver}"
GEOSERVER_USERNAME="${GEOSERVER_USERNAME:-admin}"
GEOSERVER_PASSWORD="${GEOSERVER_PASSWORD:-geoserver}"
GEOSERVER_WORKSPACE="${GEOSERVER_WORKSPACE:-sir_gre_ac}"
GEOSERVER_DATASTORE="${GEOSERVER_DATASTORE:-postgis_sir_gre_ac}"

DB_HOST="${DB_HOST:-127.0.0.1}"
DB_PORT="${DB_PORT:-5432}"
DB_DATABASE="${DB_DATABASE:-sir_gre_ac}"
DB_USERNAME="${DB_USERNAME:-postgres}"
DB_PASSWORD="${DB_PASSWORD:-}"
DB_SCHEMA="${DB_SCHEMA:-public}"

auth=(-u "${GEOSERVER_USERNAME}:${GEOSERVER_PASSWORD}")

echo "Checking workspace ${GEOSERVER_WORKSPACE}..."
if ! curl -sf "${auth[@]}" "${GEOSERVER_URL}/rest/workspaces/${GEOSERVER_WORKSPACE}" >/dev/null; then
  curl -sf -X POST "${auth[@]}" -H "Content-Type: application/json" \
    -d "{\"workspace\":{\"name\":\"${GEOSERVER_WORKSPACE}\"}}" \
    "${GEOSERVER_URL}/rest/workspaces" >/dev/null
fi

echo "Checking datastore ${GEOSERVER_DATASTORE}..."
if ! curl -sf "${auth[@]}" "${GEOSERVER_URL}/rest/workspaces/${GEOSERVER_WORKSPACE}/datastores/${GEOSERVER_DATASTORE}" >/dev/null; then
  curl -sf -X POST "${auth[@]}" -H "Content-Type: application/json" \
    -d "{
      \"dataStore\": {
        \"name\": \"${GEOSERVER_DATASTORE}\",
        \"type\": \"PostGIS\",
        \"enabled\": true,
        \"connectionParameters\": {
          \"entry\": [
            {\"@key\": \"host\", \"$\": \"${DB_HOST}\"},
            {\"@key\": \"port\", \"$\": \"${DB_PORT}\"},
            {\"@key\": \"database\", \"$\": \"${DB_DATABASE}\"},
            {\"@key\": \"schema\", \"$\": \"${DB_SCHEMA}\"},
            {\"@key\": \"user\", \"$\": \"${DB_USERNAME}\"},
            {\"@key\": \"passwd\", \"$\": \"${DB_PASSWORD}\"},
            {\"@key\": \"dbtype\", \"$\": \"postgis\"}
          ]
        }
      }
    }" \
    "${GEOSERVER_URL}/rest/workspaces/${GEOSERVER_WORKSPACE}/datastores" >/dev/null
fi

echo "GeoServer base provisioning done."

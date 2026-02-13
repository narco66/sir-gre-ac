-- =============================================================================
-- SIR-GRE-AC - Script d'initialisation PostgreSQL
-- =============================================================================

-- Activer PostGIS
CREATE EXTENSION IF NOT EXISTS postgis;
CREATE EXTENSION IF NOT EXISTS postgis_topology;
CREATE EXTENSION IF NOT EXISTS fuzzystrmatch;
CREATE EXTENSION IF NOT EXISTS postgis_tiger_geocoder;

-- Activer l'extension UUID
CREATE EXTENSION IF NOT EXISTS "uuid-ossp";

-- Vérifier les extensions installées
SELECT extname, extversion FROM pg_extension WHERE extname LIKE 'postgis%';

-- Message de confirmation
DO $$
BEGIN
    RAISE NOTICE 'SIR-GRE-AC: PostgreSQL + PostGIS initialisé avec succès';
END $$;

# SIR-GRE-AC

**Système d'Information Régional de Gestion des Ressources en Eau de l'Afrique Centrale**

Application web de gestion des données hydrologiques pour les 11 pays membres de la CEEAC (Communauté Économique des États de l'Afrique Centrale).

## Fonctionnalités principales

- **Gestion des datasets** avec workflow de validation (brouillon → proposé → en révision → validé → publié)
- **Réseau de stations** hydrométriques, pluviométriques, piézométriques avec géolocalisation PostGIS
- **Import de données** (CSV, Excel) avec traitement asynchrone par queue
- **Contrôle qualité** automatisé des données
- **API REST versionnée** (v1) avec authentification Sanctum
- **Intégration GeoServer** pour services OGC (WMS/WFS)
- **Gouvernance des données** avec 4 niveaux de classification (public, partagé, sensible, restreint)
- **Multi-tenant** par institution (filtrage, pas d'isolation DB)
- **Audit immutable** de toutes les opérations

## Prérequis

- PHP 8.3+
- PostgreSQL 16+ avec extension PostGIS 3.4+
- Redis 7+
- Node.js 20+ et npm
- Composer 2.6+
- GeoServer 2.24+ (optionnel, pour OGC)
- MinIO ou S3 compatible (pour stockage fichiers)

## Installation

### 1. Cloner le projet

```bash
git clone https://github.com/your-org/sir-gre-ac.git
cd sir-gre-ac
```

### 2. Installer les dépendances

```bash
composer install
npm install
```

### 3. Configuration

```bash
cp .env.example .env
php artisan key:generate
```

Éditer `.env` avec vos paramètres :

```env
# Base de données PostgreSQL/PostGIS
DB_CONNECTION=pgsql
DB_HOST=127.0.0.1
DB_PORT=5432
DB_DATABASE=sirgre
DB_USERNAME=sirgre
DB_PASSWORD=your_password

# Redis
REDIS_HOST=127.0.0.1
REDIS_PORT=6379

# Queue
QUEUE_CONNECTION=redis

# GeoServer (optionnel)
GEOSERVER_URL=http://localhost:8080/geoserver
GEOSERVER_WORKSPACE=sirgre
GEOSERVER_USERNAME=admin
GEOSERVER_PASSWORD=geoserver

# Storage S3/MinIO
AWS_ACCESS_KEY_ID=your_key
AWS_SECRET_ACCESS_KEY=your_secret
AWS_DEFAULT_REGION=us-east-1
AWS_BUCKET=sirgre
AWS_ENDPOINT=http://localhost:9000
AWS_USE_PATH_STYLE_ENDPOINT=true
```

### 4. Préparer la base de données

Créer la base de données PostgreSQL avec PostGIS :

```sql
CREATE DATABASE sirgre;
\c sirgre
CREATE EXTENSION IF NOT EXISTS postgis;
CREATE EXTENSION IF NOT EXISTS "uuid-ossp";
```

### 5. Exécuter les migrations et seeders

```bash
php artisan sirgre:install
```

Ou manuellement :

```bash
php artisan migrate
php artisan db:seed
```

### 6. Compiler les assets

```bash
npm run build
```

### 7. Lancer le serveur de développement

```bash
php artisan serve
```

L'application est accessible sur http://localhost:8000

### 8. Lancer le worker de queue (production)

```bash
php artisan queue:work redis --queue=default,imports,quality
```

## Docker (développement)

Un fichier `docker-compose.yml` est fourni pour le développement :

```bash
docker compose up -d
```

Services disponibles :
- PostgreSQL/PostGIS : localhost:5432
- Redis : localhost:6379
- MinIO : localhost:9000 (console: 9001)
- GeoServer : localhost:8080/geoserver
- Mailpit : localhost:8025

## Structure du projet

```
app/
├── Console/Commands/     # Commandes Artisan
├── Enums/               # Énumérations PHP 8.1+
├── Http/
│   ├── Controllers/
│   │   ├── Admin/       # Contrôleurs back-office
│   │   ├── Api/V1/      # Contrôleurs API v1
│   │   └── Auth/        # Authentification
│   ├── Requests/        # Form Requests
│   └── Resources/       # API Resources
├── Jobs/                # Jobs asynchrones
├── Models/              # Modèles Eloquent
├── Policies/            # Politiques d'autorisation
├── Services/            # Services métier
└── Traits/              # Traits réutilisables
config/
├── geoserver.php        # Configuration GeoServer
└── sirgre.php           # Configuration application
database/
├── factories/           # Factories pour tests
├── migrations/          # Migrations
└── seeders/             # Seeders
```

## Rôles et permissions

| Rôle | Description |
|------|-------------|
| `admin_technical` | Administrateur technique (tous droits) |
| `admin_functional` | Administrateur fonctionnel (gestion institution) |
| `validator` | Validateur de données |
| `expert` | Expert métier (saisie/consultation) |
| `reader` | Lecture seule |

## API REST

L'API est accessible sur `/api/v1/`.

### Authentification

```bash
# Login
curl -X POST http://localhost:8000/api/v1/auth/login \
  -H "Content-Type: application/json" \
  -d '{"email": "user@example.com", "password": "password"}'

# Utiliser le token
curl http://localhost:8000/api/v1/datasets \
  -H "Authorization: Bearer YOUR_TOKEN"
```

### Endpoints principaux

| Méthode | Endpoint | Description |
|---------|----------|-------------|
| GET | `/api/v1/datasets` | Liste des datasets |
| POST | `/api/v1/datasets` | Créer un dataset |
| GET | `/api/v1/stations` | Liste des stations |
| GET | `/api/v1/stations-geojson` | Export GeoJSON |
| POST | `/api/v1/measurements-bulk` | Import en masse |
| GET | `/api/v1/countries` | Liste des pays |
| GET | `/api/v1/basins` | Liste des bassins |
| GET | `/api/v1/parameters` | Liste des paramètres |

## Workflow de validation

```
DRAFT → PROPOSED → IN_REVIEW → VALIDATED → PUBLISHED
                     ↓              ↓
                  REJECTED ←────────┘
                     ↓
                   DRAFT (restauré)
```

## Tests

```bash
# Tous les tests
php artisan test

# Tests spécifiques
php artisan test --filter=PermissionTest
php artisan test --filter=WorkflowTest
php artisan test --filter=Api
```

## Commandes Artisan

```bash
# Installation complète
php artisan sirgre:install

# Seeder seulement
php artisan sirgre:seed

# Synchroniser GeoServer
php artisan sirgre:geoserver-sync

# Contrôle qualité
php artisan queue:work --queue=quality
```

## Pays membres CEEAC

- Angola
- Burundi
- Cameroun
- République Centrafricaine
- République du Congo
- République Démocratique du Congo
- Gabon
- Guinée Équatoriale
- Rwanda
- São Tomé-et-Príncipe
- Tchad

## Bassins majeurs

- Congo
- Lac Tchad
- Ogooué
- Sanaga
- Nil (partie)
- Zambèze (partie)

## Licence

Propriétaire - CEEAC / Commission du Bassin du Lac Tchad

## Support

Pour toute question technique, contacter l'équipe de développement.

## SIG Addendum (2026-02-13)

Roles SIG institutionnels ajoutes (retrocompatibles):
- `admin_sig`
- `editeur_sig`
- `validateur_sig`
- `analyste`
- `public`

Tests SIG/OGC cibles:
- `php artisan test --filter OgcServicesApiTest`
- `php artisan test --filter OgcAdminHealthTest`
- `php artisan test --filter GisStyleManagementTest`
- `php artisan test --filter StyleBindingWizardTest`
- `php artisan test --filter WorkflowGeoServerPublishTest`
- `php artisan test --filter RbacSigRolesTest`

Documentation SIG:
- `docs/GEOSERVER_SETUP.md`
- `docs/GIS_STYLES.md`
- `docs/ACCEPTATION_CRITERIA.md`
- `docs/ADMIN_SIG_GUIDE.md`
- `docs/PERFORMANCE_SIG.md`
- `php artisan test --filter ZoomSourceSwitchApiTest`
- `php artisan test --filter GisZoomSourceResolverTest`

## Etats membres interactifs (SIG)

### Ajouter un pays
1. Mettre a jour `countries` (slug, bbox, workspace, prefix) via seeder ou back-office.
2. Verifier la route publique: `/etats/{slug}`.
3. Le footer charge automatiquement les pays CEEAC actifs.

### Ajouter une couche thematique
1. Ajouter une entree dans `map_layers` (code, category, geoserver_layer_name, service_type, country_filter_field).
2. Optionnel: associer des pays via `country_layers` si `country_scope` != global.
3. La page pays affiche automatiquement la couche et sa legende WMS.

### Publication GeoServer (Option A PostGIS)
1. Importer les donnees dans PostGIS (table source).
2. Publier la table dans GeoServer (workspace/datastore).
3. Declarer la couche dans `map_layers` avec le nom `workspace:layer`.

### Checklist de test
- Footer: clic sur un Etat -> ouverture `/etats/{slug}`.
- Route existante renvoie 200, slug inconnu renvoie 404.
- Couches WMS activables/desactivables + legendes.
- Zoom initial sur bbox pays.
- Module `Imports SIG` enregistre fichier + metadonnees (pipeline PostGIS).
- `docs/COUNTRY_PAGES.md`

## Synchronisation GeoServer
Voir docs/SYNC_GEOSERVER.md pour la configuration et l'exploitation.


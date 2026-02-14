# PLAN_INTEGRATION.md

## Plan d'intégration SIG/GeoServer - SIR-GRE-AC

Date: 2026-02-13  
Approche: intégration progressive, modulaire, rétrocompatible.

## 1) Principes d'exécution

- Ne pas réécrire l'existant; corriger et étendre par modules.
- Stabiliser d'abord les contrats techniques (`migrations`/`models`/`controllers`/`tests`).
- Déployer par lots verticaux: données -> publication OGC -> UI -> sécurité/workflow -> perf.
- Chaque sprint se termine avec tests automatisés + check de non-régression.

## 2) Roadmap par sprint

## Sprint 0 - Stabilisation socle (P0)

Objectif:
- Supprimer les incohérences structurelles critiques détectées en audit.

Tâches:
- Aligner `gis_layers` (schéma, modèle, contrôleurs admin/api, resources, vues).
- Aligner `import_batches` (contrat unique entre migration/modèle/controller/job/tests).
- Corriger API stations/datasets (champs statut, relations manquantes, compteurs).
- Ajouter tests feature de cohérence pour les 3 modules.

Dépendances:
- Aucune (pré-requis de tous les sprints suivants).

Definition of Done:
- `php artisan test` vert sur modules touchés.
- Aucune erreur SQL/attribut manquant sur CRUD GIS/import/API.

## Sprint 1 - Modèle spatial cible (Phase B)

Objectif:
- Compléter le modèle de données spatial institutionnel manquant.

Tâches:
- Ajouter migrations + modèles:
  - `nappe_aquifere`, `zone_inondable`, `type_risque`, `risque_zone`, `evenement`,
  - `projet_eau` (si absent), `dimension_territoire`, `indicateur`, `mesure_indicateur`,
  - `jeu_donnees`/`couche`/`style`/`publication` (adapter aux tables existantes),
  - `document`, `lien_doc`.
- Ajouter géométries PostGIS + index GIST + contraintes FK/check/enums.
- Ajouter seeders minimaux CEEAC (1 bassin, 1 station, 1 risque, 1 nappe, etc.).

Dépendances:
- Sprint 0 terminé.

Definition of Done:
- Migrations idempotentes et rollbackables.
- Seeders reproductibles.

## Sprint 2 - Intégration GeoServer robuste (Phase C)

Objectif:
- Fiabiliser publication OGC (WMS/WFS/WMTS et WCS si raster).

Tâches:
- Normaliser `workspace= sir_gre_ac`, `datastore=postgis_sir_gre_ac`.
- Créer provisioning scriptable (REST GeoServer: workspace/store/layers/styles).
- Publier couches prioritaires:
  - bassins, cours_eau, stations, ouvrages, zones_risques, zones_inondables, nappes.
- Ajouter module Laravel "Services OGC":
  - CRUD endpoints OGC,
  - validation GetCapabilities,
  - healthcheck admin OGC/DB/queue.
- Ajouter tests automatisés capabilities/connectivité.

Dépendances:
- Sprint 1 pour couches manquantes.

Definition of Done:
- Capabilities WMS/WFS/WMTS validées automatiquement.
- Publication reproductible via script.

## Sprint 3 - Catalogue SIG + métadonnées (Phases C/E)

Objectif:
- Rendre le catalogue de couches exploitable en UI et gouvernable.

Tâches:
- Catalogue couches: visibilité, opacité, ordre, légende, attribution, emprise.
- Métadonnées enrichies ISO 19115 (profil élargi) + contrôle de complétude.
- Historisation style/couche (version précédente + hash).
- Exposer endpoints API catalogue public/interne selon classification.

Dépendances:
- Sprint 2.

Definition of Done:
- Catalogue utilisable par pages cartes.
- Historique couche/style consultable.

## Sprint 4 - Cartes thématiques et UX navigation (Phase D)

Objectif:
- Livrer les pages cartographiques demandées + navigation RBAC.

Tâches:
- Implémenter pages:
  - `maps/index`, `maps/stations`, `maps/ouvrages`, `maps/risques`, `maps/nappes`, `maps/projets`.
- Créer modules JS:
  - `map-core.js`, `layers.js`, `wms.js`, `wfs.js`, `popups.js`.
- Refonte menu/backoffice:
  - SIG, Données, Indicateurs, Risques & alertes, Projets, Administration.
- Conditionner chaque item menu par permission (`@can`, middleware).
- Ajouter breadcrumbs et routes modulaires dédiées.

Dépendances:
- Sprint 3.

Definition of Done:
- 6 cartes fonctionnelles sur données réelles OGC.
- Navigation conforme RBAC.

## Sprint 5 - Import géospatial + workflow validation SIG (Phase E)

Objectif:
- Industrialiser ingestion et publication contrôlée des couches.

Tâches:
- Import sécurisé SHP/GeoJSON/GPKG (upload, scan, conversion, staging).
- Contrôles QA: EPSG, géométrie invalide, topologie minimale.
- Workflow couche: `brouillon -> validé -> publié` avec rôle `validateur_sig`.
- Déclenchement provisioning GeoServer à la publication.
- Audit log métier détaillé (import, validation, publication, suppression).

Dépendances:
- Sprint 2 et 3.

Definition of Done:
- Une couche importée peut être validée puis publiée GeoServer sans action manuelle.

## Sprint 6 - Dashboard décideur + exports (Phase D)

Objectif:
- Mettre à disposition KPIs et analyses territorialisées exploitables.

Tâches:
- Dashboard Eau réel (stations actives, alertes, zones à risque, projets, couverture).
- Séries temporelles station/bassin/pays (API + UI).
- Export PDF carte: emprise, légende, métadonnées, date, auteur.

Dépendances:
- Sprint 4 (UI) + Sprint 5 (données fiables).

Definition of Done:
- Dashboard branché sur DB (pas de mock).
- Export PDF validé par tests feature.

## Sprint 7 - Sécurité, performance, observabilité (Phase F)

Objectif:
- Finaliser durcissement production.

Tâches:
- Rôles SIG: `admin_sig`, `editeur_sig`, `validateur_sig`, `analyste`, `lecteur`, `public`.
- WMTS/GeoWebCache + stratégie invalidation cache.
- Simplification géométrique et vues matérialisées pour couches lourdes.
- Pagination WFS et filtrage serveur.
- Monitoring unifié (GeoServer, DB, queue) + logs structurés corrélés.

Dépendances:
- Sprints 2 à 6.

Definition of Done:
- SLA cartographique stable en charge nominale.
- Alerting opérationnel activé.

## 3) Dépendances transverses

- Données de référence officielles (limites admin, bassins, risques) nécessaires avant publication finale.
- Environnement GeoServer de recette obligatoire pour tests capabilities.
- Validation métier (hydrologie/risques) requise pour styles SLD et seuils KPI.

## 4) Stratégie de livraison

- Branches courtes par module (`feature/sig-*`).
- Migrations forward-only, scripts de rollback documentés.
- Tests minimaux requis par merge:
  - RBAC 403/200,
  - endpoints catalogue,
  - workflows validation,
  - intégrité FK,
  - OGC capabilities,
  - export PDF.

## 5) Jalons de livrables

1. Fin Sprint 0: socle stabilisé et testable.  
2. Fin Sprint 2: GeoServer opérationnel et monitoré.  
3. Fin Sprint 4: 6 pages cartes + menus RBAC.  
4. Fin Sprint 6: dashboard décideur + export PDF.  
5. Fin Sprint 7: hardening production complet.

## 6) Risques et mitigation

- Risque: régression sur modules existants pendant alignement schéma/code.
  - Mitigation: Sprint 0 dédié + tests de contrat.
- Risque: qualité géométrique insuffisante des sources externes.
  - Mitigation: pipeline QA géospatial et rejets explicites.
- Risque: performance dégradée sur WMS/WFS volumineux.
  - Mitigation: WMTS, simplification, pagination, vues matérialisées.

## 7) Prochaine action immédiate

- Exécuter Sprint 0 (stabilisation) avant toute implémentation fonctionnelle additionnelle.

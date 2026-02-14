# Dossier de conformité CdC — GAP Analysis

Date: 2026-02-14  
Périmètre: SIR-GRE-AC (codebase Laravel/PostGIS/GeoServer actuel)

## 1) Résumé exécutif
- Niveau de conformité global: **élevé sur le socle technique SIG**, **partiel sur la conformité institutionnelle/documentaire**.
- Le projet a dépassé le CdC sur plusieurs axes techniques (styles SLD versionnés, zoom-switch via vues matérialisées, filtre WFS hits).
- Les écarts restants concernent surtout la formalisation: gouvernance, MCD/MLD contractuel, exploitation/SLA, sécurité procédurale.

## 2) Matrice de conformité
| Axe CdC | État | Preuves implémentées | Gap principal |
|---|---|---|---|
| Gouvernance institutionnelle | Partiel | RBAC, workflow, audit logs | Charte de gouvernance régionale formelle absente |
| Collecte/intégration données | Conforme partiel | Imports, jobs, contrôles qualité | Contrats de flux normalisés à formaliser |
| Qualité et harmonisation | Conforme partiel | `QualityCheckService`, règles/rapports | Catalogue de règles qualité “contractuel” à stabiliser |
| Métadonnées ISO 19115/19139 | Partiel | Métadonnées techniques présentes | Profil ISO régional formel à annexer |
| SIG/OGC (WMS/WFS/WCS/WMTS) | Conforme fort | GeoServer service + API OGC + UI | WCS encore optionnel (selon jeux raster réels) |
| Indicateurs/tableaux de bord | Partiel+ | pages/indicateurs disponibles | Cadre KPI institutionnel consolidé à compléter |
| Sécurité/RBAC/audit | Conforme partiel fort | rôles, permissions, audit, middleware | MFA/SSO/politique incidents à formaliser |
| Exploitation/maintenance | Partiel | docs admin/perf existantes | SLA/RPO/RTO/PRA documentés de façon contractuelle manquants |
| Déploiement régional progressif | Partiel | plan par sprints | plan de déploiement pays (pilote→généralisation) à formaliser |
| Livrables contractuels | Partiel | docs techniques nombreuses | pack conformité officiel à compléter (ce dossier) |

## 3) Écarts critiques (P0/P1/P2)
## P0
- Formaliser MCD/MLD + dictionnaire de données validable Commission.
- Produire cadre Data Governance institutionnel (propriété, accès, publication, litiges).
- Définir exigences d’exploitation: SLA, RPO/RTO, runbooks incident/restauration.

## P1
- Formaliser profil métadonnées ISO 19115/19139 minimal obligatoire.
- Définir plan de conduite du changement + formation par profil.
- Stabiliser matrice de conformité sécurité (contrôles techniques + organisationnels).

## P2
- Étendre WCS selon disponibilité raster.
- Renforcer portail public Open Data avec politique de publication unifiée.

## 4) Plan de fermeture des gaps (8 semaines)
1. S1-S2: Validation MCD/MLD + dictionnaire + règles qualité.
2. S3-S4: Cadre gouvernance data + politique sécurité + plan incident.
3. S5-S6: Exploitation (SLA, monitoring, sauvegardes, PRA).
4. S7-S8: Conduite du changement, formation, validation comité DATI.

## 5) Critères de sortie conformité
- Tous les jeux publiés possèdent métadonnées minimales conformes.
- Toute publication de dataset passe workflow validé + trace d’audit.
- Rôles et permissions validés par matrice d’accès signée.
- Procédures incidents/sauvegardes/restauration testées et documentées.

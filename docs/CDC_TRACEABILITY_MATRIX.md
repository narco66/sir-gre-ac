# Matrice de traçabilité CdC (Exigence -> Preuves -> Statut)

Date: 2026-02-14  
Référence: Cahier des charges SIR-GRE-AC (sections 1 à 14)

Légende statut:
- `C`: Conforme
- `CP`: Conforme partiel
- `NC`: Non couvert

| Section CdC | Exigence | Preuves (code/docs) | Statut | Écart / action corrective | Priorité |
|---|---|---|---|---|---|
| 1.4 | Plateforme régionale de référence | `README.md`, `docs/GAP_ANALYSIS.md` | CP | Formaliser validation institutionnelle DATI | P1 |
| 1.5 | Déploiement progressif | `PLAN_INTEGRATION.md`, `docs/CHANGE_DEPLOYMENT_PLAN.md` | CP | PV de validation de phase à formaliser | P1 |
| 2.1 | Transparence/traçabilité | `audit_logs`, `RequestIdMiddleware.php` | C | Compléter politique d’audit formelle | P2 |
| 2.4 | Engagement États membres | `CountriesSeeder.php`, pages pays | CP | Cadre juridique/protocoles de partage manquants | P0 |
| 2.7 | Gouvernance des données formelle | `docs/GAP_ANALYSIS.md` | CP | Charte Data Governance à valider | P0 |
| 2.8 | Instances de gouvernance (COPIL/COTECH) | `docs/COMITE_DATI_CONFORMITE_30_60_90.md` | CP | Acter fréquence/composition officielles | P1 |
| 3.2 | Eaux de surface (inventaire/carto) | `basins`, `river_segments`, pages carte | C | — | P3 |
| 3.3 | Eaux souterraines (niveau initial) | couches/structure extensible | CP | Renforcer jeux de données aquifères | P2 |
| 3.4 | Infrastructures hydrauliques | `infrastructures`, pages + API | C | — | P3 |
| 3.5 | Usages de l’eau agrégés | datasets/indicateurs existants | CP | Standardiser indicateurs usages | P2 |
| 3.6 | Qualité de l’eau | `parameters`, `measurements`, qualité | C | — | P3 |
| 3.7 | Risques hydrologiques/climatiques | couches risques + cartes thématiques | CP | Formaliser méthode d’agrégation régionale | P2 |
| 3.8 | Données climatiques liées à l’eau | structure prévue | CP | Connecteurs climat (NetCDF) à finaliser | P2 |
| 3.10 | Exclusions explicites périmètre initial | `PLAN_INTEGRATION.md` | CP | Document d’exclusions signé DATI manquant | P2 |
| 4.2 | Module collecte/intégration | `imports`, `sig_imports`, jobs | C | Étendre connecteurs API externes | P2 |
| 4.3 | Harmonisation/qualité | `QualityCheckService.php`, `quality_*` | C | Catalogue des règles qualité à consolider | P2 |
| 4.4 | Métadonnées/référentiels ISO-like | `datasets`, docs metadata | CP | Profil ISO 19115/19139 régional formel | P0 |
| 4.5 | SIG cartographie interactive | `GeoServerService.php`, pages cartes | C | — | P3 |
| 4.6 | Indicateurs/tableaux de bord | `IndicatorsController.php`, vues | CP | Indicateurs institutionnels à normaliser | P1 |
| 4.7 | Suivi bassins transfrontaliers | modèle `basins.countries` + cartes | CP | KPIs transfrontaliers dédiés à ajouter | P2 |
| 4.8 | Rapports institutionnels | exports existants partiels | CP | Templates reporting périodique à compléter | P1 |
| 4.9 | Portail public/Open Data optionnel | portail public + pages pays | CP | Politique de publication open data formelle | P1 |
| 4.10 | Admin rôles/permissions/audit | RBAC Spatie + audit + admin | C | — | P3 |
| 5.1 | Interopérabilité by design | API v1 + OGC + formats ouverts | C | — | P3 |
| 5.3 | Environnements DEV/TEST/PROD/DR | DEV/TEST/PROD partiels | CP | DR/PRA à formaliser et tester | P0 |
| 5.4 | Composants open source | Laravel/Postgres/PostGIS/GeoServer | C | — | P3 |
| 5.5 | Contrats d’échange documentés | structure de flux existante | CP | Data contracts source par source manquants | P0 |
| 5.6 | Sécurité architecture (TLS, segmentation) | applicatif prêt | CP | Matrice infra sécurité + WAF/IDS à formaliser | P1 |
| 5.7 | Performance/volumétrie/disponibilité | pagination WFS, simplification MV | CP | objectifs SLA disponibilité à contractualiser | P1 |
| 5.8 | Réversibilité | docs + scripts présents | CP | Plan de réversibilité complet à signer | P1 |
| 6.3 | Référentiels communs obligatoires | `countries`, `admin_units`, `basins`, `parameters`, `units` | C | — | P3 |
| 6.4 | Métadonnées minimales obligatoires | champs dataset + docs | CP | contrôle bloquant publication à renforcer | P0 |
| 6.5 | Historisation/versioning | styles versionnés, workflows, corrections | C | Étendre versioning metadata dataset | P2 |
| 6.6 | Data lineage complet | import lot + audit + workflow | CP | enrichir lineage jusqu’à export/report final | P1 |
| 6.7 | Séries temporelles robustes | `measurements`, agrégats, corrections | C | partitionnement volumétrique à formaliser | P2 |
| 6.8 | Données SIG avec index spatiaux | PostGIS + GIST + MV | C | — | P3 |
| 6.9 | Règles qualité pass/fail + score | `quality_rules`, `quality_results` | C | gouvernance des seuils à valider DATI | P2 |
| 6.10 | Classification & licences | `classification`, docs | CP | politique licences unifiée à compléter | P1 |
| 6.15 | Livrables MCD/MLD/dictionnaire | `docs/MCD_MLD_SPEC.md`, `docs/DATA_DICTIONARY.md` | CP | diagrammes graphiques officiels manquants | P0 |
| 7.4 | IAM/RBAC fin | Spatie + policies + 403/200 tests | C | ajouter MFA profils sensibles | P1 |
| 7.5 | Sécurité applicative (XSS/CSRF/etc.) | Laravel protections + validations | C | tests sécurité dédiés à enrichir | P2 |
| 7.7 | Journal d’audit immuable | `audit_logs` + events | CP | politique d’immutabilité technique formelle | P1 |
| 7.8 | Sécurité API/OGC | auth + rate limit + RBAC | CP | durcir restrictions OGC publiques | P1 |
| 7.9 | Sauvegardes et tests restauration | cadre documenté | CP | exécution périodique test restore manquante | P0 |
| 7.10 | Gestion incidents sécurité | doc de plan présent | CP | procédure opérationnelle + SLA à valider | P1 |
| 8.3 | Maintenance corrective/évolutive | roadmap + tests | CP | contrat MCO/MCS indicateurs manquants | P1 |
| 8.4 | Support utilisateurs | base existante | CP | workflow ticketing et SLA support à formaliser | P1 |
| 8.5 | Supervision | healthchecks OGC/DB/queue | C | centraliser alerting outillage | P2 |
| 8.6 | Cycle release DEV->TEST->PROD | pratique en place | CP | procédure release/rollback formelle | P1 |
| 8.10 | Transfert de compétences | guides admin/docs | CP | plan formation certifiant par profil | P1 |
| 9.2 | Déploiement par phases | plan 30/60/90 + sprints | CP | validation formelle go/no-go phase | P1 |
| 9.5 | Formation acteurs | plan décrit | CP | calendrier sessions + KPI formation | P2 |
| 10 | Jalons et planning indicatif | `PLAN_INTEGRATION.md`, doc comité | CP | baseline planning contractuelle | P2 |
| 11 | Registre des risques maintenu | risques listés | CP | registre vivant avec owners | P0 |
| 12 | Critères évaluation offres | non applicable build | NC | préparer grille AO si requis | P3 |
| 13 | Livrables attendus (pack complet) | docs techniques nombreuses | CP | assembler dossier contractuel final | P0 |
| 14 | Annexes (glossaire, normes, statut) | docs existantes | CP | annexe consolidée officielle | P2 |

## Priorisation globale
- `P0`: conformité contractuelle immédiate (gouvernance, MCD/MLD officiel, sauvegarde/restauration, registre risques, livrables finaux).
- `P1`: sécurisation opérationnelle et exploitation (SLA, incidents, support, release).
- `P2`: optimisation et extension (KPI avancés, formation continue, outillage).
- `P3`: éléments contextuels ou non bloquants immédiats.

# Dossier Comité DATI — Conformité CdC & Plan 30/60/90

Date: 2026-02-14  
Version: 1.0  
Périmètre: SIR-GRE-AC (plateforme actuelle)

## 1) Synthèse décisionnelle
- État global: **Conforme partiel avancé**.
- Points forts: socle SIG/OGC, workflows, RBAC, audit, pages pays dynamiques.
- Points bloquants à fermer pour conformité “contractuelle complète”:
  - gouvernance institutionnelle formalisée,
  - corpus MCD/MLD graphique validé,
  - exploitation/SLA/RPO/RTO contractualisés,
  - cadre sécurité procédural (MFA/incidents).

## 2) Matrice conformité (niveau comité)
| Domaine CdC | Statut | Niveau de risque | Décision recommandée |
|---|---|---|---|
| Gouvernance institutionnelle (sections 2, 9, 11) | Partiel | Élevé | Valider charte + comités + registre risques |
| Modules fonctionnels (section 4) | Conforme partiel | Moyen | Consolider reporting institutionnel |
| Architecture technique (section 5) | Conforme partiel fort | Moyen | Formaliser PRA/PCA + SLA |
| Modèle de données (section 6) | Partiel | Élevé | Valider MCD/MLD + dictionnaire complet |
| Sécurité & conformité (section 7) | Conforme partiel | Élevé | Ajouter politique sécurité + MFA + procédures incident |
| Exploitation/maintenance (section 8) | Partiel | Moyen | Formaliser runbooks + KPI MCO/MCS |
| Livrables contractuels (section 13) | Partiel | Moyen | Constituer pack final signé DATI |

## 3) Plan d’action 30/60/90 jours
## J+30 (priorité critique)
1. Valider la charte de gouvernance des données:
   - rôles (propriétaire, gestionnaire, consommateur),
   - règles d’accès/classification/publication,
   - circuit d’arbitrage inter-États.
2. Produire la version “officielle” MCD/MLD:
   - diagrammes UML/Merise,
   - dictionnaire de données v1 signé.
3. Mettre en place registre des risques projet:
   - owner, criticité, plan d’atténuation, échéance.

Livrables J+30:
- `charte_gouvernance_data_v1.pdf`
- `mcd_mld_officiel_v1.pdf`
- `registre_risques_v1.xlsx`

## J+60 (stabilisation conformité)
1. Sécurité opérationnelle:
   - politique sécurité applicative,
   - procédure incidents,
   - revue des accès sensibles.
2. Exploitation:
   - SLA support,
   - procédures sauvegarde/restauration testées,
   - RPO/RTO validés.
3. Métadonnées ISO-like:
   - profil minimal obligatoire,
   - contrôle bloquant avant publication.

Livrables J+60:
- `politique_securite_sir_gre_ac_v1.pdf`
- `runbook_exploitation_v1.md`
- `profil_metadata_iso_regional_v1.md`
- `rapport_test_restauration_v1.pdf`

## J+90 (consolidation régionale)
1. Déploiement pilote formalisé (2-3 États):
   - protocole d’alimentation,
   - indicateurs de qualité et fraîcheur.
2. Conduite du changement:
   - plan de formation par profil,
   - kit utilisateur institutionnel.
3. Dossier de conformité final:
   - matrice exigences CdC signée,
   - PV de validation comité DATI.

Livrables J+90:
- `rapport_pilote_etats_v1.pdf`
- `plan_formation_regional_v1.pdf`
- `dossier_conformite_final_v1.zip`

## 4) KPI de pilotage comité
- `% exigences CdC “Conforme”`
- `% jeux de données publiés avec métadonnées conformes`
- `taux succès imports`
- `délai moyen résolution incidents`
- `disponibilité plateforme`
- `% États alimentant mensuellement`

## 5) Gouvernance d’exécution recommandée
- Comité pilotage DATI: mensuel.
- Comité technique data/SIG/sécurité: bi-mensuel.
- Revues “go/no-go” à chaque jalon 30/60/90.

## 6) Décision proposée au comité
- **Go conditionnel**: poursuivre le déploiement, sous réserve de fermeture des actions J+30 dans le délai prévu.

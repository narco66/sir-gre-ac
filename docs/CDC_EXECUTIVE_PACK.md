# SIR-GRE-AC — Executive Pack Comité DATI

Date: 2026-02-14  
Version: 1.0

## 1) Situation globale
- Niveau de maturité: **élevé techniquement**, **partiel sur formalisation institutionnelle**.
- Points forts:
  - socle SIG/OGC opérationnel (WMS/WFS/WMTS),
  - workflows de validation/publication,
  - RBAC + audit + healthchecks,
  - pages pays dynamiques avec couches thématiques.
- Point de décision comité: passer en **Go conditionnel** avec fermeture des écarts P0.

## 2) Écarts critiques (P0)
1. Charte de gouvernance des données validée DATI/États.
2. MCD/MLD officiel (diagrammes + dictionnaire complet signé).
3. Profil métadonnées ISO-like régional obligatoire avant publication.
4. RPO/RTO + PRA/PCA avec test de restauration documenté.
5. Registre des risques vivant (owners, dates, revue périodique).
6. Dossier contractuel final consolidé.

Références:
- `docs/GAP_ANALYSIS.md`
- `docs/CDC_TRACEABILITY_MATRIX.md`

## 3) Plan d’action 30/60/90
## J+30
- Gouvernance data + MCD/MLD + registre des risques.
## J+60
- Sécurité opérationnelle + SLA exploitation + profil métadonnées.
## J+90
- Pilote pays formalisé + formation + dossier conformité final.

Référence:
- `docs/COMITE_DATI_CONFORMITE_30_60_90.md`

## 4) Pilotage KPI
- Tableau de suivi opérationnel (owner, échéance, blocants, avancement):
  - `docs/CDC_PILOTAGE_KPI.csv`

KPI de gouvernance recommandés:
- % exigences CdC “Conforme”
- % datasets publiés avec métadonnées conformes
- taux succès imports
- disponibilité plateforme
- délai moyen résolution incidents
- % États alimentant mensuellement

## 5) RACI de gouvernance
- Matrice responsabilités consolidée:
  - `docs/CDC_RACI_MATRIX.csv`

Axes clés:
- DATI: autorité de validation et arbitrage.
- Comité technique: standardisation, qualité, sécurité.
- Points focaux nationaux: alimentation et validation nationale.
- Équipe dev/ops: implémentation et exploitation.

## 6) Recommandation au comité
- Décision proposée: **Go conditionnel**.
- Conditions minimales de passage:
  1. Validation des livrables P0 à J+30.
  2. Validation sécurité/exploitation à J+60.
  3. Validation pilote + conformité finale à J+90.

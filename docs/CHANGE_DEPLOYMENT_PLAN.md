# Dossier de conformité CdC — Change & Deployment Plan

Date: 2026-02-14

## 1) Stratégie de déploiement (progressive)
## Phase A — Socle régional
- Infrastructure centrale (DEV/RECETTE/PROD).
- Référentiels communs + workflow + sécurité.
- SIG/OGC de base (WMS/WFS/WMTS).

## Phase B — Pilotes pays
- 2 à 3 États pilotes.
- Imports réels nationaux.
- Ajustements qualité/métadonnées/workflows.

## Phase C — Généralisation
- Extension progressive autres États.
- Renforcement catalogue et indicateurs.
- Stabilisation exploitation.

## 2) Conduite du changement
- Communication multi-cibles:
  - décideurs
  - points focaux nationaux
  - administrateurs techniques
  - analystes métiers
- Kit d’adoption:
  - guides utilisateur
  - procédures métier
  - FAQ
  - sessions de prise en main

## 3) Plan de formation
1. Admin techniques:
   - déploiement, sécurité, sauvegarde, monitoring.
2. Admin fonctionnels:
   - datasets, validation, publication, audit.
3. Utilisateurs métiers:
   - consultation carto, indicateurs, exports.
4. Décideurs:
   - lecture KPI et rapports.

## 4) Gouvernance de release
- Cycle imposé: `DEV -> TEST/RECETTE -> PROD`.
- Chaque release inclut:
  - changelog
  - impacts fonctionnels
  - plan rollback
  - validation formelle.

## 5) Indicateurs de réussite déploiement
- % États intégrés opérationnellement.
- % jeux de données validés/publiés.
- Taux de réussite imports.
- Satisfaction utilisateurs (enquête périodique).
- Délai moyen de résolution incidents.

## 6) Risques adoption et atténuation
- Résistance institutionnelle:
  - sponsor DATI + comités réguliers.
- Hétérogénéité capacités:
  - accompagnement ciblé par pays.
- Qualité données variable:
  - contrôles qualité + coaching points focaux.

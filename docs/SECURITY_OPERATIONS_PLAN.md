# Dossier de conformité CdC — Security & Operations Plan

Date: 2026-02-14

## 1) Contrôles sécurité en place (état actuel)
- RBAC applicatif (rôles + permissions) avec contrôles route/controller/policy.
- Audit log métier (`audit_logs`) + journalisation des actions clés.
- Middleware de corrélation (`X-Request-ID`) pour traçabilité.
- Validation serveur des inputs (FormRequest/controllers).
- API protégée (Sanctum + rate limiting).
- OGC administrable via endpoints de healthcheck.

## 2) Contrôles à formaliser (prioritaires)
- Politique de mot de passe + MFA sur profils sensibles.
- Procédure d’incident sécurité (détection, qualification, containment, RCA).
- Matrice “données classifiées ↔ droits ↔ export autorisé”.
- Revue périodique des droits et des comptes techniques.

## 3) Plan d’exploitation sécurité (runbook)
1. Monitoring quotidien:
   - `/admin/geoserver/health`
   - disponibilité DB/queue/OGC
2. Revue logs:
   - erreurs 5xx
   - échecs import/publication
   - anomalies auth
3. Contrôle audit:
   - imports, validations, publications, suppressions.
4. Revue accès:
   - comptes inactifs, rôles sensibles.

## 4) Sauvegarde et reprise (cadre)
- Sauvegardes DB quotidiennes + rotation.
- Sauvegardes configurations GeoServer et scripts provisioning.
- Test restauration planifié (mensuel recommandé).
- Cibles contractuelles à valider:
  - `RPO` (ex: 24h)
  - `RTO` (ex: 4h)

## 5) SLA d’exploitation recommandés
- Critique (prod indisponible): prise en charge < 1h.
- Majeur (fonction clé dégradée): < 4h.
- Mineur: < 2 jours ouvrés.
- Publication de correctif: selon criticité (hotfix/documenté).

## 6) Conformité “RGPD-like”
- Finalité explicite des traitements.
- Minimisation des données personnelles.
- Journalisation des accès sensibles.
- Export contrôlé selon classification.
- Documentation des bases légales institutionnelles.

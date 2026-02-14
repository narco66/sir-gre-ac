# Guide Admin SIG (SIR-GRE-AC)

## Pré-requis
- Compte authentifié + vérifié.
- Rôle avec permissions SIG (`admin_sig` recommandé).
- Variables GeoServer renseignées (`GEOSERVER_URL`, `GEOSERVER_WORKSPACE`, credentials).

## 1) Vérifier la santé plateforme
1. Ouvrir `Administration > GeoServer` (`/admin/geoserver`).
2. Vérifier les statuts:
   - Services OGC (`WMS/WFS/WMTS`)
   - Base de données
   - Queue
3. Utiliser l'endpoint JSON: `/admin/geoserver/health`.

## 2) Gérer les styles SLD
1. Aller dans `Administration > Styles`.
2. Créer ou modifier un style:
   - code unique
   - type géométrique
   - XML SLD valide
3. Publier sur GeoServer via `Publier GeoServer`.

## 3) Contrôler les versions
1. Ouvrir le détail d'un style.
2. Sélectionner version `avant` et `après`.
3. Utiliser:
   - diff XML unifié
   - diff côte-à-côte
   - export `.diff`
   - prévisualisation WMS + slider.
4. En cas de régression, exécuter `Rollback`.

## 4) Lier style et couche (wizard)
1. Ouvrir `/admin/styles-wizard`.
2. Choisir la couche SIG cible.
3. Choisir le style à lier.
4. Optionnel: définir le style comme défaut.
5. Valider l'association.

## 4.b) Verifier la bascule de source par zoom
1. Ouvrir `Donnees > Catalogue couches`.
2. Cliquer `Bascule zoom`.
3. Selectionner une couche.
4. Verifier pour plusieurs zooms la source retenue:
   - table standard
   - vue materialisee simplifiee.
5. Utiliser `Tester JSON` pour valider l'endpoint API.

## 5) Publication par workflow
- Lorsqu'un dataset passe en `published`, la publication GeoServer des couches liées se déclenche automatiquement.
- Vérifier les résultats dans les logs applicatifs et l'état des couches dans le catalogue.

## 6) Diagnostic rapide
- `403`: permission manquante (`gis_layers.*`).
- `503` sur health: au moins un composant dégradé (OGC/DB/Queue).
- Diff vide: comparer deux versions identiques.
- Preview blanche: couche non compatible ou emprise non pertinente.

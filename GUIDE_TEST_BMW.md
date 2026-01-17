# Guide de Test - Ajout BMW M3 à l'Éditeur 3D

## Objectif
Tester que le système de chargement dynamique fonctionne en ajoutant un 4ème modèle (BMW M3).

## Étape 1 : Télécharger un modèle BMW M3

### Option A : Sites recommandés (gratuits)
1. **Sketchfab** : https://sketchfab.com/search?q=bmw+m3&type=models
   - Filtrez par "Downloadable"
   - Cherchez un modèle en format GLB/GLTF
   - Téléchargez et extrayez le fichier

2. **Poly Pizza** : https://poly.pizza/search/bmw%20m3

3. **Free3D** : https://free3d.com/3d-models/bmw-m3

### Option B : Créer un fichier test (pour tester rapidement)
Si vous voulez juste tester le système sans télécharger, copiez un des modèles existants :

```bash
# Windows PowerShell
Copy-Item "c:\Users\Shadow\portfolio\public\models\apple_macbook_pro.glb" "c:\Users\Shadow\portfolio\public\models\bmw_m3.glb"
```

## Étape 2 : Placer le fichier

Placez votre fichier `bmw_m3.glb` dans :
```
c:\Users\Shadow\portfolio\public\models\bmw_m3.glb
```

## Étape 3 : Vérifier que l'API détecte le modèle

Ouvrez votre navigateur et allez sur :
```
http://127.0.0.1:8000/api/scan-models?path=/models
```

Vous devriez maintenant voir **4 modèles** au lieu de 3 :
```json
[
  {"id":"...","name":"Apple Macbook Pro","url":"/models/apple_macbook_pro.glb",...},
  {"id":"...","name":"Apple Watch Series 11","url":"/models/apple_watch_series_11.glb",...},
  {"id":"...","name":"Bmw M3","url":"/models/bmw_m3.glb",...},
  {"id":"...","name":"Iphone 17 Air","url":"/models/iphone_17_air.glb",...}
]
```

## Étape 4 : Tester l'éditeur 3D

1. Ouvrez l'éditeur dans votre navigateur :
   ```
   http://127.0.0.1:8000/demo/editeur
   ```

2. **Vérifications à faire :**
   - ✅ Le compteur de progression affiche maintenant `/04` au lieu de `/03`
   - ✅ En scrollant, vous devriez voir 4 sections au lieu de 3
   - ✅ La BMW M3 apparaît automatiquement dans l'animation 3D
   - ✅ Une nouvelle section de texte "Bmw M3" est générée automatiquement

## Étape 5 : Test complet du système

### Test 1 : Ajout d'un 5ème modèle
Ajoutez un autre modèle et vérifiez que le système s'adapte automatiquement à 5 modèles.

### Test 2 : Suppression d'un modèle
Supprimez un fichier `.glb` du dossier et rechargez. Le système devrait s'adapter.

### Test 3 : Renommage
Renommez `bmw_m3.glb` en `porsche_911.glb` et vérifiez que le nom change dans l'interface.

## Ce qui doit fonctionner automatiquement

### ✅ Détection automatique
- Le système scanne `/public/models/` au chargement
- Tous les fichiers `.glb` et `.gltf` sont détectés

### ✅ Positionnement dynamique
- Les modèles sont disposés en cercle
- La position est calculée en fonction du nombre total de modèles
- Formule : `angle = (index / totalModels) * Math.PI * 2`

### ✅ Sections de texte
- Une section est créée pour chaque modèle
- Le titre est le nom formaté du fichier (ex: `bmw_m3.glb` → "Bmw M3")
- Les sections se fadent in/out au scroll

### ✅ Progression au scroll
- Le compteur s'adapte : `/03`, `/04`, `/05`, etc.
- Chaque modèle a sa plage de scroll définie automatiquement

### ✅ Visibilité des modèles
- Les modèles apparaissent/disparaissent selon le scroll
- Animations de scale et d'opacité fluides

## Résultat attendu

**AVANT (système codé en dur)** :
- 3 modèles fixes
- Ajouter un modèle nécessitait de modifier le code
- Positions et animations codées manuellement

**APRÈS (système dynamique)** :
- ♾️ Nombre illimité de modèles
- Ajout = copier un fichier dans `/public/models/`
- Tout le reste se fait automatiquement

## Dépannage

### Le modèle n'apparaît pas
1. Vérifiez que le fichier est bien `.glb` ou `.gltf`
2. Vérifiez les permissions du fichier
3. Videz le cache du navigateur (Ctrl+F5)
4. Vérifiez la console du navigateur (F12) pour les erreurs

### Le modèle est trop grand/petit
Ajustez le `scale` dans le code (ligne 484) :
```javascript
scale: 15  // Modifiez cette valeur
```

### Les animations sont saccadées
- Optimisez le modèle 3D (réduire les polygones)
- Limitez à 5 modèles maximum pour de meilleures performances

## Exemple de résultat

Avec 4 modèles (incluant BMW M3) :

**Scroll 0-25%** : Apple Watch Series 11 visible
**Scroll 25-50%** : Apple Macbook Pro visible
**Scroll 50-75%** : BMW M3 visible ⭐ (NOUVEAU)
**Scroll 75-100%** : iPhone 17 Air visible

Chaque modèle tourne sur lui-même et est positionné en cercle autour du centre !

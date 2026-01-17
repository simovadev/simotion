# Éditeur 3D CMS - Documentation

## Vue d'ensemble

L'éditeur 3D est un système dynamique qui charge automatiquement tous les modèles 3D présents dans le dossier `/public/models/`. Plus besoin de coder en dur les prefabs !

## Comment ajouter un nouveau modèle 3D

### 1. Préparer votre modèle

Formats supportés :
- `.glb` (recommandé)
- `.gltf`

### 2. Placer le fichier

Copiez simplement votre fichier 3D dans le dossier :
```
/public/models/votre_modele.glb
```

### 3. C'est tout ! 🎉

L'éditeur détectera automatiquement le nouveau modèle au prochain chargement de la page.

## Exemple

Pour ajouter une BMW M3 :

1. Téléchargez `bmw_m3.glb`
2. Placez-le dans `/public/models/bmw_m3.glb`
3. Rechargez la page de l'éditeur

Le modèle apparaîtra automatiquement dans l'animation avec :
- Son nom formaté : "Bmw M3"
- Une position calculée dynamiquement
- Une section de texte dédiée

## Architecture technique

### API de scan des modèles

**Endpoint** : `/api/scan-models?path=/models`

**Contrôleur** : `App\Http\Controllers\ModelScannerController`

**Fonctionnement** :
- Scanne le dossier `/public/models/`
- Retourne un JSON avec tous les modèles trouvés
- Format de réponse :

```json
[
  {
    "id": "model-abc123",
    "name": "Apple Watch Series 11",
    "url": "/models/apple_watch_series_11.glb",
    "size": 1234567,
    "extension": "glb"
  }
]
```

### Composant React dynamique

**Fichier** : `resources/views/demo/editeur.blade.php`

**Fonctionnalités** :
- `ProductsScene()` : Charge les modèles via l'API au montage
- Calcule automatiquement les positions en cercle
- Génère les sections de texte en fonction du nombre de modèles
- Met à jour le compteur de progression

### Calcul des positions

Les modèles sont disposés en cercle :
```javascript
const angle = (index / totalModels) * Math.PI * 2;
const radius = 10;
const position = [
  Math.sin(angle) * radius,
  -2 + (index % 2) * 2,
  Math.cos(angle) * radius - 5
];
```

### Visibilité au scroll

Chaque modèle est visible dans une section du scroll :
```javascript
const sectionSize = 1 / (totalModels + 1);
const startProgress = sectionSize * index;
const endProgress = sectionSize * (index + 2);
```

## Configuration avancée

### Changer le dossier source

Modifiez le path dans la requête API :
```javascript
fetch('/api/scan-models?path=/autre-dossier')
```

### Personnaliser les propriétés des modèles

Dans `ProductsScene()`, vous pouvez ajuster :
- `scale` : Taille du modèle (défaut: 15)
- `radius` : Rayon du cercle de positionnement (défaut: 10)
- `rotation` : Animation de rotation

### Ajouter des métadonnées

Pour ajouter des descriptions personnalisées, créez un fichier JSON :
```json
// public/models/metadata.json
{
  "bmw_m3.glb": {
    "subtitle": "Voiture sportive",
    "title": "BMW M3 Competition",
    "description": "Une berline sportive iconique avec un moteur 6 cylindres."
  }
}
```

Puis chargez-le dans l'éditeur et utilisez-le pour générer les sections.

## Dépannage

### Les modèles ne s'affichent pas

1. Vérifiez que les fichiers sont bien dans `/public/models/`
2. Vérifiez les permissions du dossier
3. Ouvrez la console du navigateur pour voir les erreurs
4. Testez l'API directement : `http://localhost:8000/api/scan-models?path=/models`

### Les modèles sont trop grands/petits

Ajustez la propriété `scale` dans la configuration du modèle :
```javascript
scale: 15  // Augmentez ou diminuez cette valeur
```

### Les animations sont saccadées

- Optimisez vos modèles 3D (réduire le nombre de polygones)
- Compressez les textures
- Utilisez le format `.glb` au lieu de `.gltf`

## Performance

**Recommandations** :
- Limitez la taille des fichiers GLB à moins de 10 MB
- Optimisez les modèles avec Blender ou gltf-pipeline
- Utilisez des textures compressées
- Limitez le nombre de modèles à afficher (3-5 recommandés)

## Routes Laravel

```php
// routes/web.php
Route::prefix('api')->group(function () {
    Route::get('/scan-models', [ModelScannerController::class, 'scanModels']);
    Route::get('/model-info', [ModelScannerController::class, 'getModelInfo']);
});
```

## Évolutions futures

- [ ] Système de tags pour filtrer les modèles
- [ ] Interface d'administration pour uploader les modèles
- [ ] Prévisualisation des modèles avant ajout
- [ ] Support des animations GLTF
- [ ] Cache des métadonnées des modèles

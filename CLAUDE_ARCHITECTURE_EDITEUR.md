# Architecture de l'Éditeur 3D - Documentation Technique

## Vue d'ensemble

L'éditeur 3D est une application Next.js standalone qui permet de créer des animations de produits 3D synchronisées avec le scroll. L'application est intégrée dans le portfolio Laravel via un build statique.

## Structure du Projet

```
portfolio/
├── editeur3D/                          # Application Next.js standalone
│   ├── app/                           # Pages Next.js App Router
│   │   ├── layout.tsx                # Layout principal
│   │   ├── page.tsx                  # Page d'accueil de l'éditeur
│   │   └── globals.css               # Styles globaux
│   ├── components/                    # Composants React
│   │   ├── animation-editor.tsx      # 🎯 Interface d'édition principale
│   │   ├── dynamic-products-scene.tsx # 🎯 Rendu des modèles 3D
│   │   ├── scroll-experience.tsx     # Orchestration de la scène
│   │   └── ui/                       # Composants UI (shadcn/ui)
│   ├── public/
│   │   └── models/                   # Modèles 3D (.glb/.gltf)
│   ├── out/                          # Build statique généré
│   └── next.config.mjs               # Config Next.js
│
└── public/editeur/                    # Build copié pour Laravel
    ├── index.html                    # Point d'entrée
    ├── _next/                        # Assets Next.js
    └── models/                       # Modèles 3D copiés
```

## Fichiers Critiques

### 1. `components/animation-editor.tsx`
**Rôle**: Interface utilisateur principale de l'éditeur

**Responsabilités**:
- Interface à onglets (Models, Products, Camera, Timeline)
- Gestion des keyframes pour chaque produit
- Configuration des produits (position, rotation, scale, opacity)
- Export/Import des configurations JSON
- Contrôles de lecture d'animation

**Interfaces clés**:
```typescript
interface ProductKeyframe {
  scrollProgress: number  // 0-100
  position: { x: number; y: number; z: number }
  rotation: { x: number; y: number; z: number } // En degrés
  scale: number
  opacity: number
}

interface ProductConfig {
  name: string
  modelUrl: string
  keyframes: ProductKeyframe[]
  visible: boolean
}
```

**Lignes importantes**:
- `50-55`: Interface ProductConfig
- `1942-1977`: Anciens boutons "Double face" et "Inverser normales" (SUPPRIMÉS)

### 2. `components/dynamic-products-scene.tsx`
**Rôle**: Rendu et animation des modèles 3D avec Three.js

**Responsabilités**:
- Chargement des modèles 3D via GLTFLoader
- Interpolation entre keyframes basée sur le scroll
- Gestion des matériaux et du face culling
- Intégration des gizmos de transformation (translate/rotate)
- Animation fluide avec damping

**Architecture du rendu**:
```typescript
function ProductModel({ url, config, visible, damping, groupRef }: ProductModelProps) {
  // 1. Chargement du modèle GLTF
  const gltf = useLoader(GLTFLoader, url)

  // 2. Clonage et configuration initiale
  useEffect(() => {
    const cloned = gltf.scene.clone()

    cloned.traverse((child) => {
      if (child instanceof THREE.Mesh) {
        // Clone geometry et materials
        child.geometry = child.geometry.clone()
        child.material = child.material.clone()

        // 🔧 FIX: Configuration du face culling
        child.material.side = THREE.DoubleSide
        child.material.depthWrite = true
        child.material.depthTest = true
      }
    })
  }, [gltf.scene])

  // 3. Animation frame par frame
  useFrame(() => {
    // Interpolation entre keyframes
    // Application du damping pour smoothness
  })
}
```

**Lignes importantes**:
- `92-104`: Interface ProductModelProps (nettoyée, plus de doubleSided/flipNormals)
- `106-157`: Configuration initiale et face culling (LIGNE 141-145: Solution DoubleSide)
- `159-189`: Boucle d'animation useFrame

### 3. `components/scroll-experience.tsx`
**Rôle**: Orchestration de la scène 3D complète

**Responsabilités**:
- Configuration de la caméra Three.js
- Gestion du scroll progress
- Coordination entre DynamicProductsScene et la caméra
- Environnement et lighting

**Configuration importante**:
```typescript
<Canvas
  camera={{ position: [0, 0, 5], fov: 50 }}
  gl={{ antialias: true, alpha: true }}
>
  <Environment preset="city" />
  <ambientLight intensity={0.5} />
  <directionalLight position={[10, 10, 5]} intensity={1} />
</Canvas>
```

## Système de Rendu 3D

### Problème des Normales Inversées (RÉSOLU)

**Contexte historique**:
L'éditeur avait 2 boutons défectueux:
1. "Double face (affiche les deux côtés)"
2. "Inverser normales"

**Problème identifié**:
- Les modèles 3D contiennent à la fois la géométrie externe ET interne
- Avec `FrontSide` seul: on ne voit qu'un côté (problème si normales inversées)
- Avec `BackSide` seul: on voit l'intérieur au lieu de l'extérieur
- Avec l'ancien système: tentative de multiplier les normales par -1 (ne change PAS le winding order des triangles)

**Solution implémentée** (2026-01-14):
```typescript
// File: components/dynamic-products-scene.tsx (lignes 137-148)

materials.forEach((mat) => {
  // Use DoubleSide for all materials to handle models with mixed geometry
  // The depth buffer will ensure only the closest faces are rendered
  mat.side = THREE.DoubleSide
  mat.depthWrite = true  // Active l'écriture dans le depth buffer
  mat.depthTest = true   // Active le test de profondeur
  mat.needsUpdate = true
})
```

**Pourquoi ça fonctionne**:
- `DoubleSide`: Rend à la fois les faces avant ET arrière
- `depthTest`: Compare la profondeur Z de chaque pixel
- Résultat: Seules les faces les plus proches de la caméra sont visibles
- Les faces intérieures sont automatiquement masquées par le depth buffer

### Face Culling dans Three.js

```
THREE.FrontSide   → Rend uniquement les faces avant (winding CCW)
THREE.BackSide    → Rend uniquement les faces arrière (winding CW)
THREE.DoubleSide  → Rend les deux côtés (+ coûteux en performance)
```

**Optimisation future possible**:
Si les modèles 3D sont corrigés à la source (Blender/Maya: Mesh > Normals > Recalculate Outside), on pourra revenir à `FrontSide` pour de meilleures performances.

## Système d'Animation

### Interpolation de Keyframes

```typescript
function interpolateKeyframes(keyframes: ProductKeyframe[], scrollProgress: number) {
  // 1. Trouver les deux keyframes encadrant le scroll actuel
  const before = findKeyframeBefore(scrollProgress)
  const after = findKeyframeAfter(scrollProgress)

  // 2. Calculer le ratio d'interpolation (0 à 1)
  const t = (scrollProgress - before.scrollProgress) /
            (after.scrollProgress - before.scrollProgress)

  // 3. Interpolation linéaire (lerp) pour chaque propriété
  return {
    position: lerp(before.position, after.position, t),
    rotation: lerp(before.rotation, after.rotation, t),
    scale: lerp(before.scale, after.scale, t),
    opacity: lerp(before.opacity, after.opacity, t)
  }
}
```

### Damping (Lissage)

Le damping crée un effet de "suivie" fluide:
```typescript
const damping = 0.1 // 0 = instantané, 1 = immobile

// Application du damping
currentPosition.x += (targetPosition.x - currentPosition.x) * damping
currentPosition.y += (targetPosition.y - currentPosition.y) * damping
currentPosition.z += (targetPosition.z - currentPosition.z) * damping
```

**Effet**: Les mouvements deviennent fluides et naturels, avec un léger retard qui améliore le ressenti.

## Intégration Laravel

### Configuration Next.js

```javascript
// editeur3D/next.config.mjs
const nextConfig = {
  output: 'export',              // Build statique (pas de serveur Node.js)
  basePath: '/editeur',          // Chemin de base pour tous les assets
  assetPrefix: '/editeur',       // Préfixe pour CSS/JS
  images: { unoptimized: true }, // Pas d'optimisation d'images (static)
}
```

### Route Laravel

```php
// routes/web.php (ligne 471-473)
Route::get('/demo/editeur', function() {
    return response()->file(public_path('editeur/index.html'));
})->name('editeur');
```

### Processus de Build et Déploiement

```bash
# 1. Build Next.js
cd editeur3D
npm run build

# 2. Copier vers Laravel
cd ..
rm -rf public/editeur
cp -r editeur3D/out public/editeur

# 3. Le serveur Laravel sert maintenant l'éditeur
php artisan serve --port=8000
# Accessible sur: http://127.0.0.1:8000/demo/editeur
```

## Modèles 3D

### Format et Emplacement

- **Format**: `.glb` (GLTF binary)
- **Emplacement**: `editeur3D/public/models/`
- **Modèles disponibles**:
  - `apple_macbook_pro.glb`
  - `apple_watch_series_11.glb`
  - `iphone_17_air.glb`

### Chargement avec Three.js

```typescript
import { GLTFLoader } from 'three/examples/jsm/loaders/GLTFLoader'
import { useLoader } from '@react-three/fiber'

// Chargement automatique avec mise en cache
const gltf = useLoader(GLTFLoader, '/models/apple_macbook_pro.glb')

// Structure du GLTF chargé:
// gltf.scene      → THREE.Group contenant la hiérarchie
// gltf.animations → Animations intégrées (non utilisées ici)
// gltf.cameras    → Caméras du fichier
// gltf.materials  → Matériaux
```

### Optimisation des Modèles

**Bonnes pratiques**:
1. **Taille de fichier**: Compression Draco recommandée (< 5MB par modèle)
2. **Nombre de polygones**: < 50k triangles pour de bonnes performances
3. **Textures**: Power of 2 (512x512, 1024x1024, 2048x2048)
4. **Normales**: Toujours calculer "Recalculate Outside" dans Blender
5. **Matériaux**: PBR (Metallic/Roughness workflow)

## Stack Technique

### Frameworks et Bibliothèques

```json
{
  "next": "16.0.10",              // Framework React avec SSG
  "react": "19.0.0",              // UI library
  "react-three/fiber": "latest",  // Wrapper React pour Three.js
  "react-three/drei": "latest",   // Helpers Three.js (OrbitControls, etc.)
  "three": "latest",              // Moteur 3D WebGL
  "shadcn/ui": "latest",          // Composants UI (Radix + Tailwind)
  "tailwindcss": "latest",        // CSS utility-first
  "lucide-react": "latest"        // Icônes
}
```

### Architecture de Rendu

```
User Browser
    ↓
Next.js App (React 19)
    ↓
@react-three/fiber (R3F)
    ↓
Three.js (WebGL)
    ↓
GPU Rendering
```

## Performance et Optimisation

### Techniques Utilisées

1. **Clonage de géométrie et matériaux**:
   ```typescript
   child.geometry = child.geometry.clone()
   child.material = child.material.clone()
   ```
   Évite de modifier les assets originaux chargés.

2. **Depth Buffer Optimization**:
   ```typescript
   mat.depthWrite = true
   mat.depthTest = true
   ```
   Évite le rendu des faces masquées.

3. **Lazy Loading**:
   ```typescript
   <Suspense fallback={<LoadingFallback />}>
     <ProductModel url="..." />
   </Suspense>
   ```
   Charge les modèles de manière asynchrone.

4. **Animation avec useFrame**:
   Utilise le RAF (RequestAnimationFrame) pour 60fps fluide.

### Métriques de Performance

**Objectifs**:
- Temps de chargement initial: < 3s
- FPS: 60fps constant
- Mémoire: < 200MB pour 3 modèles

## Historique des Modifications

### 2026-01-14: Fix Normales Inversées
**Problème**: Voir à travers les modèles (écran visible sous la coque)

**Changements**:
1. Suppression des boutons "Double face" et "Inverser normales"
2. Suppression de ~70 lignes de code défaillant
3. Implémentation de `DoubleSide` + depth testing
4. Nettoyage des interfaces (retrait de `doubleSided` et `flipNormals`)

**Fichiers modifiés**:
- `components/animation-editor.tsx` (lignes 1942-1977 supprimées)
- `components/dynamic-products-scene.tsx` (lignes 137-148 modifiées)

**Commits**:
```
fix: Remove flawed normal flipping system and implement proper face culling
- Remove "Double face" and "Inverser normales" UI toggles
- Remove doubleSided and flipNormals props from ProductConfig
- Implement DoubleSide + depth testing for all materials
- Clean up ~70 lines of buggy normal manipulation code
```

## Guide de Développement

### Ajouter un Nouveau Modèle 3D

1. Placer le fichier `.glb` dans `editeur3D/public/models/`
2. Ajouter le modèle dans l'onglet "Models" de l'éditeur via l'URL:
   ```
   /models/mon_nouveau_modele.glb
   ```
3. Créer des keyframes pour animer le modèle
4. Tester le rendu sous tous les angles

### Modifier le Système d'Animation

```typescript
// Pour ajouter une nouvelle propriété animable:

// 1. Ajouter dans ProductKeyframe
interface ProductKeyframe {
  // ... existing
  maNouvelleProp: number
}

// 2. Implémenter l'interpolation
const interpolatedProp = lerp(
  beforeKeyframe.maNouvelleProp,
  afterKeyframe.maNouvelleProp,
  t
)

// 3. Appliquer dans useFrame
groupRef.current.maNouvelleProp = interpolatedProp
```

### Debug Three.js

```typescript
// Afficher les axes (X=rouge, Y=vert, Z=bleu)
import { AxesHelper } from 'three'
scene.add(new AxesHelper(5))

// Afficher les bounding boxes
import { BoxHelper } from 'three'
const box = new BoxHelper(mesh, 0xff0000)
scene.add(box)

// Stats de performance
import Stats from 'three/examples/jsm/libs/stats.module'
const stats = Stats()
document.body.appendChild(stats.dom)
```

## Troubleshooting

### Problème: Modèle ne s'affiche pas
**Solutions**:
1. Vérifier le chemin du modèle (doit commencer par `/models/`)
2. Vérifier la console pour erreurs de chargement
3. Vérifier que le modèle a au moins 2 keyframes
4. Vérifier `visible: true` dans la config

### Problème: Animation saccadée
**Solutions**:
1. Réduire le nombre de polygones du modèle
2. Augmenter le damping (0.1 → 0.2)
3. Vérifier les performances GPU (F12 > Performance)
4. Réduire la qualité des ombres/textures

### Problème: Voir à travers le modèle
**Solution appliquée**:
Utiliser `DoubleSide` avec depth testing (voir section "Système de Rendu 3D").

## Ressources

### Documentation
- [Three.js Docs](https://threejs.org/docs/)
- [React Three Fiber](https://docs.pmnd.rs/react-three-fiber)
- [Next.js](https://nextjs.org/docs)

### Outils
- [glTF Viewer](https://gltf-viewer.donmccurdy.com/) - Prévisualiser les modèles
- [Blender](https://www.blender.org/) - Modélisation et export GLTF
- [gltf-transform](https://gltf-transform.dev/) - Optimisation CLI

---

**Dernière mise à jour**: 2026-01-14
**Mainteneur**: Claude Code
**Version de l'éditeur**: 1.0.0

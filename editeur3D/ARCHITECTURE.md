# Architecture de l'Éditeur 3D

## Vue d'ensemble

Éditeur 3D interactif basé sur Next.js 16 et React Three Fiber permettant de créer des expériences de scroll 3D avec animations, lumières dynamiques, et textes animés.

## Stack Technique

- **Framework**: Next.js 16.0.10 (Turbopack)
- **Rendu 3D**: React Three Fiber + Three.js
- **UI Components**: Shadcn/ui + Tailwind CSS
- **Language**: TypeScript
- **Backend**: Laravel (API de scan de modèles)

## Structure des Fichiers

```
editeur3D/
├── app/
│   ├── layout.tsx              # Layout principal de l'application
│   └── page.tsx                # Page d'accueil
├── components/
│   ├── animation-editor.tsx    # Composant principal de l'éditeur
│   ├── scroll-experience.tsx   # Scène 3D et logique de scroll
│   ├── apple-products-scene.tsx # Rendu des produits 3D
│   ├── settings-panel.tsx      # Panel de paramètres et scan de modèles
│   └── ui/                     # Composants UI (Shadcn)
├── public/
│   ├── models/                 # Modèles 3D (.glb, .gltf)
│   └── editeur/                # Build statique déployé
└── out/                        # Output du build Next.js
```

## Architecture des Composants

### 1. ScrollExperience (Composant racine)

**Fichier**: `components/scroll-experience.tsx`

**Responsabilités**:
- Gère l'état global de l'animation (scrollProgress, config, modes)
- Coordonne la scène 3D et le panneau d'édition
- Gère les événements de scroll et les interactions

**État principal**:
```typescript
const [scrollProgress, setScrollProgress] = useState(0)
const [animationConfig, setAnimationConfig] = useState<AnimationConfig>(defaultConfig)
const [grabMode, setGrabMode] = useState<"watch" | "iphone" | "macbook" | null>(null)
const [textGrabMode, setTextGrabMode] = useState<string | null>(null)
const [gizmoMode, setGizmoMode] = useState<string | null>(null)
const [lightGizmoMode, setLightGizmoMode] = useState<string | null>(null)
```

**Migration automatique des lumières**:
```typescript
// Ligne 815-836: Migration des lumières sans keyframes au montage
const [animationConfig, setAnimationConfig] = useState<AnimationConfig>(() => {
  const config = { ...defaultConfig }
  config.lights = config.lights.map((light) => {
    if (!light.keyframes || light.keyframes.length === 0) {
      return { ...light, keyframes: [/* keyframe par défaut */] }
    }
    return light
  })
  return config
})
```

### 2. AnimationEditor (Panneau d'édition)

**Fichier**: `components/animation-editor.tsx`

**Responsabilités**:
- Interface utilisateur pour éditer la configuration
- Gestion des onglets (3D, Texte, Lumières, Paramètres)
- Import/Export de configuration JSON
- Ajout/Suppression/Modification d'éléments

**Onglets principaux**:
1. **3D** (Camera, Watch, iPhone, MacBook)
   - Édition des keyframes de caméra
   - Édition des keyframes de produits
   - Gizmos de transformation (translate, rotate)

2. **Texte**
   - Gestion des sections de texte avec modules
   - Édition de contenu, style, et keyframes
   - Mode "Grab" pour positionner le texte

3. **Lumières**
   - Ajout de lumières (ambient, directional, point, spot)
   - Édition des keyframes de lumière (position, intensité, couleur)
   - Gizmos 3D pour positionner les lumières

4. **Paramètres**
   - Scan automatique de modèles 3D
   - Gestion du catalogue de modèles
   - Export/Import de configuration

**Migration automatique** (lignes 1025-1131):
```typescript
// Auto-migration des lumières sans keyframes
useEffect(() => {
  const needsMigration = config.lights.some(
    (light) => !light.keyframes || light.keyframes.length === 0
  )
  if (needsMigration) {
    // Ajoute des keyframes par défaut
  }
}, [config.lights])

// Auto-migration des sections de texte sans modules
useEffect(() => {
  const needsMigration = config.textSections.some(
    (section) => !section.modules || section.modules.length === 0
  )
  if (needsMigration) {
    // Convertit ancien format vers nouveau format avec modules
  }
}, [config.textSections])
```

**Fonction d'ajout de section de texte** (ligne 1471-1526):
```typescript
const addTextSection = () => {
  const newSection: TextSection = {
    id: `text-${Date.now()}`,
    name: "Nouvelle Section",
    visible: true,
    modules: [
      { type: "subtitle", content: "NOUVEAU", keyframes: [...] },
      { type: "title", content: "Nouvelle Section", keyframes: [...] },
      { type: "description", content: "Description...", keyframes: [...] }
    ]
  }
  onConfigChange({ ...config, textSections: [...config.textSections, newSection] })
}
```

### 3. Scene (Scène 3D)

**Fichier**: `components/scroll-experience.tsx` (ligne 403-510)

**Responsabilités**:
- Rendu des lumières dynamiques
- Rendu des helpers visuels de lumières
- Rendu de la scène de produits
- Gestion de la caméra avec interpolation

**Rendu des lumières** (ligne 428-470):
```typescript
{animationConfig.lights.map((light) => {
  if (!light.visible) return null

  const { position, intensity, color } = interpolateLightKeyframes(light.keyframes, scrollProgress)

  switch (light.type) {
    case "ambient":
      return <ambientLight key={light.id} intensity={intensity} color={color} />
    case "directional":
      return <directionalLight position={[...]} intensity={intensity} color={color} castShadow />
    case "point":
      return <pointLight position={[...]} intensity={intensity} color={color} />
    case "spot":
      return <spotLight position={[...]} intensity={intensity} color={color} angle={0.5} />
  }
})}
```

### 4. LightHelper (Debug visuel des lumières)

**Fichier**: `components/scroll-experience.tsx` (ligne 189-280)

**Responsabilités**:
- Affiche des sphères colorées à la position des lumières
- Affiche des labels HTML avec nom, type, intensité, position
- Gère les gizmos TransformControls pour déplacer les lumières

**Caractéristiques**:
- Sphère de 0.8 unités avec opacité 0.8
- Anneau de glow pour meilleure visibilité
- Label HTML flottant avec informations
- Flèches directionnelles pour lumières directionnelles/spot
- Gizmo actif uniquement quand `lightGizmoMode === light.id`

**Fix des hooks React** (ligne 200-213):
```typescript
// ✅ TOUS les hooks AVANT le return conditionnel
const helperRef = useRef<THREE.Group>(null)
const [isMounted, setIsMounted] = useState(false)
const { position, intensity, color } = interpolateLightKeyframes(...)
const isActive = lightGizmoMode === light.id

useEffect(() => {
  if (helperRef.current && !isMounted) {
    setIsMounted(true)
  }
}, [isMounted])

// ✅ Return conditionnel APRÈS tous les hooks
if (light.type === "ambient") return null
```

### 5. SettingsPanel (Gestion des modèles)

**Fichier**: `components/settings-panel.tsx`

**Responsabilités**:
- Scan automatique/manuel des modèles 3D
- Ajout/Suppression de modèles
- Ajout de produits à la scène depuis le catalogue
- Export/Import de configuration

**Scan automatique** (ligne 38-44):
```typescript
useEffect(() => {
  if (config.settings.availableModels.length === 0) {
    console.log("[SettingsPanel] No models found, auto-scanning...")
    handleScanModels()
  }
}, []) // Run once on mount
```

**API de scan** (ligne 46-69):
```typescript
const handleScanModels = async () => {
  setIsScanning(true)
  try {
    const cleanPath = modelsPath.replace(/^\/editeur/, '')
    const response = await fetch(`/api/scan-models?path=${encodeURIComponent(cleanPath)}`)
    const models = await response.json()

    onConfigChange({
      ...config,
      settings: {
        ...config.settings,
        modelsPath,
        availableModels: models,
      }
    })

    alert(`${models.length} modèle(s) trouvé(s) !`)
  } catch (error) {
    alert("Erreur lors du scan des modèles.")
  } finally {
    setIsScanning(false)
  }
}
```

## Structure de Données

### AnimationConfig (Interface principale)

```typescript
interface AnimationConfig {
  settings: ProjectSettings
  camera: {
    keyframes: CameraKeyframe[]
    damping: number
  }
  products: {
    [key: string]: ProductConfig
  }
  textSections: TextSection[]
  lights: LightConfig[]
  globalDamping: number
  useWorldRotation: boolean
}
```

### ProjectSettings

```typescript
interface ProjectSettings {
  modelsPath: string
  availableModels: Model3DConfig[]
  projectName: string
  projectDescription: string
}

interface Model3DConfig {
  id: string
  name: string
  url: string
  size?: number
  extension?: string
}
```

### LightConfig (Système de lumières)

```typescript
interface LightConfig {
  id: string
  type: "ambient" | "directional" | "point" | "spot"
  name: string
  keyframes: LightKeyframe[]
  visible: boolean
}

interface LightKeyframe {
  id: string
  scrollPosition: number  // 0-1
  position: { x: number; y: number; z: number }
  intensity: number
  color: string  // Hex color
}
```

### TextSection (Système de texte avec modules)

```typescript
interface TextSection {
  id: string
  name: string
  modules: TextModule[]
  visible: boolean
}

interface TextModule {
  id: string
  type: "title" | "subtitle" | "description" | "custom"
  content: string
  fontSize?: string        // Tailwind class (ex: "text-6xl")
  fontWeight?: string      // Tailwind class (ex: "font-bold")
  className?: string       // Classes CSS additionnelles
  keyframes: TextKeyframe[]
  visible: boolean
}

interface TextKeyframe {
  id: string
  scrollPosition: number   // 0-1
  opacity: number          // 0-1
  positionX: number        // Pourcentage (0-100)
  positionY: number        // Pourcentage (0-100)
}
```

### ProductConfig (Produits 3D)

```typescript
interface ProductConfig {
  name: string
  modelUrl: string
  visible: boolean
  keyframes: ProductKeyframe[]
}

interface ProductKeyframe {
  id: string
  scrollPosition: number   // 0-1
  position: { x: number; y: number; z: number }
  rotation: { x: number; y: number; z: number }  // Degrés
  scale: number
  opacity: number
}
```

## Système d'Interpolation

### Interpolation de keyframes

Toutes les animations utilisent une interpolation smooth entre les keyframes basée sur la position de scroll.

**Fonction générique** (ligne 20-45):
```typescript
function interpolateKeyframes(keyframes, scrollProgress) {
  // Trouve les keyframes avant et après
  let prev = keyframes[0]
  let next = keyframes[keyframes.length - 1]

  for (let i = 0; i < keyframes.length - 1; i++) {
    if (keyframes[i].scrollPosition <= scrollProgress &&
        keyframes[i + 1].scrollPosition >= scrollProgress) {
      prev = keyframes[i]
      next = keyframes[i + 1]
      break
    }
  }

  // Calcule le facteur d'interpolation avec smoothstep
  const t = (scrollProgress - prev.scrollPosition) / (next.scrollPosition - prev.scrollPosition)
  const smoothT = t * t * (3 - 2 * t)  // Smoothstep

  return interpolatedValue
}
```

## Système de Gizmos

### Types de gizmos disponibles

1. **TransformControls de caméra**: Positionnement de la caméra
2. **TransformControls de produits**: Position et rotation des objets 3D
3. **TransformControls de lumières**: Positionnement des lumières
4. **Grab mode pour texte**: Déplacement 2D des textes

### Gizmo de lumière (ligne 263-277):
```typescript
{isActive && onLightGizmoChange && isMounted && helperRef.current && (
  <TransformControls
    object={helperRef.current}
    mode="translate"
    size={1}
    onObjectChange={() => {
      if (!helperRef.current) return
      onLightGizmoChange(light.id, {
        x: helperRef.current.position.x,
        y: helperRef.current.position.y,
        z: helperRef.current.position.z,
      })
    }}
  />
)}
```

## Flux de Données

### 1. État → UI
```
ScrollExperience (state)
    ↓
AnimationEditor (props)
    ↓
Onglets/Formulaires
```

### 2. UI → État
```
Formulaires
    ↓
onConfigChange callback
    ↓
setAnimationConfig (ScrollExperience)
    ↓
Re-render de la scène 3D
```

### 3. Scroll → Animation
```
window.scrollY
    ↓
scrollProgress (0-1)
    ↓
interpolateKeyframes()
    ↓
Position/Rotation/Opacity
    ↓
Rendu 3D
```

## API Backend (Laravel)

### Route de scan de modèles

**Endpoint**: `GET /api/scan-models?path=/models`

**Contrôleur**: `App\Http\Controllers\ModelScannerController@scanModels`

**Réponse**:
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

**Logique**:
1. Récupère le chemin depuis query params
2. Scanne `public/{path}` pour les fichiers `.glb` et `.gltf`
3. Formate les noms de fichiers (remplace _ par espaces, capitalise)
4. Retourne un tableau de modèles

## Configuration du Projet

### next.config.mjs

```javascript
const nextConfig = {
  output: 'export',           // Export statique pour Laravel
  typescript: {
    ignoreBuildErrors: true,
  },
  images: {
    unoptimized: true,       // Pas d'optimisation d'images
  },
  basePath: '/editeur',      // Préfixe pour toutes les routes
  assetPrefix: '/editeur',   // Préfixe pour tous les assets
}
```

### Déploiement

**Build**:
```bash
cd editeur3D
npm run build
```

**Copie vers Laravel**:
```bash
# Windows PowerShell
Remove-Item -Recurse -Force public\editeur
Copy-Item -Recurse -Force editeur3D\out public\editeur
```

**Route Laravel** (routes/web.php):
```php
Route::get('/editeur', function() {
    return response()->file(public_path('editeur/index.html'));
})->name('editeur');
```

## Migrations et Rétrocompatibilité

### Migration automatique des lumières

**Problème**: Anciennes configs n'ont pas de `keyframes` pour les lumières.

**Solution**: Migration automatique au chargement dans `ScrollExperience` (ligne 815-836):
```typescript
config.lights = config.lights.map((light) => {
  if (!light.keyframes || light.keyframes.length === 0) {
    return {
      ...light,
      keyframes: [{
        id: `lkf-${Date.now()}-${Math.random()}`,
        scrollPosition: 0,
        position: { x: 0, y: 10, z: 0 },
        intensity: 1,
        color: "#ffffff",
      }]
    }
  }
  return light
})
```

### Migration automatique des sections de texte

**Problème**: Anciennes configs utilisent `title/subtitle/description` au lieu de `modules[]`.

**Solution**: Migration automatique dans `AnimationEditor` (ligne 1063-1131):
```typescript
config.textSections = config.textSections.map((section: any) => {
  if (!section.modules || section.modules.length === 0) {
    const modules = []

    if (section.subtitle) {
      modules.push({
        id: `module-${Date.now()}-subtitle`,
        type: "subtitle",
        content: section.subtitle,
        keyframes: section.keyframes || []
      })
    }
    // ... idem pour title et description

    return {
      id: section.id,
      name: section.title || section.name || "Section sans nom",
      modules: modules,
      visible: section.visible ?? true,
    }
  }
  return section
})
```

## Problèmes Connus et Solutions

### 1. Hooks React conditionnels ❌

**Erreur**: `Minified React error #310`

**Cause**: Appel de hooks (`useState`, `useEffect`) après un `return` conditionnel.

**Solution**: Toujours placer TOUS les hooks AVANT tout `return` conditionnel.

```typescript
// ❌ Incorrect
if (condition) return null
useEffect(() => {}, [])

// ✅ Correct
useEffect(() => {}, [])
if (condition) return null
```

### 2. Lumières sans éclairage ⚠️

**Cause**: Lumières n'ont pas de `keyframes` ou `keyframes` est vide.

**Solution**: Migration automatique ajoutée dans `ScrollExperience`.

### 3. Crash lors de l'ajout de section de texte ❌

**Erreur**: `Cannot read properties of undefined (reading 'flatMap')`

**Cause**: `addTextSection` créait des sections avec l'ancien format sans `modules`.

**Solution**: Mise à jour de `addTextSection` pour créer 3 modules par défaut.

### 4. Modèles 3D non détectés 🔍

**Cause**: Pas de scan automatique au démarrage.

**Solution**: Auto-scan ajouté dans `SettingsPanel` (ligne 38-44).

## Performance

### Optimisations

1. **Interpolation smooth** avec smoothstep au lieu de lerp linéaire
2. **Damping** pour les transitions fluides de caméra
3. **useRef** pour éviter les re-renders inutiles
4. **Memoization** des calculs d'interpolation
5. **Rendu conditionnel** (`visible` flags)

### Limitations

- Export statique = pas de SSR
- Turbopack en mode production = avertissements
- Three.js bundle = ~500KB minimum

## Commandes Utiles

```bash
# Développement
cd editeur3D
npm run dev        # Port 3000

# Production
npm run build      # Génère out/
npm start          # Serveur de prod

# Laravel
php artisan serve  # Port 8000
```

## Extensions Futures

### Fonctionnalités potentielles

1. **Animation timeline** avec preview
2. **Undo/Redo** avec historique
3. **Templates** de configurations prédéfinis
4. **Export vidéo** de l'animation
5. **Collaboration temps réel**
6. **Asset manager** avec upload de modèles
7. **Physique** avec Cannon.js
8. **Post-processing** avec effets visuels

## Support

- **Documentation Three.js**: https://threejs.org/docs/
- **React Three Fiber**: https://docs.pmnd.rs/react-three-fiber
- **Next.js**: https://nextjs.org/docs
- **Shadcn/ui**: https://ui.shadcn.com/

---

**Version**: 1.0.0
**Dernière mise à jour**: 2026-01-14
**Auteur**: Claude Code

# Guide d'Intégration - Animation Engine V2

## Comment Intégrer l'Animation Engine V2 dans Vos Pages HTML/Laravel

Ce guide explique comment utiliser l'Animation Engine V2 dans vos pages existantes.

---

## 📁 Fichiers de Démonstration

### Fichier Original
- **Emplacement:** `resources/views/demo/simotion.blade.php`
- **URL:** `http://localhost:8000/demo/simotion`
- **Statut:** Page HTML statique sans animations

### Fichier avec Animations V2
- **Emplacement:** `resources/views/demo/simotion-v2.blade.php`
- **URL:** `http://localhost:8000/demo/simotion-v2` (à ajouter dans routes)
- **Statut:** ✅ Intégration complète Animation Engine V2

---

## 🎯 Types d'Animations Implémentées

### 1. **Animations au Chargement (Timeline)**
Ces animations se déclenchent automatiquement au chargement de la page:

```javascript
{
    id: "hero-badge-entrance",
    type: "timeline",
    trigger: {
        type: "timeline",
        startTime: 200,      // Démarre après 200ms
        duration: 800,       // Dure 800ms
        autoPlay: true       // Lance automatiquement
    },
    keyframes: [
        { progress: 0, values: { opacity: 0, positionY: -30 } },
        { progress: 1, values: { opacity: 1, positionY: 0 } }
    ]
}
```

**Éléments animés:**
- ✅ Badge "Nouveau en 2025" - Fade in + Slide down
- ✅ Titre principal - Fade in + Scale
- ✅ Description - Fade in + Slide up
- ✅ Boutons - Staggered entrance avec bounce

---

### 2. **Animations au Scroll**
Ces animations se déclenchent pendant le scroll:

```javascript
{
    id: "features-title-scroll",
    type: "scroll",
    trigger: {
        type: "scroll",
        scrollRange: [0.2, 0.35]  // Entre 20% et 35% du scroll
    },
    keyframes: [
        { progress: 0, values: { opacity: 0, positionY: 50 } },
        { progress: 1, values: { opacity: 1, positionY: 0 } }
    ]
}
```

**Éléments animés:**
- ✅ Navbar - Change d'opacité au scroll
- ✅ Titre "Features" - Apparaît en scrollant
- ✅ Feature Cards - Apparition en cascade (staggered)
- ✅ Section Stats - Slide up au scroll
- ✅ CTA Box - Scale + Fade au scroll

---

### 3. **Animations au Clic (Event)**
Ces animations se déclenchent au clic:

```javascript
{
    id: "btn-start-click",
    type: "event",
    trigger: {
        type: "event",
        eventType: "click",
        selector: "#btn-start"
    },
    keyframes: [
        { progress: 0, values: { scale: 1 } },
        { progress: 0.5, values: { scale: 1.1 } },
        { progress: 1, values: { scale: 1 } }
    ]
}
```

**Éléments animés:**
- ✅ Bouton "Commencer gratuitement" - Pulse au clic
- ✅ Bouton CTA - Bounce au clic

---

### 4. **Animations au Hover (Event)**
Ces animations se déclenchent au survol:

```javascript
{
    id: "logo-hover",
    type: "event",
    trigger: {
        type: "event",
        eventType: "hover",
        selector: "#logo"
    },
    keyframes: [
        { progress: 0, values: { scale: 1 } },
        { progress: 0.5, values: { scale: 1.1 } },
        { progress: 1, values: { scale: 1 } }
    ]
}
```

**Éléments animés:**
- ✅ Feature Cards - Scale au hover
- ✅ Logo - Pulse au hover

---

## 🛠️ Comment Modifier Votre Page Existante

### Option 1: Utiliser la Version V2 Directement

**Étape 1:** Ajouter la route dans `routes/web.php`:

```php
Route::get('/demo/simotion-v2', function () {
    return view('demo.simotion-v2');
});
```

**Étape 2:** Accéder à l'URL:
```
http://localhost:8000/demo/simotion-v2
```

---

### Option 2: Modifier la Page Existante

Pour intégrer Animation Engine V2 dans `simotion.blade.php` existant:

**Étape 1:** Ouvrir `resources/views/demo/simotion.blade.php`

**Étape 2:** Avant la balise `</body>`, ajouter:

```html
<!-- ANIMATION ENGINE V2 -->
<script type="module">
    // Copier tout le contenu du script depuis simotion-v2.blade.php
    // (lignes 430 à 820)
</script>
```

**Étape 3:** Sauvegarder et rafraîchir la page.

---

## 📝 Comment Personnaliser les Animations

### Exemple 1: Changer la Durée d'une Animation

**Avant:**
```javascript
trigger: {
    type: "timeline",
    startTime: 200,
    duration: 800,    // ← 800ms
}
```

**Après:**
```javascript
trigger: {
    type: "timeline",
    startTime: 200,
    duration: 1500,   // ← 1.5 secondes (plus lent)
}
```

---

### Exemple 2: Ajouter une Nouvelle Animation au Scroll

```javascript
{
    id: "my-custom-animation",
    name: "Mon Animation Personnalisée",
    type: "scroll",
    enabled: true,
    priority: 50,
    easing: "easeOutCubic",
    trigger: {
        type: "scroll",
        scrollRange: [0.3, 0.5]  // Entre 30% et 50% du scroll
    },
    targets: [{
        type: "html",
        selector: "#mon-element"  // ← Votre sélecteur CSS
    }],
    keyframes: [
        {
            progress: 0,
            values: {
                opacity: 0,     // Invisible
                positionX: -100 // Décalé à gauche
            }
        },
        {
            progress: 1,
            values: {
                opacity: 1,     // Visible
                positionX: 0    // Position normale
            }
        }
    ]
}
```

---

### Exemple 3: Créer une Animation au Clic

```javascript
{
    id: "my-button-click",
    name: "Animation Bouton Personnalisé",
    type: "event",
    enabled: true,
    priority: 100,
    easing: "easeOutBounce",
    trigger: {
        type: "event",
        eventType: "click",
        selector: "#mon-bouton"
    },
    targets: [{
        type: "html",
        selector: "#mon-bouton"
    }],
    keyframes: [
        { progress: 0, values: { scale: 1, rotation: 0 } },
        { progress: 0.5, values: { scale: 1.2, rotation: 10 } },
        { progress: 1, values: { scale: 1, rotation: 0 } }
    ]
}
```

---

## 🎨 Propriétés Disponibles

### Propriétés CSS que vous pouvez animer:

| Propriété | Description | Valeurs |
|-----------|-------------|---------|
| `opacity` | Transparence | 0 à 1 |
| `scale` | Échelle | 0.5, 1, 1.5, etc. |
| `positionX` | Position horizontale | -100, 0, 100 (pixels) |
| `positionY` | Position verticale | -100, 0, 100 (pixels) |
| `rotation` | Rotation | 0, 90, 180 (degrés) |

---

## ⚡ Courbes d'Easing Disponibles

| Nom | Description | Usage |
|-----|-------------|-------|
| `linear` | Vitesse constante | Transitions simples |
| `easeOut` | Ralentit à la fin | Entrées naturelles |
| `easeOutCubic` | Ralentissement doux | Animations fluides |
| `easeOutBack` | Dépasse puis revient | Effets élastiques |
| `easeOutBounce` | Rebondit à la fin | Effets ludiques |
| `easeOutElastic` | Effet ressort | Micro-interactions |
| `easeInOutSine` | Doux des deux côtés | Loops |

---

## 🔧 Configuration Globale

```javascript
const animationConfig = {
    version: "2.0",
    animations: [
        // ... vos animations ici
    ],
    globalSettings: {
        defaultEasing: "easeInOut",     // Easing par défaut
        defaultDuration: 1000            // Durée par défaut (ms)
    }
};
```

---

## 📊 Utiliser les Presets de la Library

### Charger un Preset Existant

```javascript
// Importer la library de presets
import { AnimationLibrary } from './lib/presets/animation-library';

const library = new AnimationLibrary();

// Obtenir un preset (ex: "fade-in")
const fadeInPreset = library.getPreset("fade-in");

// Créer une animation depuis le preset
const myAnimation = library.createFromPreset("fade-in", {
    id: "my-fade-animation",
    name: "Mon Fade In",
    targets: [{
        type: "html",
        selector: "#mon-element"
    }]
});

// Ajouter à la config
animationConfig.animations.push(myAnimation);
```

### Presets Disponibles (30+)

**Entrances (6):**
- `fade-in` - Apparition en fondu
- `slide-in-left` - Glisse depuis la gauche
- `slide-in-right` - Glisse depuis la droite
- `slide-in-up` - Glisse depuis le bas
- `zoom-in` - Zoom avant
- `bounce-in` - Entrée rebondissante

**Exits (3):**
- `fade-out` - Disparition en fondu
- `slide-out-right` - Glisse vers la droite
- `zoom-out` - Zoom arrière

**Attention Seekers (5):**
- `pulse` - Pulsation
- `shake` - Secousse
- `bounce` - Rebond
- `wiggle` - Oscillation
- `flash` - Flash

**3D Transforms (2):**
- `rotate-3d` - Rotation 3D
- `flip-3d` - Flip 3D

---

## 🚀 Utiliser l'Éditeur Visuel

### Pages de Démonstration

1. **Éditeur de Keyframes:**
   ```
   http://localhost:3000/keyframes
   ```
   - Créer des animations visuellement
   - Drag & drop des keyframes
   - Preview en temps réel
   - Export JSON

2. **Gestionnaire de Séquences:**
   ```
   http://localhost:3000/sequences
   ```
   - Créer des séquences d'animations
   - 6 types (sequential, parallel, staggered, etc.)
   - Export de séquences complètes

3. **Moniteur de Performance:**
   ```
   http://localhost:3000/performance
   ```
   - Tester les performances
   - Stress test (jusqu'à 200 animations)
   - Métriques FPS en temps réel

---

## 🎬 Workflow Complet: De l'Éditeur à la Page

### Étape 1: Créer l'Animation dans l'Éditeur

1. Ouvrir `http://localhost:3000/keyframes`
2. Créer votre animation visuellement
3. Exporter en JSON

### Étape 2: Copier la Configuration

```javascript
// Depuis l'éditeur, copier la config exportée:
const exportedAnimation = {
    "id": "my-animation",
    "type": "scroll",
    // ... configuration complète
};
```

### Étape 3: Intégrer dans la Page HTML

```html
<script type="module">
    const animationConfig = {
        version: "2.0",
        animations: [
            // ← Coller l'animation exportée ici
            {
                "id": "my-animation",
                "type": "scroll",
                // ...
            }
        ]
    };

    const engine = new SimpleAnimationEngine(animationConfig);
    engine.init();
</script>
```

---

## 📦 Utiliser l'Export/Import Manager

### Exporter Toutes Vos Animations

```javascript
import { ExportManager } from './lib/engine/export-manager';

const exportManager = new ExportManager();

// Exporter en JSON
const json = exportManager.export(animationConfig, {
    format: "json",
    prettify: true
});

// Télécharger le fichier
exportManager.exportAndDownload(
    animationConfig,
    "mes-animations.json"
);
```

### Importer des Animations

```javascript
import { ImportManager } from './lib/engine/import-manager';

const importManager = new ImportManager();

// Importer depuis un fichier
const result = await importManager.importFromFile(file);

if (result.success) {
    animationConfig.animations = result.data.config.animations;
    engine.init();
}
```

---

## 🔍 Debugging & Logs

### Activer les Logs Console

```javascript
class SimpleAnimationEngine {
    init() {
        console.log('[AnimationEngine] Initializing...');
        console.log('[AnimationEngine] Animations:', this.animations.length);

        // Afficher chaque animation
        this.animations.forEach(anim => {
            console.log(`  - ${anim.name} (${anim.type})`);
        });
    }
}
```

### Vérifier les Animations Actives

```javascript
// Dans la console du navigateur:
window.animationEngine = engine;

// Puis:
animationEngine.animations          // Liste des animations
animationEngine.scrollProgress      // Progress du scroll (0-1)
```

---

## ⚠️ Points Importants

### 1. Sélecteurs CSS
- Assurez-vous que vos éléments ont des **ID** ou **classes** uniques
- Utilisez `#id` pour cibler un élément unique
- Utilisez `.class` pour cibler plusieurs éléments

### 2. Ordre des Animations
- Les animations **timeline** se lancent dans l'ordre de `startTime`
- Les animations **scroll** se déclenchent selon `scrollRange`
- Les animations **event** se déclenchent à l'interaction

### 3. Performance
- Limitez les animations simultanées (max ~100 pour 60 FPS)
- Utilisez `will-change` CSS pour les propriétés animées fréquemment
- Préférez `transform` et `opacity` (GPU-accelerated)

### 4. Responsive
- Testez sur mobile (désactivez certaines animations si nécessaire)
- Utilisez les conditions `viewport` pour animations desktop-only

---

## 🎓 Exemples Avancés

### Exemple 1: Animation Conditionnelle (Desktop Only)

```javascript
{
    id: "desktop-only-animation",
    type: "scroll",
    enabled: true,
    conditions: [
        {
            type: "viewport",
            minWidth: 768  // Seulement si écran > 768px
        }
    ],
    // ... reste de la config
}
```

### Exemple 2: Séquence d'Animations

```javascript
import { SequenceManager } from './lib/engine/sequence-manager';

// Créer une séquence
const sequence = {
    id: "intro-sequence",
    name: "Séquence d'Introduction",
    items: SequenceManager.buildStaggered(
        ["anim-1", "anim-2", "anim-3"],
        200  // Delay de 200ms entre chaque
    )
};

// Jouer la séquence
engine.playSequence("intro-sequence");
```

### Exemple 3: Animation avec Callback

```javascript
{
    id: "animation-with-callback",
    type: "timeline",
    trigger: {
        type: "timeline",
        startTime: 0,
        duration: 1000,
        onComplete: () => {
            console.log("Animation terminée!");
            // Faire quelque chose après l'animation
        }
    },
    // ...
}
```

---

## 📚 Ressources Supplémentaires

### Documentation
- `ANIMATION_V2_PROJECT_SUMMARY.md` - Vue d'ensemble du projet
- `WEEK_2_SUMMARY.md` - Système de timeline et playback
- `WEEK_3_SUMMARY.md` - Performance, presets, export/import

### Exemples de Code
- `editeur3D/app/sequences/page.tsx` - Démo séquences
- `editeur3D/app/keyframes/page.tsx` - Éditeur visuel
- `editeur3D/app/performance/page.tsx` - Tests de performance

### APIs Complètes
- `editeur3D/lib/engine/animation-engine.ts` - Moteur principal
- `editeur3D/lib/presets/animation-library.ts` - Library de presets
- `editeur3D/lib/engine/export-manager.ts` - Export/Import

---

## ✅ Checklist d'Intégration

- [ ] Ajouter les IDs/classes sur vos éléments HTML
- [ ] Copier le script Animation Engine dans votre page
- [ ] Configurer vos animations dans `animationConfig`
- [ ] Tester dans le navigateur
- [ ] Vérifier la console pour les logs
- [ ] Optimiser les performances (60 FPS)
- [ ] Tester sur mobile/tablette
- [ ] Ajouter des fallbacks CSS si JavaScript désactivé

---

## 🆘 Support

Si vous rencontrez des problèmes:

1. **Vérifier la console** - Tous les logs sont préfixés `[AnimationEngine]`
2. **Vérifier les sélecteurs** - Assurez-vous que `querySelector` trouve vos éléments
3. **Tester l'animation isolément** - Commenter les autres pour débugger
4. **Vérifier la syntaxe JSON** - Utilisez un validateur JSON en ligne

---

**Animation Engine V2 - Prêt pour la Production ✅**

*Documentation créée le 17 janvier 2026*

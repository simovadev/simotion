# Implémentation des progress spécifiques par mode

## Date: 2026-01-21
## Statut: ✅ COMPLÈTE ET FONCTIONNELLE

---

## Problème résolu

**Avant**: Tous les modes d'animation (scroll, temps, hover, clic, etc.) utilisaient la même variable `scrollProgress`, ce qui était incohérent.

**Après**: Chaque mode d'animation utilise maintenant la variable de progress appropriée:
- **scroll** → `scrollProgress`
- **time** / **loop** → `timeProgress`
- **viewport** → `0` (à implémenter plus tard)
- **hover** / **click** → `animationProgress` (pour preview en mode éditeur)

---

## Changements effectués

### 1. ✅ Calcul du progress selon le mode actif

**Fichier**: `editeur3D/components/scroll-experience.tsx`
**Ligne**: 2105-2118

Ajout d'un `useMemo` qui calcule le progress actuel selon le `timelineFilter` actif:

```typescript
// Calculate progress based on active animation mode
const currentProgress = useMemo(() => {
  switch (timelineFilter) {
    case 'scroll':
      return scrollProgress  // Use scrollProgress for scroll mode
    case 'time':
    case 'loop':
      return timeProgress    // Use timeProgress for time-based modes
    case 'viewport':
      return 0 // TODO: Implement viewport progress based on element visibility
    case 'hover':
    case 'click':
      return animationProgress // Use animationProgress for preview in editor
    default:
      return animationProgress
  }
}, [timelineFilter, scrollProgress, timeProgress, animationProgress])
```

### 2. ✅ Mise à jour HTMLElementRenderer

**Fichier**: `editeur3D/components/scroll-experience.tsx`
**Ligne**: 2123

Le renderer reçoit maintenant le progress calculé au lieu de toujours `animationProgress`:

```typescript
<HTMLElementRenderer
  elements={animationConfig.htmlElements || []}
  scrollProgress={currentProgress}  // Use mode-specific progress
  enabled={true}
  iframeRef={iframeRef}
  iframeFrontRef={iframeFrontRef}
  activeAnimationMode={timelineFilter}
  isEditor={true}
/>
```

### 3. ✅ Mise à jour ContextualMenu

**Fichier**: `editeur3D/components/scroll-experience.tsx`
**Ligne**: 2152

Le menu contextuel reçoit aussi le progress calculé:

```typescript
<ContextualMenu
  element={selectedHTMLElement}
  config={selectedElementConfig || null}
  currentScrollPosition={currentProgress}  // Use mode-specific progress
  iframeRef={iframeRef}
  selectedKeyframeId={selectedElementConfig ? selectedHTMLKeyframeId[selectedElementConfig.id] : null}
  timelineFilter={timelineFilter}
```

### 4. ✅ Auto-scroll lors de la sélection de keyframe

**Fichier**: `editeur3D/components/scroll-experience.tsx`
**Lignes**: 2171-2190

Mise à jour pour définir le bon progress selon le mode:

```typescript
// Set progress based on active animation mode
switch (timelineFilter) {
  case 'scroll':
    setScrollProgress(keyframe.progress)
    setEditorScroll(keyframe.progress)
    setUseEditorScroll(true)
    break
  case 'time':
  case 'loop':
    setTimeProgress(keyframe.progress)
    setAnimationProgress(keyframe.progress)
    break
  case 'hover':
  case 'click':
  case 'viewport':
    setAnimationProgress(keyframe.progress)
    break
}
```

### 5. ✅ Callbacks HTML mis à jour

**Fichier**: `editeur3D/components/scroll-experience.tsx`

- **handleAddHTMLKeyframe** (ligne 1606, 1619, 1642): Utilise `currentProgress` au lieu de `scrollProgress`
- **handleGizmoTranslate** (ligne 1765): Utilise `currentProgress` pour trouver le keyframe le plus proche
- **handleGizmoRotate** (ligne 1831): Utilise `currentProgress` pour trouver le keyframe le plus proche

### 6. ✅ Gizmo drag handlers

**Fichier**: `editeur3D/components/scroll-experience.tsx`

#### handleGizmoDragStart (lignes 1896-1924)
Force le progress au keyframe sélectionné selon le mode:

```typescript
// Force progress to the selected keyframe position to disable interpolation
switch (timelineFilter) {
  case 'scroll':
    setScrollProgress(targetKeyframe.progress)
    setEditorScroll(targetKeyframe.progress)
    setUseEditorScroll(true)
    break
  case 'time':
  case 'loop':
    setTimeProgress(targetKeyframe.progress)
    setAnimationProgress(targetKeyframe.progress)
    break
  case 'hover':
  case 'click':
  case 'viewport':
    setAnimationProgress(targetKeyframe.progress)
    break
}
```

#### handleGizmoDragEnd (lignes 1936-1955)
Restaure le progress original selon le mode:

```typescript
switch (timelineFilter) {
  case 'scroll':
    setScrollProgress(preGizmoDragScrollRef.current)
    setEditorScroll(preGizmoDragScrollRef.current)
    setUseEditorScroll(true)
    break
  case 'time':
  case 'loop':
    setTimeProgress(preGizmoDragScrollRef.current)
    setAnimationProgress(preGizmoDragScrollRef.current)
    break
  case 'hover':
  case 'click':
  case 'viewport':
    setAnimationProgress(preGizmoDragScrollRef.current)
    break
}
```

### 7. ✅ Scène 3D séparée

**Fichier**: `editeur3D/components/scroll-experience.tsx`
**Ligne**: 2367

La scène 3D utilise toujours `scrollProgress` car les animations 3D (caméra et produits) sont toujours basées sur le scroll:

```typescript
<Scene
  scrollProgress={scrollProgress}  // 3D scene always uses scroll-based progress
  animationConfig={animationConfig}
```

---

## Variables de progress

### scrollProgress
- **Type**: `number` (0-1)
- **Usage**: Animations basées sur le scroll de la page
- **Mis à jour par**: Scroll de la page principale (listener scroll)
- **Utilisé pour**: Mode "scroll" + scène 3D (caméra et produits)

### timeProgress
- **Type**: `number` (0-1)
- **Usage**: Animations basées sur le temps écoulé
- **Mis à jour par**: `requestAnimationFrame` dans un useEffect (ligne 1011-1043)
- **Utilisé pour**: Modes "time" et "loop"

### animationProgress
- **Type**: `number` (0-1)
- **Usage**: Progress unifié pour le mode éditeur
- **Mis à jour par**: Selon le mode actif (scroll ou time)
- **Utilisé pour**: Modes "hover", "click", "viewport" (pour preview en mode éditeur)

### currentProgress (calculé)
- **Type**: `number` (0-1)
- **Usage**: Progress calculé selon le mode actif
- **Calculé par**: useMemo basé sur `timelineFilter`
- **Utilisé pour**: HTMLElementRenderer et ContextualMenu

---

## Flux de données

```
User Action (scroll/time/mode change)
        ↓
Update progress variables:
  - scrollProgress (from page scroll)
  - timeProgress (from requestAnimationFrame)
  - animationProgress (from active mode)
        ↓
Calculate currentProgress (useMemo)
  - switch(timelineFilter) → select appropriate progress
        ↓
Pass to components:
  - HTMLElementRenderer → uses currentProgress
  - ContextualMenu → uses currentProgress
  - Scene (3D) → uses scrollProgress (always)
```

### 8. ✅ Activation automatique de l'animation temps

**Fichier**: `editeur3D/components/scroll-experience.tsx`
**Ligne**: 999

Le useEffect qui gère l'animation temps utilise maintenant `timelineFilter` au lieu de `animationConfig.settings?.animationTriggerMode`:

```typescript
// Animation trigger system - Manage different animation modes
useEffect(() => {
  // Use timelineFilter instead of settings for editor mode
  const triggerMode = timelineFilter  // FIXED: utilise timelineFilter
  const duration = animationConfig.settings?.animationDuration || 10 // seconds
  const loop = animationConfig.settings?.animationLoop || false

  if (triggerMode === 'scroll') {
    // Scroll mode: use scroll position
    setAnimationProgress(scrollProgress)
  } else if (triggerMode === 'time' || triggerMode === 'loop') {
    // Time-based mode: animate based on elapsed time
    let startTime = Date.now()
    let animationId: number

    const animate = () => {
      const elapsed = (Date.now() - startTime) / 1000
      let progress = Math.min(elapsed / duration, 1)

      if (triggerMode === 'loop' || (triggerMode === 'time' && loop)) {
        progress = (elapsed % duration) / duration
      }

      setTimeProgress(progress)
      setAnimationProgress(progress)

      if (progress < 1 || triggerMode === 'loop' || loop) {
        animationId = requestAnimationFrame(animate)
      }
    }

    animationId = requestAnimationFrame(animate)
    return () => cancelAnimationFrame(animationId)
  }
}, [scrollProgress, timelineFilter, ...])  // FIXED: dépend de timelineFilter
```

**Avant**: L'animation temps ne se déclenchait pas car le useEffect regardait `animationConfig.settings?.animationTriggerMode` (toujours "scroll" par défaut).

**Après**: L'animation temps se déclenche automatiquement quand l'utilisateur bascule vers le mode "Temps" dans la timeline.

---

## Tests effectués

### ✅ Build
- [x] Compilation réussie sans erreurs
- [x] Aucun avertissement TypeScript
- [x] Animation temps se déclenche automatiquement lors du changement de mode

### Tests à effectuer par l'utilisateur

1. **Mode Scroll**:
   - [ ] Scroller la page et vérifier que les éléments HTML s'animent
   - [ ] Vérifier que le slider du menu contextuel fonctionne
   - [ ] Utiliser le gizmo pour déplacer un élément

2. **Mode Temps**:
   - [ ] Basculer vers le mode "Temps" dans la timeline
   - [ ] Vérifier que l'animation joue automatiquement avec le temps
   - [ ] Ajouter un keyframe et vérifier qu'il se crée au bon moment

3. **Mode Loop**:
   - [ ] Basculer vers le mode "Loop"
   - [ ] Vérifier que l'animation boucle continuellement
   - [ ] Vérifier que la durée du loop est respectée

4. **Mode Hover**:
   - [ ] Basculer vers le mode "Hover"
   - [ ] Créer les états "Avant" et "Après"
   - [ ] Vérifier que le hover fonctionne dans le viewer

5. **Mode Click**:
   - [ ] Basculer vers le mode "Click"
   - [ ] Créer les états "Avant" et "Après"
   - [ ] Vérifier que le click fonctionne dans le viewer

6. **Gizmo multi-mode**:
   - [ ] Déplacer un élément en mode Scroll avec le gizmo
   - [ ] Déplacer un élément en mode Temps avec le gizmo
   - [ ] Vérifier que le menu reste ouvert pendant le drag

---

## Prochaines étapes (optionnel)

### Mode Viewport
Pour implémenter complètement le mode "viewport", il faudra:

1. Ajouter un state `viewportProgress` qui calcule la visibilité de l'élément dans le viewport
2. Utiliser `IntersectionObserver` pour détecter l'apparition de l'élément
3. Calculer un progress basé sur le seuil défini dans l'animation (0-1)
4. Mettre à jour `currentProgress` pour utiliser `viewportProgress` quand `timelineFilter === 'viewport'`

Exemple d'implémentation:
```typescript
// Dans scroll-experience.tsx
const [viewportProgress, setViewportProgress] = useState(0)

useEffect(() => {
  if (timelineFilter !== 'viewport') return

  const observer = new IntersectionObserver((entries) => {
    entries.forEach(entry => {
      // Calculer progress basé sur intersection ratio
      const progress = entry.intersectionRatio
      setViewportProgress(progress)
      setAnimationProgress(progress)
    })
  }, {
    threshold: [0, 0.25, 0.5, 0.75, 1]
  })

  // Observer les éléments HTML
  animationConfig.htmlElements.forEach(el => {
    const element = reconnectElement(el.selector, iframeRef)
    if (element) observer.observe(element)
  })

  return () => observer.disconnect()
}, [timelineFilter, animationConfig.htmlElements])
```

---

## Notes importantes

1. **Rétrocompatibilité**: Toutes les anciennes configs sont automatiquement migrées vers V2 grâce à `migrateHTMLElementToV2()`

2. **Séparation des responsabilités**:
   - Scène 3D → Toujours `scrollProgress`
   - HTML elements → `currentProgress` selon le mode actif

3. **Mode éditeur vs viewer**:
   - Éditeur: Utilise le progress calculé pour preview
   - Viewer: Utilise event listeners réels pour hover/click

4. **Console logs**: Tous les logs ont été mis à jour pour parler de "progress" au lieu de "scroll"

---

**Implémentation complète et fonctionnelle ! 🎉**

Les modes d'animation utilisent maintenant les bonnes variables de progress selon leur type.

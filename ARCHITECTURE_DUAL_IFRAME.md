# Architecture Dual Iframe - Documentation

## Vue d'ensemble

Le système Simotion utilise maintenant une **architecture à double iframe** pour permettre à chaque élément HTML de passer individuellement devant ou derrière la scène 3D, tout en préservant à 100% leur CSS (gradients, fonts, pseudo-éléments, etc.).

## Problème résolu

### Ancien système (Clones)
- ❌ **CSS cassé**: Les clones perdaient les gradients, les fonts custom, les pseudo-éléments
- ❌ **Éléments non sélectionnables**: Les originaux étaient cachés, rendant la détection impossible
- ❌ **Complexité**: Copier les styles computed ne préserve pas le contexte CSS
- ❌ **Fragile**: Styles relatifs (.parent .child) ne fonctionnaient plus

### Nouveau système (Dual Iframe)
- ✅ **CSS 100% préservé**: Les éléments restent dans leur contexte HTML original
- ✅ **Sélection fonctionnelle**: Les éléments existent toujours dans l'iframe
- ✅ **Simplicité**: Pas de copie de styles, juste `visibility: hidden`
- ✅ **Robuste**: Fonctionne avec n'importe quel HTML, même complexe

## Architecture

```
DOM Principal
│
├─ Iframe BEHIND (z-index: 5)
│  ├─ HTML complet chargé
│  ├─ Script d'initialisation
│  └─ Éléments avec inFrontOf3D=true → visibility: hidden
│  └─ Éléments avec inFrontOf3D=false → VISIBLES
│
├─ Canvas 3D (z-index: 10)
│  └─ Scène Three.js avec les produits
│
└─ Iframe FRONT (z-index: 15, transparent)
   ├─ Même HTML chargé
   ├─ Script d'initialisation
   ├─ Éléments avec inFrontOf3D=false → visibility: hidden
   └─ Éléments avec inFrontOf3D=true → VISIBLES
```

## Fonctionnement détaillé

### 1. Chargement du HTML

Les deux iframes chargent le **même HTML** via `srcDoc`:

```typescript
const generateIframeSrcDoc = (showFrontElements: boolean) => {
  // Génère un script qui cache les éléments selon inFrontOf3D
  const hideScript = `
    <script>
      window.addEventListener('DOMContentLoaded', () => {
        const config = ${JSON.stringify(animationConfig.htmlElements)};
        config.forEach(el => {
          const element = document.querySelector(el.selector);
          if (element) {
            // Mode FRONT: cache les éléments derrière
            // Mode BEHIND: cache les éléments devant
            const shouldHide = ${showFrontElements}
              ? !el.inFrontOf3D
              : el.inFrontOf3D;

            if (shouldHide) {
              element.style.visibility = 'hidden';
            }
          }
        });
      });
    </script>
  `

  return `<!DOCTYPE html>...[HTML]...${hideScript}`
}

// Iframe derrière: showFrontElements=false
<iframe srcDoc={generateIframeSrcDoc(false)} />

// Iframe devant: showFrontElements=true
<iframe srcDoc={generateIframeSrcDoc(true)} />
```

### 2. Configuration des iframes

**Iframe BEHIND** (derrière la 3D):
```typescript
<iframe
  ref={iframeRef}
  style={{
    zIndex: 5,
    background: '#fff',
    pointerEvents: simotionEnabled ? 'none' : 'auto'
  }}
  srcDoc={generateIframeSrcDoc(false)}
/>
```

**Iframe FRONT** (devant la 3D):
```typescript
<iframe
  ref={iframeFrontRef}
  style={{
    zIndex: 15,
    background: 'transparent',  // Transparent pour voir la 3D
    pointerEvents: 'none'       // Toujours none (pas d'interaction)
  }}
  srcDoc={generateIframeSrcDoc(true)}
/>
```

### 3. Synchronisation du scroll

Les deux iframes sont synchronisées sur le même `scrollProgress`:

```typescript
const syncIframe = (iframe: HTMLIFrameElement | null) => {
  if (!iframe) return
  const iframeDoc = iframe.contentDocument
  const iframeMaxScroll = iframeDoc.documentElement.scrollHeight - iframe.clientHeight
  const targetScrollTop = scrollProgress * iframeMaxScroll

  iframeDoc.documentElement.scrollTop = targetScrollTop
  iframeDoc.body.scrollTop = targetScrollTop
}

// Syncer les deux iframes
syncIframe(iframeRef.current)      // Behind
syncIframe(iframeFrontRef.current) // Front
```

### 4. Animation des éléments

`HTMLElementRenderer` anime les éléments dans les **deux iframes**:

```typescript
const getElement = (config: HTMLElementConfig) => {
  // Choisir l'iframe appropriée selon inFrontOf3D
  const targetIframe = config.inFrontOf3D
    ? iframeFrontRef  // Élément devant → iframe front
    : iframeRef       // Élément derrière → iframe behind

  return reconnectElement(config.selector, targetIframe)
}

// Appliquer les animations
elements.forEach(config => {
  const element = getElement(config)  // Récupère dans la bonne iframe
  const styles = interpolateKeyframes(config.keyframes, scrollProgress)
  applyStylesToElement(element, styles)
})
```

## Contrôle individuel par élément

### Toggle devant/derrière

L'utilisateur peut basculer chaque élément individuellement via le menu contextuel:

```typescript
const handleToggleInFrontOf3D = (elementId: string) => {
  setAnimationConfig(prev => ({
    ...prev,
    htmlElements: prev.htmlElements?.map(el =>
      el.id === elementId
        ? { ...el, inFrontOf3D: !el.inFrontOf3D }
        : el
    )
  }))
}
```

Cela déclenche:
1. **Régénération des iframes** avec nouveaux scripts de visibilité
2. **Reconnexion des éléments** par HTMLElementRenderer
3. **Mise à jour visuelle** instantanée

### Exemple concret

Configuration:
```json
{
  "htmlElements": [
    { "id": "1", "selector": "#hero-title", "inFrontOf3D": true },
    { "id": "2", "selector": ".hero", "inFrontOf3D": false },
    { "id": "3", "selector": "#btn-start", "inFrontOf3D": true }
  ]
}
```

Résultat:
- **Iframe BEHIND** (z-index: 5): Affiche `.hero`, cache `#hero-title` et `#btn-start`
- **Iframe FRONT** (z-index: 15): Affiche `#hero-title` et `#btn-start`, cache `.hero`

L'utilisateur voit:
```
┌─────────────────────────────┐
│  #hero-title (devant) ◄───┐ │  z-index: 15
│  #btn-start (devant)      │ │
├───────────────────────────┼─┤
│   🎨 3D Scene            │ │  z-index: 10
├───────────────────────────┼─┤
│  .hero (derrière)        ◄┘ │  z-index: 5
└─────────────────────────────┘
```

## Overlay et sélection

L'overlay continue d'utiliser l'**iframe BEHIND** comme référence:

```typescript
<HTMLElementOverlay
  iframeRef={iframeRef}  // Toujours l'iframe behind
  htmlElements={animationConfig.htmlElements || []}
  onSelectElement={handleSelectHTMLElement}
/>
```

Pourquoi ça fonctionne:
- Les éléments existent dans les deux iframes
- Même si un élément est caché (visibility: hidden), il est toujours dans le DOM
- L'overlay peut détecter la position et la taille

## Performance

### Coût

- **Mémoire**: ~2x le DOM (deux iframes avec le même HTML)
- **CPU**: Minimal (les animations sont appliquées aux éléments déjà existants)
- **Rendu**: ~2x les éléments (mais la plupart sont `visibility: hidden`)

### Optimisations

1. **Iframe front transparente**: `background: transparent` évite un layer de background
2. **pointerEvents: none**: Pas de calculs d'événements pour l'iframe front
3. **Synchronisation scroll optimisée**: Une seule fonction réutilisée
4. **Cache des éléments**: HTMLElementRenderer cache les références DOM

### Stratégie de production

Pour la production (export final), deux options:

**Option A: Dual iframe (priorité: fiabilité)**
- Utiliser la même architecture
- CSS garanti à 100%
- Simplicité du code

**Option B: Clone optimisé (priorité: performance)**
- 1 iframe + clones pour éléments devant
- Clones générés à l'export (CSS pré-calculé)
- Plus complexe mais plus léger

*Recommandation actuelle: Option A pour commencer (fiabilité)*

## Fichiers modifiés

### 1. `scroll-experience.tsx`

**Ajouts:**
- `iframeFrontRef` (nouvelle ref)
- `generateIframeSrcDoc(showFrontElements)` (nouvelle fonction)
- Deux balises `<iframe>` au lieu d'une
- Synchronisation des deux iframes
- Suppression de `HTMLElementCloneRenderer`

**Lignes clés:**
- L1546-1606: `generateIframeSrcDoc`
- L1647-1668: Iframe BEHIND
- L1670-1691: Iframe FRONT
- L1450-1462: Synchronisation scroll

### 2. `html-element-renderer.tsx`

**Modifications:**
- Interface: ajout de `iframeFrontRef?`
- `getElement`: choix dynamique de l'iframe selon `inFrontOf3D`
- Suppression du skip des éléments `inFrontOf3D`
- Cleanup géré pour les deux iframes

**Lignes clés:**
- L7-13: Interface mise à jour
- L189-203: Fonction `getElement` avec sélection d'iframe
- L206-233: Application des styles dans la bonne iframe
- L240-251: Cleanup pour les deux iframes

### 3. Fichiers supprimés/non utilisés

- `html-element-clone-renderer.tsx`: Plus utilisé (mais conservé pour référence)

## Tests recommandés

### Test 1: CSS complexe

1. Charger [demo-simotion.html](../public/demo-simotion.html)
2. Sélectionner `#hero-title` (texte avec gradient)
3. Toggle "Devant la 3D"
4. **Vérifier**: Gradient préservé, fonts correctes

### Test 2: Toggle multiple

1. Charger le HTML de démo
2. Ajouter 3 éléments: `#hero-title`, `.hero`, `#btn-start`
3. Toggle chacun individuellement
4. **Vérifier**: Chaque toggle fonctionne indépendamment

### Test 3: Animations

1. Créer des keyframes pour un élément devant
2. Créer des keyframes pour un élément derrière
3. Scroller
4. **Vérifier**: Les deux s'animent correctement

### Test 4: Sélection overlay

1. Charger le HTML
2. Mode Simotion activé
3. Cliquer sur un élément
4. **Vérifier**: Overlay le détecte et l'entoure

## Limitations connues

1. **Double consommation mémoire**: Acceptable en dev, à surveiller en production
2. **Pas d'interaction dans iframe front**: `pointerEvents: none` (par design)
3. **Pas de vidéos en autoplay**: Les deux iframes démarrent les vidéos (doublon audio)

## Évolutions futures

### Court terme

- Export avec option dual iframe OU clone optimisé
- Tests de performance avec gros HTML (>1MB)

### Moyen terme

- Mode "Preview" avec une seule iframe (performance)
- Mode "Edit" avec dual iframe (fiabilité)

### Long terme

- Système de layers CSS (quand CSS Layers sera plus mature)
- Support de Web Components (encapsulation native)

## Conclusion

L'architecture dual iframe résout complètement les problèmes de CSS cassé et d'éléments non sélectionnables. C'est une solution robuste, simple et fiable qui préserve à 100% l'intégrité du HTML original.

**Avantages principaux:**
- ✅ CSS parfaitement préservé (gradients, fonts, pseudo-éléments, tout)
- ✅ Contrôle individuel par élément (pas de toggle global)
- ✅ Overlay fonctionne normalement
- ✅ Code simple et maintenable
- ✅ Export possible avec la même architecture

**Trade-off accepté:**
- ⚠️ 2x la mémoire (acceptable pour un éditeur)

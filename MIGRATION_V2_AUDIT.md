# Migration V2 - État des lieux et problèmes à corriger

## Résumé

Le système multi-animation V2 est partiellement implémenté. Voici l'état actuel :

### ✅ Ce qui fonctionne

1. **Menu contextuel (ContextualMenu)** - Entièrement migré vers V2
   - Utilise `migrateHTMLElementToV2()`
   - Filtre par `timelineFilter`
   - Affiche uniquement les keyframes du mode actif
   - Interface adaptée pour click/hover (boutons Avant/Après)

2. **Renderer HTML (HTMLElementRenderer)** - Partiellement migré
   - Utilise `activeAnimationMode` pour filtrer
   - Applique les styles du mode actif
   - Event listeners pour hover/click ajoutés

3. **Scroll Experience (scroll-experience.tsx)** - Partiellement migré
   - Callbacks principaux mis à jour (`handleUpdateHTMLKeyframe`, `handleAddHTMLKeyframe`, etc.)
   - Gizmo drag start mis à jour
   - State `timelineFilter` ajouté

### ❌ Ce qui ne fonctionne PAS / Problèmes identifiés

## 1. Animation Editor (animation-editor.tsx) - ⚠️ CRITIQUE

### Problème: Interfaces obsolètes
**Lignes 60, 68, 105** - Les interfaces utilisent encore `scrollPosition` au lieu de `progress`

```typescript
// ACTUEL (obsolète)
interface CameraKeyframe {
  id: string
  scrollPosition: number  // ❌
  // ...
}

// DEVRAIT ÊTRE
interface CameraKeyframe {
  id: string
  progress: number  // ✅
  // ...
}
```

### Problème: Timeline n'affiche pas tous les modes
**Lignes 1973-2000** - La timeline affiche uniquement camera et produits 3D en mode scroll

```typescript
// ACTUEL (ligne 1973)
{config.camera?.keyframes?.map((kf) => (
  <div
    style={{ left: `${kf.scrollPosition * 100}%` }}  // ❌ scrollPosition
    title={`Camera @ ${(kf.scrollPosition * 100).toFixed(0)}%`}
  />
))}
```

**Ce qu'il faut** :
- Filtrer par `timelineFilter`
- Pour HTML elements : afficher TOUS les keyframes de TOUTES les animations selon le filtre
- Utiliser `progress` au lieu de `scrollPosition`

### Problème: Fonctions de manipulation utilisent scrollPosition
**Lignes 790, 809, 918, 1396-1426** - Les fonctions addCameraKeyframe, addProductKeyframe, duplicateCameraKeyframe, duplicateProductKeyframe utilisent `scrollPosition`

```typescript
// ACTUEL (ligne 790)
const newKeyframe: CameraKeyframe = {
  id: `ckf-${Date.now()}-${Math.random().toString(36).substring(2, 9)}`,
  scrollPosition: currentScroll,  // ❌
  // ...
}

// DEVRAIT ÊTRE
const newKeyframe: CameraKeyframe = {
  id: `ckf-${Date.now()}-${Math.random().toString(36).substring(2, 9)}`,
  progress: currentScroll,  // ✅
  // ...
}
```

### Problème: Panel HTML affiche les anciens keyframes
**Lignes 2099-2120** - Le panel HTML liste les éléments avec leur ancien système de keyframes

**Ce qu'il faut** :
- Migrer chaque élément avec `migrateHTMLElementToV2()`
- Afficher le nombre total d'animations (pas de keyframes)
- Afficher un badge pour chaque type d'animation (Scroll, Temps, Hover, etc.)

## 2. Settings Panel (settings-panel.tsx) - ⚠️ MOYEN

### Problème: Export/Import utilise l'ancien format
Le fichier sauvegardé contient encore `scrollPosition` au lieu de `progress`

**Ce qu'il faut** :
- Lors de l'import : migrer automatiquement avec `migrateHTMLElementToV2()`
- Lors de l'export : convertir tout en format V2 unifié

## 3. Scroll Experience (scroll-experience.tsx) - ⚠️ MOYEN

### Problème: selectedKeyframe peut être obsolète
**Ligne ~1700** - Le calcul de `selectedKeyframe` pour le gizmo

Le code a été mis à jour mais il faut vérifier que ça fonctionne bien avec tous les modes.

## 4. Ghost Preview (ghost-preview.tsx) - ⚠️ FAIBLE

### Problème: Utilise probablement l'ancien système
Ce fichier n'a pas été vérifié en détail mais il utilise probablement `scrollPosition`.

## 5. HTML Timeline Track (html-timeline-track.tsx) - ⚠️ FAIBLE

### Problème: Composant séparé pour la timeline HTML
Ce composant existe mais n'est peut-être pas utilisé ou pas mis à jour pour V2.

---

## Plan de correction par priorité

### 🔴 PRIORITÉ 1 - Critique (bloque l'utilisation)

1. **Renommer scrollPosition → progress partout**
   - Interfaces : CameraKeyframe, ProductKeyframe, HTMLElementKeyframe
   - Toutes les fonctions de manipulation
   - Timeline rendering
   - Export/import

2. **Mettre à jour la timeline pour supporter les filtres**
   - Ajouter les boutons de filtre au header
   - Filtrer l'affichage selon timelineFilter
   - Afficher les keyframes HTML pour tous les modes

### 🟡 PRIORITÉ 2 - Important (améliore l'UX)

3. **Adapter le panel HTML**
   - Afficher les animations par type
   - Badges visuels pour chaque mode
   - Nombre total d'animations au lieu de keyframes

4. **Vérifier et corriger selectedKeyframe**
   - S'assurer que le gizmo fonctionne pour tous les modes
   - Vérifier l'auto-scroll lors de la sélection

### 🟢 PRIORITÉ 3 - Nice to have

5. **Nettoyer les fichiers obsolètes**
   - Supprimer animation-editor.tsx.bak
   - Vérifier ghost-preview.tsx
   - Vérifier html-timeline-track.tsx

6. **Améliorer l'import/export**
   - Migration automatique à l'import
   - Format unifié V2 à l'export

---

## Fichiers à modifier (liste complète)

### Critiques
- [ ] `editeur3D/components/animation-editor.tsx` (2094 lignes)
  - Interfaces (lignes 60-120)
  - Fonctions add/duplicate/delete keyframes (lignes 790-920)
  - Timeline rendering (lignes 1973-2000)
  - Panel HTML (lignes 2099-2120)

### Importants
- [ ] `editeur3D/components/scroll-experience.tsx` (2400+ lignes)
  - Vérifier selectedKeyframe (ligne ~1700)
  - Vérifier tous les callbacks

- [ ] `editeur3D/components/settings-panel.tsx`
  - Export (ligne à trouver)
  - Import (ligne à trouver)

### À vérifier
- [ ] `editeur3D/components/simotion/ghost-preview.tsx`
- [ ] `editeur3D/components/simotion/html-timeline-track.tsx`
- [ ] `editeur3D/components/dynamic-products-scene.tsx`
- [ ] `editeur3D/components/apple-products-scene.tsx`

---

## Tests à effectuer après corrections

1. [ ] Créer un élément HTML avec animation Scroll
2. [ ] Créer un élément HTML avec animation Hover
3. [ ] Créer un élément HTML avec animation Click
4. [ ] Créer un élément HTML avec animation Temps
5. [ ] Basculer entre les filtres de timeline
6. [ ] Vérifier que les keyframes s'affichent correctement
7. [ ] Utiliser le gizmo pour déplacer un élément
8. [ ] Sauvegarder et recharger la config
9. [ ] Vérifier que hover/click fonctionnent dans le viewer final
10. [ ] Tester avec plusieurs éléments ayant différents modes

---

## Estimation

- Correction interfaces + fonctions : **2-3 heures**
- Timeline avec filtres : **1-2 heures**
- Panel HTML : **1 heure**
- Tests et debugging : **1-2 heures**

**Total estimé : 5-8 heures de travail**

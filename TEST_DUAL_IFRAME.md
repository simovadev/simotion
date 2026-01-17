# Guide de test - Architecture Dual Iframe

## Tests à effectuer pour valider le système

### Préparation

1. Démarrer le serveur de dev:
```bash
cd editeur3D
npm run dev
```

2. Ouvrir l'éditeur dans le navigateur

3. Avoir le fichier [demo-simotion.html](public/demo-simotion.html) prêt

---

## Test 1: Chargement et CSS préservé ✓

**Objectif**: Vérifier que le CSS complexe est parfaitement préservé dans les deux iframes.

**Étapes:**
1. Dans l'éditeur, charger `http://localhost/demo-simotion.html`
2. Activer le mode Simotion
3. Observer le HTML dans les iframes

**Résultat attendu:**
- ✅ Texte `#hero-title` affiche le gradient bleu-violet
- ✅ Background avec radial-gradient visible
- ✅ Fonts correctes (-apple-system, BlinkMacSystemFont)
- ✅ Badges avec bordures et backgrounds semi-transparents
- ✅ Buttons avec gradients au hover

**Validation:**
- [ ] Gradient du titre visible
- [ ] Couleurs exactes comme dans le HTML original
- [ ] Aucun texte blanc sur fond blanc

---

## Test 2: Sélection d'éléments ✓

**Objectif**: Vérifier que l'overlay détecte correctement les éléments dans l'iframe behind.

**Étapes:**
1. Mode Simotion activé
2. Passer la souris sur différents éléments:
   - Le titre principal (`#hero-title`)
   - Le badge "Nouveau en 2025" (`#badge`)
   - Les boutons (`#btn-start`, `#btn-demo`)
   - Les feature cards (`#feature-1`, etc.)

**Résultat attendu:**
- ✅ Overlay orange apparaît au survol
- ✅ Dimensions correctes de la zone
- ✅ Nom de l'élément affiché en haut
- ✅ Click sélectionne l'élément

**Validation:**
- [ ] Tous les éléments sont détectables
- [ ] Overlay suit précisément la souris
- [ ] Click ouvre le panneau d'édition

---

## Test 3: Toggle devant/derrière ✓

**Objectif**: Vérifier que chaque élément peut passer individuellement devant ou derrière la 3D.

**Étapes:**
1. Sélectionner `#hero-title` (titre principal)
2. Clic droit → "Devant la 3D"
3. Observer le changement
4. Sélectionner `.hero-description`
5. Le laisser derrière la 3D
6. Ajouter un produit 3D au scroll 50%

**Résultat attendu:**
- ✅ `#hero-title` apparaît **devant** le produit 3D
- ✅ `.hero-description` apparaît **derrière** le produit 3D
- ✅ Gradient du titre toujours intact
- ✅ Pas de clignotement lors du toggle

**Validation:**
- [ ] Toggle fonctionne individuellement
- [ ] CSS préservé après toggle
- [ ] Ordre z-index correct (HTML derrière < 3D < HTML devant)

---

## Test 4: Animations scroll ✓

**Objectif**: Vérifier que les animations fonctionnent dans les deux iframes.

**Étapes:**
1. Sélectionner `#hero-title` (marqué devant)
2. Créer 2 keyframes:
   - Scroll 0%: opacity 1, scale 1
   - Scroll 50%: opacity 0, scale 0.5
3. Sélectionner `.hero` (marqué derrière)
4. Créer 2 keyframes:
   - Scroll 0%: opacity 1
   - Scroll 50%: opacity 0.3
5. Scroller la timeline

**Résultat attendu:**
- ✅ `#hero-title` fade out et scale down (dans iframe front)
- ✅ `.hero` fade partiellement (dans iframe behind)
- ✅ Animations fluides (smoothstep)
- ✅ Synchronisation parfaite entre les iframes

**Validation:**
- [ ] Animations s'appliquent correctement
- [ ] Pas de lag ou de décalage
- [ ] Interpolation smooth entre keyframes

---

## Test 5: Synchronisation scroll ✓

**Objectif**: Vérifier que les deux iframes scrollent en parfaite synchronisation.

**Étapes:**
1. Charger le HTML de démo (qui fait ~3 pages de hauteur)
2. Scroller la timeline de 0% à 100%
3. Observer les deux iframes (utiliser DevTools si besoin)

**Résultat attendu:**
- ✅ Iframe behind scroll exactement au même rythme
- ✅ Iframe front scroll exactement au même rythme
- ✅ Les deux restent parfaitement alignées
- ✅ Contenu visible identique (sauf éléments cachés)

**Validation:**
- [ ] Pas de décalage entre les iframes
- [ ] ScrollTop identique pour les deux

---

## Test 6: Cas complexe - Multiple éléments ✓

**Objectif**: Tester une configuration complexe avec plusieurs éléments devant/derrière.

**Étapes:**
1. Configurer:
   - `#hero-title` → DEVANT
   - `#badge` → DEVANT
   - `.hero` → DERRIÈRE
   - `#btn-start` → DEVANT
   - `#btn-demo` → DERRIÈRE
   - `.feature-card` (tous) → DERRIÈRE

2. Ajouter plusieurs produits 3D à différents scroll %
3. Scroller et observer

**Résultat attendu:**
- ✅ Titre et badge toujours visibles au-dessus de la 3D
- ✅ Hero background derrière la 3D
- ✅ `#btn-start` au-dessus, `#btn-demo` en-dessous
- ✅ Feature cards derrière la 3D
- ✅ CSS parfait pour tous

**Validation:**
- [ ] Chaque élément à la bonne profondeur
- [ ] Aucun bug visuel
- [ ] Performance acceptable

---

## Test 7: DevTools inspection ✓

**Objectif**: Vérifier l'architecture dans les DevTools du navigateur.

**Étapes:**
1. F12 → Elements
2. Inspecter le DOM
3. Chercher les deux iframes

**Résultat attendu:**
```html
<body>
  <!-- Iframe BEHIND -->
  <iframe
    id="simotion-preview-frame-behind"
    style="z-index: 5; background: rgb(255, 255, 255);"
  >
    #document
      <html>...</html>
  </iframe>

  <!-- Canvas 3D -->
  <div style="z-index: 10;">
    <canvas>...</canvas>
  </div>

  <!-- Iframe FRONT -->
  <iframe
    id="simotion-preview-frame-front"
    style="z-index: 15; background: transparent;"
  >
    #document
      <html>...</html>
  </iframe>
</body>
```

**Validation:**
- [ ] 2 iframes présentes
- [ ] ID corrects (behind/front)
- [ ] z-index corrects (5/10/15)
- [ ] Iframe front transparente

---

## Test 8: Script de visibilité ✓

**Objectif**: Vérifier que le script injecté cache bien les bons éléments.

**Étapes:**
1. Configurer `#hero-title` → DEVANT
2. F12 → Elements
3. Inspecter `#simotion-preview-frame-behind` → `#hero-title`
4. Vérifier le style inline
5. Inspecter `#simotion-preview-frame-front` → `.hero`
6. Vérifier le style inline

**Résultat attendu:**
- ✅ Dans iframe BEHIND: `#hero-title` a `style="visibility: hidden;"`
- ✅ Dans iframe FRONT: `.hero` a `style="visibility: hidden;"`

**Validation:**
- [ ] Script s'exécute correctement
- [ ] Bons éléments cachés dans chaque iframe

---

## Test 9: Performance monitoring ✓

**Objectif**: Vérifier que les performances sont acceptables.

**Étapes:**
1. F12 → Performance
2. Démarrer l'enregistrement
3. Scroller la timeline plusieurs fois
4. Arrêter l'enregistrement
5. Analyser

**Résultat attendu:**
- ✅ FPS stable (~60fps)
- ✅ Pas de memory leak (mémoire stable)
- ✅ Temps de frame < 16ms

**Métriques acceptables:**
- CPU usage: < 30% pendant scroll
- Memory: < 200MB pour les deux iframes
- FPS: > 50fps constant

**Validation:**
- [ ] Performances acceptables
- [ ] Pas de ralentissement au scroll

---

## Test 10: Export final ✓

**Objectif**: Vérifier que l'export fonctionne avec la nouvelle architecture.

**Étapes:**
1. Créer une animation complète
2. Exporter le projet
3. Vérifier les fichiers générés
4. Ouvrir `public/editeur/index.html` dans un navigateur

**Résultat attendu:**
- ✅ Build réussit sans erreur TypeScript
- ✅ Fichiers exportés présents
- ✅ L'animation fonctionne dans le viewer

**Validation:**
- [ ] Export sans erreur
- [ ] Viewer fonctionne correctement

---

## Checklist finale

Avant de considérer le système validé, s'assurer que:

- [ ] Tous les tests 1-10 passent
- [ ] Aucun warning/erreur dans la console
- [ ] CSS parfaitement préservé (gradients, fonts, pseudo-éléments)
- [ ] Sélection d'éléments fonctionnelle
- [ ] Toggle devant/derrière fonctionne individuellement
- [ ] Animations fluides dans les deux iframes
- [ ] Performance acceptable (>50fps)
- [ ] Export fonctionne

---

## En cas de problème

### Problème: Éléments non détectables par l'overlay

**Solution:**
- Vérifier que l'overlay utilise `iframeRef` (iframe behind)
- S'assurer que les éléments sont dans le DOM (pas `display: none`)

### Problème: CSS cassé

**Solution:**
- Vérifier que `srcDoc` contient bien le HTML complet
- Vérifier que la balise `<base href="">` est correcte
- Inspecter les deux iframes dans DevTools

### Problème: Animations ne fonctionnent pas

**Solution:**
- Vérifier que HTMLElementRenderer reçoit `iframeFrontRef`
- Vérifier que `getElement` choisit la bonne iframe
- Console log pour voir dans quelle iframe l'élément est trouvé

### Problème: Décalage de scroll entre iframes

**Solution:**
- Vérifier que `syncIframe` est appelée pour les deux refs
- Vérifier que les deux iframes ont la même hauteur de contenu
- Comparer `scrollHeight` des deux iframes

---

## Résultats attendus globaux

**✅ Système validé si:**
- CSS 100% préservé (aucune perte visuelle)
- Contrôle individuel par élément fonctionne
- Performances acceptables (>50fps)
- Export fonctionne

**❌ Système à revoir si:**
- CSS cassé ou partiellement perdu
- Éléments non sélectionnables
- Performances < 30fps
- Export échoue

---

## Prochaines étapes après validation

1. **Documentation utilisateur**: Guide pour les utilisateurs finaux
2. **Optimisations**: Investiguer lazy loading des iframes si besoin
3. **Export production**: Implémenter option clone optimisé si nécessaire
4. **Tests automatisés**: Playwright/Cypress pour tester automatiquement

---

**Date du dernier test**: [À remplir lors du test]
**Testeur**: [Nom]
**Résultat global**: [✅ Validé / ⚠️ Partiel / ❌ Échec]

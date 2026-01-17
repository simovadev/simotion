# Guide de test rapide - Dual Iframe

## 🚀 Test en 5 minutes

Le serveur dev est déjà en cours d'exécution sur **http://localhost:3000**

---

## Test 1: Vérifier que tout fonctionne (2 min)

### Étape 1: Ouvrir l'éditeur
1. Naviguer vers `http://localhost:3000`
2. Vous devriez voir l'éditeur Simotion

### Étape 2: Charger le HTML de démo
1. Dans le panneau des paramètres (⚙️), section "HTML à animer"
2. Entrer l'URL: `http://localhost/demo-simotion.html`
3. Cliquer "Charger le HTML"

### Étape 3: Vérifier le CSS
**✅ Vérifications visuelles:**
- [ ] Le titre "Innovons ensemble" affiche un **gradient bleu-violet**
- [ ] Le badge "Nouveau en 2025" a un **fond semi-transparent bleu**
- [ ] Les boutons ont des **gradients et des effets hover**
- [ ] L'arrière-plan est **sombre** (#0f172a)
- [ ] **Aucun texte blanc illisible** sur fond clair

**Si le CSS est cassé** → Le système a échoué, me contacter.

---

## Test 2: Vérifier la sélection (1 min)

### Étape 1: Activer Simotion
1. Cliquer sur le bouton "Simotion" (icône de souris)
2. Mode Simotion activé (bouton orange)

### Étape 2: Sélectionner un élément
1. Passer la souris sur le **titre principal** ("Innovons ensemble")
2. Un **overlay orange** devrait apparaître
3. Nom de l'élément affiché: `#hero-title`
4. Cliquer pour sélectionner

**✅ Si l'overlay apparaît** → La sélection fonctionne correctement!

**Si l'overlay n'apparaît pas** → Problème avec l'iframe behind, me contacter.

---

## Test 3: Tester le toggle devant/derrière (2 min)

### Étape 1: Ajouter un produit 3D
1. Aller dans "Produits 3D"
2. Ajouter un produit (iPhone, Watch, ou MacBook)
3. Créer une keyframe au scroll **50%**
4. Placer le produit au **centre de l'écran** (position ~0,0,0)

### Étape 2: Mettre le titre devant
1. Sélectionner `#hero-title` (clic gauche)
2. **Clic droit** sur l'overlay → "Devant la 3D" ✓
3. Le titre devrait être coché

### Étape 3: Observer le résultat
1. Scroller la timeline vers **50%**
2. Observer l'ordre des layers

**✅ Résultat attendu:**
```
┌─────────────────────────┐
│ #hero-title (DEVANT) ⬅─┤ z:15 - Visible par-dessus
├─────────────────────────┤
│    🎨 Produit 3D       │ z:10 - Entre les deux
├─────────────────────────┤
│ Reste du HTML (DERRIÈRE)│ z:5 - En arrière-plan
└─────────────────────────┘
```

**Si le titre est devant le produit 3D** → ✅ **SUCCÈS!**

**Si le titre est derrière** → Problème avec l'iframe front, me contacter.

---

## Test 4: Vérifier l'animation (bonus, 1 min)

### Étape 1: Créer une animation
1. Avec `#hero-title` sélectionné
2. Créer 2 keyframes:
   - **Scroll 0%**: opacity 1
   - **Scroll 50%**: opacity 0

### Étape 2: Animer
1. Scroller la timeline de 0% à 50%
2. Observer le titre

**✅ Si le titre fade out progressivement** → Animation fonctionne!

**Si le titre ne change pas** → Problème dans le renderer, me contacter.

---

## Inspection DevTools (pour vérifier l'architecture)

### Ouvrir DevTools
1. F12 → Elements
2. Chercher les iframes

### Vérifier la structure
```html
<body>
  <!-- Iframe BEHIND (z:5) -->
  <iframe id="simotion-preview-frame-behind" style="z-index: 5;">
    #document
      <html>
        <!-- #hero-title devrait avoir style="visibility: hidden;" -->
      </html>
  </iframe>

  <!-- Canvas 3D (z:10) -->
  <div style="z-index: 10;">
    <canvas></canvas>
  </div>

  <!-- Iframe FRONT (z:15) -->
  <iframe id="simotion-preview-frame-front" style="z-index: 15;">
    #document
      <html>
        <!-- #hero-title devrait être VISIBLE ici -->
      </html>
  </iframe>
</body>
```

### Vérifications
- [ ] 2 iframes présentes
- [ ] ID corrects (`simotion-preview-frame-behind` / `front`)
- [ ] z-index corrects (5 / 15)
- [ ] Dans iframe behind: éléments "devant" ont `visibility: hidden`
- [ ] Dans iframe front: éléments "derrière" ont `visibility: hidden`

---

## Résumé des résultats

| Test | Status | Notes |
|------|--------|-------|
| CSS préservé | ☐ OK / ☐ KO | Gradients, fonts, couleurs |
| Sélection fonctionne | ☐ OK / ☐ KO | Overlay orange apparaît |
| Toggle devant/derrière | ☐ OK / ☐ KO | Titre devant le produit 3D |
| Animation | ☐ OK / ☐ KO | Fade out progressif |
| Architecture correcte | ☐ OK / ☐ KO | 2 iframes avec z-index corrects |

**Si tous les tests sont OK** → ✅ **Système validé!**

**Si un ou plusieurs tests KO** → Documenter le problème et me contacter.

---

## Éléments disponibles pour tester

Dans `demo-simotion.html`, vous avez accès à:

- `#hero-title` - Titre avec gradient (parfait pour tester CSS)
- `#badge` - Badge "Nouveau en 2025" (petit élément)
- `#btn-start` - Bouton bleu avec gradient
- `#btn-demo` - Bouton transparent
- `.hero` - Section entière (grand élément)
- `.feature-card` - Cards de fonctionnalités

**Testez avec différents éléments** pour vérifier la robustesse!

---

## En cas de problème

### Problème: CSS cassé
**Symptômes**: Texte blanc, pas de gradients, fonts incorrectes
**Cause probable**: Script de visibilité a modifié les styles
**Action**: Vérifier que le script utilise `visibility: hidden` et pas autre chose

### Problème: Sélection ne fonctionne pas
**Symptômes**: Pas d'overlay au survol
**Cause probable**: Overlay n'utilise pas la bonne iframe
**Action**: Vérifier que `HTMLElementOverlay` reçoit `iframeRef` (behind)

### Problème: Toggle ne fonctionne pas
**Symptômes**: Élément reste derrière même après toggle
**Cause probable**: Script de visibilité ne se régénère pas
**Action**: Vérifier que `srcDoc` change quand on toggle

### Problème: Animation ne fonctionne pas
**Symptômes**: Styles ne s'appliquent pas
**Cause probable**: Renderer cherche dans la mauvaise iframe
**Action**: Vérifier que `getElement` utilise `targetIframe` correctement

---

## Commandes utiles

```bash
# Redémarrer le serveur dev
cd editeur3D
npm run dev

# Rebuild et export
npm run build
npm run export

# Voir les logs du serveur
tail -f C:\Users\Shadow\AppData\Local\Temp\claude\c--Users-Shadow-portfolio\tasks\b93b540.output
```

---

**Bonne chance pour les tests!** 🚀

Si tout fonctionne, le système dual iframe est **validé et prêt pour la production**!

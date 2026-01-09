# Configuration Cloudflare Analytics

Ce guide vous explique comment configurer l'intégration avec Cloudflare Analytics pour afficher les statistiques de visiteurs sur votre portfolio.

## Prérequis

- Un compte Cloudflare
- Votre site configuré sur Cloudflare
- Les identifiants suivants :
  - Zone ID : `53cf81e2f0b16ea12f4692d84322b065`
  - Account ID : `780c06d3d2f8b8b8e8c43cbf17fa019d`

## Étape 1 : Créer un API Token Cloudflare

1. **Connectez-vous à Cloudflare** : https://dash.cloudflare.com/

2. **Accédez à la section API Tokens** :
   - Cliquez sur votre profil en haut à droite
   - Sélectionnez "My Profile"
   - Dans le menu de gauche, cliquez sur "API Tokens"
   - Ou accédez directement à : https://dash.cloudflare.com/profile/api-tokens

3. **Créer un nouveau token** :
   - Cliquez sur "Create Token"
   - Choisissez "Create Custom Token"

4. **Configurer les permissions du token** :

   **Nom du token** : `Portfolio Analytics Read`

   **Permissions** :
   - Zone → Analytics → Read
   - Zone → Zone → Read (pour lire les informations de la zone)

   **Zone Resources** :
   - Include → Specific zone → Sélectionnez votre domaine

   **IP Address Filtering** (optionnel) :
   - Laissez vide pour autoriser toutes les IPs
   - Ou ajoutez l'IP de votre serveur pour plus de sécurité

5. **Créer et copier le token** :
   - Cliquez sur "Continue to summary"
   - Vérifiez les permissions
   - Cliquez sur "Create Token"
   - **IMPORTANT** : Copiez le token immédiatement, il ne sera plus affiché !

## Étape 2 : Configurer les variables d'environnement

1. **Ouvrez votre fichier `.env`**

2. **Ajoutez les variables Cloudflare** (déjà présentes dans le fichier) :
   ```env
   # Cloudflare Analytics
   CLOUDFLARE_ZONE_ID=53cf81e2f0b16ea12f4692d84322b065
   CLOUDFLARE_API_TOKEN=votre_token_copié_ici
   ```

3. **Remplacez** `votre_token_copié_ici` par le token API que vous avez copié à l'étape 1.

4. **Sauvegardez le fichier**

## Étape 3 : Tester l'intégration

1. **Effacez le cache de configuration Laravel** :
   ```bash
   php artisan config:clear
   php artisan cache:clear
   ```

2. **Accédez à votre page d'accueil** :
   - Ouvrez votre navigateur
   - Allez sur la page d'accueil de votre portfolio
   - Vous devriez voir la section "Statistiques en Temps Réel" après le hero

3. **Vérifier les données** :
   - Les compteurs doivent s'animer et afficher les chiffres
   - Si vous voyez "Impossible de charger les statistiques", vérifiez :
     - Que le token API est correct
     - Que le Zone ID est correct
     - Les logs Laravel : `tail -f storage/logs/laravel.log`

## Étape 4 : Test manuel de l'API (optionnel)

Vous pouvez tester directement l'endpoint API :

```bash
curl http://localhost/api/visitor-stats
```

Ou dans le navigateur :
```
http://localhost/api/visitor-stats
```

Vous devriez recevoir une réponse JSON :
```json
{
  "success": true,
  "data": {
    "total_visitors": 12345,
    "visitors_today": 234,
    "visitors_month": 5678,
    "last_updated": "2024-01-09T10:30:00Z"
  }
}
```

## Fonctionnalités

### Cache automatique
- Les données sont mises en cache pendant 5 minutes
- Réduit les appels à l'API Cloudflare
- Endpoint pour vider le cache : `POST /api/visitor-stats/clear-cache`

### Animation des compteurs
- Animation de comptage progressive
- Formatage des nombres avec séparateurs de milliers
- Indicateurs de chargement

### Gestion des erreurs
- Message d'erreur affiché si les données ne peuvent pas être chargées
- Logs détaillés dans Laravel

## Dépannage

### Erreur : "Unable to fetch analytics data"

1. **Vérifiez les credentials** :
   - Zone ID correct dans `.env`
   - Token API valide et non expiré

2. **Vérifiez les permissions du token** :
   - Le token doit avoir accès à "Analytics → Read"
   - Le token doit être associé à la bonne zone

3. **Consultez les logs Laravel** :
   ```bash
   tail -f storage/logs/laravel.log
   ```

4. **Testez l'API Cloudflare directement** :
   ```bash
   curl -X GET "https://api.cloudflare.com/client/v4/zones/53cf81e2f0b16ea12f4692d84322b065/analytics/dashboard" \
     -H "Authorization: Bearer VOTRE_TOKEN" \
     -H "Content-Type: application/json"
   ```

### Les compteurs ne s'animent pas

1. **Vérifiez la console du navigateur** (F12)
2. **Vérifiez que le fichier JS est chargé** :
   - Ouvrez les DevTools → Network
   - Recherchez `visitor-counter.js`
   - Il doit retourner un status 200

### Données incorrectes

Les données proviennent directement de Cloudflare Analytics. Si elles semblent incorrectes :
- Vérifiez dans le dashboard Cloudflare : https://dash.cloudflare.com/
- Les statistiques Cloudflare peuvent avoir un léger délai

## Sécurité

- **Ne jamais committer le token API** dans Git
- Le `.env` est déjà dans `.gitignore`
- Renouvelez le token régulièrement
- Utilisez des permissions minimales (Read-only pour Analytics)
- En production, utilisez HTTPS uniquement

## API Endpoints créés

- `GET /api/visitor-stats` - Récupère les statistiques de visiteurs
- `POST /api/visitor-stats/clear-cache` - Vide le cache des statistiques

## Fichiers créés/modifiés

- `app/Http/Controllers/CloudflareAnalyticsController.php` - Contrôleur API
- `resources/views/components/visitor-counter.blade.php` - Composant Blade
- `resources/js/components/visitor-counter.js` - Animation JavaScript
- `public/js/components/visitor-counter.js` - Fichier JS compilé
- `routes/web.php` - Routes API ajoutées
- `config/services.php` - Configuration Cloudflare
- `.env` - Variables d'environnement

## Support

Pour plus d'informations sur l'API Cloudflare Analytics :
- Documentation : https://developers.cloudflare.com/analytics/graphql-api/
- Dashboard API : https://dash.cloudflare.com/profile/api-tokens

const puppeteer = require('puppeteer');
const fs = require('fs');
const path = require('path');

const demos = [
    { url: 'http://127.0.0.1:8000/demo/auto-revente', output: 'public/images/demo/auto-revente/hero.jpg' },
    { url: 'http://127.0.0.1:8000/demo/coach-sportif', output: 'public/images/demo/coach-sportif/hero.jpg' },
    { url: 'http://127.0.0.1:8000/demo/lavage-auto', output: 'public/images/demo/lavage-auto/hero.jpg' },
    { url: 'http://127.0.0.1:8000/demo/artisan-batiment', output: 'public/images/demo/artisan-batiment/hero.jpg' },
    { url: 'http://127.0.0.1:8000/demo/restaurant-gastronomique', output: 'public/images/demo/restaurant/hero.jpg' },
    { url: 'http://127.0.0.1:8000/demo/studio-yoga', output: 'public/images/demo/yoga/hero.jpg' },
    { url: 'http://127.0.0.1:8000/demo/agence-immobiliere', output: 'public/images/demo/immobilier/hero.jpg' },
    { url: 'http://127.0.0.1:8000/demo/salon-coiffure', output: 'public/images/demo/salon-coiffure/hero.jpg' },
    { url: 'http://127.0.0.1:8000/demo/cabinet-avocats', output: 'public/images/demo/cabinet-avocats/hero.jpg' }
];

// Créer les dossiers nécessaires
function ensureDirectoryExists(filePath) {
    const dirname = path.dirname(filePath);
    if (!fs.existsSync(dirname)) {
        fs.mkdirSync(dirname, { recursive: true });
    }
}

(async () => {
    console.log('🚀 Démarrage de la capture des screenshots...\n');

    const browser = await puppeteer.launch({
        headless: true,
        defaultViewport: {
            width: 1920,
            height: 1080
        }
    });

    for (const demo of demos) {
        try {
            console.log(`📸 Capture de ${demo.url}...`);

            // Créer le dossier si nécessaire
            ensureDirectoryExists(demo.output);

            const page = await browser.newPage();

            // Aller sur la page
            await page.goto(demo.url, {
                waitUntil: 'networkidle0',
                timeout: 30000
            });

            // Attendre 5 secondes pour les animations
            console.log('   ⏳ Attente de 5 secondes pour les animations...');
            await new Promise(resolve => setTimeout(resolve, 5000));

            // Prendre la capture d'écran
            await page.screenshot({
                path: demo.output,
                type: 'jpeg',
                quality: 90,
                fullPage: false
            });

            console.log(`   ✅ Sauvegardé dans ${demo.output}\n`);

            await page.close();
        } catch (error) {
            console.error(`   ❌ Erreur pour ${demo.url}:`, error.message, '\n');
        }
    }

    await browser.close();
    console.log('✨ Toutes les captures ont été effectuées !');
})();

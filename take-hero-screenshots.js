import puppeteer from 'puppeteer';
import path from 'path';
import fs from 'fs';

const demos = [
    { url: 'http://127.0.0.1:8000/demo/auto-revente', path: 'public/images/demo/auto-revente/hero-screenshot.jpg', selector: '.hero' },
    { url: 'http://127.0.0.1:8000/demo/coach-sportif', path: 'public/images/demo/coach-sportif/hero-screenshot.jpg', selector: '.hero' },
    { url: 'http://127.0.0.1:8000/demo/lavage-auto', path: 'public/images/demo/lavage-auto/hero-screenshot.jpg', selector: '.hero' },
    { url: 'http://127.0.0.1:8000/demo/artisan-batiment', path: 'public/images/demo/artisan-batiment/hero-screenshot.jpg', selector: '.hero' },
    { url: 'http://127.0.0.1:8000/demo/restaurant-gastronomique', path: 'public/images/demo/restaurant/hero-screenshot.jpg', selector: '.hero' },
    { url: 'http://127.0.0.1:8000/demo/agence-immobiliere', path: 'public/images/demo/immobilier/hero-screenshot.jpg', selector: '.hero' },
    { url: 'http://127.0.0.1:8000/demo/studio-yoga', path: 'public/images/demo/yoga/hero-screenshot.jpg', selector: '.hero' },
    { url: 'http://127.0.0.1:8000/demo/salon-coiffure', path: 'public/images/demo/salon-coiffure/hero-screenshot.jpg', selector: '.hero' },
    { url: 'http://127.0.0.1:8000/demo/cabinet-avocats', path: 'public/images/demo/cabinet-avocats/hero-screenshot.jpg', selector: '.hero' }
];

(async () => {
    console.log('🚀 Démarrage de la capture des hero sections...\n');

    const browser = await puppeteer.launch({
        headless: 'new',
        args: ['--no-sandbox', '--disable-setuid-sandbox']
    });

    for (const demo of demos) {
        try {
            console.log(`📸 Capture de ${demo.url}...`);

            const page = await browser.newPage();
            await page.setViewport({ width: 1920, height: 1080 });

            // Naviguer vers la page
            await page.goto(demo.url, {
                waitUntil: 'networkidle0',
                timeout: 30000
            });

            // Attendre 5 secondes pour les animations
            await new Promise(resolve => setTimeout(resolve, 5000));

            // Trouver l'élément hero
            const heroElement = await page.$(demo.selector);

            if (!heroElement) {
                console.log(`⚠️  Section hero non trouvée avec le sélecteur "${demo.selector}"`);
                await page.close();
                continue;
            }

            // Prendre une capture d'écran uniquement de la section hero
            await heroElement.screenshot({
                path: demo.path,
                type: 'jpeg',
                quality: 90
            });

            const stats = fs.statSync(demo.path);
            const fileSizeInKB = Math.round(stats.size / 1024);

            console.log(`✅ Sauvegardé: ${demo.path} (${fileSizeInKB}KB)\n`);

            await page.close();
        } catch (error) {
            console.error(`❌ Erreur pour ${demo.url}:`, error.message);
        }
    }

    await browser.close();
    console.log('✅ Toutes les captures des hero sections sont terminées!');
})();

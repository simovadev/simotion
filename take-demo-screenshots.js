import puppeteer from 'puppeteer';
import { fileURLToPath } from 'url';
import { dirname, join } from 'path';

const __filename = fileURLToPath(import.meta.url);
const __dirname = dirname(__filename);

const demos = [
    {
        url: 'http://127.0.0.1:8000/demo/auto-revente',
        path: 'public/images/demo/auto-revente/screenshot.jpg'
    },
    {
        url: 'http://127.0.0.1:8000/demo/coach-sportif',
        path: 'public/images/demo/coach-sportif/screenshot.jpg'
    },
    {
        url: 'http://127.0.0.1:8000/demo/lavage-auto',
        path: 'public/images/demo/lavage-auto/screenshot.jpg'
    },
    {
        url: 'http://127.0.0.1:8000/demo/artisan-batiment',
        path: 'public/images/demo/artisan-batiment/screenshot.jpg'
    },
    {
        url: 'http://127.0.0.1:8000/demo/restaurant-gastronomique',
        path: 'public/images/demo/restaurant/screenshot.jpg'
    },
    {
        url: 'http://127.0.0.1:8000/demo/agence-immobiliere',
        path: 'public/images/demo/immobilier/screenshot.jpg'
    },
    {
        url: 'http://127.0.0.1:8000/demo/studio-yoga',
        path: 'public/images/demo/yoga/screenshot.jpg'
    },
    {
        url: 'http://127.0.0.1:8000/demo/salon-coiffure',
        path: 'public/images/demo/salon-coiffure/screenshot.jpg'
    },
    {
        url: 'http://127.0.0.1:8000/demo/cabinet-avocats',
        path: 'public/images/demo/cabinet-avocats/screenshot.jpg'
    },
    {
        url: 'http://127.0.0.1:8000/demo/cafe-artisanal',
        path: 'public/images/demo/cafe-artisanal/screenshot.jpg'
    },
    {
        url: 'http://127.0.0.1:8000/demo/location-voiture',
        path: 'public/images/demo/location-voiture/screenshot.jpg'
    },
    {
        url: 'http://127.0.0.1:8000/demo/fleuriste',
        path: 'public/images/demo/fleuriste/screenshot.jpg'
    },
    {
        url: 'http://127.0.0.1:8000/demo/agence-voyage',
        path: 'public/images/demo/agence-voyage/screenshot.jpg'
    },
    {
        url: 'http://127.0.0.1:8000/demo/architecte-interieur',
        path: 'public/images/demo/architecte-interieur/screenshot.jpg'
    },
    {
        url: 'http://127.0.0.1:8000/demo/studio-tatouage',
        path: 'public/images/demo/studio-tatouage/screenshot.jpg'
    },
    {
        url: 'http://127.0.0.1:8000/demo/cave-vin',
        path: 'public/images/demo/cave-vin/screenshot.jpg'
    },
    {
        url: 'http://127.0.0.1:8000/demo/agence-creative',
        path: 'public/images/demo/agence-creative/screenshot.jpg'
    },
    {
        url: 'http://127.0.0.1:8000/demo/aviation-privee',
        path: 'public/images/demo/aviation-privee/screenshot.jpg'
    },
    {
        url: 'http://127.0.0.1:8000/demo/chauffeur-vtc',
        path: 'public/images/demo/chauffeur-vtc/screenshot.jpg'
    },
    {
        url: 'http://127.0.0.1:8000/demo/yacht-luxe',
        path: 'public/images/demo/yacht-luxe/screenshot.jpg'
    },
    {
        url: 'http://127.0.0.1:8000/demo/saas-gestion-projet',
        path: 'public/images/demo/saas-gestion-projet/screenshot.jpg'
    },
    {
        url: 'http://127.0.0.1:8000/demo/ecommerce-mode',
        path: 'public/images/demo/ecommerce-mode/screenshot.jpg'
    },
    {
        url: 'http://127.0.0.1:8000/demo/plateforme-booking',
        path: 'public/images/demo/plateforme-booking/screenshot.jpg'
    },
    {
        url: 'http://127.0.0.1:8000/demo/dashboard-analytics',
        path: 'public/images/demo/dashboard-analytics/screenshot.jpg'
    },
    {
        url: 'http://127.0.0.1:8000/demo/marketplace-multivendeur',
        path: 'public/images/demo/marketplace-multivendeur/screenshot.jpg'
    }
];

async function takeScreenshots() {
    console.log('Lancement du navigateur...');
    const browser = await puppeteer.launch({
        headless: true,
        defaultViewport: {
            width: 1920,
            height: 1080
        }
    });

    const page = await browser.newPage();

    for (const demo of demos) {
        try {
            console.log(`\nCapture de ${demo.url}...`);
            await page.goto(demo.url, {
                waitUntil: 'networkidle0',
                timeout: 30000
            });

            // Attendre 5 secondes pour que les animations se jouent complètement
            await new Promise(resolve => setTimeout(resolve, 5000));

            const fullPath = join(__dirname, demo.path);

            // Capturer uniquement la section hero (viewport actuel sans scroll)
            await page.screenshot({
                path: fullPath,
                type: 'jpeg',
                quality: 90,
                fullPage: false,
                clip: {
                    x: 0,
                    y: 0,
                    width: 1920,
                    height: 1080
                }
            });

            console.log(`✓ Screenshot sauvegardé: ${demo.path}`);
        } catch (error) {
            console.error(`✗ Erreur pour ${demo.url}:`, error.message);
        }
    }

    await browser.close();
    console.log('\n✓ Toutes les captures sont terminées!');
}

takeScreenshots().catch(console.error);

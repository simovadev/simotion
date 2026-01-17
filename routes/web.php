<?php

use App\Http\Controllers\AdminClientController;
use App\Http\Controllers\AdminDashboardController;
use App\Http\Controllers\ClientAuthController;
use App\Http\Controllers\ClientDashboardController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\StripeController;
use Illuminate\Support\Facades\Route;

// Projects data (shared)
$projects = [
    [
        'id' => 'kira',
        'title' => 'Kira - Assistant IA Desktop',
        'description' => 'Assistant personnel basé sur GPT-4 capable de modifier du code, ouvrir des pages web, corriger des documents Word et créer des fichiers automatiquement.',
        'tech_stack' => ['Python', 'GPT API', 'Desktop', 'Automation'],
        'challenge' => 'Créer une interface conversationnelle capable d\'interagir avec le système d\'exploitation',
        'status' => 'Fonctionnel',
        'video' => 'videos/kira-demo.mp4',
        'poster' => 'images/posters/kira-poster.jpg',
        'created_at' => '2024-03-15'
    ],
    [
        'id' => 'saas-plan-pro',
        'title' => 'SaaS Plan Professionnel',
        'description' => 'Générateur de plans d\'affaires professionnels avec budget, étapes détaillées et export PDF. Un outil pour aider les entrepreneurs à structurer leurs idées.',
        'tech_stack' => ['Laravel', 'GPT API', 'PDF Generation', 'SaaS'],
        'challenge' => 'Générer des plans d\'affaires structurés et pertinents basés sur une simple idée',
        'status' => 'Fonctionnel (Non commercialisé)',
        'video' => 'videos/saas-plan-pro-demo.mp4',
        'poster' => 'images/posters/saas-plan-pro-poster.jpg',
        'created_at' => '2024-04-20'
    ],
    [
        'id' => 'saas-annonces',
        'title' => 'SaaS Annonces Multi-plateformes',
        'description' => 'Scraper intelligent pour Leboncoin et La Centrale avec système d\'alertes en temps réel. Agrégation multi-plateformes pour ne manquer aucune opportunité.',
        'tech_stack' => ['Node.js', 'Web Scraping', 'WebSockets', 'Real-time'],
        'challenge' => 'Contourner les captchas et respecter les CGU des plateformes',
        'status' => 'Arrêté (Problèmes légaux)',
        'video' => 'videos/saas-annonces-demo.mp4',
        'poster' => 'images/posters/saas-annonces-poster.jpg',
        'created_at' => '2024-02-10'
    ],
    [
        'id' => 'ecommerce-parfum',
        'title' => 'E-commerce Parfum Premium',
        'description' => 'Site e-commerce complet pour une boutique de parfums de luxe. Interface élégante, paiement sécurisé et gestion des stocks.',
        'tech_stack' => ['Laravel', 'Stripe', 'Tailwind CSS', 'MySQL'],
        'challenge' => 'Créer une expérience d\'achat premium qui reflète le standing des produits',
        'status' => 'Livré et commercialisé',
        'video' => 'videos/ecommerce-parfum-demo.mp4',
        'poster' => 'images/posters/ecommerce-parfum-poster.jpg',
        'created_at' => '2024-05-25'
    ],
    [
        'id' => 'sites-vitrine',
        'title' => 'Collection Sites Vitrine',
        'description' => 'Portfolio de plusieurs sites vitrine créés pour perfectionner mes compétences en CSS, animations et design responsive. Chaque projet explore une nouvelle technique.',
        'tech_stack' => ['HTML5', 'CSS3', 'JavaScript', 'Responsive Design'],
        'challenge' => 'Maîtriser les animations CSS avancées et les layouts complexes',
        'status' => 'Portfolio de compétences',
        'video' => 'videos/sites-vitrine-demo.mp4',
        'poster' => 'images/posters/sites-vitrine-poster.jpg',
        'created_at' => '2024-06-10'
    ],
    // Sites Vitrine Démo
    [
        'id' => 'demo-auto-revente',
        'title' => 'AutoPrestige 77 - Garage Automobile',
        'description' => 'Site vitrine premium pour un garage automobile spécialisé dans l\'achat-revente de véhicules d\'occasion. Design sombre et élégant avec galerie, témoignages et formulaire de contact.',
        'tech_stack' => ['Laravel', 'Tailwind CSS', 'GSAP', 'Responsive'],
        'challenge' => 'Créer une expérience luxueuse qui inspire confiance pour l\'achat de véhicules',
        'status' => 'Template disponible',
        'demo_url' => '/demo/auto-revente',
        'poster' => 'images/demo/auto-revente/hero-screenshot.jpg',
        'is_demo' => true,
        'created_at' => '2024-07-05'
    ],
    [
        'id' => 'demo-coach-sportif',
        'title' => 'FitCoach Pro - Coach Sportif',
        'description' => 'Site dynamique pour coach sportif personnel. Présentation des services, tarifs, témoignages clients et réservation de séances. Thème énergique vert sur fond sombre.',
        'tech_stack' => ['Laravel', 'Tailwind CSS', 'GSAP', 'Responsive'],
        'challenge' => 'Transmettre l\'énergie et la motivation à travers le design',
        'status' => 'Template disponible',
        'demo_url' => '/demo/coach-sportif',
        'poster' => 'images/demo/coach-sportif/hero-screenshot.jpg',
        'is_demo' => true,
        'created_at' => '2024-07-12'
    ],
    [
        'id' => 'demo-lavage-auto',
        'title' => 'CleanCar Express - Lavage Auto',
        'description' => 'Site frais et moderne pour centre de lavage automobile. Thème clair bleu évoquant la propreté. Prestations, forfaits et galerie avant/après.',
        'tech_stack' => ['Laravel', 'Tailwind CSS', 'GSAP', 'Responsive'],
        'challenge' => 'Évoquer la fraîcheur et la propreté avec un design épuré',
        'status' => 'Template disponible',
        'demo_url' => '/demo/lavage-auto',
        'poster' => 'images/demo/lavage-auto/hero-screenshot.jpg',
        'is_demo' => true,
        'created_at' => '2024-07-18'
    ],
    [
        'id' => 'demo-artisan-batiment',
        'title' => 'BatiPro Services - Artisan Bâtiment',
        'description' => 'Site professionnel pour artisan du bâtiment tous corps d\'état. Thème clair chaleureux orange. Services, réalisations et demande de devis gratuit.',
        'tech_stack' => ['Laravel', 'Tailwind CSS', 'GSAP', 'Responsive'],
        'challenge' => 'Inspirer confiance et professionnalisme pour un artisan',
        'status' => 'Template disponible',
        'demo_url' => '/demo/artisan-batiment',
        'poster' => 'images/demo/artisan-batiment/hero-screenshot.jpg',
        'is_demo' => true,
        'created_at' => '2024-07-25'
    ],
    [
        'id' => 'demo-restaurant',
        'title' => 'Le Jardin Secret - Restaurant Gastronomique',
        'description' => 'Site élégant pour restaurant gastronomique étoilé. Design noir et or luxueux avec menu, présentation du chef et réservation en ligne.',
        'tech_stack' => ['Laravel', 'CSS Custom', 'GSAP', 'Responsive'],
        'challenge' => 'Créer une atmosphère raffinée et sophistiquée digne d\'un établissement étoilé',
        'status' => 'Template disponible',
        'demo_url' => '/demo/restaurant-gastronomique',
        'poster' => 'images/demo/restaurant/hero-screenshot.jpg',
        'is_demo' => true,
        'created_at' => '2024-08-02'
    ],
    [
        'id' => 'demo-yoga',
        'title' => 'Zen Flow Studio - Yoga & Bien-être',
        'description' => 'Site apaisant pour studio de yoga avec palette naturelle sauge et terracotta. Cours, planning, professeurs et inscription en ligne.',
        'tech_stack' => ['Laravel', 'CSS Custom', 'GSAP', 'Responsive'],
        'challenge' => 'Transmettre sérénité et bien-être à travers le design organique',
        'status' => 'Template disponible',
        'demo_url' => '/demo/studio-yoga',
        'poster' => 'images/demo/yoga/hero-screenshot.jpg',
        'is_demo' => true,
        'created_at' => '2024-08-09'
    ],
    [
        'id' => 'demo-immobilier',
        'title' => 'Prestige Immobilier - Agence de Luxe',
        'description' => 'Site premium pour agence immobilière haut de gamme. Design navy et or avec listings, recherche avancée et estimation gratuite.',
        'tech_stack' => ['Laravel', 'CSS Custom', 'GSAP', 'Responsive'],
        'challenge' => 'Refléter le standing des biens d\'exception avec un design sobre et luxueux',
        'status' => 'Template disponible',
        'demo_url' => '/demo/agence-immobiliere',
        'poster' => 'images/demo/immobilier/hero-screenshot.jpg',
        'is_demo' => true,
        'created_at' => '2024-08-16'
    ],
    [
        'id' => 'demo-salon-coiffure',
        'title' => 'L\'Atelier Beauté - Salon de Coiffure',
        'description' => 'Site élégant pour salon de coiffure premium. Design sombre avec accent rose/magenta, services, équipe et réservation en ligne.',
        'tech_stack' => ['Laravel', 'CSS Custom', 'GSAP', 'Responsive'],
        'challenge' => 'Créer une atmosphère glamour et sophistiquée pour un salon haut de gamme',
        'status' => 'Template disponible',
        'demo_url' => '/demo/salon-coiffure',
        'poster' => 'images/demo/salon-coiffure/hero-screenshot.jpg',
        'is_demo' => true,
        'created_at' => '2024-08-23'
    ],
    [
        'id' => 'demo-cabinet-avocats',
        'title' => 'Duval & Associés - Cabinet d\'Avocats',
        'description' => 'Site professionnel pour cabinet d\'avocats. Design clair et corporate avec bleu marine et or, expertises, équipe et consultation.',
        'tech_stack' => ['Laravel', 'CSS Custom', 'GSAP', 'Responsive'],
        'challenge' => 'Inspirer confiance et professionnalisme avec un design sobre et prestigieux',
        'status' => 'Template disponible',
        'demo_url' => '/demo/cabinet-avocats',
        'poster' => 'images/demo/cabinet-avocats/hero-screenshot.jpg',
        'is_demo' => true,
        'created_at' => '2024-08-30'
    ],
    [
        'id' => 'demo-cafe-artisanal',
        'title' => 'Café des Artisans - Torréfacteur',
        'description' => 'Site chaleureux pour torréfacteur artisanal. Design warm avec tons café et crème, présentation des origines, processus de torréfaction et menu du bar.',
        'tech_stack' => ['Laravel', 'CSS Custom', 'GSAP', 'Responsive'],
        'challenge' => 'Transmettre la passion du café et l\'authenticité artisanale',
        'status' => 'Template disponible',
        'demo_url' => '/demo/cafe-artisanal',
        'poster' => 'images/demo/cafe-artisanal/hero-screenshot.jpg',
        'is_demo' => true,
        'created_at' => '2024-09-06'
    ],
    [
        'id' => 'demo-location-voiture',
        'title' => 'DriveElite - Location Premium',
        'description' => 'Site épuré et minimaliste pour location de voitures premium. Design blanc avec images PNG sans fond, flotte haut de gamme et réservation en ligne.',
        'tech_stack' => ['Laravel', 'CSS Custom', 'GSAP', 'Responsive'],
        'challenge' => 'Créer un design épuré et moderne mettant en valeur les véhicules premium',
        'status' => 'Template disponible',
        'demo_url' => '/demo/location-voiture',
        'poster' => 'images/demo/location-voiture/hero-screenshot.jpg',
        'is_demo' => true,
        'created_at' => '2024-09-13'
    ],
    [
        'id' => 'demo-fleuriste',
        'title' => 'Fleur & Sens - Artisan Fleuriste',
        'description' => 'Site élégant pour fleuriste artisanal. Palette naturelle rose et sauge, galerie de créations, services mariages et commande sur mesure.',
        'tech_stack' => ['Laravel', 'CSS Custom', 'GSAP', 'Responsive'],
        'challenge' => 'Évoquer la délicatesse et la beauté des compositions florales',
        'status' => 'Template disponible',
        'demo_url' => '/demo/fleuriste',
        'poster' => 'images/demo/fleuriste/hero-screenshot.jpg',
        'is_demo' => true,
        'created_at' => '2024-09-20'
    ],
    [
        'id' => 'demo-agence-voyage',
        'title' => 'Horizons - Agence de Voyages',
        'description' => 'Site inspirant pour agence de voyages sur mesure. Design océan et sable avec destinations, expériences et demande de devis personnalisé.',
        'tech_stack' => ['Laravel', 'CSS Custom', 'GSAP', 'Responsive'],
        'challenge' => 'Inspirer l\'évasion et le rêve à travers un design aventureux',
        'status' => 'Template disponible',
        'demo_url' => '/demo/agence-voyage',
        'poster' => 'images/demo/agence-voyage/hero-screenshot.jpg',
        'is_demo' => true,
        'created_at' => '2024-09-27'
    ],
    [
        'id' => 'demo-architecte-interieur',
        'title' => 'ESPACE - Architecture d\'Intérieur',
        'description' => 'Site élégant pour architecte d\'intérieur avec layout en tiroirs révélation progressive, navigation latérale avec progression, et images plein écran avec texte morphing.',
        'tech_stack' => ['Laravel', 'CSS Custom', 'GSAP', 'ScrollTrigger'],
        'challenge' => 'Créer un parcours utilisateur unique avec des sections qui s\'ouvrent comme des tiroirs',
        'status' => 'Template disponible',
        'demo_url' => '/demo/architecte-interieur',
        'poster' => 'images/demo/architecte-interieur/hero-screenshot.jpg',
        'is_demo' => true,
        'created_at' => '2024-10-04'
    ],
    [
        'id' => 'demo-studio-tatouage',
        'title' => 'NOIR INK - Studio de Tatouage',
        'description' => 'Site dark et artistique pour studio de tatouage avec navigation circulaire rotative, effet encre qui coule, et textes qui s\'écrivent caractère par caractère.',
        'tech_stack' => ['Laravel', 'CSS Custom', 'GSAP', 'Circular Navigation'],
        'challenge' => 'Évoquer l\'univers de l\'encre et du tatouage à travers des animations cinématiques',
        'status' => 'Template disponible',
        'demo_url' => '/demo/studio-tatouage',
        'poster' => 'images/demo/studio-tatouage/hero-screenshot.jpg',
        'is_demo' => true,
        'created_at' => '2024-10-11'
    ],
    [
        'id' => 'demo-cave-vin',
        'title' => 'TERROIR - Cave & Sommellerie',
        'description' => 'Site premium pour cave à vin avec scroll horizontal immersif comme une visite de cave, parallax de profondeur et palette bordeaux/or sur texture papier vieilli.',
        'tech_stack' => ['Laravel', 'CSS Custom', 'GSAP', 'Horizontal Scroll'],
        'challenge' => 'Créer une expérience de défilement horizontal fluide évoquant la traversée d\'une cave',
        'status' => 'Template disponible',
        'demo_url' => '/demo/cave-vin',
        'poster' => 'images/demo/cave-vin/hero-screenshot.jpg',
        'is_demo' => true,
        'created_at' => '2024-10-18'
    ],
    [
        'id' => 'demo-agence-creative',
        'title' => 'FRACTAL - Agence Créative',
        'description' => 'Site audacieux pour agence créative avec design éclaté, cursor blob qui se déforme au survol, éléments flottants et typographie géante animée.',
        'tech_stack' => ['Laravel', 'CSS Custom', 'GSAP', 'Cursor Effects'],
        'challenge' => 'Repousser les limites du design web avec des interactions expérimentales',
        'status' => 'Template disponible',
        'demo_url' => '/demo/agence-creative',
        'poster' => 'images/demo/agence-creative/hero-screenshot.jpg',
        'is_demo' => true,
        'created_at' => '2024-10-25'
    ],
    [
        'id' => 'demo-aviation-privee',
        'title' => 'ALTITUDE - Aviation Privée',
        'description' => 'Site ultra-luxe pour compagnie d\'aviation privée avec preloader avion traversant l\'horizon, flotte de jets avec spécifications techniques et animations cinématiques.',
        'tech_stack' => ['Laravel', 'CSS Custom', 'GSAP', 'ScrollTrigger'],
        'challenge' => 'Créer une expérience digitale à la hauteur du prestige de l\'aviation privée',
        'status' => 'Template disponible',
        'demo_url' => '/demo/aviation-privee',
        'poster' => 'images/demo/aviation-privee/hero-screenshot.jpg',
        'is_demo' => true,
        'created_at' => '2024-11-01'
    ],
    [
        'id' => 'demo-chauffeur-vtc',
        'title' => 'PRESTIGE VTC - Chauffeur de Luxe',
        'description' => 'Site élégant pour service de chauffeur VTC premium avec preloader compteur de vitesse, flotte Mercedes/BMW et système de réservation. Design noir et or sophistiqué.',
        'tech_stack' => ['Laravel', 'CSS Custom', 'GSAP', 'ScrollTrigger'],
        'challenge' => 'Transmettre l\'excellence du service et le standing des véhicules',
        'status' => 'Template disponible',
        'demo_url' => '/demo/chauffeur-vtc',
        'poster' => 'images/demo/chauffeur-vtc/hero-screenshot.jpg',
        'is_demo' => true,
        'created_at' => '2024-11-08'
    ],
    [
        'id' => 'demo-yacht-luxe',
        'title' => 'AZUR YACHTS - Location de Luxe',
        'description' => 'Site maritime pour location de yachts de luxe avec preloader vagues animées, curseur ancre, flotte de yachts avec sélection interactive et destinations méditerranéennes.',
        'tech_stack' => ['Laravel', 'CSS Custom', 'GSAP', 'ScrollTrigger'],
        'challenge' => 'Évoquer l\'évasion maritime et le luxe des yachts d\'exception',
        'status' => 'Template disponible',
        'demo_url' => '/demo/yacht-luxe',
        'poster' => 'images/demo/yacht-luxe/hero-screenshot.jpg',
        'is_demo' => true,
        'created_at' => '2024-11-15'
    ],
    // Démos Avancées (SaaS, E-commerce, Marketplace)
    [
        'id' => 'demo-saas-gestion-projet',
        'title' => 'FlowBoard - SaaS Gestion de Projet',
        'description' => 'Application SaaS complète de gestion de projet avec tableau Kanban interactif drag & drop, dashboard analytique temps réel et grille tarifaire moderne.',
        'tech_stack' => ['Laravel', 'CSS Custom', 'GSAP', 'Drag & Drop', 'Charts'],
        'challenge' => 'Créer une expérience SaaS professionnelle avec interactions avancées',
        'status' => 'Template disponible',
        'demo_url' => '/demo/saas-gestion-projet',
        'poster' => 'images/demo/saas-gestion-projet/hero-screenshot.jpg',
        'is_demo' => true,
        'is_advanced' => true,
        'created_at' => '2024-11-22'
    ],
    [
        'id' => 'demo-ecommerce-mode',
        'title' => 'LUXE Studio - E-commerce Mode',
        'description' => 'Boutique e-commerce luxe avec catalogue produits, panier latéral interactif, modal quick-view, sélection tailles/couleurs et lookbook mode.',
        'tech_stack' => ['Laravel', 'CSS Custom', 'GSAP', 'E-commerce', 'Cart System'],
        'challenge' => 'Recréer une expérience shopping premium avec panier et checkout',
        'status' => 'Template disponible',
        'demo_url' => '/demo/ecommerce-mode',
        'poster' => 'images/demo/ecommerce-mode/hero-screenshot.jpg',
        'is_demo' => true,
        'is_advanced' => true,
        'created_at' => '2024-11-29'
    ],
    [
        'id' => 'demo-plateforme-booking',
        'title' => 'BookFlow - Plateforme de Réservation',
        'description' => 'Plateforme de booking automatisée avec calendrier interactif, sélection créneaux horaires, flow multi-étapes et panneau récapitulatif temps réel.',
        'tech_stack' => ['Laravel', 'CSS Custom', 'GSAP', 'Calendar', 'Booking System'],
        'challenge' => 'Automatiser le processus de réservation avec une UX fluide',
        'status' => 'Template disponible',
        'demo_url' => '/demo/plateforme-booking',
        'poster' => 'images/demo/plateforme-booking/hero-screenshot.jpg',
        'is_demo' => true,
        'is_advanced' => true,
        'created_at' => '2024-12-06'
    ],
    [
        'id' => 'demo-dashboard-analytics',
        'title' => 'MetricsPro - Dashboard Analytics',
        'description' => 'Dashboard SaaS analytics avec sidebar navigation, cartes KPI animées, graphiques ligne/donut, tableau de données et feed d\'activité temps réel.',
        'tech_stack' => ['Laravel', 'CSS Custom', 'GSAP', 'Charts', 'Data Tables'],
        'challenge' => 'Visualiser des données complexes de manière claire et interactive',
        'status' => 'Template disponible',
        'demo_url' => '/demo/dashboard-analytics',
        'poster' => 'images/demo/dashboard-analytics/hero-screenshot.jpg',
        'is_demo' => true,
        'is_advanced' => true,
        'created_at' => '2024-12-13'
    ],
    [
        'id' => 'demo-marketplace-multivendeur',
        'title' => 'ArtisanHub - Marketplace Multi-vendeurs',
        'description' => 'Marketplace artisanale multi-vendeurs avec barre de catégories, fiches produits vendeur, profils artisans, badges confiance et système de notation.',
        'tech_stack' => ['Laravel', 'CSS Custom', 'GSAP', 'Marketplace', 'Multi-vendor'],
        'challenge' => 'Créer un écosystème marketplace connectant artisans et acheteurs',
        'status' => 'Template disponible',
        'demo_url' => '/demo/marketplace-multivendeur',
        'poster' => 'images/demo/marketplace-multivendeur/hero-screenshot.jpg',
        'is_demo' => true,
        'is_advanced' => true,
        'created_at' => '2024-12-20'
    ],
];

// Sort projects by date (newest first)
usort($projects, function($a, $b) {
    return strtotime($b['created_at']) - strtotime($a['created_at']);
});

// Home
Route::get('/', function () use ($projects) {
    return view('pages.home', compact('projects'));
})->name('home');

// Services
Route::get('/services', function () {
    return view('pages.services');
})->name('services');

// Pricing
Route::get('/tarifs', function () {
    return view('pages.pricing');
})->name('pricing');

// Case Studies
Route::get('/etudes-de-cas', function () {
    return view('pages.case-studies');
})->name('case-studies');

// Projets
Route::get('/projets', function () use ($projects) {
    return view('pages.projets', compact('projects'));
})->name('projets');

// Projet détail
Route::get('/projets/{id}', function ($id) use ($projects) {
    $project = collect($projects)->firstWhere('id', $id);
    if (!$project) {
        abort(404);
    }
    return view('pages.projet-detail', compact('project', 'projects'));
})->name('projet.detail');


// About
Route::get('/a-propos', function () {
    return view('pages.about');
})->name('about');

// Contact
Route::get('/contact', [ContactController::class, 'show'])->name('contact');

// Contact form submission (with rate limiting: 30 submissions per hour)
Route::post('/contact', [ContactController::class, 'submit'])
    ->middleware('throttle:30,60')
    ->name('contact.submit');

// Sitemap
Route::get('/sitemap.xml', [\App\Http\Controllers\SitemapController::class, 'index'])->name('sitemap');

// Flyer
Route::get('/flyer', function () {
    return view('pages.flyer');
})->name('flyer');

// CV
Route::get('/cv', function () {
    return view('pages.cv');
})->name('cv');

// Demo Sites Vitrine
Route::prefix('demo')->name('demo.')->group(function () {
    Route::get('/', fn() => view('demo.index'))->name('index');
    Route::get('/auto-revente', fn() => view('demo.auto-revente'))->name('auto-revente');
    Route::get('/coach-sportif', fn() => view('demo.coach-sportif'))->name('coach-sportif');
    Route::get('/lavage-auto', fn() => view('demo.lavage-auto'))->name('lavage-auto');
    Route::get('/artisan-batiment', fn() => view('demo.artisan-batiment'))->name('artisan-batiment');
    Route::get('/restaurant-gastronomique', fn() => view('demo.restaurant-gastronomique'))->name('restaurant-gastronomique');
    Route::get('/studio-yoga', fn() => view('demo.studio-yoga'))->name('studio-yoga');
    Route::get('/agence-immobiliere', fn() => view('demo.agence-immobiliere'))->name('agence-immobiliere');
    Route::get('/salon-coiffure', fn() => view('demo.salon-coiffure'))->name('salon-coiffure');
    Route::get('/cabinet-avocats', fn() => view('demo.cabinet-avocats'))->name('cabinet-avocats');
    Route::get('/cafe-artisanal', fn() => view('demo.cafe-artisanal'))->name('cafe-artisanal');
    Route::get('/cafe-artisanalmoche', fn() => view('demo.cafe-artisanalmoche'))->name('cafe-artisanalmoche');
    Route::get('/location-voiture', fn() => view('demo.location-voiture'))->name('location-voiture');
    Route::get('/fleuriste', fn() => view('demo.fleuriste'))->name('fleuriste');
    Route::get('/agence-voyage', fn() => view('demo.agence-voyage'))->name('agence-voyage');

    // Nouveaux sites créatifs
    Route::get('/architecte-interieur', fn() => view('demo.architecte-interieur'))->name('architecte-interieur');
    Route::get('/studio-tatouage', fn() => view('demo.studio-tatouage'))->name('studio-tatouage');
    Route::get('/cave-vin', fn() => view('demo.cave-vin'))->name('cave-vin');
    Route::get('/agence-creative', fn() => view('demo.agence-creative'))->name('agence-creative');

    // Fast Food
    Route::get('/mcdonalds', fn() => view('demo.mcdonalds'))->name('mcdonalds');

    // Simotion - Scroll Animation Engine Demo
    Route::get('/simotion', fn() => view('demo.simotion'))->name('simotion');

    // Simotion V2 - Animation Engine V2 with Timeline, Event, and Scroll triggers
    Route::get('/simotion-v2', fn() => view('demo.simotion-v2'))->name('simotion-v2');

    // Éditeur 3D - Serve static Next.js build (legacy)
    Route::get('/editeur', function() {
        return response()->file(public_path('editeur/index.html'));
    })->name('editeur');

    // Sites de luxe premium
    Route::get('/aviation-privee', fn() => view('demo.aviation-privee'))->name('aviation-privee');
    Route::get('/chauffeur-vtc', fn() => view('demo.chauffeur-vtc'))->name('chauffeur-vtc');
    Route::get('/yacht-luxe', fn() => view('demo.yacht-luxe'))->name('yacht-luxe');

    // Démos Avancées (SaaS, E-commerce, Marketplace)
    Route::get('/saas-gestion-projet', fn() => view('demo.saas-gestion-projet'))->name('saas-gestion-projet');
    Route::get('/saas-gestion-projet/dashboard', fn() => view('demo.saas-gestion-projet.dashboard'))->name('saas-gestion-projet.dashboard');
    Route::get('/saas-gestion-projet/projets', fn() => view('demo.saas-gestion-projet.projets'))->name('saas-gestion-projet.projets');
    Route::get('/saas-gestion-projet/equipe', fn() => view('demo.saas-gestion-projet.equipe'))->name('saas-gestion-projet.equipe');
    Route::get('/saas-gestion-projet/calendrier', fn() => view('demo.saas-gestion-projet.calendrier'))->name('saas-gestion-projet.calendrier');

    Route::get('/ecommerce-mode', fn() => view('demo.ecommerce-mode'))->name('ecommerce-mode');
    Route::get('/ecommerce-mode/catalogue', fn() => view('demo.ecommerce-mode.catalogue'))->name('ecommerce-mode.catalogue');
    Route::get('/ecommerce-mode/produit', fn() => view('demo.ecommerce-mode.produit'))->name('ecommerce-mode.produit');
    Route::get('/ecommerce-mode/panier', fn() => view('demo.ecommerce-mode.panier'))->name('ecommerce-mode.panier');
    Route::get('/ecommerce-mode/checkout', fn() => view('demo.ecommerce-mode.checkout'))->name('ecommerce-mode.checkout');

    Route::get('/plateforme-booking', fn() => view('demo.plateforme-booking'))->name('plateforme-booking');
    Route::get('/plateforme-booking/services', fn() => view('demo.plateforme-booking.services'))->name('plateforme-booking.services');
    Route::get('/plateforme-booking/reservation', fn() => view('demo.plateforme-booking.reservation'))->name('plateforme-booking.reservation');
    Route::get('/plateforme-booking/confirmation', fn() => view('demo.plateforme-booking.confirmation'))->name('plateforme-booking.confirmation');

    Route::get('/dashboard-analytics', fn() => view('demo.dashboard-analytics'))->name('dashboard-analytics');
    Route::get('/dashboard-analytics/rapports', fn() => view('demo.dashboard-analytics.rapports'))->name('dashboard-analytics.rapports');
    Route::get('/dashboard-analytics/utilisateurs', fn() => view('demo.dashboard-analytics.utilisateurs'))->name('dashboard-analytics.utilisateurs');

    Route::get('/marketplace-multivendeur', fn() => view('demo.marketplace-multivendeur'))->name('marketplace-multivendeur');
    Route::get('/marketplace-multivendeur/categorie', fn() => view('demo.marketplace-multivendeur.categorie'))->name('marketplace-multivendeur.categorie');
    Route::get('/marketplace-multivendeur/vendeur', fn() => view('demo.marketplace-multivendeur.vendeur'))->name('marketplace-multivendeur.vendeur');
    Route::get('/marketplace-multivendeur/produit', fn() => view('demo.marketplace-multivendeur.produit'))->name('marketplace-multivendeur.produit');
});

// Admin Dashboard (protected by secret token)
Route::prefix('admin')->middleware('admin')->group(function () {
    Route::get('/', [AdminDashboardController::class, 'index'])->name('admin.dashboard');
    Route::patch('/messages/{message}/read', [AdminDashboardController::class, 'markAsRead'])->name('admin.messages.read');
    Route::delete('/messages/{message}', [AdminDashboardController::class, 'deleteMessage'])->name('admin.messages.delete');

    // Client management
    Route::get('/clients', [AdminClientController::class, 'index'])->name('admin.clients.index');
    Route::get('/clients/create', [AdminClientController::class, 'create'])->name('admin.clients.create');
    Route::post('/clients', [AdminClientController::class, 'store'])->name('admin.clients.store');
    Route::get('/clients/{client}', [AdminClientController::class, 'show'])->name('admin.clients.show');
    Route::patch('/clients/{client}/toggle-status', [AdminClientController::class, 'toggleClientStatus'])->name('admin.clients.toggle-status');
    Route::patch('/clients/{client}/reset-password', [AdminClientController::class, 'resetPassword'])->name('admin.clients.reset-password');

    // Project management
    Route::get('/clients/{client}/projects/create', [AdminClientController::class, 'createProject'])->name('admin.clients.create-project');
    Route::post('/clients/{client}/projects', [AdminClientController::class, 'storeProject'])->name('admin.clients.store-project');
    Route::patch('/projects/{project}/status', [AdminClientController::class, 'updateProjectStatus'])->name('admin.projects.update-status');

    // Payment management
    Route::get('/clients/{client}/payments/create', [AdminClientController::class, 'createPaymentRequest'])->name('admin.clients.create-payment');
    Route::post('/clients/{client}/payments', [AdminClientController::class, 'storePaymentRequest'])->name('admin.clients.store-payment');
    Route::patch('/payments/{paymentRequest}/mark-paid', [AdminClientController::class, 'markPaymentAsPaid'])->name('admin.payments.mark-paid');
    Route::patch('/payments/{paymentRequest}/cancel', [AdminClientController::class, 'cancelPaymentRequest'])->name('admin.payments.cancel');

    // Subscription management
    Route::patch('/subscriptions/{subscription}/cancel', [AdminClientController::class, 'cancelSubscription'])->name('admin.subscriptions.cancel');
});

Route::get('/admin/logout', fn() => redirect('/')->with(session()->forget('admin_authenticated')))->name('admin.logout');

// Client Dashboard
Route::prefix('espace-client')->group(function () {
    // Auth routes
    Route::get('/login', [ClientAuthController::class, 'showLogin'])->name('client.login');
    Route::post('/login', [ClientAuthController::class, 'login']);
    Route::get('/logout', [ClientAuthController::class, 'logout'])->name('client.logout');

    // Protected routes
    Route::middleware('client')->group(function () {
        Route::get('/', [ClientDashboardController::class, 'dashboard'])->name('client.dashboard');
        Route::get('/projets', [ClientDashboardController::class, 'projects'])->name('client.projects');
        Route::get('/paiements', [ClientDashboardController::class, 'payments'])->name('client.payments');
        Route::get('/abonnement', [ClientDashboardController::class, 'subscription'])->name('client.subscription');
        Route::get('/profil', [ClientDashboardController::class, 'profile'])->name('client.profile');
        Route::patch('/profil', [ClientDashboardController::class, 'updateProfile'])->name('client.profile.update');

        // Stripe payments
        Route::get('/paiement/{paymentRequest}/checkout', [StripeController::class, 'createCheckoutSession'])->name('client.payment.checkout');
        Route::get('/paiement/{paymentRequest}/success', [StripeController::class, 'paymentSuccess'])->name('client.payment.success');
        Route::get('/paiement/{paymentRequest}/cancel', [StripeController::class, 'paymentCancel'])->name('client.payment.cancel');

        // Stripe subscription
        Route::post('/abonnement/checkout', [StripeController::class, 'createSubscriptionCheckout'])->name('client.subscription.checkout');
        Route::get('/abonnement/success', [StripeController::class, 'subscriptionSuccess'])->name('client.subscription.success');
        Route::patch('/abonnement/cancel', [ClientDashboardController::class, 'cancelSubscription'])->name('client.subscription.cancel');
    });
});

// Stripe Webhook (no auth)
Route::post('/stripe/webhook', [StripeController::class, 'webhook'])->name('stripe.webhook');

// 3D Editor API
Route::prefix('api')->group(function () {
    Route::get('/scan-models', [\App\Http\Controllers\ModelScannerController::class, 'scanModels'])->name('api.scan-models');
    Route::get('/model-info', [\App\Http\Controllers\ModelScannerController::class, 'getModelInfo'])->name('api.model-info');

    // Simotion - Proxy HTML pour contourner CORS
    Route::get('/proxy-html', function (Illuminate\Http\Request $request) {
        $url = $request->query('url');

        if (!$url) {
            return response()->json(['error' => 'URL parameter required'], 400);
        }

        // Validate URL
        if (!filter_var($url, FILTER_VALIDATE_URL)) {
            return response()->json(['error' => 'Invalid URL'], 400);
        }

        try {
            // Use file_get_contents with context for timeout
            $context = stream_context_create([
                'http' => [
                    'timeout' => 30,
                    'user_agent' => 'Simotion/1.0 (HTML Proxy)'
                ],
                'ssl' => [
                    'verify_peer' => false,
                    'verify_peer_name' => false,
                ]
            ]);

            $html = @file_get_contents($url, false, $context);

            if ($html === false) {
                return response()->json(['error' => 'Failed to fetch URL'], 500);
            }

            return response($html, 200)
                ->header('Content-Type', 'text/html; charset=utf-8')
                ->header('Access-Control-Allow-Origin', '*');

        } catch (\Exception $e) {
            return response()->json(['error' => 'Error fetching URL: ' . $e->getMessage()], 500);
        }
    })->name('api.proxy-html');
});

// Debug route (temporaire - à retirer en production)
Route::get('/debug-admin-config', function () {
    return response()->json([
        'admin_token_configured' => config('app.admin_token') ? 'YES' : 'NO',
        'admin_token_length' => config('app.admin_token') ? strlen(config('app.admin_token')) : 0,
        'session_driver' => config('session.driver'),
        'app_env' => config('app.env'),
        'db_connection' => config('database.default'),
    ]);
});

// Debug route pour tester le token admin
Route::get('/debug-admin-token', function (Illuminate\Http\Request $request) {
    $configToken = config('app.admin_token');
    $urlToken = $request->query('token');

    // Test session write
    session(['test_key' => 'test_value']);
    $sessionPath = storage_path('framework/sessions');

    return response()->json([
        'config_token_exists' => !empty($configToken),
        'config_token_length' => $configToken ? strlen($configToken) : 0,
        'config_token_full' => $configToken, // MONTRER LE TOKEN COMPLET POUR DEBUG
        'url_token_received' => !empty($urlToken),
        'url_token_length' => $urlToken ? strlen($urlToken) : 0,
        'url_token_full' => $urlToken, // MONTRER LE TOKEN COMPLET POUR DEBUG
        'tokens_match' => $urlToken === $configToken,
        'tokens_match_case_insensitive' => strtolower($urlToken) === strtolower($configToken),
        'session_authenticated' => session('admin_authenticated'),
        'session_test_write' => session('test_key'),
        'session_path' => $sessionPath,
        'session_path_exists' => is_dir($sessionPath),
        'session_path_writable' => is_writable($sessionPath),
        'session_driver' => config('session.driver'),
    ]);
});

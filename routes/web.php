<?php

use App\Http\Controllers\ContactController;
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
        'poster' => 'images/posters/kira-poster.jpg'
    ],
    [
        'id' => 'saas-plan-pro',
        'title' => 'SaaS Plan Professionnel',
        'description' => 'Générateur de plans d\'affaires professionnels avec budget, étapes détaillées et export PDF. Un outil pour aider les entrepreneurs à structurer leurs idées.',
        'tech_stack' => ['Laravel', 'GPT API', 'PDF Generation', 'SaaS'],
        'challenge' => 'Générer des plans d\'affaires structurés et pertinents basés sur une simple idée',
        'status' => 'Fonctionnel (Non commercialisé)',
        'video' => 'videos/saas-plan-pro-demo.mp4',
        'poster' => 'images/posters/saas-plan-pro-poster.jpg'
    ],
    [
        'id' => 'saas-annonces',
        'title' => 'SaaS Annonces Multi-plateformes',
        'description' => 'Scraper intelligent pour Leboncoin et La Centrale avec système d\'alertes en temps réel. Agrégation multi-plateformes pour ne manquer aucune opportunité.',
        'tech_stack' => ['Node.js', 'Web Scraping', 'WebSockets', 'Real-time'],
        'challenge' => 'Contourner les captchas et respecter les CGU des plateformes',
        'status' => 'Arrêté (Problèmes légaux)',
        'video' => 'videos/saas-annonces-demo.mp4',
        'poster' => 'images/posters/saas-annonces-poster.jpg'
    ],
    [
        'id' => 'ecommerce-parfum',
        'title' => 'E-commerce Parfum Premium',
        'description' => 'Site e-commerce complet pour une boutique de parfums de luxe. Interface élégante, paiement sécurisé et gestion des stocks.',
        'tech_stack' => ['Laravel', 'Stripe', 'Tailwind CSS', 'MySQL'],
        'challenge' => 'Créer une expérience d\'achat premium qui reflète le standing des produits',
        'status' => 'Livré et commercialisé',
        'video' => 'videos/ecommerce-parfum-demo.mp4',
        'poster' => 'images/posters/ecommerce-parfum-poster.jpg'
    ],
    [
        'id' => 'sites-vitrine',
        'title' => 'Collection Sites Vitrine',
        'description' => 'Portfolio de plusieurs sites vitrine créés pour perfectionner mes compétences en CSS, animations et design responsive. Chaque projet explore une nouvelle technique.',
        'tech_stack' => ['HTML5', 'CSS3', 'JavaScript', 'Responsive Design'],
        'challenge' => 'Maîtriser les animations CSS avancées et les layouts complexes',
        'status' => 'Portfolio de compétences',
        'video' => 'videos/sites-vitrine-demo.mp4',
        'poster' => 'images/posters/sites-vitrine-poster.jpg'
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
        'is_demo' => true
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
        'is_demo' => true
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
        'is_demo' => true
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
        'is_demo' => true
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
        'is_demo' => true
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
        'is_demo' => true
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
        'is_demo' => true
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
        'is_demo' => true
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
        'is_demo' => true
    ]
];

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
});

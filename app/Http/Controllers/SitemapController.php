<?php

namespace App\Http\Controllers;

class SitemapController extends Controller
{
    public function index()
    {
        $sitemap = '<?xml version="1.0" encoding="UTF-8"?>';
        $sitemap .= '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">';

        // Static pages with priorities
        $pages = [
            '' => ['priority' => '1.0', 'changefreq' => 'daily'],
            'services' => ['priority' => '0.9', 'changefreq' => 'weekly'],
            'tarifs' => ['priority' => '0.9', 'changefreq' => 'weekly'],
            'projets' => ['priority' => '1.0', 'changefreq' => 'daily'],
            'etudes-de-cas' => ['priority' => '0.8', 'changefreq' => 'weekly'],
            'a-propos' => ['priority' => '0.8', 'changefreq' => 'monthly'],
            'contact' => ['priority' => '0.9', 'changefreq' => 'monthly'],
            'cv' => ['priority' => '0.7', 'changefreq' => 'monthly'],
        ];

        foreach ($pages as $page => $config) {
            $url = $page ? 'https://simovadev.com/' . $page : 'https://simovadev.com/';
            $sitemap .= $this->addUrl(
                $url,
                $config['priority'],
                $config['changefreq'],
                now()->toW3cString()
            );
        }

        // Project detail pages (5 main projects)
        $mainProjects = ['kira', 'saas-plan-pro', 'saas-annonces', 'ecommerce-parfum', 'sites-vitrine'];
        foreach ($mainProjects as $projectId) {
            $sitemap .= $this->addUrl(
                'https://simovadev.com/projets/' . $projectId,
                '0.8',
                'weekly',
                now()->toW3cString()
            );
        }

        // Demo pages
        $demoRoutes = [
            'auto-revente', 'coach-sportif', 'lavage-auto', 'artisan-batiment',
            'restaurant-gastronomique', 'studio-yoga', 'agence-immobiliere',
            'salon-coiffure', 'cabinet-avocats', 'cafe-artisanal', 'location-voiture',
            'fleuriste', 'agence-voyage', 'architecte-interieur', 'studio-tatouage',
            'cave-vin', 'agence-creative', 'aviation-privee', 'chauffeur-vtc',
            'yacht-luxe', 'saas-gestion-projet', 'ecommerce-mode', 'plateforme-booking',
            'dashboard-analytics', 'marketplace-multivendeur'
        ];

        foreach ($demoRoutes as $demo) {
            $sitemap .= $this->addUrl(
                'https://simovadev.com/demo/' . $demo,
                '0.7',
                'monthly',
                now()->toW3cString()
            );
        }

        $sitemap .= '</urlset>';

        return response($sitemap, 200)
            ->header('Content-Type', 'application/xml')
            ->header('Cache-Control', 'public, max-age=3600');
    }

    private function addUrl($loc, $priority, $changefreq, $lastmod)
    {
        return sprintf(
            '<url><loc>%s</loc><lastmod>%s</lastmod><changefreq>%s</changefreq><priority>%s</priority></url>',
            htmlspecialchars($loc),
            $lastmod,
            $changefreq,
            $priority
        );
    }
}

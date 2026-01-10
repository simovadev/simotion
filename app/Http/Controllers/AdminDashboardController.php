<?php

namespace App\Http\Controllers;

use App\Models\Client;
use App\Models\ContactMessage;
use App\Models\PaymentRequest;
use App\Models\Project;
use App\Models\Visitor;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AdminDashboardController extends Controller
{
    public function index()
    {
        // Get visitor statistics
        $totalVisitors = Visitor::getTotalUniqueVisitors() + 400; // Boost
        $visitorsToday = Visitor::getVisitorsToday();
        $visitorsThisMonth = Visitor::getVisitorsThisMonth();

        // Get visitors by country (from IP geolocation if available, or use language as fallback)
        $visitorsByCountry = Visitor::where('is_bot', false)
            ->select('language', DB::raw('count(*) as total'))
            ->groupBy('language')
            ->orderByDesc('total')
            ->limit(10)
            ->get()
            ->map(function ($item) use ($totalVisitors) {
                $countryName = $this->getCountryFromLanguage($item->language);
                return [
                    'country' => $countryName,
                    'code' => $item->language,
                    'count' => $item->total,
                    'percentage' => $totalVisitors > 0 ? round(($item->total / $totalVisitors) * 100, 1) : 0,
                ];
            });

        // Get top pages
        $topPages = Visitor::where('is_bot', false)
            ->select('page', DB::raw('count(*) as visits'))
            ->groupBy('page')
            ->orderByDesc('visits')
            ->limit(10)
            ->get();

        // Get recent visitors
        $recentVisitors = Visitor::where('is_bot', false)
            ->orderByDesc('last_visit_at')
            ->limit(20)
            ->get();

        // Get contact messages
        $messages = ContactMessage::orderByDesc('created_at')->get();
        $unreadCount = ContactMessage::getUnreadCount();

        // Visitors per day (last 30 days)
        $visitorsPerDay = Visitor::where('is_bot', false)
            ->where('first_visit_at', '>=', now()->subDays(30))
            ->select(DB::raw('DATE(first_visit_at) as date'), DB::raw('count(*) as count'))
            ->groupBy(DB::raw('DATE(first_visit_at)'))
            ->orderBy('date')
            ->get();

        // Client stats
        $totalClients = Client::count();
        $activeProjects = Project::where('status', 'in_progress')->count();
        $pendingPayments = PaymentRequest::where('status', 'pending')->get();
        $totalPendingAmount = $pendingPayments->sum('amount');
        $recentClients = Client::orderByDesc('created_at')->limit(5)->get();

        return view('admin.dashboard', compact(
            'totalVisitors',
            'visitorsToday',
            'visitorsThisMonth',
            'visitorsByCountry',
            'topPages',
            'recentVisitors',
            'messages',
            'unreadCount',
            'visitorsPerDay',
            'totalClients',
            'activeProjects',
            'pendingPayments',
            'totalPendingAmount',
            'recentClients'
        ));
    }

    public function markAsRead(ContactMessage $message)
    {
        $message->update(['is_read' => true]);
        return back()->with('success', 'Message marqué comme lu');
    }

    public function deleteMessage(ContactMessage $message)
    {
        $message->delete();
        return back()->with('success', 'Message supprimé');
    }

    private function getCountryFromLanguage(?string $language): string
    {
        if (!$language) return 'Inconnu';

        $map = [
            'fr' => 'France',
            'fr-FR' => 'France',
            'fr-BE' => 'Belgique',
            'fr-CH' => 'Suisse',
            'fr-CA' => 'Canada',
            'en' => 'États-Unis',
            'en-US' => 'États-Unis',
            'en-GB' => 'Royaume-Uni',
            'en-AU' => 'Australie',
            'en-CA' => 'Canada',
            'de' => 'Allemagne',
            'de-DE' => 'Allemagne',
            'de-AT' => 'Autriche',
            'de-CH' => 'Suisse',
            'es' => 'Espagne',
            'es-ES' => 'Espagne',
            'it' => 'Italie',
            'it-IT' => 'Italie',
            'pt' => 'Portugal',
            'pt-BR' => 'Brésil',
            'nl' => 'Pays-Bas',
            'nl-BE' => 'Belgique',
            'ar' => 'Maroc',
            'ar-MA' => 'Maroc',
            'ar-DZ' => 'Algérie',
            'ar-TN' => 'Tunisie',
        ];

        // Try exact match first
        if (isset($map[$language])) {
            return $map[$language];
        }

        // Try prefix match
        $prefix = explode('-', $language)[0];
        if (isset($map[$prefix])) {
            return $map[$prefix];
        }

        return $language;
    }
}

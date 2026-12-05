<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\Category;
use App\Models\Document;
use App\Models\User;

class DashboardController extends Controller
{
    public function index()
    {
        // Statistik utama langsung dari database
        $totalDocuments = Document::count();
        $totalCategories = Category::count();
        $totalUsers = User::count();
        $documentsThisYear = Document::where('year', now()->year)->count();

        // Jumlah dokumen berdasarkan kolom year
        $documentsByYear = Document::selectRaw('year, COUNT(*) as total')
            ->whereNotNull('year')
            ->groupBy('year')
            ->orderBy('year')
            ->get();

        $yearLabels = $documentsByYear
            ->pluck('year')
            ->map(fn ($year) => (string) $year)
            ->values()
            ->all();

        $yearTotals = $documentsByYear
            ->pluck('total')
            ->map(fn ($total) => (int) $total)
            ->values()
            ->all();

        // Jumlah dokumen berdasarkan kategori
        $documentsByCategory = Category::withCount('documents')
            ->orderByDesc('documents_count')
            ->orderBy('name')
            ->get();

        $categoryLabels = $documentsByCategory
            ->pluck('name')
            ->values()
            ->all();

        $categoryTotals = $documentsByCategory
            ->pluck('documents_count')
            ->map(fn ($count) => (int) $count)
            ->values()
            ->all();

        $hasCategoryDocuments = array_sum($categoryTotals) > 0;

        // Lima dokumen terbaru
        $recentDocuments = Document::with('category')
            ->latest()
            ->take(5)
            ->get();

        // Lima aktivitas terbaru
        $recentActivities = ActivityLog::with('user')
            ->latest()
            ->take(5)
            ->get();
        return view('dashboard', compact(
            'totalDocuments',
            'totalCategories',
            'totalUsers',
            'documentsThisYear',
            'yearLabels',
            'yearTotals',
            'documentsByCategory',
            'categoryLabels',
            'categoryTotals',
            'hasCategoryDocuments',
            'recentDocuments',
            'recentActivities'
        ));
    }
}

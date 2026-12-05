<?php

namespace App\Http\Controllers;

use App\Exports\DocumentExport;
use App\Models\Category;
use App\Models\Document;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;

class ReportController extends Controller
{
    // Menampilkan laporan dokumen
    public function index(Request $request)
    {
        $report = $this->buildReportQueryAndMeta($request);

        $documents = (clone $report['query'])
            ->paginate(10)
            ->withQueryString();

        $printDocuments = (clone $report['query'])->get();

        return view('pages.reports.index', [
            'documents' => $documents,
            'printDocuments' => $printDocuments,
            'categories' => $report['categories'],
            'totalDocuments' => $report['totalDocuments'],
            'categoryReports' => $report['categoryReports'],
            'years' => $report['years'],
            'selectedYear' => $report['selectedYear'],
            'selectedCategory' => $report['selectedCategory'],
            'activeCategoryCount' => $report['activeCategoryCount'],
            'activeYearCount' => $report['activeYearCount'],
        ]);
    }

    // Export laporan ke Excel
    public function export(Request $request)
    {
        $year = $request->filled('year') ? $request->year : null;
        $categoryId = $request->filled('category_id') ? $request->category_id : null;
        $categoryName = $categoryId ? Category::find($categoryId)?->name : null;

        $filename = 'Laporan_Dokumen_SIPADU_' . now()->timezone('Asia/Jakarta')->format('Ymd_His') . '.xlsx';

        return Excel::download(
            new DocumentExport($year, $categoryId, $categoryName),
            $filename
        );
    }

    // Download laporan dalam format PDF
    public function exportPdf(Request $request)
    {
        $report = $this->buildReportQueryAndMeta($request);

        $documents = $report['query']->get();

        $pdf = Pdf::loadView('pages.reports.pdf', [
            'documents' => $documents,
            'categories' => $report['categories'],
            'totalDocuments' => $report['totalDocuments'],
            'categoryReports' => $report['categoryReports'],
            'years' => $report['years'],
            'selectedYear' => $report['selectedYear'],
            'selectedCategory' => $report['selectedCategory'],
            'activeCategoryCount' => $report['activeCategoryCount'],
            'activeYearCount' => $report['activeYearCount'],
        ])->setPaper('a4', 'portrait');

        return $pdf->download(
            'Laporan_Dokumen_SIPADU_' . now()->timezone('Asia/Jakarta')->format('Ymd_His') . '.pdf'
        );
    }

    /**
     * Menyamakan query dan ringkasan filter antara halaman laporan dan PDF.
     *
     * @return array<string, mixed>
     */
    private function buildReportQueryAndMeta(Request $request): array
    {
        $selectedYear = $request->filled('year') ? $request->year : null;
        $selectedCategoryId = $request->filled('category_id') ? $request->category_id : null;

        $query = Document::with('category')->latest();

        if ($selectedYear !== null) {
            $query->where('year', $selectedYear);
        }

        if ($selectedCategoryId !== null) {
            $query->where('category_id', $selectedCategoryId);
        }

        $categories = Category::orderBy('name')->get();
        $selectedCategory = $selectedCategoryId ? $categories->firstWhere('id', (int) $selectedCategoryId) : null;

        $totalDocuments = (clone $query)->count();

        $categoryReportsQuery = Category::withCount([
            'documents' => function ($q) use ($selectedYear) {
                if ($selectedYear !== null) {
                    $q->where('year', $selectedYear);
                }
            },
        ])->orderBy('name');

        if ($selectedCategoryId !== null) {
            $categoryReportsQuery->where('id', $selectedCategoryId);
        }

        $categoryReports = $categoryReportsQuery->get();

        $years = Document::select('year')
            ->whereNotNull('year')
            ->distinct()
            ->orderByDesc('year')
            ->pluck('year');

        $activeCategoryCount = $categoryReports->count();
        $activeYearCount = (clone $query)
            ->whereNotNull('year')
            ->distinct()
            ->count('year');

        return compact(
            'query',
            'categories',
            'totalDocuments',
            'categoryReports',
            'years',
            'selectedYear',
            'selectedCategory',
            'activeCategoryCount',
            'activeYearCount'
        );
    }
}

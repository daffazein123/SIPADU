<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use Illuminate\Http\Request;

class ActivityLogController extends Controller
{
    // Menampilkan riwayat aktivitas
    public function index(Request $request)
    {
        $query = ActivityLog::with(['user', 'subject'])->latest();

        // Filter berdasarkan jenis aktivitas
        if ($request->filled('activity')) {
            $query->where('activity', $request->activity);
        }

        // Pencarian berdasarkan deskripsi atau nama pengguna
        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('description', 'like', "%{$search}%")
                    ->orWhereHas('user', function ($userQuery) use ($search) {
                        $userQuery->where('name', 'like', "%{$search}%");
                    });
            });
        }

        $activities = $query->paginate(15)->withQueryString();

        return view('pages.activity_logs.index', compact('activities'));
    }
}

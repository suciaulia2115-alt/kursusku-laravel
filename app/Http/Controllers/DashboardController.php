<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\Participant;
use App\Models\Enrollment;
use Illuminate\Support\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        // Ringkasan data
        $totalCourses = Course::count();
        $totalParticipants = Participant::count();
        $totalEnrollments = Enrollment::count();

        // Pendaftaran bulan ini
        $enrollmentsThisMonth = Enrollment::whereMonth(
            'created_at',
            now()->month
        )->whereYear(
            'created_at',
            now()->year
        )->count();

        // Data pendaftaran per kursus
        $courses = Course::withCount('enrollments')
            ->orderByDesc('enrollments_count')
            ->limit(8)
            ->get();

        $courseLabels = $courses->pluck('name')->values();
        $courseTotals = $courses->pluck('enrollments_count')->values();

        // Tren pendaftaran enam bulan terakhir
        $startDate = now()->subMonths(5)->startOfMonth();

        $monthlyRows = Enrollment::selectRaw(
            'YEAR(created_at) as year,
             MONTH(created_at) as month,
             COUNT(*) as total'
        )
            ->where('created_at', '>=', $startDate)
            ->groupByRaw('YEAR(created_at), MONTH(created_at)')
            ->orderByRaw('YEAR(created_at), MONTH(created_at)')
            ->get();

        $monthlyData = [];

        foreach ($monthlyRows as $row) {
            $key = sprintf('%04d-%02d', $row->year, $row->month);
            $monthlyData[$key] = $row->total;
        }

        $trendLabels = [];
        $trendTotals = [];

        for ($i = 0; $i < 6; $i++) {
            $month = Carbon::parse($startDate)->addMonths($i);
            $key = $month->format('Y-m');

            $trendLabels[] = $month->format('M Y');
            $trendTotals[] = $monthlyData[$key] ?? 0;
        }

        // Data pendaftaran terbaru
        $recentEnrollments = Enrollment::with(['participant', 'course'])
            ->latest()
            ->limit(5)
            ->get();

        return view('dashboard.index', compact(
            'totalCourses',
            'totalParticipants',
            'totalEnrollments',
            'enrollmentsThisMonth',
            'courseLabels',
            'courseTotals',
            'trendLabels',
            'trendTotals',
            'recentEnrollments'
        ));
    }
}

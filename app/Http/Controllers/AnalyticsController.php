<?php

namespace App\Http\Controllers;

use App\Models\Matkul;
use App\Models\Presence;
use App\Models\Enrollment;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AnalyticsController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        if ($user->isDosen()) {
            return $this->dosenAnalytics();
        } else {
            return $this->mahasiswaAnalytics();
        }
    }

    private function dosenAnalytics()
    {
        $user = auth()->user();
        $matkuls = Matkul::where('dosen_id', $user->id)->with(['presences', 'enrollments'])->get();

        // Overall Statistics
        $totalMatkuls = $matkuls->count();
        $totalEnrollments = Enrollment::whereIn('matkul_id', $matkuls->pluck('id'))->where('status', 'approved')->count();
        $totalPresences = Presence::whereIn('matkul_id', $matkuls->pluck('id'))->count();

        // Attendance Rate
        $attendanceStats = $this->calculateAttendanceStats($matkuls);

        // Monthly Trends (last 6 months)
        $monthlyTrends = $this->getMonthlyTrends($matkuls);

        // Top Performing Courses
        $topCourses = $this->getTopPerformingCourses($matkuls);

        // Student Performance Distribution
        $performanceDistribution = $this->getPerformanceDistribution($matkuls);

        // Recent Activity
        $recentActivity = $this->getRecentActivity($matkuls);

        return view('analytics.dosen-dashboard', compact(
            'totalMatkuls',
            'totalEnrollments',
            'totalPresences',
            'attendanceStats',
            'monthlyTrends',
            'topCourses',
            'performanceDistribution',
            'recentActivity'
        ));
    }

    private function mahasiswaAnalytics()
    {
        $user = auth()->user();
        $mahasiswa = $user->mahasiswa;

        $enrollments = $mahasiswa->enrollments()->where('status', 'approved')->with('matkul')->get();
        $matkuls = $enrollments->pluck('matkul');

        // Personal Attendance Statistics
        $personalStats = $this->calculatePersonalStats($mahasiswa, $matkuls);

        // Course-wise Performance
        $coursePerformance = $this->getCoursePerformance($mahasiswa, $matkuls);

        // Attendance Trends
        $attendanceTrends = $this->getAttendanceTrends($mahasiswa, $matkuls);

        // Comparison with Class Average
        $classComparison = $this->getClassComparison($mahasiswa, $matkuls);

        return view('analytics.mahasiswa-dashboard', compact(
            'personalStats',
            'coursePerformance',
            'attendanceTrends',
            'classComparison'
        ));
    }

    private function calculateAttendanceStats($matkuls)
    {
        $matkulIds = $matkuls->pluck('id');
        
        // Gunakan aggregate query instead of looping
        $stats = Presence::whereIn('matkul_id', $matkulIds)
            ->selectRaw('COUNT(*) as total, SUM(CASE WHEN status = "hadir" THEN 1 ELSE 0 END) as total_hadir')
            ->first();
        
        $totalPresences = $stats->total ?? 0;
        $totalHadir = $stats->total_hadir ?? 0;
        $attendanceRate = $totalPresences > 0 ? round(($totalHadir / $totalPresences) * 100, 2) : 0;

        return [
            'total_presences' => $totalPresences,
            'total_hadir' => $totalHadir,
            'attendance_rate' => $attendanceRate,
            'absent_rate' => 100 - $attendanceRate
        ];
    }

    private function getMonthlyTrends($matkuls)
    {
        $trends = [];
        $matkulIds = $matkuls->pluck('id');

        for ($i = 5; $i >= 0; $i--) {
            $date = now()->subMonths($i);
            $monthName = $date->format('M Y');

            $presences = Presence::whereIn('matkul_id', $matkulIds)
                ->whereYear('tanggal', $date->year)
                ->whereMonth('tanggal', $date->month)
                ->get();

            $hadir = $presences->where('status', 'hadir')->count();
            $total = $presences->count();
            $rate = $total > 0 ? round(($hadir / $total) * 100, 1) : 0;

            $trends[] = [
                'month' => $monthName,
                'hadir' => $hadir,
                'total' => $total,
                'rate' => $rate
            ];
        }

        return $trends;
    }

    private function getTopPerformingCourses($matkuls)
    {
        $matkulIds = $matkuls->pluck('id');
        
        // Use single query with aggregation
        $courses = Matkul::whereIn('id', $matkulIds)
            ->with([
                'presences' => fn($q) => $q->selectRaw('matkul_id, COUNT(*) as total, SUM(CASE WHEN status = "hadir" THEN 1 ELSE 0 END) as hadir_count')->groupBy('matkul_id'),
                'enrollments' => fn($q) => $q->where('status', 'approved')
            ])
            ->get()
            ->map(function($matkul) {
                $total = $matkul->presences->sum('total') ?? 0;
                $hadir = $matkul->presences->sum('hadir_count') ?? 0;
                $rate = $total > 0 ? round(($hadir / $total) * 100, 2) : 0;
                
                return [
                    'name' => $matkul->nama,
                    'attendance_rate' => $rate,
                    'total_students' => $matkul->enrollments->count(),
                    'total_presences' => $total
                ];
            })
            ->sortByDesc('attendance_rate')
            ->take(5)
            ->values()
            ->all();

        return $courses;
    }

    private function getPerformanceDistribution($matkuls)
    {
        $distribution = [
            'excellent' => 0, // >= 90%
            'good' => 0,      // 75-89%
            'average' => 0,   // 60-74%
            'poor' => 0       // < 60%
        ];

        $matkulIds = $matkuls->pluck('id');
        
        // Get all mahasiswa with their presences in one query
        $mahasiswaStats = DB::table('presences')
            ->whereIn('matkul_id', $matkulIds)
            ->selectRaw('mahasiswa_id, COUNT(*) as total, SUM(CASE WHEN status = "hadir" THEN 1 ELSE 0 END) as hadir_count')
            ->groupBy('mahasiswa_id')
            ->get();

        foreach ($mahasiswaStats as $stat) {
            if ($stat->total > 0) {
                $rate = ($stat->hadir_count / $stat->total) * 100;

                if ($rate >= 90) {
                    $distribution['excellent']++;
                } elseif ($rate >= 75) {
                    $distribution['good']++;
                } elseif ($rate >= 60) {
                    $distribution['average']++;
                } else {
                    $distribution['poor']++;
                }
            }
        }

        return $distribution;
    }

    private function getRecentActivity($matkuls)
    {
        $matkulIds = $matkuls->pluck('id');

        $recentPresences = Presence::whereIn('matkul_id', $matkulIds)
            ->with(['mahasiswa.user', 'matkul'])
            ->orderBy('created_at', 'desc')
            ->take(10)
            ->get();

        return $recentPresences->map(function($presence) {
            return [
                'type' => 'attendance',
                'description' => "Presensi {$presence->mahasiswa->user->name} untuk {$presence->matkul->nama}",
                'status' => $presence->status,
                'date' => $presence->created_at
            ];
        });
    }

    private function calculatePersonalStats($mahasiswa, $matkuls)
    {
        $matkulIds = $matkuls->pluck('id');
        
        // Single query instead of looping
        $stats = Presence::whereIn('matkul_id', $matkulIds)
            ->where('mahasiswa_id', $mahasiswa->id)
            ->selectRaw('
                COUNT(*) as total_presences,
                SUM(CASE WHEN status = "hadir" THEN 1 ELSE 0 END) as total_hadir,
                SUM(CASE WHEN status = "izin" THEN 1 ELSE 0 END) as total_izin,
                SUM(CASE WHEN status = "sakit" THEN 1 ELSE 0 END) as total_sakit,
                SUM(CASE WHEN status = "alpha" THEN 1 ELSE 0 END) as total_alpha
            ')
            ->first();

        $totalPresences = $stats->total_presences ?? 0;
        $totalHadir = $stats->total_hadir ?? 0;
        $attendanceRate = $totalPresences > 0 ? round(($totalHadir / $totalPresences) * 100, 2) : 0;

        return [
            'total_presences' => $totalPresences,
            'hadir' => $totalHadir,
            'izin' => $stats->total_izin ?? 0,
            'sakit' => $stats->total_sakit ?? 0,
            'alpha' => $stats->total_alpha ?? 0,
            'attendance_rate' => $attendanceRate
        ];
    }

    private function getCoursePerformance($mahasiswa, $matkuls)
    {
        $matkulIds = $matkuls->pluck('id');
        
        // Single query to get all stats at once
        $stats = Presence::whereIn('matkul_id', $matkulIds)
            ->where('mahasiswa_id', $mahasiswa->id)
            ->selectRaw('
                matkul_id,
                COUNT(*) as total,
                SUM(CASE WHEN status = "hadir" THEN 1 ELSE 0 END) as hadir
            ')
            ->groupBy('matkul_id')
            ->get()
            ->keyBy('matkul_id');
        
        $performance = [];
        foreach ($matkuls as $matkul) {
            $stat = $stats->get($matkul->id);
            $total = $stat->total ?? 0;
            $hadir = $stat->hadir ?? 0;
            $rate = $total > 0 ? round(($hadir / $total) * 100, 2) : 0;

            $performance[] = [
                'course_name' => $matkul->nama,
                'attendance_rate' => $rate,
                'hadir' => $hadir,
                'total' => $total,
                'grade' => $this->getGradeFromRate($rate)
            ];
        }

        return $performance;
    }

    private function getAttendanceTrends($mahasiswa, $matkuls)
    {
        $trends = [];
        $matkulIds = $matkuls->pluck('id');

        for ($i = 5; $i >= 0; $i--) {
            $date = now()->subMonths($i);
            $monthName = $date->format('M Y');

            $presences = Presence::whereIn('matkul_id', $matkulIds)
                ->where('mahasiswa_id', $mahasiswa->id)
                ->whereYear('tanggal', $date->year)
                ->whereMonth('tanggal', $date->month)
                ->get();

            $hadir = $presences->where('status', 'hadir')->count();
            $total = $presences->count();

            $trends[] = [
                'month' => $monthName,
                'hadir' => $hadir,
                'total' => $total
            ];
        }

        return $trends;
    }

    private function getClassComparison($mahasiswa, $matkuls)
    {
        $matkulIds = $matkuls->pluck('id');
        
        // Get all stats in one query
        $allStats = Presence::whereIn('matkul_id', $matkulIds)
            ->selectRaw('
                matkul_id,
                COUNT(*) as total,
                SUM(CASE WHEN status = "hadir" THEN 1 ELSE 0 END) as hadir
            ')
            ->groupBy('matkul_id')
            ->get()
            ->keyBy('matkul_id');
        
        $studentStats = Presence::whereIn('matkul_id', $matkulIds)
            ->where('mahasiswa_id', $mahasiswa->id)
            ->selectRaw('
                matkul_id,
                COUNT(*) as total,
                SUM(CASE WHEN status = "hadir" THEN 1 ELSE 0 END) as hadir
            ')
            ->groupBy('matkul_id')
            ->get()
            ->keyBy('matkul_id');

        $comparison = [];
        foreach ($matkuls as $matkul) {
            $allStat = $allStats->get($matkul->id);
            $studentStat = $studentStats->get($matkul->id);
            
            $classTotal = $allStat->total ?? 0;
            $classHadir = $allStat->hadir ?? 0;
            $classRate = $classTotal > 0 ? ($classHadir / $classTotal) * 100 : 0;
            
            $studentTotal = $studentStat->total ?? 0;
            $studentHadir = $studentStat->hadir ?? 0;
            $studentRate = $studentTotal > 0 ? ($studentHadir / $studentTotal) * 100 : 0;

            $comparison[] = [
                'course_name' => $matkul->nama,
                'student_rate' => round($studentRate, 1),
                'class_rate' => round($classRate, 1),
                'difference' => round($studentRate - $classRate, 1)
            ];
        }

        return $comparison;
    }

    private function getGradeFromRate($rate)
    {
        if ($rate >= 90) return 'A';
        if ($rate >= 80) return 'B';
        if ($rate >= 70) return 'C';
        if ($rate >= 60) return 'D';
        return 'E';
    }
}

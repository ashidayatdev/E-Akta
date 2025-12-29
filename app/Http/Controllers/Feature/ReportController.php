<?php

namespace App\Http\Controllers\Feature;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\BirthCertificate;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Auth;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\BirthReportExport;

class ReportController extends Controller
{
    public function reports(Request $request)
    {
        // Default period - bulan ini
        $startDate = $request->get('start_date', Carbon::now()->startOfMonth()->format('Y-m-d'));
        $endDate = $request->get('end_date', Carbon::now()->endOfMonth()->format('Y-m-d'));
        $period = $request->get('period', 'month');

        // Query data berdasarkan periode - TAMBAHKAN byRole()
        $query = BirthCertificate::byRole()
            ->with(['baby', 'father', 'mother', 'submittedBy.person'])
            ->whereBetween('created_at', [$startDate . ' 00:00:00', $endDate . ' 23:59:59']);

        // Key Metrics
        $totalSubmissions = $query->count();
        $approvedCount = $query->where('status', 'DISETUJUI')->count();
        $rejectedCount = $query->where('status', 'DITOLAK')->count();
        $pendingCount = $query->whereIn('status', ['PERMOHONAN', 'REVISI'])->count();

        // Calculate rates
        $approvalRate = $totalSubmissions > 0 ? round(($approvedCount / $totalSubmissions) * 100, 1) : 0;
        $rejectionRate = $totalSubmissions > 0 ? round(($rejectedCount / $totalSubmissions) * 100, 1) : 0;

        // Average processing time
        $avgProcessingTime = $this->calculateAverageProcessingTime($startDate, $endDate);

        // Growth calculation (vs previous period)
        $growthData = $this->calculateGrowth($startDate, $endDate, $period);

        // Top Hospitals/Clinics
        $topHospitals = $this->getTopHospitals($startDate, $endDate);

        // Birth Location Type Distribution
        $locationTypeDistribution = $this->getLocationTypeDistribution($startDate, $endDate);

        // Monthly Trend
        $monthlyTrend = $this->getMonthlyTrend();

        // Status Distribution
        $statusDistribution = $this->getStatusDistribution($startDate, $endDate);

        // User Performance (Top Users)
        $topUsers = $this->getTopUsers($startDate, $endDate);

        // Detailed Data
        $detailedData = BirthCertificate::byRole()
            ->with(['baby', 'father', 'mother', 'submittedBy.person'])
            ->whereBetween('created_at', [$startDate . ' 00:00:00', $endDate . ' 23:59:59'])
            ->where('status', 'SELESAI')
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        return view('features.reports.index', [
            'totalSubmissions' => $totalSubmissions,
            'approvedCount' => $approvedCount,
            'rejectedCount' => $rejectedCount,
            'pendingCount' => $pendingCount,
            'approvalRate' => $approvalRate,
            'rejectionRate' => $rejectionRate,
            'avgProcessingTime' => $avgProcessingTime,
            'growthData' => $growthData,
            'topHospitals' => $topHospitals,
            'locationTypeDistribution' => $locationTypeDistribution,
            'monthlyTrend' => $monthlyTrend,
            'statusDistribution' => $statusDistribution,
            'topUsers' => $topUsers,
            'detailedData' => $detailedData,
            'startDate' => $startDate,
            'endDate' => $endDate,
            'period' => $period,
            'page' => 'overview',
        ]);
    }

    private function calculateAverageProcessingTime($startDate, $endDate)
    {
        $certificates = BirthCertificate::byRole()
            ->whereBetween('created_at', [$startDate, $endDate])
            ->whereNotNull('approved_at')
            ->get();

        if ($certificates->count() === 0) {
            return 0;
        }

        $totalDays = 0;
        foreach ($certificates as $cert) {
            $submitted = Carbon::parse($cert->created_at);
            $approved = Carbon::parse($cert->approved_at);
            $totalDays += $approved->diffInDays($submitted);
        }

        return round($totalDays / $certificates->count(), 1);
    }

    private function calculateGrowth($startDate, $endDate, $period)
    {
        $currentPeriodCount = BirthCertificate::byRole()
            ->whereBetween('created_at', [$startDate, $endDate])
            ->count();

        // Hitung periode sebelumnya
        $previousStartDate = Carbon::parse($startDate);
        $previousEndDate = Carbon::parse($endDate);

        switch ($period) {
            case 'today':
                $previousStartDate = $previousStartDate->subDay();
                $previousEndDate = $previousEndDate->subDay();
                break;
            case 'week':
                $previousStartDate = $previousStartDate->subWeek();
                $previousEndDate = $previousEndDate->subWeek();
                break;
            case 'month':
                $previousStartDate = $previousStartDate->subMonth();
                $previousEndDate = $previousEndDate->subMonth();
                break;
            case 'year':
                $previousStartDate = $previousStartDate->subYear();
                $previousEndDate = $previousEndDate->subYear();
                break;
        }

        $previousPeriodCount = BirthCertificate::byRole()
            ->whereBetween('created_at', [
                $previousStartDate->format('Y-m-d'),
                $previousEndDate->format('Y-m-d')
            ])->count();

        if ($previousPeriodCount === 0) {
            return [
                'growth' => 0,
                'trend' => 'neutral'
            ];
        }

        $growth = (($currentPeriodCount - $previousPeriodCount) / $previousPeriodCount) * 100;

        return [
            'growth' => round($growth, 1),
            'trend' => $growth >= 0 ? 'up' : 'down'
        ];
    }

    private function getTopHospitals($startDate, $endDate)
    {
        return BirthCertificate::byRole()
            ->whereBetween('created_at', [$startDate, $endDate])
            ->select('birth_location_name', DB::raw('COUNT(*) as submissions'))
            ->selectRaw('SUM(CASE WHEN status = "DISETUJUI" THEN 1 ELSE 0 END) as approved')
            ->groupBy('birth_location_name')
            ->orderByDesc('submissions')
            ->limit(5)
            ->get()
            ->map(function ($item) {
                $approvalRate = $item->submissions > 0 ? round(($item->approved / $item->submissions) * 100, 1) : 0;
                return [
                    'name' => $item->birth_location_name,
                    'submissions' => $item->submissions,
                    'approved' => $item->approved,
                    'rate' => $approvalRate
                ];
            });
    }

    private function getLocationTypeDistribution($startDate, $endDate)
    {
        $total = BirthCertificate::byRole()
            ->whereBetween('created_at', [$startDate, $endDate])
            ->count();
        
        return BirthCertificate::byRole()
            ->whereBetween('created_at', [$startDate, $endDate])
            ->select('birth_location_type', DB::raw('COUNT(*) as count'))
            ->groupBy('birth_location_type')
            ->orderByDesc('count')
            ->get()
            ->map(function ($item) use ($total) {
                return [
                    'type' => $this->getLocationTypeLabel($item->birth_location_type),
                    'count' => $item->count,
                    'percentage' => $total > 0 ? round(($item->count / $total) * 100, 1) : 0
                ];
            });
    }

    private function getLocationTypeLabel($type)
    {
        $labels = [
            'RS' => 'Rumah Sakit',
            'PUSKESMAS' => 'Puskesmas',
            'KLINIK' => 'Klinik',
            'RUMAH' => 'Rumah',
            'LAINNYA' => 'Lainnya'
        ];

        return $labels[$type] ?? $type;
    }

    private function getMonthlyTrend()
    {
        $months = [];
        for ($i = 5; $i >= 0; $i--) {
            $month = Carbon::now()->subMonths($i);
            $months[] = [
                'month' => $month->format('M Y'),
                'count' => BirthCertificate::byRole()
                    ->whereYear('created_at', $month->year)
                    ->whereMonth('created_at', $month->month)
                    ->count()
            ];
        }

        return $months;
    }

    private function getStatusDistribution($startDate, $endDate)
    {
        return BirthCertificate::byRole()
            ->whereBetween('created_at', [$startDate, $endDate])
            ->select('status', DB::raw('COUNT(*) as count'))
            ->groupBy('status')
            ->get()
            ->mapWithKeys(function ($item) {
                return [$item->status => $item->count];
            });
    }

    private function getTopUsers($startDate, $endDate)
    {
        return BirthCertificate::byRole()
            ->whereBetween('created_at', [$startDate, $endDate])
            ->with('submittedBy.person')
            ->select('submitted_by', DB::raw('COUNT(*) as submissions'))
            ->selectRaw('SUM(CASE WHEN status = "DISETUJUI" THEN 1 ELSE 0 END) as approved')
            ->groupBy('submitted_by')
            ->orderByDesc('submissions')
            ->limit(5)
            ->get()
            ->map(function ($item) {
                $user = $item->submittedBy->person ?? null;
                $approvalRate = $item->submissions > 0 ? round(($item->approved / $item->submissions) * 100, 1) : 0;
                return [
                    'name' => $user ? $user->first_name . ' ' . $user->last_name : 'Unknown User',
                    'profession' => $item->submittedBy->profession ?? 'Unknown',
                    'submissions' => $item->submissions,
                    'approved' => $item->approved,
                    'rate' => $approvalRate
                ];
            });
    }

    private function getMonthlySummary($data)
    {
        return $data->groupBy(function ($item) {
            return $item->created_at->format('Y-m');
        })->map(function ($monthData, $month) {
            return [
                'month' => Carbon::parse($month)->format('F Y'),
                'total' => $monthData->count(),
                'approved' => $monthData->where('status', 'DISETUJUI')->count(),
                'pending' => $monthData->whereIn('status', ['PERMOHONAN', 'REVISI'])->count(),
                'rejected' => $monthData->where('status', 'DITOLAK')->count()
            ];
        })->sortByDesc(function ($item, $key) {
            return $key;
        })->values();
    }

    private function getStatusSummary($data)
    {
        return [
            'pending' => $data->whereIn('status', ['PERMOHONAN', 'REVISI'])->count(),
            'approved' => $data->where('status', 'DISETUJUI')->count(),
            'rejected' => $data->where('status', 'DITOLAK')->count(),
            'completed' => $data->where('status', 'SELESAI')->count(),
        ];
    }

    private function getUserSummary($data)
    {
        return $data->groupBy('submitted_by')->map(function ($userData, $userId) {
            $user = User::with('person')->find($userId);
            return [
                'user_id' => $userId,
                'user_name' => $user ? $user->person->first_name . ' ' . $user->person->last_name : 'Unknown User',
                'profession' => $user->person->profession ?? 'Unknown',
                'total' => $userData->count(),
                'approved' => $userData->where('status', 'DISETUJUI')->count(),
                'pending' => $userData->whereIn('status', ['PERMOHONAN', 'REVISI'])->count(),
                'rejected' => $userData->where('status', 'DITOLAK')->count(),
            ];
        })->sortByDesc('total')->values();
    }

    public function generate(Request $request)
    {
        $request->validate([
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
            'report_type' => 'required|in:summary,detailed,monthly',
            'status' => 'nullable|in:SELESAI' // PERBAIKI: Status yang benar
        ]);

        $startDate = Carbon::parse($request->start_date);
        $endDate = Carbon::parse($request->end_date);
        
        $reportData = $this->generateReportData($startDate, $endDate, $request->report_type, $request->status);
        
        return view('features.reports.index', [
            'reportData' => $reportData,
            'startDate' => $startDate,
            'endDate' => $endDate,
            'request' => $request,
            'page' => 'result',
        ]);
    }

    public function exportPdf(Request $request)
    {
        $userId = Auth::id();
        $user = User::findOrFail($userId)->person;

        $request->validate([
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
            'report_type' => 'required|in:summary,detailed,monthly',
            'status' => 'nullable|in:all,pending,approved,rejected,completed'
        ]);

        $startDate = Carbon::parse($request->start_date);
        $endDate = Carbon::parse($request->end_date);
        
        $reportData = $this->generateReportData($startDate, $endDate, $request->report_type, $request->status);
        
        $pdf = Pdf::loadView('features.reports.pdf', [
            'reportData' => $reportData, 
            'startDate' => $startDate, 
            'endDate' => $endDate, 
            'user' => $user,
        ]);
        
        $filename = 'laporan-admin-akta-' . $startDate->format('Y-m-d') . '-to-' . $endDate->format('Y-m-d') . '.pdf';
        
        return $pdf->download($filename);
    }

    public function exportExcel(Request $request)
    {
        $userId = Auth::id();
        $user = User::findOrFail($userId)->person;

        $request->validate([
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
            'report_type' => 'required|in:summary,detailed,monthly',
            'status' => 'nullable|in:all,pending,approved,rejected,completed'
        ]);

        $startDate = Carbon::parse($request->start_date);
        $endDate = Carbon::parse($request->end_date);
        
        $reportData = $this->generateReportData($startDate, $endDate, $request->report_type, $request->status);
        
        $filename = 'laporan-akta-kelahiran-' . $startDate->format('Y-m-d') . '-sd-' . $endDate->format('Y-m-d') . '.xlsx';
        
        return Excel::download(new BirthReportExport($reportData, $startDate, $endDate, $user), $filename);
    }

    private function generateReportData($startDate, $endDate, $reportType, $status)
    {
        // TAMBAHKAN byRole() pada query utama
        $query = BirthCertificate::byRole()
            ->with(['baby', 'father', 'mother', 'submittedBy.person'])
            ->whereBetween('created_at', [$startDate->startOfDay(), $endDate->endOfDay()]);
            
        // Sesuaikan dengan status yang digunakan di aplikasi kamu
        if ($status && $status != 'all') {
            switch ($status) {
                case 'pending':
                    $statusFilter = ['PERMOHONAN', 'REVISI'];
                    break;
                case 'approved':
                    $statusFilter = ['DISETUJUI'];
                    break;
                case 'rejected':
                    $statusFilter = ['DITOLAK'];
                    break;
                case 'completed':
                    $statusFilter = ['SELESAI'];
                    break;
                default:
                    $statusFilter = [$status];
            }
            $query->whereIn('status', $statusFilter);
        }
        
        $data = $query->get();
        
        $monthlySummary = $this->getMonthlySummary($data);
        $statusSummary = $this->getStatusSummary($data);
        $userSummary = $this->getUserSummary($data);
        
        return [
            'total_records' => $data->count(),
            'pending_count' => $data->whereIn('status', ['PERMOHONAN', 'REVISI'])->count(),
            'approved_count' => $data->where('status', 'DISETUJUI')->count(),
            'rejected_count' => $data->where('status', 'DITOLAK')->count(),
            'completed_count' => $data->where('status', 'SELESAI')->count(),
            'certificates' => $data,
            'summary_by_status' => $statusSummary,
            'summary_by_month' => $monthlySummary,
            'summary_by_user' => $userSummary,
            'report_type' => $reportType
        ];
    }

    private function generateCSV($reportData, $startDate, $endDate)
    {
        $filename = 'laporan-admin-akta-' . $startDate->format('Y-m-d') . '-to-' . $endDate->format('Y-m-d') . '.csv';
        
        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
        ];

        $callback = function() use ($reportData, $startDate, $endDate) {
            $file = fopen('php://output', 'w');
            
            // Header
            fputcsv($file, ['LAPORAN ADMIN - DATA AKTA KELAHIRAN']);
            fputcsv($file, ['Periode: ' . $startDate->format('d F Y') . ' - ' . $endDate->format('d F Y')]);
            fputcsv($file, ['Tanggal Generate: ' . now()->format('d F Y H:i:s')]);
            fputcsv($file, []); // Empty line
            
            // Summary
            fputcsv($file, ['RINGKASAN SEMUA USER']);
            fputcsv($file, ['Total Data', $reportData['total_records']]);
            fputcsv($file, ['Menunggu Verifikasi', $reportData['pending_count']]);
            fputcsv($file, ['Disetujui', $reportData['approved_count']]);
            fputcsv($file, ['Ditolak', $reportData['rejected_count']]);
            fputcsv($file, ['Selesai', $reportData['completed_count']]);
            fputcsv($file, []); // Empty line
            
            // User Performance
            fputcsv($file, ['PERFORMANCE USER']);
            fputcsv($file, ['Nama User', 'Profesi', 'Total', 'Disetujui', 'Menunggu', 'Ditolak', 'Success Rate']);
            
            foreach ($reportData['summary_by_user'] as $user) {
                $successRate = $user['total'] > 0 ? round(($user['approved'] / $user['total']) * 100, 1) : 0;
                fputcsv($file, [
                    $user['user_name'],
                    $user['profession'],
                    $user['total'],
                    $user['approved'],
                    $user['pending'],
                    $user['rejected'],
                    $successRate . '%'
                ]);
            }

            fputcsv($file, []); // Empty line
            
            // Detail Data
            fputcsv($file, ['DETAIL DATA SEMUA USER']);
            fputcsv($file, ['No. Akta', 'Nama Bayi', 'User Input', 'Profesi', 'Tanggal Lahir', 'Status', 'Tanggal Pengajuan']);
            
            foreach ($reportData['certificates'] as $certificate) {
                $user = $certificate->submittedBy->person ?? null;
                fputcsv($file, [
                    $certificate->certificate_number,
                    $certificate->baby->first_name . ' ' . $certificate->baby->last_name,
                    $user ? $user->first_name . ' ' . $user->last_name : 'Unknown',
                    $certificate->submittedBy->profession ?? 'Unknown',
                    $certificate->birth_date ? Carbon::parse($certificate->birth_date)->format('d/m/Y') : '-',
                    strtoupper($certificate->status),
                    $certificate->created_at->format('d/m/Y H:i')
                ]);
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }
}

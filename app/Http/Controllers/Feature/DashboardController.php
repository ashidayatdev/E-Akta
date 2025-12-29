<?php

namespace App\Http\Controllers\Feature;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\BirthCertificate;
use App\Models\User;
use App\Models\Person;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function adminDashboard(){
        // Data Awal dan Akhir Bulan Ini
        $startOfThisMonth = Carbon::now()->startOfMonth();
        $endOfThisMonth = Carbon::now()->endOfMonth();

        // Data Awal dan Akhir Bulan Lalu
        $startOfLastMonth = Carbon::now()->subMonth()->startOfMonth();
        $endOfLastMonth = Carbon::now()->subMonth()->endOfMonth();

        // Total Data Pada Bulan Ini - TAMBAHKAN byRole() untuk user biasa
        $aktaCountOfThisMonth = BirthCertificate::byRole()
            ->whereBetween('created_at', [$startOfThisMonth, $endOfThisMonth])
            ->count();

        // Total Data Pada Bulan Lalu - TAMBAHKAN byRole() untuk user biasa
        $aktaCountOfLastMonth = BirthCertificate::byRole()
            ->whereBetween('created_at', [$startOfLastMonth, $endOfLastMonth])
            ->count();

        // Persentase
        if($aktaCountOfLastMonth > 0){
            $percentage = (($aktaCountOfThisMonth - $aktaCountOfLastMonth) / $aktaCountOfLastMonth) * 100;
        }else{
            $percentage = $aktaCountOfThisMonth > 0 ? 100 : 0;
        }

        // TAMBAHKAN byRole() untuk semua query yang melibatkan BirthCertificate
        $aktaDraft = BirthCertificate::byRole()->where('status', 'DRAFT')->count();
        $aktaRevision = BirthCertificate::byRole()->where('status', 'REVISION')->count();
        $aktaApproved = BirthCertificate::byRole()->where('status', 'APPROVED')->count();
        $userActive = User::where('is_active', true)->where('role', 'user')->count();

        $newSubmission = BirthCertificate::byRole()
            ->with('baby', 'reporter')
            ->where('status', 'DRAFT')
            ->orderBy('created_at', 'desc')
            ->paginate(10)
            ->withQueryString();

        $newRevision = BirthCertificate::byRole()
            ->with('baby', 'reporter')
            ->where('status', 'REVISION')
            ->orderBy('created_at', 'desc')
            ->paginate(10)
            ->withQueryString();

        // Informasi Persetujuan Terbaru - TAMBAHKAN byRole()
        $newApproved = BirthCertificate::byRole()
            ->where('status', 'APPROVED')
            ->latest()
            ->first();
        $usernameApproved = $newApproved?->processedBy->person->first_name ?? '-';
        $approvedAgo = $newApproved?->approved_at?->diffForHumans() ?? '-';

        // Informasi Pengajuan Akta Terbaru - TAMBAHKAN byRole()
        $newSubmitted = BirthCertificate::byRole()
            ->where('status', 'DRAFT')
            ->latest()
            ->first();
        $usernameSubmitted = $newSubmitted?->submittedBy->person->first_name ?? '-';
        $submittedAgo = $newSubmitted?->created_at?->diffForHumans() ?? '-';

        // Bidan baru terdaftar
        $dataNewUser = User::latest()->first() ?? '-';
        $newUser = $dataNewUser->person->first_name ?? '-';
        $registerAgo = $dataNewUser?->created_at?->diffForHumans() ?? '-';

        // Informasi Akta Ditolak - TAMBAHKAN byRole()
        $newRejected = BirthCertificate::byRole()
            ->where('status', 'REJECTED')
            ->latest()
            ->first();
        $rejectedAgo = $newRejected?->updated_at?->diffForHumans() ?? '-';

        // Chart - TAMBAHKAN byRole()
        $last7 = BirthCertificate::byRole()
            ->whereDate('created_at', '>=', Carbon::today()->subDays(6))
            ->selectRaw('DATE(created_at) as date, COUNT(*) as total')
            ->groupByRaw('DATE(created_at)')
            ->orderBy('date', 'ASC')
            ->pluck('total', 'date');

        $last30 = BirthCertificate::byRole()
            ->whereDate('created_at', '>=', Carbon::today()->subDays(29))
            ->selectRaw('DATE(created_at) as date, COUNT(*) as total')
            ->groupByRaw('DATE(created_at)')
            ->orderBy('date', 'ASC')
            ->pluck('total', 'date');

        $countChart = $last30->count();

        return view('admins.dashboard.index', [
            'newSubmission' => $newSubmission,
            'aktaCountOfThisMonth' => $aktaCountOfThisMonth ?? 0,
            'percentage' => $percentage,
            'aktaDraft' => $aktaDraft ?? 0,
            'aktaRevision' => $aktaRevision ?? 0,
            'newRevision' => $newRevision,
            'aktaApproved' => $aktaApproved ?? 0,
            'userActive' => $userActive ?? 0,
            'newApproved' => $newApproved,
            'usernameApproved' => $usernameApproved,
            'approvedAgo' => $approvedAgo,
            'newSubmitted' => $newSubmitted,
            'usernameSubmitted' => $usernameSubmitted,
            'submittedAgo' => $submittedAgo,
            'newUser' => $newUser,
            'registerAgo' => $registerAgo,
            'newRejected' => $newRejected,
            'rejectedAgo' => $rejectedAgo,
            'labels7' => $last7->keys(),
            'data7' => $last7->values(),
            'labels30' => $last30->keys(),
            'data30' => $last30->values(),
            'countChart' => $countChart,
        ]);
    }

    public function userDashboard()
    {
        $user = auth()->user();
        
        $stats = $this->getDashboardStats($user);
        $recentActivities = $this->getRecentActivities($user);
        
        return view('users.dashboard.index', [
            'stats' => $stats, 
            'recentActivities' => $recentActivities, 
            'user' => $user,
        ]);
    }

    private function getDashboardStats($user)
    {
        $currentMonth = now()->month;
        $currentYear = now()->year;
        
        // Total semua pengajuan akta - GUNAKAN byRole() untuk konsistensi
        $totalSubmissions = BirthCertificate::byRole()
            ->count();

        // Pengajuan bulan ini - GUNAKAN byRole()
        $monthlySubmissions = BirthCertificate::byRole()
            ->whereMonth('created_at', $currentMonth)
            ->whereYear('created_at', $currentYear)
            ->count();

        // Menunggu verifikasi (status: pending, review, dll) - GUNAKAN byRole()
        $pendingVerification = BirthCertificate::byRole()
            ->whereIn('status', ['pending', 'under_review', 'draft', 'PERMOHONAN', 'REVISI'])
            ->count();

        // Disetujui (status: approved, completed) - GUNAKAN byRole()
        $approved = BirthCertificate::byRole()
            ->whereIn('status', ['approved', 'completed', 'issued', 'DISETUJUI', 'SELESAI'])
            ->count();

        // Ditolak (status: rejected) - GUNAKAN byRole()
        $rejected = BirthCertificate::byRole()
            ->whereIn('status', ['rejected', 'DITOLAK'])
            ->count();

        // Hitung success rate
        $successRate = $totalSubmissions > 0 ? round(($approved / $totalSubmissions) * 100) : 0;

        return [
            'total_submissions' => $totalSubmissions,
            'monthly_submissions' => $monthlySubmissions,
            'pending_verification' => $pendingVerification,
            'approved' => $approved,
            'rejected' => $rejected,
            'success_rate' => $successRate,
        ];
    }

    private function getRecentActivities($user)
    {
        // GUNAKAN byRole() untuk konsistensi
        return BirthCertificate::byRole()
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get()
            ->map(function ($certificate) {
                return [
                    'type' => $this->getActivityType($certificate->status),
                    'message' => $this->getActivityMessage($certificate),
                    'time' => $certificate->created_at->diffForHumans(),
                    'certificate_number' => $certificate->certificate_number ?? 'N/A',
                    'baby_name' => $certificate->baby?->first_name . ' ' . $certificate->baby?->last_name ?? 'N/A',
                    'status' => $certificate->status,
                    'icon' => $this->getActivityIcon($certificate->status),
                    'color' => $this->getActivityColor($certificate->status),
                ];
            });
    }

    private function getActivityType($status)
    {
        $status = strtoupper($status);
        return match($status) {
            'DISETUJUI', 'SELESAI' => 'approved',
            'PERMOHONAN', 'REVISI' => 'submission',
            'DITOLAK' => 'rejected',
            'DRAFT' => 'draft',
            default => 'submission'
        };
    }

    private function getActivityMessage($certificate)
    {
        $babyName = $certificate->baby?->first_name . ' ' . $certificate->baby?->last_name ?? 'Bayi';
        $certNumber = $certificate->certificate_number ?? 'N/A';
        $status = strtoupper($certificate->status);
        
        return match($status) {
            'DISETUJUI', 'SELESAI' => "Akta {$certNumber} disetujui",
            'PERMOHONAN', 'REVISI' => "Pengajuan baru dibuat - {$certNumber}",
            'DITOLAK' => "Akta {$certNumber} ditolak",
            'DRAFT' => "Draft akta {$certNumber} disimpan",
            default => "Aktivitas pada akta {$certNumber}"
        };
    }

    private function getActivityIcon($status)
    {
        $status = strtoupper($status);
        return match($status) {
            'DISETUJUI', 'SELESAI' => 'check',
            'PERMOHONAN', 'REVISI' => 'plus',
            'DITOLAK' => 'times',
            default => 'file-medical'
        };
    }

    private function getActivityColor($status)
    {
        $status = strtoupper($status);
        return match($status) {
            'DISETUJUI', 'SELESAI' => 'green',
            'PERMOHONAN', 'REVISI' => 'blue',
            'DRAFT' => 'gray',
            'DITOLAK' => 'red',
            default => 'blue'
        };
    }
}

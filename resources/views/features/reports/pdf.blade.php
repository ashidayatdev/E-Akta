<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Laporan Akta Kelahiran</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 12px; }
        .header { text-align: center; margin-bottom: 20px; border-bottom: 2px solid #333; padding-bottom: 10px; }
        .summary { margin-bottom: 20px; }
        .summary-grid { display: grid; grid-template-columns: repeat(5, 1fr); gap: 10px; margin-bottom: 15px; }
        .summary-item { text-align: center; padding: 10px; border: 1px solid #ddd; border-radius: 5px; }
        .table { width: 100%; border-collapse: collapse; margin-bottom: 20px; }
        .table th, .table td { border: 1px solid #ddd; padding: 8px; text-align: left; }
        .table th { background-color: #f8f9fa; font-weight: bold; }
        .footer { margin-top: 30px; text-align: center; font-size: 10px; color: #666; }
        .status-approved { color: #059669; }
        .status-pending { color: #d97706; }
        .status-rejected { color: #dc2626; }
    </style>
</head>
<body>
    <div class="header">
        <h1>LAPORAN DATA AKTA KELAHIRAN</h1>
        <p>Periode: {{ $startDate->format('d F Y') }} - {{ $endDate->format('d F Y') }}</p>
        <p>Dibuat oleh: {{ Auth::user()->person->first_name }} {{ Auth::user()->person->last_name }} | Tanggal: {{ now()->format('d F Y H:i') }}</p>
    </div>

    @if($reportData['certificates']->count() > 0)
    <div class="detail">
        <h2>Detail Data Akta ({{ $reportData['certificates']->count() }} records)</h2>
        <table class="table">
            <thead>
                <tr>
                    <th>No. registrasi</th>
                    <th>Nama Bayi</th>
                    <th>Jenis Kelamin</th>
                    <th>Orang Tua</th>
                    <th>Tanggal Lahir</th>
                    <th>Nama Pengaju</th>
                    <th>Status</th>
                    <th>Tanggal Pengajuan</th>
                </tr>
            </thead>
            <tbody>
                @foreach($reportData['certificates'] as $certificate)
                <tr>
                    <td>{{ $certificate->registration_number }}</td>
                    <td>{{ $certificate->baby->first_name }} {{ $certificate->baby->last_name }}</td>
                    <td>{{ $certificate->baby->gender == 'L' ? 'Laki-laki' : 'Perempuan' }}</td>
                    <td>
                        Ayah: {{ $certificate->father->first_name ?? '-' }}<br>
                        Ibu: {{ $certificate->mother->first_name ?? '-' }}
                    </td>
                    <td>
                        @if($certificate->birth_date)
                            {{ \Carbon\Carbon::parse($certificate->birth_date)->format('d/m/Y') }}
                        @else
                            -
                        @endif
                    </td>
                    <td>
                        {{ $certificate->submittedBy->person->first_name ?? '-' }} {{ $certificate->submittedBy->person->last_name ?? '' }}
                    </td>
                    <td class="status-{{ $certificate->status }}">{{ strtoupper($certificate->status) }}</td>
                    <td>{{ $certificate->created_at->format('d/m/Y H:i') }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    @else
    <p>Tidak ada data ditemukan untuk periode ini.</p>
    @endif

    <div class="footer">
        <p>Dokumen ini dihasilkan secara otomatis oleh Sistem e-Akta Kelahiran Digital</p>
        <p>© {{ date('Y') }} e-Akta Kelahiran Digital</p>
    </div>
</body>
</html>
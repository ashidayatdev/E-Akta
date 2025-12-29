<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithTitle;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use Carbon\Carbon;

class BirthReportExport implements FromCollection, WithHeadings, WithMapping, WithStyles, WithTitle, ShouldAutoSize
{
    protected $reportData;
    protected $startDate;
    protected $endDate;
    protected $user;

    public function __construct($reportData, $startDate, $endDate, $user)
    {
        $this->reportData = $reportData;
        $this->startDate = $startDate;
        $this->endDate = $endDate;
        $this->user = $user;
    }

    public function collection()
    {
        return $this->reportData['certificates'] ?? collect();
    }

    public function headings(): array
    {
        return [
            ['LAPORAN DATA AKTA KELAHIRAN'],
            ['Periode: ' . $this->startDate->format('d F Y') . ' - ' . $this->endDate->format('d F Y')],
            ['Dibuat oleh: ' . $this->user->first_name . ' ' . $this->user->last_name . ' | Tanggal: ' . now()->format('d F Y H:i')],
            [], // Empty row
            [
                'No. Registrasi',
                'Nama Bayi', 
                'Jenis Kelamin',
                'Nama Ayah',
                'Nama Ibu',
                'Tanggal Lahir',
                'Pengaju',
                'Status',
                'Tanggal Pengajuan'
            ]
        ];
    }

    public function map($certificate): array
    {
        return [
            $certificate->registration_number ?? '',
            ($certificate->baby->first_name ?? '') . ' ' . ($certificate->baby->last_name ?? ''),
            ($certificate->baby->gender ?? 'L') == 'L' ? 'Laki-laki' : 'Perempuan',
            $certificate->father->first_name ?? '-',
            $certificate->mother->first_name ?? '-',
            $certificate->birth_date ? Carbon::parse($certificate->birth_date)->format('d/m/Y') : '-',
            ($certificate->submittedBy->person->first_name ?? '-') . ' ' . ($certificate->submittedBy->person->last_name ?? ''),
            strtoupper($certificate->status ?? 'pending'),
            $certificate->created_at ? $certificate->created_at->format('d/m/Y H:i') : '-',
        ];
    }

    public function styles(Worksheet $sheet)
    {
        // Merge cells untuk header
        $sheet->mergeCells('A1:I1');
        $sheet->mergeCells('A2:I2');
        $sheet->mergeCells('A3:I3');
        
        // Header utama
        $sheet->getStyle('A1')->getFont()->setBold(true)->setSize(14);
        $sheet->getStyle('A1')->getAlignment()->setHorizontal('center');
        
        // Periode
        $sheet->getStyle('A2')->getAlignment()->setHorizontal('center');
        
        // Pembuat
        $sheet->getStyle('A3')->getAlignment()->setHorizontal('center');
        
        // Header kolom (baris ke-5)
        $sheet->getStyle('A5:I5')->getFont()->setBold(true);
        $sheet->getStyle('A5:I5')->getFill()
            ->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)
            ->getStartColor()->setARGB('FFE8E8E8');
        
        // Border untuk semua data
        $dataCount = count($this->reportData['certificates'] ?? []);
        $lastRow = $dataCount > 0 ? 5 + $dataCount : 5;
        
        $sheet->getStyle('A5:I' . $lastRow)->getBorders()
            ->getAllBorders()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
        
        // Warna status
        $row = 6; // Mulai dari baris data pertama
        foreach ($this->reportData['certificates'] ?? [] as $certificate) {
            $statusCell = 'H' . $row;
            
            if (($certificate->status ?? '') == 'approved') {
                $sheet->getStyle($statusCell)->getFont()->getColor()->setARGB('FF059669');
            } elseif (($certificate->status ?? '') == 'pending') {
                $sheet->getStyle($statusCell)->getFont()->getColor()->setARGB('FFD97706');
            } elseif (($certificate->status ?? '') == 'rejected') {
                $sheet->getStyle($statusCell)->getFont()->getColor()->setARGB('FFDC2626');
            }
            
            $row++;
        }
        
        // Footer
        $footerRow = $lastRow + 2;
        $sheet->setCellValue('A' . $footerRow, 'Dokumen ini dihasilkan secara otomatis oleh Sistem e-Akta Kelahiran Digital');
        $sheet->mergeCells('A' . $footerRow . ':I' . $footerRow);
        $sheet->getStyle('A' . $footerRow)->getFont()->setItalic(true);
        $sheet->getStyle('A' . $footerRow)->getAlignment()->setHorizontal('center');
        
        $sheet->setCellValue('A' . ($footerRow + 1), '© ' . date('Y') . ' e-Akta Kelahiran Digital');
        $sheet->mergeCells('A' . ($footerRow + 1) . ':I' . ($footerRow + 1));
        $sheet->getStyle('A' . ($footerRow + 1))->getFont()->setItalic(true);
        $sheet->getStyle('A' . ($footerRow + 1))->getAlignment()->setHorizontal('center');
        
        return [];
    }

    public function title(): string
    {
        return 'Laporan Akta';
    }
}
<?php

namespace App\Exports;

use App\Models\Anggota;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithTitle;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class AnggotaExport implements FromCollection, WithHeadings, WithMapping, WithStyles, WithTitle
{
    protected $anggotas;

    public function __construct($anggotas)
    {
        $this->anggotas = $anggotas;
    }

    /**
    * @return \Illuminate\Support\Collection
    */
    public function collection()
    {
        return $this->anggotas;
    }

    /**
    * @return array
    */
    public function headings(): array
    {
        return [
            'No',
            'Nama Lengkap',
            'Username',
            'Email',
            'NIK',
            'Tempat Lahir',
            'Tanggal Lahir',
            'Jenis Kelamin',
            'Alamat',
            'No. HP',
            'Pekerjaan',
            'Tanggal Daftar',
            'Total Simpanan',
            'Total Pinjaman',
            'Status'
        ];
    }

    /**
    * @param mixed $anggota
    * @return array
    */
    public function map($anggota): array
    {
        static $no = 0;
        $no++;
        
        return [
            $no,
            $anggota->user->name,
            $anggota->user->username,
            $anggota->user->email,
            $anggota->nik,
            $anggota->tempat_lahir ?? '-',
            $anggota->tanggal_lahir ? $anggota->tanggal_lahir->format('d/m/Y') : '-',
            $anggota->jenis_kelamin == 'L' ? 'Laki-laki' : ($anggota->jenis_kelamin == 'P' ? 'Perempuan' : '-'),
            $anggota->alamat,
            $anggota->no_hp,
            $anggota->pekerjaan ?? '-',
            $anggota->tanggal_daftar->format('d/m/Y'),
            'Rp ' . number_format($anggota->simpanans()->sum('jumlah'), 0, ',', '.'),
            'Rp ' . number_format($anggota->pinjamans()->sum('jumlah'), 0, ',', '.'),
            $anggota->user->is_active ? 'Aktif' : 'Nonaktif'
        ];
    }

    /**
    * @param Worksheet $sheet
    * @return array
    */
    public function styles(Worksheet $sheet)
    {
        // Style untuk header
        $sheet->getStyle('A1:O1')->applyFromArray([
            'font' => [
                'bold' => true,
                'color' => ['rgb' => 'FFFFFF'],
            ],
            'fill' => [
                'fillType' => \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID,
                'startColor' => ['rgb' => '4e73df'],
            ],
        ]);

        // Auto-size columns
        foreach (range('A', 'O') as $column) {
            $sheet->getColumnDimension($column)->setAutoSize(true);
        }

        // Border untuk semua cell
        $sheet->getStyle('A1:O' . $sheet->getHighestRow())
              ->getBorders()
              ->getAllBorders()
              ->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);

        return [];
    }

    /**
    * @return string
    */
    public function title(): string
    {
        return 'Daftar Anggota';
    }
}
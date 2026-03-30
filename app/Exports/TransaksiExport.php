<?php

namespace App\Exports;

use App\Models\Transaksi;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class TransaksiExport implements FromCollection, WithHeadings, WithMapping
{
    protected $start_date;
    protected $end_date;
    protected $jenis_transaksi;
    protected $anggota_id;

    public function __construct($start_date = null, $end_date = null, $jenis_transaksi = null, $anggota_id = null)
    {
        $this->start_date = $start_date;
        $this->end_date = $end_date;
        $this->jenis_transaksi = $jenis_transaksi;
        $this->anggota_id = $anggota_id;
    }

    public function collection()
    {
        $query = Transaksi::with('anggota.user');

        if ($this->anggota_id) {
            $query->where('anggota_id', $this->anggota_id);
        }

        if ($this->jenis_transaksi) {
            $query->where('jenis_transaksi', $this->jenis_transaksi);
        }

        if ($this->start_date && $this->end_date) {
            $query->whereBetween('tanggal', [$this->start_date, $this->end_date]);
        }

        return $query->orderBy('tanggal', 'asc')->get();
    }

    public function headings(): array
    {
        return [
            'ID Transaksi',
            'Tanggal',
            'NIK Anggota',
            'Nama Anggota',
            'Jenis Transaksi',
            'Jumlah',
            'Keterangan'
        ];
    }

    public function map($transaksi): array
    {
        return [
            $transaksi->id,
            $transaksi->tanggal ? $transaksi->tanggal->format('d/m/Y') : '-',
            $transaksi->anggota->nik ?? '-',
            $transaksi->anggota->user->name ?? '-',
            ucfirst($transaksi->jenis_transaksi),
            $transaksi->jumlah,
            $transaksi->keterangan
        ];
    }
}

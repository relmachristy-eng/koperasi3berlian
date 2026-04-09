<!DOCTYPE html>
<html>
<head>
    <title>Laporan Data Pinjaman Koperasi</title>
    <style>
        body { font-family: sans-serif; font-size: 11px; }
        .header { text-align: center; border-bottom: 2px solid #000; padding-bottom: 10px; margin-bottom: 20px; }
        .header h2 { margin: 0; padding: 0; font-size: 18px; }
        .header p { margin: 5px 0; font-size: 12px; }
        table { width: 100%; border-collapse: collapse; margin-bottom: 20px; }
        table th, table td { border: 1px solid #000; padding: 6px; }
        th { background-color: #f2f2f2; text-align: center; }
        .text-center { text-align: center; }
        .text-right { text-align: right; }
        .footer { margin-top: 40px; text-align: right; }
    </style>
</head>
<body>
    <div class="header">
        <h2>KOPERASI TIGA BERLIAN</h2>
        <p>Laporan Data Pinjaman / Kredit Anggota</p>
        <p>Tanggal Cetak: {{ date('d F Y') }}</p>
    </div>

    <table>
        <thead>
            <tr>
                <th width="3%" class="text-center">No</th>
                <th width="12%">ID Pinjaman</th>
                <th width="15%">Nama Anggota</th>
                <th width="12%">TGL Pengajuan</th>
                <th width="15%" class="text-right">Jumlah / Plafon</th>
                <th width="15%" class="text-right">Sisa Kewajiban</th>
                <th width="8%" class="text-center">Tenor</th>
                <th width="10%" class="text-center">Status</th>
            </tr>
        </thead>
        <tbody>
            @php 
                $totalPlafon = 0; 
                $totalSisa = 0;
            @endphp
            @forelse($pinjamans as $index => $pinjaman)
                @php 
                    $totalPlafon += $pinjaman->jumlah; 
                    $totalSisa += $pinjaman->sisa_pinjaman ?? 0;
                @endphp
                <tr>
                    <td class="text-center">{{ $index + 1 }}</td>
                    <td class="text-center">PNJ-{{ str_pad($pinjaman->id, 5, '0', STR_PAD_LEFT) }}</td>
                    <td>{{ $pinjaman->anggota->user->name ?? '-' }}</td>
                    <td class="text-center">{{ $pinjaman->tanggal_pengajuan ? \Carbon\Carbon::parse($pinjaman->tanggal_pengajuan)->format('d/m/Y') : '-' }}</td>
                    <td class="text-right">{{ number_format($pinjaman->jumlah, 0, ',', '.') }}</td>
                    <td class="text-right">{{ number_format($pinjaman->sisa_pinjaman ?? 0, 0, ',', '.') }}</td>
                    <td class="text-center">{{ $pinjaman->lama_angsuran }} bln</td>
                    <td class="text-center">{{ ucfirst($pinjaman->status) }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="8" class="text-center">Tidak ada data pinjaman</td>
                </tr>
            @endforelse
        </tbody>
        <tfoot>
            <tr>
                <th colspan="4" class="text-right">Total Keseluruhan</th>
                <th class="text-right">{{ number_format($totalPlafon, 0, ',', '.') }}</th>
                <th class="text-right">{{ number_format($totalSisa, 0, ',', '.') }}</th>
                <th colspan="2"></th>
            </tr>
        </tfoot>
    </table>

    <div class="footer">
        <p>Mengetahui,</p>
        <br><br><br>
        <p>_______________________</p>
        <p>Administrator</p>
    </div>
</body>
</html>

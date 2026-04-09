<!DOCTYPE html>
<html>
<head>
    <title>Laporan Data Simpanan Koperasi</title>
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
        <p>Laporan Transaksi Simpanan Anggota</p>
        <p>Tanggal Cetak: {{ date('d F Y') }}</p>
    </div>

    <table>
        <thead>
            <tr>
                <th width="3%" class="text-center">No</th>
                <th width="15%">No. Transaksi</th>
                <th width="20%">Nama Anggota</th>
                <th width="12%">TGL Transaksi</th>
                <th width="15%">Jenis Simpanan</th>
                <th width="20%" class="text-right">Jumlah Saldo (Rp)</th>
                <th width="15%">Ket</th>
            </tr>
        </thead>
        <tbody>
            @php $total = 0; @endphp
            @forelse($simpanans as $index => $simpanan)
                @php $total += $simpanan->jumlah; @endphp
                <tr>
                    <td class="text-center">{{ $index + 1 }}</td>
                    <td class="text-center">SMP-{{ str_pad($simpanan->id, 5, '0', STR_PAD_LEFT) }}</td>
                    <td>{{ $simpanan->anggota->user->name ?? '-' }}</td>
                    <td class="text-center">{{ \Carbon\Carbon::parse($simpanan->tanggal)->format('d/m/Y') }}</td>
                    <td class="text-center">{{ ucfirst($simpanan->jenis_simpanan) }}</td>
                    <td class="text-right">{{ number_format($simpanan->jumlah, 0, ',', '.') }}</td>
                    <td>{{ $simpanan->keterangan }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" class="text-center">Tidak ada data simpanan</td>
                </tr>
            @endforelse
        </tbody>
        <tfoot>
            <tr>
                <th colspan="5" class="text-right">Total Keseluruhan</th>
                <th class="text-right">{{ number_format($total, 0, ',', '.') }}</th>
                <th></th>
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

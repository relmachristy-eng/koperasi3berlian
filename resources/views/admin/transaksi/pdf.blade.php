<!DOCTYPE html>
<html>
<head>
    <title>Laporan Transaksi Koperasi</title>
    <style>
        body { font-family: sans-serif; font-size: 12px; }
        .header { text-align: center; border-bottom: 2px solid #000; padding-bottom: 10px; margin-bottom: 20px; }
        .header h2 { margin: 0; padding: 0; }
        .header p { margin: 5px 0; }
        table { width: 100%; border-collapse: collapse; margin-bottom: 20px; }
        table th, table td { border: 1px solid #000; padding: 5px; }
        th { background-color: #f2f2f2; text-align: left; }
        .text-right { text-align: right; }
        .text-center { text-align: center; }
        .footer { margin-top: 50px; text-align: right; }
    </style>
</head>
<body>
    <div class="header">
        <h2>KOPERASI ITYNNRELL</h2>
        <p>Laporan Data Transaksi Koperasi</p>
        <p>Tanggal Cetak: {{ date('d F Y') }}</p>
    </div>

    <table>
        <thead>
            <tr>
                <th width="5%" class="text-center">No</th>
                <th width="12%">Tanggal</th>
                <th width="15%">NIK</th>
                <th width="20%">Nama Anggota</th>
                <th width="15%">Jenis Transaksi</th>
                <th width="20%" class="text-right">Jumlah (Rp)</th>
                <th width="13%">Ket</th>
            </tr>
        </thead>
        <tbody>
            @php $total = 0; @endphp
            @forelse($transaksis as $index => $transaksi)
                @php $total += $transaksi->jumlah; @endphp
                <tr>
                    <td class="text-center">{{ $index + 1 }}</td>
                    <td>{{ $transaksi->tanggal ? $transaksi->tanggal->format('d/m/Y') : '-' }}</td>
                    <td>{{ $transaksi->anggota->nik ?? '-' }}</td>
                    <td>{{ $transaksi->anggota->user->name ?? '-' }}</td>
                    <td>{{ ucfirst($transaksi->jenis_transaksi) }}</td>
                    <td class="text-right">{{ number_format($transaksi->jumlah, 0, ',', '.') }}</td>
                    <td>{{ $transaksi->keterangan }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" class="text-center">Tidak ada data transaksi</td>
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

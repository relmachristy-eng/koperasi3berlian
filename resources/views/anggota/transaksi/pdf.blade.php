<!DOCTYPE html>
<html>
<head>
    <title>Riwayat Transaksi Anggota</title>
    <style>
        body { font-family: 'Helvetica', 'Arial', sans-serif; font-size: 12px; color: #333; }
        .header { text-align: center; border-bottom: 2px solid #2c3e50; padding-bottom: 15px; margin-bottom: 25px; }
        .header h1 { margin: 0; padding: 0; color: #2c3e50; font-size: 24px;}
        .header p { margin: 5px 0; color: #7f8c8d;}
        
        .member-info { margin-bottom: 20px; }
        .member-info table { width: 50%; border: none; }
        .member-info td { border: none; padding: 3px; }

        .data-table { width: 100%; border-collapse: collapse; margin-bottom: 25px; }
        .data-table th, .data-table td { border: 1px solid #bdc3c7; padding: 8px; }
        .data-table th { background-color: #ecf0f1; text-align: left; font-weight: bold; color: #2c3e50; }
        
        .text-right { text-align: right; }
        .text-center { text-align: center; }
        
        .footer { margin-top: 40px; text-align: right; }
        .signature-line { width: 200px; border-top: 1px solid #333; margin-top: 60px; margin-left: auto; margin-right: 0;}
    </style>
</head>
<body>
    <div class="header">
        <h1>KOPERASI ITYNNRELL</h1>
        <p>Laporan Riwayat Transaksi Anggota</p>
        <p>Dicetak pada: {{ date('d F Y') }}</p>
    </div>

    <div class="member-info">
        <table>
            <tr>
                <td width="100"><strong>Nama Anggota</strong></td>
                <td width="10">:</td>
                <td>{{ $anggota->user->name }}</td>
            </tr>
            <tr>
                <td><strong>NIK</strong></td>
                <td>:</td>
                <td>{{ $anggota->nik }}</td>
            </tr>
        </table>
    </div>

    <table class="data-table">
        <thead>
            <tr>
                <th width="5%" class="text-center">No</th>
                <th width="15%">Tanggal</th>
                <th width="18%">Jenis Transaksi</th>
                <th width="20%" class="text-right">Nominal (Rp)</th>
                <th width="42%">Keterangan</th>
            </tr>
        </thead>
        <tbody>
            @php $total = 0; @endphp
            @forelse($transaksis as $index => $transaksi)
                @php $total += $transaksi->jumlah; @endphp
                <tr>
                    <td class="text-center">{{ $index + 1 }}</td>
                    <td>{{ $transaksi->tanggal ? $transaksi->tanggal->format('d/m/Y') : '-' }}</td>
                    <td>{{ ucfirst($transaksi->jenis_transaksi) }}</td>
                    <td class="text-right">{{ number_format($transaksi->jumlah, 0, ',', '.') }}</td>
                    <td>{{ $transaksi->keterangan }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" class="text-center">Tidak ada data transaksi pada periode ini.</td>
                </tr>
            @endforelse
        </tbody>
        <tfoot>
            <tr>
                <th colspan="3" class="text-right">Total Nominal Keseluruhan</th>
                <th class="text-right">{{ number_format($total, 0, ',', '.') }}</th>
                <th></th>
            </tr>
        </tfoot>
    </table>

    <div class="footer">
        <p>Mengetahui,</p>
        <div class="signature-line"></div>
        <p style="margin-right: 60px;">Administrator</p>
    </div>
</body>
</html>

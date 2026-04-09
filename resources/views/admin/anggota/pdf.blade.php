<!DOCTYPE html>
<html>
<head>
    <title>Laporan Data Anggota Koperasi</title>
    <style>
        body { font-family: sans-serif; font-size: 11px; }
        .header { text-align: center; border-bottom: 2px solid #000; padding-bottom: 10px; margin-bottom: 20px; }
        .header h2 { margin: 0; padding: 0; font-size: 18px; }
        .header p { margin: 5px 0; font-size: 12px; }
        table { width: 100%; border-collapse: collapse; margin-bottom: 20px; }
        table th, table td { border: 1px solid #000; padding: 6px; }
        th { background-color: #f2f2f2; text-align: left; }
        .text-center { text-align: center; }
        .footer { margin-top: 40px; text-align: right; }
    </style>
</head>
<body>
    <div class="header">
        <h2>KOPERASI TIGA BERLIAN</h2>
        <p>Laporan Master Data Anggota Koperasi</p>
        <p>Tanggal Cetak: {{ date('d F Y') }}</p>
    </div>

    <table>
        <thead>
            <tr>
                <th width="3%" class="text-center">No</th>
                <th width="15%">NIK</th>
                <th width="15%">Nama Lengkap</th>
                <th width="12%">Username</th>
                <th width="15%">Email</th>
                <th width="10%" class="text-center">L/P</th>
                <th width="10%">No. HP</th>
                <th width="10%">TGL Daftar</th>
                <th width="10%" class="text-center">Status</th>
            </tr>
        </thead>
        <tbody>
            @forelse($anggotas as $index => $anggota)
                <tr>
                    <td class="text-center">{{ $index + 1 }}</td>
                    <td>{{ $anggota->nik ?? '-' }}</td>
                    <td>{{ $anggota->user->name ?? '-' }}</td>
                    <td>{{ $anggota->user->username ?? '-' }}</td>
                    <td>{{ $anggota->user->email ?? '-' }}</td>
                    <td class="text-center">{{ $anggota->jenis_kelamin ?? '-' }}</td>
                    <td>{{ $anggota->no_hp ?? '-' }}</td>
                    <td>{{ $anggota->tanggal_daftar ? \Carbon\Carbon::parse($anggota->tanggal_daftar)->format('d/m/Y') : '-' }}</td>
                    <td class="text-center">{{ optional($anggota->user)->is_active ? 'Aktif' : 'Non-Aktif' }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="9" class="text-center">Tidak ada data anggota</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div class="footer">
        <p>Mengetahui,</p>
        <br><br><br>
        <p>_______________________</p>
        <p>Administrator</p>
    </div>
</body>
</html>

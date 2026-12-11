<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Data Materi Pembelajaran</title>
    <style>
        body { font-family: Arial, sans-serif; font-size: 12px; color: #222; }
        .header { text-align: center; border-bottom: 3px solid #198754; padding-bottom: 10px; margin-bottom: 18px; }
        .header h2 { margin: 0; color: #198754; text-transform: uppercase; letter-spacing: 1px; }
        .header p { margin: 4px 0 0; font-size: 11px; color: #555; }
        .meta { margin-bottom: 12px; font-size: 11px; }
        table { width: 100%; border-collapse: collapse; margin-top: 8px; }
        th { background-color: #198754; color: #ffffff; padding: 8px; text-align: left; border: 1px solid #146c43; }
        td { padding: 7px 8px; border: 1px solid #ccc; vertical-align: top; }
        tr:nth-child(even) { background-color: #f4f9f6; }
        .badge { background-color: #ffc107; color: #000; padding: 2px 6px; border-radius: 3px; font-weight: bold; font-size: 10px; }
        .footer { margin-top: 25px; text-align: right; font-size: 11px; }
    </style>
</head>
<body>
    <div class="header">
        <h2>SISTEM INFORMASI PENGELOLAAN MATERI PEMBELAJARAN (SIMATERI)</h2>
        <p>Laporan Rekapitulasi Bahan Ajar & Dokumen Materi Digital</p>
    </div>

    <div class="meta">
        <strong>Dicetak oleh:</strong> {{ Auth::user()->name }} ({{ Auth::user()->role }}) &nbsp;|&nbsp;
        <strong>Tanggal Cetak:</strong> {{ date('d-m-Y H:i') }} WIB &nbsp;|&nbsp;
        <strong>Total Data:</strong> {{ $materis->count() }} Materi
    </div>

    <table>
        <thead>
            <tr>
                <th style="width: 4%; text-align: center;">No</th>
                <th style="width: 24%;">Judul Materi</th>
                <th style="width: 22%;">Mata Pelajaran</th>
                <th style="width: 14%;">Kategori</th>
                <th style="width: 22%;">Deskripsi</th>
                <th style="width: 14%;">Pengunggah</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($materis as $index => $item)
                <tr>
                    <td style="text-align: center;">{{ $index + 1 }}</td>
                    <td><strong>{{ $item->judul_materi }}</strong></td>
                    <td>
                        <span class="badge">{{ $item->mataPelajaran->kode_mapel }}</span><br>
                        {{ $item->mataPelajaran->nama_mapel }} ({{ $item->mataPelajaran->kelas }})
                    </td>
                    <td>{{ $item->kategori->nama_kategori }}</td>
                    <td>{{ $item->deskripsi ?? '-' }}</td>
                    <td>{{ $item->user->name }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" style="text-align: center; padding: 15px;">Tidak ada data materi pembelajaran.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div class="footer">
        <p>Mengetahui,<br>Administrator / Guru Pengampu</p>
        <br><br>
        <p><strong><u>{{ Auth::user()->name }}</u></strong></p>
    </div>
</body>
</html>
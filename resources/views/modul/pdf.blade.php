<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Data Modul Laravel</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 12px; color: #2b2a27; }
        h2 { margin-bottom: 12px; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th, td { border: 1px solid #d6d0c4; padding: 8px; text-align: left; vertical-align: top; }
        th { background-color: #f3efe6; }
    </style>
</head>
<body>
    <h2>Rekap Data Modul Praktikum Laravel</h2>
    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Judul</th>
                <th>Kategori</th>
                <th>Nilai</th>
                <th>Catatan</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($records as $index => $item)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ $item->judul }}</td>
                    <td>{{ $item->kategori }}</td>
                    <td>{{ $item->nilai }}</td>
                    <td>{!! strip_tags($item->catatan_wysiwyg, '<p><br><strong><em><ul><ol><li>') !!}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="5">Belum ada data.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</body>
</html>
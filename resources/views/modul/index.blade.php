<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Modul Praktikum Laravel (Pertemuan 9–16)</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.datatables.net/1.13.8/css/dataTables.bootstrap5.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/quill@1.3.7/dist/quill.snow.css" rel="stylesheet">
    <style>
        body {
            background-color: #faf8f5;
            color: #2c2a27;
        }
        .card-clean {
            background: #ffffff;
            border: 1px solid #e7e1d6;
            border-radius: 14px;
            box-shadow: 0 2px 10px rgba(44, 42, 39, 0.03);
        }
        .btn-earth {
            background-color: #6b705c;
            border-color: #6b705c;
            color: #fff;
        }
        .btn-earth:hover {
            background-color: #555948;
            border-color: #555948;
            color: #fff;
        }
        #editor-container {
            height: 150px;
            background: #fff;
        }
    </style>
</head>
<body class="py-4">
<div class="container">
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-2">
        <div>
            <h3 class="mb-1 fw-semibold">Modul Praktikum Laravel</h3>
            <div class="text-muted small">DataTables • WYSIWYG • Grafik • PDF • Excel • API</div>
        </div>
        <div class="d-flex flex-wrap gap-2">
            <a href="{{ route('modul.export.pdf') }}" class="btn btn-outline-secondary btn-sm">Export PDF</a>
            <a href="{{ route('modul.export.excel') }}" class="btn btn-outline-secondary btn-sm">Export Excel</a>
            <a href="{{ url('/api/v1/materi') }}" target="_blank" class="btn btn-outline-secondary btn-sm">Lihat JSON API</a>
        </div>
    </div>

    @if (session('success'))
        <div class="alert alert-success border-0 shadow-sm">{{ session('success') }}</div>
    @endif

    @if ($errors->any())
        <div class="alert alert-danger border-0 shadow-sm">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="row g-4 mb-4">
        <div class="col-lg-7">
            <div class="card-clean p-4 h-100">
                <h5 class="mb-3">Input Data & Catatan WYSIWYG</h5>
                <form id="form-modul" action="{{ route('modul.store') }}" method="POST">
                    @csrf
                    <div class="row g-3 mb-3">
                        <div class="col-md-5">
                            <label class="form-label">Judul</label>
                            <input type="text" name="judul" class="form-control" value="{{ old('judul') }}" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Kategori</label>
                            <input type="text" name="kategori" class="form-control" value="{{ old('kategori', 'Praktikum') }}" required>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">Nilai (0-100)</label>
                            <input type="number" name="nilai" class="form-control" min="0" max="100" value="{{ old('nilai', 85) }}" required>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Catatan (WYSIWYG Editor)</label>
                        <div id="editor-container">{!! old('catatan_wysiwyg') !!}</div>
                        <input type="hidden" name="catatan_wysiwyg" id="catatan_wysiwyg">
                    </div>

                    <button type="submit" class="btn btn-earth">Simpan Data</button>
                </form>

                <hr class="my-4">

                <h6 class="mb-2">Import Data Excel (.xlsx / .csv)</h6>
                <p class="text-muted small mb-2">Gunakan header kolom: <code>judul</code>, <code>kategori</code>, <code>nilai</code>, <code>catatan_wysiwyg</code>.</p>
                <form action="{{ route('modul.import.excel') }}" method="POST" enctype="multipart/form-data" class="d-flex gap-2">
                    @csrf
                    <input type="file" name="file_excel" class="form-control form-control-sm" accept=".xlsx,.xls,.csv" required>
                    <button type="submit" class="btn btn-sm btn-earth">Import</button>
                </form>
            </div>
        </div>

        <div class="col-lg-5">
            <div class="card-clean p-4 h-100">
                <h5 class="mb-3">Grafik Nilai Data</h5>
                <canvas id="grafikNilai" height="240"></canvas>
            </div>
        </div>
    </div>

    <div class="card-clean p-4">
        <h5 class="mb-3">Daftar Data (DataTables)</h5>
        <div class="table-responsive">
            <table id="tabel-modul" class="table table-striped align-middle w-100">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Judul</th>
                        <th>Kategori</th>
                        <th>Nilai</th>
                        <th>Catatan</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($records as $i => $row)
                        <tr>
                            <td>{{ $i + 1 }}</td>
                            <td>{{ $row->judul }}</td>
                            <td>{{ $row->kategori }}</td>
                            <td>{{ $row->nilai }}</td>
                            <td>{!! $row->catatan_wysiwyg !!}</td>
                            <td>
                                <form action="{{ route('modul.destroy', $row) }}" method="POST" onsubmit="return confirm('Hapus data ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.datatables.net/1.13.8/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.8/js/dataTables.bootstrap5.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/quill@1.3.7/dist/quill.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.3/dist/chart.umd.min.js"></script>

<script>
    const quill = new Quill('#editor-container', {
        theme: 'snow'
    });

    const form = document.getElementById('form-modul');
    form.addEventListener('submit', function () {
        document.getElementById('catatan_wysiwyg').value = quill.root.innerHTML;
    });

    $(document).ready(function () {
        $('#tabel-modul').DataTable();
    });

    const ctx = document.getElementById('grafikNilai').getContext('2d');
    new Chart(ctx, {
        type: 'bar',
        data: {
            labels: @json($chartLabels),
            datasets: [{
                label: 'Nilai',
                data: @json($chartValues),
                backgroundColor: '#8d99ae',
                borderRadius: 6
            }]
        },
        options: {
            responsive: true,
            scales: {
                y: { beginAtZero: true, max: 100 }
            }
        }
    });
</script>
</body>
</html>
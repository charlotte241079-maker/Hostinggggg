<?php

namespace Database\Seeders;

use App\Models\MateriRecord;
use Illuminate\Database\Seeder;

class MateriRecordSeeder extends Seeder
{
    public function run(): void
    {
        $samples = [
            [
                'judul'           => 'RESTful API & JSON Endpoint',
                'kategori'        => 'API',
                'nilai'           => 90,
                'catatan_wysiwyg' => '<p>Pengujian endpoint <strong>GET /api/v1/materi</strong> dengan respons JSON standar.</p>',
            ],
            [
                'judul'           => 'Visualisasi Chart.js',
                'kategori'        => 'Grafik',
                'nilai'           => 86,
                'catatan_wysiwyg' => '<p>Menampilkan grafik batang nilai per topik praktikum.</p>',
            ],
            [
                'judul'           => 'Export Laporan DomPDF',
                'kategori'        => 'PDF',
                'nilai'           => 88,
                'catatan_wysiwyg' => '<p>Generate dokumen <em>PDF</em> dari view tabel rekap data.</p>',
            ],
            [
                'judul'           => 'Import & Export Excel',
                'kategori'        => 'Excel',
                'nilai'           => 92,
                'catatan_wysiwyg' => '<p>Menggunakan <strong>Maatwebsite Excel</strong> untuk unduh dan unggah data <code>.xlsx</code>.</p>',
            ],
            [
                'judul'           => 'DataTables & Quill Editor',
                'kategori'        => 'UI/Editor',
                'nilai'           => 85,
                'catatan_wysiwyg' => '<ul><li>Pencarian &amp; sorting otomatis di DataTables</li><li>Input teks kaya format dengan WYSIWYG</li></ul>',
            ],
            [
                'judul'           => 'Git & Deploy Wasmer',
                'kategori'        => 'Deployment',
                'nilai'           => 89,
                'catatan_wysiwyg' => '<p>Sinkronisasi repository GitHub dan pengaturan <em>environment</em> aplikasi.</p>',
            ],
        ];

        foreach ($samples as $item) {
            MateriRecord::firstOrCreate(
                ['judul' => $item['judul']],
                $item
            );
        }
    }
}
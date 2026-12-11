<?php

namespace App\Imports;

use App\Models\MateriRecord;
use Illuminate\Database\Eloquent\Model;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;

class MateriRecordsImport implements ToModel, WithHeadingRow
{
    public function model(array $row): Model|array|null
    {
        if (empty($row['judul'])) {
            return null;
        }

        return new MateriRecord([
            'judul'           => $row['judul'],
            'kategori'        => $row['kategori'] ?? 'Umum',
            'nilai'           => (int) ($row['nilai'] ?? 0),
            'catatan_wysiwyg' => $row['catatan_wysiwyg'] ?? '<p>Diimpor dari Excel</p>',
        ]);
    }
}
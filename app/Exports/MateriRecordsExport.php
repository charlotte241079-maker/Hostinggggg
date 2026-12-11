<?php

namespace App\Exports;

use App\Models\MateriRecord;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class MateriRecordsExport implements FromCollection, WithHeadings
{
    public function collection(): Collection
    {
        return MateriRecord::select('id', 'judul', 'kategori', 'nilai', 'catatan_wysiwyg')->get();
    }

    public function headings(): array
    {
        return [
            'id',
            'judul',
            'kategori',
            'nilai',
            'catatan_wysiwyg',
        ];
    }
}
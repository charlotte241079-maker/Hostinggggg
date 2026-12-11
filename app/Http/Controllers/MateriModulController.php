<?php

namespace App\Http\Controllers;

use App\Exports\MateriRecordsExport;
use App\Imports\MateriRecordsImport;
use App\Models\MateriRecord;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Excel as ExcelFormat;
use Maatwebsite\Excel\Facades\Excel;

class MateriModulController extends Controller
{
    // ... method index, store, destroy, exportPdf tetap sama ...

    public function exportExcel()
    {
        if (class_exists(\ZipArchive::class)) {
            return Excel::download(
                new MateriRecordsExport,
                'data-modul-laravel.xlsx',
                ExcelFormat::XLSX
            );
        }

        return Excel::download(
            new MateriRecordsExport,
            'data-modul-laravel.csv',
            ExcelFormat::CSV
        );
    }

    public function importExcel(Request $request)
    {
        $request->validate([
            'file_excel' => 'required|mimes:xlsx,xls,csv|max:5120',
        ]);

        Excel::import(new MateriRecordsImport, $request->file('file_excel'));

        return redirect()->route('modul.index')->with('success', 'Data Excel berhasil diimpor.');
    }

    public function apiIndex()
    {
        return response()->json([
            'status' => 'success',
            'total'  => MateriRecord::count(),
            'data'   => MateriRecord::orderBy('id')->get(),
        ]);
    }
}
<?php

namespace App\Http\Controllers;

use App\Exports\MateriRecordsExport;
use App\Imports\MateriRecordsImport;
use App\Models\MateriRecord;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;
use Symfony\Component\HttpFoundation\StreamedResponse;

class MateriModulController extends Controller
{
    public function index()
    {
        $records = MateriRecord::latest()->get();

        $chartLabels = $records->pluck('judul')->values();
        $chartValues = $records->pluck('nilai')->values();

        return view('modul.index', compact('records', 'chartLabels', 'chartValues'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'judul'           => 'required|string|max:255',
            'kategori'        => 'required|string|max:100',
            'nilai'           => 'required|integer|min:0|max:100',
            'catatan_wysiwyg' => 'nullable|string',
        ]);

        MateriRecord::create([
            'judul'           => $validated['judul'],
            'kategori'        => $validated['kategori'],
            'nilai'           => $validated['nilai'],
            'catatan_wysiwyg' => $validated['catatan_wysiwyg'] ?? '<p>-</p>',
        ]);

        return redirect()->route('modul.index')->with('success', 'Data berhasil disimpan.');
    }

    public function destroy(MateriRecord $materiRecord)
    {
        $materiRecord->delete();

        return redirect()->route('modul.index')->with('success', 'Data berhasil dihapus.');
    }

    public function exportPdf()
    {
        $records = MateriRecord::orderBy('id')->get();
        $pdf = Pdf::loadView('modul.pdf', compact('records'));

        return $pdf->download('laporan-modul-laravel.pdf');
    }

    public function exportExcel(): StreamedResponse
    {
        $records = MateriRecord::orderBy('id')->get();
        $fileName = 'data-modul-laravel.csv';

        return response()->streamDownload(function () use ($records) {
            $handle = fopen('php://output', 'w');

            fputcsv($handle, [
                'id',
                'judul',
                'kategori',
                'nilai',
                'catatan_wysiwyg',
            ]);

            foreach ($records as $record) {
                fputcsv($handle, [
                    $record->id,
                    $record->judul,
                    $record->kategori,
                    $record->nilai,
                    $record->catatan_wysiwyg,
                ]);
            }

            fclose($handle);
        }, $fileName, [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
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
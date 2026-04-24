<?php

namespace App\Http\Controllers;

use App\Models\Kartu;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;

class KartuPdfController extends Controller
{
    public function download(Request $request)
    {
        $ids = array_filter(array_map('intval', explode(',', $request->query('ids', ''))));

        if (empty($ids)) {
            return back()->with('error', 'ID kartu tidak valid.');
        }

        $kartus = Kartu::with(['siswa', 'desainCard'])
            ->whereIn('id', $ids)
            ->get();

        if ($kartus->isEmpty()) {
            return back()->with('error', 'Tidak ada kartu yang dipilih.');
        }

        $pdf = Pdf::loadView('pdf.kartu', ['kartus' => $kartus])
            ->setPaper([0, 0, 612, 936]) // F4 (215.9mm x 330.2mm)
            ->setOption('dpi', 150)
            ->setOption('isHtml5ParserEnabled', true)
            ->setOption('isRemoteEnabled', true);

        return $pdf->download('kartu-identitas-' . now()->format('YmdHis') . '.pdf');
    }
}

<?php

namespace App\Http\Controllers;

use App\Models\AnalisisCpo;
use App\Models\AnalisisKernel;
use App\Models\KernelLoss;
use App\Models\OilLoss;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class DailyReportController extends Controller
{
    public function print(Request $request): View
    {
        $validated = $request->validate([
            'tanggal' => ['nullable', 'date'],
        ]);
        $date = $validated['tanggal'] ?? now()->toDateString();
        $analyses = collect();

        foreach (AnalisisCpo::whereDate('tanggal', $date)->with(['creator', 'approver'])->get() as $record) {
            $ffa = $record->berat_sampel_g > 0
                ? ($record->vol_titrasi_ml * $record->normalitas * 25.6) / $record->berat_sampel_g
                : null;
            $analyses->push($this->printRow('Analisis CPO', $record, $record->lokasi_tangki, 'FFA', $ffa));
        }
        foreach (AnalisisKernel::whereDate('tanggal', $date)->with(['creator', 'approver'])->get() as $record) {
            $analyses->push($this->printRow('Analisis Kernel', $record, $record->lokasi_silo, 'Moisture', $record->moisture_pct));
        }
        foreach (OilLoss::whereDate('tanggal', $date)->with(['creator', 'approver'])->get() as $record) {
            $odm = $record->berat_sampel_kering_g > 0
                ? (($record->berat_labu_minyak_g - $record->berat_labu_kosong_g) / $record->berat_sampel_kering_g) * 100
                : null;
            $analyses->push($this->printRow('Oil Loss', $record, $record->titik_sampel, 'ODM', $odm));
        }
        foreach (KernelLoss::whereDate('tanggal', $date)->with(['creator', 'approver'])->get() as $record) {
            $analyses->push($this->printRow('Kernel Loss', $record, $record->titik_sampel, 'Losses', $record->losses_pct));
        }

        return view('reports.daily', ['date' => $date, 'analyses' => $analyses]);
    }

    public function exportCsv(Request $request): StreamedResponse
    {
        $validated = $request->validate([
            'tanggal' => ['nullable', 'date'],
        ]);
        $date = $validated['tanggal'] ?? now()->toDateString();

        $rows = [];

        foreach (AnalisisCpo::whereDate('tanggal', $date)->with(['creator', 'approver'])->get() as $record) {
            $ffa = $record->berat_sampel_g > 0
                ? ($record->vol_titrasi_ml * $record->normalitas * 25.6) / $record->berat_sampel_g
                : null;
            $rows[] = $this->row('Analisis CPO', $record->tanggal, $record->jam_sampling, $record->lokasi_tangki, 'FFA', $ffa, $record);
        }

        foreach (AnalisisKernel::whereDate('tanggal', $date)->with(['creator', 'approver'])->get() as $record) {
            $rows[] = $this->row('Analisis Kernel', $record->tanggal, $record->jam_sampling, $record->lokasi_silo, 'Moisture', $record->moisture_pct, $record);
        }

        foreach (OilLoss::whereDate('tanggal', $date)->with(['creator', 'approver'])->get() as $record) {
            $odm = $record->berat_sampel_kering_g > 0
                ? (($record->berat_labu_minyak_g - $record->berat_labu_kosong_g) / $record->berat_sampel_kering_g) * 100
                : null;
            $rows[] = $this->row('Oil Loss', $record->tanggal, null, $record->titik_sampel, 'ODM', $odm, $record);
        }

        foreach (KernelLoss::whereDate('tanggal', $date)->with(['creator', 'approver'])->get() as $record) {
            $rows[] = $this->row('Kernel Loss', $record->tanggal, null, $record->titik_sampel, 'Losses', $record->losses_pct, $record);
        }

        return response()->streamDownload(function () use ($rows) {
            $output = fopen('php://output', 'w');
            fwrite($output, "\xEF\xBB\xBF");
            fputcsv($output, ['Jenis analisis', 'Tanggal', 'Jam', 'Lokasi / titik', 'Parameter', 'Hasil', 'Status', 'Dibuat oleh', 'Disetujui oleh']);

            foreach ($rows as $row) {
                fputcsv($output, $row);
            }

            fclose($output);
        }, 'laporan-laboratorium-'.$date.'.csv', [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }

    private function row(string $type, $date, ?string $time, string $location, string $parameter, $value, $record): array
    {
        return [
            $type,
            $date?->format('Y-m-d'),
            $time,
            $this->spreadsheetSafe($location),
            $parameter,
            $value === null ? '' : number_format((float) $value, 4, '.', ''),
            $record->status,
            $this->spreadsheetSafe($record->creator?->name),
            $this->spreadsheetSafe($record->approver?->name),
        ];
    }

    private function spreadsheetSafe(?string $value): ?string
    {
        return $value !== null && preg_match('/^[\x00-\x20]*[=+\-@]/', $value)
            ? "'".$value
            : $value;
    }

    private function printRow(string $type, $record, string $location, string $parameter, $value): array
    {
        return [
            'type' => $type,
            'date' => $record->tanggal?->format('Y-m-d'),
            'time' => $record->jam_sampling,
            'location' => $location,
            'parameter' => $parameter,
            'value' => $value === null ? '—' : number_format((float) $value, 4).' %',
            'status' => $record->status,
            'creator' => $record->creator?->name,
            'approver' => $record->approver?->name,
        ];
    }
}

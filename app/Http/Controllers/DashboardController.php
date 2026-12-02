<?php

namespace App\Http\Controllers;

use App\Models\AnalisisCpo;
use App\Models\AnalisisKernel;
use App\Models\KernelLoss;
use App\Models\LabTank;
use App\Models\OilLoss;
use App\Models\QualityStandard;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $today = now()->toDateString();
        $recentAnalyses = collect()
            ->concat($this->cpoRows())
            ->concat($this->kernelRows())
            ->concat($this->oilLossRows())
            ->concat($this->kernelLossRows())
            ->sortByDesc(fn (array $row) => $row['_sort'])
            ->take(20)
            ->values()
            ->map(function (array $row) {
                unset($row['_sort']);

                return $row;
            });

        $models = [AnalisisCpo::class, AnalisisKernel::class, OilLoss::class, KernelLoss::class];
        $totalToday = collect($models)->sum(fn (string $model) => $this->analysisQuery($model)->whereDate('tanggal', $today)->count());
        $approvedToday = collect($models)->sum(fn (string $model) => $this->analysisQuery($model)->whereDate('tanggal', $today)->where('status', 'approved')->count());
        $thisWeek = collect($models)->sum(fn (string $model) => $this->analysisQuery($model)->whereDate('tanggal', '>=', now()->startOfWeek()->toDateString())->count());
        $qualityStandards = QualityStandard::query()->where('is_active', true)->pluck('maximum_value', 'parameter');

        $trend = $this->cpoTrend();

        return view('welcome', [
            'kpis' => [
                'total_today' => $totalToday,
                'normal' => $approvedToday,
                'out_of_spec' => $this->outOfSpecCount($today, $qualityStandards->all()),
                'this_week' => $thisWeek,
            ],
            'trendLabels' => $trend['labels'],
            'trendFfa' => $trend['ffa'],
            'trendMoisture' => $trend['moisture'],
            'recentAnalyses' => $recentAnalyses,
            'cpoTanks' => LabTank::query()->where('category', 'cpo')->where('is_active', true)->orderBy('name')->pluck('name')->all(),
            'kernelSilos' => LabTank::query()->where('category', 'kernel')->where('is_active', true)->orderBy('name')->pluck('name')->all(),
            'qualityStandards' => $qualityStandards->all(),
        ]);
    }

    private function cpoRows(): Collection
    {
        return $this->analysisQuery(AnalisisCpo::class)->with('creator')->latest('tanggal')->latest('jam_sampling')->limit(20)->get()
            ->map(function (AnalisisCpo $record) {
                $ffa = $record->berat_sampel_g > 0
                    ? ($record->vol_titrasi_ml * $record->normalitas * 25.6) / $record->berat_sampel_g
                    : null;

                return $this->row($record, 'Analisis CPO', $record->lokasi_tangki, 'FFA', $ffa);
            });
    }

    private function kernelRows(): Collection
    {
        return $this->analysisQuery(AnalisisKernel::class)->latest('tanggal')->latest('jam_sampling')->limit(20)->get()
            ->map(fn (AnalisisKernel $record) => $this->row($record, 'Analisis Kernel', $record->lokasi_silo, 'Moisture', $record->moisture_pct));
    }

    private function oilLossRows(): Collection
    {
        return $this->analysisQuery(OilLoss::class)->latest('tanggal')->limit(20)->get()
            ->map(function (OilLoss $record) {
                $odm = $record->berat_sampel_kering_g > 0
                    ? (($record->berat_labu_minyak_g - $record->berat_labu_kosong_g) / $record->berat_sampel_kering_g) * 100
                    : null;

                return $this->row($record, 'Oil Loss', $record->titik_sampel, 'ODM', $odm);
            });
    }

    private function kernelLossRows(): Collection
    {
        return $this->analysisQuery(KernelLoss::class)->latest('tanggal')->limit(20)->get()
            ->map(fn (KernelLoss $record) => $this->row($record, 'Kernel Loss', $record->titik_sampel, 'Losses', $record->losses_pct));
    }

    private function row($record, string $kind, string $location, string $parameter, $value): array
    {
        return [
            'id' => $record->id,
            'tanggal' => $record->tanggal?->format('Y-m-d'),
            'jam_sampling' => $record->jam_sampling ?? null,
            'jenis_analisis' => $kind,
            'lokasi_tangki' => $location,
            'parameter_utama' => $parameter,
            'hasil' => $value === null ? '—' : number_format((float) $value, 3).' %',
            'status' => $record->status,
            'edit_route' => $this->editRoute($record),
            'approve_route' => $this->approveRoute($record),
            'record' => $record,
            '_sort' => ($record->tanggal?->format('Y-m-d') ?? '').' '.($record->jam_sampling ?? '00:00'),
        ];
    }

    private function editRoute($record): string
    {
        return match (true) {
            $record instanceof AnalisisCpo => 'analisis-cpo.edit',
            $record instanceof AnalisisKernel => 'analisis-kernel.edit',
            $record instanceof OilLoss => 'oil-losses.edit',
            default => 'kernel-losses.edit',
        };
    }

    private function approveRoute($record): string
    {
        return match (true) {
            $record instanceof AnalisisCpo => 'analisis-cpo.approve',
            $record instanceof AnalisisKernel => 'analisis-kernel.approve',
            $record instanceof OilLoss => 'oil-losses.approve',
            default => 'kernel-losses.approve',
        };
    }

    private function cpoTrend(): array
    {
        $days = collect(range(6, 0))->map(fn (int $offset) => now()->subDays($offset)->toDateString());
        $records = $this->analysisQuery(AnalisisCpo::class)
            ->whereDate('tanggal', '>=', $days->first())
            ->get(['tanggal', 'vol_titrasi_ml', 'normalitas', 'berat_sampel_g', 'berat_cawan_basah_g', 'berat_cawan_kering_g'])
            ->groupBy(fn (AnalisisCpo $record) => $record->tanggal->toDateString());

        return [
            'labels' => $days->map(fn (string $day) => Carbon::parse($day)->format('d/m'))->all(),
            'ffa' => $days->map(function (string $day) use ($records) {
                $values = $records->get($day, collect())->map(fn (AnalisisCpo $record) => $record->berat_sampel_g > 0
                    ? ($record->vol_titrasi_ml * $record->normalitas * 25.6) / $record->berat_sampel_g
                    : null)->filter(fn ($value) => $value !== null);

                return $values->isEmpty() ? null : round($values->avg(), 3);
            })->all(),
            'moisture' => $days->map(function (string $day) use ($records) {
                $values = $records->get($day, collect())->map(fn (AnalisisCpo $record) => $record->berat_sampel_g > 0
                    ? (($record->berat_cawan_basah_g - $record->berat_cawan_kering_g) / $record->berat_sampel_g) * 100
                    : null)->filter(fn ($value) => $value !== null);

                return $values->isEmpty() ? null : round($values->avg(), 3);
            })->all(),
        ];
    }

    private function analysisQuery(string $model): Builder
    {
        $query = $model::query();

        if (auth()->user()->hasRole(\App\Models\User::ROLE_ANALIS_LAB)) {
            $query->where('created_by', auth()->id());
        }

        return $query;
    }

    private function outOfSpecCount(string $date, array $standards): int
    {
        $cpoOutOfSpec = $this->analysisQuery(AnalisisCpo::class)
            ->whereDate('tanggal', $date)
            ->get()
            ->filter(function (AnalisisCpo $record) use ($standards) {
                if ($record->berat_sampel_g <= 0) {
                    return false;
                }

                $ffa = ($record->vol_titrasi_ml * $record->normalitas * 25.6) / $record->berat_sampel_g;
                $moisture = (($record->berat_cawan_basah_g - $record->berat_cawan_kering_g) / $record->berat_sampel_g) * 100;
                $dirt = (($record->berat_kertas_akhir_g - $record->berat_kertas_awal_g) / $record->berat_sampel_g) * 100;

                return $ffa > (float) ($standards['FFA'] ?? 4.5)
                    || $moisture > (float) ($standards['Moisture CPO'] ?? 0.15)
                    || $dirt > (float) ($standards['Dirt CPO'] ?? 0.015);
            })
            ->count();

        $oilOutOfSpec = $this->analysisQuery(OilLoss::class)
            ->whereDate('tanggal', $date)
            ->get()
            ->filter(function (OilLoss $record) use ($standards) {
                if ($record->berat_sampel_kering_g <= 0) {
                    return false;
                }

                $odm = (($record->berat_labu_minyak_g - $record->berat_labu_kosong_g) / $record->berat_sampel_kering_g) * 100;
                $owm = $odm * ((100 - $record->moisture_pct) / 100);

                return ($record->titik_sampel === 'Press Cake / Fibre' && $odm > (float) ($standards['ODM Press Fibre'] ?? 4.5))
                    || ($record->titik_sampel === 'Sludge Centrifuge' && $owm > (float) ($standards['OWM Sludge'] ?? 0.8));
            })
            ->count();

        return $cpoOutOfSpec + $oilOutOfSpec;
    }
}

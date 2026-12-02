<?php

namespace App\Providers;

use App\Models\AnalisisCpo;
use App\Models\AnalisisKernel;
use App\Models\KernelLoss;
use App\Models\OilLoss;
use App\Policies\LaboratoryAnalysisPolicy;
use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;

class AuthServiceProvider extends ServiceProvider
{
    /**
     * The model to policy mappings for the application.
     *
     * @var array<class-string, class-string>
     */
    protected $policies = [
        AnalisisCpo::class => LaboratoryAnalysisPolicy::class,
        AnalisisKernel::class => LaboratoryAnalysisPolicy::class,
        OilLoss::class => LaboratoryAnalysisPolicy::class,
        KernelLoss::class => LaboratoryAnalysisPolicy::class,
    ];

    /**
     * Register any authentication / authorization services.
     */
    public function boot(): void
    {
        $this->registerPolicies();
    }
}

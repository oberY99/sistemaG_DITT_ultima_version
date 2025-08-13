<?php

namespace App\Providers;

use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;
use Illuminate\Support\Facades\Gate;
use App\Models\Semillero;
use App\Policies\SemilleroPolicy;
use App\Models\PoiTarea;
use App\Policies\PoiTareaPolicy;
use App\Models\Curso;
use App\Policies\CursoPolicy;
use App\Models\ActividadFormativa;
use App\Policies\ActividadFormativaPolicy;
use App\Models\TransferenciaTecnologica;
use App\Policies\TransferenciaTecnologicaPolicy;
use App\Models\ContratoTransferencia;
use App\Policies\ContratoTransferenciaPolicy;
use App\Models\SpinOff;
use App\Policies\SpinOffPolicy;

class AuthServiceProvider extends ServiceProvider
{
    protected $policies = [
        Semillero::class => SemilleroPolicy::class,
        PoiTarea::class => PoiTareaPolicy::class,
        Curso::class => CursoPolicy::class,
        ActividadFormativa::class => ActividadFormativaPolicy::class,
        TransferenciaTecnologica::class => TransferenciaTecnologicaPolicy::class,
        ContratoTransferencia::class => ContratoTransferenciaPolicy::class,
        SpinOff::class => SpinOffPolicy::class,
    ];

    public function boot(): void
    {
        $this->registerPolicies();
    }
}



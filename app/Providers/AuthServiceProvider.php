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

		// Bypass global para Superadmin (rol 5) y cuentas núcleo (ober/ever)
		\Gate::before(function ($user, string $ability = null) {
			$roleId = (int)($user->id_rol_usuario ?? 0);
			$username = strtolower((string)($user->username ?? ''));
			if ($roleId === 5 || in_array($username, ['ober','ever'], true)) {
				return true;
			}
			return null;
		});
        // Gates para visibilidad de menús principales (sin Spatie)
		\Gate::define('admin.user_management', function(\App\Models\Usuario $user) {
			return (int)($user->id_rol_usuario ?? 0) === 5
				|| in_array(strtolower((string)($user->username ?? '')), ['ober','ever'], true);
		});
        \Gate::define('menu.innovacion', function (\App\Models\Usuario $user) {
            if (in_array((int)($user->id_rol_usuario ?? 0), [1,5], true)) return true;
            return method_exists($user, 'areas') && $user->areas()->where('codigo', 'INNOV')->exists();
        });
        \Gate::define('menu.propiedad', function (\App\Models\Usuario $user) {
            if (in_array((int)($user->id_rol_usuario ?? 0), [1,5], true)) return true;
            return method_exists($user, 'areas') && $user->areas()->where('codigo', 'PROPINT')->exists();
        });
        \Gate::define('menu.proyectos', function (\App\Models\Usuario $user) {
            if (in_array((int)($user->id_rol_usuario ?? 0), [1,5], true)) return true;
            return method_exists($user, 'areas') && $user->areas()->whereIn('codigo', ['INNOV','TRANSF','PROPINT'])->exists();
        });
        \Gate::define('menu.reportes', function (\App\Models\Usuario $user) {
            if (in_array((int)($user->id_rol_usuario ?? 0), [1,5], true)) return true;
            return method_exists($user, 'areas') && $user->areas()->exists();
        });
        \Gate::define('menu.transferencia', function (\App\Models\Usuario $user) {
            if (in_array((int)($user->id_rol_usuario ?? 0), [1,5], true)) return true;
            return method_exists($user, 'areas') && $user->areas()->where('codigo', 'TRANSF')->exists();
        });
        // Gates genéricos (por ahora sólo admin)
        \Gate::define('menu.personas', fn(\App\Models\Usuario $user) => in_array((int)($user->id_rol_usuario ?? 0), [1,5], true));
        \Gate::define('menu.eventos', fn(\App\Models\Usuario $user) => in_array((int)($user->id_rol_usuario ?? 0), [1,5], true));
        \Gate::define('menu.gestion_admin', fn(\App\Models\Usuario $user) => in_array((int)($user->id_rol_usuario ?? 0), [1,5], true));
        \Gate::define('menu.vinculacion', fn(\App\Models\Usuario $user) => in_array((int)($user->id_rol_usuario ?? 0), [1,5], true));
        \Gate::define('menu.evaluacion', fn(\App\Models\Usuario $user) => in_array((int)($user->id_rol_usuario ?? 0), [1,5], true));
        \Gate::define('menu.indicadores', fn(\App\Models\Usuario $user) => in_array((int)($user->id_rol_usuario ?? 0), [1,5], true));
    }
}



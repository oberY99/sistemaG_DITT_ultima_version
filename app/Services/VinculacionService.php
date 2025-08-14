<?php

namespace App\Services;

use App\Models\Proyecto;
use App\Models\Vinculacion;
use Illuminate\Support\Facades\DB;

class VinculacionService
{
    /**
     * Sincroniza una vinculación completa (OER->AER, ODS e instituciones opcionales) para un proyecto.
     *
     * Estructuras esperadas:
     * - $oerAerList: [ [ 'id_oer' => int, 'aers' => [ ['id_aer'=>int], ... ] ], ... ]
     * - $odsIds: [int, int, ...]
     * - $instituciones: [ [ 'tipo'=>..., 'nombre_institucion'=>..., 'nombre_representante'=>..., 'dni_representante'=>..., 'cargo_representante'=>..., 'correo_representante'=>... ], ... ] (opcional)
     */
    public function sync(int $proyectoId, array $oerAerList, array $odsIds, ?array $instituciones = null): Vinculacion
    {
        return DB::transaction(function () use ($proyectoId, $oerAerList, $odsIds, $instituciones) {
            $proyecto = Proyecto::findOrFail($proyectoId);
            $vinculacion = Vinculacion::firstOrCreate(['id_proyecto' => $proyecto->id_proyecto]);

            // Preparar colecciones
            $selectedOerIds = collect($oerAerList)->pluck('id_oer')->map(fn($id)=>(int)$id)->unique()->values();
            $selectedOerToAer = collect($oerAerList)
                ->keyBy('id_oer')
                ->map(function($vt){
                    return collect($vt['aers'] ?? [])
                        ->pluck('id_aer')
                        ->map(fn($id)=>(int)$id)
                        ->unique()->values();
                });

            // OER: eliminar los que ya no están
            $vinculacion->vinculacionOer()
                ->whereNotIn('id_oer', $selectedOerIds)
                ->each(function($o){ $o->vinculacionOerAer()->delete(); $o->delete(); });

            // OER: sincronizar por cada OER
            foreach ($selectedOerIds as $idOer) {
                $vOer = $vinculacion->vinculacionOer()->firstOrCreate(['id_oer' => (int)$idOer]);
                $selectedAerIds = $selectedOerToAer->get($idOer, collect());
                $vOer->vinculacionOerAer()->whereNotIn('id_aer', $selectedAerIds->all())->delete();
                foreach ($selectedAerIds as $idAer) {
                    $vOer->vinculacionOerAer()->firstOrCreate(['id_aer' => (int)$idAer]);
                }
            }

            // ODS: sincronizar
            $ods = collect($odsIds)->map(fn($id)=>(int)$id)->unique()->values();
            $vinculacion->vinculacionOds()->whereNotIn('id_ods', $ods->all())->delete();
            foreach ($ods as $idOds) {
                $vinculacion->vinculacionOds()->firstOrCreate(['id_ods' => (int)$idOds]);
            }

            // Instituciones (si se envían): reemplazo completo
            if (is_array($instituciones)) {
                $vinculacion->institucionesColaboradoras()->delete();
                foreach ($instituciones as $inst) {
                    if (empty($inst)) { continue; }
                    $vinculacion->institucionesColaboradoras()->create([
                        'tipo' => $inst['tipo'] ?? null,
                        'nombre_institucion' => $inst['nombre_institucion'] ?? null,
                        'nombre_representante' => $inst['nombre_representante'] ?? null,
                        'dni_representante' => $inst['dni_representante'] ?? null,
                        'cargo_representante' => $inst['cargo_representante'] ?? null,
                        'correo_representante' => $inst['correo_representante'] ?? null,
                    ]);
                }
            }

            return $vinculacion->refresh();
        });
    }
}



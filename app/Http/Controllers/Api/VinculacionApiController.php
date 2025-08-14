<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Http\Requests\Vinculacion\SyncVinculacionRequest;
use App\Services\VinculacionService;

class VinculacionApiController extends Controller
{
    public function aersPorOer(int $oerId)
    {
        $schema = DB::getSchemaBuilder();
        $id = (int) $oerId;
        $rows = collect();

        // 1) Pivot aer_oer si existe
        if ($schema->hasTable('aer_oer')) {
            $rows = DB::table('aer_oer as ao')
                ->join('aer as a', 'a.id_aer', '=', 'ao.id_aer')
                ->where('ao.id_oer', $id)
                ->orderBy('a.nombre')
                ->get(['a.id_aer','a.codigo','a.nombre','a.descripcion']);
        }

        // 2) Columna directa aer.oer_id
        if ($rows->isEmpty() && $schema->hasColumn('aer', 'oer_id')) {
            $rows = DB::table('aer')
                ->where('oer_id', $id)
                ->orderBy('nombre')
                ->get(['id_aer','codigo','nombre','descripcion']);
        }

        // 3) Por prefijo de código (AER.xx.*)
        if ($rows->isEmpty() && $schema->hasColumn('aer','codigo')) {
            $oerCode = DB::table('oer')->where('id_oer', $id)->value('codigo');
            if (!empty($oerCode)) {
                $like = preg_replace('/^OER\./', 'AER.', (string)$oerCode) . '%';
                $rows = DB::table('aer')
                    ->where('codigo', 'like', $like)
                    ->orderBy('nombre')
                    ->get(['id_aer','codigo','nombre','descripcion']);
            }
        }

        $data = $rows->map(function($r){
            $label = trim(($r->codigo ?? '') . ' ' . ($r->nombre ?? $r->descripcion ?? ''));
            return ['id_aer' => (int)($r->id_aer ?? 0), 'label' => $label];
        })->values()->toArray();

        return response()->json($data);
    }

    public function showProyectoVinculacion(int $proyectoId)
    {
        $v = DB::table('vinculacion')->where('id_proyecto', $proyectoId)->first();
        if (!$v) return response()->json(['oers'=>[], 'ods'=>[], 'instituciones'=>[]]);

        $oers = DB::table('vinculacion_oer as vo')
            ->leftJoin('oer as o', 'o.id_oer', '=', 'vo.id_oer')
            ->where('vo.id_vinculacion', $v->id_vinculacion)
            ->get(['vo.id_vinculacion_oer','vo.id_oer','o.codigo as oer_codigo','o.nombre as oer_nombre']);

        $oerList = $oers->map(function($row){
            $aers = DB::table('vinculacion_oer_aer as voa')
                ->leftJoin('aer as a', 'a.id_aer', '=', 'voa.id_aer')
                ->where('voa.id_vinculacion_oer', $row->id_vinculacion_oer)
                ->get(['voa.id_aer','a.codigo as aer_codigo','a.nombre as aer_nombre']);
            return [
                'id_oer' => (int)$row->id_oer,
                'oer_label' => trim(($row->oer_codigo ?? '').' '.($row->oer_nombre ?? '')),
                'aers' => $aers->map(fn($a)=>[ 'id_aer'=>(int)$a->id_aer, 'label'=>trim(($a->aer_codigo ?? '').' '.($a->aer_nombre ?? '')) ])->values()->toArray(),
            ];
        })->values()->toArray();

        $ods = DB::table('vinculacion_ods as vo')
            ->where('vo.id_vinculacion', $v->id_vinculacion)
            ->pluck('id_ods')->map(fn($id)=>(int)$id)->values()->toArray();

        $inst = DB::table('institucion_colaboradora')
            ->where('id_vinculacion', $v->id_vinculacion)
            ->get(['tipo','nombre_institucion','nombre_representante','dni_representante','cargo_representante','correo_representante'])
            ->map(fn($i)=>(array)$i)->values()->toArray();

        return response()->json(['oers'=>$oerList,'ods'=>$ods,'instituciones'=>$inst]);
    }

    public function syncProyectoVinculacion(SyncVinculacionRequest $request, VinculacionService $service, int $proyectoId)
    {
        $payload = $request->validated();
        $oerAer = collect($payload['oers'])->map(function($o){
            return [ 'id_oer' => (int)$o['id_oer'], 'aers' => collect($o['aers'] ?? [])->map(fn($id)=>['id_aer'=>(int)$id])->values()->toArray() ];
        })->values()->toArray();
        $ods = collect($payload['ods'] ?? [])->map(fn($id)=>(int)$id)->values()->toArray();
        $inst = $payload['instituciones'] ?? null;
        $service->sync($proyectoId, $oerAer, $ods, $inst);
        return response()->json(['success'=>true]);
    }
}



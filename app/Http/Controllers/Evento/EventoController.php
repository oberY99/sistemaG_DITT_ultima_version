<?php

namespace App\Http\Controllers\Evento;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Evento;
use App\Models\TipoEvento;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Storage;

class EventoController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $eventos = Evento::with(['tipoEvento', 'responsable'])
                      ->orderBy('fecha_inicio', 'desc')
                      ->paginate(10);
                      
        return view('eventos.index', compact('eventos'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $tiposEvento = TipoEvento::activos()->get();
        return view('eventos.crear', compact('tiposEvento'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'codigo' => 'required|unique:evento,codigo|max:20',
            'nombre' => 'required|max:255',
            'descripcion' => 'required',
            'fecha_inicio' => 'required|date',
            'fecha_fin' => 'required|date|after_or_equal:fecha_inicio',
            'ubicacion' => 'required|max:255',
            'cupo_max' => 'required|integer|min:1',
            'id_tipo_evento' => 'required|exists:tipo_evento,id_tipo_evento',
            'id_responsable' => 'required|exists:persona,id_persona',
            'imagen' => 'nullable|image|max:2048',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        $evento = new Evento($request->all());
        $evento->inscritos_actual = 0;
        $evento->estado = 1; // Activo por defecto
        
        // Manejo de la imagen si existe
        if ($request->hasFile('imagen') && $request->file('imagen')->isValid()) {
            $path = $request->file('imagen')->store('eventos', 'public');
            $evento->url_imagen = $path;
        }
        
        $evento->save();
        
        return redirect()->route('eventos.index')
            ->with('success', 'Evento creado correctamente');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $evento = Evento::with(['tipoEvento', 'responsable', 'proyectosEvento', 'inscripciones'])
                    ->findOrFail($id);
                    
        return view('eventos.ver', compact('evento'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $evento = Evento::findOrFail($id);
        $tiposEvento = TipoEvento::activos()->get();
        
        return view('eventos.editar', compact('evento', 'tiposEvento'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $evento = Evento::findOrFail($id);
        
        $validator = Validator::make($request->all(), [
            'codigo' => 'required|max:20|unique:evento,codigo,'.$id.',id_evento',
            'nombre' => 'required|max:255',
            'descripcion' => 'required',
            'fecha_inicio' => 'required|date',
            'fecha_fin' => 'required|date|after_or_equal:fecha_inicio',
            'ubicacion' => 'required|max:255',
            'cupo_max' => 'required|integer|min:'.$evento->inscritos_actual,
            'id_tipo_evento' => 'required|exists:tipo_evento,id_tipo_evento',
            'id_responsable' => 'required|exists:persona,id_persona',
            'imagen' => 'nullable|image|max:2048',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        $evento->fill($request->except(['imagen']));
        
        // Manejo de la imagen si existe
        if ($request->hasFile('imagen') && $request->file('imagen')->isValid()) {
            // Eliminar imagen anterior si existe
            if ($evento->url_imagen && Storage::disk('public')->exists($evento->url_imagen)) {
                Storage::disk('public')->delete($evento->url_imagen);
            }
            
            $path = $request->file('imagen')->store('eventos', 'public');
            $evento->url_imagen = $path;
        }
        
        $evento->save();
        
        return redirect()->route('eventos.show', $evento->id_evento)
            ->with('success', 'Evento actualizado correctamente');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $evento = Evento::findOrFail($id);
        
        // Verificar si tiene inscripciones activas
        if ($evento->inscripciones()->activas()->count() > 0) {
            return redirect()->back()
                ->with('error', 'No se puede eliminar un evento con inscripciones activas');
        }
        
        // Verificar si tiene proyectos asignados
        if ($evento->proyectosEvento()->count() > 0) {
            return redirect()->back()
                ->with('error', 'No se puede eliminar un evento con proyectos asignados');
        }
        
        // Eliminar imagen si existe
        if ($evento->url_imagen && Storage::disk('public')->exists($evento->url_imagen)) {
            Storage::disk('public')->delete($evento->url_imagen);
        }
        
        $evento->delete();
        
        return redirect()->route('eventos.index')
            ->with('success', 'Evento eliminado correctamente');
    }


}

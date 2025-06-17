<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Persona;
use App\Models\Estudiante;
use App\Models\DocenteEscuela;

class PersonaController extends Controller
{
    /**
     * Búsqueda AJAX de persona por DNI
     */
    public function buscarPorDni(Request $request)
    {
        $dni = $request->query('dni');
        if (!$dni || strlen($dni) !== 8) {
            return response()->json(['success' => false, 'message' => 'DNI inválido'], 400);
        }
        $persona = \App\Models\Persona::where('nro_doc', $dni)->first();
        if ($persona) {
            return response()->json([
                'success' => true,
                'id_persona' => $persona->id_persona,
                'nombre' => $persona->nombres,
                'apellidos' => $persona->apellidos ?? '',
                'nombre_completo' => trim($persona->nombres . ' ' . ($persona->apellidos ?? '')),
            ]);
        } else {
            return response()->json(['success' => false, 'message' => 'No se encontró persona con ese DNI'], 404);
        }
    }

    /**
     * Registro rápido de persona (modal)
     * Espera: id_tipo_doc_person, nro_doc, nombres, id_genero, id_tipo_persona, correo, telefono
     * Devuelve JSON con success y datos de la persona
     */
    public function registroRapido(Request $request)
    {
        try {
            // Validación de campos recibidos
            $data = $request->validate([
            'id_tipo_doc_person' => 'required|exists:tipo_doc_person,id_tipo_doc_person',
            'nro_doc'            => 'required|digits:8|unique:persona,nro_doc',
            'nombres'           => 'required|string|max:100',
            'fecha_nacimiento'  => 'required|date',
            'id_genero'         => 'required|exists:genero,id_genero',
            'id_tipo_persona'   => 'nullable|exists:tipo_persona,id_tipo_persona',
            'correo'            => 'nullable|email|max:150',
            'telefono'          => 'nullable|string|max:20',
            ]);

                        // id_tipo_persona por defecto 4 (Externo)
            $data['id_tipo_persona'] = $data['id_tipo_persona'] ?? 4;
            $data['activo'] = true;

            $persona = \App\Models\Persona::create($data);

            return response()->json(['success' => true, 'persona' => $persona]);
        } catch (\Illuminate\Validation\ValidationException $ve) {
            return response()->json(['success' => false, 'errors' => $ve->errors()], 422);
        } catch (\Throwable $e) {
            \Log::error('Error registroRapido: '.$e->getMessage());
            return response()->json(['success' => false, 'message' => 'Error interno'], 500);
        }
    }

    /**


    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }


}

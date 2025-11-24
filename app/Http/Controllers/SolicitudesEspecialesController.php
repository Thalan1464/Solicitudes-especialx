<?php

namespace App\Http\Controllers;

use App\Models\SolicitudEspecial;
use Illuminate\Http\Request;

class SolicitudesEspecialesController extends Controller
{
    public function index()
    {
        $solicitudes = SolicitudEspecial::orderBy('id', 'asc')->paginate(10);
        return view('solicitudes_ex_especiales.index', compact('solicitudes'));
    }

    public function create()
    {
        return view('solicitudes_ex_especiales.create');
    }

    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'periodo' => 'required|string|max:5',
            'no_de_control' => 'required|string|max:10',
            'materia' => 'required|string|max:7',
            'plan_de_estudios' => 'required|string|max:1',
            'calificacion_especial' => 'required|string|max:3',
            'tipo_evaluacion' => 'required|string|max:2',
            'fecha_especial' => 'required|date',
            'numero_autorizacion' => 'required|string|max:15',
            'autodidacta' => 'required|string|max:1',
        ]);

        try {
            SolicitudEspecial::create($validatedData);

            return redirect()
                ->route('solicitudes_ex_especiales.index')
                ->with('success', 'Solicitud creada exitosamente');
        } catch (\Exception $e) {
            return redirect()
                ->back()
                ->withInput()
                ->with('error', 'Error al crear la solicitud: ' . $e->getMessage());
        }
    }

    public function show($id)
    {
        $solicitud = SolicitudEspecial::find($id);

        if (!$solicitud) {
            return redirect()
                ->route('solicitudes_ex_especiales.index')
                ->with('error', 'Solicitud no encontrada');
        }

        return view('solicitudes_ex_especiales.show', compact('solicitud'));
    }

    public function edit($id)
    {
        $solicitud = SolicitudEspecial::find($id);

        if (!$solicitud) {
            return redirect()
                ->route('solicitudes_ex_especiales.index')
                ->with('error', 'Solicitud no encontrada');
        }

        return view('solicitudes_ex_especiales.edit', compact('solicitud'));
    }

    public function update(Request $request, $id)
    {
        $solicitud = SolicitudEspecial::find($id);

        if (!$solicitud) {
            return redirect()
                ->route('solicitudes_ex_especiales.index')
                ->with('error', 'Solicitud no encontrada');
        }

        $validatedData = $request->validate([
            'periodo' => 'required|string|max:5',
            'no_de_control' => 'required|string|max:10',
            'materia' => 'required|string|max:7',
            'plan_de_estudios' => 'required|string|max:1',
            'calificacion_especial' => 'required|string|max:3',
            'tipo_evaluacion' => 'required|string|max:2',
            'fecha_especial' => 'required|date',
            'numero_autorizacion' => 'required|string|max:15',
            'autodidacta' => 'required|string|max:1',
        ]);

        try {
            $solicitud->update($validatedData);

            return redirect()
                ->route('solicitudes_ex_especiales.index')
                ->with('success', 'Solicitud actualizada exitosamente');
        } catch (\Exception $e) {
            return redirect()
                ->back()
                ->withInput()
                ->with('error', 'Error al actualizar la solicitud: ' . $e->getMessage());
        }
    }

    public function destroy($id)
    {
        try {
            $solicitud = SolicitudEspecial::find($id);

            if (!$solicitud) {
                return redirect()
                    ->route('solicitudes_ex_especiales.index')
                    ->with('error', 'Solicitud no encontrada');
            }

            $solicitud->delete();

            return redirect()
                ->route('solicitudes_ex_especiales.index')
                ->with('success', 'Solicitud eliminada exitosamente');
        } catch (\Exception $e) {
            return redirect()
                ->route('solicitudes_ex_especiales.index')
                ->with('error', 'Error al eliminar la solicitud: ' . $e->getMessage());
        }
    }
}


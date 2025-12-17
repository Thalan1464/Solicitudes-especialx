<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\SolicitudEspecial;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/**
 * Controlador API para Solicitudes de Examen Especial
 */
class SolicitudExEspecialApiController extends Controller
{
    /**
     * Listado de solicitudes
     * GET /api/solicitudes-ex-especial
     */
    public function index(): JsonResponse
    {
        return response()->json(SolicitudEspecial::all());
    }

    /**
     * Guardar nueva solicitud
     * POST /api/solicitudes-ex-especial
     */
    public function store(Request $request): JsonResponse
    {
        $request->validate([
            'periodo' => 'required|string|max:5',
            'no_de_control' => 'required|string|max:10',
            'materia' => 'required|string|max:7',
            'plan_de_estudios' => 'required|string',
            'calificacion_especial' => 'required|string|max:3',
            'tipo_evaluacion' => 'required|string|max:2',
            'fecha_especial' => 'required|date',
            'numero_autorizacion' => 'required|string|max:15',
            'autodidacta' => 'required|string|max:1',
        ]);

        $solicitud = SolicitudEspecial::create($request->all());

        return response()->json($solicitud, 201);
    }

    /**
     * Mostrar una solicitud
     * GET /api/solicitudes-ex-especial/{id}
     */
    public function show(int $id): JsonResponse
    {
        try {
            return response()->json(
                SolicitudEspecial::findOrFail($id)
            );
        } catch (ModelNotFoundException $e) {
            return response()->json(['error' => 'Solicitud no encontrada'], 404);
        }
    }

    /**
     * Actualizar solicitud
     * PUT /api/solicitudes-ex-especial/{id}
     */
    public function update(Request $request, int $id): JsonResponse
    {
        $request->validate([
            'periodo' => 'required|string|max:5',
            'no_de_control' => 'required|string|max:10',
            'materia' => 'required|string|max:7',
            'plan_de_estudios' => 'required|string',
            'calificacion_especial' => 'required|string|max:3',
            'tipo_evaluacion' => 'required|string|max:2',
            'fecha_especial' => 'required|date',
            'numero_autorizacion' => 'required|string|max:15',
            'autodidacta' => 'required|string|max:1',
        ]);

        $solicitud = SolicitudEspecial::findOrFail($id);
        $solicitud->update($request->all());

        return response()->json($solicitud);
    }

    /**
     * Eliminar solicitud
     * DELETE /api/solicitudes-ex-especial/{id}
     */
    public function destroy(int $id): JsonResponse
    {
        SolicitudEspecial::findOrFail($id)->delete();
        return response()->json(null, 204);
    }
}

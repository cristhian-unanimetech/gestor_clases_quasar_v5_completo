<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreRegistroRequest;
use App\Http\Requests\UpdateRegistroRequest;
use App\Http\Resources\RegistroResource;
use App\Models\Registro;
use App\Services\RegistroService;
use Illuminate\Http\Request;

class RegistroController extends Controller
{
    public function __construct(private RegistroService $service) {}

    public function index(Request $request)
    {
        $registros = $this->service->getAll(
            filters: $request->only(['estado', 'fecha', 'search']),
            perPage: $request->integer('per_page', 10),
        );

        return RegistroResource::collection($registros);
    }

    public function store(StoreRegistroRequest $request)
    {
        $registro = $this->service->create($request->validated());

        return (new RegistroResource($registro))
            ->response()
            ->setStatusCode(201);
    }

    public function show(string $id): RegistroResource
    {
        $registro = Registro::findOrFail($id);

        return new RegistroResource($registro);
    }

    public function update(UpdateRegistroRequest $request, string $id)
    {
        $registro = Registro::findOrFail($id);

        $registroActualizado = $this->service->update($registro, $request->validated());

        return new RegistroResource($registroActualizado);
    }

    public function destroy(string $id)
    {
        $registro = Registro::findOrFail($id);

        $this->service->delete($registro);

        return response()->json([
            'message' => 'Registro eliminado correctamente.',
        ]);
    }

    public function inscribirAlumno(Request $request, string $id): RegistroResource
    {
        $request->validate([
            'id_alumno' => ['required', 'string'],
        ], [
            'id_alumno.required' => 'Debes seleccionar un alumno.',
        ]);

        $registro = Registro::findOrFail($id);

        $registroActualizado = $this->service->inscribirAlumno($registro, $request->id_alumno);

        return new RegistroResource($registroActualizado);
    }

    public function bajaAlumno(Request $request, string $id): RegistroResource
    {
        $request->validate([
            'id_alumno' => ['required', 'string'],
        ], [
            'id_alumno.required' => 'Debes seleccionar un alumno.',
        ]);

        $registro = Registro::findOrFail($id);

        $registroActualizado = $this->service->bajaAlumno($registro, $request->id_alumno);

        return new RegistroResource($registroActualizado);
    }
}

<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreEntidadRequest;
use App\Http\Requests\UpdateEntidadRequest;
use App\Http\Resources\EntidadResource;
use App\Models\Entidad;
use App\Services\EntidadService;
use Illuminate\Http\Request;

class EntidadController extends Controller
{
    public function __construct(private EntidadService $service) {}

    public function index(Request $request)
    {
        $entidades = $this->service->getAll(
            filters: $request->only(['tipo', 'search']),
            perPage: min($request->integer('per_page', 10), 50),
        );

        return EntidadResource::collection($entidades);
    }

    public function store(StoreEntidadRequest $request)
    {
        $entidad = $this->service->create($request->validated());

        return (new EntidadResource($entidad))
            ->response()
            ->setStatusCode(201);
    }

    public function show(string $id)
    {
        $entidad = Entidad::findOrFail($id);

        return new EntidadResource($entidad);
    }

    public function update(UpdateEntidadRequest $request, string $id)
    {
        $entidad = Entidad::findOrFail($id);

        $entidadActualizada = $this->service->update($entidad, $request->validated());

        return new EntidadResource($entidadActualizada);
    }

    public function destroy(string $id)
    {
        $entidad = Entidad::findOrFail($id);

        $this->service->delete($entidad);

        return response()->json([
            'message' => 'Entidad eliminada correctamente.',
        ]);
    }
}

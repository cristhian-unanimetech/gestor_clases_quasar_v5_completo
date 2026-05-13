<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\LogResource;
use App\Models\Log;
use App\Services\LogService;
use Illuminate\Http\Request;

class LogController extends Controller
{
    public function __construct(private LogService $service) {}

    public function index(Request $request)
    {
        $logs = $this->service->getAll(
            filters: $request->only(['accion', 'id_registro_afectado']),
            perPage: min($request->integer('per_page', 10), 50),
        );

        return LogResource::collection($logs);
    }

    public function show(string $id)
    {
        $log = Log::findOrFail($id);

        return new LogResource($log);
    }
}

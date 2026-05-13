<?php

namespace App\Services;

use App\Models\Entidad;
use App\Models\Log;
use App\Models\Registro;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Validation\ValidationException;

class RegistroService
{
    public function getAll(array $filters, int $perPage): LengthAwarePaginator
    {
        $query = Registro::query();

        if (!empty($filters['estado'])) {
            $query->estado($filters['estado']);
        }

        if (!empty($filters['fecha'])) {
            $query->fecha($filters['fecha']);
        }

        if (!empty($filters['search'])) {
            $query->search($filters['search']);
        }

        return $query->latest()->paginate($perPage);
    }

    public function create(array $data): Registro
    {
        $this->validarProfesor($data['id_profesor']);
        $this->validarSala($data['id_sala']);
        $this->validarSolapeHorario($data);

        // El log lo gestiona RegistroObserver::created
        return Registro::create($data);
    }

    public function update(Registro $registro, array $data): Registro
    {
        $data = array_merge($registro->toArray(), $data);

        $this->validarProfesor($data['id_profesor']);
        $this->validarSala($data['id_sala']);
        $this->validarHoraFinPosterior($data);
        $this->validarSolapeHorario($data, (string) $registro->_id);

        // El log lo gestiona RegistroObserver::updated
        $registro->update($data);

        return $registro->fresh();
    }

    public function delete(Registro $registro): void
    {
        // El log lo gestiona RegistroObserver::deleted
        $registro->delete();
    }

    public function inscribirAlumno(Registro $registro, string $idAlumno): Registro
    {
        $alumno = Entidad::where('_id', $idAlumno)->where('tipo', 'alumno')->first();

        if (!$alumno) {
            throw ValidationException::withMessages([
                'id_alumno' => 'El alumno seleccionado no existe.',
            ]);
        }

        $inscripciones = $registro->inscripciones ?? [];

        $yaExiste = collect($inscripciones)
            ->contains(fn($item) => $item['id_alumno'] === $idAlumno);

        if ($yaExiste) {
            throw ValidationException::withMessages([
                'id_alumno' => 'Este alumno ya está inscrito o en lista de espera.',
            ]);
        }

        $inscritos = collect($inscripciones)->where('estado', 'inscrito')->count();
        $estado    = $inscritos < $registro->aforo_max ? 'inscrito' : 'espera';

        $posicionEspera = $estado === 'espera'
            ? collect($inscripciones)->where('estado', 'espera')->count() + 1
            : null;

        $inscripciones[] = [
            'id_alumno'         => $idAlumno,
            'fecha_inscripcion' => now()->toDateString(),
            'estado'            => $estado,
            'posicion_espera'   => $posicionEspera,
        ];

        // withoutEvents para que el observer no genere un log genérico de "actualización"
        Registro::withoutEvents(fn() => $registro->update(['inscripciones' => $inscripciones]));

        // Log específico con contexto de negocio
        Log::create([
            'accion'                 => 'inscripcion_alumno',
            'descripcion'            => "El alumno {$idAlumno} quedó en estado {$estado}.",
            'fecha'                  => now()->toDateString(),
            'id_entidad_responsable' => $idAlumno,
            'coleccion_afectada'     => 'registros',
            'id_registro_afectado'   => (string) $registro->_id,
        ]);

        return $registro->fresh();
    }

    public function bajaAlumno(Registro $registro, string $idAlumno): Registro
    {
        $inscripciones     = collect($registro->inscripciones ?? []);
        $inscripcionAlumno = $inscripciones->firstWhere('id_alumno', $idAlumno);

        if (!$inscripcionAlumno) {
            throw ValidationException::withMessages([
                'id_alumno' => 'Este alumno no está inscrito en esta clase.',
            ]);
        }

        $eraInscrito = $inscripcionAlumno['estado'] === 'inscrito';

        $nuevasInscripciones = $inscripciones
            ->reject(fn($item) => $item['id_alumno'] === $idAlumno)
            ->values();

        if ($eraInscrito) {
            $primerEspera = $nuevasInscripciones
                ->where('estado', 'espera')
                ->sortBy('posicion_espera')
                ->first();

            if ($primerEspera) {
                $nuevasInscripciones = $nuevasInscripciones->map(function ($item) use ($primerEspera) {
                    if ($item['id_alumno'] === $primerEspera['id_alumno']) {
                        $item['estado']          = 'inscrito';
                        $item['posicion_espera'] = null;
                    }
                    return $item;
                })->values();

                $nuevasInscripciones = $this->reordenarListaEspera($nuevasInscripciones);
            }
        } else {
            $nuevasInscripciones = $this->reordenarListaEspera($nuevasInscripciones);
        }

        // withoutEvents para que el observer no genere un log genérico de "actualización"
        Registro::withoutEvents(fn() => $registro->update(['inscripciones' => $nuevasInscripciones->toArray()]));

        // Log específico con contexto de negocio
        Log::create([
            'accion'                 => 'baja_alumno',
            'descripcion'            => "El alumno {$idAlumno} se dio de baja de la clase.",
            'fecha'                  => now()->toDateString(),
            'id_entidad_responsable' => $idAlumno,
            'coleccion_afectada'     => 'registros',
            'id_registro_afectado'   => (string) $registro->_id,
        ]);

        return $registro->fresh();
    }

    private function validarProfesor(string $idProfesor): void
    {
        $profesor = Entidad::where('_id', $idProfesor)->where('tipo', 'profesor')->first();

        if (!$profesor) {
            throw ValidationException::withMessages([
                'id_profesor' => 'El profesor seleccionado no existe.',
            ]);
        }
    }

    private function validarSala(string $idSala): void
    {
        $sala = Entidad::where('_id', $idSala)->where('tipo', 'sala')->first();

        if (!$sala) {
            throw ValidationException::withMessages([
                'id_sala' => 'La sala seleccionada no existe.',
            ]);
        }
    }

    private function validarHoraFinPosterior(array $data): void
    {
        if ($data['hora_fin'] <= $data['hora_inicio']) {
            throw ValidationException::withMessages([
                'hora_fin' => 'La hora de fin debe ser posterior a la hora de inicio.',
            ]);
        }
    }

    private function validarSolapeHorario(array $data, ?string $registroActualId = null): void
    {
        $query = Registro::query()
            ->where('fecha', $data['fecha'])
            ->where('estado', '!=', 'cancelada')
            ->where(function ($q) use ($data) {
                $q->where('id_profesor', $data['id_profesor'])
                    ->orWhere('id_sala', $data['id_sala']);
            });

        if ($registroActualId) {
            $query->where('_id', '!=', $registroActualId);
        }

        foreach ($query->get() as $registro) {
            $haySolape = $data['hora_inicio'] < $registro->hora_fin
                && $data['hora_fin'] > $registro->hora_inicio;

            if ($haySolape && $registro->id_profesor === $data['id_profesor']) {
                throw ValidationException::withMessages([
                    'id_profesor' => 'El profesor ya tiene una clase en ese horario.',
                ]);
            }

            if ($haySolape && $registro->id_sala === $data['id_sala']) {
                throw ValidationException::withMessages([
                    'id_sala' => 'La sala ya está ocupada en ese horario.',
                ]);
            }
        }
    }

    private function reordenarListaEspera($inscripciones)
    {
        $posicion = 1;

        return $inscripciones->map(function ($item) use (&$posicion) {
            if ($item['estado'] === 'espera') {
                $item['posicion_espera'] = $posicion++;
            }
            return $item;
        });
    }
}

<?php

namespace Tests\Unit;

use App\Models\Entidad;
use PHPUnit\Framework\TestCase;

class EntidadTest extends TestCase
{
    public function test_sanitize_attributes_for_alumno_removes_profesor_and_sala_fields(): void
    {
        $payload = Entidad::sanitizeAttributesForTipo([
            'tipo' => 'alumno',
            'nombre' => 'Ana',
            'apellidos' => 'Perez',
            'email' => 'ana@example.com',
            'asignatura' => 'Matematicas',
            'nombre_sala' => 'Aula 1',
            'capacidad_max' => 30,
        ], 'alumno');

        $this->assertSame('Ana', $payload['nombre']);
        $this->assertNull($payload['asignatura']);
        $this->assertNull($payload['nombre_sala']);
        $this->assertNull($payload['capacidad_max']);
    }

    public function test_sanitize_attributes_for_profesor_removes_sala_fields(): void
    {
        $payload = Entidad::sanitizeAttributesForTipo([
            'tipo' => 'profesor',
            'nombre' => 'Luis',
            'apellidos' => 'Garcia',
            'email' => 'luis@example.com',
            'asignatura' => 'Historia',
            'nombre_sala' => 'Laboratorio',
            'capacidad_max' => 20,
        ], 'profesor');

        $this->assertSame('Historia', $payload['asignatura']);
        $this->assertNull($payload['nombre_sala']);
        $this->assertNull($payload['capacidad_max']);
    }

    public function test_sanitize_attributes_for_sala_removes_person_fields(): void
    {
        $payload = Entidad::sanitizeAttributesForTipo([
            'tipo' => 'sala',
            'nombre' => 'Mario',
            'apellidos' => 'Lopez',
            'email' => 'mario@example.com',
            'asignatura' => 'Fisica',
            'nombre_sala' => 'Sala Norte',
            'capacidad_max' => 45,
        ], 'sala');

        $this->assertSame('Sala Norte', $payload['nombre_sala']);
        $this->assertSame(45, $payload['capacidad_max']);
        $this->assertNull($payload['nombre']);
        $this->assertNull($payload['apellidos']);
        $this->assertNull($payload['email']);
        $this->assertNull($payload['asignatura']);
    }
}
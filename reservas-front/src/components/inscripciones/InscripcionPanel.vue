<script setup>
import { ref, computed } from 'vue'

const props = defineProps({
  clase: {
    type: Object,
    required: true,
  },
  alumnos: {
    type: Array,
    default: () => [],
  },
})

const emit = defineEmits(['enroll', 'unenroll'])

const alumnoSeleccionado = ref('')

const alumnoOptions = computed(() =>
  props.alumnos
    .filter((a) => !props.clase.inscripciones.some((i) => i.id_alumno === a.id))
    .map((a) => ({
      label: `${a.nombre} ${a.apellidos}`,
      value: a.id,
    }))
)

function getNombreAlumno(id) {
  const alumno = props.alumnos.find((a) => a.id === id)
  return alumno ? `${alumno.nombre} ${alumno.apellidos}` : id
}

function handleInscribir() {
  if (!alumnoSeleccionado.value) return
  emit('enroll', alumnoSeleccionado.value)
  alumnoSeleccionado.value = ''
}
</script>

<template>
  <q-card>
    <q-card-section>
      <div class="text-h6">Inscripciones</div>
    </q-card-section>

    <q-card-section>
      <div class="row q-gutter-sm q-mb-md items-end">
        <div class="col">
          <q-select
            v-model="alumnoSeleccionado"
            label="Seleccionar alumno"
            outlined
            dense
            :options="alumnoOptions"
            emit-value
            map-options
          />
        </div>
        <q-btn
          color="primary"
          label="Inscribir"
          :disable="!alumnoSeleccionado"
          @click="handleInscribir"
        />
      </div>

      <div v-if="clase.inscripciones.length === 0" class="text-grey text-center q-pa-md">
        No hay alumnos inscritos todavía.
      </div>

      <q-list v-else bordered separator>
        <q-item
          v-for="inscripcion in clase.inscripciones"
          :key="inscripcion.id_alumno"
        >
          <q-item-section>
            <q-item-label>{{ getNombreAlumno(inscripcion.id_alumno) }}</q-item-label>
            <q-item-label caption>
              Inscrito el {{ inscripcion.fecha_inscripcion }}
            </q-item-label>
          </q-item-section>

          <q-item-section side>
            <div class="row items-center q-gutter-sm">
              <q-badge :color="inscripcion.estado === 'inscrito' ? 'positive' : 'warning'">
                {{ inscripcion.estado }}
                <span v-if="inscripcion.posicion_espera">
                  · Posición {{ inscripcion.posicion_espera }}
                </span>
              </q-badge>
              <q-btn
                flat
                round
                icon="person_remove"
                color="negative"
                size="sm"
                @click="$emit('unenroll', inscripcion.id_alumno)"
              />
            </div>
          </q-item-section>
        </q-item>
      </q-list>
    </q-card-section>
  </q-card>
</template>
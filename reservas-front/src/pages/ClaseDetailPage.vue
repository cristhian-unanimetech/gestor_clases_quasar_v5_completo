<script setup>
import { ref, computed, onMounted } from 'vue'
import { useRoute } from 'vue-router'
import { Notify } from 'quasar'
import InscripcionPanel from 'src/components/inscripciones/InscripcionPanel.vue'
import { useApiError } from 'src/composables/useApiError'
import * as clasesService from 'src/services/clases'
import * as alumnosService from 'src/services/alumnos'

const route = useRoute()
const { getErrorMessage } = useApiError()

const clase = ref(null)
const alumnos = ref([])
const loading = ref(false)

const estadoColor = computed(() => {
  const colores = {
    programada: 'primary',
    cancelada: 'negative',
    finalizada: 'grey',
  }
  return colores[clase.value?.estado] ?? 'grey'
})

async function loadData() {
  loading.value = true
  try {
    const [claseRes, alumnosRes] = await Promise.all([
      clasesService.getOne(route.params.id),
      alumnosService.getAll({ per_page: 100 }),
    ])
    clase.value = claseRes.data.data
    alumnos.value = alumnosRes.data.data
  } catch (error) {
    Notify.create({ type: 'negative', message: getErrorMessage(error) })
  } finally {
    loading.value = false
  }
}

async function handleEnroll(alumnoId) {
  try {
    const response = await clasesService.enrollStudent(route.params.id, alumnoId)
    clase.value = response.data.data
    Notify.create({ type: 'positive', message: 'Alumno inscrito correctamente' })
  } catch (error) {
    Notify.create({ type: 'negative', message: getErrorMessage(error) })
  }
}

async function handleUnenroll(alumnoId) {
  try {
    const response = await clasesService.unenrollStudent(route.params.id, alumnoId)
    clase.value = response.data.data
    Notify.create({ type: 'positive', message: 'Alumno dado de baja correctamente' })
  } catch (error) {
    Notify.create({ type: 'negative', message: getErrorMessage(error) })
  }
}

onMounted(() => loadData())
</script>

<template>
  <q-page padding>
    <div v-if="loading" class="flex flex-center q-pa-xl">
      <q-spinner size="40px" color="primary" />
    </div>

    <template v-else-if="clase">
      <div class="row q-col-gutter-lg">

        <div class="col-12">
          <q-card>
            <q-card-section>
              <div class="row items-center justify-between">
                <div>
                  <div class="row items-center q-gutter-sm q-mb-xs">
                    <div class="text-h5">{{ clase.nombre_clase }}</div>
                    <q-badge :color="estadoColor">{{ clase.estado }}</q-badge>
                  </div>
                  <div class="text-caption text-grey">
                    {{ clase.fecha }} · {{ clase.hora_inicio }} - {{ clase.hora_fin }}
                  </div>
                  <div class="text-caption q-mt-xs">
                    Plazas: {{ clase.plazas_ocupadas }} / {{ clase.aforo_max }}
                    · Disponibles: {{ clase.plazas_disponibles }}
                  </div>
                </div>

                <q-btn
                  flat
                  icon="arrow_back"
                  label="Volver"
                  :to="{ name: 'clases' }"
                />
              </div>
            </q-card-section>
          </q-card>
        </div>

        <div class="col-12">
          <InscripcionPanel
            :clase="clase"
            :alumnos="alumnos"
            @enroll="handleEnroll"
            @unenroll="handleUnenroll"
          />
        </div>

      </div>
    </template>
  </q-page>
</template>

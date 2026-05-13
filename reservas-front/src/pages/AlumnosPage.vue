<script setup>
import { ref, onMounted } from 'vue'
import AlumnoCard from 'src/components/alumnos/AlumnoCard.vue'
import { useCrud } from 'src/composables/useCrud'
import * as alumnosService from 'src/services/alumnos'
import EntityForm from 'src/components/common/EntityForm.vue'
import { alumnoFields } from 'src/config/forms/alumnoFields'

const { items, editingItem, loading, saving, load, save, remove, edit, cancel } = useCrud(
  alumnosService,
  {
    successCreate: 'Alumno creado correctamente',
    successUpdate: 'Alumno actualizado correctamente',
    successDelete: 'Alumno eliminado correctamente',
    deleteMessage: '¿Seguro que quieres eliminar este alumno?',
  },
)

const search = ref('')

function onSearch(value) {
  load({ search: value })
}

onMounted(() => load())
</script>

<template>
  <q-page padding >
    <div class="row q-col-gutter-lg">
      <div class="col-12 col-md-4">
        <EntityForm
          :fields="alumnoFields"
          :editing-item="editingItem"
          :loading="loading"
          :title="editingItem ? 'EDITAR ALUMNO' : 'NUEVO ALUMNO'"
          :submit-label="editingItem ? 'Actualizar' : 'Crear alumno'"
          @submit="save"
          @cancel="cancel"
        />
      </div>

      <div class="col-12 col-md-8">
        <q-input
          v-model="search"
          outlined
          dense
          placeholder="Buscar alumno..."
          class="q-mb-lg"
          clearable
          @update:model-value="onSearch"
        >
          <template #prepend>
            <q-icon name="search" />
          </template>
        </q-input>

        <div v-if="loading" class="flex flex-center q-pa-xl">
          <q-spinner size="40px" color="primary" />
        </div>

        <div v-else-if="items.length === 0" class="text-grey text-center q-pa-xl">
          No hay alumnos registrados todavía.
        </div>

        <div v-else class="q-gutter-md">
          <AlumnoCard
            v-for="alumno in items"
            :key="alumno.id"
            :alumno="alumno"
            @edit="edit"
            @remove="remove"
          />
        </div>
      </div>
    </div>
  </q-page>
</template>

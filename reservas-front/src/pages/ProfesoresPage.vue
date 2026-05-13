<script setup>
import { ref, onMounted } from 'vue'
import ProfesorCard from 'src/components/profesores/ProfesorCard.vue'
import { useCrud } from 'src/composables/useCrud'
import * as profesoresService from 'src/services/profesores'
import { profesorFields } from 'src/config/forms/profesorFields'
import EntityForm from 'src/components/common/EntityForm.vue'

const { items, editingItem, loading, saving, load, save, remove, edit, cancel } = useCrud(
  profesoresService,
  {
    successCreate: 'Profesor creado correctamente',
    successUpdate: 'Profesor actualizado correctamente',
    successDelete: 'Profesor eliminado correctamente',
    deleteMessage: '¿Seguro que quieres eliminar este profesor?',
  }
)

const search = ref('')

function onSearch(value) {
  load({ search: value })
}

onMounted(() => load())
</script>

<template>
  <q-page padding>
    <div class="row q-col-gutter-lg">

      <div class="col-12 col-md-4">
        <EntityForm
          :fields="profesorFields"
          :editing-item="editingItem"
          :loading="loading"
          :title="editingItem ? 'EDITAR PROFESOR' : 'NUEVO PROFESOR'"
          :submit-label="editingItem ? 'ACTUALIZAR' : 'CREAR ALUMNO'"
          @submit="save"
          @cancel="cancel"
        />
      </div>

      <div class="col-12 col-md-8">
        <q-input
          v-model="search"
          outlined
          dense
          placeholder="Buscar profesor..."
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
          No hay profesores registrados todavía.
        </div>

        <div v-else class="q-gutter-md">
          <ProfesorCard
            v-for="profesor in items"
            :key="profesor.id"
            :profesor="profesor"
            @edit="edit"
            @remove="remove"
          />
        </div>
      </div>

    </div>
  </q-page>
</template>
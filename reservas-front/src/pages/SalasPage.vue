<script setup>
import SalaCard from 'src/components/salas/SalaCard.vue'
import { useCrud } from 'src/composables/useCrud'
import { onMounted, ref } from 'vue'
import * as salasService from 'src/services/salas'
import EntityForm from 'src/components/common/EntityForm.vue'
import { salaFields } from 'src/config/forms/salaFields'

const { items, editingItem, loading, saving, load, save, remove, edit, cancel } = useCrud(
  salasService,
  {
    successCreate: 'Sala creada correctamente',
    successUpdate: 'Sala actualizada correctamente',
    successDelete: 'Sala eliminada correctamente',
    deleteMessage: '¿Seguro que quires eliminar esta sala?',
  },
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
          :fields="salaFields"
          :editing-item="editingItem"
          :loading="loading"
          :title="editingItem ? 'ACTUALIZAR SALA' : 'NUEVO SALA'"
          :submit-label="editingItem ? 'ACTUALIZAR' : 'CREAR SALA'"
          @submit="save"
          @cancel="cancel"
        />
      </div>

      <div class="col-12 col-md-8">
        <q-input
          v-model="search"
          outlined
          dense
          placeholder="Buscar sala"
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
          No hay salas registradas en este momento.
        </div>

        <div v-else class="q-gutter-md">
          <SalaCard
            v-for="sala in items"
            :key="sala.id"
            :sala="sala"
            @edit="edit"
            @remove="remove"
          />
        </div>
      </div>
    </div>
  </q-page>
</template>

<style scoped></style>

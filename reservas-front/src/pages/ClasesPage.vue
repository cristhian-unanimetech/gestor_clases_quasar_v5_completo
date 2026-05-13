<script setup>
import ClaseCard from 'src/components/clases/ClaseCard.vue'
import EntityForm from 'src/components/common/EntityForm.vue'
import { useCrud } from 'src/composables/useCrud'
import { claseFields } from 'src/config/forms/claseFields'
import * as clasesService from 'src/services/clases'
import * as profesoresService from 'src/services/profesores'
import * as salasService from 'src/services/salas'
import { onMounted, ref } from 'vue'
import { useRouter } from 'vue-router'

const router = useRouter()

const { items, editingItem, loading, saving, load, save, remove, edit, cancel } = useCrud(
  clasesService,
  {
    successCreate: 'Clase creada correctamente',
    successUpdate: 'Clase actualizada correctamente',
    successDelete: 'Clase eliminada correctamente',
    deleteMessage: '¿Seguro que quieres eliminar esta clase?',
  },
)

const profesores = ref([])
const salas = ref([])
const search = ref('')

async function loadSelectores() {
  const [profesoresRes, salasRes] = await Promise.all([
    profesoresService.getAll({ per_page: 100 }),
    salasService.getAll({ per_page: 100 }),
  ])
  profesores.value = profesoresRes.data.data
  salas.value = salasRes.data.data
}

function onSearch(value) {
  load({ search: value })
}

function ver(id) {
  router.push({ name: 'clases-detail', params: { id } })
}

onMounted(async () => {
  await Promise.all([load(), loadSelectores()])
})
</script>

<template>
  <q-page padding>
    <div class="row q-col-gutter-lg">
      <div class="col-12 col-md-4">
        <EntityForm
          :fields="claseFields"
          :editing-item="editingItem"
          :loading="loading"
          :title="editingItem ? 'EDITAR CLASE' : 'NUEVA CLASE'"
          :submit-label="editingItem ? 'Actualizar' : 'Crear clase'"
          :extra-props="{ profesores, salas }"
          @submit="save"
          @cancel="cancel"
        />
      </div>

      <div class="col-12 col-md-8">
        <q-input
          v-model="search"
          outlined
          dense
          placeholder="Buscar clase..."
          class="q-mb-lg"
          clearable
          @update:model-value="onSearch"
        >
          <template #prepend>
            <q-icon name="search" />
          </template>
        </q-input>

        <div v-if="loading" class="flex flex-center a-pa-xl">
          <q-spinner size="40px" color="primary" />
        </div>

        <div v-else-if="items.length === 0" class="text-grey text-center q-pa-xl">
          No hay clases registradas todavía.
        </div>

        <div v-else class="q-gutter-md">
          <ClaseCard
            v-for="clase in items"
            :key="clase.id"
            :clase="clase"
            @edit="edit"
            @remove="remove"
            @ver="ver"
          />
        </div>
      </div>
    </div>
  </q-page>
</template>

<style scoped></style>

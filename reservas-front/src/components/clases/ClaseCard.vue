<script setup>
import { computed } from 'vue'

const props = defineProps({
  clase: {
    type: Object,
    required: true,
  },
})

defineEmits(['edit', 'remove', 'ver'])

const estadoColor = computed(() => {
  const colores = {
    programada: 'primary',
    cancelada: 'negative',
    finalizada: 'grey',
  }

  return colores[props.clase.estado] ?? 'grey'
})
</script>

<template>
  <q-card>
    <q-card-section>
      <div class="row items-center justify-between">
        <div>
          <div class="row items-center q-gutter-sm q-mb-xs">
            <div class="text-h6">{{ clase.nombre_clase }}</div>
            <q-badge :color="estadoColor">{{ clase.estado }}</q-badge>
          </div>

          <div class="text-caption text-grey">
            {{ clase.fecha }} · {{ clase.hora_inicio }} - {{ clase.hora_fin }}
          </div>

          <div class="text-caption">
            Plazas: {{ clase.plazas_ocupadas }} / {{ clase.aforo_max }}
          </div>
        </div>

        <div class="row q-gutter-sm">
          <q-btn flat round icon="visibility" color="grey" @click="$emit('ver', clase.id)" />
          <q-btn flat round icon="edit" color="primary" @click="$emit('edit', clase)" />
          <q-btn flat round icon="delete" color="negative" @click="$emit('remove', clase.id)" />
        </div>
      </div>
    </q-card-section>
  </q-card>
</template>

<style scoped></style>

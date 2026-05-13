<script setup>
import { computed, reactive, watch } from 'vue'

const props = defineProps({
  fields: {
    type: Array,
    required: true,
  },
  editingItem: {
    type: Object,
    default: null,
  },
  loading: {
    type: Boolean,
    default: false,
  },
  title: {
    type: String,
    required: true,
  },
  submitLabel: {
    type: String,
    default: 'Guardar',
  },
  // Props extras, selects dinamicos
  extraProps: {
    type: Object,
    default: () => ({}),
  },
})

const emit = defineEmits(['submit', 'cancel'])

// Construye el objeto form inicial a partir de los campos
function buildEmptyForm() {
  return Object.fromEntries(props.fields.map((f) => [f.key, f.default ?? '']))
}

const form = reactive(buildEmptyForm())

// Rellena el form cuando llega un item a editar
watch(
  () => props.editingItem,
  (item) => {
    for (const field of props.fields) {
      if (item) {
        let value = item[field.key] ?? field.default ?? ''
        // Aplica loadTransform al cargar si existe
        if (field.loadTransform) {
          value = field.loadTransform(value)
        }
        form[field.key] = value
      } else {
        form[field.key] = field.default ?? ''
      }
    }
  },
  { immediate: true },
)

// Construye las opciones para el select
function getDynamicOptions(field) {
  const items = props.extraProps[field.optionsProp] ?? []
  return items.map((item) => ({
    label: field.optionLabel(item),
    value: item[field.optionValue],
  }))
}

// Devuelve las opciones de un select (estáticas o dinámicas)
function getOptions(field) {
  if (field.options) return field.options
  if (field.optionsProp) return getDynamicOptions(field)
  return []
}

function handleSubmit() {
  const payload = {}
  for (const field of props.fields) {
    payload[field.key] = field.transform ? field.transform(form[field.key]) : form[field.key]
  }
  emit('submit', payload)
}

// Campos que usan picker (date/time) para mostrar chips
const pickerFields = computed(() =>
  props.fields.filter((f) => f.type === 'date' || f.type === 'time'),
)
</script>

<template>
  <q-card>
    <q-card-section class="flex justify-center bg-dark">
      <div class="text-h6 text-white">{{ title }}</div>
    </q-card-section>

    <q-separator />

    <q-card-section>
      <q-form @submit.prevent="handleSubmit">
        <div class="q-gutter-md">
          <template v-for="field in fields" :key="field.key">
            <q-input
              v-if="['text', 'email', 'number'].includes(field.type)"
              v-model="form[field.key]"
              :label="field.label"
              :type="field.type"
              outlined
            />

            <q-select
              v-else-if="field.type === 'select'"
              v-model="form[field.key]"
              :label="field.label"
              :options="getOptions(field)"
              outlined
              emit-value
              map-options
            />
          </template>
        </div>

        <div v-if="pickerFields.length" class="flex justify-start q-gutter-md q-mt-xs">
          <template v-for="field in pickerFields" :key="field.key + '_chip'">
            <q-chip v-if="form[field.key]" color="black" text-color="white" :icon="field.icon">
              {{ field.label.toUpperCase() }}: {{ form[field.key] }}
            </q-chip>
          </template>
        </div>

        <div v-if="pickerFields.length" class="row q-gutter-sm justify-center q-mt-lg">
          <template v-for="field in pickerFields" :key="field.key + '_btn'">
            <q-btn :icon="field.icon" round color="primary">
              <q-popup-proxy cover transition-show="scale" transition-hide="scale">
                <q-date v-if="field.type === 'date'" v-model="form[field.key]" mask="YYYY-MM-DD">
                  <div class="row items-center justify-end q-gutter-sm">
                    <q-btn label="Cancelar" color="primary" flat v-close-popup />
                    <q-btn label="OK" color="primary" flat v-close-popup />
                  </div>
                </q-date>

                <q-time v-else-if="field.type === 'time'" v-model="form[field.key]">
                  <div class="row items-center justify-end q-gutter-sm">
                    <q-btn label="Cancelar" color="primary" flat v-close-popup />
                    <q-btn label="OK" color="primary" flat v-close-popup />
                  </div>
                </q-time>
              </q-popup-proxy>
            </q-btn>
          </template>
        </div>

        <div class="row q-gutter-sm justify-center q-mt-md">
          <q-btn type="submit" color="primary" :label="submitLabel" :loading="loading" />
          <q-btn v-if="editingItem" flat label="Cancelar" @click="$emit('cancel')" />
        </div>
      </q-form>
    </q-card-section>
  </q-card>
</template>

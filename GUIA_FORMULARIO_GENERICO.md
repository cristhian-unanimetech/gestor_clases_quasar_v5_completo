# Guía: Formulario Genérico con Configs por Entidad

## El problema actual

Tienes 4 formularios (`AlumnoForm`, `ProfesorForm`, `SalaForm`, `ClaseForm`) que comparten la **misma lógica** pero repiten el mismo código:

```
form = reactive({ ...campos })
watch(editingItem → poblar campos)
handleSubmit → emit('submit', form)
```

La única diferencia real entre ellos son los **campos**. Esta guía muestra cómo extraerlos a archivos de configuración y tener un único componente que los renderice.

---

## Estructura de archivos a crear

```
src/
├── config/
│   └── forms/
│       ├── alumnoFields.js     ← solo los campos del alumno
│       ├── profesorFields.js   ← solo los campos del profesor
│       ├── salaFields.js       ← solo los campos de la sala
│       └── claseFields.js      ← solo los campos de la clase
└── components/
    └── common/
        └── EntityForm.vue      ← el único formulario genérico
```

Los archivos `AlumnoForm.vue`, `ProfesorForm.vue`, etc. dejarán de existir (o puedes mantenerlos como wrappers finos si no quieres tocar las páginas).

---

## Paso 1 — Diseña el objeto de campo (field config)

Cada campo es un objeto JS con estas propiedades:

| Propiedad     | Tipo       | Obligatorio | Descripción                                             |
|---------------|------------|-------------|---------------------------------------------------------|
| `key`         | `string`   | Sí          | Nombre de la propiedad en el modelo (`form.nombre`)     |
| `label`       | `string`   | Sí          | Etiqueta visible en el input                            |
| `type`        | `string`   | Sí          | `text`, `email`, `number`, `select`, `date`, `time`     |
| `default`     | `any`      | No          | Valor inicial (por defecto `''`)                        |
| `options`     | `array`    | Solo select | Opciones estáticas `[{ value, label }]`                 |
| `optionsProp` | `string`   | Solo select | Nombre de la prop que trae opciones dinámicas           |
| `optionLabel` | `function` | Solo select dinámico | `(item) => string` para construir el label  |
| `optionValue` | `string`   | Solo select dinámico | Propiedad que se usa como value (ej. `'id'`)  |
| `icon`        | `string`   | Solo date/time | Icono del botón picker (ej. `'event'`, `'alarm'`)  |
| `transform`   | `function` | No          | Se aplica al valor antes de emitir (`v => Number(v)`)   |

---

## Paso 2 — Crea los archivos de configuración

### `src/config/forms/alumnoFields.js`

```js
export const alumnoFields = [
  { key: 'nombre',    label: 'Nombre',   type: 'text'  },
  { key: 'apellidos', label: 'Apellidos', type: 'text'  },
  { key: 'email',     label: 'Email',    type: 'email' },
]
```

### `src/config/forms/profesorFields.js`

```js
export const profesorFields = [
  { key: 'nombre',     label: 'Nombre',     type: 'text'  },
  { key: 'apellidos',  label: 'Apellidos',  type: 'text'  },
  { key: 'email',      label: 'Email',      type: 'email' },
  { key: 'asignatura', label: 'Asignatura', type: 'text'  },
]
```

### `src/config/forms/salaFields.js`

```js
export const salaFields = [
  { key: 'nombre_sala',   label: 'Nombre sala', type: 'text'   },
  { key: 'capacidad_max', label: 'Capacidad',   type: 'number',
    transform: (v) => Number(v) },
]
```

### `src/config/forms/claseFields.js`

Este es el más complejo porque tiene selects dinámicos y date/time pickers:

```js
export const claseFields = [
  {
    key:   'nombre_clase',
    label: 'Nombre de la clase',
    type:  'text',
  },
  {
    key:   'aforo_max',
    label: 'Aforo máximo',
    type:  'number',
    transform: (v) => Number(v),
  },
  {
    key:     'estado',
    label:   'Estado',
    type:    'select',
    default: 'programada',
    options: [
      { value: 'programada', label: 'Programada'  },
      { value: 'cancelada',  label: 'Cancelada'   },
      { value: 'finalizada', label: 'Finalizada'  },
    ],
  },
  {
    key:         'id_profesor',
    label:       'Profesor',
    type:        'select',
    optionsProp: 'profesores',                              // nombre de la prop
    optionLabel: (p) => `${p.nombre} ${p.apellidos} - ${p.asignatura}`,
    optionValue: 'id',
  },
  {
    key:         'id_sala',
    label:       'Sala',
    type:        'select',
    optionsProp: 'salas',
    optionLabel: (s) => `${s.nombre_sala} - Capacidad ${s.capacidad_max}`,
    optionValue: 'id',
  },
  {
    key:   'fecha',
    label: 'Fecha',
    type:  'date',
    icon:  'event',
    transform: (v) => (typeof v === 'string' ? v.replace(/\//g, '-') : ''),
  },
  {
    key:   'hora_inicio',
    label: 'Hora inicio',
    type:  'time',
    icon:  'alarm',
  },
  {
    key:   'hora_fin',
    label: 'Hora fin',
    type:  'time',
    icon:  'alarm_off',
  },
]
```

---

## Paso 3 — Crea el componente genérico `EntityForm.vue`

```vue
<!-- src/components/common/EntityForm.vue -->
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
  // Props adicionales para selects dinámicos (profesores, salas, etc.)
  // Se pasan como $attrs y se acceden con extraProps
  extraProps: {
    type: Object,
    default: () => ({}),
  },
})

const emit = defineEmits(['submit', 'cancel'])

// Construye el objeto form inicial a partir de los campos
function buildEmptyForm() {
  return Object.fromEntries(
    props.fields.map((f) => [f.key, f.default ?? ''])
  )
}

const form = reactive(buildEmptyForm())

// Rellena el form cuando llega un item a editar
watch(
  () => props.editingItem,
  (item) => {
    for (const field of props.fields) {
      if (item) {
        let value = item[field.key] ?? field.default ?? ''
        // Aplica transform al cargar si existe (ej. normalizar fecha)
        if (field.type === 'date' && field.transform) {
          value = field.transform(value)
        }
        form[field.key] = value
      } else {
        form[field.key] = field.default ?? ''
      }
    }
  },
  { immediate: true }
)

// Construye las opciones para un select dinámico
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
    payload[field.key] = field.transform
      ? field.transform(form[field.key])
      : form[field.key]
  }
  emit('submit', payload)
}

// Campos que usan picker (date/time) para mostrar chips
const pickerFields = computed(() =>
  props.fields.filter((f) => f.type === 'date' || f.type === 'time')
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

          <!-- Renderiza cada campo según su type -->
          <template v-for="field in fields" :key="field.key">

            <!-- Inputs normales: text, email, number -->
            <q-input
              v-if="['text', 'email', 'number'].includes(field.type)"
              v-model="form[field.key]"
              :label="field.label"
              :type="field.type"
              outlined
            />

            <!-- Select (estático o dinámico) -->
            <q-select
              v-else-if="field.type === 'select'"
              v-model="form[field.key]"
              :label="field.label"
              :options="getOptions(field)"
              outlined
              emit-value
              map-options
            />

            <!-- Date y Time: solo muestran el chip; el picker está abajo -->
          </template>
        </div>

        <!-- Chips que muestran los valores de date/time seleccionados -->
        <div v-if="pickerFields.length" class="flex justify-start q-gutter-md q-mt-xs">
          <template v-for="field in pickerFields" :key="field.key + '_chip'">
            <q-chip
              v-if="form[field.key]"
              color="black"
              text-color="white"
              :icon="field.icon"
            >
              {{ field.label.toUpperCase() }}: {{ form[field.key] }}
            </q-chip>
          </template>
        </div>

        <!-- Botones picker para date/time -->
        <div v-if="pickerFields.length" class="row q-gutter-sm justify-center q-mt-lg">
          <template v-for="field in pickerFields" :key="field.key + '_btn'">
            <q-btn :icon="field.icon" round color="primary">
              <q-popup-proxy cover transition-show="scale" transition-hide="scale">
                <q-date
                  v-if="field.type === 'date'"
                  v-model="form[field.key]"
                  mask="YYYY-MM-DD"
                >
                  <div class="row items-center justify-end q-gutter-sm">
                    <q-btn label="Cancelar" color="primary" flat v-close-popup />
                    <q-btn label="OK" color="primary" flat v-close-popup />
                  </div>
                </q-date>

                <q-time
                  v-else-if="field.type === 'time'"
                  v-model="form[field.key]"
                >
                  <div class="row items-center justify-end q-gutter-sm">
                    <q-btn label="Cancelar" color="primary" flat v-close-popup />
                    <q-btn label="OK" color="primary" flat v-close-popup />
                  </div>
                </q-time>
              </q-popup-proxy>
            </q-btn>
          </template>
        </div>

        <!-- Botones de acción -->
        <div class="row q-gutter-sm justify-center q-mt-md">
          <q-btn
            type="submit"
            color="primary"
            :label="submitLabel"
            :loading="loading"
          />
          <q-btn
            v-if="editingItem"
            flat
            label="Cancelar"
            @click="$emit('cancel')"
          />
        </div>
      </q-form>
    </q-card-section>
  </q-card>
</template>
```

---

## Paso 4 — Úsalo en las páginas

### Páginas simples: Alumnos, Profesores, Salas

```vue
<!-- AlumnosPage.vue — solo cambia la importación y el config -->
<script setup>
import EntityForm from 'src/components/common/EntityForm.vue'
import { alumnoFields } from 'src/config/forms/alumnoFields'
import { useCrud } from 'src/composables/useCrud'
import alumnosService from 'src/services/alumnos'

const {
  items, loading, editingItem,
  save, remove, edit, cancel,
} = useCrud(alumnosService, {
  createSuccess: 'Alumno creado',
  updateSuccess: 'Alumno actualizado',
  deleteSuccess: 'Alumno eliminado',
})
</script>

<template>
  <q-page padding>
    <div class="row q-col-gutter-md">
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
      <!-- ... lista de tarjetas igual que antes ... -->
    </div>
  </q-page>
</template>
```

Para `ProfesoresPage` y `SalasPage` es exactamente lo mismo: **solo cambia la importación del config y las cadenas de texto**.

### Página con selects dinámicos: Clases

```vue
<!-- ClasesPage.vue -->
<script setup>
import EntityForm from 'src/components/common/EntityForm.vue'
import { claseFields } from 'src/config/forms/claseFields'
import { useCrud } from 'src/composables/useCrud'
import clasesService from 'src/services/clases'
import profesoresService from 'src/services/profesores'
import salasService from 'src/services/salas'
import { ref, onMounted } from 'vue'

const {
  items, loading, editingItem,
  save, remove, edit, cancel,
} = useCrud(clasesService, {
  createSuccess: 'Clase creada',
  updateSuccess: 'Clase actualizada',
  deleteSuccess: 'Clase eliminada',
})

const profesores = ref([])
const salas = ref([])

onMounted(async () => {
  profesores.value = (await profesoresService.getAll()).data
  salas.value = (await salasService.getAll()).data
})
</script>

<template>
  <q-page padding>
    <div class="row q-col-gutter-md">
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
      <!-- ... lista de tarjetas ... -->
    </div>
  </q-page>
</template>
```

La diferencia clave: pasas los datos dinámicos en `:extra-props` y en el config declaraste qué prop buscar con `optionsProp`.

---

## Resumen: qué cambia por entidad

| Lo que cambia          | Dónde vive              |
|------------------------|-------------------------|
| Lista de campos        | `src/config/forms/*.js` |
| Textos del título/botón | En la página (props)   |
| Opciones de selects dinámicos | En la página (ref + onMounted) |

| Lo que **NO** cambia   | Dónde vive              |
|------------------------|-------------------------|
| Lógica de watch/reset  | `EntityForm.vue`        |
| Renderizado de inputs  | `EntityForm.vue`        |
| Pickers de fecha/hora  | `EntityForm.vue`        |
| Emit de submit         | `EntityForm.vue`        |

---

## Agregar una nueva entidad en el futuro

Solo necesitas:

1. Crear `src/config/forms/nuevaEntidadFields.js` con sus campos.
2. Crear el servicio si hace falta.
3. En la página, importar el config y pasar `fields` al componente.

No tocas `EntityForm.vue` para nada.

---

## Notas importantes

- **`transform`** en el config se aplica al emitir. Para `capacidad_max` convierte string→number; para `fecha` normaliza las barras a guiones. El componente no necesita saber nada de eso.
- **`default`** en el config define el valor inicial de cada campo cuando el form está vacío (modo "crear"). Si no se especifica, se usa `''`.
- La prop **`extraProps`** es un objeto plano que agrupa todos los datos dinámicos que puede necesitar cualquier select. El config solo declara qué clave buscar dentro de ese objeto (`optionsProp: 'profesores'`).
- Si necesitas un tipo de campo no contemplado (ej. un `textarea` o un `toggle`), solo añades el `type` al config y un bloque `v-else-if` en `EntityForm.vue`. El resto de las entidades no se ve afectado.

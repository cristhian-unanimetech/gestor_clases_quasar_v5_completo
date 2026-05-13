<script setup>
import { reactive, ref } from 'vue'
import { useRouter } from 'vue-router'
import { useQuasar } from 'quasar'
import { useAuthStore } from 'src/stores/auth'

const auth = useAuthStore()
const router = useRouter()
const $q = useQuasar()

const form = reactive({
  name: '',
  email: '',
  password: '',
  password_confirmation: '',
})
const errors = ref({})

async function submit() {
  errors.value = {}
  try {
    await auth.register(form)
    $q.notify({ type: 'positive', message: 'Cuenta creada' })
    router.push({ name: 'dashboard' })
  } catch (e) {
    if (e.response?.status === 422) {
      errors.value = e.response.data.errors
    } else {
      $q.notify({ type: 'negative', message: 'No se pudo registrar' })
    }
  }
}
</script>

<template>
  <q-form @submit.prevent="submit" class="q-gutter-md">
    <div class="text-h5 text-center q-mb-md">Crear cuenta</div>

    <q-input
      v-model="form.name"
      label="Nombre"
      :error="!!errors.name"
      :error-message="errors.name?.[0]"
      :rules="[(v) => !!v || 'Requerido']"
      lazy-rules
      outlined
    />

    <q-input
      v-model="form.email"
      type="email"
      label="Email"
      :error="!!errors.email"
      :error-message="errors.email?.[0]"
      :rules="[(v) => !!v || 'Requerido']"
      lazy-rules
      outlined
    />

    <q-input
      v-model="form.password"
      type="password"
      label="Contraseña"
      :error="!!errors.password"
      :error-message="errors.password?.[0]"
      :rules="[(v) => (v && v.length >= 8) || 'Mínimo 8 caracteres']"
      lazy-rules
      outlined
    />

    <q-input
      v-model="form.password_confirmation"
      type="password"
      label="Repetir contraseña"
      :rules="[(v) => v === form.password || 'No coinciden']"
      lazy-rules
      outlined
    />

    <q-btn
      type="submit"
      label="Registrarme"
      color="primary"
      class="full-width"
      :loading="auth.loading"
    />

    <div class="text-center q-mt-md">
      <router-link :to="{ name: 'login' }" class="text-primary">
        ¿Ya tienes cuenta? Inicia sesión
      </router-link>
    </div>
  </q-form>
</template>
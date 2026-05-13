<script setup>
import { reactive, ref } from 'vue'
import { useRouter, useRoute } from 'vue-router'
import { useQuasar } from 'quasar'
import { useAuthStore } from 'src/stores/auth'

const auth = useAuthStore()
const router = useRouter()
const route = useRoute()
const $q = useQuasar()

const form = reactive({ email: '', password: '', remember: false })
const errors = ref({})
const showPassword = ref(false)

async function submit() {
  errors.value = {}

  let user

  try {
    user = await auth.login(form)
  } catch (e) {
    if (e.response?.status === 422) {
      errors.value = e.response.data.errors
      $q.notify({ type: 'negative', message: 'Credenciales inválidas' })
    } else if (e.response?.status === 419) {
      $q.notify({ type: 'warning', message: 'Sesión caducada, recarga la página' })
    } else {
      $q.notify({
        type: 'negative',
        message: e.response?.data?.message || 'No se pudo iniciar sesión',
      })
    }

    return
  }

  $q.notify({
    type: 'positive',
    message: user?.name ? `Bienvenido ${user.name}` : 'Inicio de sesión correcto',
  })

  await router.push(route.query.redirect || { name: 'dashboard' })
}
</script>

<template>
  <q-form @submit.prevent="submit" class="q-gutter-md">
    <div class="text-h5 text-center q-mb-md">Iniciar sesión</div>

    <q-input
      v-model="form.email"
      type="email"
      label="Email"
      autocomplete="email"
      :error="!!errors.email"
      :error-message="errors.email?.[0]"
      outlined
    />

    <q-input
      v-model="form.password"
      :type="showPassword ? 'text' : 'password'"
      label="Contraseña"
      autocomplete="current-password"
      :error="!!errors.password"
      :error-message="errors.password?.[0]"
      outlined
    >
      <template v-slot:append>
        <q-icon
          :name="showPassword ? 'visibility_off' : 'visibility'"
          class="cursor-pointer"
          @click="showPassword = !showPassword"
        />
      </template>
    </q-input>

    <q-checkbox v-model="form.remember" label="Recordarme" />

    <q-btn
      type="submit"
      label="Entrar"
      color="primary"
      class="full-width"
      :loading="auth.loading"
    />

    <div class="text-center q-mt-md">
      <router-link :to="{ name: 'register' }" class="text-primary">
        ¿No tienes cuenta? Regístrate
      </router-link>
    </div>
  </q-form>
</template>

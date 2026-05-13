<script setup>
import { useQuasar } from 'quasar'
import { useAuthStore } from 'src/stores/auth'
import { ref } from 'vue'
import { useRouter } from 'vue-router'


const drawer = ref(false)

const auth = useAuthStore()
const $q = useQuasar()
const router = useRouter()

async function handleLogout() {
  try {
    await auth.logout()
    $q.notify({ type: 'positive', message: 'Sesion cerrada' })
    drawer.value = false
    await router.replace({ name: 'login' })
  } catch {
    $q.notify({ type: 'negative', message: 'No se pudo cerrar sesión' })
  }
}

//auth.fullname user?.email user?.id
</script>

<template>
  <q-layout view="lHh Lpr lFf">
    <q-header elevated>
      <q-toolbar>
        <q-btn class="q-mr-lg" round icon="menu" @click="drawer = !drawer" />
        <q-icon size="md" name="school" />
        <RouterLink to="/" class="home-link q-ml-md q-mt-xs">
          <q-toolbar-title>Gestor de clases</q-toolbar-title>
        </RouterLink>
      </q-toolbar>
    </q-header>

    <q-drawer v-model="drawer" show-if-above bordered>
      <q-list>

        <q-btn-dropdown square class="glossy" color="black" label="⚙️ Configuraciones" style="width: 299px; height: 50px;">
          <div class="row no-wrap q-pa-md">
            <div class="column">
              <div class="text-h6 q-mb-md text-bold">Información</div>
              <q-chip color="dark" text-color="white" icon="mail">{{ auth.user?.email }}</q-chip>
              <q-chip color="dark" text-color="white" icon="badge">{{ auth.user?.id }}</q-chip>
            </div>

            <q-separator vertical inset class="q-mx-lg" />

            <div class="column items-center">
              <q-avatar size="72px">
                <img style="width: 300px;" src="https://static.vecteezy.com/system/resources/previews/019/879/186/non_2x/user-icon-on-transparent-background-free-png.png" />
              </q-avatar>

              <div class="text-subtitle1 q-mt-md q-mb-xs"></div>

              <q-btn
                @click="handleLogout"
                color="primary"
                label="Salir"
                push
                size="sm"
                v-close-popup
              />
            </div>
          </div>
        </q-btn-dropdown>

        <q-item clickable v-ripple :to="{ name: 'home' }" exact>
          <q-item-section avatar>
            <q-icon color="black" name="home" />
          </q-item-section>
          <q-item-section class="text-bold text-black">Inicio</q-item-section>
        </q-item>

        <q-item clickable v-ripple :to="{ name: 'alumnos' }" exact>
          <q-item-section avatar>
            <q-icon name="school" />
          </q-item-section>
          <q-item-section class="text-bold">Alumnos</q-item-section>
        </q-item>

        <q-item clickable v-ripple :to="{ name: 'profesores' }" exact>
          <q-item-section avatar>
            <q-icon name="person" />
          </q-item-section>
          <q-item-section class="text-bold">Profesores</q-item-section>
        </q-item>

        <q-item clickable v-ripple :to="{ name: 'salas' }" exact>
          <q-item-section avatar>
            <q-icon name="meeting_room" />
          </q-item-section>
          <q-item-section class="text-bold">Salas</q-item-section>
        </q-item>

        <q-item clickable v-ripple :to="{ name: 'clases' }" exact>
          <q-item-section avatar>
            <q-icon name="event" />
          </q-item-section>
          <q-item-section class="text-bold">Clases</q-item-section>
        </q-item>

        <q-item clickable v-ripple :to="{ name: 'logs' }" exact>
          <q-item-section avatar>
            <q-icon name="history" />
          </q-item-section>
          <q-item-section class="text-bold">Logs</q-item-section>
        </q-item>

        <q-item clickable v-ripple :to="{ name: 'dashboard' }" exact>
          <q-item-section avatar>
            <q-icon name="account_circle" />
          </q-item-section>
          <q-item-section class="text-bold">Mi información</q-item-section>
        </q-item>

      </q-list>
    </q-drawer>

    <q-page-container>
      <router-view />
    </q-page-container>
  </q-layout>
</template>

<style scoped>
.home-link {
  color: inherit;
  text-decoration: none;
}
</style>

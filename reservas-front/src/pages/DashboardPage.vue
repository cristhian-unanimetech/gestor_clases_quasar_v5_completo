<script setup>
import { useAuthStore } from 'src/stores/auth'

const auth = useAuthStore()



//auth.fullname user?.email user?.id
</script>

<template>
  <q-page padding style="max-width: 500px;">
      <q-card flat bordered>
      <q-card-section class="bg-black">
        <div class="text-h6 text-white">Bienvenido, {{ auth.fullName }}</div>
      </q-card-section>

      <q-card-section>
        <strong>Email: </strong> {{ auth.user?.email }}
      </q-card-section>

      <q-card-section class="q--none">
        <strong>ID usuario: </strong> {{ auth.user?.id }}
      </q-card-section>
    </q-card>
  </q-page>
</template>

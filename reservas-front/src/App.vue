<template>
  <q-spinner-dots v-if="!auth.initialized && initializing" size="40px" class="absolute-center" />
  <router-view v-else />
</template>

<script setup>
import { ref, onMounted } from 'vue'
import { useAuthStore } from 'src/stores/auth'

const auth = useAuthStore()
const initializing = ref(true)

onMounted(async () => {
  if (!auth.initialized) {
    await auth.fetchUser()
  }
  initializing.value = false
})
</script>
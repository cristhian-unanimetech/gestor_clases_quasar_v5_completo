<script setup>

</script>

<template>
  <q-layout view="lHh Lpr lFf">
    <q-page-container>
      <q-page class="flex flex-center bg-grey-2">
        <q-card class="q-pa-lg" style="min-width: 360px; max-width: 420px;">
          <router-view />
        </q-card>
      </q-page>
    </q-page-container>
  </q-layout>
</template>
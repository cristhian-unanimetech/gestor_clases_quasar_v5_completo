<script setup>
import { useCrud } from 'src/composables/useCrud'
import { onMounted, ref } from 'vue';
import * as logsService from 'src/services/logs'
import LogCard from 'src/components/logs/LogCard.vue';

const { items, loading, load } = useCrud(logsService, {})

const byAccion = ref()
const byRegistro = ref()

function searchByAccion(value) {
    load({ accion: value })
}

function searchByRegistro(value) {
    load({ id_registro_afectado: value })
}

onMounted(() => load())
</script>

<template>
    <q-page padding class="q-ma-lg col-2">
        <div class="row items-center justify-center">
            <div class="col-12 col-md-4" >
                <q-input
                v-model="byAccion"
                outlined
                dense
                placeholder="Buscar por acción..."
                class="q-mb-lg"
                clearable
                @update:model-value="searchByAccion"
                >
                <template #prepend>
                    <q-icon name="search"/>
                </template>
                </q-input>
                

                <q-input
                v-model="byRegistro"
                outlined
                dense
                placeholder="Buscar por ID"
                class="q-mb-xl"
                clearable
                @update:model-value="searchByRegistro"
                >
                <template #prepend>
                    <q-icon name="search"/>
                </template>
                </q-input>

                <div v-if="loading" class="flex flex-center q-pa-xl">
                    <q-spinner size="40px" color="primary"/>
                </div>

                <div v-else-if="items.length === 0" class="text-grey text-center q-pa-xl">
                    No se ha registrado ningún log.
                </div>

                <div v-else class="q-gutter-md">
                    <LogCard 
                    v-for="log in items"
                    :key="log.id"
                    :log="log"
                    />
                </div>
            </div>
        </div>
    </q-page>
</template>

<style scoped></style>

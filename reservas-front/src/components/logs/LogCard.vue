<script setup>
defineProps({
    log: {
        type: Object,
        required: true,
    }
})
</script>

<template>
    <q-card>
        <q-card-section>
            <q-badge outline color="primary" class="q-mb-md">{{ log.accion }}</q-badge>
            <div class="row items-center justify-beetwen">
                <div>
                    <div class="text-h7 q-mb-md">
                        <q-icon name="arrow_circle_right"></q-icon>
                        {{ log.descripcion }}
                    </div>

                    <div class="text-caption"><strong>Colección afectada: </strong>{{ log.coleccion_afectada }}</div>
                    <div class="text-caption"><strong>Fecha: </strong>{{ log.fecha }}</div>
                    <div class="text-caption"><strong>ID responsable: </strong>{{ log.id_entidad_responsable }}</div>
                    <div class="text-caption"><strong>ID registro afectado: </strong>{{ log.id_registro_afectado }}</div>
                </div>
            </div>
        </q-card-section>
    </q-card>
</template>

<style scoped></style>
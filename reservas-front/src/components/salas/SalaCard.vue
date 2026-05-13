<script setup>
defineProps({
    sala: {
        type: Object,
        required: true,
    }
})

defineEmits(['edit', 'remove'])
</script>

<template>
    <q-card>
        <q-card-section>
            <div class="row items-center justify-between">
                <div>
                    <div class="text-h6">{{ sala.nombre_sala }}</div>
                    <div class="text-caption text-grey-7">Capacidad: {{ sala.capacidad_max }}</div>
                </div>

                <div class="row q-gutter-sm">
                    <q-btn
                    flat
                    round
                    icon="edit"
                    color="primary"
                    @click="$emit('edit', sala)"
                    />

                    <q-btn
                    flat
                    round
                    icon="delete"
                    color="negative"
                    @click="$emit('remove', sala.id)"
                    />
                </div>

            </div>
        </q-card-section>
    </q-card>
</template>

<style scoped></style>
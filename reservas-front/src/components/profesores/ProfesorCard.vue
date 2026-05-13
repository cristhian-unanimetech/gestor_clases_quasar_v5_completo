<script setup>
defineProps({
    profesor: {
        type: Object,
        required: true,
    },
})

defineEmits(['edit', 'remove'])
</script>

<template>
    <q-card>
        <q-card-section>
            <div class="row items-center justify-between">
                <div>
                    <div class="text-h6">{{ profesor.nombre }} {{ profesor.apellidos }}</div>
                    <div class="text-caption text-grey">{{ profesor.email }}</div>
                    <div class="text-caption">{{ profesor.asignatura }}</div>
                </div>

                <div class="row q-gutter-sm">
                    <q-btn
                    flat
                    round
                    icon="edit"
                    color="primary"
                    @click="$emit('edit', profesor)"
                    />

                    <q-btn
                    flat
                    round
                    icon="delete"
                    color="negative"
                    @click="$emit('remove', profesor.id)"
                    />
                </div>
            </div>
        </q-card-section>
    </q-card>
</template>

<style scoped></style>
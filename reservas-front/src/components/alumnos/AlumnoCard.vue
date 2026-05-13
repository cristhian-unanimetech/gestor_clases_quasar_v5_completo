<script setup>
defineProps({
    alumno: {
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
                    <div class="text-h6">{{ alumno.nombre }} {{ alumno.apellidos }}</div>
                    <div class="text-caption text-grey">{{ alumno.email }}</div>
                </div>

                <div class="row q-gutter-sm">
                    <q-btn
                    flat
                    round
                    icon="edit"
                    color="primary"
                    @click="$emit('edit', alumno)"
                    />

                    <q-btn
                    flat
                    round
                    icon="delete"
                    color="negative"
                    @click="$emit('remove', alumno.id)"
                    />
                </div>
            </div>
        </q-card-section>
    </q-card>
</template>

<style></style>
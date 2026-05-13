export const salaFields = [
    { key: 'nombre_sala', label: 'Nombre sala', type: 'text' },
    { key: 'capacidad_max', label: 'Capacidad', type: 'number',
        transform: (v) => Number(v) },
]
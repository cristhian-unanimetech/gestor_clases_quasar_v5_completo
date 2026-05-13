export const claseFields = [
  {
    key:   'nombre_clase',
    label: 'Nombre de la clase',
    type:  'text',
  },
  {
    key:   'aforo_max',
    label: 'Aforo máximo',
    type:  'number',
    transform: (v) => Number(v),
  },
  {
    key:     'estado',
    label:   'Estado',
    type:    'select',
    default: 'programada',
    options: [
      { value: 'programada', label: 'Programada'  },
      { value: 'cancelada',  label: 'Cancelada'   },
      { value: 'finalizada', label: 'Finalizada'  },
    ],
  },
  {
    key:         'id_profesor',
    label:       'Profesor',
    type:        'select',
    optionsProp: 'profesores',                              // nombre de la prop
    optionLabel: (p) => `${p.nombre} ${p.apellidos} - ${p.asignatura}`,
    optionValue: 'id',
  },
  {
    key:         'id_sala',
    label:       'Sala',
    type:        'select',
    optionsProp: 'salas',
    optionLabel: (s) => `${s.nombre_sala} - Capacidad ${s.capacidad_max}`,
    optionValue: 'id',
  },
  {
    key:           'fecha',
    label:         'Fecha',
    type:          'date',
    icon:          'event',
    loadTransform: (v) => (typeof v === 'string' ? v.replace(/\//g, '-') : ''),
  },
  {
    key:   'hora_inicio',
    label: 'Hora inicio',
    type:  'time',
    icon:  'alarm',
  },
  {
    key:   'hora_fin',
    label: 'Hora fin',
    type:  'time',
    icon:  'alarm_off',
  },
]
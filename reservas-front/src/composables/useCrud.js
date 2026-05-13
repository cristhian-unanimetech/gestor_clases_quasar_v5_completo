import { ref } from 'vue'
import { Notify, Dialog } from 'quasar'
import { useApiError } from './useApiError'

export function useCrud(service, options = {}) {
  const { getErrorMessage } = useApiError()

  const items = ref([])
  const editingItem = ref(null)
  const loading = ref(false)
  const saving = ref(false)

  async function load(params = {}) {
    loading.value = true
    try {
      const response = await service.getAll(params)
      items.value = response.data.data
    } catch (error) {
      Notify.create({ type: 'negative', message: getErrorMessage(error) })
    } finally {
      loading.value = false
    }
  }

  async function save(payload) {
    saving.value = true
    try {
      if (editingItem.value) {
        await service.update(editingItem.value.id, payload)
        Notify.create({ type: 'positive', message: options.successUpdate ?? 'Actualizado correctamente' })
      } else {
        await service.create(payload)
        Notify.create({ type: 'positive', message: options.successCreate ?? 'Creado correctamente' })
      }
      editingItem.value = null
      await load()
    } catch (error) {
      Notify.create({ type: 'negative', message: getErrorMessage(error) })
    } finally {
      saving.value = false
    }
  }

  async function remove(id) {
    Dialog.create({
      title: 'Confirmar',
      message: options.deleteMessage ?? '¿Seguro que quieres eliminar este elemento?',
      cancel: true,
    }).onOk(async () => {
      try {
        await service.remove(id)
        Notify.create({ type: 'positive', message: options.successDelete ?? 'Eliminado correctamente' })
        await load()
      } catch (error) {
        Notify.create({ type: 'negative', message: getErrorMessage(error) })
      }
    })
  }

  function edit(item) {
    editingItem.value = item
  }

  function cancel() {
    editingItem.value = null
  }

  return {
    items,
    editingItem,
    loading,
    saving,
    load,
    save,
    remove,
    edit,
    cancel,
  }
}
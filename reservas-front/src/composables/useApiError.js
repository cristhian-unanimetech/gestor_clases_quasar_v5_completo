export function useApiError() {
    function getErrorMessage(error) {
        if (error.response?.data?.message) {
            return error.response.data.message
        }

        if (error.response?.data?.errors) {
            const firstError = Object.values(error.response.data.errors)[0]
            return Array.isArray(firstError) ? firstError[0] : firstError
        }

        if (error.message) {
            return error.message
        }

        return 'Ha ocurrido un error inesperado.'
    }

    return { getErrorMessage }
}
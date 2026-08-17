export const useToast = () => {
  const visible = useState('toast-visible', () => false)
  const message = useState('toast-message', () => '')
  const type = useState<'success' | 'error'>(
    'toast-type',
    () => 'success',
  )

  let timeout: ReturnType<typeof setTimeout> | null = null

  const show = (
    text: string,
    toastType: 'success' | 'error' = 'success',
  ) => {
    if (timeout) {
      clearTimeout(timeout)
    }

    message.value = text
    type.value = toastType
    visible.value = true

    timeout = setTimeout(() => {
      visible.value = false
    }, 3000)
  }

  const success = (text: string) => {
    show(text, 'success')
  }

  const error = (text: string) => {
    show(text, 'error')
  }

  const close = () => {
    visible.value = false

    if (timeout) {
      clearTimeout(timeout)
      timeout = null
    }
  }

  return {
    visible,
    message,
    type,
    success,
    error,
    close,
  }
}

export type ApiResponse<T> = {
  success: boolean
  message: string
  data: T
}

const API_BASE_URL = import.meta.env.VITE_API_URL ?? 'http://127.0.0.1:8000/api/v1'
const TOKEN_KEY = 'bookstore_token'

let unauthorizedHandler: (() => void) | null = null

export const setUnauthorizedHandler = (handler: () => void) => {
  unauthorizedHandler = handler
}

export const getStoredToken = () => localStorage.getItem(TOKEN_KEY)

export const persistToken = (token: string) => localStorage.setItem(TOKEN_KEY, token)

export const clearStoredToken = () => localStorage.removeItem(TOKEN_KEY)

export const apiRequest = async <T>(path: string, options: RequestInit = {}): Promise<ApiResponse<T>> => {
  const token = getStoredToken()
  const headers = new Headers(options.headers)
  headers.set('Content-Type', 'application/json')
  headers.set('Accept', 'application/json')

  if (token) {
    headers.set('Authorization', `Bearer ${token}`)
  }

  let response: Response

  try {
    response = await fetch(`${API_BASE_URL}${path}`, {
      ...options,
      headers,
    })
  } catch (error) {
    throw new Error(
      error instanceof Error && error.message
        ? `Cannot reach the API server at ${API_BASE_URL}. ${error.message}`
        : `Cannot reach the API server at ${API_BASE_URL}.`,
    )
  }

  if (response.status === 401 && unauthorizedHandler) {
    unauthorizedHandler()
  }

  const rawBody = await response.text()
  let payload: ApiResponse<T> | null = null

  if (rawBody) {
    try {
      payload = JSON.parse(rawBody) as ApiResponse<T>
    } catch {
      if (!response.ok) {
        const contentType = response.headers.get('content-type') ?? 'unknown content type'
        throw new Error(`Request failed (${response.status}): expected JSON but received ${contentType}.`)
      }

      throw new Error('Invalid JSON response from server.')
    }
  }

  if (!response.ok) {
    throw new Error(payload?.message || `Request failed (${response.status})`)
  }

  if (!payload) {
    throw new Error('Empty response from server.')
  }

  return payload
}

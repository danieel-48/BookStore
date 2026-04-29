import { apiRequest } from '../../../shared/utils/api'
import type { AuthUser, LoginData, LoginPayload } from '../types/auth'

export const authService = {
  login: (payload: LoginPayload) =>
    apiRequest<LoginData>('/auth/login', {
      method: 'POST',
      body: JSON.stringify(payload),
    }),
  me: () => apiRequest<AuthUser>('/auth/me'),
  logout: () =>
    apiRequest<null>('/auth/logout', {
      method: 'POST',
    }),
}

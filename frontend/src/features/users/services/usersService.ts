import { apiRequest } from '../../../shared/utils/api'
import type { User, UserPayload } from '../types/user'

type PaginatedUsers = {
  data: User[]
}

export const usersService = {
  list: () => apiRequest<PaginatedUsers>('/users'),
  create: (payload: UserPayload) =>
    apiRequest<User>('/users', {
      method: 'POST',
      body: JSON.stringify(payload),
    }),
  update: (id: number, payload: UserPayload) =>
    apiRequest<User>(`/users/${id}`, {
      method: 'PUT',
      body: JSON.stringify(payload),
    }),
  remove: (id: number) =>
    apiRequest<null>(`/users/${id}`, {
      method: 'DELETE',
    }),
}

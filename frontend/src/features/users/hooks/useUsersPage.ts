import { useState } from 'react'
import { useAuth } from '../../../app/useAuth'
import { useUsers } from './useUsers'
import type { UserPayload } from '../types/user'
import { validateLettersOnly, validateOptionalEmail } from '../../../shared/utils/validation'

const emptyUser: UserPayload = {
  name: '',
  email: '',
  password: '',
  role: 'EMPLOYEE',
}

export const useUsersPage = () => {
  const { user } = useAuth()
  const { users, createUser, removeUser } = useUsers()
  const [isModalOpen, setIsModalOpen] = useState(false)
  const [form, setForm] = useState<UserPayload>(emptyUser)
  const [submitError, setSubmitError] = useState('')

  const openModal = () => {
    setSubmitError('')
    setIsModalOpen(true)
  }

  const closeModal = () => {
    setSubmitError('')
    setIsModalOpen(false)
  }

  const updateForm = (field: keyof UserPayload, value: string) => {
    setSubmitError('')
    setForm((current) => ({ ...current, [field]: value }))
  }

  const submit = async (event: React.FormEvent<HTMLFormElement>) => {
    event.preventDefault()

    const nameError = validateLettersOnly('Name', form.name)
    if (nameError) {
      setSubmitError(nameError)
      return
    }

    const emailError = validateOptionalEmail('Email', form.email)
    if (emailError || !form.email.trim()) {
      setSubmitError(emailError || 'Email is required.')
      return
    }

    if (!form.password?.trim()) {
      setSubmitError('Password is required.')
      return
    }

    if (form.password.trim().length < 6) {
      setSubmitError('Password must be at least 6 characters.')
      return
    }

    const payload: UserPayload = {
      name: form.name.trim(),
      email: form.email.trim(),
      password: form.password.trim(),
      role: form.role,
    }

    try {
      await createUser(payload)
      setForm(emptyUser)
      setSubmitError('')
      setIsModalOpen(false)
    } catch (error) {
      setSubmitError(error instanceof Error ? error.message : 'Failed to create user.')
    }
  }

  return {
    currentUser: user,
    users,
    isModalOpen,
    form,
    submitError,
    openModal,
    closeModal,
    updateForm,
    submit,
    removeUser,
  }
}

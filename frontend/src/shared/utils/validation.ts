const LETTERS_REGEX = /^[\p{L}\s'.-]+$/u
const PHONE_REGEX = /^\d{10}$/
const EMAIL_REGEX = /^[^\s@]+@[^\s@]+\.[^\s@]+$/
const DECIMAL_REGEX = /^\d+(\.\d{1,2})?$/
const INTEGER_REGEX = /^\d+$/
const TITLE_REGEX = /^[\p{L}\d\s'.:,()\-]+$/u

export const isValidEmail = (value: string) => EMAIL_REGEX.test(value.trim())

export const isLettersOnly = (value: string) => LETTERS_REGEX.test(value.trim())

export const isValidPhone = (value: string) => PHONE_REGEX.test(value.trim())

export const isValidDecimal = (value: string) => DECIMAL_REGEX.test(value.trim())

export const isValidInteger = (value: string) => INTEGER_REGEX.test(value.trim())

export const isValidBookTitle = (value: string) => TITLE_REGEX.test(value.trim())

export const validateRequiredText = (label: string, value: string) => {
  if (!value.trim()) {
    return `${label} is required.`
  }

  return ''
}

export const validateLettersOnly = (label: string, value: string) => {
  const required = validateRequiredText(label, value)

  if (required) {
    return required
  }

  if (!isLettersOnly(value)) {
    return `${label} must contain only letters.`
  }

  return ''
}

export const validateOptionalEmail = (label: string, value: string) => {
  if (!value.trim()) {
    return ''
  }

  if (!isValidEmail(value)) {
    return `${label} must be a valid email address.`
  }

  return ''
}

export const validateOptionalPhone = (label: string, value: string) => {
  if (!value.trim()) {
    return ''
  }

  if (!isValidPhone(value)) {
    return `${label} must contain exactly 10 numbers.`
  }

  return ''
}

export const validateBookTitle = (value: string) => {
  const required = validateRequiredText('Title', value)

  if (required) {
    return required
  }

  if (!isValidBookTitle(value)) {
    return 'Title contains invalid characters.'
  }

  return ''
}
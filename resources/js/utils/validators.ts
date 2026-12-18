export const normalizePhone = (value: string): string => value.replace(/[\s\-()]/g, '')
export const isValidPhone = (value: string): boolean => /^\+375\d{9}$/.test(normalizePhone(value))
export const isValidEmail = (value: string): boolean => /^[^@\s]+@[^@\s]+\.[A-Za-z]{2,}$/.test(value.trim())
export const PHONE_HINT = 'Телефон должен быть в формате +375xxXXXXXXX.'
export const EMAIL_HINT = 'Введите корректный e-mail, например name@gmail.com.'

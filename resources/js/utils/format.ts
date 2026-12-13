export const parsePrice = (value: string | number): number =>
  typeof value === 'number' ? value : parseInt(String(value).replace(/\D/g, '')) || 0

export const fmt = (n: number): string => `${n.toLocaleString('ru-RU')} BYN`

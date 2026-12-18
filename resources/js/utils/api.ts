const TOKEN_KEY = 'token'

export const getToken = () => localStorage.getItem(TOKEN_KEY)

export class ApiError extends Error {
    status: number
    errors: Record<string, string[]>

    constructor(message: string, status: number, errors: Record<string, string[]> = {}) {
        super(message)
        this.status = status
        this.errors = errors
    }
}

interface ApiOptions {
    method?: string
    body?: unknown
}

export async function api<T = any>(path: string, options: ApiOptions = {}): Promise<T> {
    const headers: Record<string, string> = { Accept: 'application/json' }
    const isForm = options.body instanceof FormData
    if (options.body !== undefined && !isForm) headers['Content-Type'] = 'application/json'

    const token = getToken()
    if (token) headers.Authorization = `Bearer ${token}`

    const response = await fetch(`/api${path}`, {
        method: options.method ?? 'GET',
        headers,
        body: options.body === undefined ? undefined : isForm ? (options.body as FormData) : JSON.stringify(options.body),
    })

    const data = await response.json().catch(() => ({}))

    if (!response.ok) {
        const errors: Record<string, string[]> = data.errors ?? {}
        const firstError = Object.values(errors).flat()[0]
        throw new ApiError(firstError ?? data.message ?? `Ошибка сервера: ${response.status}`, response.status, errors)
    }

    return data as T
}

export function saveSession(token: string, user: { name: string; last_name?: string | null; role?: string }) {
    localStorage.setItem(TOKEN_KEY, token)
    localStorage.setItem('userRole', user.role ?? 'user')
    localStorage.setItem('userName', `${user.name} ${user.last_name ?? ''}`.trim())
}

export function clearSession() {
    localStorage.removeItem(TOKEN_KEY)
    localStorage.removeItem('userRole')
    localStorage.removeItem('userName')
}

export async function logout() {
    try {
        if (getToken()) await api('/logout', { method: 'POST' })
    } catch {
    }
    clearSession()
}

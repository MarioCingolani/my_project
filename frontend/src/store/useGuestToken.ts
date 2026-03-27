const KEY = 'guest-token'

export function getGuestToken(): string {
    const existing = localStorage.getItem(KEY)

    if (existing) return existing

    const token = crypto.randomUUID()
    localStorage.setItem(KEY, token)

    return token
}

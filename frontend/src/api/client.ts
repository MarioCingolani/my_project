/*import { getGuestToken } from '../store/useGuestToken'
import type { CartResponse, ProductCard, ProductDetail } from '../types'

const API = '/api'

async function request<T>(url: string, options: RequestInit = {}): Promise<T> {
    const headers = new Headers(options.headers ?? {})
    headers.set('X-Guest-Token', getGuestToken())

    if (options.body) {
        headers.set('Content-Type', 'application/json')
    }

    const res = await fetch(`${API}${url}`, {
        ...options,
        headers,
    })

    if (!res.ok) {
        let message = `Errore API (${res.status})`

        try {
            const payload = await res.json()
            message = payload.message ?? message
        } catch {
            //
        }

        throw new Error(message)
    }

    return res.json() as Promise<T>
}

export const api = {
    getProducts: () => request<ProductCard[]>('/products'),
    getProduct: (id: number) => request<ProductDetail>(`/products/${id}`),
    getCart: () => request<CartResponse>('/cart'),
    addToCart: (productId: number, quantity = 1) =>
        request<CartResponse>('/cart/items', {
            method: 'POST',
            body: JSON.stringify({ productId, quantity }),
        }),
    updateCartItem: (productId: number, quantity: number) =>
        request<CartResponse>(`/cart/items/${productId}`, {
            method: 'PATCH',
            body: JSON.stringify({ quantity }),
        }),
    deleteCartItem: (productId: number) =>
        request<CartResponse>(`/cart/items/${productId}`, {
            method: 'DELETE',
        }),
}
*/
import { getGuestToken } from '../store/useGuestToken'
import type { CartResponse, ProductCard, ProductDetail } from '../types'

const API = '/api'

async function request<T>(url: string, options: RequestInit = {}): Promise<T> {
    const headers = new Headers(options.headers ?? {})
    headers.set('X-Guest-Token', getGuestToken())

    if (options.body) {
        headers.set('Content-Type', 'application/json')
    }

    const res = await fetch(`${API}${url}`, {
        ...options,
        headers,
    })

    if (!res.ok) {
        let message = `Errore API (${res.status})`

        try {
            const payload = await res.json()
            message = payload.message ?? message
        } catch {
            //
        }

        throw new Error(message)
    }

    return res.json() as Promise<T>
}

export const api = {
    getProducts: () => request<ProductCard[]>('/products'),
    getProduct: (id: number) => request<ProductDetail>(`/products/${id}`),
    getCart: () => request<CartResponse>('/cart'),
    addToCart: (productId: number, quantity = 1) =>
        request<CartResponse>('/cart/items', {
            method: 'POST',
            body: JSON.stringify({ productId, quantity }),
        }),
    updateCartItem: (productId: number, quantity: number) =>
        request<CartResponse>(`/cart/items/${productId}`, {
            method: 'PATCH',
            body: JSON.stringify({ quantity }),
        }),
    deleteCartItem: (productId: number) =>
        request<CartResponse>(`/cart/items/${productId}`, {
            method: 'DELETE',
        }),
}

export type ProductCard = {
    id: number
    sku: string
    name: string
    image: string
    price: number
    availableQuantity: number
}

export type QuantityPrice = {
    minQuantity: number
    maxQuantity: number | null
    unitPrice: number
}

export type ProductDetail = {
    id: number
    sku: string
    name: string
    description: string | null
    image: string
    basePrice: number
    discountType: string | null
    discountValue: number | null
    finalBasePrice: number
    availableQuantity: number
    quantityPrices: QuantityPrice[]
    relatedProducts: ProductCard[]
}

export type CartItem = {
    productId: number
    sku: string
    name: string
    image: string
    availableQuantity: number
    quantity: number
    unitPrice: number
    lineTotal: number
}

export type CartResponse = {
    guestToken: string
    items: CartItem[]
    total: number
    currency: string
}

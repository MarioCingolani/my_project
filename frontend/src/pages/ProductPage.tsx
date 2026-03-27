import { useMutation, useQuery, useQueryClient } from '@tanstack/react-query'
import { Link, useParams } from 'react-router-dom'
import { useMemo, useState } from 'react'
import { api } from '../api/client'
import { ProductCard } from '../components/ProductCard'
import type { ProductCard as ProductCardType, ProductDetail, QuantityPrice } from '../types'
import { formatPrice } from '../utils'

function getUnitPriceForQuantity(product: ProductDetail, quantity: number): number {
    const matchingRule = product.quantityPrices.find((rule: QuantityPrice) => {
        const minOk = quantity >= rule.minQuantity
        const maxOk = rule.maxQuantity === null || quantity <= rule.maxQuantity
        return minOk && maxOk
    })

    if (matchingRule) {
        return matchingRule.unitPrice
    }

    return product.finalBasePrice
}

export function ProductPage() {
    const { id } = useParams()
    const productId = Number(id)
    const [quantity, setQuantity] = useState(1)
    const queryClient = useQueryClient()

    const { data, isLoading, isError, error } = useQuery<ProductDetail>({
        queryKey: ['product', productId],
        queryFn: () => api.getProduct(productId),
        enabled: Number.isFinite(productId),
    })

    const mutation = useMutation({
        mutationFn: () => api.addToCart(productId, quantity),
        onSuccess: () => {
            void queryClient.invalidateQueries({ queryKey: ['cart'] })
            void queryClient.invalidateQueries({ queryKey: ['products'] })
            void queryClient.invalidateQueries({ queryKey: ['product', productId] })
        },
    })

    const calculatedUnitPrice = useMemo(() => {
        if (!data) return 0
        return getUnitPriceForQuantity(data, quantity)
    }, [data, quantity])

    const calculatedTotal = useMemo(() => calculatedUnitPrice * quantity, [calculatedUnitPrice, quantity])

    if (isLoading) return <p>Caricamento prodotto...</p>

    if (isError) {
        return <p>{error instanceof Error ? error.message : 'Errore nel caricamento del prodotto'}</p>
    }

    if (!data) return <p>Prodotto non trovato.</p>

    const activeQuantityRule = data.quantityPrices.find((rule) => {
        const minOk = quantity >= rule.minQuantity
        const maxOk = rule.maxQuantity === null || quantity <= rule.maxQuantity
        return minOk && maxOk
    })

    return (
        <div style={{ display: 'grid', gap: 28 }}>
            <Link to="/" style={{ color: '#4f46e5', fontWeight: 600 }}>
                ← Torna al catalogo
            </Link>

            <div
                style={{
                    display: 'grid',
                    gridTemplateColumns: '1.2fr 1fr',
                    gap: 28,
                    background: 'white',
                    padding: 24,
                    borderRadius: 24,
                    boxShadow: '0 10px 30px rgba(15,23,42,0.08)',
                }}
            >
                <img
                    src={data.image}
                    alt={data.name}
                    style={{ width: '100%', height: 460, objectFit: 'cover', borderRadius: 20 }}
                />

                <div>
                    <div
                        style={{
                            display: 'inline-block',
                            marginBottom: 12,
                            background: '#eef2ff',
                            color: '#4338ca',
                            padding: '6px 12px',
                            borderRadius: 999,
                            fontWeight: 700,
                            fontSize: 13,
                        }}
                    >
                        {data.sku}
                    </div>

                    <h1 style={{ margin: '0 0 12px', fontSize: 34 }}>{data.name}</h1>

                    <p style={{ color: '#6b7280', lineHeight: 1.6 }}>
                        {data.description ?? 'Nessuna descrizione disponibile.'}
                    </p>

                    <div style={{ margin: '22px 0' }}>
                        {data.finalBasePrice !== data.basePrice && !activeQuantityRule ? (
                            <div style={{ display: 'flex', gap: 12, alignItems: 'center' }}>
                <span style={{ fontSize: 18, color: '#6b7280', textDecoration: 'line-through' }}>
                  {formatPrice(data.basePrice)}
                </span>
                                <span style={{ fontSize: 28, fontWeight: 800 }}>
                  {formatPrice(data.finalBasePrice)}
                </span>
                            </div>
                        ) : (
                            <div style={{ fontSize: 28, fontWeight: 800 }}>
                                {formatPrice(calculatedUnitPrice)}
                            </div>
                        )}

                        {activeQuantityRule ? (
                            <div style={{ marginTop: 8, color: '#16a34a', fontWeight: 700 }}>
                                Prezzo quantità applicato per {quantity} pezzi
                            </div>
                        ) : data.discountType && data.discountValue ? (
                            <div style={{ marginTop: 8, color: '#16a34a', fontWeight: 600 }}>
                                Sconto applicato:{' '}
                                {data.discountType === 'percentage'
                                    ? `${data.discountValue}%`
                                    : formatPrice(data.discountValue)}
                            </div>
                        ) : null}
                    </div>

                    <div style={{ marginBottom: 20 }}>
                        Disponibilità: <strong>{data.availableQuantity}</strong>
                    </div>

                    <div
                        style={{
                            marginBottom: 20,
                            padding: 16,
                            borderRadius: 16,
                            background: '#f8fafc',
                            border: '1px solid #e5e7eb',
                        }}
                    >
                        <div style={{ display: 'flex', gap: 12, alignItems: 'center', marginBottom: 12 }}>
                            <label htmlFor="quantity" style={{ fontWeight: 600 }}>
                                Quantità
                            </label>

                            <input
                                id="quantity"
                                type="number"
                                min={1}
                                max={Math.max(data.availableQuantity, 1)}
                                value={quantity}
                                onChange={(e) => setQuantity(Math.max(1, Number(e.target.value) || 1))}
                                style={{ width: 90 }}
                            />
                        </div>

                        <div style={{ color: '#374151', marginBottom: 6 }}>
                            Prezzo unitario calcolato: <strong>{formatPrice(calculatedUnitPrice)}</strong>
                        </div>

                        <div style={{ color: '#111827', fontSize: 18, fontWeight: 700 }}>
                            Totale stimato: {formatPrice(calculatedTotal)}
                        </div>
                    </div>

                    <div style={{ display: 'flex', gap: 12, alignItems: 'center', marginBottom: 16 }}>
                        <button disabled={data.availableQuantity <= 0} onClick={() => mutation.mutate()}>
                            Aggiungi {quantity} al carrello
                        </button>
                    </div>

                    {mutation.isError ? (
                        <p style={{ color: 'crimson' }}>
                            {mutation.error instanceof Error ? mutation.error.message : 'Errore durante l’aggiunta'}
                        </p>
                    ) : null}

                    {data.quantityPrices.length > 0 ? (
                        <div
                            style={{
                                marginTop: 28,
                                padding: 18,
                                borderRadius: 18,
                                background: '#f8fafc',
                                border: '1px solid #e5e7eb',
                            }}
                        >
                            <h3 style={{ marginTop: 0 }}>Prezzi quantità</h3>
                            <ul style={{ paddingLeft: 18, marginBottom: 0 }}>
                                {data.quantityPrices.map((rule) => (
                                    <li key={`${rule.minQuantity}-${rule.maxQuantity ?? 'plus'}`} style={{ marginBottom: 8 }}>
                                        da {rule.minQuantity} a {rule.maxQuantity ?? '+'}: {formatPrice(rule.unitPrice)}
                                    </li>
                                ))}
                            </ul>
                        </div>
                    ) : null}
                </div>
            </div>

            {data.relatedProducts.length > 0 ? (
                <section>
                    <h2 style={{ marginBottom: 16 }}>Prodotti correlati</h2>
                    <div
                        style={{
                            display: 'grid',
                            gridTemplateColumns: 'repeat(auto-fit, minmax(250px, 1fr))',
                            gap: 22,
                        }}
                    >
                        {data.relatedProducts.map((product: ProductCardType) => (
                            <ProductCard
                                key={product.id}
                                product={product}
                                onAdd={(relatedId) => {
                                    void api.addToCart(relatedId, 1).then(() => {
                                        void queryClient.invalidateQueries({ queryKey: ['cart'] })
                                        void queryClient.invalidateQueries({ queryKey: ['products'] })
                                    })
                                }}
                            />
                        ))}
                    </div>
                </section>
            ) : null}
        </div>
    )
}
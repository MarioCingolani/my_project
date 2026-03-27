import { useMutation, useQuery, useQueryClient } from '@tanstack/react-query'
import { api } from '../api/client'
import type { CartResponse } from '../types'
import { formatPrice } from '../utils'

export function CartPage() {
    const queryClient = useQueryClient()

    const { data, isLoading, isError, error } = useQuery<CartResponse>({
        queryKey: ['cart'],
        queryFn: api.getCart,
    })

    const updateMutation = useMutation({
        mutationFn: ({ productId, quantity }: { productId: number; quantity: number }) =>
            api.updateCartItem(productId, quantity),
        onSuccess: () => {
            void queryClient.invalidateQueries({ queryKey: ['cart'] })
            void queryClient.invalidateQueries({ queryKey: ['products'] })
        },
    })

    const deleteMutation = useMutation({
        mutationFn: (productId: number) => api.deleteCartItem(productId),
        onSuccess: () => {
            void queryClient.invalidateQueries({ queryKey: ['cart'] })
            void queryClient.invalidateQueries({ queryKey: ['products'] })
        },
    })

    if (isLoading) return <p>Caricamento carrello...</p>

    if (isError) {
        return <p>{error instanceof Error ? error.message : 'Errore nel caricamento del carrello'}</p>
    }

    return (
        <div>
            <h1 className="page-title">Il tuo carrello</h1>
            <p className="page-subtitle">Modifica quantità, rimuovi articoli e controlla il totale.</p>

            {!data || data.items.length === 0 ? (
                <div
                    style={{
                        background: 'white',
                        padding: 28,
                        borderRadius: 22,
                        boxShadow: '0 10px 30px rgba(15,23,42,0.08)',
                    }}
                >
                    Il carrello è vuoto.
                </div>
            ) : (
                <div style={{ display: 'grid', gap: 18 }}>
                    {data.items.map((item) => (
                        <div
                            key={item.productId}
                            style={{
                                display: 'grid',
                                gridTemplateColumns: '120px 1fr auto auto',
                                gap: 18,
                                alignItems: 'center',
                                background: 'white',
                                borderRadius: 22,
                                padding: 18,
                                boxShadow: '0 10px 30px rgba(15,23,42,0.08)',
                            }}
                        >
                            <img
                                src={item.image}
                                alt={item.name}
                                style={{ width: 120, height: 100, objectFit: 'cover', borderRadius: 16 }}
                            />

                            <div>
                                <h3 style={{ margin: '0 0 8px' }}>{item.name}</h3>
                                <div style={{ color: '#6b7280', marginBottom: 6 }}>SKU: {item.sku}</div>
                                <div>Prezzo calcolato: <strong>{formatPrice(item.unitPrice)}</strong></div>
                                <div>Totale riga: <strong>{formatPrice(item.lineTotal)}</strong></div>
                            </div>

                            <input
                                type="number"
                                min={1}
                                value={item.quantity}
                                onChange={(e) =>
                                    updateMutation.mutate({
                                        productId: item.productId,
                                        quantity: Math.max(1, Number(e.target.value) || 1),
                                    })
                                }
                                style={{ width: 76 }}
                            />

                            <button
                                onClick={() => deleteMutation.mutate(item.productId)}
                                style={{ background: '#dc2626' }}
                            >
                                Rimuovi
                            </button>
                        </div>
                    ))}

                    <div style={{ textAlign: 'right', fontSize: 28, fontWeight: 800, marginTop: 12 }}>
                        Totale: {formatPrice(data.total)}
                    </div>
                </div>
            )}

            {updateMutation.isError ? (
                <p style={{ color: 'crimson', marginTop: 16 }}>
                    {updateMutation.error instanceof Error ? updateMutation.error.message : 'Errore aggiornamento quantità'}
                </p>
            ) : null}

            {deleteMutation.isError ? (
                <p style={{ color: 'crimson', marginTop: 16 }}>
                    {deleteMutation.error instanceof Error ? deleteMutation.error.message : 'Errore rimozione prodotto'}
                </p>
            ) : null}
        </div>
    )
}

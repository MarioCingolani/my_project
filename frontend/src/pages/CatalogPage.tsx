import { useMutation, useQuery, useQueryClient } from '@tanstack/react-query'
import { api } from '../api/client'
import { ProductCard } from '../components/ProductCard'
import type { ProductCard as ProductCardType } from '../types'

export function CatalogPage() {
    const queryClient = useQueryClient()

    const { data = [], isLoading, isError, error } = useQuery<ProductCardType[]>({
        queryKey: ['products'],
        queryFn: api.getProducts,
    })

    const mutation = useMutation({
        mutationFn: (productId: number) => api.addToCart(productId, 1),
        onSuccess: () => {
            void queryClient.invalidateQueries({ queryKey: ['cart'] })
            void queryClient.invalidateQueries({ queryKey: ['products'] })
        },
    })

    if (isLoading) return <p>Caricamento catalogo...</p>

    if (isError) {
        return <p>{error instanceof Error ? error.message : 'Errore nel caricamento del catalogo'}</p>
    }

    return (
        <div>
            <h1 className="page-title">Scopri il catalogo</h1>
            <p className="page-subtitle">
                Un’interfaccia semplice, elegante e veloce per esplorare i prodotti disponibili.
            </p>

            {mutation.isError ? (
                <p style={{ color: 'crimson', marginBottom: 16 }}>
                    {mutation.error instanceof Error ? mutation.error.message : 'Errore durante l’aggiunta al carrello'}
                </p>
            ) : null}

            <div
                style={{
                    display: 'grid',
                    gridTemplateColumns: 'repeat(auto-fit, minmax(250px, 1fr))',
                    gap: 22,
                }}
            >
                {data.map((product) => (
                    <ProductCard
                        key={product.id}
                        product={product}
                        onAdd={(productId) => mutation.mutate(productId)}
                    />
                ))}
            </div>
        </div>
    )
}

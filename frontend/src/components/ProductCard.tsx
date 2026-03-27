import { Link } from 'react-router-dom'
import type { ProductCard as ProductCardType } from '../types'
import { formatPrice } from '../utils'

type Props = {
    product: ProductCardType
    onAdd: (id: number) => void
}

export function ProductCard({ product, onAdd }: Props) {
    return (
        <div
            className="card-hover"
            style={{
                background: 'white',
                borderRadius: 22,
                overflow: 'hidden',
                boxShadow: '0 10px 30px rgba(15, 23, 42, 0.08)',
                border: '1px solid #eef2f7',
            }}
        >
            <Link to={`/products/${product.id}`}>
                <div style={{ position: 'relative' }}>
                    <img
                        src={product.image}
                        alt={product.name}
                        style={{
                            width: '100%',
                            height: 240,
                            objectFit: 'cover',
                        }}
                    />
                    <div
                        style={{
                            position: 'absolute',
                            top: 14,
                            left: 14,
                            background: 'rgba(17,24,39,0.8)',
                            color: 'white',
                            borderRadius: 999,
                            padding: '6px 10px',
                            fontSize: 12,
                            fontWeight: 700,
                        }}
                    >
                        {product.sku}
                    </div>
                </div>
            </Link>

            <div style={{ padding: 18 }}>
                <h3 style={{ margin: '0 0 8px', fontSize: 20 }}>{product.name}</h3>

                <div
                    style={{
                        display: 'flex',
                        justifyContent: 'space-between',
                        alignItems: 'center',
                        marginBottom: 14,
                    }}
                >
                    <strong style={{ fontSize: 18 }}>{formatPrice(product.price)}</strong>
                    <span style={{ color: '#6b7280', fontSize: 14 }}>
            Stock: {product.availableQuantity}
          </span>
                </div>

                <button
                    onClick={() => onAdd(product.id)}
                    disabled={product.availableQuantity <= 0}
                    style={{ width: '100%' }}
                >
                    {product.availableQuantity > 0 ? 'Aggiungi al carrello' : 'Esaurito'}
                </button>
            </div>
        </div>
    )
}

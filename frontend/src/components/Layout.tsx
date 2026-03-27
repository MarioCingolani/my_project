import { Link, Outlet } from 'react-router-dom'
import { useQuery } from '@tanstack/react-query'
import { api } from '../api/client'
import type { CartResponse } from '../types'

export function Layout() {
    const { data } = useQuery<CartResponse>({
        queryKey: ['cart'],
        queryFn: api.getCart,
    })

    const itemsCount = data?.items.reduce((sum, item) => sum + item.quantity, 0) ?? 0

    return (
        <div style={{ maxWidth: 1180, margin: '0 auto', padding: 24 }}>
            <header
                style={{
                    display: 'flex',
                    justifyContent: 'space-between',
                    alignItems: 'center',
                    padding: '18px 22px',
                    background: 'rgba(255,255,255,0.75)',
                    border: '1px solid rgba(255,255,255,0.6)',
                    borderRadius: 20,
                    backdropFilter: 'blur(12px)',
                    marginBottom: 28,
                    boxShadow: '0 10px 30px rgba(15, 23, 42, 0.06)',
                }}
            >
                <Link to="/" style={{ fontWeight: 800, fontSize: 24 }}>
                    MiniShop
                </Link>

                <nav style={{ display: 'flex', gap: 18, alignItems: 'center' }}>
                    <Link to="/">Catalogo</Link>
                    <Link to="/cart" style={{ position: 'relative', paddingRight: 8 }}>
                        Carrello
                        <span
                            style={{
                                marginLeft: 8,
                                background: '#111827',
                                color: 'white',
                                borderRadius: 999,
                                padding: '2px 8px',
                                fontSize: 12,
                                fontWeight: 700,
                            }}
                        >
              {itemsCount}
            </span>
                    </Link>
                </nav>
            </header>

            <Outlet />
        </div>
    )
}

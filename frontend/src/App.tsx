import { createBrowserRouter, RouterProvider } from 'react-router-dom'
import { Layout } from './components/Layout'
import { CatalogPage } from './pages/CatalogPage'
import { ProductPage } from './pages/ProductPage'
import { CartPage } from './pages/CartPage'

const router = createBrowserRouter([
    {
        path: '/',
        element: <Layout />,
        children: [
            { index: true, element: <CatalogPage /> },
            { path: 'products/:id', element: <ProductPage /> },
            { path: 'cart', element: <CartPage /> },
        ],
    },
])

export function App() {
    return <RouterProvider router={router} />
}

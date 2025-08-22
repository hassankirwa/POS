import type React from "react"
import type { Metadata } from "next"
import { Inter } from "next/font/google"
import "./globals.css"
import { CartProvider } from "./context/cart-context"
import { ThemeProvider } from "./context/theme-context"
import { AdminAuthProvider } from "./context/admin-auth-context"
import { AuthProvider } from "./context/auth-context"
import { ProductsProvider } from "./context/products-context"
import { OrderProvider } from "./context/order-context"
import { Toaster } from "@/components/ui/toaster"

const inter = Inter({ subsets: ["latin"] })

export const metadata: Metadata = {
  title: "POS System",
  description: "Point of Sale System",
    generator: 'v0.app'
}

export default function RootLayout({
  children,
}: Readonly<{
  children: React.ReactNode
}>) {
  return (
    <html lang="en">
      <body className={`${inter.className} bg-gray-100`}>
        <ThemeProvider>
          <AuthProvider>
            <ProductsProvider>
              <CartProvider>
                <OrderProvider>
                  <AdminAuthProvider>
                    {children}
                    <Toaster />
                  </AdminAuthProvider>
                </OrderProvider>
              </CartProvider>
            </ProductsProvider>
          </AuthProvider>
        </ThemeProvider>
      </body>
    </html>
  )
}

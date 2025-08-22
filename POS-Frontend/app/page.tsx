"use client"

import { Menu, Search, ShoppingCart, AlertCircle, RefreshCw } from "lucide-react"
import { Button } from "@/components/ui/button"
import { Input } from "@/components/ui/input"
import { Sheet, SheetContent, SheetTrigger, SheetTitle } from "@/components/ui/sheet"
import { Alert, AlertDescription } from "@/components/ui/alert"
import CartSidebar from "./components/cart-sidebar"
import CategorySidebar from "./components/category-sidebar"
import ProductGrid from "./components/product-grid"
import { useCart } from "./context/cart-context"
import { useProducts } from "./context/products-context"

export default function POSPage() {
  const { itemCount } = useCart()
  const { 
    searchQuery, 
    setSearchQuery, 
    selectedCategory, 
    setSelectedCategory,
    isLoading,
    error,
    refreshProducts
  } = useProducts()

  return (
    <div className="flex h-screen bg-gradient-to-br from-blue-50 via-white to-indigo-50">
      {/* Error Alert */}
      {error && (
        <div className="absolute top-4 left-1/2 transform -translate-x-1/2 z-50 w-96">
          <Alert variant="destructive" className="shadow-lg border-red-200 bg-red-50">
            <AlertCircle className="h-4 w-4" />
            <AlertDescription>{error}</AlertDescription>
          </Alert>
        </div>
      )}

      {/* Desktop Category Sidebar */}
      <div className="hidden w-56 md:block h-screen">
        <CategorySidebar selectedCategory={selectedCategory} onSelectCategory={setSelectedCategory} />
      </div>

      <main className="flex-1 flex h-screen flex-col overflow-hidden">
        {/* Header */}
        <header className="sticky top-0 z-20 flex items-center justify-between border-b border-blue-200 bg-white/90 backdrop-blur-md shadow-sm p-4">
          {/* Mobile Category Sheet */}
          <div className="md:hidden">
            <Sheet>
              <SheetTrigger asChild>
                <Button variant="ghost" size="icon" className="hover:bg-blue-100 text-blue-600">
                  <Menu className="h-6 w-6" />
                </Button>
              </SheetTrigger>
              <SheetContent side="left" className="w-64 p-0 bg-gradient-to-b from-blue-50 to-white border-r border-blue-200">
                <SheetTitle className="sr-only">Categories</SheetTitle>
                <CategorySidebar selectedCategory={selectedCategory} onSelectCategory={setSelectedCategory} />
              </SheetContent>
            </Sheet>
          </div>

          <h1 className="text-xl font-bold md:text-2xl bg-gradient-to-r from-blue-600 to-indigo-600 bg-clip-text text-transparent">
            Point of Sale
          </h1>

          <div className="flex items-center gap-4">
            <div className="relative hidden sm:block">
              <Search className="absolute left-2.5 top-2.5 h-4 w-4 text-blue-400" />
              <Input
                placeholder="Search products..."
                className="w-40 rounded-lg pl-9 md:w-64 border-blue-200 focus:border-blue-400 focus:ring-blue-400"
                value={searchQuery}
                onChange={(e) => setSearchQuery(e.target.value)}
              />
            </div>
            
            <Button
              variant="ghost"
              size="icon"
              onClick={() => refreshProducts()}
              disabled={isLoading}
              title="Refresh products"
              className="hover:bg-blue-100 text-blue-600"
            >
              <RefreshCw className={`h-4 w-4 ${isLoading ? 'animate-spin' : ''}`} />
            </Button>

            {/* Mobile Cart Sheet */}
            <div className="md:hidden">
              <Sheet>
                <SheetTrigger asChild>
                  <Button variant="ghost" size="icon" className="relative hover:bg-green-100 text-green-600">
                    <ShoppingCart className="h-6 w-6" />
                    {itemCount > 0 && (
                      <span className="absolute -right-1 -top-1 flex h-5 w-5 items-center justify-center rounded-full bg-gradient-to-r from-green-500 to-emerald-500 text-xs font-medium text-white shadow-lg">
                        {itemCount}
                      </span>
                    )}
                  </Button>
                </SheetTrigger>
                <SheetContent className="w-80 p-0 bg-gradient-to-b from-green-50 to-white border-l border-green-200">
                  <div className="p-4 bg-gradient-to-r from-green-600 to-emerald-600 text-white">
                    <SheetTitle className="text-lg font-bold flex items-center gap-2">
                      <ShoppingCart className="h-5 w-5" />
                      Shopping Cart
                    </SheetTitle>
                    <p className="text-green-100 text-sm mt-1">{itemCount} items</p>
                  </div>
                  <CartSidebar />
                </SheetContent>
              </Sheet>
            </div>
          </div>
        </header>

        {/* Mobile Search Bar */}
        <div className="p-4 sm:hidden bg-white/50">
          <div className="relative">
            <Search className="absolute left-2.5 top-2.5 h-4 w-4 text-blue-400" />
            <Input
              placeholder="Search products..."
              className="rounded-lg pl-9 border-blue-200 focus:border-blue-400 focus:ring-blue-400 bg-white shadow-sm"
              value={searchQuery}
              onChange={(e) => setSearchQuery(e.target.value)}
            />
          </div>
        </div>

        {/* Product Grid */}
        <div className="flex-1 overflow-auto p-4">
          <ProductGrid />
        </div>
      </main>

      {/* Desktop Cart Sidebar */}
      <div className="hidden w-80 md:block h-screen">
        <CartSidebar />
      </div>
    </div>
  )
}

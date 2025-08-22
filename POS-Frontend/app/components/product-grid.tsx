"use client"

import Image from "next/image"
import { PlusCircle, Loader2 } from "lucide-react"

import { Card, CardContent } from "@/components/ui/card"
import { useCart } from "../context/cart-context"
import { useProducts } from "../context/products-context"
import { formatCurrency } from "@/lib/utils"

export default function ProductGrid() {
  const { addToCart } = useCart()
  const { filteredProducts, isLoading } = useProducts()

  if (isLoading) {
    return (
      <div className="flex items-center justify-center h-64">
        <div className="text-center">
          <div className="mb-4 p-4 rounded-full bg-gradient-to-r from-blue-100 to-indigo-100 inline-block">
            <Loader2 className="h-8 w-8 animate-spin text-blue-600" />
          </div>
          <span className="text-blue-600 font-medium">Loading products...</span>
        </div>
      </div>
    )
  }

  return (
    <div className="grid grid-cols-2 gap-4 sm:grid-cols-3 md:grid-cols-4 xl:grid-cols-5">
      {filteredProducts.map((product) => (
        <Card
          key={product.id}
          className="overflow-hidden transition-all duration-300 hover:scale-105 hover:shadow-lg cursor-pointer group bg-white border-blue-100 hover:border-blue-300"
          onClick={() => addToCart(product)}
        >
          <div className="relative aspect-square bg-gradient-to-br from-blue-50 to-indigo-50">
            <div className="absolute inset-0 flex items-center justify-center bg-gradient-to-r from-blue-600/90 to-indigo-600/90 opacity-0 transition-all duration-300 group-hover:opacity-100 z-10">
              <div className="bg-white rounded-full p-2 shadow-lg">
                <PlusCircle className="h-6 w-6 text-blue-600" />
              </div>
            </div>
            <Image 
              src={product.image || "/placeholder.svg"} 
              alt={product.name} 
              fill 
              className="object-cover transition-transform duration-300 group-hover:scale-110" 
            />
            {product.stock_quantity <= (product.min_stock_level || 10) && product.stock_quantity > 0 && (
              <div className="absolute top-2 right-2 bg-gradient-to-r from-orange-500 to-red-500 text-white text-xs px-2 py-1 rounded-full font-medium shadow-lg">
                Low Stock
              </div>
            )}
          </div>
          <CardContent className="p-3">
            <div className="space-y-2">
              <h3 className="font-medium text-sm text-gray-800 group-hover:text-blue-700 transition-colors line-clamp-2">
                {product.name}
              </h3>
              <div className="flex items-center justify-between">
                <p className="text-base font-bold text-green-600 bg-green-50 px-2 py-1 rounded">
                  {formatCurrency(product.price)}
                </p>
                {product.stock_quantity === 0 && (
                  <span className="text-xs text-red-600 bg-red-100 px-2 py-1 rounded-full font-medium">
                    Out of Stock
                  </span>
                )}
              </div>
            </div>
          </CardContent>
        </Card>
      ))}

      {filteredProducts.length === 0 && (
        <div className="col-span-full py-12 text-center">
          <div className="bg-white rounded-lg border border-blue-200 p-8 shadow-sm max-w-md mx-auto">
            <div className="w-16 h-16 bg-gradient-to-r from-blue-100 to-indigo-100 rounded-full flex items-center justify-center mx-auto mb-4">
              <div className="w-8 h-8 bg-gradient-to-r from-blue-500 to-indigo-500 rounded-full"></div>
            </div>
            <p className="text-gray-600 font-medium">No products found</p>
            <p className="text-sm text-gray-500 mt-1">Try adjusting your search or category filter</p>
          </div>
        </div>
      )}
    </div>
  )
}

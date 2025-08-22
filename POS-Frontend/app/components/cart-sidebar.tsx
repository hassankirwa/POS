"use client"

import { useRouter } from "next/navigation"
import { Minus, Plus, ShoppingCart, Trash2 } from "lucide-react"

import { Button } from "@/components/ui/button"
import { useCart } from "../context/cart-context"
import { formatCurrency } from "@/lib/utils"

export default function CartSidebar() {
  const router = useRouter()
  const { cart, removeFromCart, updateQuantity, cartTotal, itemCount } = useCart()

  const handleCheckout = () => {
    router.push("/checkout")
  }

  return (
    <div className="flex h-full flex-col bg-gradient-to-b from-green-50 to-white border-l border-green-200">
      <div className="p-4 bg-gradient-to-r from-green-600 to-emerald-600 text-white">
        <h2 className="flex items-center text-lg font-bold">
          <ShoppingCart className="mr-2 h-5 w-5" />
          Cart
        </h2>
        <span className="text-green-100 text-sm">{itemCount} items</span>
      </div>

      <div className="flex-1 overflow-auto p-4">
        {cart.length === 0 ? (
          <div className="flex h-full flex-col items-center justify-center text-center">
            <div className="mb-4 p-4 rounded-full bg-gradient-to-r from-green-100 to-emerald-100">
              <ShoppingCart className="h-12 w-12 text-green-500" />
            </div>
            <h3 className="font-medium text-gray-700">Your cart is empty</h3>
            <p className="text-sm text-gray-500">Add items to get started</p>
          </div>
        ) : (
          <div className="space-y-3">
            {cart.map((item) => (
              <div key={item.id} className="bg-white rounded-lg border border-green-100 p-3 shadow-sm">
                <div className="flex gap-3">
                  <div className="h-12 w-12 flex-shrink-0 overflow-hidden rounded-md border border-green-200">
                    <img src={item.image || "/placeholder.svg"} alt={item.name} className="h-full w-full object-cover" />
                  </div>
                  <div className="flex flex-1 flex-col min-w-0">
                    <div className="flex justify-between items-start">
                      <h3 className="font-medium text-sm text-gray-800 truncate pr-2">{item.name}</h3>
                      <p className="font-bold text-green-600 text-sm whitespace-nowrap">
                        {formatCurrency(Number(item.price) * item.quantity)}
                      </p>
                    </div>
                    <p className="text-xs text-green-500 font-medium">
                      {formatCurrency(item.price)} each
                    </p>
                    <div className="mt-2 flex items-center justify-between">
                      <div className="flex items-center bg-green-50 rounded-lg">
                        <Button
                          variant="ghost"
                          size="sm"
                          className="h-8 w-8 p-0 hover:bg-green-100 text-green-600"
                          onClick={() => updateQuantity(item.id, item.quantity - 1)}
                        >
                          <Minus className="h-3 w-3" />
                        </Button>
                        <span className="w-8 text-center text-sm text-green-700 font-medium">
                          {item.quantity}
                        </span>
                        <Button
                          variant="ghost"
                          size="sm"
                          className="h-8 w-8 p-0 hover:bg-green-100 text-green-600"
                          onClick={() => updateQuantity(item.id, item.quantity + 1)}
                        >
                          <Plus className="h-3 w-3" />
                        </Button>
                      </div>
                      <Button
                        variant="ghost"
                        size="sm"
                        className="h-8 w-8 p-0 text-red-500 hover:bg-red-50 hover:text-red-600"
                        onClick={() => removeFromCart(item.id)}
                      >
                        <Trash2 className="h-3 w-3" />
                      </Button>
                    </div>
                  </div>
                </div>
              </div>
            ))}
          </div>
        )}
      </div>

      <div className="border-t border-green-200 p-4 bg-white">
        <div className="mb-4 space-y-2">
          <div className="flex justify-between text-gray-600">
            <p>Subtotal</p>
            <p className="font-medium">{formatCurrency(cartTotal)}</p>
          </div>
          <div className="flex justify-between font-bold text-lg text-green-600">
            <p>Total</p>
            <p>{formatCurrency(cartTotal)}</p>
          </div>
        </div>
        <Button 
          className="w-full bg-gradient-to-r from-green-500 to-emerald-500 hover:from-green-600 hover:to-emerald-600 text-white shadow-lg" 
          size="lg" 
          disabled={cart.length === 0} 
          onClick={handleCheckout}
        >
          Checkout
        </Button>
      </div>
    </div>
  )
}

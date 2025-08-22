"use client"

import { createContext, useContext, useState, type ReactNode } from "react"
import { apiClient, type Order, ApiError } from "@/lib/api"
import { useCart } from "./cart-context"

interface OrderContextType {
  currentOrder: Order | null
  isProcessing: boolean
  error: string | null
  createOrder: (data: {
    customer_name?: string
    customer_email?: string
    customer_phone?: string
    payment_method: 'cash' | 'card' | 'mpesa'
    discount_amount?: number
  }) => Promise<{ success: boolean; order?: Order; message?: string }>
  processCashPayment: (orderId: number, amountReceived: number) => Promise<{ success: boolean; message?: string }>
  processCardPayment: (orderId: number, amount: number) => Promise<{ success: boolean; message?: string }>
  initiateMpesaPayment: (orderId: number, phoneNumber: string, amount: number) => Promise<{ success: boolean; transactionId?: string; message?: string }>
  checkMpesaStatus: (transactionId: string) => Promise<{ success: boolean; status?: string; message?: string }>
  clearCurrentOrder: () => void
}

const OrderContext = createContext<OrderContextType | undefined>(undefined)

export function OrderProvider({ children }: { children: ReactNode }) {
  const [currentOrder, setCurrentOrder] = useState<Order | null>(null)
  const [isProcessing, setIsProcessing] = useState(false)
  const [error, setError] = useState<string | null>(null)
  const { cart, clearCart } = useCart()

  const createOrder = async (data: {
    customer_name?: string
    customer_email?: string
    customer_phone?: string
    payment_method: 'cash' | 'card' | 'mpesa'
    discount_amount?: number
  }) => {
    try {
      setIsProcessing(true)
      setError(null)

      if (cart.length === 0) {
        throw new Error('Cart is empty')
      }

      const orderItems = cart.map(item => ({
        product_id: item.id,
        quantity: item.quantity,
        unit_price: Number(item.price)
      }))

      const subtotal = cart.reduce((sum, item) => sum + (Number(item.price) * item.quantity), 0)
      const taxAmount = subtotal * 0.1 // 10% tax
      const discountAmount = data.discount_amount || 0

      const orderData = {
        ...data,
        items: orderItems,
        tax_amount: taxAmount,
        discount_amount: discountAmount
      }

      const response = await apiClient.createOrder(orderData)

      if (response.success) {
        setCurrentOrder(response.data)
        return { success: true, order: response.data }
      } else {
        throw new Error(response.message || 'Failed to create order')
      }
    } catch (error) {
      console.error('Error creating order:', error)
      const message = error instanceof ApiError ? error.message : 'Failed to create order'
      setError(message)
      return { success: false, message }
    } finally {
      setIsProcessing(false)
    }
  }

  const processCashPayment = async (orderId: number, amountReceived: number) => {
    try {
      setIsProcessing(true)
      setError(null)

      const order = currentOrder || { total_amount: 0 }
      const changeGiven = amountReceived - Number(order.total_amount)

      const response = await apiClient.processCashPayment(orderId, {
        amount_received: amountReceived,
        change_given: changeGiven > 0 ? changeGiven : 0
      })

      if (response.success) {
        // Clear cart after successful payment
        clearCart()
        return { success: true }
      } else {
        throw new Error(response.message || 'Payment processing failed')
      }
    } catch (error) {
      console.error('Error processing cash payment:', error)
      const message = error instanceof ApiError ? error.message : 'Payment processing failed'
      setError(message)
      return { success: false, message }
    } finally {
      setIsProcessing(false)
    }
  }

  const processCardPayment = async (orderId: number, amount: number) => {
    try {
      setIsProcessing(true)
      setError(null)

      const response = await apiClient.processCardPayment(orderId, {
        amount,
        card_type: 'visa', // Could be enhanced to capture actual card type
      })

      if (response.success) {
        // Clear cart after successful payment
        clearCart()
        return { success: true }
      } else {
        throw new Error(response.message || 'Card payment failed')
      }
    } catch (error) {
      console.error('Error processing card payment:', error)
      const message = error instanceof ApiError ? error.message : 'Card payment failed'
      setError(message)
      return { success: false, message }
    } finally {
      setIsProcessing(false)
    }
  }

  const initiateMpesaPayment = async (orderId: number, phoneNumber: string, amount: number) => {
    try {
      setIsProcessing(true)
      setError(null)

      const response = await apiClient.initiateMpesaPayment(orderId, {
        phone_number: phoneNumber,
        amount
      })

      if (response.success) {
        return { 
          success: true, 
          transactionId: response.data?.transaction_id || response.data?.id 
        }
      } else {
        throw new Error(response.message || 'M-Pesa payment initiation failed')
      }
    } catch (error) {
      console.error('Error initiating M-Pesa payment:', error)
      const message = error instanceof ApiError ? error.message : 'M-Pesa payment initiation failed'
      setError(message)
      return { success: false, message }
    } finally {
      setIsProcessing(false)
    }
  }

  const checkMpesaStatus = async (transactionId: string) => {
    try {
      const response = await apiClient.checkMpesaStatus(transactionId)

      if (response.success) {
        const status = response.data?.status
        
        if (status === 'completed' || status === 'paid') {
          // Clear cart after successful payment
          clearCart()
        }

        return { 
          success: true, 
          status,
          message: response.data?.message 
        }
      } else {
        return { 
          success: false, 
          message: response.message || 'Failed to check payment status' 
        }
      }
    } catch (error) {
      console.error('Error checking M-Pesa status:', error)
      const message = error instanceof ApiError ? error.message : 'Failed to check payment status'
      return { success: false, message }
    }
  }

  const clearCurrentOrder = () => {
    setCurrentOrder(null)
    setError(null)
  }

  return (
    <OrderContext.Provider
      value={{
        currentOrder,
        isProcessing,
        error,
        createOrder,
        processCashPayment,
        processCardPayment,
        initiateMpesaPayment,
        checkMpesaStatus,
        clearCurrentOrder,
      }}
    >
      {children}
    </OrderContext.Provider>
  )
}

export function useOrder() {
  const context = useContext(OrderContext)
  if (context === undefined) {
    throw new Error("useOrder must be used within an OrderProvider")
  }
  return context
} 
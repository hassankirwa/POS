"use client"

import { useState } from "react"
import { useRouter } from "next/navigation"
import { ArrowLeft, CreditCard, Wallet, Smartphone, Loader2 } from "lucide-react"

import { Button } from "@/components/ui/button"
import { RadioGroup, RadioGroupItem } from "@/components/ui/radio-group"
import { Label } from "@/components/ui/label"
import { Input } from "@/components/ui/input"
import { Separator } from "@/components/ui/separator"
import { Alert, AlertDescription } from "@/components/ui/alert"
import { useToast } from "@/hooks/use-toast"
import { useCart } from "../context/cart-context"
import { formatCurrency } from "@/lib/utils"

export default function CheckoutPage() {
  const router = useRouter()
  const { cart, cartTotal, clearCart } = useCart()
  const { toast } = useToast()
  const [paymentMethod, setPaymentMethod] = useState("card")
  const [mpesaPhone, setMpesaPhone] = useState("")
  const [isProcessing, setIsProcessing] = useState(false)
  const [mpesaStep, setMpesaStep] = useState<"phone" | "waiting" | "complete">("phone")

  const tax = cartTotal * 0.1
  const grandTotal = cartTotal + tax

  const validatePhoneNumber = (phone: string) => {
    // Basic Kenyan phone number validation
    const phoneRegex = /^(\+254|254|0)?[17]\d{8}$/
    return phoneRegex.test(phone.replace(/\s/g, ""))
  }

  const formatPhoneNumber = (phone: string) => {
    // Convert to standard format +254XXXXXXXXX
    const cleaned = phone.replace(/\s/g, "").replace(/^\+/, "")
    if (cleaned.startsWith("254")) {
      return `+${cleaned}`
    } else if (cleaned.startsWith("0")) {
      return `+254${cleaned.substring(1)}`
    } else if (cleaned.length === 9) {
      return `+254${cleaned}`
    }
    return phone
  }

  const simulateMpesaPayment = async (phone: string) => {
    setIsProcessing(true)
    setMpesaStep("waiting")

    try {
      // Simulate API call to M-Pesa
      await new Promise((resolve) => setTimeout(resolve, 3000))

      // Simulate random success/failure (90% success rate)
      const isSuccess = Math.random() > 0.1

      if (isSuccess) {
        setMpesaStep("complete")
        toast({
          title: "Payment Successful!",
          description: `M-Pesa payment of ${formatCurrency(grandTotal)} completed successfully.`,
        })

        // Clear cart and redirect after a short delay
        setTimeout(() => {
          clearCart()
          router.push("/success")
        }, 2000)
      } else {
        throw new Error("Payment failed")
      }
    } catch (error) {
      setIsProcessing(false)
      setMpesaStep("phone")
      toast({
        title: "Payment Failed",
        description: "M-Pesa payment could not be processed. Please try again.",
        variant: "destructive",
      })
    }
  }

  const handlePayment = async () => {
    if (paymentMethod === "mpesa") {
      if (!validatePhoneNumber(mpesaPhone)) {
        toast({
          title: "Invalid Phone Number",
          description: "Please enter a valid Kenyan phone number.",
          variant: "destructive",
        })
        return
      }

      const formattedPhone = formatPhoneNumber(mpesaPhone)
      await simulateMpesaPayment(formattedPhone)
    } else {
      // Handle other payment methods
      setIsProcessing(true)
      setTimeout(() => {
        clearCart()
        router.push("/success")
      }, 1500)
    }
  }

  if (cart.length === 0) {
    return (
      <div className="flex h-screen items-center justify-center">
        <div className="text-center">
          <h1 className="text-2xl font-bold">Your cart is empty</h1>
          <p className="mt-2 text-muted-foreground">Add some items to your cart before checkout</p>
          <Button className="mt-4" onClick={() => router.push("/")}>
            Return to POS
          </Button>
        </div>
      </div>
    )
  }

  return (
    <div className="container mx-auto max-w-4xl py-8">
      <Button variant="ghost" className="mb-6" onClick={() => router.push("/")}>
        <ArrowLeft className="mr-2 h-4 w-4" />
        Back to POS
      </Button>

      <h1 className="mb-6 text-2xl font-bold sm:text-3xl">Checkout</h1>

      <div className="grid gap-8 md:grid-cols-2">
        <div>
          <h2 className="mb-4 text-xl font-semibold">Order Summary</h2>
          <div className="rounded-lg border p-4 bg-white">
            {cart.map((item) => (
              <div key={item.id} className="mb-3 flex justify-between">
                <div>
                  <p className="font-medium">{item.name}</p>
                  <p className="text-sm text-muted-foreground">
                    {formatCurrency(Number(item.price))} × {item.quantity}
                  </p>
                </div>
                <p className="font-medium">{formatCurrency(Number(item.price) * item.quantity)}</p>
              </div>
            ))}

            <Separator className="my-4" />

            <div className="space-y-2">
              <div className="flex justify-between">
                <p>Subtotal</p>
                <p>{formatCurrency(cartTotal)}</p>
              </div>
              <div className="flex justify-between">
                <p>Tax (10%)</p>
                <p>{formatCurrency(tax)}</p>
              </div>
              <div className="flex justify-between font-bold">
                <p>Total</p>
                <p>{formatCurrency(grandTotal)}</p>
              </div>
            </div>
          </div>
        </div>

        <div>
          <h2 className="mb-4 text-xl font-semibold">Payment Method</h2>
          <div className="rounded-lg border p-4 bg-white">
            <RadioGroup value={paymentMethod} onValueChange={setPaymentMethod} disabled={isProcessing}>
              <div className="flex items-center space-x-2 rounded-md border p-3">
                <RadioGroupItem value="card" id="card" />
                <Label htmlFor="card" className="flex items-center">
                  <CreditCard className="mr-2 h-4 w-4" />
                  Credit/Debit Card
                </Label>
              </div>

              <div className="mt-3 flex items-center space-x-2 rounded-md border p-3">
                <RadioGroupItem value="cash" id="cash" />
                <Label htmlFor="cash" className="flex items-center">
                  <Wallet className="mr-2 h-4 w-4" />
                  Cash
                </Label>
              </div>

              <div className="mt-3 flex items-center space-x-2 rounded-md border p-3">
                <RadioGroupItem value="mpesa" id="mpesa" />
                <Label htmlFor="mpesa" className="flex items-center">
                  <Smartphone className="mr-2 h-4 w-4" />
                  M-Pesa Mobile Money
                </Label>
              </div>
            </RadioGroup>

            {paymentMethod === "mpesa" && (
              <div className="mt-4 space-y-4">
                {mpesaStep === "phone" && (
                  <div className="space-y-2">
                    <Label htmlFor="mpesaPhone">M-Pesa Phone Number</Label>
                    <Input
                      id="mpesaPhone"
                      type="tel"
                      placeholder="0712345678 or +254712345678"
                      value={mpesaPhone}
                      onChange={(e) => setMpesaPhone(e.target.value)}
                      disabled={isProcessing}
                    />
                    <p className="text-xs text-muted-foreground">Enter your M-Pesa registered phone number</p>
                  </div>
                )}

                {mpesaStep === "waiting" && (
                  <Alert>
                    <Smartphone className="h-4 w-4" />
                    <AlertDescription>
                      <div className="flex items-center gap-2">
                        <Loader2 className="h-4 w-4 animate-spin" />
                        <span>
                          Payment request sent to {formatPhoneNumber(mpesaPhone)}. Please check your phone and enter
                          your M-Pesa PIN to complete the payment.
                        </span>
                      </div>
                    </AlertDescription>
                  </Alert>
                )}

                {mpesaStep === "complete" && (
                  <Alert className="border-green-200 bg-green-50">
                    <Smartphone className="h-4 w-4 text-green-600" />
                    <AlertDescription className="text-green-800">
                      Payment successful! Redirecting to confirmation page...
                    </AlertDescription>
                  </Alert>
                )}
              </div>
            )}

            <Button
              className="mt-6 w-full"
              size="lg"
              onClick={handlePayment}
              disabled={isProcessing || (paymentMethod === "mpesa" && !mpesaPhone)}
            >
              {isProcessing ? (
                <>
                  <Loader2 className="mr-2 h-4 w-4 animate-spin" />
                  {paymentMethod === "mpesa" ? "Processing M-Pesa..." : "Processing..."}
                </>
              ) : (
                <>{paymentMethod === "mpesa" ? "Pay with M-Pesa" : "Complete Payment"}</>
              )}
            </Button>

            {paymentMethod === "mpesa" && (
              <div className="mt-4 rounded-lg bg-blue-50 p-3">
                <p className="text-sm text-blue-800">
                  <strong>How M-Pesa payment works:</strong>
                </p>
                <ol className="mt-2 text-xs text-blue-700 space-y-1">
                  <li>1. Enter your M-Pesa registered phone number</li>
                  <li>2. Click "Pay with M-Pesa" to send payment request</li>
                  <li>3. Check your phone for M-Pesa prompt</li>
                  <li>4. Enter your M-Pesa PIN to complete payment</li>
                </ol>
              </div>
            )}
          </div>
        </div>
      </div>
    </div>
  )
}

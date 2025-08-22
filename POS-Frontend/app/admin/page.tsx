"use client"

import { useState, useEffect } from "react"
import { LayoutDashboard, Package, BarChart3, Settings, ArrowLeft, LogOut, Menu, CreditCard, Smartphone, DollarSign, Loader2 } from "lucide-react"
import { Button } from "@/components/ui/button"
import { Badge } from "@/components/ui/badge"
import { Card, CardContent, CardDescription, CardHeader, CardTitle } from "@/components/ui/card"
import { Sheet, SheetContent, SheetTrigger, SheetTitle } from "@/components/ui/sheet"
import { useToast } from "@/hooks/use-toast"
import { apiClient, ApiError } from "@/lib/api"
import { formatCurrency } from "@/lib/utils"
import Link from "next/link"
import ProductManagement from "./components/product-management"
import SalesReports from "./components/sales-reports"
import SystemSettings from "./components/system-settings"
import { useAdminAuth } from "@/app/context/admin-auth-context"
import { cn } from "@/lib/utils"

type AdminView = "dashboard" | "products" | "reports" | "settings"

export default function AdminPage() {
  const [activeView, setActiveView] = useState<AdminView>("dashboard")
  const [sidebarOpen, setSidebarOpen] = useState(false)
  const { logout } = useAdminAuth()

  // Handle navigation from quick actions
  const handleQuickAction = (view: AdminView) => {
    setActiveView(view)
    setSidebarOpen(false)
  }

  const navigationItems = [
    { id: "dashboard", label: "Dashboard", icon: LayoutDashboard },
    { id: "products", label: "Food Management", icon: Package },
    { id: "reports", label: "Sales Reports", icon: BarChart3 },
    { id: "settings", label: "Settings", icon: Settings },
  ]

  const handleLogout = () => {
    logout()
  }

  const handleNavClick = (view: AdminView) => {
    setActiveView(view)
    setSidebarOpen(false)
  }

  const NavigationContent = () => (
    <nav className="p-4">
      <div className="space-y-2">
        {navigationItems.map((item) => {
          const Icon = item.icon
          const isActive = activeView === item.id
          return (
            <Button
              key={item.id}
              variant="ghost"
              className={cn(
                "w-full justify-start text-sm transition-all duration-200 h-10",
                isActive
                  ? "bg-gradient-to-r from-blue-500 to-indigo-500 text-white shadow-md"
                  : "text-gray-700 hover:bg-blue-50 hover:text-blue-700 hover:shadow-sm border border-transparent hover:border-blue-200"
              )}
              onClick={() => handleNavClick(item.id as AdminView)}
            >
              <div className={cn(
                "mr-3 p-1.5 rounded transition-all duration-200",
                isActive 
                  ? "bg-white/20 text-white" 
                  : "bg-blue-100 text-blue-600"
              )}>
                <Icon className="h-4 w-4" />
              </div>
              <span className="font-medium">{item.label}</span>
            </Button>
          )
        })}
      </div>
    </nav>
  )

  return (
    <div className="min-h-screen bg-gradient-to-br from-blue-50 via-white to-indigo-50">
      {/* Header */}
      <header className="sticky top-0 z-50 border-b border-blue-200 bg-white/90 backdrop-blur-md shadow-sm">
        <div className="flex h-16 items-center justify-between px-4 md:px-6">
          <div className="flex items-center gap-4">
            {/* Mobile menu button */}
            <Sheet open={sidebarOpen} onOpenChange={setSidebarOpen}>
              <SheetTrigger asChild>
                <Button variant="ghost" size="sm" className="md:hidden hover:bg-blue-100 text-blue-600">
                  <Menu className="h-4 w-4" />
                </Button>
              </SheetTrigger>
              <SheetContent side="left" className="w-64 p-0 bg-gradient-to-b from-blue-50 to-white border-r border-blue-200">
                <div className="p-4 bg-gradient-to-r from-blue-600 to-indigo-600 text-white">
                  <SheetTitle className="text-lg font-bold">Admin Menu</SheetTitle>
                  <p className="text-blue-100 text-sm mt-1">Manage your POS system</p>
                </div>
                <NavigationContent />
              </SheetContent>
            </Sheet>

            <Link href="/" className="block">
              <Button variant="ghost" size="sm" className="hover:bg-blue-100 text-blue-600">
                <ArrowLeft className="h-4 w-4 mr-2" />
                <span className="text-sm">Back to POS</span>
              </Button>
            </Link>
            <div className="h-6 w-px bg-blue-200 hidden md:block" />
            <h1 className="text-xl font-semibold bg-gradient-to-r from-blue-600 to-indigo-600 bg-clip-text text-transparent">
              Admin Dashboard
            </h1>
          </div>
          <div className="flex items-center gap-3">
            <Badge variant="secondary" className="hidden sm:inline-flex text-xs bg-gradient-to-r from-blue-100 to-indigo-100 text-blue-700 border-blue-200">
              Administrator
            </Badge>
            <Button variant="outline" size="sm" onClick={handleLogout} className="hover:bg-red-50 hover:border-red-300 hover:text-red-600 border-blue-200">
              <LogOut className="h-4 w-4 mr-2" />
              <span className="text-sm">Logout</span>
            </Button>
          </div>
        </div>
      </header>

      <div className="flex h-[calc(100vh-4rem)]">
        {/* Desktop Sidebar Navigation */}
        <aside className="hidden md:block w-64 border-r border-blue-200 bg-gradient-to-b from-blue-50 to-white">
          <div className="p-4 bg-gradient-to-r from-blue-600 to-indigo-600 text-white">
            <h2 className="text-lg font-bold">Admin Menu</h2>
            <p className="text-blue-100 text-sm mt-1">Manage your POS system</p>
          </div>
          <NavigationContent />
        </aside>

        {/* Main Content */}
        <main className="flex-1 overflow-auto p-6">
          {activeView === "dashboard" && <DashboardView onNavigate={handleQuickAction} />}
          {activeView === "products" && <ProductManagement />}
          {activeView === "reports" && <SalesReports />}
          {activeView === "settings" && <SystemSettings />}
        </main>
      </div>
    </div>
  )
}

function DashboardView({ onNavigate }: { onNavigate: (view: AdminView) => void }) {
  const [dashboardData, setDashboardData] = useState<any>(null)
  const [isLoading, setIsLoading] = useState(true)
  const [error, setError] = useState<string | null>(null)
  const { toast } = useToast()
  const { isAuthenticated } = useAdminAuth()

  useEffect(() => {
    if (isAuthenticated) {
      fetchDashboardData()
    }
  }, [isAuthenticated])

  const fetchDashboardData = async () => {
    try {
      setIsLoading(true)
      setError(null)
      
      // Check if we have a token
      const token = localStorage.getItem('admin-token')
      if (!token) {
        setError('No authentication token found')
        return
      }

      const response = await apiClient.getDashboard()
      if (response.success) {
        setDashboardData(response.data)
      } else {
        setError(response.message || 'Failed to fetch dashboard data')
      }
    } catch (error) {
      console.error('Error fetching dashboard data:', error)
      const errorMessage = error instanceof ApiError ? error.message : 'Failed to load dashboard data'
      setError(errorMessage)
      toast({
        title: "Error",
        description: errorMessage,
        variant: "destructive"
      })
    } finally {
      setIsLoading(false)
    }
  }

  if (isLoading) {
    return (
      <div className="flex items-center justify-center h-64">
        <div className="text-center">
          <Loader2 className="h-8 w-8 animate-spin mx-auto mb-4" />
          <p>Loading dashboard...</p>
        </div>
      </div>
    )
  }

  if (error) {
    return (
      <div className="flex items-center justify-center h-64">
        <div className="text-center">
          <div className="text-red-500 mb-4">
            <p className="font-semibold">Error loading dashboard</p>
            <p className="text-sm text-muted-foreground">{error}</p>
          </div>
          <Button onClick={fetchDashboardData} variant="outline">
            Try Again
          </Button>
        </div>
      </div>
    )
  }

  if (!dashboardData) {
    return (
      <div className="flex items-center justify-center h-64">
        <div className="text-center">
          <p className="text-muted-foreground">No dashboard data available</p>
        </div>
      </div>
    )
  }

  const cashPayments = dashboardData?.payment_methods?.find((p: any) => p.method === 'cash')
  const cardPayments = dashboardData?.payment_methods?.find((p: any) => p.method === 'card')
  const mpesaPayments = dashboardData?.payment_methods?.find((p: any) => p.method === 'mpesa')
  const totalPayments = (cashPayments?.total || 0) + (cardPayments?.total || 0) + (mpesaPayments?.total || 0)

  return (
    <div className="space-y-4 sm:space-y-6">
      <div className="text-center sm:text-left">
        <h2 className="text-lg sm:text-xl md:text-2xl font-bold tracking-tight bg-gradient-to-r from-blue-600 to-indigo-600 bg-clip-text text-transparent">
          Dashboard Overview
        </h2>
        <p className="text-xs sm:text-sm md:text-base text-gray-600">Welcome to your POS admin panel</p>
      </div>

      {/* Stats Cards */}
      <div className="grid gap-4 grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 xl:grid-cols-5">
        <Card className="bg-gradient-to-br from-blue-50 to-white border-blue-200 hover:shadow-lg transition-shadow">
          <CardHeader className="flex flex-row items-center justify-between space-y-0 pb-2">
            <CardTitle className="text-sm font-medium text-blue-700">Total Sales Today</CardTitle>
            <div className="p-2 bg-blue-100 rounded-lg">
              <BarChart3 className="h-4 w-4 text-blue-600" />
            </div>
          </CardHeader>
          <CardContent>
            <div className="text-2xl font-bold text-green-600">
              {formatCurrency(dashboardData?.sales?.today || 0)}
            </div>
            <p className="text-xs text-gray-600">
              {dashboardData?.sales?.daily_change >= 0 ? '+' : ''}{dashboardData?.sales?.daily_change || 0}% from yesterday
            </p>
          </CardContent>
        </Card>

        <Card className="bg-gradient-to-br from-indigo-50 to-white border-indigo-200 hover:shadow-lg transition-shadow">
          <CardHeader className="flex flex-row items-center justify-between space-y-0 pb-2">
            <CardTitle className="text-sm font-medium text-indigo-700">Orders Today</CardTitle>
            <div className="p-2 bg-indigo-100 rounded-lg">
              <Package className="h-4 w-4 text-indigo-600" />
            </div>
          </CardHeader>
          <CardContent>
            <div className="text-2xl font-bold text-indigo-600">{dashboardData?.orders?.today || 0}</div>
            <p className="text-xs text-gray-600">
              {dashboardData?.orders?.change >= 0 ? '+' : ''}{dashboardData?.orders?.change || 0}% from yesterday
            </p>
          </CardContent>
        </Card>

        <Card className="bg-gradient-to-br from-green-50 to-white border-green-200 hover:shadow-lg transition-shadow">
          <CardHeader className="flex flex-row items-center justify-between space-y-0 pb-2">
            <CardTitle className="text-sm font-medium text-green-700">Cash Payments</CardTitle>
            <div className="p-2 bg-green-100 rounded-lg">
              <DollarSign className="h-4 w-4 text-green-600" />
            </div>
          </CardHeader>
          <CardContent>
            <div className="text-2xl font-bold text-green-600">
              {formatCurrency(cashPayments?.total || 0)}
            </div>
            <p className="text-xs text-gray-600">
              {totalPayments > 0 ? Math.round(((cashPayments?.total || 0) / totalPayments) * 100) : 0}% of total
            </p>
          </CardContent>
        </Card>

        <Card className="bg-gradient-to-br from-purple-50 to-white border-purple-200 hover:shadow-lg transition-shadow">
          <CardHeader className="flex flex-row items-center justify-between space-y-0 pb-2">
            <CardTitle className="text-sm font-medium text-purple-700">Card Payments</CardTitle>
            <div className="p-2 bg-purple-100 rounded-lg">
              <CreditCard className="h-4 w-4 text-purple-600" />
            </div>
          </CardHeader>
          <CardContent>
            <div className="text-2xl font-bold text-purple-600">
              {formatCurrency(cardPayments?.total || 0)}
            </div>
            <p className="text-xs text-gray-600">
              {totalPayments > 0 ? Math.round(((cardPayments?.total || 0) / totalPayments) * 100) : 0}% of total
            </p>
          </CardContent>
        </Card>

        <Card className="bg-gradient-to-br from-orange-50 to-white border-orange-200 hover:shadow-lg transition-shadow">
          <CardHeader className="flex flex-row items-center justify-between space-y-0 pb-2">
            <CardTitle className="text-sm font-medium text-orange-700">M-Pesa Payments</CardTitle>
            <div className="p-2 bg-orange-100 rounded-lg">
              <Smartphone className="h-4 w-4 text-orange-600" />
            </div>
          </CardHeader>
          <CardContent>
            <div className="text-2xl font-bold text-orange-600">
              {formatCurrency(mpesaPayments?.total || 0)}
            </div>
            <p className="text-xs text-gray-600">
              {totalPayments > 0 ? Math.round(((mpesaPayments?.total || 0) / totalPayments) * 100) : 0}% of total
            </p>
          </CardContent>
        </Card>
      </div>

      {/* Low Stock Alert */}
      {dashboardData?.products?.low_stock > 0 && (
        <Card className="border-orange-200 bg-gradient-to-r from-orange-50 to-red-50 shadow-lg">
          <CardHeader>
            <CardTitle className="text-orange-800 text-sm sm:text-base flex items-center gap-2">
              <div className="w-2 h-2 bg-orange-500 rounded-full"></div>
              Low Stock Alert
            </CardTitle>
          </CardHeader>
          <CardContent>
            <p className="text-orange-700 text-xs sm:text-sm">
              {dashboardData.products.low_stock} products are running low on stock
            </p>
          </CardContent>
        </Card>
      )}

      {/* Quick Actions */}
      <Card className="bg-gradient-to-br from-blue-50 to-white border-blue-200 shadow-lg">
        <CardHeader>
          <CardTitle className="text-base sm:text-lg md:text-xl text-blue-700">Quick Actions</CardTitle>
          <CardDescription className="text-xs sm:text-sm text-gray-600">Common administrative tasks</CardDescription>
        </CardHeader>
        <CardContent className="flex flex-col sm:flex-row gap-3 sm:gap-4">
          <Button 
            className="w-full sm:w-auto text-xs sm:text-sm bg-gradient-to-r from-blue-500 to-indigo-500 hover:from-blue-600 hover:to-indigo-600 text-white shadow-lg" 
            onClick={() => onNavigate('products')}
          >
            <Package className="h-4 w-4 mr-2" />
            Add New Product
          </Button>
          <Button 
            variant="outline" 
            className="w-full sm:w-auto bg-transparent text-xs sm:text-sm border-blue-200 hover:bg-blue-50 hover:border-blue-300 text-blue-600" 
            onClick={() => onNavigate('reports')}
          >
            View Today's Sales
          </Button>
          <Button 
            variant="outline" 
            className="w-full sm:w-auto bg-transparent text-xs sm:text-sm border-green-200 hover:bg-green-50 hover:border-green-300 text-green-600" 
            onClick={fetchDashboardData}
          >
            Refresh Data
          </Button>
        </CardContent>
      </Card>
    </div>
  )
}

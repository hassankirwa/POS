"use client"

import { useState, useEffect } from "react"
import { Download, TrendingUp, TrendingDown, DollarSign, CreditCard, Smartphone, BarChart3, Loader2 } from "lucide-react"
import { Button } from "@/components/ui/button"
import { Card, CardContent, CardDescription, CardHeader, CardTitle } from "@/components/ui/card"
import { Select, SelectContent, SelectItem, SelectTrigger, SelectValue } from "@/components/ui/select"
import { Badge } from "@/components/ui/badge"
import { Progress } from "@/components/ui/progress"
import { ChartContainer, ChartTooltip, ChartTooltipContent } from "@/components/ui/chart"
import { BarChart, Bar, XAxis, YAxis, CartesianGrid, ResponsiveContainer, LineChart, Line } from "recharts"
import { useToast } from "@/hooks/use-toast"
import { apiClient } from "@/lib/api"
import { formatCurrency } from "@/lib/utils"

export default function SalesReports() {
  const [selectedPeriod, setSelectedPeriod] = useState<"today" | "week" | "month">("today")
  const [salesReportsData, setSalesReportsData] = useState<any>(null)
  const [isLoading, setIsLoading] = useState(true)
  const { toast } = useToast()

  useEffect(() => {
    fetchSalesReports()
  }, [selectedPeriod])

  const fetchSalesReports = async () => {
    try {
      setIsLoading(true)
      let startDate, endDate
      const now = new Date()
      
      switch (selectedPeriod) {
        case 'today':
          startDate = new Date(now.getFullYear(), now.getMonth(), now.getDate()).toISOString()
          endDate = new Date(now.getFullYear(), now.getMonth(), now.getDate(), 23, 59, 59).toISOString()
          break
        case 'week':
          const weekAgo = new Date(now)
          weekAgo.setDate(now.getDate() - 7)
          startDate = weekAgo.toISOString()
          endDate = now.toISOString()
          break
        case 'month':
          const monthAgo = new Date(now)
          monthAgo.setMonth(now.getMonth() - 1)
          startDate = monthAgo.toISOString()
          endDate = now.toISOString()
          break
        default:
          startDate = new Date(now.getFullYear(), now.getMonth(), now.getDate()).toISOString()
          endDate = new Date(now.getFullYear(), now.getMonth(), now.getDate(), 23, 59, 59).toISOString()
      }

      const response = await apiClient.getSalesReports({ start_date: startDate, end_date: endDate })
      if (response.success) {
        setSalesReportsData(response.data)
      }
    } catch (error) {
      console.error('Error fetching sales reports:', error)
      toast({
        title: "Error",
        description: "Failed to load sales reports",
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
          <p>Loading sales reports...</p>
        </div>
      </div>
    )
  }

  const paymentBreakdown = salesReportsData?.payment_breakdown || []
  const cashPayments = paymentBreakdown.find((p: any) => p.payment_method === 'cash')
  const cardPayments = paymentBreakdown.find((p: any) => p.payment_method === 'card')
  const mpesaPayments = paymentBreakdown.find((p: any) => p.payment_method === 'mpesa')
  
  const currentData = {
    total: salesReportsData?.summary?.total_sales || 0,
    orders: salesReportsData?.summary?.total_orders || 0,
    cash: cashPayments?.total || 0,
    card: cardPayments?.total || 0,
    mpesa: mpesaPayments?.total || 0,
    growth: 0 // TODO: Calculate growth from API
  }

  // Use real data or fallback to empty arrays
  const categoryData = salesReportsData?.category_data || []
  const hourlyData = salesReportsData?.hourly_sales || []
  const peakHours = salesReportsData?.peak_hours || []
  const topSellingItems = salesReportsData?.top_selling_items || []
  
  // Transform daily sales data for chart
  const dailySalesData = (salesReportsData?.daily_sales || []).map((day: any) => ({
    day: new Date(day.date).toLocaleDateString('en-US', { weekday: 'short' }),
    sales: parseFloat(day.total_sales) || 0,
    orders: parseInt(day.total_orders) || 0
  }))

  const paymentMethodData = [
    { name: "Cash", value: currentData.cash, color: "#22c55e" },
    { name: "Card", value: currentData.card, color: "#3b82f6" },
    { name: "M-Pesa", value: currentData.mpesa, color: "#f59e0b" },
  ].filter(method => method.value > 0) // Only show payment methods with transactions

  const handleExport = () => {
    // In a real app, this would generate and download a report
    console.log("Exporting sales report...")
  }

  return (
    <div className="space-y-4 sm:space-y-6">
      <div className="flex flex-col sm:flex-row sm:items-center justify-between gap-3 sm:gap-4">
        <div>
          <h2 className="text-lg sm:text-xl md:text-2xl font-bold tracking-tight">Sales Reports & Analytics</h2>
          <p className="text-xs sm:text-sm md:text-base text-muted-foreground">Analyze your business performance and trends</p>
        </div>
        <div className="flex flex-col sm:flex-row items-stretch sm:items-center gap-3 sm:gap-4">
          <Select value={selectedPeriod} onValueChange={(value: any) => setSelectedPeriod(value)}>
            <SelectTrigger className="w-full sm:w-32 text-sm">
              <SelectValue />
            </SelectTrigger>
            <SelectContent>
              <SelectItem value="today">Today</SelectItem>
              <SelectItem value="week">This Week</SelectItem>
              <SelectItem value="month">This Month</SelectItem>
            </SelectContent>
          </Select>
          <Button onClick={handleExport} className="w-full sm:w-auto text-sm">
            <Download className="h-4 w-4 mr-2" />
            Export
          </Button>
        </div>
      </div>

      {/* Key Metrics */}
      <div className="grid gap-3 sm:gap-4 grid-cols-1 xs:grid-cols-2 lg:grid-cols-4">
        <Card className="min-h-[120px] sm:min-h-[140px]">
          <CardHeader className="flex flex-row items-center justify-between space-y-0 pb-2">
            <CardTitle className="text-xs sm:text-sm md:text-base font-medium">Total Sales</CardTitle>
            <DollarSign className="h-4 w-4 text-muted-foreground" />
          </CardHeader>
          <CardContent>
            <div className="text-xl sm:text-2xl md:text-3xl font-bold">{formatCurrency(currentData.total)}</div>
            <div className="flex items-center text-xs sm:text-sm">
              {currentData.growth > 0 ? (
                <TrendingUp className="h-3 w-3 text-green-500 mr-1" />
              ) : (
                <TrendingDown className="h-3 w-3 text-red-500 mr-1" />
              )}
              <span className={currentData.growth > 0 ? "text-green-500" : "text-red-500"}>
                {Math.abs(currentData.growth)}%
              </span>
              <span className="text-muted-foreground ml-1">vs last {selectedPeriod}</span>
            </div>
          </CardContent>
        </Card>

        <Card className="min-h-[120px] sm:min-h-[140px]">
          <CardHeader className="flex flex-row items-center justify-between space-y-0 pb-2">
            <CardTitle className="text-xs sm:text-sm md:text-base font-medium">Total Orders</CardTitle>
            <BarChart3 className="h-4 w-4 text-muted-foreground" />
          </CardHeader>
          <CardContent>
            <div className="text-xl sm:text-2xl md:text-3xl font-bold">{currentData.orders}</div>
            <p className="text-xs sm:text-sm text-muted-foreground">
              Avg: {formatCurrency(currentData.orders > 0 ? currentData.total / currentData.orders : 0)} per order
            </p>
          </CardContent>
        </Card>

        <Card className="min-h-[120px] sm:min-h-[140px]">
          <CardHeader className="flex flex-row items-center justify-between space-y-0 pb-2">
            <CardTitle className="text-xs sm:text-sm md:text-base font-medium">Cash Payments</CardTitle>
            <DollarSign className="h-4 w-4 text-green-500" />
          </CardHeader>
          <CardContent>
            <div className="text-xl sm:text-2xl md:text-3xl font-bold">{formatCurrency(currentData.cash)}</div>
            <p className="text-xs sm:text-sm text-muted-foreground">
              {currentData.total > 0 ? ((currentData.cash / currentData.total) * 100).toFixed(1) : '0.0'}% of total
            </p>
          </CardContent>
        </Card>

        <Card className="min-h-[120px] sm:min-h-[140px]">
          <CardHeader className="flex flex-row items-center justify-between space-y-0 pb-2">
            <CardTitle className="text-xs sm:text-sm md:text-base font-medium">Digital Payments</CardTitle>
            <div className="flex gap-1">
              <CreditCard className="h-4 w-4 text-blue-500" />
              <Smartphone className="h-4 w-4 text-orange-500" />
            </div>
          </CardHeader>
          <CardContent>
            <div className="text-xl sm:text-2xl md:text-3xl font-bold">
              {formatCurrency(currentData.card + currentData.mpesa)}
            </div>
            <p className="text-xs sm:text-sm text-muted-foreground">
              {currentData.total > 0 ? (((currentData.card + currentData.mpesa) / currentData.total) * 100).toFixed(1) : '0.0'}% of total
            </p>
          </CardContent>
        </Card>
      </div>

      {/* Charts Row */}
      <div className="grid gap-6 grid-cols-1 lg:grid-cols-2">
        {/* Payment Methods Breakdown */}
        <Card>
          <CardHeader>
            <CardTitle className="text-base sm:text-lg">Payment Methods</CardTitle>
            <CardDescription className="text-sm sm:text-base">Revenue breakdown by payment type</CardDescription>
          </CardHeader>
          <CardContent>
            {paymentMethodData.length > 0 ? (
              <div className="space-y-4">
                {paymentMethodData.map((method) => (
                  <div key={method.name} className="space-y-2">
                    <div className="flex items-center justify-between">
                      <div className="flex items-center gap-2">
                        <div className="h-3 w-3 rounded-full" style={{ backgroundColor: method.color }} />
                        <span className="text-sm sm:text-base font-medium">{method.name}</span>
                      </div>
                      <span className="text-sm sm:text-base font-bold">{formatCurrency(method.value)}</span>
                    </div>
                    <Progress value={currentData.total > 0 ? (method.value / currentData.total) * 100 : 0} className="h-2" />
                    <p className="text-xs sm:text-sm text-muted-foreground">
                      {currentData.total > 0 ? ((method.value / currentData.total) * 100).toFixed(1) : '0.0'}% of total sales
                    </p>
                  </div>
                ))}
              </div>
            ) : (
              <div className="text-center text-muted-foreground py-8">
                <p>No payment data available for this period</p>
              </div>
            )}
          </CardContent>
        </Card>

        {/* Category Performance */}
        <Card>
          <CardHeader>
            <CardTitle className="text-base sm:text-lg">Category Performance</CardTitle>
            <CardDescription className="text-sm sm:text-base">Sales by product category</CardDescription>
          </CardHeader>
          <CardContent>
            {categoryData.length > 0 ? (
              <div className="space-y-4">
                {categoryData.map((category: any) => (
                  <div key={category.name} className="space-y-2">
                    <div className="flex items-center justify-between">
                      <div className="flex items-center gap-2">
                        <div className="h-3 w-3 rounded-full" style={{ backgroundColor: category.color }} />
                        <span className="text-sm sm:text-base font-medium">{category.name}</span>
                      </div>
                      <span className="text-sm sm:text-base font-bold">{formatCurrency(category.value)}</span>
                    </div>
                    <Progress value={category.percentage || 0} className="h-2" />
                    <p className="text-xs sm:text-sm text-muted-foreground">{category.percentage || 0}% of total sales</p>
                  </div>
                ))}
              </div>
            ) : (
              <div className="text-center text-muted-foreground py-8">
                <p>No category data available for this period</p>
              </div>
            )}
          </CardContent>
        </Card>
      </div>

      {/* Daily Sales Chart */}
      <Card>
        <CardHeader>
          <CardTitle className="text-lg sm:text-xl">Daily Sales Trend</CardTitle>
          <CardDescription className="text-sm sm:text-base">Sales performance over time</CardDescription>
        </CardHeader>
        <CardContent>
          {dailySalesData.length > 0 ? (
            <ChartContainer
              config={{
                sales: {
                  label: "Sales",
                  color: "hsl(var(--chart-1))",
                },
              }}
              className="h-[250px] sm:h-[300px]"
            >
              <ResponsiveContainer width="100%" height="100%">
                <BarChart data={dailySalesData}>
                  <CartesianGrid strokeDasharray="3 3" />
                  <XAxis dataKey="day" />
                  <YAxis />
                  <ChartTooltip content={<ChartTooltipContent />} />
                  <Bar dataKey="sales" fill="var(--color-sales)" radius={[4, 4, 0, 0]} />
                </BarChart>
              </ResponsiveContainer>
            </ChartContainer>
          ) : (
            <div className="h-[250px] flex items-center justify-center text-muted-foreground">
              <p>No sales data available for this period</p>
            </div>
          )}
        </CardContent>
      </Card>

      {/* Hourly Sales Pattern */}
      <Card>
        <CardHeader>
          <CardTitle className="text-lg sm:text-xl">Hourly Sales Pattern</CardTitle>
          <CardDescription className="text-sm sm:text-base">Sales distribution throughout the day</CardDescription>
        </CardHeader>
        <CardContent>
          {hourlyData.length > 0 ? (
            <ChartContainer
              config={{
                sales: {
                  label: "Sales",
                  color: "hsl(var(--chart-2))",
                },
              }}
              className="h-[200px] sm:h-[250px]"
            >
              <ResponsiveContainer width="100%" height="100%">
                <LineChart data={hourlyData}>
                  <CartesianGrid strokeDasharray="3 3" />
                  <XAxis dataKey="hour" />
                  <YAxis />
                  <ChartTooltip content={<ChartTooltipContent />} />
                  <Line
                    type="monotone"
                    dataKey="sales"
                    stroke="var(--color-sales)"
                    strokeWidth={2}
                    dot={{ fill: "var(--color-sales)", strokeWidth: 2, r: 4 }}
                  />
                </LineChart>
              </ResponsiveContainer>
            </ChartContainer>
          ) : (
            <div className="h-[200px] flex items-center justify-center text-muted-foreground">
              <p>No hourly data available for this period</p>
            </div>
          )}
        </CardContent>
      </Card>

      {/* Detailed Breakdown */}
      <div className="grid gap-6 grid-cols-1 md:grid-cols-2 lg:grid-cols-3">
        <Card>
          <CardHeader>
            <CardTitle className="text-base sm:text-lg">Top Selling Items</CardTitle>
          </CardHeader>
          <CardContent className="space-y-3">
            {topSellingItems.length > 0 ? (
              topSellingItems.map((item: any, index: number) => (
                <div key={item.name} className="flex items-center justify-between">
                  <div>
                    <div className="font-medium text-sm sm:text-base">{item.name}</div>
                    <div className="text-xs sm:text-sm text-muted-foreground">{item.sales} sold</div>
                  </div>
                  <div className="text-right">
                    <div className="font-medium text-sm sm:text-base">{formatCurrency(item.revenue)}</div>
                    <Badge variant="secondary" className="text-xs sm:text-sm">
                      #{index + 1}
                    </Badge>
                  </div>
                </div>
              ))
            ) : (
              <div className="text-center text-muted-foreground py-4">
                <p>No sales data available</p>
              </div>
            )}
          </CardContent>
        </Card>

        <Card>
          <CardHeader>
            <CardTitle className="text-base sm:text-lg">Peak Hours</CardTitle>
          </CardHeader>
          <CardContent className="space-y-3">
            {peakHours.length > 0 ? (
              peakHours.map((hour: any, index: number) => (
                <div key={hour.time} className="flex items-center justify-between">
                  <div>
                    <div className="font-medium text-sm sm:text-base">{hour.time}</div>
                    <div className="text-xs sm:text-sm text-muted-foreground">{hour.orders} orders</div>
                  </div>
                  <div className="text-right">
                    <div className="font-medium text-sm sm:text-base">{formatCurrency(hour.revenue)}</div>
                    <Badge variant="secondary" className="text-xs sm:text-sm">
                      #{index + 1}
                    </Badge>
                  </div>
                </div>
              ))
            ) : (
              <div className="text-center text-muted-foreground py-4">
                <p>No peak hours data available</p>
              </div>
            )}
          </CardContent>
        </Card>

        <Card>
          <CardHeader>
            <CardTitle className="text-base sm:text-lg">Payment Insights</CardTitle>
          </CardHeader>
          <CardContent className="space-y-4">
            <div className="space-y-2">
              <div className="flex justify-between text-sm sm:text-base">
                <span>Average Order Value</span>
                <span className="font-medium">{formatCurrency(currentData.orders > 0 ? currentData.total / currentData.orders : 0)}</span>
              </div>
              <div className="flex justify-between text-sm sm:text-base">
                <span>Cash Orders</span>
                <span className="font-medium">
                  {currentData.total > 0 ? Math.round((currentData.cash / currentData.total) * currentData.orders) : 0}
                </span>
              </div>
              <div className="flex justify-between text-sm sm:text-base">
                <span>Digital Orders</span>
                <span className="font-medium">
                  {currentData.total > 0 ? currentData.orders - Math.round((currentData.cash / currentData.total) * currentData.orders) : 0}
                </span>
              </div>
              <div className="flex justify-between text-sm sm:text-base">
                <span>Mpesa Adoption</span>
                <span className="font-medium">{currentData.total > 0 ? ((currentData.mpesa / currentData.total) * 100).toFixed(1) : '0.0'}%</span>
              </div>
            </div>
          </CardContent>
        </Card>
      </div>
    </div>
  )
}

"use client"

import type React from "react"

import { useState } from "react"
import {
  Save,
  Upload,
  Download,
  RefreshCw,
  Bell,
  Shield,
  CreditCard,
  FileText,
  Building,
  Palette,
  Monitor,
  Sun,
  Moon,
} from "lucide-react"
import { Button } from "@/components/ui/button"
import { Input } from "@/components/ui/input"
import { Label } from "@/components/ui/label"
import { Textarea } from "@/components/ui/textarea"
import { Card, CardContent, CardDescription, CardHeader, CardTitle } from "@/components/ui/card"
import { Switch } from "@/components/ui/switch"
import { Select, SelectContent, SelectItem, SelectTrigger, SelectValue } from "@/components/ui/select"
import { Tabs, TabsContent, TabsList, TabsTrigger } from "@/components/ui/tabs"
import { Badge } from "@/components/ui/badge"
import { Separator } from "@/components/ui/separator"
import { useToast } from "@/hooks/use-toast"
import { useTheme } from "@/app/context/theme-context"

interface BusinessSettings {
  name: string
  address: string
  phone: string
  email: string
  website: string
  logo: string
  taxId: string
}

interface ReceiptSettings {
  header: string
  footer: string
  showLogo: boolean
  showAddress: boolean
  showPhone: boolean
  showEmail: boolean
  paperSize: "80mm" | "58mm"
  fontSize: "small" | "medium" | "large"
}

interface PaymentSettings {
  acceptCash: boolean
  acceptCard: boolean
  acceptMpesa: boolean
  mpesaBusinessNumber: string
  taxRate: number
  currency: string
}

interface NotificationSettings {
  lowStockAlerts: boolean
  dailySalesReport: boolean
  weeklyReport: boolean
  monthlyReport: boolean
  emailNotifications: boolean
  smsNotifications: boolean
}

interface ThemeSettings {
  theme: "light" | "dark" | "system"
  accentColor: string
  compactMode: boolean
}

export default function SystemSettings() {
  const { toast } = useToast()
  const { theme, setTheme } = useTheme()

  const [businessSettings, setBusinessSettings] = useState<BusinessSettings>({
    name: "My Restaurant",
    address: "123 Main Street, City, State 12345",
    phone: "+1 (555) 123-4567",
    email: "info@myrestaurant.com",
    website: "www.myrestaurant.com",
    logo: "",
    taxId: "TAX123456789",
  })

  const [receiptSettings, setReceiptSettings] = useState<ReceiptSettings>({
    header: "Thank you for your purchase!",
    footer: "Visit us again soon!",
    showLogo: true,
    showAddress: true,
    showPhone: true,
    showEmail: false,
    paperSize: "80mm",
    fontSize: "medium",
  })

  const [paymentSettings, setPaymentSettings] = useState<PaymentSettings>({
    acceptCash: true,
    acceptCard: true,
    acceptMpesa: true,
    mpesaBusinessNumber: "174379",
    taxRate: 8.5,
    currency: "USD",
  })

  const [notificationSettings, setNotificationSettings] = useState<NotificationSettings>({
    lowStockAlerts: true,
    dailySalesReport: true,
    weeklyReport: true,
    monthlyReport: false,
    emailNotifications: true,
    smsNotifications: false,
  })

  const [themeSettings, setThemeSettings] = useState<ThemeSettings>({
    theme: theme,
    accentColor: "blue",
    compactMode: false,
  })

  const handleSaveSettings = (section: string) => {
    // In a real app, this would save to your backend
    toast({
      title: "Settings Saved",
      description: `${section} settings have been updated successfully.`,
    })
  }

  const handleLogoUpload = (e: React.ChangeEvent<HTMLInputElement>) => {
    const file = e.target.files?.[0]
    if (file) {
      const reader = new FileReader()
      reader.onload = (e) => {
        setBusinessSettings({
          ...businessSettings,
          logo: e.target?.result as string,
        })
      }
      reader.readAsDataURL(file)
    }
  }

  const handleExportData = () => {
    toast({
      title: "Export Started",
      description: "Your data export will be ready shortly.",
    })
  }

  const handleBackupData = () => {
    toast({
      title: "Backup Created",
      description: "System backup has been created successfully.",
    })
  }

  const handleThemeChange = (newTheme: "light" | "dark" | "system") => {
    setTheme(newTheme)
    setThemeSettings({ ...themeSettings, theme: newTheme })
    toast({
      title: "Theme Updated",
      description: `Switched to ${newTheme} theme.`,
    })
  }

  return (
    <div className="space-y-4 sm:space-y-6">
      <div>
        <h2 className="text-lg sm:text-xl md:text-2xl font-bold tracking-tight">System Settings</h2>
        <p className="text-xs sm:text-sm md:text-base text-muted-foreground">
          Configure your POS system preferences and business information
        </p>
      </div>

      <Tabs defaultValue="business" className="space-y-4 sm:space-y-6">
        <div className="overflow-x-auto">
          <TabsList className="grid w-full grid-cols-3 sm:grid-cols-6 min-w-[450px] xs:min-w-[600px] sm:min-w-0">
            <TabsTrigger value="business" className="text-xs sm:text-sm">
              Business
            </TabsTrigger>
            <TabsTrigger value="receipts" className="text-xs sm:text-sm">
              Receipts
            </TabsTrigger>
            <TabsTrigger value="payments" className="text-xs sm:text-sm">
              Payments
            </TabsTrigger>
            <TabsTrigger value="notifications" className="text-xs sm:text-sm">
              Notifications
            </TabsTrigger>
            <TabsTrigger value="theme" className="text-xs sm:text-sm">
              Theme
            </TabsTrigger>
            <TabsTrigger value="system" className="text-xs sm:text-sm">
              System
            </TabsTrigger>
          </TabsList>
        </div>

        <TabsContent value="theme" className="space-y-4 sm:space-y-6">
          <Card>
            <CardHeader>
              <CardTitle className="flex items-center gap-2 text-base sm:text-lg md:text-xl">
                <Palette className="h-4 w-4 sm:h-5 sm:w-5" />
                Theme & Appearance
              </CardTitle>
              <CardDescription className="text-xs sm:text-sm">Customize the look and feel of your POS system</CardDescription>
            </CardHeader>
            <CardContent className="space-y-4 sm:space-y-6">
              <div className="space-y-4">
                <Label className="text-sm">Theme Mode</Label>
                <div className="grid grid-cols-1 xs:grid-cols-2 sm:grid-cols-3 gap-3">
                  {[
                    { value: "light", label: "Light", icon: Sun, desc: "Light theme" },
                    { value: "dark", label: "Dark", icon: Moon, desc: "Dark theme" },
                    { value: "system", label: "System", icon: Monitor, desc: "Follow system" },
                  ].map((option) => (
                    <div
                      key={option.value}
                      className={`relative cursor-pointer rounded-lg border p-3 sm:p-4 hover:bg-accent ${
                        theme === option.value ? "border-primary bg-accent" : "border-border"
                      }`}
                      onClick={() => handleThemeChange(option.value as "light" | "dark" | "system")}
                    >
                      <div className="flex flex-col items-center space-y-2">
                        <option.icon className="h-5 w-5 sm:h-6 sm:w-6" />
                        <div className="text-center">
                          <div className="font-medium text-sm sm:text-base">{option.label}</div>
                          <div className="text-xs text-muted-foreground">{option.desc}</div>
                        </div>
                      </div>
                      {theme === option.value && (
                        <div className="absolute top-2 right-2 h-2 w-2 bg-primary rounded-full" />
                      )}
                    </div>
                  ))}
                </div>
              </div>

              <Separator />

              <div className="space-y-4">
                <Label className="text-sm">Accent Color</Label>
                <div className="grid grid-cols-3 xs:grid-cols-4 sm:grid-cols-6 gap-2">
                  {[
                    { name: "Blue", value: "blue", color: "bg-blue-500" },
                    { name: "Green", value: "green", color: "bg-green-500" },
                    { name: "Purple", value: "purple", color: "bg-purple-500" },
                    { name: "Red", value: "red", color: "bg-red-500" },
                    { name: "Orange", value: "orange", color: "bg-orange-500" },
                    { name: "Pink", value: "pink", color: "bg-pink-500" },
                  ].map((color) => (
                    <div
                      key={color.value}
                      className={`relative cursor-pointer rounded-lg border p-2 sm:p-3 hover:bg-accent ${
                        themeSettings.accentColor === color.value ? "border-primary" : "border-border"
                      }`}
                      onClick={() => setThemeSettings({ ...themeSettings, accentColor: color.value })}
                    >
                      <div className="flex flex-col items-center space-y-1">
                        <div className={`h-3 w-3 sm:h-4 sm:w-4 rounded-full ${color.color}`} />
                        <div className="text-xs">{color.name}</div>
                      </div>
                      {themeSettings.accentColor === color.value && (
                        <div className="absolute top-1 right-1 h-1.5 w-1.5 bg-primary rounded-full" />
                      )}
                    </div>
                  ))}
                </div>
              </div>

              <Separator />

              <div className="space-y-4">
                <Label className="text-sm">Display Options</Label>
                <div className="flex items-center justify-between p-3 border rounded-lg">
                  <div>
                    <Label htmlFor="compactMode" className="text-sm">Compact Mode</Label>
                    <p className="text-xs text-muted-foreground">Reduce spacing and padding for smaller screens</p>
                  </div>
                  <Switch
                    id="compactMode"
                    checked={themeSettings.compactMode}
                    onCheckedChange={(checked) => setThemeSettings({ ...themeSettings, compactMode: checked })}
                  />
                </div>
              </div>

              <Button onClick={() => handleSaveSettings("Theme")} className="w-full sm:w-auto text-sm">
                <Save className="h-4 w-4 mr-2" />
                Save Theme Settings
              </Button>
            </CardContent>
          </Card>
        </TabsContent>

        <TabsContent value="business" className="space-y-4 sm:space-y-6">
          <Card>
            <CardHeader>
              <CardTitle className="flex items-center gap-2 text-lg sm:text-xl">
                <Building className="h-5 w-5" />
                Business Information
              </CardTitle>
              <CardDescription>Update your business details and branding</CardDescription>
            </CardHeader>
            <CardContent className="space-y-4 sm:space-y-6">
              <div className="grid gap-4 md:grid-cols-2">
                <div className="space-y-2">
                  <Label htmlFor="businessName">Business Name</Label>
                  <Input
                    id="businessName"
                    value={businessSettings.name}
                    onChange={(e) => setBusinessSettings({ ...businessSettings, name: e.target.value })}
                    placeholder="Enter business name"
                  />
                </div>
                <div className="space-y-2">
                  <Label htmlFor="taxId">Tax ID / License Number</Label>
                  <Input
                    id="taxId"
                    value={businessSettings.taxId}
                    onChange={(e) => setBusinessSettings({ ...businessSettings, taxId: e.target.value })}
                    placeholder="Enter tax ID"
                  />
                </div>
              </div>

              <div className="space-y-2">
                <Label htmlFor="address">Business Address</Label>
                <Textarea
                  id="address"
                  value={businessSettings.address}
                  onChange={(e) => setBusinessSettings({ ...businessSettings, address: e.target.value })}
                  placeholder="Enter complete business address"
                  rows={3}
                />
              </div>

              <div className="grid gap-4 md:grid-cols-3">
                <div className="space-y-2">
                  <Label htmlFor="phone">Phone Number</Label>
                  <Input
                    id="phone"
                    value={businessSettings.phone}
                    onChange={(e) => setBusinessSettings({ ...businessSettings, phone: e.target.value })}
                    placeholder="Phone number"
                  />
                </div>
                <div className="space-y-2">
                  <Label htmlFor="email">Email Address</Label>
                  <Input
                    id="email"
                    type="email"
                    value={businessSettings.email}
                    onChange={(e) => setBusinessSettings({ ...businessSettings, email: e.target.value })}
                    placeholder="Email address"
                  />
                </div>
                <div className="space-y-2">
                  <Label htmlFor="website">Website</Label>
                  <Input
                    id="website"
                    value={businessSettings.website}
                    onChange={(e) => setBusinessSettings({ ...businessSettings, website: e.target.value })}
                    placeholder="Website URL"
                  />
                </div>
              </div>

              <div className="space-y-2">
                <Label htmlFor="logo">Business Logo</Label>
                <div className="flex items-center gap-4">
                  <Input id="logo" type="file" accept="image/*" onChange={handleLogoUpload} className="flex-1" />
                  {businessSettings.logo && (
                    <div className="h-16 w-16 rounded-lg border overflow-hidden">
                      <img
                        src={businessSettings.logo || "/placeholder.svg"}
                        alt="Business Logo"
                        className="h-full w-full object-cover"
                      />
                    </div>
                  )}
                </div>
                <p className="text-xs text-muted-foreground">
                  Recommended size: 200x200px. Supported formats: JPG, PNG, SVG
                </p>
              </div>

              <Button onClick={() => handleSaveSettings("Business")} className="w-full sm:w-auto">
                <Save className="h-4 w-4 mr-2" />
                Save Business Information
              </Button>
            </CardContent>
          </Card>
        </TabsContent>

        <TabsContent value="receipts" className="space-y-4 sm:space-y-6">
          <div className="grid gap-6 grid-cols-1 lg:grid-cols-2">
            <Card>
              <CardHeader>
                <CardTitle className="flex items-center gap-2 text-lg sm:text-xl">
                  <FileText className="h-5 w-5" />
                  Receipt Design
                </CardTitle>
                <CardDescription>Customize your receipt appearance</CardDescription>
              </CardHeader>
              <CardContent className="space-y-4 sm:space-y-6">
                <div className="space-y-2">
                  <Label htmlFor="receiptHeader">Header Message</Label>
                  <Input
                    id="receiptHeader"
                    value={receiptSettings.header}
                    onChange={(e) => setReceiptSettings({ ...receiptSettings, header: e.target.value })}
                    placeholder="Thank you for your purchase!"
                  />
                </div>

                <div className="space-y-2">
                  <Label htmlFor="receiptFooter">Footer Message</Label>
                  <Input
                    id="receiptFooter"
                    value={receiptSettings.footer}
                    onChange={(e) => setReceiptSettings({ ...receiptSettings, footer: e.target.value })}
                    placeholder="Visit us again!"
                  />
                </div>

                <div className="grid gap-4 md:grid-cols-2">
                  <div className="space-y-2">
                    <Label htmlFor="paperSize">Paper Size</Label>
                    <Select
                      value={receiptSettings.paperSize}
                      onValueChange={(value: "80mm" | "58mm") =>
                        setReceiptSettings({ ...receiptSettings, paperSize: value })
                      }
                    >
                      <SelectTrigger>
                        <SelectValue />
                      </SelectTrigger>
                      <SelectContent>
                        <SelectItem value="80mm">80mm (Standard)</SelectItem>
                        <SelectItem value="58mm">58mm (Compact)</SelectItem>
                      </SelectContent>
                    </Select>
                  </div>

                  <div className="space-y-2">
                    <Label htmlFor="fontSize">Font Size</Label>
                    <Select
                      value={receiptSettings.fontSize}
                      onValueChange={(value: "small" | "medium" | "large") =>
                        setReceiptSettings({ ...receiptSettings, fontSize: value })
                      }
                    >
                      <SelectTrigger>
                        <SelectValue />
                      </SelectTrigger>
                      <SelectContent>
                        <SelectItem value="small">Small</SelectItem>
                        <SelectItem value="medium">Medium</SelectItem>
                        <SelectItem value="large">Large</SelectItem>
                      </SelectContent>
                    </Select>
                  </div>
                </div>

                <Separator />

                <div className="space-y-4">
                  <Label>Include on Receipt</Label>
                  <div className="space-y-3">
                    {[
                      { key: "showLogo", label: "Business Logo" },
                      { key: "showAddress", label: "Business Address" },
                      { key: "showPhone", label: "Phone Number" },
                      { key: "showEmail", label: "Email Address" },
                    ].map((item) => (
                      <div key={item.key} className="flex items-center justify-between">
                        <Label htmlFor={item.key}>{item.label}</Label>
                        <Switch
                          id={item.key}
                          checked={receiptSettings[item.key as keyof ReceiptSettings] as boolean}
                          onCheckedChange={(checked) => setReceiptSettings({ ...receiptSettings, [item.key]: checked })}
                        />
                      </div>
                    ))}
                  </div>
                </div>

                <Button onClick={() => handleSaveSettings("Receipt")} className="w-full sm:w-auto">
                  <Save className="h-4 w-4 mr-2" />
                  Save Receipt Settings
                </Button>
              </CardContent>
            </Card>

            <Card>
              <CardHeader>
                <CardTitle>Receipt Preview</CardTitle>
                <CardDescription>Preview how your receipts will look</CardDescription>
              </CardHeader>
              <CardContent>
                <div className="border rounded-lg p-4 bg-white text-black font-mono text-sm space-y-2">
                  {receiptSettings.showLogo && businessSettings.logo && (
                    <div className="text-center">
                      <div className="inline-block h-8 w-8 bg-gray-200 rounded"></div>
                    </div>
                  )}
                  <div className="text-center font-bold">{businessSettings.name}</div>
                  {receiptSettings.showAddress && <div className="text-center text-xs">{businessSettings.address}</div>}
                  {receiptSettings.showPhone && <div className="text-center text-xs">{businessSettings.phone}</div>}
                  {receiptSettings.showEmail && <div className="text-center text-xs">{businessSettings.email}</div>}
                  <div className="border-t border-dashed my-2"></div>
                  <div className="text-center">{receiptSettings.header}</div>
                  <div className="border-t border-dashed my-2"></div>
                  <div className="flex justify-between">
                    <span>Cheeseburger x1</span>
                    <span>$8.99</span>
                  </div>
                  <div className="flex justify-between">
                    <span>Coca Cola x1</span>
                    <span>$2.49</span>
                  </div>
                  <div className="border-t border-dashed my-2"></div>
                  <div className="flex justify-between font-bold">
                    <span>Total:</span>
                    <span>$11.48</span>
                  </div>
                  <div className="border-t border-dashed my-2"></div>
                  <div className="text-center text-xs">{receiptSettings.footer}</div>
                </div>
              </CardContent>
            </Card>
          </div>
        </TabsContent>

        <TabsContent value="payments" className="space-y-4 sm:space-y-6">
          <Card>
            <CardHeader>
              <CardTitle className="flex items-center gap-2 text-lg sm:text-xl">
                <CreditCard className="h-5 w-5" />
                Payment Methods
              </CardTitle>
              <CardDescription>Configure accepted payment methods and settings</CardDescription>
            </CardHeader>
            <CardContent className="space-y-4 sm:space-y-6">
              <div className="space-y-4">
                <Label>Accepted Payment Methods</Label>
                <div className="space-y-3">
                  {[
                    { key: "acceptCash", label: "Cash Payments", icon: "💵" },
                    { key: "acceptCard", label: "Credit/Debit Cards", icon: "💳" },
                    { key: "acceptMpesa", label: "M-Pesa Mobile Money", icon: "📱" },
                  ].map((method) => (
                    <div key={method.key} className="flex items-center justify-between p-3 border rounded-lg">
                      <div className="flex items-center gap-3">
                        <span className="text-lg">{method.icon}</span>
                        <Label htmlFor={method.key}>{method.label}</Label>
                      </div>
                      <Switch
                        id={method.key}
                        checked={paymentSettings[method.key as keyof PaymentSettings] as boolean}
                        onCheckedChange={(checked) => setPaymentSettings({ ...paymentSettings, [method.key]: checked })}
                      />
                    </div>
                  ))}
                </div>
              </div>

              {paymentSettings.acceptMpesa && (
                <div className="space-y-2">
                  <Label htmlFor="mpesaNumber">M-Pesa Business Number</Label>
                  <Input
                    id="mpesaNumber"
                    value={paymentSettings.mpesaBusinessNumber}
                    onChange={(e) => setPaymentSettings({ ...paymentSettings, mpesaBusinessNumber: e.target.value })}
                    placeholder="Enter M-Pesa business number"
                  />
                  <p className="text-xs text-muted-foreground">This number will be used for M-Pesa payment requests</p>
                </div>
              )}

              <div className="grid gap-4 md:grid-cols-2">
                <div className="space-y-2">
                  <Label htmlFor="taxRate">Tax Rate (%)</Label>
                  <Input
                    id="taxRate"
                    type="number"
                    step="0.1"
                    min="0"
                    max="100"
                    value={paymentSettings.taxRate}
                    onChange={(e) =>
                      setPaymentSettings({ ...paymentSettings, taxRate: Number.parseFloat(e.target.value) || 0 })
                    }
                    placeholder="8.5"
                  />
                </div>

                <div className="space-y-2">
                  <Label htmlFor="currency">Currency</Label>
                  <Select
                    value={paymentSettings.currency}
                    onValueChange={(value) => setPaymentSettings({ ...paymentSettings, currency: value })}
                  >
                    <SelectTrigger>
                      <SelectValue />
                    </SelectTrigger>
                    <SelectContent>
                      <SelectItem value="USD">USD - US Dollar</SelectItem>
                      <SelectItem value="KES">KES - Kenyan Shilling</SelectItem>
                      <SelectItem value="EUR">EUR - Euro</SelectItem>
                      <SelectItem value="GBP">GBP - British Pound</SelectItem>
                    </SelectContent>
                  </Select>
                </div>
              </div>

              <Button onClick={() => handleSaveSettings("Payment")} className="w-full sm:w-auto">
                <Save className="h-4 w-4 mr-2" />
                Save Payment Settings
              </Button>
            </CardContent>
          </Card>
        </TabsContent>

        <TabsContent value="notifications" className="space-y-4 sm:space-y-6">
          <Card>
            <CardHeader>
              <CardTitle className="flex items-center gap-2 text-lg sm:text-xl">
                <Bell className="h-5 w-5" />
                Notification Preferences
              </CardTitle>
              <CardDescription>Configure alerts and automated reports</CardDescription>
            </CardHeader>
            <CardContent className="space-y-4 sm:space-y-6">
              <div className="space-y-4">
                <Label>Report Notifications</Label>
                <div className="space-y-3">
                  {[
                    {
                      key: "lowStockAlerts",
                      label: "Low Stock Alerts",
                      desc: "Get notified when items are running low",
                    },
                    { key: "dailySalesReport", label: "Daily Sales Report", desc: "Receive daily sales summary" },
                    { key: "weeklyReport", label: "Weekly Report", desc: "Weekly performance summary" },
                    { key: "monthlyReport", label: "Monthly Report", desc: "Monthly business analytics" },
                  ].map((notification) => (
                    <div key={notification.key} className="flex items-center justify-between p-3 border rounded-lg">
                      <div>
                        <Label htmlFor={notification.key}>{notification.label}</Label>
                        <p className="text-xs text-muted-foreground">{notification.desc}</p>
                      </div>
                      <Switch
                        id={notification.key}
                        checked={notificationSettings[notification.key as keyof NotificationSettings] as boolean}
                        onCheckedChange={(checked) =>
                          setNotificationSettings({ ...notificationSettings, [notification.key]: checked })
                        }
                      />
                    </div>
                  ))}
                </div>
              </div>

              <Separator />

              <div className="space-y-4">
                <Label>Delivery Methods</Label>
                <div className="space-y-3">
                  {[
                    { key: "emailNotifications", label: "Email Notifications", desc: "Send notifications via email" },
                    { key: "smsNotifications", label: "SMS Notifications", desc: "Send notifications via SMS" },
                  ].map((method) => (
                    <div key={method.key} className="flex items-center justify-between p-3 border rounded-lg">
                      <div>
                        <Label htmlFor={method.key}>{method.label}</Label>
                        <p className="text-xs text-muted-foreground">{method.desc}</p>
                      </div>
                      <Switch
                        id={method.key}
                        checked={notificationSettings[method.key as keyof NotificationSettings] as boolean}
                        onCheckedChange={(checked) =>
                          setNotificationSettings({ ...notificationSettings, [method.key]: checked })
                        }
                      />
                    </div>
                  ))}
                </div>
              </div>

              <Button onClick={() => handleSaveSettings("Notification")} className="w-full sm:w-auto">
                <Save className="h-4 w-4 mr-2" />
                Save Notification Settings
              </Button>
            </CardContent>
          </Card>
        </TabsContent>

        <TabsContent value="system" className="space-y-4 sm:space-y-6">
          <div className="grid gap-6 grid-cols-1 lg:grid-cols-2">
            <Card>
              <CardHeader>
                <CardTitle className="flex items-center gap-2 text-lg sm:text-xl">
                  <Shield className="h-5 w-5" />
                  Data Management
                </CardTitle>
                <CardDescription>Backup and export your system data</CardDescription>
              </CardHeader>
              <CardContent className="space-y-4 sm:space-y-6">
                <div className="space-y-2">
                  <Label>System Backup</Label>
                  <p className="text-sm sm:text-base text-muted-foreground">
                    Create a backup of all your POS data including products, sales, and settings.
                  </p>
                  <Button onClick={handleBackupData} className="w-full sm:w-auto">
                    <Download className="h-4 w-4 mr-2" />
                    Create Backup
                  </Button>
                </div>

                <Separator />

                <div className="space-y-2">
                  <Label>Export Data</Label>
                  <p className="text-sm sm:text-base text-muted-foreground">
                    Export your sales data and reports for external analysis.
                  </p>
                  <Button onClick={handleExportData} variant="outline" className="w-full sm:w-auto bg-transparent">
                    <Upload className="h-4 w-4 mr-2" />
                    Export Data
                  </Button>
                </div>
              </CardContent>
            </Card>

            <Card>
              <CardHeader>
                <CardTitle className="text-lg sm:text-xl">System Information</CardTitle>
                <CardDescription>Current system status and information</CardDescription>
              </CardHeader>
              <CardContent className="space-y-4 sm:space-y-6">
                <div className="space-y-3">
                  <div className="flex justify-between">
                    <span className="text-sm sm:text-base">System Version</span>
                    <Badge variant="secondary">v2.1.0</Badge>
                  </div>
                  <div className="flex justify-between">
                    <span className="text-sm sm:text-base">Last Backup</span>
                    <span className="text-sm sm:text-base text-muted-foreground">2 days ago</span>
                  </div>
                  <div className="flex justify-between">
                    <span className="text-sm sm:text-base">Database Size</span>
                    <span className="text-sm sm:text-base text-muted-foreground">45.2 MB</span>
                  </div>
                  <div className="flex justify-between">
                    <span className="text-sm sm:text-base">Total Products</span>
                    <span className="text-sm sm:text-base text-muted-foreground">15 items</span>
                  </div>
                  <div className="flex justify-between">
                    <span className="text-sm sm:text-base">Total Sales</span>
                    <span className="text-sm sm:text-base text-muted-foreground">1,247 orders</span>
                  </div>
                </div>

                <Separator />

                <Button variant="outline" className="w-full sm:w-auto bg-transparent">
                  <RefreshCw className="h-4 w-4 mr-2" />
                  Check for Updates
                </Button>
              </CardContent>
            </Card>
          </div>
        </TabsContent>
      </Tabs>
    </div>
  )
}

"use client"

import type React from "react"

import { useState } from "react"
import { Plus, Search, Edit, Trash2 } from "lucide-react"
import { Button } from "@/components/ui/button"
import { Input } from "@/components/ui/input"
import { Card, CardContent, CardDescription, CardHeader, CardTitle } from "@/components/ui/card"
import { Badge } from "@/components/ui/badge"
import {
  Dialog,
  DialogContent,
  DialogDescription,
  DialogHeader,
  DialogTitle,
  DialogTrigger,
} from "@/components/ui/dialog"
import { Label } from "@/components/ui/label"
import { Select, SelectContent, SelectItem, SelectTrigger, SelectValue } from "@/components/ui/select"
import { Table, TableBody, TableCell, TableHead, TableHeader, TableRow } from "@/components/ui/table"
import { useToast } from "@/hooks/use-toast"
import { apiClient, type Product, type Category, ApiError } from "@/lib/api"
import { useEffect } from "react"
import { formatCurrency } from "@/lib/utils"

interface ExtendedProduct extends Product {
  description?: string
  inStock?: boolean
}

const getCategoryColor = (categoryName: string) => {
  const name = categoryName.toLowerCase()
  if (name.includes('food')) return "bg-orange-100 text-orange-800"
  if (name.includes('drink')) return "bg-blue-100 text-blue-800"
  if (name.includes('dessert')) return "bg-pink-100 text-pink-800"
  return "bg-gray-100 text-gray-800"
}

export default function ProductManagement() {
  const [products, setProducts] = useState<ExtendedProduct[]>([])
  const [categories, setCategories] = useState<Category[]>([])
  const [isLoading, setIsLoading] = useState(true)
  const [searchQuery, setSearchQuery] = useState("")
  const [selectedCategory, setSelectedCategory] = useState<string>("all")
  const [isAddDialogOpen, setIsAddDialogOpen] = useState(false)
  const [editingProduct, setEditingProduct] = useState<ExtendedProduct | null>(null)
  const { toast } = useToast()

  // Fetch products from API
  const fetchProducts = async () => {
    try {
      const response = await apiClient.getProducts({ per_page: 100 })
      if (response.success) {
        setProducts(response.data.map(p => ({
          ...p,
          price: Number(p.price), // Ensure price is a number
          category: p.category?.name || 'unknown',
          inStock: p.stock_quantity > 0
        })))
      }
    } catch (error) {
      console.error('Error fetching products:', error)
      toast({
        title: "Error",
        description: "Failed to load products",
        variant: "destructive"
      })
    }
  }

  // Fetch categories from API
  const fetchCategories = async () => {
    try {
      const response = await apiClient.getCategories()
      if (response.success) {
        setCategories(response.data)
      }
    } catch (error) {
      console.error('Error fetching categories:', error)
    }
  }

  // Initial data load
  useEffect(() => {
    const loadData = async () => {
      setIsLoading(true)
      await Promise.all([fetchProducts(), fetchCategories()])
      setIsLoading(false)
    }
    loadData()
  }, [])

  const filteredProducts = products.filter((product) => {
    const matchesSearch = product.name.toLowerCase().includes(searchQuery.toLowerCase())
    const matchesCategory = selectedCategory === "all" || product.category === selectedCategory
    return matchesSearch && matchesCategory
  })

  const handleAddProduct = async (productData: Omit<ExtendedProduct, "id">) => {
    try {
      setIsLoading(true)
      
      // Find category ID
      const category = categories.find(c => c.name.toLowerCase() === productData.category.toLowerCase())
      
      const response = await apiClient.createProduct({
        name: productData.name,
        description: productData.description,
        price: Number(productData.price),
        category_id: category?.id || 1,
        stock_quantity: 50, // Default stock
        is_active: true
      })
      
      if (response.success) {
        await fetchProducts() // Refresh the list
        setIsAddDialogOpen(false)
        toast({
          title: "Product Added",
          description: `${productData.name} has been added to the menu.`,
        })
      }
    } catch (error) {
      console.error('Error adding product:', error)
      toast({
        title: "Error",
        description: "Failed to add product",
        variant: "destructive"
      })
    } finally {
      setIsLoading(false)
    }
  }

  const handleEditProduct = async (productData: ExtendedProduct) => {
    try {
      setIsLoading(true)
      
      const category = categories.find(c => c.name.toLowerCase() === productData.category.toLowerCase())
      
      const response = await apiClient.updateProduct(productData.id, {
        name: productData.name,
        description: productData.description,
        price: Number(productData.price),
        category_id: category?.id || productData.category_id,
        is_active: productData.inStock
      })
      
      if (response.success) {
        await fetchProducts() // Refresh the list
        setEditingProduct(null)
        toast({
          title: "Product Updated",
          description: `${productData.name} has been updated.`,
        })
      }
    } catch (error) {
      console.error('Error updating product:', error)
      toast({
        title: "Error",
        description: "Failed to update product",
        variant: "destructive"
      })
    } finally {
      setIsLoading(false)
    }
  }

  const handleDeleteProduct = async (productId: number) => {
    try {
      const product = products.find((p) => p.id === productId)
      
      const response = await apiClient.deleteProduct(productId)
      
      if (response.success) {
        await fetchProducts() // Refresh the list
        toast({
          title: "Product Deleted",
          description: `${product?.name} has been removed from the menu.`,
          variant: "destructive",
        })
      }
    } catch (error) {
      console.error('Error deleting product:', error)
      toast({
        title: "Error",
        description: "Failed to delete product",
        variant: "destructive"
      })
    }
  }

  const getCategoryStyle = (category: string) => {
    return getCategoryColor(category)
  }

  if (isLoading && products.length === 0) {
    return (
      <div className="flex items-center justify-center h-64">
        <div className="text-center">
          <div className="animate-spin rounded-full h-8 w-8 border-b-2 border-primary mx-auto mb-4"></div>
          <p>Loading products...</p>
        </div>
      </div>
    )
  }

  return (
    <div className="space-y-4 sm:space-y-6">
      <div className="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
          <h2 className="text-xl sm:text-2xl font-bold tracking-tight">Food Management</h2>
          <p className="text-sm sm:text-base text-muted-foreground">Manage your menu items and categories</p>
        </div>
        <Dialog open={isAddDialogOpen} onOpenChange={setIsAddDialogOpen}>
          <DialogTrigger asChild>
            <Button className="w-full sm:w-auto">
              <Plus className="h-4 w-4 mr-2" />
              Add New Item
            </Button>
          </DialogTrigger>
          <DialogContent className="max-w-md mx-4 sm:mx-auto">
            <DialogHeader>
              <DialogTitle>Add New Menu Item</DialogTitle>
              <DialogDescription>Create a new product for your menu</DialogDescription>
            </DialogHeader>
            <ProductForm onSubmit={handleAddProduct} categories={categories} />
          </DialogContent>
        </Dialog>
      </div>

      {/* Search and Filter */}
      <div className="flex flex-col sm:flex-row items-stretch sm:items-center gap-3 sm:gap-4">
        <div className="relative flex-1 max-w-full sm:max-w-sm">
          <Search className="absolute left-2.5 top-2.5 h-4 w-4 text-muted-foreground" />
          <Input
            placeholder="Search products..."
            className="pl-9 text-sm"
            value={searchQuery}
            onChange={(e) => setSearchQuery(e.target.value)}
          />
        </div>
        <Select value={selectedCategory} onValueChange={setSelectedCategory}>
          <SelectTrigger className="w-full sm:w-40 text-sm">
            <SelectValue placeholder="Category" />
          </SelectTrigger>
          <SelectContent>
            <SelectItem value="all">All Categories</SelectItem>
            {categories.map((category) => (
              <SelectItem key={category.id} value={category.name.toLowerCase()}>
                {category.name}
              </SelectItem>
            ))}
          </SelectContent>
        </Select>
      </div>

      {/* Products Table */}
      <Card>
        <CardHeader>
          <CardTitle className="text-base sm:text-lg md:text-xl">Menu Items ({filteredProducts.length})</CardTitle>
          <CardDescription className="text-xs sm:text-sm">Manage your food and beverage inventory</CardDescription>
        </CardHeader>
        <CardContent className="p-0 sm:p-6">
          <div className="overflow-x-auto">
            <Table>
              <TableHeader>
                <TableRow>
                  <TableHead className="min-w-[150px] sm:min-w-[200px] text-xs sm:text-sm">Product</TableHead>
                  <TableHead className="min-w-[80px] sm:min-w-[100px] text-xs sm:text-sm">Category</TableHead>
                  <TableHead className="min-w-[70px] sm:min-w-[80px] text-xs sm:text-sm">Price</TableHead>
                  <TableHead className="min-w-[80px] sm:min-w-[100px] text-xs sm:text-sm">Status</TableHead>
                  <TableHead className="text-right min-w-[100px] sm:min-w-[120px] text-xs sm:text-sm">Actions</TableHead>
                </TableRow>
              </TableHeader>
              <TableBody>
                {filteredProducts.map((product) => (
                  <TableRow key={product.id}>
                    <TableCell>
                      <div className="flex items-center gap-2 sm:gap-3">
                        <div className="h-8 w-8 sm:h-10 sm:w-10 rounded-lg bg-muted flex items-center justify-center overflow-hidden flex-shrink-0">
                          {product.image ? (
                            <img
                              src={product.image || "/placeholder.svg"}
                              alt={product.name}
                              className="h-full w-full object-cover"
                            />
                          ) : (
                            <div className="text-xs text-muted-foreground">No Image</div>
                          )}
                        </div>
                        <div className="min-w-0">
                          <div className="font-medium truncate text-sm sm:text-base">{product.name}</div>
                          {product.description && (
                            <div className="text-xs sm:text-sm text-muted-foreground truncate">{product.description}</div>
                          )}
                        </div>
                      </div>
                    </TableCell>
                    <TableCell>
                      <Badge variant="secondary" className={`${getCategoryStyle(product.category)} text-xs`}>
                        {categories.find((c) => c.value === product.category)?.label || product.category}
                      </Badge>
                    </TableCell>
                    <TableCell className="font-medium text-sm sm:text-base">{formatCurrency(product.price)}</TableCell>
                    <TableCell>
                      <Badge variant={product.inStock !== false ? "default" : "secondary"} className="text-xs">
                        {product.inStock !== false ? "In Stock" : "Out of Stock"}
                      </Badge>
                    </TableCell>
                    <TableCell className="text-right">
                      <div className="flex items-center justify-end gap-1 sm:gap-2">
                        <Dialog
                          open={editingProduct?.id === product.id}
                          onOpenChange={(open) => !open && setEditingProduct(null)}
                        >
                          <DialogTrigger asChild>
                            <Button variant="ghost" size="sm" onClick={() => setEditingProduct(product)} className="p-1 sm:p-2">
                              <Edit className="h-3 w-3 sm:h-4 sm:w-4" />
                            </Button>
                          </DialogTrigger>
                          <DialogContent className="max-w-md mx-4 sm:mx-auto">
                            <DialogHeader>
                              <DialogTitle>Edit Menu Item</DialogTitle>
                              <DialogDescription>Update product information</DialogDescription>
                            </DialogHeader>
                            <ProductForm initialData={editingProduct || undefined} onSubmit={handleEditProduct} categories={categories} />
                          </DialogContent>
                        </Dialog>
                        <Button variant="ghost" size="sm" onClick={() => handleDeleteProduct(product.id)} className="p-1 sm:p-2">
                          <Trash2 className="h-3 w-3 sm:h-4 sm:w-4" />
                        </Button>
                      </div>
                    </TableCell>
                  </TableRow>
                ))}
              </TableBody>
            </Table>
          </div>
          {filteredProducts.length === 0 && (
            <div className="text-center py-8 text-muted-foreground text-sm sm:text-base">No products found matching your criteria</div>
          )}
        </CardContent>
      </Card>

      {/* Category Summary */}
      <div className="grid gap-3 sm:gap-4 grid-cols-1 xs:grid-cols-2 md:grid-cols-3">
        {categories.map((category) => {
          const categoryProducts = products.filter((p) => p.category?.toLowerCase() === category.name.toLowerCase())
          const totalValue = categoryProducts.reduce((sum, p) => sum + Number(p.price), 0)
          const avgPrice = categoryProducts.length > 0 ? totalValue / categoryProducts.length : 0

          return (
            <Card key={category.id}>
              <CardHeader className="pb-3">
                <CardTitle className="text-sm sm:text-base">{category.name}</CardTitle>
              </CardHeader>
              <CardContent>
                <div className="text-lg sm:text-xl md:text-2xl font-bold">{categoryProducts.length}</div>
                <p className="text-xs text-muted-foreground">
                  Avg. Price: {formatCurrency(avgPrice)}
                </p>
              </CardContent>
            </Card>
          )
        })}
      </div>
    </div>
  )
}

interface ProductFormProps {
  initialData?: ExtendedProduct
  onSubmit: (data: ExtendedProduct) => void
  categories: Category[]
}

function ProductForm({ initialData, onSubmit, categories }: ProductFormProps) {
  const [formData, setFormData] = useState({
    name: initialData?.name || "",
    price: Number(initialData?.price) || 0,
    category: initialData?.category || "food",
    description: initialData?.description || "",
    image: initialData?.image || "",
    inStock: initialData?.inStock !== false,
  })

  const handleSubmit = (e: React.FormEvent) => {
    e.preventDefault()
    if (!formData.name || formData.price <= 0) {
      return
    }

    const productData: ExtendedProduct = {
      ...formData,
      id: initialData?.id || 0, // Will be set properly in parent component
    }

    onSubmit(productData)
  }

  const handleImageUpload = (e: React.ChangeEvent<HTMLInputElement>) => {
    const file = e.target.files?.[0]
    if (file) {
      // In a real app, you'd upload to a server and get back a URL
      // For demo purposes, we'll use a placeholder
      const reader = new FileReader()
      reader.onload = (e) => {
        setFormData({ ...formData, image: e.target?.result as string })
      }
      reader.readAsDataURL(file)
    }
  }

  return (
    <form onSubmit={handleSubmit} className="space-y-4">
      <div>
        <Label htmlFor="name">Product Name</Label>
        <Input
          id="name"
          value={formData.name}
          onChange={(e) => setFormData({ ...formData, name: e.target.value })}
          placeholder="Enter product name"
          required
        />
      </div>

      <div>
        <Label htmlFor="price">Price (KES)</Label>
        <Input
          id="price"
          type="number"
          step="0.01"
          min="0"
          value={formData.price}
          onChange={(e) => setFormData({ ...formData, price: Number.parseFloat(e.target.value) || 0 })}
          placeholder="0.00"
          required
        />
      </div>

      <div>
        <Label htmlFor="category">Category</Label>
        <Select value={formData.category} onValueChange={(value) => setFormData({ ...formData, category: value })}>
          <SelectTrigger>
            <SelectValue />
          </SelectTrigger>
          <SelectContent>
            {categories.map((category) => (
              <SelectItem key={category.id} value={category.name.toLowerCase()}>
                {category.name}
              </SelectItem>
            ))}
          </SelectContent>
        </Select>
      </div>

      <div>
        <Label htmlFor="description">Description (Optional)</Label>
        <Input
          id="description"
          value={formData.description}
          onChange={(e) => setFormData({ ...formData, description: e.target.value })}
          placeholder="Brief description"
        />
      </div>

      <div>
        <Label htmlFor="image">Product Image</Label>
        <div className="flex items-center gap-2">
          <Input id="image" type="file" accept="image/*" onChange={handleImageUpload} className="flex-1" />
          {formData.image && (
            <div className="h-10 w-10 rounded border overflow-hidden">
              <img src={formData.image || "/placeholder.svg"} alt="Preview" className="h-full w-full object-cover" />
            </div>
          )}
        </div>
      </div>

      <div className="flex items-center gap-2">
        <input
          type="checkbox"
          id="inStock"
          checked={formData.inStock}
          onChange={(e) => setFormData({ ...formData, inStock: e.target.checked })}
        />
        <Label htmlFor="inStock">In Stock</Label>
      </div>

      <div className="flex gap-2 pt-4">
        <Button type="submit" className="flex-1">
          {initialData ? "Update Product" : "Add Product"}
        </Button>
      </div>
    </form>
  )
}

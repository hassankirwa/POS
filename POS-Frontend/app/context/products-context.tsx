"use client"

import { createContext, useContext, useState, useEffect, type ReactNode } from "react"
import { apiClient, type Product, type Category, ApiError } from "@/lib/api"

interface ProductsContextType {
  products: Product[]
  categories: Category[]
  isLoading: boolean
  error: string | null
  searchQuery: string
  selectedCategory: string
  setSearchQuery: (query: string) => void
  setSelectedCategory: (category: string) => void
  filteredProducts: Product[]
  refreshProducts: () => Promise<void>
  refreshCategories: () => Promise<void>
}

const ProductsContext = createContext<ProductsContextType | undefined>(undefined)

export function ProductsProvider({ children }: { children: ReactNode }) {
  const [products, setProducts] = useState<Product[]>([])
  const [categories, setCategories] = useState<Category[]>([])
  const [isLoading, setIsLoading] = useState(true)
  const [error, setError] = useState<string | null>(null)
  const [searchQuery, setSearchQuery] = useState("")
  const [selectedCategory, setSelectedCategory] = useState("all")

  // Filter products based on search and category
  const filteredProducts = Array.isArray(products) ? products.filter((product) => {
    const matchesCategory = selectedCategory === "all" || product.category_id.toString() === selectedCategory
    const matchesSearch = product.name.toLowerCase().includes(searchQuery.toLowerCase()) ||
                         (product.description && product.description.toLowerCase().includes(searchQuery.toLowerCase()))
    const isActive = product.is_active
    return matchesCategory && matchesSearch && isActive
  }) : []

  const fetchProducts = async () => {
    try {
      setError(null)
      const response = await apiClient.getProducts({ 
        is_active: true,
        per_page: 100 // Get more products for POS
      })
      
      if (response.success) {
        setProducts(response.data)
      } else {
        setError('Failed to fetch products')
      }
    } catch (error) {
      console.error('Error fetching products:', error)
      if (error instanceof ApiError) {
        setError(error.message)
      } else {
        setError('Failed to connect to server. Please check if the backend is running.')
      }
    }
  }

  const fetchCategories = async () => {
    try {
      setError(null)
      const response = await apiClient.getCategories()
      
      if (response.success) {
        // Filter only active categories
        const activeCategories = response.data.filter(cat => cat.is_active)
        setCategories(activeCategories)
      } else {
        setError('Failed to fetch categories')
      }
    } catch (error) {
      console.error('Error fetching categories:', error)
      if (error instanceof ApiError) {
        setError(error.message)
      } else {
        setError('Failed to connect to server. Please check if the backend is running.')
      }
    }
  }

  const refreshProducts = async () => {
    setIsLoading(true)
    await fetchProducts()
    setIsLoading(false)
  }

  const refreshCategories = async () => {
    setIsLoading(true)
    await fetchCategories()
    setIsLoading(false)
  }

  // Initial data fetch
  useEffect(() => {
    const fetchInitialData = async () => {
      setIsLoading(true)
      await Promise.all([fetchProducts(), fetchCategories()])
      setIsLoading(false)
    }

    fetchInitialData()
  }, [])

  // Search products via API when search query changes (debounced)
  useEffect(() => {
    if (searchQuery.trim().length > 2) {
      const timeoutId = setTimeout(async () => {
        try {
          const response = await apiClient.searchProducts(searchQuery)
          if (response.success) {
            setProducts(response.data.filter(p => p.is_active))
          }
        } catch (error) {
          console.error('Search error:', error)
        }
      }, 300)

      return () => clearTimeout(timeoutId)
    } else if (searchQuery.trim().length === 0) {
      // Reset to all products when search is cleared
      fetchProducts()
    }
  }, [searchQuery])

  // Auto-refresh products every 30 seconds to catch admin updates
  useEffect(() => {
    const interval = setInterval(() => {
      if (searchQuery.trim().length === 0) {
        fetchProducts()
      }
    }, 30000) // 30 seconds

    return () => clearInterval(interval)
  }, [searchQuery])

  return (
    <ProductsContext.Provider
      value={{
        products,
        categories,
        isLoading,
        error,
        searchQuery,
        selectedCategory,
        setSearchQuery,
        setSelectedCategory,
        filteredProducts,
        refreshProducts,
        refreshCategories,
      }}
    >
      {children}
    </ProductsContext.Provider>
  )
}

export function useProducts() {
  const context = useContext(ProductsContext)
  if (context === undefined) {
    throw new Error("useProducts must be used within a ProductsProvider")
  }
  return context
} 
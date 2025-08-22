"use client"

import type React from "react"

import { Coffee, IceCream, LayoutGrid, Utensils, Package, Tag } from "lucide-react"
import { Button } from "@/components/ui/button"
import { cn } from "@/lib/utils"
import { useProducts } from "../context/products-context"

interface CategorySidebarProps {
  selectedCategory: string
  onSelectCategory: (category: string) => void
}

// Icon mapping for different category names
const getCategoryIcon = (name: string): React.ElementType => {
  const normalizedName = name.toLowerCase()
  if (normalizedName.includes('food') || normalizedName.includes('meal')) return Utensils
  if (normalizedName.includes('drink') || normalizedName.includes('beverage')) return Coffee
  if (normalizedName.includes('dessert') || normalizedName.includes('sweet')) return IceCream
  if (normalizedName.includes('snack')) return Package
  return Tag // Default icon
}

export default function CategorySidebar({ selectedCategory, onSelectCategory }: CategorySidebarProps) {
  const { categories } = useProducts()
  // Combine "All Products" with API categories
  const allCategories = [
    { id: "all", name: "All Products", icon: LayoutGrid },
    ...categories.map(cat => ({
      id: cat.id.toString(),
      name: cat.name,
      icon: getCategoryIcon(cat.name)
    }))
  ]

  return (
    <div className="h-full bg-gradient-to-b from-blue-50 to-white border-r border-blue-200 flex flex-col">
      {/* Fixed Header */}
      <div className="flex-shrink-0 p-4 bg-gradient-to-r from-blue-600 to-indigo-600 text-white">
        <h2 className="text-lg font-bold">Categories</h2>
        <p className="text-blue-100 text-sm mt-1">Browse our menu</p>
      </div>
      
      {/* Scrollable Content */}
      <div className="flex-1 overflow-y-auto p-4">
        <div className="space-y-2">
          {allCategories.map((category) => {
            const Icon = category.icon
            const isSelected = selectedCategory === category.id
            return (
              <Button
                key={category.id}
                variant="ghost"
                className={cn(
                  "w-full h-16 flex-col items-center justify-center gap-2 transition-all duration-200",
                  isSelected
                    ? "bg-gradient-to-r from-blue-500 to-indigo-500 text-white shadow-md"
                    : "bg-white hover:bg-blue-50 text-gray-700 hover:text-blue-700 border border-blue-100 hover:border-blue-300 hover:shadow-sm"
                )}
                onClick={() => onSelectCategory(category.id)}
              >
                <div className={cn(
                  "flex items-center justify-center w-8 h-8 rounded-full transition-all duration-200",
                  isSelected 
                    ? "bg-white/20 text-white" 
                    : "bg-blue-100 text-blue-600"
                )}>
                  <Icon className="h-4 w-4" />
                </div>
                <span className="text-xs font-medium text-center leading-tight">
                  {category.name}
                </span>
              </Button>
            )
          })}
        </div>
      </div>
    </div>
  )
}

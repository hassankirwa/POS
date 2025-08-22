"use client"

import { createContext, useContext, useState, useEffect, type ReactNode } from "react"
import { apiClient, ApiError, type User } from "@/lib/api"

interface AuthContextType {
  user: User | null
  isAuthenticated: boolean
  isLoading: boolean
  login: (email: string, password: string) => Promise<{ success: boolean; message?: string }>
  logout: () => Promise<void>
  checkAuth: () => Promise<void>
}

const AuthContext = createContext<AuthContextType | undefined>(undefined)

export function AuthProvider({ children }: { children: ReactNode }) {
  const [user, setUser] = useState<User | null>(null)
  const [isLoading, setIsLoading] = useState(true)

  const isAuthenticated = !!user

  const checkAuth = async () => {
    try {
      const response = await apiClient.getCurrentUser()
      if (response.success) {
        setUser(response.data)
      } else {
        setUser(null)
        apiClient.clearToken()
      }
    } catch (error) {
      console.error('Auth check failed:', error)
      setUser(null)
      apiClient.clearToken()
    } finally {
      setIsLoading(false)
    }
  }

  const login = async (email: string, password: string) => {
    try {
      setIsLoading(true)
      const response = await apiClient.login(email, password)
      
      if (response.success) {
        setUser(response.data.user)
        return { success: true }
      } else {
        return { 
          success: false, 
          message: response.message || 'Login failed' 
        }
      }
    } catch (error) {
      console.error('Login error:', error)
      
      if (error instanceof ApiError) {
        return { 
          success: false, 
          message: error.message || 'Login failed' 
        }
      }
      
      return { 
        success: false, 
        message: 'Network error. Please check your connection.' 
      }
    } finally {
      setIsLoading(false)
    }
  }

  const logout = async () => {
    try {
      await apiClient.logout()
    } catch (error) {
      console.error('Logout error:', error)
    } finally {
      setUser(null)
      apiClient.clearToken()
    }
  }

  // Check authentication on mount
  useEffect(() => {
    if (typeof window !== 'undefined') {
      const token = localStorage.getItem('auth_token')
      if (token) {
        checkAuth()
      } else {
        setIsLoading(false)
      }
    }
  }, [])

  return (
    <AuthContext.Provider
      value={{
        user,
        isAuthenticated,
        isLoading,
        login,
        logout,
        checkAuth,
      }}
    >
      {children}
    </AuthContext.Provider>
  )
}

export function useAuth() {
  const context = useContext(AuthContext)
  if (context === undefined) {
    throw new Error("useAuth must be used within an AuthProvider")
  }
  return context
} 
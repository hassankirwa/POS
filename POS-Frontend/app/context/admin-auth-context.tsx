"use client"

import type React from "react"
import { createContext, useContext, useState, useEffect } from "react"
import { apiClient } from "@/lib/api"

interface AdminUser {
  id: number
  first_name: string
  last_name: string
  email: string
  role: string
  is_active: boolean
}

interface AdminAuthContextType {
  isAuthenticated: boolean
  user: AdminUser | null
  login: (email: string, password: string) => Promise<boolean>
  register: (userData: {
    first_name: string;
    last_name: string;
    email: string;
    password: string;
    password_confirmation: string;
    role: string;
  }) => Promise<boolean>
  logout: () => void
  loading: boolean
}

const AdminAuthContext = createContext<AdminAuthContextType | undefined>(undefined)

export function AdminAuthProvider({ children }: { children: React.ReactNode }) {
  const [isAuthenticated, setIsAuthenticated] = useState(false)
  const [user, setUser] = useState<AdminUser | null>(null)
  const [loading, setLoading] = useState(true)

  useEffect(() => {
    checkAuthStatus()
  }, [])

  const checkAuthStatus = async () => {
    try {
      // Check for admin token first, then fallback to auth_token
      let token = localStorage.getItem("admin-token")
      if (!token) {
        token = localStorage.getItem("auth_token")
      }
      
      if (token) {
        // Validate token format
        if (token.length < 10) {
          localStorage.removeItem("admin-token")
          localStorage.removeItem("auth_token")
          apiClient.setToken("")
          return
        }
        
        // Set token in API client
        apiClient.setToken(token)
        
        // Try to get user info to verify token is still valid
        const response = await apiClient.getUser()
        
        if (response.success && response.data) {
          setIsAuthenticated(true)
          // Handle both response structures: response.data.user or response.data directly
          const userData = response.data.user || response.data
          setUser(userData)
          // Ensure we have the token stored as admin-token for consistency
          localStorage.setItem("admin-token", token)
        } else {
          // Token is invalid, clear it
          localStorage.removeItem("admin-token")
          localStorage.removeItem("auth_token")
          apiClient.setToken("")
        }
      }
    } catch (error) {
      // Token is invalid, clear it
      localStorage.removeItem("admin-token")
      localStorage.removeItem("auth_token")
      apiClient.setToken("")
    } finally {
      setLoading(false)
    }
  }

  const login = async (email: string, password: string): Promise<boolean> => {
    try {
      const response = await apiClient.login(email, password)
      if (response.success && response.data.token) {
        const token = response.data.token
        const userData = response.data.user
        
        // Store token in both locations for consistency
        localStorage.setItem("admin-token", token)
        localStorage.setItem("auth_token", token)
        apiClient.setToken(token)
        setIsAuthenticated(true)
        setUser(userData)
        return true
      }
      return false
    } catch (error) {
      console.error("Login error:", error)
      return false
    }
  }

  const register = async (userData: {
    first_name: string;
    last_name: string;
    email: string;
    password: string;
    password_confirmation: string;
    role: string;
  }): Promise<boolean> => {
    try {
      const response = await apiClient.register(userData)
      if (response.success && response.data.token) {
        const token = response.data.token
        const userData = response.data.user
        
        // Store token in both locations for consistency
        localStorage.setItem("admin-token", token)
        localStorage.setItem("auth_token", token)
        apiClient.setToken(token)
        setIsAuthenticated(true)
        setUser(userData)
        return true
      }
      return false
    } catch (error) {
      console.error("Registration error:", error)
      return false
    }
    }

  const logout = () => {
    localStorage.removeItem("admin-token")
    localStorage.removeItem("auth_token")
    apiClient.setToken("")
    setIsAuthenticated(false)
    setUser(null)
  }

  return (
    <AdminAuthContext.Provider value={{ isAuthenticated, user, login, register, logout, loading }}>
      {children}
    </AdminAuthContext.Provider>
  )
}

export function useAdminAuth() {
  const context = useContext(AdminAuthContext)
  if (!context) {
    throw new Error("useAdminAuth must be used within an AdminAuthProvider")
  }
  return context
}

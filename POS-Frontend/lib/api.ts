const API_BASE_URL = process.env.NEXT_PUBLIC_API_URL || 'http://localhost:8000/api';

// Types based on Laravel backend structure
export interface User {
  id: number;
  name: string;
  email: string;
  role: string;
  permissions: string[];
}

export interface Product {
  id: number;
  name: string;
  description?: string;
  price: number;
  cost_price?: number;
  sku?: string;
  barcode?: string;
  image?: string;
  category_id: number;
  category?: Category;
  stock_quantity: number;
  low_stock_threshold?: number;
  is_active: boolean;
  created_at: string;
  updated_at: string;
}

export interface Category {
  id: number;
  name: string;
  description?: string;
  color?: string;
  is_active: boolean;
  products_count?: number;
  created_at: string;
  updated_at: string;
}

export interface OrderItem {
  id: number;
  product_id: number;
  product: Product;
  quantity: number;
  unit_price: number;
  total_price: number;
}

export interface Order {
  id: number;
  order_number: string;
  customer_name?: string;
  customer_email?: string;
  customer_phone?: string;
  status: 'pending' | 'processing' | 'completed' | 'cancelled' | 'refunded';
  payment_status: 'pending' | 'paid' | 'partially_paid' | 'refunded';
  payment_method: 'cash' | 'card' | 'mpesa';
  subtotal: number;
  tax_amount: number;
  discount_amount: number;
  total_amount: number;
  items: OrderItem[];
  created_at: string;
  updated_at: string;
}

export interface PaymentMethod {
  id: string;
  name: string;
  type: 'cash' | 'card' | 'mpesa';
  is_active: boolean;
}

export interface ApiResponse<T> {
  success: boolean;
  data: T;
  message?: string;
  errors?: Record<string, string[]>;
}

export interface PaginatedResponse<T> {
  success: boolean;
  data: T[];
  meta: {
    current_page: number;
    from: number;
    last_page: number;
    per_page: number;
    to: number;
    total: number;
  };
  links: {
    first: string;
    last: string;
    prev?: string;
    next?: string;
  };
}

class ApiError extends Error {
  public status: number;
  public errors?: Record<string, string[]>;

  constructor(message: string, status: number, errors?: Record<string, string[]>) {
    super(message);
    this.name = 'ApiError';
    this.status = status;
    this.errors = errors;
  }
}

class ApiClient {
  private baseURL: string;
  private token: string | null = null;

  constructor(baseURL: string) {
    this.baseURL = baseURL;
    // Load token from localStorage on initialization
    if (typeof window !== 'undefined') {
      this.token = localStorage.getItem('auth_token') || localStorage.getItem('admin-token');
    }
  }

  setToken(token: string) {
    this.token = token;
    if (typeof window !== 'undefined') {
      localStorage.setItem('auth_token', token);
      localStorage.setItem('admin-token', token);
    }
  }

  private async request<T>(
    endpoint: string,
    options: RequestInit = {}
  ): Promise<T> {
    const url = `${this.baseURL}${endpoint}`;
    
    const headers: Record<string, string> = {
      'Content-Type': 'application/json',
      'Accept': 'application/json',
      ...options.headers as Record<string, string>,
    };

    if (this.token) {
      headers.Authorization = `Bearer ${this.token}`;
    }

    try {
      const response = await fetch(url, {
        ...options,
        headers,
      });

      const data = await response.json();

      if (!response.ok) {
        throw new ApiError(
          data.message || `HTTP error! status: ${response.status}`,
          response.status,
          data.errors
        );
      }

      return data;
    } catch (error) {
      if (error instanceof ApiError) {
        throw error;
      }
      throw new ApiError('Network error or server unavailable', 0);
    }
  }

  // Auth methods

  clearToken() {
    this.token = null;
    if (typeof window !== 'undefined') {
      localStorage.removeItem('auth_token');
      localStorage.removeItem('admin-token');
    }
  }

  async login(email: string, password: string): Promise<ApiResponse<{ user: User; token: string }>> {
    const response = await this.request<ApiResponse<{ user: User; token: string }>>('/auth/login', {
      method: 'POST',
      body: JSON.stringify({ email, password }),
    });
    
    if (response.success && response.data.token) {
      this.setToken(response.data.token);
    }
    
    return response;
  }

  async register(userData: {
    first_name: string;
    last_name: string;
    email: string;
    password: string;
    password_confirmation: string;
    role: string;
  }): Promise<ApiResponse<{ user: User; token: string }>> {
    const response = await this.request<ApiResponse<{ user: User; token: string }>>('/auth/register', {
      method: 'POST',
      body: JSON.stringify(userData),
    });
    
    if (response.success && response.data.token) {
      this.setToken(response.data.token);
    }
    
    return response;
  }

  async logout(): Promise<ApiResponse<null>> {
    const response = await this.request<ApiResponse<null>>('/auth/logout', {
      method: 'POST',
    });
    
    this.clearToken();
    return response;
  }

  async getCurrentUser(): Promise<ApiResponse<User>> {
    return this.request<ApiResponse<User>>('/auth/user');
  }

  // Alias for getCurrentUser to maintain compatibility
  async getUser(): Promise<ApiResponse<any>> {
    return this.request<ApiResponse<any>>('/auth/user');
  }

  // Product methods (using public POS endpoints)
  async getProducts(params?: {
    page?: number;
    per_page?: number;
    category_id?: number;
    search?: string;
    is_active?: boolean;
  }): Promise<PaginatedResponse<Product>> {
    const queryParams = new URLSearchParams();
    
    if (params) {
      Object.entries(params).forEach(([key, value]) => {
        if (value !== undefined) {
          queryParams.append(key, value.toString());
        }
      });
    }

    const endpoint = `/pos/products${queryParams.toString() ? `?${queryParams.toString()}` : ''}`;
    return this.request<PaginatedResponse<Product>>(endpoint);
  }

  async getProduct(id: number): Promise<ApiResponse<Product>> {
    return this.request<ApiResponse<Product>>(`/pos/products/${id}`);
  }

  async createProduct(product: Partial<Product>): Promise<ApiResponse<Product>> {
    return this.request<ApiResponse<Product>>('/products', {
      method: 'POST',
      body: JSON.stringify(product),
    });
  }

  async updateProduct(id: number, product: Partial<Product>): Promise<ApiResponse<Product>> {
    return this.request<ApiResponse<Product>>(`/products/${id}`, {
      method: 'PUT',
      body: JSON.stringify(product),
    });
  }

  async deleteProduct(id: number): Promise<ApiResponse<null>> {
    return this.request<ApiResponse<null>>(`/products/${id}`, {
      method: 'DELETE',
    });
  }

  async searchProducts(query: string): Promise<ApiResponse<Product[]>> {
    return this.request<ApiResponse<Product[]>>(`/pos/products/search?q=${encodeURIComponent(query)}`);
  }

  async findProductByBarcode(barcode: string): Promise<ApiResponse<Product>> {
    return this.request<ApiResponse<Product>>(`/pos/products/barcode/${encodeURIComponent(barcode)}`);
  }

  // Category methods (using public POS endpoints)
  async getCategories(): Promise<ApiResponse<Category[]>> {
    return this.request<ApiResponse<Category[]>>('/pos/categories');
  }

  async getCategory(id: number): Promise<ApiResponse<Category>> {
    return this.request<ApiResponse<Category>>(`/pos/categories/${id}`);
  }

  async getCategoryProducts(id: number): Promise<ApiResponse<Product[]>> {
    return this.request<ApiResponse<Product[]>>(`/pos/categories/${id}/products`);
  }

  async createCategory(category: Partial<Category>): Promise<ApiResponse<Category>> {
    return this.request<ApiResponse<Category>>('/categories', {
      method: 'POST',
      body: JSON.stringify(category),
    });
  }

  async updateCategory(id: number, category: Partial<Category>): Promise<ApiResponse<Category>> {
    return this.request<ApiResponse<Category>>(`/categories/${id}`, {
      method: 'PUT',
      body: JSON.stringify(category),
    });
  }

  async deleteCategory(id: number): Promise<ApiResponse<null>> {
    return this.request<ApiResponse<null>>(`/categories/${id}`, {
      method: 'DELETE',
    });
  }

  // Order methods
  async getOrders(params?: {
    page?: number;
    per_page?: number;
    status?: string;
    payment_status?: string;
    search?: string;
  }): Promise<PaginatedResponse<Order>> {
    const queryParams = new URLSearchParams();
    
    if (params) {
      Object.entries(params).forEach(([key, value]) => {
        if (value !== undefined) {
          queryParams.append(key, value.toString());
        }
      });
    }

    const endpoint = `/orders${queryParams.toString() ? `?${queryParams.toString()}` : ''}`;
    return this.request<PaginatedResponse<Order>>(endpoint);
  }

  async getOrder(id: number): Promise<ApiResponse<Order>> {
    return this.request<ApiResponse<Order>>(`/orders/${id}`);
  }

  async createOrder(order: {
    customer_name?: string;
    customer_email?: string;
    customer_phone?: string;
    items: Array<{
      product_id: number;
      quantity: number;
      unit_price: number;
    }>;
    payment_method: 'cash' | 'card' | 'mpesa';
    discount_amount?: number;
    tax_amount?: number;
  }): Promise<ApiResponse<Order>> {
    return this.request<ApiResponse<Order>>('/pos/orders', {
      method: 'POST',
      body: JSON.stringify(order),
    });
  }

  async updateOrderStatus(id: number, status: string): Promise<ApiResponse<Order>> {
    return this.request<ApiResponse<Order>>(`/orders/${id}/status`, {
      method: 'PUT',
      body: JSON.stringify({ status }),
    });
  }

  async getRecentOrders(): Promise<ApiResponse<Order[]>> {
    return this.request<ApiResponse<Order[]>>('/orders/recent');
  }

  // Payment methods (using public POS endpoints)
  async getPaymentMethods(): Promise<ApiResponse<PaymentMethod[]>> {
    return this.request<ApiResponse<PaymentMethod[]>>('/pos/payments/methods');
  }

  async processCashPayment(orderId: number, data: {
    amount_received: number;
    change_given?: number;
  }): Promise<ApiResponse<any>> {
    return this.request<ApiResponse<any>>('/pos/payments/cash', {
      method: 'POST',
      body: JSON.stringify({ order_id: orderId, ...data }),
    });
  }

  async processCardPayment(orderId: number, data: {
    amount: number;
    card_type?: string;
    last_four_digits?: string;
  }): Promise<ApiResponse<any>> {
    return this.request<ApiResponse<any>>('/pos/payments/card', {
      method: 'POST',
      body: JSON.stringify({ order_id: orderId, ...data }),
    });
  }

  async initiateMpesaPayment(orderId: number, data: {
    phone_number: string;
    amount: number;
  }): Promise<ApiResponse<any>> {
    return this.request<ApiResponse<any>>('/pos/payments/mpesa', {
      method: 'POST',
      body: JSON.stringify({ order_id: orderId, ...data }),
    });
  }

  async checkMpesaStatus(transactionId: string): Promise<ApiResponse<any>> {
    return this.request<ApiResponse<any>>(`/pos/payments/mpesa/${transactionId}/status`);
  }

  // Health check
  async healthCheck(): Promise<ApiResponse<any>> {
    return this.request<ApiResponse<any>>('/health');
  }

  // Analytics
  async getDashboard(): Promise<ApiResponse<any>> {
    return this.request<ApiResponse<any>>('/analytics/dashboard');
  }

  async getSalesReports(params?: {
    start_date?: string;
    end_date?: string;
  }): Promise<ApiResponse<any>> {
    const queryParams = new URLSearchParams();
    
    if (params) {
      Object.entries(params).forEach(([key, value]) => {
        if (value !== undefined) {
          queryParams.append(key, value.toString());
        }
      });
    }

    const endpoint = `/analytics/sales${queryParams.toString() ? `?${queryParams.toString()}` : ''}`;
    return this.request<ApiResponse<any>>(endpoint);
  }

  async getSystemStatus(): Promise<ApiResponse<any>> {
    return this.request<ApiResponse<any>>('/status');
  }

  // Settings
  async getBusinessSettings(): Promise<ApiResponse<any>> {
    return this.request<ApiResponse<any>>('/settings/business');
  }

  async updateBusinessSettings(settings: any): Promise<ApiResponse<any>> {
    return this.request<ApiResponse<any>>('/settings/business', {
      method: 'PUT',
      body: JSON.stringify(settings),
    });
  }

  async getReceiptSettings(): Promise<ApiResponse<any>> {
    return this.request<ApiResponse<any>>('/settings/receipt');
  }

  async updateReceiptSettings(settings: any): Promise<ApiResponse<any>> {
    return this.request<ApiResponse<any>>('/settings/receipt', {
      method: 'PUT',
      body: JSON.stringify(settings),
    });
  }

  async getSystemInfo(): Promise<ApiResponse<any>> {
    return this.request<ApiResponse<any>>('/settings/system');
  }
}

// Create and export a singleton instance
export const apiClient = new ApiClient(API_BASE_URL);

// Export error class
export { ApiError }; 
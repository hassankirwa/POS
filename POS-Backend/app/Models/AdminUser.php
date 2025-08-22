<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use Illuminate\Support\Facades\Hash;
use Carbon\Carbon;

class AdminUser extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable, SoftDeletes;

    protected $fillable = [
        'username',
        'email',
        'password',
        'first_name',
        'last_name',
        'phone',
        'role',
        'permissions',
        'is_active',
        'avatar',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
        'permissions' => 'array',
        'is_active' => 'boolean',
        'last_login_at' => 'datetime',
        'locked_until' => 'datetime',
        'login_attempts' => 'integer',
    ];

    protected $attributes = [
        'role' => 'cashier',
        'is_active' => true,
        'login_attempts' => 0,
    ];

    protected $appends = [
        'full_name',
        'is_locked',
        'avatar_url',
    ];

    // Relationships
    public function orders(): HasMany
    {
        return $this->hasMany(Order::class);
    }

    public function sessions(): HasMany
    {
        return $this->hasMany(AdminSession::class);
    }

    public function activeSessions(): HasMany
    {
        return $this->hasMany(AdminSession::class)->where('is_active', true);
    }

    // Scopes
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeByRole($query, $role)
    {
        return $query->where('role', $role);
    }

    public function scopeNotLocked($query)
    {
        return $query->where(function ($q) {
            $q->whereNull('locked_until')
              ->orWhere('locked_until', '<', now());
        });
    }

    public function scopeSearch($query, $search)
    {
        return $query->where(function ($q) use ($search) {
            $q->where('first_name', 'like', "%{$search}%")
              ->orWhere('last_name', 'like', "%{$search}%")
              ->orWhere('username', 'like', "%{$search}%")
              ->orWhere('email', 'like', "%{$search}%");
        });
    }

    // Accessors
    public function getFullNameAttribute()
    {
        return trim($this->first_name . ' ' . $this->last_name);
    }

    public function getIsLockedAttribute()
    {
        return $this->locked_until && $this->locked_until->isFuture();
    }

    public function getAvatarUrlAttribute()
    {
        if ($this->avatar) {
            return asset('storage/' . $this->avatar);
        }
        // Generate initials avatar
        $initials = substr($this->first_name, 0, 1) . substr($this->last_name, 0, 1);
        return "https://ui-avatars.com/api/?name={$initials}&background=007bff&color=ffffff&size=128";
    }

    public function getRoleNameAttribute()
    {
        return match($this->role) {
            'super_admin' => 'Super Admin',
            'admin' => 'Administrator',
            'manager' => 'Manager',
            'cashier' => 'Cashier',
            default => ucfirst($this->role),
        };
    }

    // Mutators
    public function setPasswordAttribute($value)
    {
        $this->attributes['password'] = Hash::make($value);
    }

    public function setUsernameAttribute($value)
    {
        $this->attributes['username'] = strtolower(trim($value));
    }

    public function setEmailAttribute($value)
    {
        $this->attributes['email'] = strtolower(trim($value));
    }

    public function setFirstNameAttribute($value)
    {
        $this->attributes['first_name'] = ucfirst(trim($value));
    }

    public function setLastNameAttribute($value)
    {
        $this->attributes['last_name'] = ucfirst(trim($value));
    }

    // Authentication Methods
    public function attemptLogin(): bool
    {
        if ($this->is_locked) {
            return false;
        }

        if (!$this->is_active) {
            return false;
        }

        return true;
    }

    public function recordLoginAttempt(bool $successful = false, string $ipAddress = null): void
    {
        if ($successful) {
            $this->login_attempts = 0;
            $this->last_login_at = now();
            $this->last_login_ip = $ipAddress;
            $this->locked_until = null;
        } else {
            $this->login_attempts++;
            
            // Lock account after 5 failed attempts
            if ($this->login_attempts >= 5) {
                $this->locked_until = now()->addMinutes(30);
            }
        }
        
        $this->save();
    }

    public function unlock(): void
    {
        $this->login_attempts = 0;
        $this->locked_until = null;
        $this->save();
    }

    public function createSession(string $sessionToken, array $sessionData = []): AdminSession
    {
        return $this->sessions()->create([
            'session_token' => $sessionToken,
            'ip_address' => $sessionData['ip_address'] ?? request()->ip(),
            'user_agent' => $sessionData['user_agent'] ?? request()->userAgent(),
            'login_at' => now(),
            'last_activity_at' => now(),
            'device_type' => $sessionData['device_type'] ?? $this->detectDeviceType(),
            'browser' => $sessionData['browser'] ?? $this->detectBrowser(),
            'platform' => $sessionData['platform'] ?? $this->detectPlatform(),
        ]);
    }

    public function endSession(string $sessionToken): bool
    {
        $session = $this->sessions()->where('session_token', $sessionToken)->first();
        
        if ($session) {
            $session->update([
                'logout_at' => now(),
                'is_active' => false,
            ]);
            return true;
        }
        
        return false;
    }

    public function endAllSessions(): int
    {
        return $this->activeSessions()->update([
            'logout_at' => now(),
            'is_active' => false,
        ]);
    }

    // Permission Methods
    public function hasRole(string $role): bool
    {
        return $this->role === $role;
    }

    public function hasAnyRole(array $roles): bool
    {
        return in_array($this->role, $roles);
    }

    public function hasPermission(string $permission): bool
    {
        // Super admin has all permissions
        if ($this->role === 'super_admin') {
            return true;
        }

        // Check role-based permissions
        $rolePermissions = $this->getRolePermissions();
        if (in_array($permission, $rolePermissions)) {
            return true;
        }

        // Check custom permissions
        if ($this->permissions && in_array($permission, $this->permissions)) {
            return true;
        }

        return false;
    }

    public function canManageUsers(): bool
    {
        return $this->hasAnyRole(['super_admin', 'admin']);
    }

    public function canManageProducts(): bool
    {
        return $this->hasAnyRole(['super_admin', 'admin', 'manager']);
    }

    public function canProcessSales(): bool
    {
        return $this->hasAnyRole(['super_admin', 'admin', 'manager', 'cashier']);
    }

    public function canViewReports(): bool
    {
        return $this->hasAnyRole(['super_admin', 'admin', 'manager']);
    }

    public function canManageSettings(): bool
    {
        return $this->hasAnyRole(['super_admin', 'admin']);
    }

    private function getRolePermissions(): array
    {
        return match($this->role) {
            'super_admin' => ['*'], // All permissions
            'admin' => [
                'manage_users', 'manage_products', 'process_sales', 
                'view_reports', 'manage_settings', 'manage_categories'
            ],
            'manager' => [
                'manage_products', 'process_sales', 'view_reports', 'manage_categories'
            ],
            'cashier' => [
                'process_sales', 'view_products'
            ],
            default => [],
        };
    }

    // Statistics Methods
    public function getTodaysSales(): float
    {
        return $this->orders()
                   ->whereDate('created_at', today())
                   ->where('status', 'completed')
                   ->sum('total_amount');
    }

    public function getTotalSales(): float
    {
        return $this->orders()
                   ->where('status', 'completed')
                   ->sum('total_amount');
    }

    public function getTotalOrders(): int
    {
        return $this->orders()->where('status', 'completed')->count();
    }

    public function getAverageOrderValue(): float
    {
        $totalOrders = $this->getTotalOrders();
        if ($totalOrders === 0) {
            return 0;
        }
        
        return $this->getTotalSales() / $totalOrders;
    }

    // Utility Methods
    private function detectDeviceType(): string
    {
        $userAgent = request()->userAgent();
        
        if (preg_match('/Mobile|Android|iPhone|iPad/', $userAgent)) {
            if (preg_match('/iPad/', $userAgent)) {
                return 'tablet';
            }
            return 'mobile';
        }
        
        return 'desktop';
    }

    private function detectBrowser(): string
    {
        $userAgent = request()->userAgent();
        
        if (preg_match('/Chrome/', $userAgent)) return 'Chrome';
        if (preg_match('/Firefox/', $userAgent)) return 'Firefox';
        if (preg_match('/Safari/', $userAgent)) return 'Safari';
        if (preg_match('/Edge/', $userAgent)) return 'Edge';
        if (preg_match('/Opera/', $userAgent)) return 'Opera';
        
        return 'Unknown';
    }

    private function detectPlatform(): string
    {
        $userAgent = request()->userAgent();
        
        if (preg_match('/Windows/', $userAgent)) return 'Windows';
        if (preg_match('/Mac/', $userAgent)) return 'macOS';
        if (preg_match('/Linux/', $userAgent)) return 'Linux';
        if (preg_match('/Android/', $userAgent)) return 'Android';
        if (preg_match('/iOS/', $userAgent)) return 'iOS';
        
        return 'Unknown';
    }

    // Boot method
    protected static function boot()
    {
        parent::boot();

        static::creating(function ($user) {
            // Generate username if not provided
            if (empty($user->username)) {
                $user->username = strtolower($user->first_name . '.' . $user->last_name);
            }
        });
    }
}

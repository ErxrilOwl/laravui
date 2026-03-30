<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Facades\DB;
use Laravel\Sanctum\HasApiTokens;
use Spatie\Permission\Traits\HasRoles;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory;
    use Notifiable;
    use HasRoles;
    use HasApiTokens;

    protected $appends = ['full_name', 'is_admin', 'role'];

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'first_name',
        'last_name',
        'email',
        'password',
        'last_active_at'
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    protected function getFullNameAttribute()
    {
        return $this->first_name . " " . $this->last_name;
    }

    protected function getRoleAttribute()
    {
        return count($this->getRoleNames()) ? $this->getRoleNames()[0] : "";
    }

    protected function getIsAdminAttribute()
    {
        return $this->hasAnyRole(['super_admin']);
    }

    public function scopeFilter($query)
    {
        $query->when(request()->user_name ?? false, function($sq) {
            $sq->where(DB::raw("concat(first_name, ' ', last_name)"), 'LIKE', '%'.request()->user_name.'%');
        });

        $query->when(request()->role ?? false, function($sq) {
            $sq->whereHas('roles', function($ssq) {
                $ssq->where('id', request()->role);
            });
        });

        $query->when($filters['search'] ?? false, function($sq) {
            $sq->where(DB::raw("concat(first_name, last_name)"), "LIKE", "%".request()->search."%")
                ->orWhere('email', 'LIKE', "%".request()->search."%");
        });
    }
}

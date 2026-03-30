<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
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

    /**
     * علاقة المستخدم بالسلع (كل مستخدم لديه عدة سلع)
     */
    public function items()
    {
        return $this->hasMany(Item::class);
    }

    /**
     * علاقة المستخدم بطلبات التبادل التي أرسلها
     */
    public function sentSwapRequests()
    {
        return $this->hasMany(SwapRequest::class, 'requester_id');
    }

    /**
     * علاقة المستخدم بطلبات التبادل التي استلمها (على سلعه)
     */
    public function receivedSwapRequests()
    {
        return $this->hasManyThrough(
            SwapRequest::class,
            Item::class,
            'user_id', // Foreign key on items table
            'requested_item_id', // Foreign key on swap_requests table
            'id', // Local key on users table
            'id' // Local key on items table
        );
    }
}

<?php

namespace App\Models;

use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $table = 'users';
    protected $primaryKey = 'user_id';

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'nama',
        'email',
        'password',
        'peran',
        'aktif',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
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
    protected $casts = [
        'email_verified_at' => 'datetime',
        'aktif' => 'boolean',
    ];

    /**
     * Check if user is admin
     */
    public function isAdmin()
    {
        return $this->peran === 'admin';
    }

    /**
     * Check if user is operator
     */
    public function isOperator()
    {
        return $this->peran === 'operator';
    }

    /**
     * Get kualitas karet records for this user
     */
    public function kualitasKaret()
    {
        return $this->hasMany(KualitasKaret::class, 'user_id', 'user_id');
    }

    /**
     * Scope untuk filter user aktif
     */
    public function scopeAktif($query)
    {
        return $query->where('aktif', true);
    }

    /**
     * Scope untuk filter berdasarkan peran
     */
    public function scopeByPeran($query, $peran)
    {
        return $query->where('peran', $peran);
    }

    /**
     * Get user's full name with role
     */
    public function getFullNameWithRoleAttribute()
    {
        return $this->nama . ' (' . ucfirst($this->peran) . ')';
    }

    /**
     * Get user's initials for avatar
     */
    public function getInitialsAttribute()
    {
        $nameParts = explode(' ', $this->nama);
        if (count($nameParts) >= 2) {
            return strtoupper(substr($nameParts[0], 0, 1) . substr($nameParts[1], 0, 1));
        }
        return strtoupper(substr($this->nama, 0, 2));
    }

    /**
     * Check if user can access admin features
     */
    public function canAccessAdmin()
    {
        return $this->isAdmin() && $this->aktif;
    }

    /**
     * Get the route key name for Laravel.
     */
    public function getRouteKeyName()
    {
        return 'user_id';
    }
}

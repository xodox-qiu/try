<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use Spatie\Permission\Traits\HasRoles;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable, HasRoles;

    /**
     * Kolom yang bisa diisi mass assignment.
     *
     * @var array<int, string>
     */
    protected $fillable = ["name", "email", "password", "alamat", "no_telepon"];

    /**
     * Kolom yang disembunyikan ketika serialisasi (misalnya saat dikirim ke API).
     *
     * @var array<int, string>
     */
    protected $hidden = ["password", "remember_token"];

    /**
     * Konversi otomatis tipe data kolom tertentu.
     *
     * @var array<string, string>
     */
    protected $casts = [
        "email_verified_at" => "datetime",
        "password" => "hashed",
    ];
}

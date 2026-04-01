<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable; // Hapus HasApiTokens di sini

    protected $table = 'users'; // Pastikan Laravel tahu nama tabelnya
    protected $primaryKey = 'UserID'; // Sesuai Gambar Kerja UKK
    
    // Matikan auto-increment jika UserID kamu bukan tipe integer yang bertambah otomatis
    // Tapi jika di migration pake $table->id('UserID'), biarkan saja.

    protected $fillable = [
        'Username',
        'Email',
        'Password',
        'NamaLengkap',
        'Alamat',
        'role',
    ];

    protected $hidden = [
        'Password',
        'remember_token',
    ];

    /**
     * Get the password for the user.
     */
    public function getAuthPassword()
    {
        return $this->Password;
    }

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'Password' => 'hashed',
        ];
    }
}
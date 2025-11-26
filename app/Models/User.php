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
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'cedula',
        'rol',
        'telefono',
        'departamento_id',
        'direccion',
        'ciudad',
        'url_avatar',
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
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    // Relación con las solicitudes
    public function solicitudes()
    {
        return $this->hasMany(Solicitud::class);
    }

    public function departamento()
    {
        return $this->belongsTo(Departamento::class);
    }

    public function salidas()
    {
        return $this->hasMany(Salida::class);
    }

    public function favoriteSections()
    {
        return $this->hasMany(FavoriteSection::class, 'user_id');
    }

    public function hasRole($role)
    {
        return $this->rol === $role;
    }

}

<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;
    
    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'rut',
        'nombre',
        'apellido',
        'email',
        'password',
        'roles_id',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
        // 'roles_id',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
    ];

    public function rol(): BelongsTo
    {
        return $this->belongsTo(Rol::class, 'roles_id');
    }

    protected static function booted()
    {
        static::creating(function ($user) {
            if (!$user->roles_id) {
                $user->roles_id = Rol::USER;
            }
        });
    }

    public function getRutFormateadoAttribute(): ?string
    {
        if (! $this->rut) {
            return null;
        }

        $rut = $this->rut;

        $numero = substr($rut, 0, -1);
        $dv = substr($rut, -1);
        
        return number_format((int) $numero, 0, '', '.') . '-' . strtoupper($dv);
    }
}

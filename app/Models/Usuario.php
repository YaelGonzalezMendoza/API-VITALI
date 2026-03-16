<?php

namespace App\Models;

use Illuminate\Auth\Passwords\CanResetPassword;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class Usuario extends Authenticatable
{
    use CanResetPassword, HasFactory, Notifiable;

    protected $table = 'usuarios';

    public $timestamps = false;

    protected $fillable = [
        'id_rol',
        'nombre',
        'apellido_paterno',
        'apellido_materno',
        'correo_electronico',
        'password',
        'fecha_nacimiento',
        'curp',
        'estado',
        'fecha_registro',
    ];

    protected $hidden = ['password', 'remember_token'];

    protected function casts(): array
    {
        return [
            'password' => 'hashed',
            'fecha_registro' => 'datetime',
            'fecha_nacimiento' => 'date',
        ];
    }

    public function getEmailForPasswordReset(): string
    {
        return $this->correo_electronico;
    }

    public function rol(): BelongsTo
    {
        return $this->belongsTo(Rol::class, 'id_rol');
    }

    public function paciente(): HasOne
    {
        return $this->hasOne(Paciente::class, 'id_usuario');
    }

    public function medico(): HasOne
    {
        return $this->hasOne(Medico::class, 'id_usuario');
    }

    public function getNombreCompletoAttribute(): string
    {
        return trim("{$this->nombre} {$this->apellido_paterno} {$this->apellido_materno}");
    }

    public function createToken(): string
    {
        $token = bin2hex(random_bytes(40));
        if (\Illuminate\Support\Facades\Schema::hasColumn('usuarios', 'api_token')) {
            $this->forceFill(['api_token' => hash('sha256', $token)])->save();
        }
        return $token;
    }
}

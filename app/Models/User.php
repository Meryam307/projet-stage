<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'telephone',
        'cin',
        'service',
        'niveau',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password'          => 'hashed',
        ];
    }

    // Relations
    public function reclamations()
    {
        return $this->hasMany(Reclamation::class);
    }

    public function historiques()
    {
        return $this->hasMany(Historique::class);
    }

    public function notifications()
    {
        return $this->hasMany(Notification::class);
    }

    // Helpers rôles
    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    public function isResponsable(): bool
    {
        return $this->role === 'responsable';
    }

    public function isCitoyen(): bool
    {
        return $this->role === 'citoyen';
    }

    // Méthodes diagramme
    public function seConnecter(): bool
    {
        return auth()->check();
    }

    public function seDeconnecter(): void
    {
        auth()->logout();
    }

    public function modifierProfil(array $data): void
    {
        $this->update($data);
    }
}
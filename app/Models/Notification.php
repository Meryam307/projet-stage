<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Notification extends Model
{
    protected $fillable = [
        'user_id',
        'reclamation_id',
        'message',
        'lu',
        'date_lecture',
        'date_envoi',
    ];

    protected $casts = [
        'lu'           => 'boolean',
        'date_lecture' => 'datetime',
        'date_envoi'   => 'datetime',
    ];

    // Relations
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function reclamation()
    {
        return $this->belongsTo(Reclamation::class);
    }

    // Méthodes diagramme
    public function envoyer(): void
    {
        $this->update(['date_envoi' => now()]);
    }

    public function marquerCommeLu(): void
    {
        $this->update([
            'lu'           => true,
            'date_lecture' => now(),
        ]);
    }
}
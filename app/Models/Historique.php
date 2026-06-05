<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Historique extends Model
{
    protected $table = 'historique';

    protected $fillable = [
        'reclamation_id',
        'user_id',
        'ancien_statut',
        'nouveau_statut',
        'commentaire',
    ];

    // Relations
    public function reclamation()
    {
        return $this->belongsTo(Reclamation::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Méthode diagramme
    public function enregistrer(): void
    {
        $this->save();
    }
}
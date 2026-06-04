<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Reclamation extends Model
{
    protected $fillable = [
        'user_id',
        'categorie_id',
        'titre',
        'description',
        'statut',
        'reponse',
        'fichier',
        'latitude',
        'longitude',
        'adresse',
    ];

    // Relations
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function categorie()
    {
        return $this->belongsTo(Categorie::class);
    }

    public function historiques()
    {
        return $this->hasMany(Historique::class);
    }

    public function notifications()
    {
        return $this->hasMany(Notification::class);
    }

    // Méthodes diagramme
    public function changerStatut(string $nouveauStatut, string $commentaire = null): void
    {
        $ancienStatut = $this->statut;
        $this->update(['statut' => $nouveauStatut]);

        Historique::create([
            'reclamation_id' => $this->id,
            'user_id'        => auth()->id(),
            'ancien_statut'  => $ancienStatut,
            'nouveau_statut' => $nouveauStatut,
            'commentaire'    => $commentaire,
        ]);
    }

    public function getHistorique()
    {
        return $this->historiques()->orderBy('created_at', 'desc')->get();
    }

    public function notifierCitoyen(string $message): void
    {
        Notification::create([
            'user_id'        => $this->user_id,
            'reclamation_id' => $this->id,
            'message'        => $message,
            'date_envoi'     => now(),
        ]);
    }
}
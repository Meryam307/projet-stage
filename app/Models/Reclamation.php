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
}
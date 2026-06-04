<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Categorie extends Model
{
    protected $fillable = [
        'nom',
        'description',
    ];

    // Relations
    public function reclamations()
    {
        return $this->hasMany(Reclamation::class);
    }

    // Méthodes diagramme
    public function getReclamations()
    {
        return $this->reclamations()->get();
    }

    public function compterReclamations(): int
    {
        return $this->reclamations()->count();
    }
}
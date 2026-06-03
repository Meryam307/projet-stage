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
}
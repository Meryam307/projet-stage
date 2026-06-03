<?php
namespace Database\Seeders;

use App\Models\User;
use App\Models\Categorie;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Admin
        User::create([
            'name'     => 'Administrateur',
            'email'    => 'admin@reclaflow.ma',
            'password' => Hash::make('password'),
            'role'     => 'admin',
        ]);

        // Responsable
        User::create([
            'name'     => 'Mohamed Responsable',
            'email'    => 'responsable@reclaflow.ma',
            'password' => Hash::make('password'),
            'role'     => 'responsable',
        ]);

        // Citoyen
        User::create([
            'name'     => 'Ahmed Citoyen',
            'email'    => 'citoyen@reclaflow.ma',
            'password' => Hash::make('password'),
            'role'     => 'citoyen',
        ]);

        // Catégories
        $categories = [
            ['nom' => 'Voirie',     'description' => 'Routes, trottoirs, nids de poule'],
            ['nom' => 'Éclairage', 'description' => 'Lampadaires, éclairage public'],
            ['nom' => 'Eau',        'description' => 'Fuites, coupures d\'eau'],
            ['nom' => 'Propreté',  'description' => 'Déchets, nettoyage'],
            ['nom' => 'Espaces verts', 'description' => 'Parcs, jardins publics'],
            ['nom' => 'Transport', 'description' => 'Bus, pistes cyclables'],
        ];

        foreach ($categories as $cat) {
            Categorie::create($cat);
        }
    }
}
<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Reclamation;
use App\Models\Categorie;
use App\Models\Notification;

class CitoyenController extends Controller
{
    public function dashboard()
    {
        $reclamations = Reclamation::where('user_id', auth()->id())
                                   ->latest()
                                   ->take(5)
                                   ->get();
        return view('citoyen.dashboard', compact('reclamations'));
    }

    public function index()
    {
        $reclamations = Reclamation::where('user_id', auth()->id())
                                   ->latest()
                                   ->get();
        return view('citoyen.reclamations', compact('reclamations'));
    }

    public function create()
    {
        $categories = Categorie::all();
        return view('citoyen.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'titre'        => 'required|string|max:255',
            'description'  => 'required|string',
            'categorie_id' => 'required|exists:categories,id',
            'fichier'      => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:2048',
        ]);

        $fichier = null;
        if ($request->hasFile('fichier')) {
            $fichier = $request->file('fichier')->store('reclamations', 'public');
        }

        Reclamation::create([
            'user_id'      => auth()->id(),
            'categorie_id' => $request->categorie_id,
            'titre'        => $request->titre,
            'description'  => $request->description,
            'fichier'      => $fichier,
            'statut'       => 'soumise',
            'latitude'     => $request->latitude,
            'longitude'    => $request->longitude,
            'adresse'      => $request->adresse,
        ]);

        return redirect()->route('citoyen.reclamations')
                         ->with('success', 'Réclamation soumise avec succès!');
    }

    public function show($id)
    {
        $reclamation = Reclamation::where('user_id', auth()->id())
                                  ->findOrFail($id);
        return view('citoyen.show', compact('reclamation'));
    }

    public function marquerLu($id)
    {
        $notif = Notification::where('user_id', auth()->id())
                              ->findOrFail($id);
        $notif->marquerCommeLu();
        return back();
    }
}
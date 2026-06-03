<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Reclamation;
use App\Models\Historique;
use App\Models\Notification;

class ResponsableController extends Controller
{
    public function dashboard()
    {
        $total      = Reclamation::count();
        $enCours    = Reclamation::where('statut', 'en_cours')->count();
        $resolues   = Reclamation::where('statut', 'resolue')->count();
        $enAttente  = Reclamation::where('statut', 'en_attente')->count();

        $reclamations = Reclamation::with(['user', 'categorie'])
                                   ->latest()
                                   ->take(5)
                                   ->get();

        return view('responsable.dashboard', compact(
            'total', 'enCours', 'resolues', 'enAttente', 'reclamations'
        ));
    }

    public function index()
    {
        $reclamations = Reclamation::with(['user', 'categorie'])
                                   ->latest()
                                   ->get();
        return view('responsable.reclamations', compact('reclamations'));
    }

    public function show($id)
    {
        $reclamation = Reclamation::with(['user', 'categorie', 'historiques'])
                                  ->findOrFail($id);
        return view('responsable.show', compact('reclamation'));
    }

    public function updateStatut(Request $request, $id)
    {
        $request->validate([
            'statut'      => 'required|in:recue,en_cours,en_attente,resolue,rejetee',
            'commentaire' => 'nullable|string',
        ]);

        $reclamation = Reclamation::findOrFail($id);
        $ancienStatut = $reclamation->statut;

        $reclamation->update(['statut' => $request->statut]);

        // Historique
        Historique::create([
            'reclamation_id' => $reclamation->id,
            'user_id'        => auth()->id(),
            'ancien_statut'  => $ancienStatut,
            'nouveau_statut' => $request->statut,
            'commentaire'    => $request->commentaire,
        ]);

        // Notification citoyen
        Notification::create([
            'user_id'        => $reclamation->user_id,
            'reclamation_id' => $reclamation->id,
            'message'        => 'Votre réclamation "' . $reclamation->titre . '" est maintenant : ' . $request->statut,
        ]);

        return redirect()->route('responsable.show', $id)
                         ->with('success', 'Statut mis à jour avec succès!');
    }

    public function repondre(Request $request, $id)
    {
        $request->validate([
            'reponse' => 'required|string',
        ]);

        $reclamation = Reclamation::findOrFail($id);
        $reclamation->update(['reponse' => $request->reponse]);

        // Notification citoyen
        Notification::create([
            'user_id'        => $reclamation->user_id,
            'reclamation_id' => $reclamation->id,
            'message'        => 'Vous avez reçu une réponse pour votre réclamation "' . $reclamation->titre . '"',
        ]);

        return redirect()->route('responsable.show', $id)
                         ->with('success', 'Réponse envoyée avec succès!');
    }
}
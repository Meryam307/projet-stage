<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Reclamation;
use App\Models\Categorie;
use App\Models\Notification;

class AdminController extends Controller
{
    public function dashboard()
    {
        $totalUsers        = User::count();
        $totalReclamations = Reclamation::count();
        $resolues          = Reclamation::where('statut', 'resolue')->count();
        $enCours           = Reclamation::where('statut', 'en_cours')->count();
        $rejetees          = Reclamation::where('statut', 'rejetee')->count();
        $totalCategories   = Categorie::count();

        $reclamations = Reclamation::with(['user', 'categorie'])
                                   ->latest()
                                   ->take(10)
                                   ->get();

        // Carte globale — toutes les réclamations géolocalisées
        $reclamationsMap = Reclamation::with(['user', 'categorie'])
                                      ->whereNotNull('latitude')
                                      ->whereNotNull('longitude')
                                      ->get();

        return view('admin.dashboard', compact(
            'totalUsers', 'totalReclamations', 'resolues',
            'enCours', 'rejetees', 'totalCategories',
            'reclamations', 'reclamationsMap'
        ));
    }

    // Users
    public function index()
    {
        $users = User::latest()->get();
        return view('admin.users', compact('users'));
    }

    public function edit($id)
    {
        $user = User::findOrFail($id);
        return view('admin.edit_user', compact('user'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'name'  => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $id,
            'role'  => 'required|in:citoyen,responsable,admin',
        ]);

        User::findOrFail($id)->update($request->only('name', 'email', 'role'));

        return redirect()->route('admin.index')
                         ->with('success', 'Utilisateur mis à jour!');
    }

    public function destroy($id)
    {
        User::findOrFail($id)->delete();
        return redirect()->route('admin.index')
                         ->with('success', 'Utilisateur supprimé!');
    }

    // Categories
    public function categories()
    {
        $categories = Categorie::withCount('reclamations')->get();
        return view('admin.categories', compact('categories'));
    }

    public function storeCategorie(Request $request)
    {
        $request->validate([
            'nom'         => 'required|string|max:255',
            'description' => 'nullable|string',
        ]);

        Categorie::create($request->only('nom', 'description'));

        return redirect()->route('admin.categories')
                         ->with('success', 'Catégorie ajoutée!');
    }

    public function deleteCategorie($id)
    {
        Categorie::findOrFail($id)->delete();
        return redirect()->route('admin.categories')
                         ->with('success', 'Catégorie supprimée!');
    }

    // Reclamations
    public function reclamations()
    {
        $reclamations = Reclamation::with(['user', 'categorie'])
                                   ->latest()
                                   ->get();
        return view('admin.reclamations', compact('reclamations'));
    }

    // Notifications
    public function marquerLu($id)
    {
        $notif = Notification::where('user_id', auth()->id())
                              ->findOrFail($id);
        $notif->marquerCommeLu();
        return back();
    }
}
<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use App\Models\Parents;

class ParentController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        Gate::authorize('parents.view');
        $query = Parents::query();

        if ($request->filled('search')) {
            $search = trim((string) $request->input('search'));
            $query->where(function ($q) use ($search) {
                $q->where('nom', 'LIKE', "%{$search}%")
                    ->orWhere('prenom', 'LIKE', "%{$search}%")
                    ->orWhere('email', 'LIKE', "%{$search}%")
                    ->orWhere('telephone', 'LIKE', "%{$search}%");
            });
        }

        $parents = $query->withCount('students')->latest()->paginate(10);

        return view('admin.parents.index', compact('parents'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        Gate::authorize('parents.create');
        return view('admin.parents.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        Gate::authorize('parents.create');
        $validated = $request->validate([
            'nom' => 'required|string|max:255|regex:/^[a-zA-ZÀ-ÿ\s\-]+$/',
            'prenom' => 'required|string|max:255|regex:/^[a-zA-ZÀ-ÿ\s\-]+$/',
            'profession' => 'nullable|string|max:255',
            'email' => 'required|email|unique:parents,email|max:255',
            'telephone' => 'required|string|regex:/^[\+]?[0-9\-\(\)\s]+$/|max:20',
            'autre_telephone' => 'nullable|string|regex:/^[\+]?[0-9\-\(\)\s]+$/|max:20',
            'adresse' => 'required|string|max:500',
        ]);

        Parents::create($validated);

        return redirect()->route('admin.parent.index')
            ->with('success', 'Parent créé avec succès.');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        Gate::authorize('parents.view');
        $parent = Parents::with(['students.inscriptions.classe', 'user'])->findOrFail($id);
        return view('admin.parents.show', compact('parent'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        Gate::authorize('parents.update');
        $parent = Parents::findOrFail($id);
        return view('admin.parents.edit', compact('parent'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        Gate::authorize('parents.update');
        $validated = $request->validate([
            'nom' => 'required|string|max:255|regex:/^[a-zA-ZÀ-ÿ\s\-]+$/',
            'prenom' => 'required|string|max:255|regex:/^[a-zA-ZÀ-ÿ\s\-]+$/',
            'profession' => 'nullable|string|max:255',
            'email' => 'required|email|unique:parents,email,'.$id.'|max:255',
            'telephone' => 'required|string|regex:/^[\+]?[0-9\-\(\)\s]+$/|max:20',
            'autre_telephone' => 'nullable|string|regex:/^[\+]?[0-9\-\(\)\s]+$/|max:20',
            'adresse' => 'required|string|max:500',
        ]);

        $parent = Parents::findOrFail($id);
        $parent->update($validated);

        return redirect()->route('admin.parent.index')
            ->with('success', 'Parent mis à jour avec succès.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        Gate::authorize('parents.delete');
        $parent = Parents::findOrFail($id);
        $parent->delete();

        return redirect()->route('admin.parent.index')
            ->with('success', 'Parent supprimé avec succès.');
    }
}

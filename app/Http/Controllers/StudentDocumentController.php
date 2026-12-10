<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Student;
use App\Models\StudentDocument;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;

class StudentDocumentController extends Controller
{
    /**
     *  Liste des documents d'un élève
     */
    public function index($student_id)
    {
        Gate::authorize('documents_eleves.view');
        $student = Student::findOrFail($student_id);
        $documents = $student->documents;
        return view('admin.etudiant.documents.index', compact('student', 'documents'));
    }

    /**
     *  Upload
     */
    public function store(Request $request)
    {
        Gate::authorize('documents_eleves.create');
        $request->validate([
            'student_id' => 'required|exists:students,id',
            'titre' => 'required|string|max:255',
            'type' => 'nullable|string|max:100',
            'document' => 'required|file|mimes:pdf,jpg,jpeg,png,doc,docx|max:5120', // 5MB max
        ]);

        $student = Student::findOrFail($request->student_id);
        $file = $request->file('document');

        $path = $file->store('students/documents', 'public');

        StudentDocument::create([
            'student_id' => $student->id,
            'titre' => $request->titre,
            'type' => $request->type,
            'file_path' => $path,
            'file_type' => $file->getClientOriginalExtension(),
            'file_size' => $file->getSize(),
        ]);

        return back()->with('success', 'Document ajouté.');
    }

    /**
     *  Téléchargement sécurisé
     */
    public function download(StudentDocument $document)
    {
        Gate::authorize('documents_eleves.view');
        if (!Storage::disk('public')->exists($document->file_path)) {
            return back()->with('error', 'Fichier introuvable sur le serveur.');
        }

        return Storage::disk('public')->download($document->file_path, $document->titre . '.' . $document->file_type);
    }

    /**
     *  Suppression
     */
    public function destroy(StudentDocument $document)
    {
        Gate::authorize('documents_eleves.delete');
        Storage::disk('public')->delete($document->file_path);
        $document->delete();

        return back()->with('success', 'Document supprimé.');
    }
}

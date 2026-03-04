<?php

namespace App\Http\Controllers\App;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\Decision;
use App\Models\Document;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\View\View;
use Illuminate\Support\Facades\Storage;

/**
 * Contrôleur GED — M06.
 * Stockage sécurisé hors webroot (disk: private).
 * Upload, liste, téléchargement et suppression.
 */
class DocumentController extends Controller
{
    const CATEGORIES = [
        'rapport'         => 'Rapport',
        'compte_rendu'    => 'Compte-rendu',
        'decision'        => 'Décision officielle',
        'annexe'          => 'Annexe',
        'correspondance'  => 'Correspondance',
        'autre'           => 'Autre',
    ];

    /**
     * Liste des documents d'une décision.
     */
    public function index(Request $request): View
    {
        $query = Document::with(['decision', 'uploadePar'])->latest();

        if ($request->filled('decision_id')) {
            $query->where('decision_id', $request->decision_id);
        }
        if ($request->filled('categorie')) {
            $query->where('categorie', $request->categorie);
        }
        if ($request->boolean('confidentiel_only')) {
            $query->where('confidentiel', true);
        }

        $documents  = $query->paginate(20)->withQueryString();
        $categories = self::CATEGORIES;

        return view('app.documents.index', compact('documents', 'categories'));
    }

    /**
     * Upload et attache un document à une décision.
     */
    public function store(Request $request, Decision $decision): RedirectResponse
    {
        $this->authorize('update', $decision);

        $validated = $request->validate([
            'fichier'      => ['required', 'file', 'max:20480',
                              'mimes:pdf,doc,docx,xls,xlsx,ppt,pptx,odt,ods,odp,jpg,jpeg,png,zip'],
            'titre'        => ['required', 'string', 'max:255'],
            'description'  => ['nullable', 'string', 'max:2000'],
            'categorie'    => ['required', 'in:' . implode(',', array_keys(self::CATEGORIES))],
            'confidentiel' => ['boolean'],
        ]);

        $file    = $request->file('fichier');
        $path    = $file->store('documents/' . $decision->id, 'private');
        $version = Document::where('decision_id', $decision->id)->max('version') + 1;

        $doc = Document::create([
            'decision_id'          => $decision->id,
            'uploaded_by'          => $request->user()->id,
            'titre'                => $validated['titre'],
            'description'          => $validated['description'] ?? null,
            'fichier_path'         => $path,
            'fichier_nom_original' => $file->getClientOriginalName(),
            'fichier_mime'         => $file->getMimeType(),
            'fichier_taille'       => $file->getSize(),
            'categorie'            => $validated['categorie'],
            'version'              => $version,
            'confidentiel'         => $request->boolean('confidentiel'),
        ]);

        AuditLog::journal(
            action: 'upload_document',
            entite: $doc,
            description: "Document « {$doc->titre} » (v{$version}) ajouté à la décision {$decision->numero_reference}",
            tags: ['ged', 'upload'],
        );

        return back()->with('success', "Document « {$doc->titre} » (v{$version}) ajouté avec succès.");
    }

    /**
     * Télécharger un document (route protégée + audit).
     */
    public function download(Request $request, Document $document): Response
    {
        $this->authorize('view', $document->decision);

        if (! Storage::disk('private')->exists($document->fichier_path)) {
            abort(404, 'Fichier introuvable.');
        }

        AuditLog::journal(
            action: 'download',
            entite: $document,
            description: "Téléchargement du document « {$document->titre} »",
            tags: ['ged', 'download'],
        );

        return response(
            Storage::disk('private')->get($document->fichier_path),
            200,
            [
                'Content-Type'           => $document->fichier_mime ?? 'application/octet-stream',
                'Content-Disposition'    => 'attachment; filename="' . $document->fichier_nom_original . '"',
                'X-Content-Type-Options' => 'nosniff',
            ]
        );
    }

    /**
     * Suppression logique (soft delete).
     */
    public function destroy(Document $document): RedirectResponse
    {
        $this->authorize('update', $document->decision);

        $titre = $document->titre;

        AuditLog::journal(
            action: 'delete_document',
            entite: $document,
            description: "Document « {$titre} » supprimé de la décision {$document->decision->numero_reference}",
            tags: ['ged', 'delete'],
        );

        $document->delete();

        return back()->with('success', "Document « {$titre} » supprimé.");
    }
}

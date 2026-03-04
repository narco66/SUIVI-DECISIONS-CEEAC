<?php

namespace App\Http\Controllers\App;

use App\Http\Controllers\Controller;
use App\Models\CadreStrategique;
use App\Models\Departement;
use App\Models\Direction;
use App\Models\Instance;
use App\Models\SourceFinancement;
use App\Models\Thematique;
use App\Models\TypeActe;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Spatie\Permission\Models\Role;

/**
 * Contrôleur Administration (M11 — Paramétrage institutionnel).
 * Réservé aux administrateurs.
 */
class AdminController extends Controller
{
    /** Tableau de bord administration */
    public function index(): View
    {
        return view('app.admin.index', [
            'stats' => [
                'utilisateurs'        => User::count(),
                'departements'        => Departement::count(),
                'directions'          => Direction::count(),
                'instances'           => Instance::count(),
                'thematiques'         => Thematique::count(),
                'types_actes'         => TypeActe::count(),
                'roles'               => Role::count(),
                'cadres_strategiques' => CadreStrategique::count(),
                'sources_financement' => SourceFinancement::count(),
            ],
        ]);
    }

    // ─── Départements ─────────────────────────────────────

    public function departements(): View
    {
        return view('app.admin.departements', [
            'departements' => Departement::withCount('directions')
                ->with('responsable')
                ->orderBy('libelle')
                ->withTrashed()
                ->get(),
            'utilisateurs' => User::where('actif', true)->orderBy('name')->get(),
            'types'        => Departement::TYPES_LABELS,
        ]);
    }

    public function storeDepartement(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'code'                => ['required', 'string', 'max:20', 'unique:departements,code'],
            'libelle'             => ['required', 'string', 'max:200'],
            'type'                => ['required', 'in:COMMISSARIAT,SG,PRESIDENCE,CABINET'],
            'responsable_user_id' => ['nullable', 'exists:users,id'],
            'actif'               => ['boolean'],
        ]);

        Departement::create($validated + ['actif' => $request->boolean('actif', true)]);

        return back()->with('success', 'Département créé avec succès.');
    }

    public function updateDepartement(Request $request, Departement $departement): RedirectResponse
    {
        $validated = $request->validate([
            'code'                => ['required', 'string', 'max:20', "unique:departements,code,{$departement->id}"],
            'libelle'             => ['required', 'string', 'max:200'],
            'type'                => ['required', 'in:COMMISSARIAT,SG,PRESIDENCE,CABINET'],
            'responsable_user_id' => ['nullable', 'exists:users,id'],
            'actif'               => ['boolean'],
        ]);

        $departement->update($validated + ['actif' => $request->boolean('actif', true)]);

        return back()->with('success', 'Département mis à jour.');
    }

    public function destroyDepartement(Departement $departement): RedirectResponse
    {
        $departement->delete();

        return back()->with('success', "Département « {$departement->libelle} » archivé.");
    }

    // ─── Directions ───────────────────────────────────────

    public function directions(): View
    {
        return view('app.admin.directions', [
            'directions'   => Direction::withCount(['actions', 'users'])->with('departement')->orderBy('libelle')->get(),
            'departements' => Departement::actif()->orderBy('libelle')->get(),
        ]);
    }

    public function storeDirection(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'code'           => ['required', 'string', 'max:20', 'unique:directions,code'],
            'sigle'          => ['nullable', 'string', 'max:20'],
            'libelle'        => ['required', 'string', 'max:200'],
            'type'           => ['required', 'in:technique,appui_soutien,departement_commissaire,cabinet,presidence'],
            'departement_id' => ['nullable', 'exists:departements,id'],
            'actif'          => ['boolean'],
        ]);

        Direction::create($validated + ['actif' => $request->boolean('actif', true)]);

        return back()->with('success', 'Direction créée avec succès.');
    }

    public function updateDirection(Request $request, Direction $direction): RedirectResponse
    {
        $validated = $request->validate([
            'code'           => ['required', 'string', 'max:20', "unique:directions,code,{$direction->id}"],
            'sigle'          => ['nullable', 'string', 'max:20'],
            'libelle'        => ['required', 'string', 'max:200'],
            'type'           => ['required', 'in:technique,appui_soutien,departement_commissaire,cabinet,presidence'],
            'departement_id' => ['nullable', 'exists:departements,id'],
            'actif'          => ['boolean'],
        ]);

        $direction->update($validated + ['actif' => $request->boolean('actif', true)]);

        return back()->with('success', 'Direction mise à jour.');
    }

    // ─── Instances ────────────────────────────────────────

    public function instances(): View
    {
        return view('app.admin.instances', [
            'instances' => Instance::withCount('decisions')->orderBy('libelle')->get(),
        ]);
    }

    public function storeInstance(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'code'    => ['required', 'string', 'max:20', 'unique:instances,code'],
            'libelle' => ['required', 'string', 'max:200'],
            'actif'   => ['boolean'],
        ]);

        Instance::create($validated + ['actif' => $request->boolean('actif', true)]);

        return back()->with('success', 'Instance créée.');
    }

    // ─── Utilisateurs ─────────────────────────────────────

    public function utilisateurs(): View
    {
        return view('app.admin.utilisateurs', [
            'utilisateurs' => User::with('roles')->orderBy('name')->paginate(20),
            'roles'        => Role::orderBy('name')->get(),
            'directions'   => Direction::actif()->get(),
        ]);
    }

    public function updateUtilisateur(Request $request, User $user): RedirectResponse
    {
        $request->validate([
            'role'         => ['required', 'string', 'exists:roles,name'],
            'direction_id' => ['nullable', 'exists:directions,id'],
            'actif'        => ['boolean'],
        ]);

        $user->syncRoles([$request->role]);
        $user->update([
            'direction_id' => $request->direction_id,
            'actif'        => $request->boolean('actif', true),
        ]);

        return back()->with('success', "Utilisateur « {$user->name} » mis à jour.");
    }

    // ─── Types d'actes ────────────────────────────────────

    public function typesActes(): View
    {
        return view('app.admin.types_actes', [
            'typesActes' => TypeActe::withCount('decisions')->orderBy('libelle')->get(),
        ]);
    }

    public function storeTypeActe(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'code'    => ['required', 'string', 'max:20', 'unique:types_actes,code'],
            'libelle' => ['required', 'string', 'max:200'],
        ]);

        TypeActe::create($validated + ['actif' => true]);

        return back()->with('success', 'Type d\'acte créé.');
    }

    // ─── Cadres stratégiques ──────────────────────────────

    public function cadresStrategiques(): View
    {
        return view('app.admin.cadres_strategiques', [
            'cadres' => CadreStrategique::withCount('objectifs')
                ->withTrashed()
                ->orderByDesc('annee_debut')
                ->get(),
        ]);
    }

    public function storeCadreStrategique(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'code'        => ['required', 'string', 'max:30', 'unique:cadres_strategiques,code'],
            'libelle'     => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:2000'],
            'annee_debut' => ['required', 'integer', 'min:2000', 'max:2100'],
            'annee_fin'   => ['required', 'integer', 'min:2000', 'max:2100', 'gte:annee_debut'],
            'actif'       => ['boolean'],
        ]);

        CadreStrategique::create($validated + [
            'actif'      => $request->boolean('actif', true),
            'created_by' => auth()->id(),
        ]);

        return back()->with('success', 'Cadre stratégique créé avec succès.');
    }

    public function updateCadreStrategique(Request $request, CadreStrategique $cadre): RedirectResponse
    {
        $validated = $request->validate([
            'code'        => ['required', 'string', 'max:30', "unique:cadres_strategiques,code,{$cadre->id}"],
            'libelle'     => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:2000'],
            'annee_debut' => ['required', 'integer', 'min:2000', 'max:2100'],
            'annee_fin'   => ['required', 'integer', 'min:2000', 'max:2100', 'gte:annee_debut'],
            'actif'       => ['boolean'],
        ]);

        $cadre->update($validated + ['actif' => $request->boolean('actif', true)]);

        return back()->with('success', 'Cadre stratégique mis à jour.');
    }

    public function destroyCadreStrategique(CadreStrategique $cadre): RedirectResponse
    {
        $cadre->delete();

        return back()->with('success', "Cadre « {$cadre->libelle} » archivé.");
    }

    // ─── Sources de financement ───────────────────────────

    public function sourcesFinancement(): View
    {
        return view('app.admin.sources_financement', [
            'sources' => SourceFinancement::withTrashed()->orderBy('libelle')->get(),
            'types'   => SourceFinancement::TYPES_LABELS,
        ]);
    }

    public function storeSourceFinancement(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'code'    => ['required', 'string', 'max:30', 'unique:sources_financement,code'],
            'libelle' => ['required', 'string', 'max:255'],
            'type'    => ['required', 'in:etat,fonds_propres,partenaire_bilateral,partenaire_multilateral,pret,autre'],
            'pays'    => ['nullable', 'string', 'max:100'],
            'actif'   => ['boolean'],
        ]);

        SourceFinancement::create($validated + ['actif' => $request->boolean('actif', true)]);

        return back()->with('success', 'Source de financement créée.');
    }

    public function updateSourceFinancement(Request $request, SourceFinancement $source): RedirectResponse
    {
        $validated = $request->validate([
            'code'    => ['required', 'string', 'max:30', "unique:sources_financement,code,{$source->id}"],
            'libelle' => ['required', 'string', 'max:255'],
            'type'    => ['required', 'in:etat,fonds_propres,partenaire_bilateral,partenaire_multilateral,pret,autre'],
            'pays'    => ['nullable', 'string', 'max:100'],
            'actif'   => ['boolean'],
        ]);

        $source->update($validated + ['actif' => $request->boolean('actif', true)]);

        return back()->with('success', 'Source de financement mise à jour.');
    }

    public function destroySourceFinancement(SourceFinancement $source): RedirectResponse
    {
        $source->delete();

        return back()->with('success', "Source « {$source->libelle} » archivée.");
    }
}

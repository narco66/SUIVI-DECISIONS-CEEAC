<?php

use App\Http\Controllers\Api\DepartementController as DepartementApiController;
use App\Http\Controllers\Api\GanttController;
use App\Http\Controllers\App\ActionController;
use App\Http\Controllers\App\AdminController;
use App\Http\Controllers\App\AuditController;
use App\Http\Controllers\App\BudgetController;
use App\Http\Controllers\App\DecisionController;
use App\Http\Controllers\App\DocumentController;
use App\Http\Controllers\App\IndicateurController;
use App\Http\Controllers\App\IndicateurStrategiqueController;
use App\Http\Controllers\App\StrategieController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Public\HomeController;
use Illuminate\Support\Facades\Route;

// ─── Page d'accueil publique ──────────────────────────────
Route::get('/', [HomeController::class, 'index'])->name('home');

// ─── Authentification (Breeze) ────────────────────────────
require __DIR__ . '/auth.php';

// ─── Zone application (auth requise) ─────────────────────
Route::middleware(['auth', 'verified'])
    ->prefix('app')
    ->name('app.')
    ->group(function () {

        // Tableau de bord (M08 — rôle-based)
        Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

        // Profil utilisateur (Breeze)
        Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
        Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
        Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

        // ── M01 : Décisions ──────────────────────────────────
        Route::resource('decisions', DecisionController::class);

        Route::post('decisions/{decision}/soumettre', [DecisionController::class, 'soumettre'])
            ->name('decisions.soumettre');
        Route::post('decisions/{decision}/valider', [DecisionController::class, 'valider'])
            ->name('decisions.valider');
        Route::post('decisions/{decision}/rejeter', [DecisionController::class, 'rejeter'])
            ->name('decisions.rejeter');
        Route::post('decisions/{decision}/cloturer', [DecisionController::class, 'cloturer'])
            ->name('decisions.cloturer');
        Route::get('decisions/{decision}/scan', [DecisionController::class, 'downloadScan'])
            ->name('decisions.scan.download');

        // ── M02 : Actions ─────────────────────────────────────
        Route::resource('actions', ActionController::class);
        Route::post('actions/{action}/avancement', [ActionController::class, 'avancement'])
            ->name('actions.avancement');

        // ── M03 : Indicateurs RBM ─────────────────────────────
        Route::post('actions/{action}/indicateurs', [IndicateurController::class, 'store'])
            ->name('indicateurs.store');
        Route::delete('indicateurs/{indicateur}', [IndicateurController::class, 'destroy'])
            ->name('indicateurs.destroy');
        Route::post('indicateurs/{indicateur}/mesurer', [IndicateurController::class, 'mesurer'])
            ->name('indicateurs.mesurer');

        // ── M05 : Contrôle budgétaire (CFC) ──────────────────
        Route::get('budgets', [BudgetController::class, 'index'])->name('budgets.index');
        Route::post('actions/{action}/budgets', [BudgetController::class, 'store'])
            ->name('budgets.store');
        Route::put('budgets/{budget}', [BudgetController::class, 'update'])
            ->name('budgets.update');
        Route::post('budgets/{budget}/valider', [BudgetController::class, 'valider'])
            ->name('budgets.valider');
        Route::post('budgets/{budget}/rejeter', [BudgetController::class, 'rejeter'])
            ->name('budgets.rejeter');

        // ── M06 : GED sécurisée ──────────────────────────────
        Route::get('documents', [DocumentController::class, 'index'])->name('documents.index');
        Route::post('decisions/{decision}/documents', [DocumentController::class, 'store'])->name('documents.store');
        Route::get('documents/{document}/download', [DocumentController::class, 'download'])->name('documents.download');
        Route::delete('documents/{document}', [DocumentController::class, 'destroy'])->name('documents.destroy');

        // ── M08 : Audit & Traçabilité ─────────────────────────
        Route::get('audit', [AuditController::class, 'index'])->name('audit.index');

        // ── API JSON (cascade selects + Gantt) ───────────────────
        Route::get('api/departements/{departement}/directions', [DepartementApiController::class, 'directions'])
            ->name('api.departements.directions');
        Route::get('api/gantt/decision/{decision}', [GanttController::class, 'decisionGantt'])
            ->name('api.gantt.decision');
        Route::get('api/gantt/strategie/{cadre}', [GanttController::class, 'strategiqueGantt'])
            ->name('api.gantt.strategie');

        // ── MODULE SUIVI STRATÉGIQUE ──────────────────────────
        Route::get('strategie', [StrategieController::class, 'index'])->name('strategie.index');
        Route::get('strategie/{cadre}', [StrategieController::class, 'show'])->name('strategie.show');
        Route::post('strategie/{cadre}/objectifs', [StrategieController::class, 'storeObjectif'])
            ->name('strategie.objectifs.store');
        Route::put('strategie/objectifs/{objectif}', [StrategieController::class, 'updateObjectif'])
            ->name('strategie.objectifs.update');
        Route::delete('strategie/objectifs/{objectif}', [StrategieController::class, 'destroyObjectif'])
            ->name('strategie.objectifs.destroy');
        Route::post('strategie/objectifs/{objectif}/indicateurs', [StrategieController::class, 'storeIndicateur'])
            ->name('strategie.indicateurs.store');

        // Indicateurs stratégiques (KPI pluriannuels)
        Route::get('indicateurs-strategiques/{indicateur}', [IndicateurStrategiqueController::class, 'show'])
            ->name('indicateurs-strategiques.show');
        Route::post('indicateurs-strategiques/{indicateur}/cibles', [IndicateurStrategiqueController::class, 'storeCible'])
            ->name('indicateurs-strategiques.cibles.store');
        Route::post('indicateurs-strategiques/{indicateur}/mesures', [IndicateurStrategiqueController::class, 'storeMesure'])
            ->name('indicateurs-strategiques.mesures.store');
        Route::get('realisations/{realisation}/preuve', [IndicateurStrategiqueController::class, 'downloadPreuve'])
            ->name('indicateurs-strategiques.preuve.download');

        // ── M11 : Administration ──────────────────────────────
        Route::prefix('admin')->name('admin.')->middleware('role:admin')->group(function () {
            Route::get('/', [AdminController::class, 'index'])->name('index');
            Route::get('utilisateurs', [AdminController::class, 'utilisateurs'])->name('utilisateurs');
            Route::put('utilisateurs/{user}', [AdminController::class, 'updateUtilisateur'])->name('utilisateurs.update');
            // Départements
            Route::get('departements', [AdminController::class, 'departements'])->name('departements');
            Route::post('departements', [AdminController::class, 'storeDepartement'])->name('departements.store');
            Route::put('departements/{departement}', [AdminController::class, 'updateDepartement'])->name('departements.update');
            Route::delete('departements/{departement}', [AdminController::class, 'destroyDepartement'])->name('departements.destroy');
            // Directions
            Route::get('directions', [AdminController::class, 'directions'])->name('directions');
            Route::post('directions', [AdminController::class, 'storeDirection'])->name('directions.store');
            Route::put('directions/{direction}', [AdminController::class, 'updateDirection'])->name('directions.update');
            // Instances
            Route::get('instances', [AdminController::class, 'instances'])->name('instances');
            Route::post('instances', [AdminController::class, 'storeInstance'])->name('instances.store');
            // Types d'actes
            Route::get('types-actes', [AdminController::class, 'typesActes'])->name('types-actes');
            Route::post('types-actes', [AdminController::class, 'storeTypeActe'])->name('types-actes.store');
            // Cadres stratégiques
            Route::get('cadres-strategiques', [AdminController::class, 'cadresStrategiques'])->name('cadres-strategiques.index');
            Route::post('cadres-strategiques', [AdminController::class, 'storeCadreStrategique'])->name('cadres-strategiques.store');
            Route::put('cadres-strategiques/{cadre}', [AdminController::class, 'updateCadreStrategique'])->name('cadres-strategiques.update');
            Route::delete('cadres-strategiques/{cadre}', [AdminController::class, 'destroyCadreStrategique'])->name('cadres-strategiques.destroy');
            // Sources de financement
            Route::get('sources-financement', [AdminController::class, 'sourcesFinancement'])->name('sources-financement.index');
            Route::post('sources-financement', [AdminController::class, 'storeSourceFinancement'])->name('sources-financement.store');
            Route::put('sources-financement/{source}', [AdminController::class, 'updateSourceFinancement'])->name('sources-financement.update');
            Route::delete('sources-financement/{source}', [AdminController::class, 'destroySourceFinancement'])->name('sources-financement.destroy');
        });
    });

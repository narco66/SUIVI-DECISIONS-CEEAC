<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

/**
 * Seeder : CeeacRolesPermissionsSeeder
 * ══════════════════════════════════════════════════════════
 * Définit les rôles et permissions institutionnels CEEAC.
 * DOIT être exécuté après l'installation de Spatie Permission.
 * ══════════════════════════════════════════════════════════
 */
class CeeacRolesPermissionsSeeder extends Seeder
{
    public function run(): void
    {
        // Désactiver le cache des permissions
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        // ─── Permissions ─────────────────────────────────────
        $permissions = [
            // Décisions
            'decisions.viewAny',
            'decisions.view',
            'decisions.create',
            'decisions.update',
            'decisions.delete',
            'decisions.soumettre',
            'decisions.valider',
            'decisions.rejeter',
            'decisions.cloturer',
            'decisions.exporter',

            // Plans d'action
            'actions.viewAny',
            'actions.view',
            'actions.create',
            'actions.update',
            'actions.delete',

            // RBM / KPI
            'indicateurs.viewAny',
            'indicateurs.view',
            'indicateurs.create',
            'indicateurs.update',

            // GED
            'documents.viewAny',
            'documents.view',
            'documents.create',
            'documents.delete',
            'documents.download',

            // Audit
            'audit.viewAny',
            'audit.view',
            'audit.exporter',

            // Budget
            'budget.view',
            'budget.visa',
            'budget.rapport',

            // Tableaux de bord
            'dashboard.view',
            'dashboard.stats_globales',

            // Administration
            'admin.instances',
            'admin.directions',
            'admin.types_actes',
            'admin.thematiques',
            'admin.users',
            'admin.roles',
            'admin.parametres',
        ];

        foreach ($permissions as $perm) {
            Permission::firstOrCreate(['name' => $perm, 'guard_name' => 'web']);
        }

        // ─── Rôles & affectation des permissions ─────────────

        // ADMINISTRATEUR SYSTÈME — accès total
        $admin = Role::firstOrCreate(['name' => 'admin']);
        $admin->syncPermissions(Permission::all());

        // PRÉSIDENT DE LA COMMISSION — supervision stratégique
        $president = Role::firstOrCreate(['name' => 'president']);
        $president->syncPermissions([
            'decisions.viewAny', 'decisions.view', 'decisions.valider', 'decisions.rejeter',
            'decisions.cloturer', 'decisions.exporter',
            'actions.viewAny', 'actions.view',
            'indicateurs.viewAny', 'indicateurs.view',
            'documents.viewAny', 'documents.view', 'documents.download',
            'audit.viewAny', 'audit.view', 'audit.exporter',
            'budget.view', 'budget.rapport',
            'dashboard.view', 'dashboard.stats_globales',
        ]);

        // VICE-PRÉSIDENT
        $vp = Role::firstOrCreate(['name' => 'vice_president']);
        $vp->syncPermissions([
            'decisions.viewAny', 'decisions.view', 'decisions.valider', 'decisions.rejeter',
            'decisions.cloturer', 'decisions.exporter',
            'actions.viewAny', 'actions.view',
            'indicateurs.viewAny', 'indicateurs.view',
            'documents.viewAny', 'documents.view', 'documents.download',
            'audit.viewAny', 'audit.view',
            'budget.view', 'budget.rapport',
            'dashboard.view', 'dashboard.stats_globales',
        ]);

        // COMMISSAIRE — chef de département technique
        $commissaire = Role::firstOrCreate(['name' => 'commissaire']);
        $commissaire->syncPermissions([
            'decisions.viewAny', 'decisions.view', 'decisions.create', 'decisions.update',
            'decisions.soumettre', 'decisions.valider', 'decisions.rejeter', 'decisions.exporter',
            'actions.viewAny', 'actions.view', 'actions.create', 'actions.update',
            'indicateurs.viewAny', 'indicateurs.view', 'indicateurs.create', 'indicateurs.update',
            'documents.viewAny', 'documents.view', 'documents.create', 'documents.download',
            'budget.view', 'budget.rapport',
            'dashboard.view',
        ]);

        // CABINET DU PRÉSIDENT
        $cabinet = Role::firstOrCreate(['name' => 'cabinet']);
        $cabinet->syncPermissions([
            'decisions.viewAny', 'decisions.view', 'decisions.create', 'decisions.update',
            'decisions.soumettre', 'decisions.valider', 'decisions.rejeter', 'decisions.exporter',
            'actions.viewAny', 'actions.view', 'actions.create', 'actions.update',
            'indicateurs.viewAny', 'indicateurs.view',
            'documents.viewAny', 'documents.view', 'documents.create', 'documents.download',
            'dashboard.view', 'dashboard.stats_globales',
        ]);

        // SECRÉTAIRE GÉNÉRAL
        $sg = Role::firstOrCreate(['name' => 'secretaire_general']);
        $sg->syncPermissions([
            'decisions.viewAny', 'decisions.view', 'decisions.create', 'decisions.update',
            'decisions.soumettre', 'decisions.exporter',
            'actions.viewAny', 'actions.view', 'actions.create', 'actions.update',
            'indicateurs.viewAny', 'indicateurs.view',
            'documents.viewAny', 'documents.view', 'documents.create', 'documents.download',
            'budget.view',
            'dashboard.view',
        ]);

        // DIRECTION (agent de direction technique ou d'appui)
        $direction = Role::firstOrCreate(['name' => 'direction']);
        $direction->syncPermissions([
            'decisions.viewAny', 'decisions.view', 'decisions.create', 'decisions.update',
            'decisions.soumettre', 'decisions.exporter',
            'actions.viewAny', 'actions.view', 'actions.create', 'actions.update',
            'indicateurs.viewAny', 'indicateurs.view', 'indicateurs.create', 'indicateurs.update',
            'documents.viewAny', 'documents.view', 'documents.create', 'documents.download',
            'dashboard.view',
        ]);

        // AUDITEUR INTERNE
        $auditeur = Role::firstOrCreate(['name' => 'auditeur']);
        $auditeur->syncPermissions([
            'decisions.viewAny', 'decisions.view', 'decisions.exporter',
            'actions.viewAny', 'actions.view',
            'indicateurs.viewAny', 'indicateurs.view',
            'documents.viewAny', 'documents.view', 'documents.download',
            'audit.viewAny', 'audit.view', 'audit.exporter',
            'budget.view', 'budget.rapport',
            'dashboard.view',
        ]);

        // CONTRÔLEUR FINANCIER CENTRAL (CFC)
        $cfc = Role::firstOrCreate(['name' => 'cfc']);
        $cfc->syncPermissions([
            'decisions.viewAny', 'decisions.view', 'decisions.exporter',
            'actions.viewAny', 'actions.view',
            'indicateurs.viewAny', 'indicateurs.view',
            'documents.viewAny', 'documents.view', 'documents.download',
            'budget.view', 'budget.visa', 'budget.rapport',
            'dashboard.view',
        ]);

        $this->command->info('✔ Rôles et permissions CEEAC créés avec succès.');
    }
}

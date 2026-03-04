<?php

namespace Database\Seeders;

use App\Models\Departement;
use App\Models\Direction;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

/**
 * CeeacUsersSeeder
 * 25 comptes de démonstration couvrant tous les rôles institutionnels CEEAC.
 * Mot de passe par défaut : Ceeac@YYYY! (YYYY = année courante)
 * ⚠ Changer avant mise en production.
 */
class CeeacUsersSeeder extends Seeder
{
    public function run(): void
    {
        $pwd  = Hash::make('Ceeac@' . date('Y') . '!');
        $now  = now();

        $utilisateurs = [
            // ── Administration système ──────────────────────────────
            [
                'role' => 'admin', 'matricule' => 'CEEAC-ADM-001',
                'name' => 'Administrateur Système',       'email' => 'admin@ceeac.int',
                'titre' => 'Administrateur Système',      'direction' => null,
            ],

            // ── Présidence ──────────────────────────────────────────
            [
                'role' => 'president', 'matricule' => 'CEEAC-PRES-001',
                'name' => 'Président de la Commission',   'email' => 'president@ceeac.int',
                'titre' => 'Président de la Commission',  'direction' => 'CAB',
            ],
            [
                'role' => 'vice_president', 'matricule' => 'CEEAC-VP-001',
                'name' => 'Vice-Président de la Commission', 'email' => 'vp@ceeac.int',
                'titre' => 'Vice-Président',              'direction' => 'CAB',
            ],

            // ── Commissaires (4 portefeuilles) ──────────────────────
            [
                'role' => 'commissaire', 'matricule' => 'CEEAC-COM-001',
                'name' => 'Commissaire Paix & Sécurité',  'email' => 'commissaire.paix@ceeac.int',
                'titre' => 'Commissaire',                 'direction' => 'DPP',
            ],
            [
                'role' => 'commissaire', 'matricule' => 'CEEAC-COM-002',
                'name' => 'Commissaire Intégration Économique', 'email' => 'commissaire.eco@ceeac.int',
                'titre' => 'Commissaire',                 'direction' => 'DIE',
            ],
            [
                'role' => 'commissaire', 'matricule' => 'CEEAC-COM-003',
                'name' => 'Commissaire Infrastructures',  'email' => 'commissaire.infra@ceeac.int',
                'titre' => 'Commissaire',                 'direction' => 'DINS',
            ],
            [
                'role' => 'commissaire', 'matricule' => 'CEEAC-COM-004',
                'name' => 'Commissaire Affaires Sociales','email' => 'commissaire.social@ceeac.int',
                'titre' => 'Commissaire',                 'direction' => 'DAS',
            ],

            // ── Cabinet & Secrétariat Général ───────────────────────
            [
                'role' => 'cabinet', 'matricule' => 'CEEAC-CAB-001',
                'name' => 'Directeur de Cabinet',         'email' => 'cabinet@ceeac.int',
                'titre' => 'Directeur de Cabinet',        'direction' => 'CAB',
            ],
            [
                'role' => 'secretaire_general', 'matricule' => 'CEEAC-SG-001',
                'name' => 'Secrétaire Général',           'email' => 'sg@ceeac.int',
                'titre' => 'Secrétaire Général',          'direction' => 'SG',
            ],
            [
                'role' => 'secretaire_general', 'matricule' => 'CEEAC-SG-002',
                'name' => 'Secrétaire Général Adjoint',   'email' => 'sga@ceeac.int',
                'titre' => 'Secrétaire Général Adjoint',  'direction' => 'SG',
            ],

            // ── Directeurs (10 directions couvertes) ─────────────────
            [
                'role' => 'direction', 'matricule' => 'CEEAC-DIR-001',
                'name' => 'Directeur DJAP',               'email' => 'djap@ceeac.int',
                'titre' => 'Directeur',                   'direction' => 'DJAP',
            ],
            [
                'role' => 'direction', 'matricule' => 'CEEAC-DIR-002',
                'name' => 'Directeur DAF',                'email' => 'daf@ceeac.int',
                'titre' => 'Directeur',                   'direction' => 'DAF',
            ],
            [
                'role' => 'direction', 'matricule' => 'CEEAC-DIR-003',
                'name' => 'Directeur DPP',                'email' => 'dpp@ceeac.int',
                'titre' => 'Directeur',                   'direction' => 'DPP',
            ],
            [
                'role' => 'direction', 'matricule' => 'CEEAC-DIR-004',
                'name' => 'Directeur DIE',                'email' => 'die@ceeac.int',
                'titre' => 'Directeur',                   'direction' => 'DIE',
            ],
            [
                'role' => 'direction', 'matricule' => 'CEEAC-DIR-005',
                'name' => 'Directeur DINS',               'email' => 'dins@ceeac.int',
                'titre' => 'Directeur',                   'direction' => 'DINS',
            ],
            [
                'role' => 'direction', 'matricule' => 'CEEAC-DIR-006',
                'name' => 'Directeur DAS',                'email' => 'das@ceeac.int',
                'titre' => 'Directeur',                   'direction' => 'DAS',
            ],
            [
                'role' => 'direction', 'matricule' => 'CEEAC-DIR-007',
                'name' => 'Directeur DPPD',               'email' => 'dppd@ceeac.int',
                'titre' => 'Directeur',                   'direction' => 'DPPD',
            ],
            [
                'role' => 'direction', 'matricule' => 'CEEAC-DIR-008',
                'name' => 'Directeur DCBI',               'email' => 'dcbi@ceeac.int',
                'titre' => 'Directeur',                   'direction' => 'DCBI',
            ],
            [
                'role' => 'direction', 'matricule' => 'CEEAC-DIR-009',
                'name' => 'Directeur DRH',                'email' => 'drh@ceeac.int',
                'titre' => 'Directeur',                   'direction' => 'DRH',
            ],
            [
                'role' => 'direction', 'matricule' => 'CEEAC-DIR-010',
                'name' => 'Directeur DSI',                'email' => 'dsi@ceeac.int',
                'titre' => 'Directeur',                   'direction' => 'DSI',
            ],
            [
                'role' => 'direction', 'matricule' => 'CEEAC-DIR-011',
                'name' => 'Directeur DCO',                'email' => 'dco@ceeac.int',
                'titre' => 'Directeur',                   'direction' => 'DCO',
            ],
            [
                'role' => 'direction', 'matricule' => 'CEEAC-DIR-012',
                'name' => 'Directeur DRNE',               'email' => 'drne@ceeac.int',
                'titre' => 'Directeur',                   'direction' => 'DRNE',
            ],

            // ── Auditeurs ────────────────────────────────────────────
            [
                'role' => 'auditeur', 'matricule' => 'CEEAC-AUD-001',
                'name' => 'Auditeur Interne Principal',   'email' => 'audit@ceeac.int',
                'titre' => 'Auditeur Interne',            'direction' => null,
            ],
            [
                'role' => 'auditeur', 'matricule' => 'CEEAC-AUD-002',
                'name' => 'Auditeur Interne Adjoint',     'email' => 'audit2@ceeac.int',
                'titre' => 'Auditeur Interne',            'direction' => null,
            ],

            // ── CFC ──────────────────────────────────────────────────
            [
                'role' => 'cfc', 'matricule' => 'CEEAC-CFC-001',
                'name' => 'Contrôleur Financier Central', 'email' => 'cfc@ceeac.int',
                'titre' => 'Contrôleur Financier Central','direction' => 'DAF',
            ],
        ];

        foreach ($utilisateurs as $data) {
            $dir = $data['direction']
                ? Direction::where('code', $data['direction'])->first()
                : null;

            $user = User::updateOrCreate(
                ['email' => $data['email']],
                [
                    'name'              => $data['name'],
                    'password'          => $pwd,
                    'matricule'         => $data['matricule'],
                    'titre'             => $data['titre'],
                    'direction_id'      => $dir?->id,
                    'actif'             => true,
                    'email_verified_at' => $now,
                    'dernier_acces_at'  => now()->subDays(rand(0, 15)),
                ]
            );

            if (method_exists($user, 'syncRoles')) {
                $user->syncRoles([$data['role']]);
            }
        }

        // Mettre à jour les responsables des départements
        $mappingDepts = [
            'DEPT-PSS' => 'commissaire.paix@ceeac.int',
            'DEPT-IEC' => 'commissaire.eco@ceeac.int',
            'DEPT-INF' => 'commissaire.infra@ceeac.int',
            'DEPT-ASH' => 'commissaire.social@ceeac.int',
            'DEPT-SG'  => 'sg@ceeac.int',
            'DEPT-CAB' => 'cabinet@ceeac.int',
        ];
        foreach ($mappingDepts as $deptCode => $email) {
            $u = User::where('email', $email)->first();
            $d = Departement::where('code', $deptCode)->first();
            if ($u && $d) {
                $d->update(['responsable_user_id' => $u->id]);
            }
        }

        // Mettre à jour les responsables des directions
        $mappingDirs = [
            'DPP'  => 'dpp@ceeac.int',   'DJAP' => 'djap@ceeac.int',
            'DIE'  => 'die@ceeac.int',   'DCBI' => 'dcbi@ceeac.int',
            'DINS' => 'dins@ceeac.int',  'DAS'  => 'das@ceeac.int',
            'DAF'  => 'daf@ceeac.int',   'DRH'  => 'drh@ceeac.int',
            'DSI'  => 'dsi@ceeac.int',   'DCO'  => 'dco@ceeac.int',
            'DPPD' => 'dppd@ceeac.int',  'DRNE' => 'drne@ceeac.int',
            'CAB'  => 'cabinet@ceeac.int','SG'  => 'sg@ceeac.int',
        ];
        foreach ($mappingDirs as $code => $email) {
            $u = User::where('email', $email)->first();
            $d = Direction::where('code', $code)->first();
            if ($u && $d) {
                $d->update(['responsable_id' => $u->id]);
            }
        }

        $this->command->info('✔ 25 utilisateurs CEEAC créés (9 rôles couverts).');
        $this->command->info('   Mot de passe : Ceeac@' . date('Y') . '!');
        $this->command->warn('   ⚠ Changer les mots de passe avant mise en production !');
    }
}

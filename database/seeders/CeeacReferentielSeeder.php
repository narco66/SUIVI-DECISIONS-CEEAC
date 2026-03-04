<?php

namespace Database\Seeders;

use App\Models\Departement;
use App\Models\Direction;
use App\Models\Instance;
use App\Models\Thematique;
use App\Models\TypeActe;
use Illuminate\Database\Seeder;

/**
 * CeeacReferentielSeeder
 * Charge tous les référentiels fondamentaux (ordre obligatoire) :
 * Instances → Types d'actes → Thématiques → Départements → Directions (liées à leurs depts)
 */
class CeeacReferentielSeeder extends Seeder
{
    public function run(): void
    {
        // ─── 1. Instances ──────────────────────────────────────────
        foreach ([
            ['code' => 'SOMMET', 'libelle' => 'Conférence des Chefs d\'État et de Gouvernement', 'ordre' => 1],
            ['code' => 'CDM',    'libelle' => 'Conseil des Ministres',                            'ordre' => 2],
            ['code' => 'CP',     'libelle' => 'Comité des Représentants Permanents (COREP)',      'ordre' => 3],
            ['code' => 'CPRP',   'libelle' => 'Commission de Paix et de Réconciliation',         'ordre' => 4],
            ['code' => 'COMM',   'libelle' => 'Commission de la CEEAC (niveau Commissaires)',     'ordre' => 5],
            ['code' => 'PRES',   'libelle' => 'Présidence de la Commission',                     'ordre' => 6],
        ] as $d) {
            Instance::firstOrCreate(['code' => $d['code']], [...$d, 'actif' => true]);
        }

        // ─── 2. Types d'actes ─────────────────────────────────────
        foreach ([
            ['code' => 'DECISION',        'libelle' => 'Décision',                 'ordre' => 1],
            ['code' => 'DIRECTIVE',        'libelle' => 'Directive',                'ordre' => 2],
            ['code' => 'RECOMMANDATION',   'libelle' => 'Recommandation',           'ordre' => 3],
            ['code' => 'RESOLUTION',       'libelle' => 'Résolution',               'ordre' => 4],
            ['code' => 'REGLEMENT',        'libelle' => 'Règlement',                'ordre' => 5],
            ['code' => 'INSTRUCTION',      'libelle' => 'Instruction du Président', 'ordre' => 6],
            ['code' => 'NOTE_CIRCULAIRE',  'libelle' => 'Note circulaire',          'ordre' => 7],
        ] as $d) {
            TypeActe::firstOrCreate(['code' => $d['code']], [...$d, 'actif' => true]);
        }

        // ─── 3. Thématiques ───────────────────────────────────────
        foreach ([
            ['code' => 'PAIX_SEC',    'libelle' => 'Paix & Sécurité',                         'couleur' => '#C62828'],
            ['code' => 'ECO_INT',     'libelle' => 'Intégration économique',                   'couleur' => '#2E7D32'],
            ['code' => 'LIB_CIRC',   'libelle' => 'Libre circulation des personnes',           'couleur' => '#003F87'],
            ['code' => 'ENERGIE',     'libelle' => 'Énergie & Ressources naturelles',           'couleur' => '#F9A825'],
            ['code' => 'TRANSPORT',   'libelle' => 'Transports & Infrastructures',              'couleur' => '#1565C0'],
            ['code' => 'AGRICULTURE', 'libelle' => 'Agriculture & Développement rural',         'couleur' => '#388E3C'],
            ['code' => 'ENV_CLIMAT',  'libelle' => 'Environnement & Changements climatiques',   'couleur' => '#00796B'],
            ['code' => 'EDUCATION',   'libelle' => 'Éducation & Formation professionnelle',     'couleur' => '#6A1B9A'],
            ['code' => 'SANTE',       'libelle' => 'Santé & Affaires sociales',                 'couleur' => '#E53935'],
            ['code' => 'HUMANITAIRE', 'libelle' => 'Affaires humanitaires',                     'couleur' => '#FF7043'],
            ['code' => 'GOUVERNANCE', 'libelle' => 'Gouvernance & Réforme institutionnelle',    'couleur' => '#37474F'],
            ['code' => 'BUDGET_FIN',  'libelle' => 'Budget & Finances',                         'couleur' => '#558B2F'],
        ] as $d) {
            Thematique::firstOrCreate(['code' => $d['code']], [...$d, 'actif' => true]);
        }

        // ─── 4. Départements institutionnels CEEAC ────────────────
        $departements = [
            ['code' => 'DEPT-PSS', 'libelle' => 'Commissariat Paix, Sécurité et Stabilisation',         'type' => 'COMMISSARIAT'],
            ['code' => 'DEPT-IEC', 'libelle' => 'Commissariat Intégration Économique et Commerce',      'type' => 'COMMISSARIAT'],
            ['code' => 'DEPT-INF', 'libelle' => 'Commissariat Infrastructures et Développement Durable','type' => 'COMMISSARIAT'],
            ['code' => 'DEPT-ASH', 'libelle' => 'Commissariat Affaires Sociales, Humanitaires et Genre','type' => 'COMMISSARIAT'],
            ['code' => 'DEPT-SG',  'libelle' => 'Secrétariat Général de la Commission',                  'type' => 'SG'],
            ['code' => 'DEPT-CAB', 'libelle' => 'Cabinet de la Présidence de la Commission',             'type' => 'PRESIDENCE'],
        ];

        foreach ($departements as $d) {
            Departement::firstOrCreate(['code' => $d['code']], [...$d, 'actif' => true]);
        }

        $deptPSS = Departement::where('code', 'DEPT-PSS')->first();
        $deptIEC = Departement::where('code', 'DEPT-IEC')->first();
        $deptINF = Departement::where('code', 'DEPT-INF')->first();
        $deptASH = Departement::where('code', 'DEPT-ASH')->first();
        $deptSG  = Departement::where('code', 'DEPT-SG')->first();
        $deptCAB = Departement::where('code', 'DEPT-CAB')->first();

        // ─── 5. Directions (avec rattachement départements) ────────
        $directions = [
            // ── Commissariat Paix, Sécurité et Stabilisation ──
            ['code' => 'DPP',  'sigle' => 'DPP',  'libelle' => 'Département Paix et Sécurité',                    'type' => 'departement_commissaire', 'ordre' =>  1, 'dept' => $deptPSS?->id],
            ['code' => 'DJAP', 'sigle' => 'DJAP', 'libelle' => 'Direction Juridique et Affaires Politiques',      'type' => 'technique',               'ordre' => 10, 'dept' => $deptPSS?->id],

            // ── Commissariat Intégration Économique ──
            ['code' => 'DIE',  'sigle' => 'DIE',  'libelle' => 'Département Intégration Économique et Commerce',  'type' => 'departement_commissaire', 'ordre' =>  2, 'dept' => $deptIEC?->id],
            ['code' => 'DCBI', 'sigle' => 'DCBI', 'libelle' => 'Direction Commerce & Barrières aux Investissements','type' => 'technique',             'ordre' => 11, 'dept' => $deptIEC?->id],

            // ── Commissariat Infrastructures ──
            ['code' => 'DINS', 'sigle' => 'DINS', 'libelle' => 'Département Infrastructures',                     'type' => 'departement_commissaire', 'ordre' =>  3, 'dept' => $deptINF?->id],
            ['code' => 'DRNE', 'sigle' => 'DRNE', 'libelle' => 'Direction Ressources Naturelles et Environnement', 'type' => 'technique',              'ordre' => 12, 'dept' => $deptINF?->id],
            ['code' => 'DREV', 'sigle' => 'DREV', 'libelle' => 'Département Ressources, Environnement, Vie sauvage','type' => 'departement_commissaire','ordre' =>  4, 'dept' => $deptINF?->id],

            // ── Commissariat Affaires Sociales ──
            ['code' => 'DAS',  'sigle' => 'DAS',  'libelle' => 'Département Affaires Sociales & Humanitaires',    'type' => 'departement_commissaire', 'ordre' =>  5, 'dept' => $deptASH?->id],

            // ── Secrétariat Général ──
            ['code' => 'SG',   'sigle' => 'SG',   'libelle' => 'Secrétariat Général',                             'type' => 'appui_soutien',           'ordre' => 31, 'dept' => $deptSG?->id],
            ['code' => 'DPPD', 'sigle' => 'DPPD', 'libelle' => 'Direction Planification et Politique de Développement','type' => 'technique',           'ordre' => 13, 'dept' => $deptSG?->id],
            ['code' => 'DAF',  'sigle' => 'DAF',  'libelle' => 'Direction des Affaires Financières',              'type' => 'appui_soutien',           'ordre' => 20, 'dept' => $deptSG?->id],
            ['code' => 'DRH',  'sigle' => 'DRH',  'libelle' => 'Direction des Ressources Humaines',               'type' => 'appui_soutien',           'ordre' => 21, 'dept' => $deptSG?->id],
            ['code' => 'DSI',  'sigle' => 'DSI',  'libelle' => 'Direction des Systèmes d\'Information',           'type' => 'appui_soutien',           'ordre' => 22, 'dept' => $deptSG?->id],
            ['code' => 'DCO',  'sigle' => 'DCO',  'libelle' => 'Direction de la Communication',                   'type' => 'appui_soutien',           'ordre' => 23, 'dept' => $deptSG?->id],

            // ── Cabinet de la Présidence ──
            ['code' => 'CAB',  'sigle' => 'CAB',  'libelle' => 'Cabinet du Président de la Commission',           'type' => 'cabinet',                 'ordre' => 30, 'dept' => $deptCAB?->id],
        ];

        foreach ($directions as $d) {
            $dept = $d['dept'];
            unset($d['dept']);
            $dir = Direction::firstOrCreate(['code' => $d['code']], [...$d, 'actif' => true]);
            // Lier au département si pas encore fait
            if ($dept && ! $dir->departement_id) {
                $dir->update(['departement_id' => $dept]);
            }
        }

        $this->command->info('✔ Référentiels CEEAC chargés (instances, types, thématiques, 6 depts, 15 directions).');
    }
}

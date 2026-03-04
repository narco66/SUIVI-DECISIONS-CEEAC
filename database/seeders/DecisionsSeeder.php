<?php

namespace Database\Seeders;

use App\Models\Decision;
use App\Models\Departement;
use App\Models\Direction;
use App\Models\Instance;
use App\Models\Thematique;
use App\Models\TypeActe;
use App\Models\User;
use Illuminate\Database\Seeder;

/**
 * DecisionsSeeder
 * 30 décisions réalistes CEEAC (2025-2026) couvrant tous les statuts,
 * thématiques, instances et configurations organisationnelles.
 *
 * Les 5 décisions de démonstration (S1..S5) sont enrichies par DemoScenariosSeeder.
 * Références réservées :
 *   S1 → DEC-SOMMET-2026-001   S2 → DEC-CDM-2025-001
 *   S3 → DEC-COMM-2026-002     S4 → DEC-CP-2025-001
 *   S5 → DEC-SOMMET-2025-001
 */
class DecisionsSeeder extends Seeder
{
    public function run(): void
    {
        // Cache des référentiels
        $instances  = Instance::pluck('id', 'code');
        $types      = TypeActe::pluck('id', 'code');
        $themes     = Thematique::pluck('id', 'code');
        $dirs       = Direction::pluck('id', 'code');
        $depts      = Departement::pluck('id', 'code');
        $admin      = User::where('email', 'admin@ceeac.int')->first();
        $sg         = User::where('email', 'sg@ceeac.int')->first();
        $presUser   = User::where('email', 'president@ceeac.int')->first();
        $comPaix    = User::where('email', 'commissaire.paix@ceeac.int')->first();
        $comEco     = User::where('email', 'commissaire.eco@ceeac.int')->first();
        $comInfra   = User::where('email', 'commissaire.infra@ceeac.int')->first();
        $comSocial  = User::where('email', 'commissaire.social@ceeac.int')->first();
        $dirDJAP    = User::where('email', 'djap@ceeac.int')->first();
        $dirDAF     = User::where('email', 'daf@ceeac.int')->first();
        $dirDPP     = User::where('email', 'dpp@ceeac.int')->first();
        $dirDIE     = User::where('email', 'die@ceeac.int')->first();

        /**
         * Structure de chaque décision :
         * ref, titre, instance, type, statut, priorite, date_adoption, date_echeance,
         * taux_execution, created_by (user), commissaire (user), direction_pilote (code),
         * thematiques[], departements[], directions[{code, role}], motif_rejet
         */
        $decisions = [

            // ════════════════════════════════════════════════════════
            // SOMMET 2025 (4 décisions)
            // ════════════════════════════════════════════════════════

            // S5 — utilisé par DemoScenariosSeeder (scan + evidence KPI)
            [
                'ref'           => 'DEC-SOMMET-2025-001',
                'titre'         => 'Protocole de Libre Circulation des Personnes en Afrique Centrale',
                'instance'      => 'SOMMET', 'type' => 'DECISION',
                'statut'        => 'publie', 'priorite' => 'haute',
                'date_adoption' => '2025-02-15', 'date_echeance' => '2026-12-31',
                'taux_execution'=> 78,
                'created_by'    => $comPaix?->id ?? $admin?->id,
                'commissaire'   => $comPaix?->id,
                'dir_pilote'    => 'DJAP',
                'thematiques'   => ['LIB_CIRC', 'GOUVERNANCE'],
                'departements'  => ['DEPT-PSS', 'DEPT-IEC', 'DEPT-SG'],
                'directions'    => [
                    ['code' => 'DJAP', 'role' => 'pilote'],
                    ['code' => 'DIE',  'role' => 'associee'],
                    ['code' => 'DPP',  'role' => 'associee'],
                    ['code' => 'CAB',  'role' => 'pour_information'],
                ],
            ],
            [
                'ref'           => 'DEC-SOMMET-2025-002',
                'titre'         => 'Plan d\'Action Régional de Lutte contre le Terrorisme et l\'Extrémisme Violent',
                'instance'      => 'SOMMET', 'type' => 'DECISION',
                'statut'        => 'publie', 'priorite' => 'urgente',
                'date_adoption' => '2025-04-10', 'date_echeance' => '2027-04-10',
                'taux_execution'=> 55,
                'created_by'    => $comPaix?->id ?? $admin?->id,
                'commissaire'   => $comPaix?->id,
                'dir_pilote'    => 'DPP',
                'thematiques'   => ['PAIX_SEC', 'GOUVERNANCE'],
                'departements'  => ['DEPT-PSS', 'DEPT-SG'],
                'directions'    => [
                    ['code' => 'DPP',  'role' => 'pilote'],
                    ['code' => 'DJAP', 'role' => 'associee'],
                    ['code' => 'CAB',  'role' => 'pour_information'],
                ],
            ],
            [
                'ref'           => 'DEC-SOMMET-2025-003',
                'titre'         => 'Déclaration sur l\'Intégration Économique et Commerciale des Jeunes en Zone CEEAC',
                'instance'      => 'SOMMET', 'type' => 'RESOLUTION',
                'statut'        => 'cloture', 'priorite' => 'normale',
                'date_adoption' => '2025-02-15', 'date_echeance' => '2025-12-31',
                'taux_execution'=> 100,
                'created_by'    => $comEco?->id ?? $admin?->id,
                'commissaire'   => $comEco?->id,
                'dir_pilote'    => 'DIE',
                'thematiques'   => ['ECO_INT', 'EDUCATION'],
                'departements'  => ['DEPT-IEC', 'DEPT-ASH'],
                'directions'    => [
                    ['code' => 'DIE',  'role' => 'pilote'],
                    ['code' => 'DAS',  'role' => 'associee'],
                ],
            ],
            [
                'ref'           => 'DEC-SOMMET-2025-004',
                'titre'         => 'Accord Cadre de Gestion Durable des Ressources Naturelles Transfrontalières',
                'instance'      => 'SOMMET', 'type' => 'DECISION',
                'statut'        => 'cloture', 'priorite' => 'haute',
                'date_adoption' => '2025-04-10', 'date_echeance' => '2025-12-31',
                'taux_execution'=> 100,
                'created_by'    => $comInfra?->id ?? $admin?->id,
                'commissaire'   => $comInfra?->id,
                'dir_pilote'    => 'DRNE',
                'thematiques'   => ['ENV_CLIMAT', 'ENERGIE'],
                'departements'  => ['DEPT-INF'],
                'directions'    => [
                    ['code' => 'DRNE', 'role' => 'pilote'],
                    ['code' => 'DINS', 'role' => 'associee'],
                ],
            ],

            // ════════════════════════════════════════════════════════
            // CDM 2025 (7 décisions)
            // ════════════════════════════════════════════════════════

            // S2 — Bien exécutée, KPI vert, budget conforme
            [
                'ref'           => 'DEC-CDM-2025-001',
                'titre'         => 'Harmonisation des Tarifs Douaniers et Suppression des Barrières Non Tarifaires CEEAC',
                'instance'      => 'CDM', 'type' => 'DECISION',
                'statut'        => 'cloture', 'priorite' => 'haute',
                'date_adoption' => '2025-03-20', 'date_echeance' => '2025-12-31',
                'taux_execution'=> 100,
                'created_by'    => $comEco?->id ?? $admin?->id,
                'commissaire'   => $comEco?->id,
                'dir_pilote'    => 'DIE',
                'thematiques'   => ['ECO_INT', 'BUDGET_FIN'],
                'departements'  => ['DEPT-IEC', 'DEPT-SG'],
                'directions'    => [
                    ['code' => 'DIE',  'role' => 'pilote'],
                    ['code' => 'DCBI', 'role' => 'associee'],
                    ['code' => 'DAF',  'role' => 'pour_information'],
                ],
            ],
            [
                'ref'           => 'DEC-CDM-2025-002',
                'titre'         => 'Création du Registre Régional des Entreprises et des Investissements CEEAC',
                'instance'      => 'CDM', 'type' => 'DECISION',
                'statut'        => 'publie', 'priorite' => 'normale',
                'date_adoption' => '2025-03-20', 'date_echeance' => '2026-06-30',
                'taux_execution'=> 62,
                'created_by'    => $comEco?->id ?? $admin?->id,
                'commissaire'   => $comEco?->id,
                'dir_pilote'    => 'DCBI',
                'thematiques'   => ['ECO_INT', 'GOUVERNANCE'],
                'departements'  => ['DEPT-IEC', 'DEPT-SG'],
                'directions'    => [
                    ['code' => 'DCBI', 'role' => 'pilote'],
                    ['code' => 'DSI',  'role' => 'associee'],
                    ['code' => 'DJAP', 'role' => 'associee'],
                ],
            ],
            [
                'ref'           => 'DEC-CDM-2025-003',
                'titre'         => 'Programme Régional de Sécurité Alimentaire, Nutritionnelle et de Développement Rural',
                'instance'      => 'CDM', 'type' => 'RECOMMANDATION',
                'statut'        => 'publie', 'priorite' => 'haute',
                'date_adoption' => '2025-06-15', 'date_echeance' => '2027-06-15',
                'taux_execution'=> 40,
                'created_by'    => $comSocial?->id ?? $admin?->id,
                'commissaire'   => $comSocial?->id,
                'dir_pilote'    => 'DAS',
                'thematiques'   => ['AGRICULTURE', 'SANTE', 'HUMANITAIRE'],
                'departements'  => ['DEPT-ASH', 'DEPT-INF'],
                'directions'    => [
                    ['code' => 'DAS',  'role' => 'pilote'],
                    ['code' => 'DRNE', 'role' => 'associee'],
                    ['code' => 'DINS', 'role' => 'pour_information'],
                ],
            ],
            [
                'ref'           => 'DEC-CDM-2025-004',
                'titre'         => 'Cadre de Gouvernance des Technologies de l\'Information et de la Communication',
                'instance'      => 'CDM', 'type' => 'DIRECTIVE',
                'statut'        => 'rejete', 'priorite' => 'normale',
                'date_adoption' => '2025-06-15', 'date_echeance' => null,
                'taux_execution'=> 0,
                'motif_rejet'   => 'Impact budgétaire non évalué — étude d\'impact approfondie requise avant réexamen',
                'created_by'    => $sg?->id ?? $admin?->id,
                'commissaire'   => null,
                'dir_pilote'    => 'DSI',
                'thematiques'   => ['GOUVERNANCE'],
                'departements'  => ['DEPT-SG'],
                'directions'    => [
                    ['code' => 'DSI',  'role' => 'pilote'],
                    ['code' => 'DAF',  'role' => 'pour_information'],
                ],
            ],
            [
                'ref'           => 'DEC-CDM-2025-005',
                'titre'         => 'Plan d\'Urgence Humanitaire et de Protection des Réfugiés en Afrique Centrale',
                'instance'      => 'CDM', 'type' => 'RESOLUTION',
                'statut'        => 'publie', 'priorite' => 'urgente',
                'date_adoption' => '2025-09-05', 'date_echeance' => '2026-12-31',
                'taux_execution'=> 48,
                'created_by'    => $comSocial?->id ?? $admin?->id,
                'commissaire'   => $comSocial?->id,
                'dir_pilote'    => 'DAS',
                'thematiques'   => ['HUMANITAIRE', 'PAIX_SEC'],
                'departements'  => ['DEPT-ASH', 'DEPT-PSS'],
                'directions'    => [
                    ['code' => 'DAS',  'role' => 'pilote'],
                    ['code' => 'DPP',  'role' => 'associee'],
                    ['code' => 'DJAP', 'role' => 'pour_information'],
                ],
            ],
            [
                'ref'           => 'DEC-CDM-2025-006',
                'titre'         => 'Programme Régional de Formation Professionnelle et d\'Emploi des Jeunes',
                'instance'      => 'CDM', 'type' => 'DECISION',
                'statut'        => 'valide_president', 'priorite' => 'normale',
                'date_adoption' => '2025-09-05', 'date_echeance' => '2027-09-05',
                'taux_execution'=> 20,
                'created_by'    => $comSocial?->id ?? $admin?->id,
                'commissaire'   => $comSocial?->id,
                'dir_pilote'    => 'DAS',
                'thematiques'   => ['EDUCATION', 'ECO_INT'],
                'departements'  => ['DEPT-ASH', 'DEPT-IEC'],
                'directions'    => [
                    ['code' => 'DAS',  'role' => 'pilote'],
                    ['code' => 'DIE',  'role' => 'associee'],
                ],
            ],
            [
                'ref'           => 'DEC-CDM-2025-007',
                'titre'         => 'Décision Portant Harmonisation des Politiques Énergétiques des États membres',
                'instance'      => 'CDM', 'type' => 'DIRECTIVE',
                'statut'        => 'publie', 'priorite' => 'haute',
                'date_adoption' => '2025-11-20', 'date_echeance' => '2027-12-31',
                'taux_execution'=> 30,
                'created_by'    => $comInfra?->id ?? $admin?->id,
                'commissaire'   => $comInfra?->id,
                'dir_pilote'    => 'DINS',
                'thematiques'   => ['ENERGIE', 'ENV_CLIMAT'],
                'departements'  => ['DEPT-INF', 'DEPT-SG'],
                'directions'    => [
                    ['code' => 'DINS', 'role' => 'pilote'],
                    ['code' => 'DRNE', 'role' => 'associee'],
                    ['code' => 'DPPD', 'role' => 'pour_information'],
                ],
            ],

            // ════════════════════════════════════════════════════════
            // CP 2025 (4 décisions)
            // ════════════════════════════════════════════════════════

            // S4 — Workflow: budget validé + budget rejeté
            [
                'ref'           => 'DEC-CP-2025-001',
                'titre'         => 'Fonds de Solidarité et de Cohésion Régionale CEEAC — Modalités de Gouvernance',
                'instance'      => 'CP', 'type' => 'DIRECTIVE',
                'statut'        => 'valide_vp', 'priorite' => 'haute',
                'date_adoption' => '2025-05-10', 'date_echeance' => '2026-12-31',
                'taux_execution'=> 35,
                'created_by'    => $sg?->id ?? $admin?->id,
                'commissaire'   => $comEco?->id,
                'dir_pilote'    => 'DAF',
                'thematiques'   => ['BUDGET_FIN', 'GOUVERNANCE'],
                'departements'  => ['DEPT-SG', 'DEPT-IEC'],
                'directions'    => [
                    ['code' => 'DAF',  'role' => 'pilote'],
                    ['code' => 'DPPD', 'role' => 'associee'],
                    ['code' => 'DIE',  'role' => 'pour_information'],
                ],
            ],
            [
                'ref'           => 'DEC-CP-2025-002',
                'titre'         => 'Mécanisme de Concertation et de Coordination des Banques Centrales de l\'Afrique Centrale',
                'instance'      => 'CP', 'type' => 'DECISION',
                'statut'        => 'valide_commissaire', 'priorite' => 'normale',
                'date_adoption' => '2025-05-10', 'date_echeance' => '2026-12-31',
                'taux_execution'=> 10,
                'created_by'    => $comEco?->id ?? $admin?->id,
                'commissaire'   => $comEco?->id,
                'dir_pilote'    => 'DIE',
                'thematiques'   => ['ECO_INT', 'BUDGET_FIN'],
                'departements'  => ['DEPT-IEC', 'DEPT-SG'],
                'directions'    => [
                    ['code' => 'DIE',  'role' => 'pilote'],
                    ['code' => 'DAF',  'role' => 'associee'],
                ],
            ],
            [
                'ref'           => 'DEC-CP-2025-003',
                'titre'         => 'Programme de Construction et de Réhabilitation des Routes Régionales Prioritaires',
                'instance'      => 'CP', 'type' => 'DECISION',
                'statut'        => 'soumis', 'priorite' => 'haute',
                'date_adoption' => '2025-08-22', 'date_echeance' => '2028-12-31',
                'taux_execution'=> 5,
                'created_by'    => $comInfra?->id ?? $admin?->id,
                'commissaire'   => $comInfra?->id,
                'dir_pilote'    => 'DINS',
                'thematiques'   => ['TRANSPORT', 'ECO_INT'],
                'departements'  => ['DEPT-INF', 'DEPT-IEC'],
                'directions'    => [
                    ['code' => 'DINS', 'role' => 'pilote'],
                    ['code' => 'DPPD', 'role' => 'associee'],
                    ['code' => 'DAF',  'role' => 'pour_information'],
                ],
            ],
            [
                'ref'           => 'DEC-CP-2025-004',
                'titre'         => 'Accord sur la Protection et la Promotion des Investissements en Zone CEEAC',
                'instance'      => 'CP', 'type' => 'DECISION',
                'statut'        => 'publie', 'priorite' => 'normale',
                'date_adoption' => '2025-11-15', 'date_echeance' => '2026-11-15',
                'taux_execution'=> 70,
                'created_by'    => $comEco?->id ?? $admin?->id,
                'commissaire'   => $comEco?->id,
                'dir_pilote'    => 'DCBI',
                'thematiques'   => ['ECO_INT'],
                'departements'  => ['DEPT-IEC'],
                'directions'    => [
                    ['code' => 'DCBI', 'role' => 'pilote'],
                    ['code' => 'DJAP', 'role' => 'associee'],
                ],
            ],

            // ════════════════════════════════════════════════════════
            // CPRP 2025 (2 décisions)
            // ════════════════════════════════════════════════════════
            [
                'ref'           => 'DEC-CPRP-2025-001',
                'titre'         => 'Mécanisme Régional d\'Alerte Précoce et de Prévention des Conflits en Afrique Centrale',
                'instance'      => 'CPRP', 'type' => 'DECISION',
                'statut'        => 'publie', 'priorite' => 'urgente',
                'date_adoption' => '2025-04-25', 'date_echeance' => '2026-12-31',
                'taux_execution'=> 55,
                'created_by'    => $comPaix?->id ?? $admin?->id,
                'commissaire'   => $comPaix?->id,
                'dir_pilote'    => 'DPP',
                'thematiques'   => ['PAIX_SEC'],
                'departements'  => ['DEPT-PSS'],
                'directions'    => [
                    ['code' => 'DPP',  'role' => 'pilote'],
                    ['code' => 'DJAP', 'role' => 'associee'],
                    ['code' => 'DSI',  'role' => 'pour_information'],
                ],
            ],
            [
                'ref'           => 'DEC-CPRP-2025-002',
                'titre'         => 'Programme Régional de Désarmement, Démobilisation et Réinsertion des ex-Combattants',
                'instance'      => 'CPRP', 'type' => 'DECISION',
                'statut'        => 'valide_commissaire', 'priorite' => 'haute',
                'date_adoption' => '2025-10-12', 'date_echeance' => '2027-12-31',
                'taux_execution'=> 15,
                'created_by'    => $comPaix?->id ?? $admin?->id,
                'commissaire'   => $comPaix?->id,
                'dir_pilote'    => 'DPP',
                'thematiques'   => ['PAIX_SEC', 'HUMANITAIRE'],
                'departements'  => ['DEPT-PSS', 'DEPT-ASH'],
                'directions'    => [
                    ['code' => 'DPP',  'role' => 'pilote'],
                    ['code' => 'DAS',  'role' => 'associee'],
                ],
            ],

            // ════════════════════════════════════════════════════════
            // COMM 2025 (3 décisions)
            // ════════════════════════════════════════════════════════
            [
                'ref'           => 'DEC-COMM-2025-001',
                'titre'         => 'Plan Stratégique Institutionnel de la Commission CEEAC 2025-2030',
                'instance'      => 'COMM', 'type' => 'DECISION',
                'statut'        => 'publie', 'priorite' => 'haute',
                'date_adoption' => '2025-01-30', 'date_echeance' => '2030-12-31',
                'taux_execution'=> 20,
                'created_by'    => $presUser?->id ?? $admin?->id,
                'commissaire'   => null,
                'dir_pilote'    => 'DPPD',
                'thematiques'   => ['GOUVERNANCE', 'BUDGET_FIN'],
                'departements'  => ['DEPT-SG', 'DEPT-CAB'],
                'directions'    => [
                    ['code' => 'DPPD', 'role' => 'pilote'],
                    ['code' => 'DAF',  'role' => 'associee'],
                    ['code' => 'CAB',  'role' => 'pour_information'],
                ],
            ],
            [
                'ref'           => 'DEC-COMM-2025-002',
                'titre'         => 'Réforme du Système de Financement et de Mobilisation des Contributions des États membres',
                'instance'      => 'COMM', 'type' => 'DIRECTIVE',
                'statut'        => 'consolide_cabinet', 'priorite' => 'haute',
                'date_adoption' => '2025-07-18', 'date_echeance' => '2026-07-18',
                'taux_execution'=> 25,
                'created_by'    => $sg?->id ?? $admin?->id,
                'commissaire'   => $comEco?->id,
                'dir_pilote'    => 'DAF',
                'thematiques'   => ['BUDGET_FIN', 'GOUVERNANCE'],
                'departements'  => ['DEPT-SG'],
                'directions'    => [
                    ['code' => 'DAF',  'role' => 'pilote'],
                    ['code' => 'DJAP', 'role' => 'associee'],
                ],
            ],
            [
                'ref'           => 'DEC-COMM-2025-003',
                'titre'         => 'Programme d\'Appui aux Initiatives de Paix et de Réconciliation dans les États Fragiles',
                'instance'      => 'COMM', 'type' => 'DECISION',
                'statut'        => 'rejete', 'priorite' => 'normale',
                'date_adoption' => '2025-11-05', 'date_echeance' => null,
                'taux_execution'=> 0,
                'motif_rejet'   => 'Consultation des États membres insuffisante — validation du Comité des Représentants Permanents requise',
                'created_by'    => $comPaix?->id ?? $admin?->id,
                'commissaire'   => $comPaix?->id,
                'dir_pilote'    => 'DPP',
                'thematiques'   => ['PAIX_SEC', 'HUMANITAIRE'],
                'departements'  => ['DEPT-PSS', 'DEPT-ASH'],
                'directions'    => [
                    ['code' => 'DPP',  'role' => 'pilote'],
                    ['code' => 'DAS',  'role' => 'pour_information'],
                ],
            ],

            // ════════════════════════════════════════════════════════
            // SOMMET 2026 (3 décisions)
            // ════════════════════════════════════════════════════════

            // S1 — Multi-depts, retard, KPI rouge, sous-financé
            [
                'ref'           => 'DEC-SOMMET-2026-001',
                'titre'         => 'Création et Déploiement de la Force Régionale d\'Intervention Rapide de la CEEAC (FRIR-CEEAC)',
                'instance'      => 'SOMMET', 'type' => 'DECISION',
                'statut'        => 'publie', 'priorite' => 'urgente',
                'date_adoption' => '2026-01-20', 'date_echeance' => '2027-01-20',
                'taux_execution'=> 32,
                'created_by'    => $comPaix?->id ?? $admin?->id,
                'commissaire'   => $comPaix?->id,
                'dir_pilote'    => 'DPP',
                'thematiques'   => ['PAIX_SEC', 'GOUVERNANCE', 'BUDGET_FIN'],
                'departements'  => ['DEPT-PSS', 'DEPT-SG', 'DEPT-CAB'],
                'directions'    => [
                    ['code' => 'DPP',  'role' => 'pilote'],
                    ['code' => 'DJAP', 'role' => 'associee'],
                    ['code' => 'DAF',  'role' => 'associee'],
                    ['code' => 'DRH',  'role' => 'associee'],
                    ['code' => 'CAB',  'role' => 'pour_information'],
                ],
            ],
            [
                'ref'           => 'DEC-SOMMET-2026-002',
                'titre'         => 'Nouvelle Charte Régionale de l\'Eau, des Ressources Hydriques et de la Coopération Transfrontalière',
                'instance'      => 'SOMMET', 'type' => 'DECISION',
                'statut'        => 'soumis', 'priorite' => 'haute',
                'date_adoption' => '2026-01-20', 'date_echeance' => '2028-12-31',
                'taux_execution'=> 5,
                'created_by'    => $comInfra?->id ?? $admin?->id,
                'commissaire'   => $comInfra?->id,
                'dir_pilote'    => 'DRNE',
                'thematiques'   => ['ENV_CLIMAT', 'TRANSPORT'],
                'departements'  => ['DEPT-INF'],
                'directions'    => [
                    ['code' => 'DRNE', 'role' => 'pilote'],
                    ['code' => 'DINS', 'role' => 'associee'],
                    ['code' => 'DJAP', 'role' => 'pour_information'],
                ],
            ],
            [
                'ref'           => 'DEC-SOMMET-2026-003',
                'titre'         => 'Programme de Développement du Capital Humain et de l\'Excellence Académique en Afrique Centrale',
                'instance'      => 'SOMMET', 'type' => 'RECOMMANDATION',
                'statut'        => 'draft', 'priorite' => 'normale',
                'date_adoption' => '2026-01-20', 'date_echeance' => '2030-12-31',
                'taux_execution'=> 0,
                'created_by'    => $comSocial?->id ?? $admin?->id,
                'commissaire'   => $comSocial?->id,
                'dir_pilote'    => 'DAS',
                'thematiques'   => ['EDUCATION', 'ECO_INT'],
                'departements'  => ['DEPT-ASH'],
                'directions'    => [
                    ['code' => 'DAS',  'role' => 'pilote'],
                ],
            ],

            // ════════════════════════════════════════════════════════
            // CDM 2026 (5 décisions)
            // ════════════════════════════════════════════════════════
            [
                'ref'           => 'DEC-CDM-2026-001',
                'titre'         => 'Accord Commercial Préférentiel entre la CEEAC et la Zone de Libre-Échange Continentale Africaine',
                'instance'      => 'CDM', 'type' => 'DECISION',
                'statut'        => 'draft', 'priorite' => 'haute',
                'date_adoption' => '2026-02-14', 'date_echeance' => '2027-12-31',
                'taux_execution'=> 0,
                'created_by'    => $comEco?->id ?? $admin?->id,
                'commissaire'   => $comEco?->id,
                'dir_pilote'    => 'DIE',
                'thematiques'   => ['ECO_INT'],
                'departements'  => ['DEPT-IEC'],
                'directions'    => [
                    ['code' => 'DIE',  'role' => 'pilote'],
                    ['code' => 'DCBI', 'role' => 'associee'],
                    ['code' => 'DJAP', 'role' => 'pour_information'],
                ],
            ],
            [
                'ref'           => 'DEC-CDM-2026-002',
                'titre'         => 'Plan de Transformation Numérique et de Digitalisation des Services Publics en Afrique Centrale',
                'instance'      => 'CDM', 'type' => 'DIRECTIVE',
                'statut'        => 'soumis', 'priorite' => 'haute',
                'date_adoption' => '2026-02-14', 'date_echeance' => '2028-12-31',
                'taux_execution'=> 8,
                'created_by'    => $sg?->id ?? $admin?->id,
                'commissaire'   => null,
                'dir_pilote'    => 'DSI',
                'thematiques'   => ['GOUVERNANCE', 'ECO_INT'],
                'departements'  => ['DEPT-SG', 'DEPT-IEC'],
                'directions'    => [
                    ['code' => 'DSI',  'role' => 'pilote'],
                    ['code' => 'DPPD', 'role' => 'associee'],
                    ['code' => 'DCO',  'role' => 'pour_information'],
                ],
            ],
            [
                'ref'           => 'DEC-CDM-2026-003',
                'titre'         => 'Programme Régional de Prévention, de Préparation et de Riposte aux Pandémies en Afrique Centrale',
                'instance'      => 'CDM', 'type' => 'DECISION',
                'statut'        => 'valide_commissaire', 'priorite' => 'urgente',
                'date_adoption' => '2026-02-14', 'date_echeance' => '2027-12-31',
                'taux_execution'=> 15,
                'created_by'    => $comSocial?->id ?? $admin?->id,
                'commissaire'   => $comSocial?->id,
                'dir_pilote'    => 'DAS',
                'thematiques'   => ['SANTE', 'HUMANITAIRE'],
                'departements'  => ['DEPT-ASH', 'DEPT-SG'],
                'directions'    => [
                    ['code' => 'DAS',  'role' => 'pilote'],
                    ['code' => 'DRH',  'role' => 'pour_information'],
                    ['code' => 'DAF',  'role' => 'pour_information'],
                ],
            ],
            [
                'ref'           => 'DEC-CDM-2026-004',
                'titre'         => 'Harmonisation des Codes de l\'Investissement et de la Fiscalité des Entreprises en Zone CEEAC',
                'instance'      => 'CDM', 'type' => 'DIRECTIVE',
                'statut'        => 'draft', 'priorite' => 'normale',
                'date_adoption' => '2026-02-14', 'date_echeance' => '2027-06-30',
                'taux_execution'=> 0,
                'created_by'    => $comEco?->id ?? $admin?->id,
                'commissaire'   => $comEco?->id,
                'dir_pilote'    => 'DCBI',
                'thematiques'   => ['ECO_INT', 'BUDGET_FIN'],
                'departements'  => ['DEPT-IEC'],
                'directions'    => [
                    ['code' => 'DCBI', 'role' => 'pilote'],
                    ['code' => 'DAF',  'role' => 'pour_information'],
                ],
            ],
            [
                'ref'           => 'DEC-CDM-2026-005',
                'titre'         => 'Décision Portant Création du Fonds Régional pour la Biodiversité et les Écosystèmes Forestiers',
                'instance'      => 'CDM', 'type' => 'DECISION',
                'statut'        => 'consolide_cabinet', 'priorite' => 'normale',
                'date_adoption' => '2026-02-14', 'date_echeance' => '2028-12-31',
                'taux_execution'=> 12,
                'created_by'    => $comInfra?->id ?? $admin?->id,
                'commissaire'   => $comInfra?->id,
                'dir_pilote'    => 'DRNE',
                'thematiques'   => ['ENV_CLIMAT', 'BUDGET_FIN'],
                'departements'  => ['DEPT-INF', 'DEPT-SG'],
                'directions'    => [
                    ['code' => 'DRNE', 'role' => 'pilote'],
                    ['code' => 'DAF',  'role' => 'associee'],
                    ['code' => 'DJAP', 'role' => 'pour_information'],
                ],
            ],

            // ════════════════════════════════════════════════════════
            // CP 2026 (2 décisions)
            // ════════════════════════════════════════════════════════
            [
                'ref'           => 'DEC-CP-2026-001',
                'titre'         => 'Cadre de Coordination et d\'Harmonisation des Agences Spécialisées de la CEEAC',
                'instance'      => 'CP', 'type' => 'DECISION',
                'statut'        => 'soumis', 'priorite' => 'normale',
                'date_adoption' => '2026-03-01', 'date_echeance' => '2027-03-01',
                'taux_execution'=> 5,
                'created_by'    => $sg?->id ?? $admin?->id,
                'commissaire'   => null,
                'dir_pilote'    => 'DPPD',
                'thematiques'   => ['GOUVERNANCE'],
                'departements'  => ['DEPT-SG'],
                'directions'    => [
                    ['code' => 'DPPD', 'role' => 'pilote'],
                    ['code' => 'DJAP', 'role' => 'associee'],
                ],
            ],
            [
                'ref'           => 'DEC-CP-2026-002',
                'titre'         => 'Mécanisme Régional de Partage et d\'Harmonisation des Données Statistiques Nationales',
                'instance'      => 'CP', 'type' => 'DECISION',
                'statut'        => 'draft', 'priorite' => 'basse',
                'date_adoption' => '2026-03-01', 'date_echeance' => '2027-06-30',
                'taux_execution'=> 0,
                'created_by'    => $sg?->id ?? $admin?->id,
                'commissaire'   => null,
                'dir_pilote'    => 'DPPD',
                'thematiques'   => ['GOUVERNANCE', 'ECO_INT'],
                'departements'  => ['DEPT-SG'],
                'directions'    => [
                    ['code' => 'DPPD', 'role' => 'pilote'],
                    ['code' => 'DSI',  'role' => 'pour_information'],
                ],
            ],

            // ════════════════════════════════════════════════════════
            // COMM 2026 (2 décisions)
            // ════════════════════════════════════════════════════════
            [
                'ref'           => 'DEC-COMM-2026-001',
                'titre'         => 'Programme Régional de Cybersécurité et de Protection des Données Personnelles en Afrique Centrale',
                'instance'      => 'COMM', 'type' => 'DECISION',
                'statut'        => 'draft', 'priorite' => 'haute',
                'date_adoption' => '2026-03-04', 'date_echeance' => '2027-12-31',
                'taux_execution'=> 0,
                'created_by'    => $sg?->id ?? $admin?->id,
                'commissaire'   => null,
                'dir_pilote'    => 'DSI',
                'thematiques'   => ['GOUVERNANCE'],
                'departements'  => ['DEPT-SG'],
                'directions'    => [
                    ['code' => 'DSI',  'role' => 'pilote'],
                    ['code' => 'DJAP', 'role' => 'pour_information'],
                ],
            ],

            // S3 — Bloquée, issue critique, action corrective
            [
                'ref'           => 'DEC-COMM-2026-002',
                'titre'         => 'Passeport Biométrique Régional CEEAC — Cadre Réglementaire et Interopérabilité Technique',
                'instance'      => 'COMM', 'type' => 'DECISION',
                'statut'        => 'consolide_cabinet', 'priorite' => 'haute',
                'date_adoption' => '2026-03-04', 'date_echeance' => '2027-06-30',
                'taux_execution'=> 18,
                'created_by'    => $comPaix?->id ?? $admin?->id,
                'commissaire'   => $comPaix?->id,
                'dir_pilote'    => 'DJAP',
                'thematiques'   => ['LIB_CIRC', 'GOUVERNANCE'],
                'departements'  => ['DEPT-PSS', 'DEPT-IEC', 'DEPT-SG'],
                'directions'    => [
                    ['code' => 'DJAP', 'role' => 'pilote'],
                    ['code' => 'DSI',  'role' => 'associee'],
                    ['code' => 'DIE',  'role' => 'associee'],
                    ['code' => 'DRH',  'role' => 'pour_information'],
                ],
            ],
        ];

        foreach ($decisions as $data) {
            $dec = Decision::updateOrCreate(
                ['numero_reference' => $data['ref']],
                [
                    'titre'               => $data['titre'],
                    'objet'               => 'Décision portant ' . mb_strtolower(substr($data['titre'], 0, 80)) . '...',
                    'contenu'             => $this->contenu($data['titre']),
                    'instance_id'         => $instances[$data['instance']] ?? null,
                    'type_acte_id'        => $types[$data['type']] ?? null,
                    'date_adoption'       => $data['date_adoption'],
                    'date_echeance'       => $data['date_echeance'],
                    'session_reference'   => $data['instance'] . '-' . substr($data['date_adoption'], 0, 4) . '-S1',
                    'lieu_adoption'       => 'Libreville (Gabon)',
                    'statut'              => $data['statut'],
                    'priorite'            => $data['priorite'],
                    'confidentiel'        => false,
                    'langue'              => 'fr',
                    'taux_execution'      => $data['taux_execution'],
                    'motif_rejet'         => $data['motif_rejet'] ?? null,
                    'created_by'          => $data['created_by'],
                    'commissaire_id'      => $data['commissaire'] ?? null,
                    'direction_pilote_id' => isset($data['dir_pilote']) ? ($dirs[$data['dir_pilote']] ?? null) : null,
                    'date_publication'    => in_array($data['statut'], ['publie', 'cloture'])
                        ? $data['date_adoption'] : null,
                ]
            );

            // Thématiques
            $themeIds = collect($data['thematiques'] ?? [])
                ->map(fn ($c) => $themes[$c] ?? null)->filter()->values()->toArray();
            $dec->thematiques()->sync($themeIds);

            // Départements
            $deptIds = collect($data['departements'] ?? [])
                ->map(fn ($c) => $depts[$c] ?? null)->filter()->values()->toArray();
            $dec->departements()->sync($deptIds);

            // Directions (avec rôle)
            $dirSync = [];
            foreach ($data['directions'] ?? [] as $d) {
                $dirId = $dirs[$d['code']] ?? null;
                if ($dirId) {
                    $dirSync[$dirId] = ['role' => $d['role']];
                }
            }
            $dec->directions()->sync($dirSync);
        }

        $this->command->info('✔ 30 décisions CEEAC créées (2025-2026, tous statuts, toutes thématiques).');
    }

    private function contenu(string $titre): string
    {
        return "La Commission de la CEEAC,\n\nVu le Traité instituant la Communauté Économique des États de l'Afrique Centrale;\n\nVu les dispositions pertinentes du protocole de fonctionnement de la Commission;\n\nConsidérant la nécessité d'adopter des mesures régionales en vue de : {$titre};\n\nDécide ce qui suit :\n\nArticle 1 : Les États membres de la CEEAC sont invités à prendre toutes mesures nécessaires à l'application de la présente décision dans un délai de six (6) mois à compter de sa notification.\n\nArticle 2 : La Commission de la CEEAC est chargée du suivi de la mise en œuvre de la présente décision.\n\nArticle 3 : La présente décision entre en vigueur à la date de sa signature.";
    }
}

<?php

namespace Database\Seeders;

use App\Models\Action;
use App\Models\Budget;
use App\Models\Decision;
use App\Models\Direction;
use App\Models\Indicateur;
use App\Models\MesureIndicateur;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;

/**
 * DemoScenariosSeeder
 * ══════════════════════════════════════════════════════════════════════
 * Construit 5 scénarios de démonstration narratifs couvrant tous les cas d'usage :
 *
 * S1 DEC-SOMMET-2026-001 — Décision critique, retard & KPI rouge
 * S2 DEC-CDM-2025-001   — Décision bien exécutée, KPI vert
 * S3 DEC-COMM-2026-002  — Décision bloquée / action critique
 * S4 DEC-CP-2025-001    — Budget mixte (validé CFC + rejeté)
 * S5 DEC-SOMMET-2025-001 — Scan + preuve documentaire
 * ══════════════════════════════════════════════════════════════════════
 */
class DemoScenariosSeeder extends Seeder
{
    public function run(): void
    {
        $this->scenarioS1();
        $this->scenarioS2();
        $this->scenarioS3();
        $this->scenarioS4();
        $this->scenarioS5();

        $this->command->info('✔ 5 scénarios de démonstration (S1..S5) construits avec succès.');
    }

    // ══════════════════════════════════════════════════════════════════
    // S1 — DEC-SOMMET-2026-001
    // Décision du Sommet 2026 bloquée, 2 actions en retard critique,
    // KPI rouge (taux résolution conflits = 42% vs cible 70%), budget sous-financé.
    // ══════════════════════════════════════════════════════════════════
    private function scenarioS1(): void
    {
        $decision = Decision::where('numero_reference', 'DEC-SOMMET-2026-001')->first();
        if (! $decision) {
            $this->command->warn('  S1 : DEC-SOMMET-2026-001 introuvable — ignoré.');
            return;
        }

        $dirDPP    = Direction::where('code', 'DPP')->first();
        $dirDJAP   = Direction::where('code', 'DJAP')->first();
        $dirDINS   = Direction::where('code', 'DINS')->first();
        $respDPP   = User::where('email', 'dpp@ceeac.int')->first();
        $respDJAP  = User::where('email', 'djap@ceeac.int')->first();
        $cfc       = User::where('email', 'cfc@ceeac.int')->first();

        // ── 3 actions ──────────────────────────────────────────────
        $a1 = Action::create([
            'decision_id'         => $decision->id,
            'titre'               => 'Déploiement des mécanismes régionaux d\'alerte précoce (MARAC)',
            'description'         => 'Mise en opération effective du Mécanisme d\'Alerte Rapide de l\'Afrique Centrale dans 11 États membres. Inclut la formation des points focaux nationaux et la connexion au système continental de l\'UA.',
            'direction_id'        => $dirDPP?->id,
            'responsable_id'      => $respDPP?->id,
            'date_debut'          => Carbon::now()->subMonths(8),
            'date_fin_prevue'     => Carbon::now()->subMonths(2),
            'date_fin_reelle'     => null,
            'statut'              => 'en_retard',
            'taux_avancement'     => 38,
            'budget_previsionnel' => 185_000_000,
            'priorite'            => 'haute',
            'observations'        => 'Blocage sur la ratification du protocole technique par 3 États membres (RDC, Cameroun, Gabon). Mission de relance planifiée pour mars 2026.',
            'created_by'          => $respDPP?->id ?? 1,
        ]);

        $a2 = Action::create([
            'decision_id'         => $decision->id,
            'titre'               => 'Harmonisation des législations nationales sur la prévention des conflits',
            'description'         => 'Rédaction d\'un cadre juridique régional harmonisé intégrant les conventions nationales de 11 États. Consultation des experts juridiques et des parlements nationaux.',
            'direction_id'        => $dirDJAP?->id,
            'responsable_id'      => $respDJAP?->id,
            'date_debut'          => Carbon::now()->subMonths(6),
            'date_fin_prevue'     => Carbon::now()->subMonths(1),
            'date_fin_reelle'     => null,
            'statut'              => 'en_retard',
            'taux_avancement'     => 22,
            'budget_previsionnel' => 95_000_000,
            'priorite'            => 'haute',
            'observations'        => 'Retard dû aux délais de traduction des textes en 4 langues officielles. Expert juridique principal en congé médical depuis janvier.',
            'created_by'          => $respDJAP?->id ?? 1,
        ]);

        $a3 = Action::create([
            'decision_id'         => $decision->id,
            'titre'               => 'Mise en place du Fonds régional pour la paix et la sécurité',
            'description'         => 'Création et opérationnalisation d\'un fonds dédié alimenté par les contributions des États membres et les partenaires bilatéraux (UE, UA, ONU).',
            'direction_id'        => $dirDINS?->id,
            'responsable_id'      => $respDPP?->id,
            'date_debut'          => Carbon::now()->subMonths(3),
            'date_fin_prevue'     => Carbon::now()->addMonths(4),
            'date_fin_reelle'     => null,
            'statut'              => 'planifiee',
            'taux_avancement'     => 5,
            'budget_previsionnel' => 250_000_000,
            'priorite'            => 'haute',
            'observations'        => 'Statuts du fonds en cours de validation par la Commission juridique.',
            'created_by'          => $respDPP?->id ?? 1,
        ]);

        // ── Indicateur KPI rouge ────────────────────────────────────
        $ind = Indicateur::create([
            'action_id'        => $a1->id,
            'titre'            => 'Taux de résolution des conflits inter-étatiques (%)',
            'description'      => 'Pourcentage de conflits enregistrés ayant fait l\'objet d\'une médiation ou résolution effective sous l\'égide de la CEEAC.',
            'unite'            => '%',
            'baseline'         => 52,
            'cible'            => 70,
            'valeur_actuelle'  => 42,
            'type'             => 'quantitatif',
            'frequence_mesure' => 'trimestrielle',
            'actif'            => true,
            'created_by'       => $respDPP?->id ?? 1,
        ]);

        MesureIndicateur::create(['indicateur_id' => $ind->id, 'valeur' => 55, 'date_mesure' => Carbon::now()->subMonths(9)->format('Y-m-d'), 'commentaire' => 'Valeur de départ — baseline confirmé par rapport annuel 2024.', 'mesure_par' => $respDPP?->id ?? 1]);
        MesureIndicateur::create(['indicateur_id' => $ind->id, 'valeur' => 50, 'date_mesure' => Carbon::now()->subMonths(6)->format('Y-m-d'), 'commentaire' => 'Légère baisse liée à la recrudescence des tensions frontalières au bassin du lac Tchad.', 'mesure_par' => $respDPP?->id ?? 1]);
        MesureIndicateur::create(['indicateur_id' => $ind->id, 'valeur' => 42, 'date_mesure' => Carbon::now()->subMonths(3)->format('Y-m-d'), 'commentaire' => 'Dégradation notable. Trois nouveaux foyers de tension signalés. Alerte transmise au Sommet.', 'mesure_par' => $respDPP?->id ?? 1]);

        // ── Budget sous-financé ─────────────────────────────────────
        Budget::create([
            'action_id'            => $a1->id,
            'ligne_budgetaire'     => 'LB-001 Ressources humaines — Consultants nationaux',
            'exercice'             => 2026,
            'montant_previsionnel' => 185_000_000,
            'montant_engage'       => 62_000_000,
            'montant_realise'      => 28_500_000,
            'statut_validation'    => 'valide_cfc',
            'valide_par'           => $cfc?->id,
            'date_validation'      => Carbon::now()->subMonths(6),
            'observations'         => 'Validation partielle — décaissements bloqués en attente des accords de contribution des États.',
            'created_by'           => $respDPP?->id ?? 1,
        ]);

        Budget::create([
            'action_id'            => $a2->id,
            'ligne_budgetaire'     => 'LB-007 Services de communication et documentation',
            'exercice'             => 2026,
            'montant_previsionnel' => 95_000_000,
            'montant_engage'       => 18_000_000,
            'montant_realise'      => 9_200_000,
            'statut_validation'    => 'en_attente',
            'observations'         => 'En attente de validation CFC — dossier de traduction soumis le 15/01/2026.',
            'created_by'           => $respDJAP?->id ?? 1,
        ]);

        $this->command->info('  ✔ S1 — DEC-SOMMET-2026-001 : retard critique + KPI rouge construits.');
    }

    // ══════════════════════════════════════════════════════════════════
    // S2 — DEC-CDM-2025-001
    // Décision bien exécutée : 4 actions terminées, KPI vert, budget 95%.
    // ══════════════════════════════════════════════════════════════════
    private function scenarioS2(): void
    {
        $decision = Decision::where('numero_reference', 'DEC-CDM-2025-001')->first();
        if (! $decision) {
            $this->command->warn('  S2 : DEC-CDM-2025-001 introuvable — ignoré.');
            return;
        }

        $dirDAF  = Direction::where('code', 'DAF')->first();
        $dirDRH  = Direction::where('code', 'DRH')->first();
        $dirDSI  = Direction::where('code', 'DSI')->first();
        $respDAF = User::where('email', 'daf@ceeac.int')->first();
        $respDRH = User::where('email', 'drh@ceeac.int')->first();
        $cfc     = User::where('email', 'cfc@ceeac.int')->first();

        $actionsData = [
            [
                'titre'               => 'Audit de la gestion financière 2024 et recommandations',
                'description'         => 'Audit complet de l\'exécution budgétaire 2024 incluant la vérification des pièces justificatives, le contrôle des engagements hors plafonds et la revue des procédures d\'achat.',
                'direction_id'        => $dirDAF?->id,
                'responsable_id'      => $respDAF?->id,
                'date_debut'          => Carbon::now()->subMonths(14),
                'date_fin_prevue'     => Carbon::now()->subMonths(10),
                'date_fin_reelle'     => Carbon::now()->subMonths(10)->addWeeks(2),
                'statut'              => 'terminee',
                'taux_avancement'     => 100,
                'budget_previsionnel' => 45_000_000,
                'priorite'            => 'haute',
                'observations'        => '12 recommandations émises. Plan d\'action correctif adopté par le Comité des Finances.',
            ],
            [
                'titre'               => 'Formation des gestionnaires sur les nouvelles procédures financières CEEAC',
                'description'         => 'Formation continue de 35 gestionnaires et comptables sur le nouveau manuel de gestion financière, les règles d\'engagement et le système SAP.',
                'direction_id'        => $dirDRH?->id,
                'responsable_id'      => $respDRH?->id,
                'date_debut'          => Carbon::now()->subMonths(12),
                'date_fin_prevue'     => Carbon::now()->subMonths(9),
                'date_fin_reelle'     => Carbon::now()->subMonths(9),
                'statut'              => 'terminee',
                'taux_avancement'     => 100,
                'budget_previsionnel' => 28_000_000,
                'priorite'            => 'normale',
                'observations'        => '35 agents formés. Taux de satisfaction : 92%. Attestations délivrées.',
            ],
            [
                'titre'               => 'Déploiement du module budgétaire du système d\'information',
                'description'         => 'Paramétrage et mise en production du module de suivi budgétaire en temps réel dans le système de gestion intégré. Intégration avec les outils des États membres.',
                'direction_id'        => $dirDSI?->id,
                'responsable_id'      => $respDAF?->id,
                'date_debut'          => Carbon::now()->subMonths(11),
                'date_fin_prevue'     => Carbon::now()->subMonths(7),
                'date_fin_reelle'     => Carbon::now()->subMonths(8),
                'statut'              => 'terminee',
                'taux_avancement'     => 100,
                'budget_previsionnel' => 62_000_000,
                'priorite'            => 'haute',
                'observations'        => 'Module opérationnel depuis septembre 2025. Tableaux de bord en production.',
            ],
            [
                'titre'               => 'Publication du rapport de performance financière 2024–2025',
                'description'         => 'Compilation, validation et publication du rapport annuel de performance budgétaire et financière à destination des Chefs d\'État et du Conseil des Ministres.',
                'direction_id'        => $dirDAF?->id,
                'responsable_id'      => $respDAF?->id,
                'date_debut'          => Carbon::now()->subMonths(6),
                'date_fin_prevue'     => Carbon::now()->subMonths(3),
                'date_fin_reelle'     => Carbon::now()->subMonths(3)->addDays(5),
                'statut'              => 'terminee',
                'taux_avancement'     => 100,
                'budget_previsionnel' => 15_000_000,
                'priorite'            => 'normale',
                'observations'        => 'Rapport validé par le Conseil des Ministres lors de la session de novembre 2025.',
            ],
        ];

        foreach ($actionsData as $data) {
            $action = Action::create([...$data, 'decision_id' => $decision->id, 'created_by' => $respDAF?->id ?? 1]);

            // Indicateur KPI vert pour chaque action
            $baseline = rand(50, 70);
            $cible    = $baseline + rand(20, 30);
            $valAct   = $cible + rand(0, 5); // atteint ou dépassé

            $ind = Indicateur::create([
                'action_id'        => $action->id,
                'titre'            => 'Taux d\'atteinte des objectifs (%)',
                'description'      => 'Pourcentage d\'objectifs opérationnels atteints par rapport aux cibles annuelles définies.',
                'unite'            => '%',
                'baseline'         => $baseline,
                'cible'            => $cible,
                'valeur_actuelle'  => min($valAct, 100),
                'type'             => 'quantitatif',
                'frequence_mesure' => 'trimestrielle',
                'actif'            => true,
                'created_by'       => $respDAF?->id ?? 1,
            ]);

            MesureIndicateur::create([
                'indicateur_id' => $ind->id,
                'valeur'        => min($valAct, 100),
                'date_mesure'   => $action->date_fin_reelle?->format('Y-m-d') ?? Carbon::now()->subMonths(3)->format('Y-m-d'),
                'commentaire'   => 'Cible atteinte — action clôturée avec succès.',
                'mesure_par'    => $respDAF?->id ?? 1,
            ]);

            // Budget exécuté à ~95%
            Budget::create([
                'action_id'            => $action->id,
                'ligne_budgetaire'     => 'LB-008 Frais généraux et fonctionnement',
                'exercice'             => 2025,
                'montant_previsionnel' => $action->budget_previsionnel,
                'montant_engage'       => (int) ($action->budget_previsionnel * 0.97),
                'montant_realise'      => (int) ($action->budget_previsionnel * 0.95),
                'statut_validation'    => 'valide_cfc',
                'valide_par'           => $cfc?->id,
                'date_validation'      => $action->date_fin_reelle ?? Carbon::now()->subMonths(3),
                'observations'         => 'Budget entièrement consommé — taux d\'exécution : 95%.',
                'created_by'           => $respDAF?->id ?? 1,
            ]);
        }

        $this->command->info('  ✔ S2 — DEC-CDM-2025-001 : 4 actions terminées + KPI vert construits.');
    }

    // ══════════════════════════════════════════════════════════════════
    // S3 — DEC-COMM-2026-002
    // Décision bloquée : action critique (>30j de retard), budget gelé.
    // ══════════════════════════════════════════════════════════════════
    private function scenarioS3(): void
    {
        $decision = Decision::where('numero_reference', 'DEC-COMM-2026-002')->first();
        if (! $decision) {
            $this->command->warn('  S3 : DEC-COMM-2026-002 introuvable — ignoré.');
            return;
        }

        $dirDCO  = Direction::where('code', 'DCO')->first();
        $dirDPPD = Direction::where('code', 'DPPD')->first();
        $respDCO = User::where('email', 'dco@ceeac.int')->first();
        $respSG  = User::where('email', 'sg@ceeac.int')->first();

        // Action critique : en retard depuis 45 jours
        $a1 = Action::create([
            'decision_id'         => $decision->id,
            'titre'               => 'Révision du Traité de la CEEAC — consultation juridique des États membres',
            'description'         => 'Processus de révision du Traité fondateur impliquant 11 États membres. Comprend les consultations parlementaires, les avis des Cours constitutionnelles et la validation par le Comité des Experts Juridiques.',
            'direction_id'        => $dirDCO?->id,
            'responsable_id'      => $respSG?->id,
            'date_debut'          => Carbon::now()->subMonths(5),
            'date_fin_prevue'     => Carbon::now()->subDays(45),
            'date_fin_reelle'     => null,
            'statut'              => 'en_retard',
            'taux_avancement'     => 18,
            'budget_previsionnel' => 320_000_000,
            'priorite'            => 'haute',
            'observations'        => 'CRITIQUE : 45 jours de retard. 4 États membres n\'ont pas transmis leur position officielle. Session extraordinaire du COREP convoquée pour le 28/03/2026.',
            'created_by'          => $respSG?->id ?? 1,
        ]);

        $a2 = Action::create([
            'decision_id'         => $decision->id,
            'titre'               => 'Atelier régional de sensibilisation à la réforme institutionnelle',
            'description'         => 'Organisation d\'un atelier de 3 jours rassemblant les représentants des 11 États et les partenaires stratégiques pour présenter les enjeux de la révision du Traité.',
            'direction_id'        => $dirDPPD?->id,
            'responsable_id'      => $respDCO?->id,
            'date_debut'          => Carbon::now()->addMonths(1),
            'date_fin_prevue'     => Carbon::now()->addMonths(2),
            'date_fin_reelle'     => null,
            'statut'              => 'planifiee',
            'taux_avancement'     => 0,
            'budget_previsionnel' => 55_000_000,
            'priorite'            => 'normale',
            'observations'        => 'En attente de déblocage de l\'action principale avant lancement.',
            'created_by'          => $respDCO?->id ?? 1,
        ]);

        $ind = Indicateur::create([
            'action_id'        => $a1->id,
            'titre'            => 'Nombre d\'États ayant transmis leur position officielle sur la révision',
            'description'      => 'Comptage des États membres ayant officiellement soumis leur position juridique nationale sur les amendements proposés au Traité.',
            'unite'            => 'États',
            'baseline'         => 0,
            'cible'            => 11,
            'valeur_actuelle'  => 7,
            'type'             => 'quantitatif',
            'frequence_mesure' => 'mensuelle',
            'actif'            => true,
            'created_by'       => $respSG?->id ?? 1,
        ]);

        MesureIndicateur::create(['indicateur_id' => $ind->id, 'valeur' => 3, 'date_mesure' => Carbon::now()->subMonths(3)->format('Y-m-d'), 'commentaire' => '3 États pionniers : Congo, Gabon, Centrafrique.', 'mesure_par' => $respSG?->id ?? 1]);
        MesureIndicateur::create(['indicateur_id' => $ind->id, 'valeur' => 7, 'date_mesure' => Carbon::now()->subMonths(1)->format('Y-m-d'), 'commentaire' => 'Progrès insuffisant. 4 États manquants : RDC, Cameroun, Angola, Guinée Équatoriale.', 'mesure_par' => $respSG?->id ?? 1]);

        Budget::create([
            'action_id'            => $a1->id,
            'ligne_budgetaire'     => 'LB-009 Frais de coordination technique et suivi',
            'exercice'             => 2026,
            'montant_previsionnel' => 320_000_000,
            'montant_engage'       => 42_000_000,
            'montant_realise'      => 12_000_000,
            'statut_validation'    => 'en_attente',
            'observations'         => 'Budget gelé en attente de la décision du COREP sur la poursuite du processus.',
            'created_by'           => $respSG?->id ?? 1,
        ]);

        $this->command->info('  ✔ S3 — DEC-COMM-2026-002 : action critique +45j de retard construite.');
    }

    // ══════════════════════════════════════════════════════════════════
    // S4 — DEC-CP-2025-001
    // Workflow budgétaire complet : 1 budget validé CFC + 1 rejeté avec motif.
    // ══════════════════════════════════════════════════════════════════
    private function scenarioS4(): void
    {
        $decision = Decision::where('numero_reference', 'DEC-CP-2025-001')->first();
        if (! $decision) {
            $this->command->warn('  S4 : DEC-CP-2025-001 introuvable — ignoré.');
            return;
        }

        $dirDIE  = Direction::where('code', 'DIE')->first();
        $dirDCBI = Direction::where('code', 'DCBI')->first();
        $respDIE = User::where('email', 'die@ceeac.int')->first();
        $cfc     = User::where('email', 'cfc@ceeac.int')->first();

        $a1 = Action::create([
            'decision_id'         => $decision->id,
            'titre'               => 'Mise en œuvre de la Zone de Libre-Échange CEEAC — Phase pilote',
            'description'         => 'Lancement de la phase pilote de la ZLE avec 5 États volontaires (Congo, Cameroun, RDC, Gabon, Centrafrique). Simplification tarifaire et guichets uniques frontaliers.',
            'direction_id'        => $dirDIE?->id,
            'responsable_id'      => $respDIE?->id,
            'date_debut'          => Carbon::now()->subMonths(10),
            'date_fin_prevue'     => Carbon::now()->addMonths(2),
            'date_fin_reelle'     => null,
            'statut'              => 'en_cours',
            'taux_avancement'     => 68,
            'budget_previsionnel' => 420_000_000,
            'priorite'            => 'haute',
            'observations'        => 'Phase pilote en cours. 3 guichets uniques opérationnels sur 5 prévus.',
            'created_by'          => $respDIE?->id ?? 1,
        ]);

        $a2 = Action::create([
            'decision_id'         => $decision->id,
            'titre'               => 'Étude sur les barrières non tarifaires et recommandations',
            'description'         => 'Étude approfondie des obstacles non tarifaires au commerce intra-régional : barrières réglementaires, normes techniques, procédures douanières, coûts de transit.',
            'direction_id'        => $dirDCBI?->id,
            'responsable_id'      => $respDIE?->id,
            'date_debut'          => Carbon::now()->subMonths(8),
            'date_fin_prevue'     => Carbon::now()->subMonths(2),
            'date_fin_reelle'     => Carbon::now()->subMonths(2)->addWeeks(1),
            'statut'              => 'terminee',
            'taux_avancement'     => 100,
            'budget_previsionnel' => 85_000_000,
            'priorite'            => 'normale',
            'observations'        => 'Rapport finalisé. 47 recommandations opérationnelles validées par la Commission.',
            'created_by'          => $respDIE?->id ?? 1,
        ]);

        // Budget validé CFC ─────────────────────────────────────────
        Budget::create([
            'action_id'            => $a1->id,
            'ligne_budgetaire'     => 'LB-006 Organisation d\'ateliers et séminaires régionaux',
            'exercice'             => 2025,
            'montant_previsionnel' => 180_000_000,
            'montant_engage'       => 174_000_000,
            'montant_realise'      => 148_000_000,
            'statut_validation'    => 'valide_cfc',
            'valide_par'           => $cfc?->id,
            'date_validation'      => Carbon::now()->subMonths(6),
            'observations'         => 'Budget de la phase pilote validé. Exécution conforme aux prévisions.',
            'created_by'           => $respDIE?->id ?? 1,
        ]);

        // Budget rejeté CFC ─────────────────────────────────────────
        Budget::create([
            'action_id'            => $a1->id,
            'ligne_budgetaire'     => 'LB-003 Voyages et déplacements officiels',
            'exercice'             => 2026,
            'montant_previsionnel' => 240_000_000,
            'montant_engage'       => 0,
            'montant_realise'      => 0,
            'statut_validation'    => 'rejete',
            'valide_par'           => $cfc?->id,
            'date_validation'      => Carbon::now()->subMonths(3),
            'motif_rejet'          => 'Dépassement du plafond annuel autorisé pour les déplacements officiels (RG-BUD-12). Montant demandé (240 MXAF) excède le plafond réglementaire de 150 MXAF pour ce type de dépense. Resoumission avec ventilation détaillée par mission requise.',
            'observations'         => 'Dossier à retravailler. Consulter le CFC avant nouvelle soumission.',
            'created_by'           => $respDIE?->id ?? 1,
        ]);

        $ind = Indicateur::create([
            'action_id'        => $a1->id,
            'titre'            => 'Nombre de guichets uniques frontaliers opérationnels',
            'description'      => 'Comptage des guichets uniques effectivement en fonctionnement et traitant des opérations d\'import/export entre États membres CEEAC.',
            'unite'            => 'guichets',
            'baseline'         => 0,
            'cible'            => 5,
            'valeur_actuelle'  => 3,
            'type'             => 'quantitatif',
            'frequence_mesure' => 'mensuelle',
            'actif'            => true,
            'created_by'       => $respDIE?->id ?? 1,
        ]);

        MesureIndicateur::create(['indicateur_id' => $ind->id, 'valeur' => 1, 'date_mesure' => Carbon::now()->subMonths(6)->format('Y-m-d'), 'commentaire' => 'Premier guichet opérationnel : Brazzaville–Kinshasa.', 'mesure_par' => $respDIE?->id ?? 1]);
        MesureIndicateur::create(['indicateur_id' => $ind->id, 'valeur' => 3, 'date_mesure' => Carbon::now()->subMonths(2)->format('Y-m-d'), 'commentaire' => 'Guichets Douala et Libreville activés. Trafic en hausse de 23%.', 'mesure_par' => $respDIE?->id ?? 1]);

        $this->command->info('  ✔ S4 — DEC-CP-2025-001 : budget validé + rejeté construits (workflow CFC complet).');
    }

    // ══════════════════════════════════════════════════════════════════
    // S5 — DEC-SOMMET-2025-001
    // Scan de décision + preuve documentaire + actions clôturées avec preuves.
    // ══════════════════════════════════════════════════════════════════
    private function scenarioS5(): void
    {
        $decision = Decision::where('numero_reference', 'DEC-SOMMET-2025-001')->first();
        if (! $decision) {
            $this->command->warn('  S5 : DEC-SOMMET-2025-001 introuvable — ignoré.');
            return;
        }

        // Simuler un scan officiel (chemin fictif — Storage::disk('private'))
        $decision->update([
            'scan_path'          => 'scans/decisions/DEC-SOMMET-2025-001_officiel.pdf',
            'scan_original_name' => 'Decision-SOMMET-2025-001-Kinshasa-signee.pdf',
            'scan_mime'          => 'application/pdf',
        ]);

        $dirDRNE  = Direction::where('code', 'DRNE')->first();
        $dirDINS  = Direction::where('code', 'DINS')->first();
        $respDRNE = User::where('email', 'drne@ceeac.int')->first();
        $respDINS = User::where('email', 'dins@ceeac.int')->first();
        $cfc      = User::where('email', 'cfc@ceeac.int')->first();

        $a1 = Action::create([
            'decision_id'         => $decision->id,
            'titre'               => 'Inventaire régional des ressources naturelles — Phase 1 (bassins forestiers)',
            'description'         => 'Cartographie et quantification des ressources forestières des bassins du Congo, Cameroun et Centrafrique. Utilisation de la télédétection satellitaire et de missions de terrain multi-disciplinaires.',
            'direction_id'        => $dirDRNE?->id,
            'responsable_id'      => $respDRNE?->id,
            'date_debut'          => Carbon::now()->subMonths(18),
            'date_fin_prevue'     => Carbon::now()->subMonths(4),
            'date_fin_reelle'     => Carbon::now()->subMonths(4)->addDays(12),
            'statut'              => 'terminee',
            'taux_avancement'     => 100,
            'budget_previsionnel' => 195_000_000,
            'priorite'            => 'haute',
            'observations'        => 'Livrable principal : Atlas des ressources forestières 2025. Validé par la Commission Environnement.',
            'created_by'          => $respDRNE?->id ?? 1,
        ]);

        $a2 = Action::create([
            'decision_id'         => $decision->id,
            'titre'               => 'Mise en place du cadre régional de lutte contre la déforestation',
            'description'         => 'Élaboration d\'un mécanisme REDD+ régional harmonisé avec les engagements internationaux (Accord de Paris, COP30). Développement des outils MRV (Mesure, Reporting, Vérification).',
            'direction_id'        => $dirDINS?->id,
            'responsable_id'      => $respDINS?->id,
            'date_debut'          => Carbon::now()->subMonths(12),
            'date_fin_prevue'     => Carbon::now()->subMonths(1),
            'date_fin_reelle'     => Carbon::now()->subMonths(1)->addDays(3),
            'statut'              => 'terminee',
            'taux_avancement'     => 100,
            'budget_previsionnel' => 145_000_000,
            'priorite'            => 'haute',
            'observations'        => 'Cadre REDD+ adopté. Soumis à la COP30 comme contribution régionale CEEAC.',
            'created_by'          => $respDINS?->id ?? 1,
        ]);

        // Indicateur avec preuve documentaire (via MesureIndicateur)
        $ind = Indicateur::create([
            'action_id'        => $a1->id,
            'titre'            => 'Superficie forestière inventoriée (millions d\'hectares)',
            'description'      => 'Surface totale de forêts primaires et secondaires cartographiées et quantifiées par l\'atlas régional des ressources naturelles de la CEEAC.',
            'unite'            => 'M ha',
            'baseline'         => 0,
            'cible'            => 180,
            'valeur_actuelle'  => 183,
            'type'             => 'quantitatif',
            'frequence_mesure' => 'annuelle',
            'actif'            => true,
            'created_by'       => $respDRNE?->id ?? 1,
        ]);

        MesureIndicateur::create(['indicateur_id' => $ind->id, 'valeur' => 92, 'date_mesure' => Carbon::now()->subMonths(12)->format('Y-m-d'), 'commentaire' => 'Phase 1 complétée : bassin du Congo cartographié. Rapport intermédiaire disponible.', 'mesure_par' => $respDRNE?->id ?? 1]);
        MesureIndicateur::create(['indicateur_id' => $ind->id, 'valeur' => 183, 'date_mesure' => Carbon::now()->subMonths(4)->format('Y-m-d'), 'commentaire' => 'Inventaire complet finalisé. 183 M ha cartographiés — cible de 180 M ha dépassée de 1,7%. Atlas soumis à la Commission pour validation officielle.', 'mesure_par' => $respDRNE?->id ?? 1]);

        // Budget clôturé
        Budget::create([
            'action_id'            => $a1->id,
            'ligne_budgetaire'     => 'LB-004 Équipements et matériels informatiques',
            'exercice'             => 2025,
            'montant_previsionnel' => 195_000_000,
            'montant_engage'       => 192_000_000,
            'montant_realise'      => 189_500_000,
            'statut_validation'    => 'valide_cfc',
            'valide_par'           => $cfc?->id,
            'date_validation'      => Carbon::now()->subMonths(5),
            'observations'         => 'Budget exécuté à 97,2%. Reliquat de 5,5 MXAF restitué conformément au règlement financier.',
            'created_by'           => $respDRNE?->id ?? 1,
        ]);

        $this->command->info('  ✔ S5 — DEC-SOMMET-2025-001 : scan + preuves documentaires simulés.');
    }
}

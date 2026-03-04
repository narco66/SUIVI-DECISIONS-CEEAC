<?php

namespace Database\Seeders;

use App\Models\CibleIndicateur;
use App\Models\CadreStrategique;
use App\Models\IndicateurStrategique;
use App\Models\ObjectifStrategique;
use Illuminate\Database\Seeder;

class CadreStrategiqueSeeder extends Seeder
{
    public function run(): void
    {
        // Cadre principal CEEAC 2025-2030
        $cadre = CadreStrategique::firstOrCreate(
            ['code' => 'PS-CEEAC-2030'],
            [
                'libelle'     => 'Plan Stratégique CEEAC 2025-2030',
                'description' => 'Plan stratégique pluriannuel de la Communauté Économique des États de l\'Afrique Centrale pour la période 2025–2030.',
                'annee_debut' => 2025,
                'annee_fin'   => 2030,
                'actif'       => true,
            ]
        );

        // Impact 1 : Paix et sécurité
        $impact1 = ObjectifStrategique::firstOrCreate(
            ['code' => 'OS-1', 'cadre_id' => $cadre->id],
            [
                'libelle'  => 'Paix, sécurité et stabilité régionale renforcées',
                'niveau'   => 'impact',
                'ordre'    => 1,
                'actif'    => true,
            ]
        );

        // Effet 1.1
        $effet1 = ObjectifStrategique::firstOrCreate(
            ['code' => 'OS-1.1', 'cadre_id' => $cadre->id],
            [
                'parent_id' => $impact1->id,
                'libelle'   => 'Mécanismes régionaux de prévention des conflits opérationnels',
                'niveau'    => 'effet',
                'ordre'     => 1,
                'actif'     => true,
            ]
        );

        // Effet 1.2
        $effet2 = ObjectifStrategique::firstOrCreate(
            ['code' => 'OS-1.2', 'cadre_id' => $cadre->id],
            [
                'parent_id' => $impact1->id,
                'libelle'   => 'Capacités de réponse rapide de la Force Multinationale renforcées',
                'niveau'    => 'effet',
                'ordre'     => 2,
                'actif'     => true,
            ]
        );

        // Impact 2 : Intégration économique
        $impact2 = ObjectifStrategique::firstOrCreate(
            ['code' => 'OS-2', 'cadre_id' => $cadre->id],
            [
                'libelle'  => 'Intégration économique régionale accélérée',
                'niveau'   => 'impact',
                'ordre'    => 2,
                'actif'    => true,
            ]
        );

        // Produit 2.1
        ObjectifStrategique::firstOrCreate(
            ['code' => 'OS-2.1', 'cadre_id' => $cadre->id],
            [
                'parent_id' => $impact2->id,
                'libelle'   => 'Zone de libre-échange opérationnelle entre États membres',
                'niveau'    => 'produit',
                'ordre'     => 1,
                'actif'     => true,
            ]
        );

        // Indicateur 1 : Taux de résolution des conflits
        $ind1 = IndicateurStrategique::firstOrCreate(
            ['code' => 'IND-001'],
            [
                'objectif_id'        => $effet1->id,
                'libelle'            => 'Taux de résolution pacifique des conflits enregistrés',
                'description'        => 'Part des conflits traités via les mécanismes CEEAC ayant abouti à une résolution pacifique.',
                'unite'              => '%',
                'baseline_valeur'    => 60,
                'baseline_annee'     => 2024,
                'frequence'          => 'annuelle',
                'source_verification'=> 'Rapports annuels MARAC / Secrétariat Général CEEAC',
                'methode_collecte'   => 'Compilation des rapports des médiateurs et des protocoles d\'accord signés',
                'actif'              => true,
            ]
        );

        // Indicateur 2 : Délai moyen de déploiement
        $ind2 = IndicateurStrategique::firstOrCreate(
            ['code' => 'IND-002'],
            [
                'objectif_id'        => $effet2->id,
                'libelle'            => 'Délai moyen de déploiement de la Force Multinationale (jours)',
                'unite'              => 'jours',
                'baseline_valeur'    => 45,
                'baseline_annee'     => 2024,
                'frequence'          => 'annuelle',
                'source_verification'=> 'Commandement de la Force Multinationale',
                'actif'              => true,
            ]
        );

        // Cibles IND-001
        foreach ([2025 => 70, 2026 => 78, 2027 => 85, 2028 => 88, 2029 => 92, 2030 => 95] as $annee => $cible) {
            CibleIndicateur::firstOrCreate(
                ['indicateur_id' => $ind1->id, 'annee' => $annee],
                ['valeur_cible' => $cible]
            );
        }

        // Cibles IND-002 (réduire les jours)
        foreach ([2025 => 38, 2026 => 32, 2027 => 25, 2028 => 20, 2029 => 15, 2030 => 10] as $annee => $cible) {
            CibleIndicateur::firstOrCreate(
                ['indicateur_id' => $ind2->id, 'annee' => $annee],
                ['valeur_cible' => $cible]
            );
        }

        $this->command->info('Cadre stratégique PS-CEEAC-2030 + objectifs + indicateurs seedés ✓');
    }
}

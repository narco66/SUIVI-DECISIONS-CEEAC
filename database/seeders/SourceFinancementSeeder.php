<?php

namespace Database\Seeders;

use App\Models\SourceFinancement;
use Illuminate\Database\Seeder;

class SourceFinancementSeeder extends Seeder
{
    public function run(): void
    {
        $sources = [
            [
                'code'    => 'ETAT',
                'libelle' => 'Budget national / États membres CEEAC',
                'type'    => 'etat',
                'pays'    => null,
            ],
            [
                'code'    => 'FP',
                'libelle' => 'Fonds propres CEEAC',
                'type'    => 'fonds_propres',
                'pays'    => null,
            ],
            [
                'code'    => 'BAD',
                'libelle' => 'Banque Africaine de Développement',
                'type'    => 'partenaire_multilateral',
                'pays'    => 'Côte d\'Ivoire',
            ],
            [
                'code'    => 'UE',
                'libelle' => 'Union Européenne — FED',
                'type'    => 'partenaire_bilateral',
                'pays'    => 'Belgique',
            ],
            [
                'code'    => 'PNUD',
                'libelle' => 'Programme des Nations Unies pour le Développement',
                'type'    => 'partenaire_multilateral',
                'pays'    => null,
            ],
            [
                'code'    => 'AFD',
                'libelle' => 'Agence Française de Développement',
                'type'    => 'partenaire_bilateral',
                'pays'    => 'France',
            ],
        ];

        foreach ($sources as $data) {
            SourceFinancement::firstOrCreate(
                ['code' => $data['code']],
                $data + ['actif' => true]
            );
        }

        $this->command->info(count($sources) . ' sources de financement seedées ✓');
    }
}

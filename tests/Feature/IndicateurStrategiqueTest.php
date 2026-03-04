<?php

namespace Tests\Feature;

use App\Models\CadreStrategique;
use App\Models\CibleIndicateur;
use App\Models\IndicateurStrategique;
use App\Models\ObjectifStrategique;
use App\Models\RealisationIndicateur;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class IndicateurStrategiqueTest extends TestCase
{
    use RefreshDatabase;

    protected User $admin;
    protected User $direction;
    protected IndicateurStrategique $indicateur;

    protected function setUp(): void
    {
        parent::setUp();

        Role::firstOrCreate(['name' => 'admin', 'guard_name' => 'web']);
        Role::firstOrCreate(['name' => 'direction', 'guard_name' => 'web']);

        $this->admin = User::factory()->create(['actif' => true]);
        $this->admin->assignRole('admin');

        $this->direction = User::factory()->create(['actif' => true]);
        $this->direction->assignRole('direction');

        $cadre = CadreStrategique::create([
            'code'        => 'PS-IND-2030',
            'libelle'     => 'Plan Indicateurs',
            'annee_debut' => 2025,
            'annee_fin'   => 2030,
            'actif'       => true,
        ]);
        $objectif = ObjectifStrategique::create([
            'cadre_id' => $cadre->id,
            'code'     => 'OS-IND-1',
            'libelle'  => 'Objectif indicateurs',
            'niveau'   => 'effet',
            'actif'    => true,
        ]);
        $this->indicateur = IndicateurStrategique::create([
            'objectif_id'     => $objectif->id,
            'code'            => 'IND-TEST-001',
            'libelle'         => 'Taux de test',
            'unite'           => '%',
            'baseline_valeur' => 50,
            'baseline_annee'  => 2024,
            'frequence'       => 'annuelle',
            'actif'           => true,
        ]);
    }

    public function test_saisie_realisation_sans_cible_donne_rag_null(): void
    {
        $response = $this->actingAs($this->direction)
            ->post(route('app.indicateurs-strategiques.mesures.store', $this->indicateur), [
                'annee'           => 2025,
                'valeur_realisee' => 75,
            ]);

        $response->assertRedirect();
        $response->assertSessionHasNoErrors();

        $this->assertDatabaseHas('realisations_indicateurs', [
            'indicateur_id'   => $this->indicateur->id,
            'annee'           => 2025,
            'valeur_realisee' => 75,
            'rag_statut'      => null, // pas de cible → pas de RAG auto
        ]);
    }

    public function test_rag_calcule_orange_si_entre_70_et_90_pct(): void
    {
        // Cible 2026 = 100%
        CibleIndicateur::create([
            'indicateur_id' => $this->indicateur->id,
            'annee'         => 2026,
            'valeur_cible'  => 100,
        ]);

        $response = $this->actingAs($this->direction)
            ->post(route('app.indicateurs-strategiques.mesures.store', $this->indicateur), [
                'annee'           => 2026,
                'valeur_realisee' => 75, // 75% de 100 → orange
            ]);

        $response->assertRedirect();
        $response->assertSessionHasNoErrors();

        $this->assertDatabaseHas('realisations_indicateurs', [
            'indicateur_id'   => $this->indicateur->id,
            'annee'           => 2026,
            'valeur_realisee' => 75,
            'rag_statut'      => 'orange',
        ]);
    }

    public function test_rag_calcule_vert_si_superieur_ou_egal_90_pct(): void
    {
        CibleIndicateur::create([
            'indicateur_id' => $this->indicateur->id,
            'annee'         => 2027,
            'valeur_cible'  => 100,
        ]);

        $this->actingAs($this->direction)
            ->post(route('app.indicateurs-strategiques.mesures.store', $this->indicateur), [
                'annee'           => 2027,
                'valeur_realisee' => 95, // 95% → vert
            ]);

        $this->assertDatabaseHas('realisations_indicateurs', [
            'annee'      => 2027,
            'rag_statut' => 'vert',
        ]);
    }

    public function test_upload_preuve_stocke_sur_disk_private(): void
    {
        Storage::fake('private');

        $file = UploadedFile::fake()->create('rapport_annuel.pdf', 200, 'application/pdf');

        $response = $this->actingAs($this->direction)
            ->post(route('app.indicateurs-strategiques.mesures.store', $this->indicateur), [
                'annee'           => 2025,
                'valeur_realisee' => 80,
                'preuve'          => $file,
            ]);

        $response->assertRedirect();
        $response->assertSessionHasNoErrors();

        $realisation = RealisationIndicateur::where('indicateur_id', $this->indicateur->id)->first();
        $this->assertNotNull($realisation->preuve_path);
        $this->assertEquals('rapport_annuel.pdf', $realisation->preuve_original_name);

        Storage::disk('private')->assertExists($realisation->preuve_path);
    }
}

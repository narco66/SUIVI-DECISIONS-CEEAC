<?php

namespace Tests\Feature;

use App\Models\CadreStrategique;
use App\Models\Decision;
use App\Models\Instance;
use App\Models\ObjectifStrategique;
use App\Models\TypeActe;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class StrategieTest extends TestCase
{
    use RefreshDatabase;

    protected User $admin;
    protected User $direction;
    protected Instance $instance;
    protected TypeActe $typeActe;

    protected function setUp(): void
    {
        parent::setUp();

        Role::firstOrCreate(['name' => 'admin', 'guard_name' => 'web']);
        Role::firstOrCreate(['name' => 'direction', 'guard_name' => 'web']);

        $this->admin = User::factory()->create(['actif' => true]);
        $this->admin->assignRole('admin');

        $this->direction = User::factory()->create(['actif' => true]);
        $this->direction->assignRole('direction');

        $this->instance = Instance::create(['code' => 'CS', 'libelle' => 'Conseil des Ministres', 'actif' => true]);
        $this->typeActe = TypeActe::create(['code' => 'DEC', 'libelle' => 'Décision', 'actif' => true]);
    }

    public function test_admin_peut_creer_cadre_strategique(): void
    {
        $response = $this->actingAs($this->admin)
            ->post(route('app.admin.cadres-strategiques.store'), [
                'code'        => 'PS-TEST-2030',
                'libelle'     => 'Plan Stratégique Test 2025-2030',
                'annee_debut' => 2025,
                'annee_fin'   => 2030,
                'actif'       => true,
            ]);

        $response->assertRedirect();
        $response->assertSessionHasNoErrors();

        $this->assertDatabaseHas('cadres_strategiques', [
            'code'        => 'PS-TEST-2030',
            'libelle'     => 'Plan Stratégique Test 2025-2030',
            'annee_debut' => 2025,
            'annee_fin'   => 2030,
        ]);
    }

    public function test_admin_peut_creer_objectif_strategique(): void
    {
        $cadre = CadreStrategique::create([
            'code'        => 'PS-OBJ-2030',
            'libelle'     => 'Plan Test',
            'annee_debut' => 2025,
            'annee_fin'   => 2030,
            'actif'       => true,
        ]);

        $response = $this->actingAs($this->admin)
            ->post(route('app.strategie.objectifs.store', $cadre), [
                'code'    => 'OS-TEST-1',
                'libelle' => 'Paix régionale renforcée',
                'niveau'  => 'impact',
                'ordre'   => 1,
            ]);

        $response->assertRedirect();
        $response->assertSessionHasNoErrors();

        $this->assertDatabaseHas('objectifs_strategiques', [
            'cadre_id' => $cadre->id,
            'code'     => 'OS-TEST-1',
            'niveau'   => 'impact',
        ]);
    }

    public function test_decision_peut_etre_liee_a_objectif_strategique(): void
    {
        $cadre = CadreStrategique::create([
            'code' => 'PS-LNK-2030', 'libelle' => 'Plan Lien', 'annee_debut' => 2025, 'annee_fin' => 2030, 'actif' => true,
        ]);
        $objectif = ObjectifStrategique::create([
            'cadre_id' => $cadre->id, 'code' => 'OS-LNK-1', 'libelle' => 'Objectif lien', 'niveau' => 'effet', 'actif' => true,
        ]);

        $decision = Decision::create([
            'titre'            => 'Décision liée',
            'numero_reference' => 'DEC-CS-2026-999',
            'instance_id'      => $this->instance->id,
            'type_acte_id'     => $this->typeActe->id,
            'date_adoption'    => now()->toDateString(),
            'priorite'         => 'normale',
            'statut'           => Decision::STATUT_DRAFT,
            'created_by'       => $this->admin->id,
            'taux_execution'   => 0,
            'confidentiel'     => false,
        ]);

        $decision->objectifsStrategiques()->sync([$objectif->id]);

        $this->assertCount(1, $decision->fresh()->objectifsStrategiques);
        $this->assertEquals($objectif->id, $decision->fresh()->objectifsStrategiques->first()->id);

        $this->assertDatabaseHas('decision_objectif', [
            'decision_id' => $decision->id,
            'objectif_id' => $objectif->id,
        ]);
    }

    public function test_non_admin_ne_peut_pas_creer_cadre_strategique(): void
    {
        $response = $this->actingAs($this->direction)
            ->post(route('app.admin.cadres-strategiques.store'), [
                'code'        => 'PS-UNAUTH',
                'libelle'     => 'Tentative non autorisée',
                'annee_debut' => 2025,
                'annee_fin'   => 2030,
            ]);

        $response->assertStatus(403);
        $this->assertDatabaseMissing('cadres_strategiques', ['code' => 'PS-UNAUTH']);
    }
}

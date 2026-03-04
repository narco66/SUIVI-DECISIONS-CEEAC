<?php

namespace Tests\Feature;

use App\Models\Decision;
use App\Models\Departement;
use App\Models\Direction;
use App\Models\Instance;
use App\Models\TypeActe;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class DecisionScopeTest extends TestCase
{
    use RefreshDatabase;

    protected User $commissaire;
    protected Instance $instance;
    protected TypeActe $typeActe;
    protected Departement $dept1;
    protected Departement $dept2;
    protected Direction $dir1;
    protected Direction $dir2;

    protected function setUp(): void
    {
        parent::setUp();

        Role::firstOrCreate(['name' => 'commissaire', 'guard_name' => 'web']);

        $this->commissaire = User::factory()->create(['actif' => true]);
        $this->commissaire->assignRole('commissaire');

        $this->instance = Instance::create(['code' => 'CS', 'libelle' => 'Conseil des Ministres', 'actif' => true]);
        $this->typeActe = TypeActe::create(['code' => 'DEC', 'libelle' => 'Décision', 'actif' => true]);

        $this->dept1 = Departement::create(['code' => 'DEPT-A', 'libelle' => 'Département A', 'type' => 'COMMISSARIAT']);
        $this->dept2 = Departement::create(['code' => 'DEPT-B', 'libelle' => 'Département B', 'type' => 'SG']);

        $this->dir1 = Direction::create(['code' => 'DIR1', 'libelle' => 'Direction 1', 'type' => 'technique', 'departement_id' => $this->dept1->id, 'actif' => true]);
        $this->dir2 = Direction::create(['code' => 'DIR2', 'libelle' => 'Direction 2', 'type' => 'appui_soutien', 'departement_id' => $this->dept2->id, 'actif' => true]);
    }

    private function createDecision(array $overrides = []): Decision
    {
        return Decision::create(array_merge([
            'titre'            => 'Décision test multi-dept',
            'numero_reference' => 'DEC-CS-2026-001',
            'instance_id'      => $this->instance->id,
            'type_acte_id'     => $this->typeActe->id,
            'date_adoption'    => now()->toDateString(),
            'priorite'         => 'normale',
            'statut'           => Decision::STATUT_DRAFT,
            'created_by'       => $this->commissaire->id,
            'taux_execution'   => 0,
            'confidentiel'     => false,
        ], $overrides));
    }

    public function test_decision_peut_avoir_plusieurs_departements(): void
    {
        $decision = $this->createDecision();
        $decision->departements()->sync([$this->dept1->id, $this->dept2->id]);

        $decision->refresh()->load('departements');

        $this->assertCount(2, $decision->departements);
        $this->assertTrue($decision->departements->pluck('id')->contains($this->dept1->id));
        $this->assertTrue($decision->departements->pluck('id')->contains($this->dept2->id));
    }

    public function test_decision_peut_avoir_directions_de_differents_departements(): void
    {
        $decision = $this->createDecision();
        $decision->departements()->sync([$this->dept1->id, $this->dept2->id]);
        $decision->directions()->sync([
            $this->dir1->id => ['departement_id' => $this->dept1->id],
            $this->dir2->id => ['departement_id' => $this->dept2->id],
        ]);

        $decision->refresh()->load('directions');

        $this->assertCount(2, $decision->directions);
        $this->assertEquals($this->dept1->id, $decision->directions->find($this->dir1->id)->pivot->departement_id);
        $this->assertEquals($this->dept2->id, $decision->directions->find($this->dir2->id)->pivot->departement_id);
    }

    public function test_creation_decision_via_form_avec_departements(): void
    {
        $response = $this->actingAs($this->commissaire)->post(route('app.decisions.store'), [
            'titre'           => 'Décision multi-dept via form',
            'instance_id'     => $this->instance->id,
            'type_acte_id'    => $this->typeActe->id,
            'date_adoption'   => now()->format('Y-m-d'),
            'priorite'        => 'normale',
            'departement_ids' => [$this->dept1->id, $this->dept2->id],
            'directions'      => [$this->dir1->id],
            'direction_dept_map' => [$this->dir1->id => $this->dept1->id],
        ]);

        $response->assertRedirect();
        $response->assertSessionHasNoErrors();

        $decision = Decision::latest()->first();
        $this->assertCount(2, $decision->departements);
        $this->assertCount(1, $decision->directions);
    }

    public function test_departement_ids_invalides_sont_rejetes(): void
    {
        $response = $this->actingAs($this->commissaire)->post(route('app.decisions.store'), [
            'titre'           => 'Décision test',
            'instance_id'     => $this->instance->id,
            'type_acte_id'    => $this->typeActe->id,
            'date_adoption'   => now()->format('Y-m-d'),
            'priorite'        => 'normale',
            'departement_ids' => [99999], // ID inexistant
        ]);

        $response->assertSessionHasErrors(['departement_ids.0']);
    }

    public function test_suppression_departement_cascade_decision_departement(): void
    {
        $decision = $this->createDecision();
        $decision->departements()->sync([$this->dept1->id]);

        $this->assertDatabaseHas('decision_departement', [
            'decision_id'    => $decision->id,
            'departement_id' => $this->dept1->id,
        ]);

        $this->dept1->delete();

        // Soft delete ne doit pas toucher le pivot (hard delete seulement)
        // Le pivot existe toujours (soft delete ne cascade pas)
        $this->assertDatabaseHas('decision_departement', [
            'decision_id'    => $decision->id,
            'departement_id' => $this->dept1->id,
        ]);
    }
}

<?php

namespace Tests\Feature;

use App\Models\Departement;
use App\Models\Direction;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class DirectionDepartementIntegrityTest extends TestCase
{
    use RefreshDatabase;

    protected User $admin;

    protected function setUp(): void
    {
        parent::setUp();

        Role::firstOrCreate(['name' => 'admin', 'guard_name' => 'web']);
        $this->admin = User::factory()->create(['actif' => true]);
        $this->admin->assignRole('admin');
    }

    public function test_admin_peut_creer_departement(): void
    {
        $response = $this->actingAs($this->admin)->post(route('app.admin.departements.store'), [
            'code'    => 'DEPT-CS',
            'libelle' => 'Commissariat à la Paix',
            'type'    => 'COMMISSARIAT',
        ]);

        $response->assertRedirect();
        $response->assertSessionHasNoErrors();

        $this->assertDatabaseHas('departements', [
            'code'    => 'DEPT-CS',
            'libelle' => 'Commissariat à la Paix',
            'type'    => 'COMMISSARIAT',
            'actif'   => true,
        ]);
    }

    public function test_code_departement_doit_etre_unique(): void
    {
        Departement::create(['code' => 'DEPT-CS', 'libelle' => 'Commissariat A', 'type' => 'COMMISSARIAT']);

        $response = $this->actingAs($this->admin)->post(route('app.admin.departements.store'), [
            'code'    => 'DEPT-CS',
            'libelle' => 'Commissariat B',
            'type'    => 'COMMISSARIAT',
        ]);

        $response->assertSessionHasErrors(['code']);
    }

    public function test_direction_peut_etre_liee_a_un_departement(): void
    {
        $dept = Departement::create([
            'code'    => 'DEPT-CS',
            'libelle' => 'Commissariat à la Paix',
            'type'    => 'COMMISSARIAT',
        ]);

        $dir = Direction::create([
            'code'           => 'DSSI',
            'libelle'        => 'Direction des Systèmes SI',
            'type'           => 'technique',
            'departement_id' => $dept->id,
            'actif'          => true,
        ]);

        $this->assertEquals($dept->id, $dir->departement_id);
        $this->assertEquals('DEPT-CS', $dir->departement->code);
    }

    public function test_api_directions_par_departement(): void
    {
        $dept = Departement::create([
            'code'    => 'DEPT-SG',
            'libelle' => 'Secrétariat Général',
            'type'    => 'SG',
        ]);

        Direction::create(['code' => 'DSI', 'libelle' => 'Direction SI', 'type' => 'technique', 'departement_id' => $dept->id, 'actif' => true]);
        Direction::create(['code' => 'DRH', 'libelle' => 'Direction RH', 'type' => 'appui_soutien', 'departement_id' => $dept->id, 'actif' => true]);
        Direction::create(['code' => 'DXX', 'libelle' => 'Autre Direction', 'type' => 'technique', 'actif' => true]); // sans département

        $response = $this->actingAs($this->admin)
            ->getJson(route('app.api.departements.directions', $dept));

        $response->assertOk();
        $response->assertJsonCount(2);
        $response->assertJsonFragment(['code' => 'DSI']);
        $response->assertJsonFragment(['code' => 'DRH']);
    }

    public function test_archiver_departement_soft_delete(): void
    {
        $dept = Departement::create([
            'code'    => 'DEPT-ARK',
            'libelle' => 'À archiver',
            'type'    => 'COMMISSARIAT',
        ]);

        $this->actingAs($this->admin)->delete(route('app.admin.departements.destroy', $dept));

        $this->assertSoftDeleted('departements', ['id' => $dept->id]);
    }
}

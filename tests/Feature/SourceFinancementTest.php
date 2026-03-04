<?php

namespace Tests\Feature;

use App\Models\SourceFinancement;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class SourceFinancementTest extends TestCase
{
    use RefreshDatabase;

    protected User $admin;
    protected User $direction;

    protected function setUp(): void
    {
        parent::setUp();

        Role::firstOrCreate(['name' => 'admin', 'guard_name' => 'web']);
        Role::firstOrCreate(['name' => 'direction', 'guard_name' => 'web']);

        $this->admin = User::factory()->create(['actif' => true]);
        $this->admin->assignRole('admin');

        $this->direction = User::factory()->create(['actif' => true]);
        $this->direction->assignRole('direction');
    }

    public function test_admin_peut_creer_source_financement(): void
    {
        $response = $this->actingAs($this->admin)
            ->post(route('app.admin.sources-financement.store'), [
                'code'    => 'BAD-TEST',
                'libelle' => 'Banque Africaine de Développement',
                'type'    => 'partenaire_multilateral',
                'pays'    => 'Côte d\'Ivoire',
                'actif'   => true,
            ]);

        $response->assertRedirect();
        $response->assertSessionHasNoErrors();

        $this->assertDatabaseHas('sources_financement', [
            'code'    => 'BAD-TEST',
            'libelle' => 'Banque Africaine de Développement',
            'type'    => 'partenaire_multilateral',
        ]);
    }

    public function test_code_source_financement_doit_etre_unique(): void
    {
        SourceFinancement::create([
            'code'    => 'DUP-CODE',
            'libelle' => 'Source originale',
            'type'    => 'etat',
            'actif'   => true,
        ]);

        $response = $this->actingAs($this->admin)
            ->post(route('app.admin.sources-financement.store'), [
                'code'    => 'DUP-CODE',
                'libelle' => 'Source dupliquée',
                'type'    => 'fonds_propres',
            ]);

        $response->assertSessionHasErrors(['code']);
    }

    public function test_type_invalide_est_rejete(): void
    {
        $response = $this->actingAs($this->admin)
            ->post(route('app.admin.sources-financement.store'), [
                'code'    => 'INVALID',
                'libelle' => 'Source invalide',
                'type'    => 'type_inexistant',
            ]);

        $response->assertSessionHasErrors(['type']);
    }

    public function test_admin_peut_archiver_source(): void
    {
        $source = SourceFinancement::create([
            'code'    => 'ARK-SRC',
            'libelle' => 'Source à archiver',
            'type'    => 'etat',
            'actif'   => true,
        ]);

        $this->actingAs($this->admin)
            ->delete(route('app.admin.sources-financement.destroy', $source));

        $this->assertSoftDeleted('sources_financement', ['id' => $source->id]);
    }
}

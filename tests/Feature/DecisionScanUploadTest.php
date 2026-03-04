<?php

namespace Tests\Feature;

use App\Models\Decision;
use App\Models\Instance;
use App\Models\TypeActe;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class DecisionScanUploadTest extends TestCase
{
    use RefreshDatabase;

    protected User $commissaire;
    protected User $direction;
    protected Instance $instance;
    protected TypeActe $typeActe;

    protected function setUp(): void
    {
        parent::setUp();

        // Créer les rôles Spatie si non existants
        Role::firstOrCreate(['name' => 'commissaire', 'guard_name' => 'web']);
        Role::firstOrCreate(['name' => 'direction', 'guard_name' => 'web']);
        Role::firstOrCreate(['name' => 'admin', 'guard_name' => 'web']);

        $this->commissaire = User::factory()->create(['actif' => true]);
        $this->commissaire->assignRole('commissaire');

        $this->direction = User::factory()->create(['actif' => true]);
        $this->direction->assignRole('direction');

        $this->instance = Instance::create([
            'code'    => 'CS',
            'libelle' => 'Conseil des Ministres',
            'actif'   => true,
        ]);

        $this->typeActe = TypeActe::create([
            'code'    => 'DEC',
            'libelle' => 'Décision',
            'actif'   => true,
        ]);

        Storage::fake('private');
    }

    public function test_commissaire_peut_uploader_scan_a_la_creation(): void
    {
        $file = UploadedFile::fake()->create('decision_signee.pdf', 500, 'application/pdf');

        $response = $this->actingAs($this->commissaire)->post(route('app.decisions.store'), [
            'titre'        => 'Décision test scan',
            'instance_id'  => $this->instance->id,
            'type_acte_id' => $this->typeActe->id,
            'date_adoption'=> now()->format('Y-m-d'),
            'priorite'     => 'normale',
            'scan'         => $file,
        ]);

        $response->assertRedirect();
        $response->assertSessionHasNoErrors();

        $decision = Decision::latest()->first();
        $this->assertNotNull($decision->scan_path);
        $this->assertEquals('decision_signee.pdf', $decision->scan_original_name);
        $this->assertEquals($this->commissaire->id, $decision->scan_uploaded_by);

        Storage::disk('private')->assertExists($decision->scan_path);
    }

    public function test_scan_stocke_hors_webroot(): void
    {
        $file = UploadedFile::fake()->create('scan_test.pdf', 200, 'application/pdf');

        $this->actingAs($this->commissaire)->post(route('app.decisions.store'), [
            'titre'        => 'Test hors webroot',
            'instance_id'  => $this->instance->id,
            'type_acte_id' => $this->typeActe->id,
            'date_adoption'=> now()->format('Y-m-d'),
            'priorite'     => 'normale',
            'scan'         => $file,
        ]);

        $decision = Decision::latest()->first();
        $this->assertStringStartsWith('scans/decisions/', $decision->scan_path);

        // Vérifier que le fichier N'est PAS dans le répertoire public
        $this->assertStringNotContainsString('public', $decision->scan_path);
    }

    public function test_scan_invalide_est_rejete(): void
    {
        // Fichier d'une extension non autorisée
        $file = UploadedFile::fake()->create('script.exe', 100, 'application/octet-stream');

        $response = $this->actingAs($this->commissaire)->post(route('app.decisions.store'), [
            'titre'        => 'Test validation scan',
            'instance_id'  => $this->instance->id,
            'type_acte_id' => $this->typeActe->id,
            'date_adoption'=> now()->format('Y-m-d'),
            'priorite'     => 'normale',
            'scan'         => $file,
        ]);

        $response->assertSessionHasErrors(['scan']);
    }

    public function test_creation_sans_scan_fonctionne(): void
    {
        $response = $this->actingAs($this->commissaire)->post(route('app.decisions.store'), [
            'titre'        => 'Décision sans scan',
            'instance_id'  => $this->instance->id,
            'type_acte_id' => $this->typeActe->id,
            'date_adoption'=> now()->format('Y-m-d'),
            'priorite'     => 'normale',
        ]);

        $response->assertRedirect();
        $response->assertSessionHasNoErrors();

        $decision = Decision::latest()->first();
        $this->assertNull($decision->scan_path);
        $this->assertFalse($decision->has_scan);
    }

    public function test_role_direction_ne_peut_pas_telecharger_si_pas_scan(): void
    {
        $decision = Decision::create([
            'titre'            => 'Décision publiée sans scan',
            'numero_reference' => 'DEC-CS-2026-001',
            'instance_id'      => $this->instance->id,
            'type_acte_id'     => $this->typeActe->id,
            'date_adoption'    => now()->toDateString(),
            'priorite'         => 'normale',
            'statut'           => Decision::STATUT_PUBLIE,
            'created_by'       => $this->commissaire->id,
            'taux_execution'   => 0,
            'confidentiel'     => false,
        ]);

        $response = $this->actingAs($this->direction)
            ->get(route('app.decisions.scan.download', $decision));

        // La policy viewScan vérifie has_scan en premier → 403 (accès refusé car pas de scan)
        $response->assertStatus(403);
    }
}

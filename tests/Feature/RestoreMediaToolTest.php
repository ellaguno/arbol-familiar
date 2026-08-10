<?php

namespace Tests\Feature;

use App\Models\Media;
use App\Models\Person;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\File;
use Tests\TestCase;

class RestoreMediaToolTest extends TestCase
{
    use RefreshDatabase;

    private string $sourceDir;
    private array $cleanup = [];

    protected function setUp(): void
    {
        parent::setUp();
        $this->sourceDir = storage_path('app/restore-media');
    }

    protected function tearDown(): void
    {
        File::deleteDirectory($this->sourceDir);
        foreach ($this->cleanup as $path) {
            @unlink($path);
        }
        parent::tearDown();
    }

    public function test_restores_missing_media_files_by_original_name(): void
    {
        $admin = User::factory()->create();
        $admin->setAdmin(true);

        $person = Person::factory()->create(['created_by' => $admin->id]);

        // Media cuyo archivo fisico NO existe
        $media = Media::create([
            'mediable_type' => Person::class,
            'mediable_id' => $person->id,
            'type' => 'image',
            'title' => 'Foto abuela',
            'file_path' => 'media/images/tmp_restore_hash123.jpg',
            'file_name' => 'Abuela_1950.JPG',
            'created_by' => $admin->id,
        ]);

        // Carpeta de restauracion con el archivo original (en subcarpeta y
        // con distinta capitalizacion, como saldria de un gedzip)
        File::ensureDirectoryExists($this->sourceDir . '/media');
        File::put($this->sourceDir . '/media/abuela_1950.jpg', 'jpegdata');

        $dest = storage_path('app/public/' . $media->file_path);
        $this->cleanup[] = $dest;
        $this->assertFileDoesNotExist($dest);

        $this->actingAs($admin)
            ->post(route('admin.tools.restore-media.apply'))
            ->assertRedirect()
            ->assertSessionHas('success');

        $this->assertFileExists($dest);
        $this->assertSame('jpegdata', file_get_contents($dest));
    }

    public function test_reports_unmatched_and_requires_admin(): void
    {
        $admin = User::factory()->create();
        $admin->setAdmin(true);
        $regular = User::factory()->create();

        Media::create([
            'type' => 'image',
            'title' => 'Sin fuente',
            'file_path' => 'media/images/tmp_restore_nofile.jpg',
            'file_name' => 'no_esta_en_carpeta.jpg',
            'created_by' => $admin->id,
        ]);

        File::ensureDirectoryExists($this->sourceDir);
        File::put($this->sourceDir . '/otro.jpg', 'x');

        // Usuario normal no puede (el middleware admin redirige fuera)
        $response = $this->actingAs($regular)
            ->get(route('admin.tools.restore-media'));
        $this->assertNotEquals(200, $response->getStatusCode());

        // Admin ve el reporte de no encontrados
        $this->actingAs($admin)
            ->post(route('admin.tools.restore-media.apply'))
            ->assertRedirect()
            ->assertSessionHas('restore_not_found');

        $this->assertContains('no_esta_en_carpeta.jpg', session('restore_not_found'));
    }
}

<?php

namespace Tests\Feature;

use Database\Seeders\OfficialDataSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ContentHygieneV0Test extends TestCase
{
    use RefreshDatabase;

    public function test_public_views_seeder_and_rendered_routes_have_no_forbidden_ac_c9_strings(): void
    {
        $this->seed(OfficialDataSeeder::class);

        $forbidden = ['PDF', '.blade.php', 'DIV-0', 'Penanggung jawab PDF'];

        $seederText = (string) file_get_contents(database_path('seeders/OfficialDataSeeder.php'));
        foreach ($forbidden as $token) {
            $this->assertStringNotContainsString($token, $seederText, "OfficialDataSeeder contains forbidden AC-C9 token: {$token}");
        }

        $publicViewRoots = [
            resource_path('views/layouts/app.blade.php'),
            resource_path('views/components'),
            resource_path('views/partials'),
            resource_path('views/pages'),
            resource_path('views/errors'),
        ];

        foreach ($publicViewRoots as $path) {
            $files = is_dir($path)
                ? new \RecursiveIteratorIterator(new \RecursiveDirectoryIterator($path))
                : [new \SplFileInfo($path)];

            foreach ($files as $file) {
                if (! $file->isFile() || ! str_ends_with($file->getFilename(), '.blade.php')) {
                    continue;
                }
                $content = (string) file_get_contents($file->getPathname());
                foreach ($forbidden as $token) {
                    $this->assertStringNotContainsString($token, $content, "{$file->getPathname()} contains forbidden AC-C9 token: {$token}");
                }
            }
        }

        foreach (['/', '/about', '/struktur', '/divisi', '/proker', '/kegiatan', '/pengumuman', '/kontak', '/pemilu'] as $uri) {
            $html = (string) $this->get($uri)->assertOk()->getContent();
            foreach ($forbidden as $token) {
                $this->assertStringNotContainsString($token, $html, "Rendered {$uri} exposes forbidden AC-C9 token: {$token}");
            }
        }

        $notFoundHtml = (string) $this->get('/halaman-tidak-ditemukan-404')->assertStatus(404)->getContent();
        foreach ($forbidden as $token) {
            $this->assertStringNotContainsString($token, $notFoundHtml);
        }

        $view500 = view('errors.500')->render();
        foreach ($forbidden as $token) {
            $this->assertStringNotContainsString($token, $view500);
        }
    }

    public function test_tracked_documentation_uses_relative_links_without_file_uri_scheme(): void
    {
        $docs = [
            base_path('README.md'),
            base_path('docs/DEPLOYMENT.md'),
            base_path('docs/HANDOVER.md'),
            base_path('docs/redesign/CHANGELOG.md'),
        ];

        foreach (glob(base_path('docs/redesign/reports/*.md')) ?: [] as $report) {
            $docs[] = $report;
        }

        foreach ($docs as $doc) {
            $content = (string) file_get_contents($doc);
            $this->assertStringNotContainsString('file:///', $content, "{$doc} still contains a file:/// URI.");
        }
    }
}

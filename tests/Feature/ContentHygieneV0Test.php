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

    public function test_all_tracked_markdown_relative_links_resolve_to_existing_files(): void
    {
        $docs = [];
        $readme = base_path('README.md');
        if (is_file($readme)) {
            $docs[] = $readme;
        }

        $ignoredSegments = [
            DIRECTORY_SEPARATOR.'source'.DIRECTORY_SEPARATOR,
            DIRECTORY_SEPARATOR.'reference'.DIRECTORY_SEPARATOR,
            DIRECTORY_SEPARATOR.'raw'.DIRECTORY_SEPARATOR,
            DIRECTORY_SEPARATOR.'review-sheets'.DIRECTORY_SEPARATOR,
        ];

        $iterator = new \RecursiveIteratorIterator(
            new \RecursiveDirectoryIterator(base_path('docs'), \FilesystemIterator::SKIP_DOTS)
        );

        foreach ($iterator as $file) {
            if (! $file->isFile() || strtolower($file->getExtension()) !== 'md') {
                continue;
            }
            $pathname = $file->getPathname();
            $skip = false;
            foreach ($ignoredSegments as $seg) {
                if (str_contains($pathname, $seg)) {
                    $skip = true;
                    break;
                }
            }
            if (! $skip) {
                $docs[] = $pathname;
            }
        }

        $this->assertNotEmpty($docs);

        $broken = [];
        foreach ($docs as $doc) {
            $raw = (string) file_get_contents($doc);
            $stripped = (string) preg_replace('/```.*?```/s', '', $raw);
            $stripped = (string) preg_replace('/`[^`]*`/', '', $stripped);

            if (preg_match_all('/\[[^\]]+\]\(([^)]+)\)/', $stripped, $matches)) {
                foreach ($matches[1] as $target) {
                    $target = trim($target);
                    if ($target === '' || preg_match('/^(https?:|mailto:|tel:|javascript:|#|<)/i', $target)) {
                        continue;
                    }
                    $relPath = explode('#', $target, 2)[0];
                    if ($relPath === '') {
                        continue;
                    }
                    $resolved = dirname($doc).DIRECTORY_SEPARATOR.$relPath;
                    if (! file_exists($resolved)) {
                        if ($this->isPrunableEvidenceTarget($resolved)) {
                            continue;
                        }

                        $broken[] = "{$doc} -> {$target}";
                    }
                }
            }
        }

        $this->assertSame([], $broken, 'Broken relative Markdown links found: '.implode(', ', $broken));
    }

    private function isPrunableEvidenceTarget(string $path): bool
    {
        $normalized = $this->normalizePath($path);
        $evidenceDir = $this->normalizePath(base_path('docs/redesign/evidence'));

        if ($normalized === $evidenceDir.'/MANIFEST.md') {
            return false;
        }

        return $normalized === $evidenceDir || str_starts_with($normalized, $evidenceDir.'/');
    }

    private function normalizePath(string $path): string
    {
        $path = str_replace('\\', '/', $path);
        $prefix = '';
        if (preg_match('/^[A-Za-z]:/', $path, $matches) === 1) {
            $prefix = strtolower($matches[0]);
            $path = substr($path, 2);
        }

        $leadingSlash = str_starts_with($path, '/') ? '/' : '';
        $segments = [];
        foreach (explode('/', $path) as $segment) {
            if ($segment === '' || $segment === '.') {
                continue;
            }
            if ($segment === '..') {
                array_pop($segments);
            } else {
                $segments[] = $segment;
            }
        }

        return $prefix.$leadingSlash.implode('/', $segments);
    }
}

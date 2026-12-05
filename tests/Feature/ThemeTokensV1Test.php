<?php

namespace Tests\Feature;

use App\Models\Election;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Blade;
use RecursiveDirectoryIterator;
use RecursiveIteratorIterator;
use Tests\TestCase;

class ThemeTokensV1Test extends TestCase
{
    use RefreshDatabase;

    private const HEX_WHITELIST = [
        '#0F0F10',
        '#1C1C1C',
        '#262628',
        '#333336',
        '#FFFFFF',
        '#F6F6F7',
        '#ECECEE',
        '#B4B4BA',
        '#5A5A60',
        '#EC50AA',
        '#E82C98',
        '#D41783',
        '#B5126C',
    ];

    private const OFFICIAL_LOGO_SHA256 = [
        'image/hima.png' => '6510CB6FB113BA6EBE0FCE2BAF4E33C11D99A7E60A9C6EFAA78626C566D5B1CF',
        'image/itats-biru.png' => '59E3DF1A93EA558F4E025348D15AC0C814426DD94BD32BA87468F5CF83BF5178',
        'image/logo-asakusa.webp' => '626EB134717FD5A7A2091644A7B0969030CF9A8A08B527E3F4643DDE69A2D07E',
        'image/Logo-Icon-Kabinet-Asakusa-Potrait.jpg' => 'DCC7CE4A12C3D4286AE5DD78EBF93B0781638F47F9DFB6E43075C2F767F6623B',
        'image/icon-hmif.jpg' => 'B72F6EFDBE102CEE939E899140A4B51AEC4BD98F3E9A6EF06827BEF5903153CB',
        'image/icon-hmif-96w.webp' => 'C6CDE6238F73A9534F8047EB9FC40B3831C3CAA1ACE68F20AFB6DE718001B141',
        'image/favicon.png' => 'D5AA6F3B7A9577D602D396854C4AAD1DE1A5DB1FA26EDFA23C810EEF1D609851',
    ];

    public function test_tokens_css_contains_only_whitelisted_hex_colors(): void
    {
        $raw = (string) file_get_contents(resource_path('css/tokens.css'));
        $withoutComments = preg_replace('/\/\*.*?\*\//s', '', $raw) ?? $raw;

        preg_match_all('/#([0-9a-fA-F]{3,8})\b/', $withoutComments, $matches);
        $found = array_values(array_unique(array_map(
            fn (string $hex) => '#'.strtoupper($hex),
            $matches[1]
        )));

        $disallowed = array_values(array_diff($found, self::HEX_WHITELIST));
        $this->assertSame([], $disallowed, 'Unexpected non-whitelist hex found in tokens.css: '.implode(', ', $disallowed));

        $missing = array_values(array_diff(self::HEX_WHITELIST, $found));
        $this->assertSame([], $missing, 'Missing DESIGN_V2 primitive hex in tokens.css: '.implode(', ', $missing));

        $appCss = (string) file_get_contents(resource_path('css/app.css'));
        foreach (['--success', '--danger', '--warning-surface', '--color-success', '--color-danger'] as $bannedToken) {
            $this->assertStringNotContainsString($bannedToken, $withoutComments);
            $this->assertStringNotContainsString($bannedToken, $appCss);
        }
    }

    public function test_resources_and_svgs_contain_no_non_whitelist_colors_or_status_utilities(): void
    {
        $allowedRgb = [
            '28,28,28',
            '255,255,255',
            '15,15,16',
            '0,0,0',
        ];

        $forbiddenSubstrings = [
            'bg-success',
            'text-success',
            'border-success',
            'bg-danger',
            'text-danger',
            'border-danger',
            'warning-surface',
            'bg-red-',
            'text-red-',
            'border-red-',
            'bg-green-',
            'text-green-',
            'bg-emerald-',
            'text-emerald-',
            'bg-blue-',
            'text-blue-',
            'bg-amber-',
            'text-amber-',
            'bg-orange-',
            'text-orange-',
            'bg-purple-',
            'text-purple-',
        ];

        $scanDirs = [resource_path(), public_path()];
        $textExtensions = ['css', 'js', 'php', 'svg', 'html'];

        foreach ($scanDirs as $dir) {
            $iterator = new RecursiveIteratorIterator(new RecursiveDirectoryIterator($dir));
            foreach ($iterator as $file) {
                if (! $file->isFile()) {
                    continue;
                }

                $path = str_replace('\\', '/', $file->getPathname());
                if (str_contains($path, '/public/build/')) {
                    continue;
                }

                $ext = strtolower($file->getExtension());
                if (! in_array($ext, $textExtensions, true) || basename($path) === 'index.php') {
                    continue;
                }

                $content = (string) file_get_contents($file->getPathname());
                $stripped = preg_replace('/\/\*.*?\*\//s', '', $content) ?? $content;

                preg_match_all('/#([0-9a-fA-F]{3,8})\b/', $stripped, $hexMatches);
                foreach ($hexMatches[1] as $hexBody) {
                    if ($ext === 'blade.php' || str_ends_with($path, '.blade.php')) {
                        // Blade entity or route fragment check isn't needed unless 3/6/8 hex literal in style/CSS
                    }
                    $normalized = '#'.strtoupper($hexBody);
                    if (strlen($hexBody) === 3 && strtoupper($hexBody) === 'FFF') {
                        $normalized = '#FFFFFF';
                    }
                    $this->assertContains(
                        $normalized,
                        self::HEX_WHITELIST,
                        "Non-whitelist hex {$normalized} found in {$path}"
                    );
                }

                preg_match_all('/rgba?\(\s*([0-9]+\s*,\s*[0-9]+\s*,\s*[0-9]+)/i', $stripped, $rgbMatches);
                foreach ($rgbMatches[1] as $triplet) {
                    $compact = preg_replace('/\s+/', '', $triplet) ?? $triplet;
                    $this->assertContains(
                        $compact,
                        $allowedRgb,
                        "Non-whitelist rgb({$compact}) found in {$path}"
                    );
                }

                $this->assertDoesNotMatchRegularExpression('/hsla?\(/i', $stripped, "Disallowed hsl() color found in {$path}");

                foreach ($forbiddenSubstrings as $token) {
                    $this->assertStringNotContainsString($token, $stripped, "Forbidden palette class '{$token}' found in {$path}");
                }
            }
        }
    }

    public function test_official_logo_files_remain_byte_identical(): void
    {
        foreach (self::OFFICIAL_LOGO_SHA256 as $relPath => $expectedHash) {
            $fullPath = public_path($relPath);
            $this->assertFileExists($fullPath);
            $actual = strtoupper((string) hash_file('sha256', $fullPath));
            $this->assertSame($expectedHash, $actual, "Official logo mutated: {$relPath}");
        }
    }

    public function test_email_error_pages_and_badges_render_design_v2_palette_and_shapes(): void
    {
        $election = new Election([
            'title' => 'Pemilu Raya HMIF ITATS 2026',
            'slug' => 'pemilu-2026',
            'status' => Election::STATUS_OPEN,
        ]);

        $emailHtml = view('emails.vote-token', [
            'election' => $election,
            'voterName' => 'Mahasiswa Uji',
            'ballotUrl' => 'https://portal.hmif-itats.site/pemilu/surat-suara/token-uji',
            'expiresAtFormatted' => '31 Des 2026, 23:59',
        ])->render();

        $this->assertStringContainsString('#D41783', $emailHtml);
        $this->assertStringContainsString('#1C1C1C', $emailHtml);
        $this->assertStringContainsString('#F6F6F7', $emailHtml);
        $this->assertStringNotContainsString('#D4A340', $emailHtml);
        $this->assertStringNotContainsString('#0F1C38', $emailHtml);
        $this->assertStringNotContainsString('#0369A1', $emailHtml);

        $view500 = view('errors.500')->render();
        $this->assertStringContainsString('text-link', $view500);
        $this->assertStringNotContainsString('text-danger', $view500);
        $this->assertStringNotContainsString('.blade.php', $view500);

        $completedBadge = Blade::render('<x-status-badge status="completed" />');
        $this->assertStringContainsString('bg-band', $completedBadge);
        $this->assertStringContainsString('<svg', $completedBadge);

        $inProgressBadge = Blade::render('<x-status-badge status="in_progress" />');
        $this->assertStringContainsString('border-primary', $inProgressBadge);
        $this->assertStringContainsString('rounded-full bg-current', $inProgressBadge);

        $plannedBadge = Blade::render('<x-status-badge status="planned" />');
        $this->assertStringContainsString('border-accent', $plannedBadge);
        $this->assertStringContainsString('Direncanakan', $plannedBadge);

        $kontakError = $this->from(route('kontak'))
            ->followingRedirects()
            ->post(route('kontak.store'), []);

        $kontakError->assertOk();
        $kontakError->assertSee('Periksa isian:');
        $kontakError->assertSee('border-2 border-primary');
    }
}

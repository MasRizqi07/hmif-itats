<?php

namespace Tests\Feature;

use App\Models\Activity;
use App\Models\ActivityLog;
use App\Models\Announcement;
use App\Models\BoardMember;
use App\Models\Division;
use App\Models\Period;
use App\Models\User;
use Database\Seeders\OfficialDataSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class OperationalReadinessV8Test extends TestCase
{
    use RefreshDatabase;

    private Period $period;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(OfficialDataSeeder::class);
        $this->period = Period::current();
    }

    private function makeWebpUpload(string $filename = 'flyer.webp', int $width = 480, int $height = 600): UploadedFile
    {
        $tmpPath = tempnam(sys_get_temp_dir(), 'hmif_webp_');
        $img = imagecreatetruecolor($width, $height);
        $pink = imagecolorallocate($img, 212, 23, 131);
        imagefill($img, 0, 0, $pink);
        imagewebp($img, $tmpPath, 80);
        imagedestroy($img);

        return new UploadedFile($tmpPath, $filename, 'image/webp', null, true);
    }

    public function test_ac_a1_kominfo_and_super_admin_can_upload_replace_remove_and_render_announcement_flyer(): void
    {
        Storage::fake('public');

        $kominfo = User::factory()->create(['role' => User::ROLE_KOMINFO, 'is_active' => true]);
        $superAdmin = User::factory()->create(['role' => User::ROLE_SUPER_ADMIN, 'is_active' => true]);
        $panitia = User::factory()->create(['role' => User::ROLE_PANITIA_PEMILU, 'is_active' => true]);

        // Privacy note present on index form
        $this->actingAs($kominfo)
            ->get(route('admin.pengumuman.index'))
            ->assertOk()
            ->assertSee('Pastikan tidak ada nomor telepon pribadi, rekening, QR pribadi, atau NPM yang terbaca di gambar.');

        // panitia_pemilu cannot post announcements
        $this->actingAs($panitia)
            ->post(route('admin.pengumuman.store'), [
                'title' => 'Ditolak Panitia',
                'category' => 'Umum',
                'excerpt' => 'Ringkasan ditolak.',
                'content' => 'Isi pengumuman ditolak.',
                'flyer' => UploadedFile::fake()->image('flyer.jpg', 480, 600),
            ])
            ->assertForbidden();

        // admin_kominfo uploads JPG flyer
        $this->actingAs($kominfo)
            ->post(route('admin.pengumuman.store'), [
                'period_id' => $this->period->id,
                'title' => '[CONTOH] Pengumuman Berflyer V8',
                'category' => 'Rekrutmen',
                'excerpt' => 'Ringkasan pengumuman contoh dengan flyer unggahan.',
                'content' => 'Konten lengkap pengumuman contoh untuk verifikasi AC-A1.',
                'flyer' => UploadedFile::fake()->image('flyer-v8.jpg', 800, 1000),
                'is_pinned' => '1',
                'is_published' => '1',
            ])
            ->assertRedirect(route('admin.pengumuman.index'));

        $announcement = Announcement::query()->where('title', '[CONTOH] Pengumuman Berflyer V8')->firstOrFail();
        $firstPath = $announcement->attachment_path;
        $this->assertNotNull($firstPath);
        $this->assertStringStartsWith('announcements/', $firstPath);
        Storage::disk('public')->assertExists($firstPath);

        // Audit log records upload
        $createLog = ActivityLog::query()->where('action', 'announcement.created')->latest('id')->firstOrFail();
        $this->assertSame('uploaded', $createLog->metadata['flyer'] ?? null);

        // Public home (x-flyer-card), list (x-announcement-row), and detail all display uploaded flyer
        $expectedUrl = $announcement->attachment_url;
        $this->assertNotNull($expectedUrl);
        $this->get(route('home'))->assertOk()->assertSee($expectedUrl, false);
        $this->get(route('pengumuman.index'))->assertOk()->assertSee($expectedUrl, false);
        $this->get(route('pengumuman.show', $announcement->slug))->assertOk()->assertSee($expectedUrl, false);

        // Edit page displays current flyer and privacy note
        $this->actingAs($kominfo)
            ->get(route('admin.pengumuman.edit', $announcement))
            ->assertOk()
            ->assertSee($expectedUrl, false)
            ->assertSee('Hapus flyer saat ini')
            ->assertSee('Pastikan tidak ada nomor telepon pribadi, rekening, QR pribadi, atau NPM yang terbaca di gambar.');

        // Replace flyer with PNG -> old file deleted from disk
        $this->actingAs($superAdmin)
            ->put(route('admin.pengumuman.update', $announcement), [
                'period_id' => $this->period->id,
                'title' => '[CONTOH] Pengumuman Berflyer V8',
                'category' => 'Rekrutmen',
                'excerpt' => 'Ringkasan pengumuman contoh dengan flyer baru.',
                'content' => 'Konten diperbarui dengan flyer PNG.',
                'flyer' => UploadedFile::fake()->image('flyer-replacement.png', 900, 1125),
                'is_published' => '1',
            ])
            ->assertRedirect(route('admin.pengumuman.index'));

        $secondPath = $announcement->fresh()->attachment_path;
        $this->assertNotNull($secondPath);
        $this->assertNotSame($firstPath, $secondPath);
        Storage::disk('public')->assertMissing($firstPath);
        Storage::disk('public')->assertExists($secondPath);

        $replaceLog = ActivityLog::query()->where('action', 'announcement.updated')->latest('id')->firstOrFail();
        $this->assertSame('replaced', $replaceLog->metadata['flyer'] ?? null);

        // Remove flyer -> file deleted and attachment_path cleared
        $this->actingAs($kominfo)
            ->put(route('admin.pengumuman.update', $announcement), [
                'period_id' => $this->period->id,
                'title' => '[CONTOH] Pengumuman Berflyer V8',
                'category' => 'Rekrutmen',
                'excerpt' => 'Ringkasan tanpa flyer.',
                'content' => 'Konten setelah flyer dihapus.',
                'remove_flyer' => '1',
                'is_published' => '1',
            ])
            ->assertRedirect(route('admin.pengumuman.index'));

        $this->assertNull($announcement->fresh()->attachment_path);
        Storage::disk('public')->assertMissing($secondPath);

        $removeLog = ActivityLog::query()->where('action', 'announcement.updated')->latest('id')->firstOrFail();
        $this->assertSame('removed', $removeLog->metadata['flyer'] ?? null);

        // Upload WebP flyer and then delete announcement -> managed file removed on destroy
        $this->actingAs($kominfo)
            ->put(route('admin.pengumuman.update', $announcement), [
                'period_id' => $this->period->id,
                'title' => '[CONTOH] Pengumuman Berflyer V8',
                'category' => 'Rekrutmen',
                'excerpt' => 'Ringkasan dengan flyer WebP.',
                'content' => 'Konten dengan flyer WebP.',
                'flyer' => $this->makeWebpUpload('flyer-v8.webp'),
                'is_published' => '1',
            ])
            ->assertRedirect(route('admin.pengumuman.index'));

        $thirdPath = $announcement->fresh()->attachment_path;
        $this->assertNotNull($thirdPath);
        Storage::disk('public')->assertExists($thirdPath);

        $this->actingAs($kominfo)
            ->delete(route('admin.pengumuman.destroy', $announcement))
            ->assertRedirect(route('admin.pengumuman.index'));

        Storage::disk('public')->assertMissing($thirdPath);
        $deleteLog = ActivityLog::query()->where('action', 'announcement.deleted')->latest('id')->firstOrFail();
        $this->assertTrue((bool) ($deleteLog->metadata['had_flyer'] ?? false));
    }

    public function test_ac_a1_rejects_invalid_file_types_and_files_over_4mb(): void
    {
        Storage::fake('public');

        $kominfo = User::factory()->create(['role' => User::ROLE_KOMINFO, 'is_active' => true]);

        // Reject non-image document
        $this->actingAs($kominfo)
            ->post(route('admin.pengumuman.store'), [
                'title' => 'Pengumuman Lampiran Salah',
                'category' => 'Umum',
                'excerpt' => 'Ringkasan valid.',
                'content' => 'Konten valid.',
                'flyer' => UploadedFile::fake()->create('dokumen.txt', 10, 'text/plain'),
            ])
            ->assertSessionHasErrors('flyer');

        // Reject SVG (non-JPG/PNG/WebP)
        $this->actingAs($kominfo)
            ->post(route('admin.pengumuman.store'), [
                'title' => 'Pengumuman SVG Ditolak',
                'category' => 'Umum',
                'excerpt' => 'Ringkasan valid.',
                'content' => 'Konten valid.',
                'flyer' => UploadedFile::fake()->create('vector.svg', 10, 'image/svg+xml'),
            ])
            ->assertSessionHasErrors('flyer');

        // Reject > 4 MB (4097 KB)
        $this->actingAs($kominfo)
            ->post(route('admin.pengumuman.store'), [
                'title' => 'Pengumuman Terlalu Besar',
                'category' => 'Umum',
                'excerpt' => 'Ringkasan valid.',
                'content' => 'Konten valid.',
                'flyer' => UploadedFile::fake()->image('oversize.jpg', 400, 500)->size(4097),
            ])
            ->assertSessionHasErrors('flyer');

        $this->assertSame(0, Announcement::count());
    }

    public function test_ac_a2_admin_users_enforces_minimum_12_character_password_on_create_and_update(): void
    {
        $superAdmin = User::factory()->create([
            'role' => User::ROLE_SUPER_ADMIN,
            'is_active' => true,
        ]);

        // Existing user with legacy 10-char password still authenticates without forced reset
        $existingUser = User::factory()->create([
            'email' => 'lama@hmif-itats.local',
            'password' => Hash::make('OldPass10!'),
            'role' => User::ROLE_KOMINFO,
            'is_active' => true,
        ]);

        $this->post(route('login.attempt'), [
            'email' => 'lama@hmif-itats.local',
            'password' => 'OldPass10!',
        ])->assertRedirect(route('admin.dashboard'));
        $this->post(route('logout'));

        // Reject 11-char password on create
        $this->actingAs($superAdmin)
            ->post(route('admin.users.store'), [
                'name' => 'Pengurus Uji',
                'email' => 'baru@hmif-itats.local',
                'password' => 'ShortPass11',
                'role' => User::ROLE_KOMINFO,
            ])
            ->assertSessionHasErrors(['password' => 'Kata sandi minimal 12 karakter sesuai kebijakan keamanan HMIF ITATS.']);

        $this->assertDatabaseMissing('users', ['email' => 'baru@hmif-itats.local']);

        // Accept 12-char password on create
        $this->actingAs($superAdmin)
            ->post(route('admin.users.store'), [
                'name' => 'Pengurus Uji',
                'email' => 'baru@hmif-itats.local',
                'password' => 'ValidPass12!',
                'role' => User::ROLE_KOMINFO,
            ])
            ->assertRedirect(route('admin.users.index'));

        $created = User::query()->where('email', 'baru@hmif-itats.local')->firstOrFail();
        $this->assertTrue(Hash::check('ValidPass12!', $created->password));

        // Reject 11-char password on update
        $this->actingAs($superAdmin)
            ->patch(route('admin.users.password', $existingUser), [
                'password' => 'TooShort11!',
            ])
            ->assertSessionHasErrors(['password' => 'Kata sandi minimal 12 karakter sesuai kebijakan keamanan HMIF ITATS.']);

        $this->assertTrue(Hash::check('OldPass10!', $existingUser->fresh()->password));

        // Accept 12-char password on update & audit log without storing secret
        $this->actingAs($superAdmin)
            ->patch(route('admin.users.password', $existingUser), [
                'password' => 'UpdatedPass12!',
            ])
            ->assertRedirect(route('admin.users.index'));

        $this->assertTrue(Hash::check('UpdatedPass12!', $existingUser->fresh()->password));
        $log = ActivityLog::query()->where('action', 'user.password_updated')->latest('id')->firstOrFail();
        $this->assertStringNotContainsString('UpdatedPass12!', $log->description);

        // Non-super_admin forbidden from updating password
        $this->actingAs($created)
            ->patch(route('admin.users.password', $existingUser), [
                'password' => 'AnotherPass12!',
            ])
            ->assertForbidden();
    }

    public function test_ac_a3_activity_cover_and_board_member_portrait_uploads_store_and_render(): void
    {
        Storage::fake('public');

        $superAdmin = User::factory()->create(['role' => User::ROLE_SUPER_ADMIN, 'is_active' => true]);
        $division = Division::query()->where('period_id', $this->period->id)->firstOrFail();

        // 1. Activity cover upload & public display
        $this->actingAs($superAdmin)
            ->post(route('admin.kegiatan.store'), [
                'period_id' => $this->period->id,
                'title' => '[CONTOH] Kegiatan Sampul Unggahan V8',
                'category' => 'Akademik',
                'event_date' => '2026-12-20',
                'location' => 'Aula ITATS',
                'summary' => 'Ringkasan kegiatan contoh untuk cek unggah sampul.',
                'content' => 'Konten kegiatan contoh untuk verifikasi unggah foto sampul.',
                'cover' => UploadedFile::fake()->image('cover-v8.jpg', 960, 720),
                'is_published' => '1',
            ])
            ->assertRedirect(route('admin.kegiatan.index'));

        $activity = Activity::query()->where('title', '[CONTOH] Kegiatan Sampul Unggahan V8')->firstOrFail();
        $this->assertNotNull($activity->cover_image);
        $this->assertStringStartsWith('activities/', $activity->cover_image);
        Storage::disk('public')->assertExists($activity->cover_image);

        $this->get(route('kegiatan.index'))->assertOk()->assertSee($activity->cover_url, false);
        $this->get(route('kegiatan.show', $activity->slug))->assertOk()->assertSee($activity->cover_url, false);

        // 2. BoardMember portrait upload & public display
        $this->actingAs($superAdmin)
            ->post(route('admin.members.store'), [
                'period_id' => $this->period->id,
                'division_id' => $division->id,
                'name' => 'Pengurus Contoh Potret',
                'position' => 'Anggota',
                'sort_order' => 99,
                'photo' => UploadedFile::fake()->image('portrait-v8.jpg', 480, 600),
            ])
            ->assertRedirect(route('admin.members.index'));

        $member = BoardMember::query()->where('name', 'Pengurus Contoh Potret')->firstOrFail();
        $this->assertNotNull($member->photo_path);
        $this->assertStringStartsWith('members/', $member->photo_path);
        Storage::disk('public')->assertExists($member->photo_path);

        $this->get(route('struktur'))->assertOk()->assertSee($member->photo_url, false);
        $this->get(route('divisi.show', $division->slug))->assertOk()->assertSee($member->photo_url, false);
    }
}

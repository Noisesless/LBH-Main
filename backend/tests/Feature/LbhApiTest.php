<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class LbhApiTest extends TestCase
{
    use RefreshDatabase;

    private function createUser(string $role, string $username): User
    {
        return User::create([
            'name' => ucfirst($username),
            'username' => $username,
            'full_name' => ucfirst($username) . ' Test',
            'email' => "{$username}@example.test",
            'role' => $role,
            'password' => Hash::make('SecretPass123!'),
        ]);
    }

    private function solveCaptcha(): array
    {
        $res = $this->getJson('/api/captcha')->assertOk();
        $id = $res->json('captcha_id');
        $image = $res->json('image');
        $svg = base64_decode(substr($image, strlen('data:image/svg+xml;base64,')));
        preg_match_all('/<text[^>]*>([A-Z0-9])<\/text>/', $svg, $matches);
        $code = implode('', $matches[1]);
        $this->assertSame(5, strlen($code));

        return ['captcha_id' => $id, 'captcha_code' => $code];
    }

    private function loginAs(User $user): string
    {
        $captcha = $this->solveCaptcha();

        $res = $this->postJson('/api/login', [
            'username' => $user->username,
            'password' => 'SecretPass123!',
            ...$captcha,
        ]);

        $res->assertOk()->assertJsonPath('success', true);

        return $res->json('token');
    }

    public function test_public_endpoints_return_content_without_sensitive_user_data(): void
    {
        $this->seed();

        $articlesRes = $this->getJson('/api/public/articles');
        $articlesRes->assertOk()->assertJsonCount(6, 'articles');

        $teamsRes = $this->getJson('/api/public/teams');
        $teamsRes->assertOk()->assertJsonCount(10, 'teams');

        $galleryRes = $this->getJson('/api/public/gallery');
        $galleryRes->assertOk()->assertJsonCount(5, 'gallery');

        $this->getJson('/api/dashboard')->assertUnauthorized();
        $this->getJson('/api/users')->assertNotFound();

        $this->get('/sitemap.xml')
            ->assertOk()
            ->assertHeader('Content-Type', 'application/xml; charset=UTF-8')
            ->assertSee('<urlset', false);
    }

    public function test_login_me_and_logout_lifecycle(): void
    {
        $admin = $this->createUser('admin', 'admin_test');

        // Wrong CAPTCHA must fail with 422
        $badCaptcha = $this->solveCaptcha();
        $this->postJson('/api/login', [
            'username' => 'admin_test',
            'password' => 'SecretPass123!',
            'captcha_id' => $badCaptcha['captcha_id'],
            'captcha_code' => 'WRONG',
        ])->assertUnprocessable();

        // Consumed CAPTCHA cannot be replayed even with right code
        $this->postJson('/api/login', [
            'username' => 'admin_test',
            'password' => 'SecretPass123!',
            ...$badCaptcha,
        ])->assertUnprocessable();

        // Wrong password with valid CAPTCHA must fail with 401
        $pwdCaptcha = $this->solveCaptcha();
        $this->postJson('/api/login', [
            'username' => 'admin_test',
            'password' => 'wrong-password',
            ...$pwdCaptcha,
        ])->assertUnauthorized();

        $token = $this->loginAs($admin);

        $this->withToken($token)
            ->getJson('/api/me')
            ->assertOk()
            ->assertJsonPath('user.username', 'admin_test')
            ->assertJsonMissingPath('user.password');

        $this->withToken($token)
            ->postJson('/api/logout')
            ->assertOk();

        $this->withToken($token)
            ->getJson('/api/me')
            ->assertUnauthorized();
    }

    public function test_role_based_access_blocks_client_from_admin_and_mutations(): void
    {
        $client = $this->createUser('client', 'client_test');
        $token = $this->loginAs($client);

        $this->withToken($token)
            ->postJson('/api/users', [
                'role' => 'admin',
                'username' => 'hacker',
                'full_name' => 'Hacker',
                'email' => 'hacker@example.test',
                'password' => 'SecretPass123!',
            ])
            ->assertForbidden();

        $this->withToken($token)
            ->postJson('/api/cases', [
                'title' => 'Test Case',
                'client_name' => 'Client',
            ])
            ->assertForbidden();
    }

    public function test_lawyer_can_manage_cases_tasks_and_private_documents(): void
    {
        Storage::fake('local');
        $lawyer = $this->createUser('lawyer', 'lawyer_test');
        $token = $this->loginAs($lawyer);

        $caseRes = $this->withToken($token)->postJson('/api/cases', [
            'title' => 'Sengketa Tanah SHM 45',
            'client_name' => 'Bapak Hartono',
            'description' => 'Sengketa batas lahan',
            'status' => 'Open',
        ]);
        $caseRes->assertCreated();
        $caseId = $caseRes->json('case.id');

        $this->withToken($token)
            ->patchJson("/api/cases/{$caseId}/status", ['status' => 'On Hold'])
            ->assertOk()
            ->assertJsonPath('case.status', 'On Hold');

        $taskRes = $this->withToken($token)->postJson('/api/tasks', [
            'title' => 'Sidang Perdana',
            'type' => 'Sidang',
            'priority' => 'Tinggi',
            'date' => '2026-12-10',
            'case_id' => $caseId,
        ]);
        $taskRes->assertCreated();
        $taskId = $taskRes->json('task.id');

        $this->withToken($token)
            ->patchJson("/api/tasks/{$taskId}/toggle")
            ->assertOk()
            ->assertJsonPath('task.status', 'completed');

        $file = UploadedFile::fake()->create('surat-kuasa.pdf', 120, 'application/pdf');
        $docRes = $this->withToken($token)->post('/api/documents/upload', [
            'title' => 'Surat Kuasa Khusus',
            'type' => 'Surat Kuasa',
            'case_id' => $caseId,
            'file' => $file,
        ]);
        $docRes->assertCreated()->assertJsonPath('document.has_file', true);
        $docId = $docRes->json('document.id');

        $this->withHeaders(['Authorization' => ''])->getJson("/api/documents/{$docId}/download")->assertUnauthorized();
        $this->withToken($token)
            ->get("/api/documents/{$docId}/download")
            ->assertOk();
    }

    public function test_admin_can_manage_cms_and_master_data(): void
    {
        Storage::fake('public');
        $admin = $this->createUser('admin', 'admin_cms');
        $token = $this->loginAs($admin);

        $courtRes = $this->withToken($token)
            ->postJson('/api/courts', ['name' => 'PN Purbalingga'])
            ->assertCreated();
        $courtId = $courtRes->json('court.id');

        $this->withToken($token)
            ->putJson("/api/courts/{$courtId}", ['name' => 'PN Purbalingga Kelas IA'])
            ->assertOk();

        // 1x1 valid JPEG bytes (does not require PHP GD extension in test env)
        $jpegBytes = base64_decode('/9j/4AAQSkZJRgABAQEASABIAAD/2wBDAP//////////////////////////////////////////////////////////////////////////////////////wgALCAABAAEBAREA/8QAFBABAAAAAAAAAAAAAAAAAAAAAP/aAAgBAQABPxA=');
        $photo = UploadedFile::fake()->createWithContent('kegiatan.jpg', $jpegBytes);
        $galleryRes = $this->withToken($token)->post('/api/content/gallery', [
            'image_file' => $photo,
            'caption' => 'Penyuluhan Hukum',
        ]);
        $galleryRes->assertCreated();

        $mediaPath = $galleryRes->json('gallery.image');
        $this->assertStringStartsWith('media/uploads/gallery/', $mediaPath);
        $this->get('/' . $mediaPath)->assertOk();
    }
}

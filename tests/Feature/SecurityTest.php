<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class SecurityTest extends TestCase
{
    use RefreshDatabase;

    private function makeUser(?string $token = null): User
    {
        return User::create([
            'name' => 'Tester',
            'email' => 'tester@example.com',
            'password' => Hash::make('secret123'),
            'token' => $token,
        ]);
    }

    public function test_deafpass_route_is_gone(): void
    {
        $this->makeUser();
        $this->postJson('/api/deafpass', ['email' => 'tester@example.com', 'password' => 'hacked1'])
            ->assertNotFound();
    }

    public function test_missing_token_is_rejected_even_when_a_user_has_no_token(): void
    {
        $this->makeUser(null);
        $this->postJson('/api/words', ['word' => 'x'])->assertUnauthorized();
        $this->postJson('/api/audio_add')->assertUnauthorized();
    }

    public function test_user_list_hides_emails(): void
    {
        $this->makeUser();
        $this->getJson('/api/users')
            ->assertOk()
            ->assertJsonPath('data.0.name', 'Tester')
            ->assertJsonMissingPath('data.0.email');
    }

    public function test_login_returns_a_working_token(): void
    {
        $this->makeUser();
        $data = $this->postJson('/api/login', ['email' => 'tester@example.com', 'password' => 'secret123'])
            ->assertOk()
            ->json('data');
        $this->assertNotEmpty($data['token']);
        $this->withToken($data['token'])
            ->postJson('/api/islogin', ['id' => $data['id'], 'token' => $data['token']])
            ->assertOk()
            ->assertJsonPath('data.login', true);
    }

    public function test_audio_upload_rejects_unknown_sections(): void
    {
        $this->makeUser('tok');
        $file = UploadedFile::fake()->create('a.aac', 1);
        $this->withToken('tok')
            ->post('/api/audio_add', ['section' => '../../x', 'section_id' => '1', 'audio' => $file])
            ->assertJsonPath('data.added', false);
    }

    public function test_send_mail_route_is_gone(): void
    {
        $this->get('/api/send-mail')->assertNotFound();
    }

    public function test_deploy_hook_needs_secret(): void
    {
        config(['app.deploy_secret' => '']);
        $this->get('/git-deploy')->assertNotFound();
        config(['app.deploy_secret' => 'abc']);
        $this->get('/git-deploy?secret=wrong')->assertNotFound();
    }

    public function test_expired_reset_code_is_rejected(): void
    {
        $user = $this->makeUser();
        DB::table('password_resets')->insert([
            'email' => $user->email,
            'token' => Hash::make('123-456'),
            'created_at' => now()->subMinutes(61),
        ]);
        $this->postJson('/api/forgot-password-reset', [
            'email' => $user->email, 'code' => '123-456', 'password' => 'newpass1',
        ])->assertJsonPath('message', 'Reset code expired');
        $this->assertTrue(Hash::check('secret123', $user->fresh()->password));
    }
}

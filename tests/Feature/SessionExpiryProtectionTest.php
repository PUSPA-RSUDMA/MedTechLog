<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Session\TokenMismatchException;
use Illuminate\Support\Facades\Route;
use Tests\TestCase;

class SessionExpiryProtectionTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        Route::middleware('web')->post('/_test/trigger-419', function (): void {
            throw new TokenMismatchException('CSRF token mismatch.');
        });
    }

    public function test_keep_alive_returns_guest_status_and_csrf_token(): void
    {
        $response = $this->getJson(route('session.keep-alive'));

        $response->assertOk()
            ->assertJson([
                'authenticated' => false,
                'user_email' => null,
            ])
            ->assertJsonStructure(['authenticated', 'csrf_token', 'user_email', 'lifetime_minutes']);

        $this->assertNotEmpty($response->json('csrf_token'));
        $this->assertStringContainsString('no-store', (string) $response->headers->get('Cache-Control'));
    }

    public function test_keep_alive_returns_authenticated_status_for_logged_in_user(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->getJson(route('session.keep-alive'));

        $response->assertOk()
            ->assertJson([
                'authenticated' => true,
                'user_email' => $user->email,
            ]);
        $this->assertNotEmpty($response->json('csrf_token'));
    }

    public function test_in_page_relogin_authenticates_and_returns_fresh_csrf_token(): void
    {
        $user = User::factory()->create();

        $response = $this->postJson(route('session.relogin'), [
            'email' => $user->email,
            'password' => 'password',
            'remember' => true,
        ]);

        $response->assertOk()
            ->assertJson([
                'authenticated' => true,
                'user_email' => $user->email,
                'user_name' => $user->name,
            ]);

        $this->assertAuthenticatedAs($user);
        $this->assertNotEmpty($response->json('csrf_token'));
    }

    public function test_in_page_relogin_rejects_invalid_password_with_422(): void
    {
        $user = User::factory()->create();

        $response = $this->postJson(route('session.relogin'), [
            'email' => $user->email,
            'password' => 'wrong-password',
        ]);

        $response->assertStatus(422)
            ->assertJsonValidationErrors('email');

        $this->assertGuest();
    }

    public function test_authenticated_419_redirects_back_with_input_preserved_and_excludes_files_and_passwords(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)
            ->from('/tasks/create')
            ->post('/_test/trigger-419', [
                'title' => 'Integrasi Bridging BPJS',
                'description' => 'Catatan panjang yang tidak boleh hilang',
                'password' => 'secret123',
                'attachment' => UploadedFile::fake()->create('dokumen.pdf', 50),
            ]);

        $response->assertRedirect('/tasks/create')
            ->assertSessionHas('warning')
            ->assertSessionHasInput('title', 'Integrasi Bridging BPJS')
            ->assertSessionHasInput('description', 'Catatan panjang yang tidak boleh hilang');

        $oldInput = session()->getOldInput();
        $this->assertArrayNotHasKey('password', $oldInput);
        $this->assertArrayNotHasKey('attachment', $oldInput);
    }

    public function test_guest_419_on_protected_form_redirects_to_login_with_intended_url(): void
    {
        $response = $this->withHeader('Referer', url('/diklat?tab=baru'))
            ->post('/_test/trigger-419', [
                'participant_name' => 'dr. Budi',
            ]);

        $response->assertRedirect(route('login'))
            ->assertSessionHas('warning')
            ->assertSessionHas('url.intended', '/diklat?tab=baru');
    }

    public function test_json_419_returns_structured_json_with_fresh_token(): void
    {
        $response = $this->postJson('/_test/trigger-419', ['foo' => 'bar']);

        $response->assertStatus(419)
            ->assertJson([
                'authenticated' => false,
            ])
            ->assertJsonStructure(['message', 'authenticated', 'csrf_token']);
    }

    public function test_authenticated_layout_and_login_layout_include_anti_419_guards(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->get(route('dashboard'))
            ->assertOk()
            ->assertSee('sartika-relogin-modal', false)
            ->assertSee('/session/keep-alive', false)
            ->assertSee('/session/relogin', false);

        auth()->logout();

        $this->get(route('login'))
            ->assertOk()
            ->assertSee('/session/keep-alive', false)
            ->assertSee('refreshGuestCsrf', false);
    }

    public function test_logbook_page_includes_modal_draft_persistence(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->get(route('logbook.index'))
            ->assertOk()
            ->assertSee('sartika_logbook_add_draft', false)
            ->assertSee('openAddOrResumeDraft', false)
            ->assertSee('persistDraft', false);
    }
}

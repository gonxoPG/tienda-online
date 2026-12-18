<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AuthAndRoleTest extends TestCase
{
    use RefreshDatabase;

    public function test_registration_creates_hashed_customer_and_authenticates_user(): void
    {
        $response = $this->post('/registro', [
            'name' => 'Lucía Saxofonista',
            'email' => 'Lucia@Ejemplo.test',
            'password' => 'secreta123',
            'password_confirmation' => 'secreta123',
            'role' => 'admin',
        ]);

        $response->assertRedirect(route('account.show'));
        $this->assertAuthenticated();

        $user = User::where('email', 'lucia@ejemplo.test')->firstOrFail();
        $this->assertSame('customer', $user->role);
        $this->assertTrue(Hash::check('secreta123', $user->password));
        $this->assertNotSame('secreta123', $user->password);
    }

    public function test_registration_fails_with_invalid_data(): void
    {
        User::factory()->create(['email' => 'repetido@ejemplo.test']);

        $response = $this->from(route('register'))->post('/registro', [
            'name' => '',
            'email' => 'repetido@ejemplo.test',
            'password' => '123',
            'password_confirmation' => 'otra',
        ]);

        $response->assertRedirect(route('register'))
            ->assertSessionHasErrors(['name', 'email', 'password']);

        $this->assertGuest();
    }

    public function test_login_succeeds_with_valid_credentials_and_regenerates_session(): void
    {
        $user = User::factory()->create([
            'email' => 'musico@ejemplo.test',
            'password' => 'clave12345',
        ]);

        $this->startSession();
        $previousSessionId = session()->getId();

        $response = $this->post('/login', [
            'email' => 'musico@ejemplo.test',
            'password' => 'clave12345',
        ]);

        $response->assertRedirect(route('account.show'));
        $this->assertAuthenticatedAs($user);
        $this->assertNotSame($previousSessionId, session()->getId());
    }

    public function test_login_fails_with_invalid_credentials(): void
    {
        User::factory()->create([
            'email' => 'musico@ejemplo.test',
            'password' => 'clave12345',
        ]);

        $response = $this->from(route('login'))->post('/login', [
            'email' => 'musico@ejemplo.test',
            'password' => 'incorrecta',
        ]);

        $response->assertRedirect(route('login'))
            ->assertSessionHasErrors('email');

        $this->assertGuest();
    }

    public function test_login_is_rate_limited_after_five_attempts(): void
    {
        User::factory()->create([
            'email' => 'musico@ejemplo.test',
            'password' => 'clave12345',
        ]);

        for ($i = 0; $i < 5; $i++) {
            $this->post('/login', [
                'email' => 'musico@ejemplo.test',
                'password' => 'incorrecta',
            ])->assertRedirect();
        }

        $this->post('/login', [
            'email' => 'musico@ejemplo.test',
            'password' => 'incorrecta',
        ])->assertStatus(429);
    }

    public function test_logout_invalidates_session_and_logs_user_out(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->post(route('logout'));

        $response->assertRedirect(route('products.index'));
        $this->assertGuest();
    }

    public function test_account_route_redirects_guests_to_login(): void
    {
        $response = $this->get(route('account.show'));

        $response->assertRedirect(route('login'));
    }

    public function test_authenticated_user_can_view_account_area(): void
    {
        $user = User::factory()->create([
            'name' => 'Carlos Clarinete',
            'email' => 'carlos@ejemplo.test',
        ]);

        $response = $this->actingAs($user)->get(route('account.show'));

        $response->assertOk()
            ->assertViewIs('account.show')
            ->assertSee('Carlos Clarinete')
            ->assertSee('carlos@ejemplo.test');
    }

    public function test_admin_route_forbids_customer_with_403(): void
    {
        $customer = User::factory()->create(['role' => User::ROLE_CUSTOMER]);

        $response = $this->actingAs($customer)->get(route('admin.index'));

        $response->assertForbidden();
    }

    public function test_admin_route_allows_admin_user(): void
    {
        $admin = User::factory()->admin()->create([
            'name' => 'Admin Tienda',
        ]);

        $response = $this->actingAs($admin)->get(route('admin.index'));

        $response->assertOk()
            ->assertViewIs('admin.index')
            ->assertSee('Admin Tienda');
    }

    public function test_seeders_create_admin_and_customer_users(): void
    {
        $this->seed();

        $admin = User::where('email', 'admin@ateliersonoro.test')->first();
        $customer = User::where('email', 'cliente@ateliersonoro.test')->first();

        $this->assertNotNull($admin);
        $this->assertTrue($admin->isAdmin());
        $this->assertNotNull($customer);
        $this->assertFalse($customer->isAdmin());
        $this->assertSame('customer', $customer->role);
    }

    public function test_navbar_displays_links_according_to_auth_state_and_role(): void
    {
        $this->get(route('products.index'))
            ->assertOk()
            ->assertSee('Iniciar sesión')
            ->assertSee('Registrarse')
            ->assertDontSee(route('admin.index'));

        $customer = User::factory()->create(['name' => 'Cliente Uno']);
        $this->actingAs($customer)
            ->get(route('products.index'))
            ->assertOk()
            ->assertSee('Cliente Uno')
            ->assertSee('Cerrar sesión')
            ->assertDontSee(route('admin.index'));

        $admin = User::factory()->admin()->create(['name' => 'Jefa Tienda']);
        $this->actingAs($admin)
            ->get(route('products.index'))
            ->assertOk()
            ->assertSee('Jefa Tienda')
            ->assertSee(route('admin.index'));
    }
}

<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AuthTest extends TestCase
{
    use RefreshDatabase;

    /** @return array<string, string> */
    private function validRegistration(array $overrides = []): array
    {
        return array_merge([
            'name'                  => 'Alice',
            'email'                 => 'alice@example.com',
            'password'              => 'secret123',
            'password_confirmation' => 'secret123',
        ], $overrides);
    }

    public function test_a_user_can_register_and_the_password_is_hashed(): void
    {
        $this->post(route('register.store'), $this->validRegistration())
            ->assertRedirect(route('shop.index'));

        $this->assertAuthenticated();

        $user = User::where('email', 'alice@example.com')->firstOrFail();
        $this->assertNotSame('secret123', $user->password);
        $this->assertTrue(Hash::check('secret123', $user->password));
    }

    public function test_registration_requires_valid_input(): void
    {
        $this->post(route('register.store'), $this->validRegistration([
            'email' => 'not-an-email', 'password' => 'short', 'password_confirmation' => 'different',
        ]))->assertSessionHasErrors(['email', 'password']);

        $this->assertDatabaseCount('users', 0);
    }

    public function test_duplicate_email_is_rejected(): void
    {
        User::factory()->create(['email' => 'alice@example.com']);

        $this->post(route('register.store'), $this->validRegistration())
            ->assertSessionHasErrors('email');

        $this->assertDatabaseCount('users', 1);
    }

    public function test_nobody_can_register_themselves_as_admin(): void
    {
        $this->post(route('register.store'), $this->validRegistration(['role' => 'admin']));

        $this->assertSame('user', User::where('email', 'alice@example.com')->firstOrFail()->role);
    }

    public function test_a_user_can_log_in_and_bad_credentials_fail(): void
    {
        $user = User::factory()->create();

        $this->post(route('login.store'), ['email' => $user->email, 'password' => 'wrong-password'])
            ->assertSessionHasErrors('email');
        $this->assertGuest();

        $this->post(route('login.store'), ['email' => $user->email, 'password' => 'password'])
            ->assertRedirect(route('shop.index'));
        $this->assertAuthenticatedAs($user);
    }
}

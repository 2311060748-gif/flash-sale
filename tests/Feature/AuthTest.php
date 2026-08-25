<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AuthTest extends TestCase
{
    use RefreshDatabase;

    /** @test */
    public function user_can_register_and_is_logged_in()
    {
        $response = $this->post(route('register'), [
            'name' => 'Nguyen Van A',
            'email' => 'nguyen@example.com',
            'password' => 'secret123',
            'password_confirmation' => 'secret123',
        ]);

        $response->assertRedirect(route('flash-sale.index'));
        $this->assertAuthenticated();
        $this->assertDatabaseHas('users', ['email' => 'nguyen@example.com']);
        $this->assertTrue(Hash::check('secret123', User::where('email', 'nguyen@example.com')->value('password')));
    }

    /** @test */
    public function user_can_login_and_logout()
    {
        $user = User::factory()->create(['password' => Hash::make('secret123')]);

        $response = $this->post(route('login'), [
            'email' => $user->email,
            'password' => 'secret123',
        ]);

        $response->assertRedirect(route('flash-sale.index'));
        $this->assertAuthenticatedAs($user);

        $response = $this->post(route('logout'));
        $response->assertRedirect(route('login'));
        $this->assertGuest();
    }

    /** @test */
    public function invalid_login_is_rejected()
    {
        User::factory()->create(['email' => 'user@example.com', 'password' => Hash::make('secret123')]);

        $response = $this->from(route('login'))->post(route('login'), [
            'email' => 'user@example.com',
            'password' => 'wrong-password',
        ]);

        $response->assertRedirect(route('login'));
        $response->assertSessionHasErrors('email');
        $this->assertGuest();
    }
}

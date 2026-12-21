<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * FR1 test cases. Assumes users.role exists and the User factory accepts a 'role' override.
 * Run: php artisan test --filter=AuthenticationTest
 */
class AuthenticationTest extends TestCase
{
    use RefreshDatabase;

    public function test_TC_FR1_01_valid_login_signs_the_user_in(): void
    {
        $user = User::factory()->create(['email' => 'a@sars.test', 'password' => bcrypt('secret123'), 'role' => 'student']);

        $this->post(route('login.attempt'), ['email' => 'a@sars.test', 'password' => 'secret123'])
            ->assertRedirect();

        $this->assertAuthenticatedAs($user);
    }

    public function test_TC_FR1_02_wrong_password_is_refused(): void
    {
        User::factory()->create(['email' => 'a@sars.test', 'password' => bcrypt('secret123'), 'role' => 'student']);

        $this->from(route('login'))
            ->post(route('login.attempt'), ['email' => 'a@sars.test', 'password' => 'wrong'])
            ->assertRedirect(route('login'))
            ->assertSessionHasErrors('email');

        $this->assertGuest();
    }

    public function test_TC_FR1_03_logout_ends_the_session(): void
    {
        $user = User::factory()->create(['role' => 'student']);

        $this->actingAs($user)->post(route('logout'))->assertRedirect(route('login'));

        $this->assertGuest();
    }

    public function test_guest_cannot_log_out_or_open_home(): void
    {
        $this->get(route('home'))->assertRedirect(route('login'));
    }

    public function test_students_and_administrators_land_on_their_own_pages(): void
    {
        User::factory()->create(['email' => 's@sars.test', 'password' => bcrypt('secret123'), 'role' => 'student']);
        User::factory()->create(['email' => 'ad@sars.test', 'password' => bcrypt('secret123'), 'role' => 'administrator']);

        $this->post(route('login.attempt'), ['email' => 's@sars.test', 'password' => 'secret123'])
            ->assertRedirect(route('academic-review.index'));
        $this->post(route('logout'));

        $this->post(route('login.attempt'), ['email' => 'ad@sars.test', 'password' => 'secret123'])
            ->assertRedirect(route('admin.requests.index'));
    }
}

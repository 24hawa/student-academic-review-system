<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/** Student self-registration. Run: php artisan test --filter=RegistrationTest */
class RegistrationTest extends TestCase
{
    use RefreshDatabase;

    private function valid(array $override = []): array
    {
        return array_merge([
            'name' => 'New Student', 'email' => 'new@sars.test',
            'password' => 'secret123', 'password_confirmation' => 'secret123',
        ], $override);
    }

    public function test_registration_page_is_shown_to_guests(): void
    {
        $this->get(route('register'))->assertOk()->assertSee('Create Account');
    }

    public function test_student_can_register_and_is_logged_in(): void
    {
        $this->post(route('register.store'), $this->valid())->assertRedirect(route('academic-review.index'));

        $user = User::where('email', 'new@sars.test')->first();
        $this->assertNotNull($user);
        $this->assertSame('student', $user->role);
        $this->assertAuthenticatedAs($user);
        $this->assertNotSame('secret123', $user->password); // stored hashed
    }

    public function test_nobody_can_register_as_administrator(): void
    {
        $this->post(route('register.store'), $this->valid(['role' => 'administrator']));

        $this->assertSame('student', User::where('email', 'new@sars.test')->first()->role);
    }

    public function test_duplicate_email_is_refused(): void
    {
        User::factory()->create(['email' => 'new@sars.test']);

        $this->post(route('register.store'), $this->valid())->assertSessionHasErrors('email');
        $this->assertSame(1, User::where('email', 'new@sars.test')->count());
    }

    public function test_password_must_match_and_be_long_enough(): void
    {
        $this->post(route('register.store'), $this->valid(['password_confirmation' => 'different']))->assertSessionHasErrors('password');
        $this->post(route('register.store'), $this->valid(['password' => 'short', 'password_confirmation' => 'short']))->assertSessionHasErrors('password');
        $this->assertSame(0, User::where('email', 'new@sars.test')->count());
    }

    public function test_name_and_email_are_required(): void
    {
        $this->post(route('register.store'), [])->assertSessionHasErrors(['name', 'email', 'password']);
    }
}

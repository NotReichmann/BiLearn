<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Notification;
use Illuminate\Auth\Notifications\ResetPassword;
use Tests\TestCase;

class RegistrationTest extends TestCase
{
    use RefreshDatabase;

    public function test_the_registration_page_is_available(): void
    {
        $this->get(route('register'))
            ->assertOk()
            ->assertSee('Your next chapter starts here.');
    }

    public function test_a_new_user_can_register_and_then_log_in(): void
    {
        $response = $this->post(route('register.store'), [
            'name' => 'New Student',
            'email' => 'new.student@example.com',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ]);

        $response->assertRedirect(route('login'));
        $response->assertSessionHas('status');

        $user = User::where('email', 'new.student@example.com')->firstOrFail();
        $this->assertTrue(Hash::check('password123', $user->password));

        $this->post(route('login'), [
            'email' => 'new.student@example.com',
            'password' => 'password123',
        ])->assertRedirect(route('library.index'));
    }

    public function test_an_existing_email_cannot_register_twice(): void
    {
        User::factory()->create(['email' => 'existing@example.com']);

        $this->from(route('register'))
            ->post(route('register.store'), [
                'name' => 'Duplicate User',
                'email' => 'existing@example.com',
                'password' => 'password123',
                'password_confirmation' => 'password123',
            ])
            ->assertRedirect(route('register'))
            ->assertSessionHasErrors('email');

        $this->assertSame(1, User::where('email', 'existing@example.com')->count());
    }

    public function test_a_user_can_reset_their_password_from_the_email_link(): void
    {
        Notification::fake();
        $user = User::factory()->create(['email' => 'reset@example.com']);

        $this->get(route('password.request'))
            ->assertOk()
            ->assertSee('Forgot your password?');

        $this->post(route('password.email'), ['email' => $user->email])
            ->assertRedirect(route('password.request'))
            ->assertSessionHas('status');

        $token = null;
        Notification::assertSentTo($user, ResetPassword::class, function (ResetPassword $notification) use (&$token) {
            $token = $notification->token;

            return true;
        });

        $this->get(route('password.reset', ['token' => $token, 'email' => $user->email]))
            ->assertOk()
            ->assertSee('Choose a new password.');

        $this->post(route('password.update'), [
            'token' => $token,
            'email' => $user->email,
            'password' => 'new-password-123',
            'password_confirmation' => 'new-password-123',
        ])->assertRedirect(route('login'))
            ->assertSessionHas('status');

        $this->assertTrue(Hash::check('new-password-123', $user->fresh()->password));
    }
}

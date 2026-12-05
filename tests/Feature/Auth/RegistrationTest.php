<?php

namespace Tests\Feature\Auth;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Fortify\Features;
use Tests\TestCase;

class RegistrationTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->skipUnlessFortifyHas(Features::registration());
    }

    public function test_registration_screen_can_be_rendered(): void
    {
        $response = $this->get(route('register'));

        $response->assertOk();
    }

    public function test_new_users_can_register(): void
    {
        $response = $this->post(route('register.store'), [
            'name' => 'John Doe',
            'role' => 'seeker',
            'email' => 'test@example.com',
            'password' => 'password',
            'password_confirmation' => 'password',
        ]);

        $response->assertSessionHasNoErrors()
            ->assertRedirect(route('profile.show', absolute: false));

        $this->assertAuthenticated();
        $this->assertDatabaseHas('users', [
            'email' => 'test@example.com',
            'role' => 'seeker',
        ]);
    }

    public function test_employers_can_register_and_are_sent_to_the_employer_dashboard(): void
    {
        $response = $this->post(route('register.store'), [
            'name' => 'Acme Technologies',
            'role' => 'employer',
            'email' => 'company@example.com',
            'password' => 'password',
            'password_confirmation' => 'password',
        ]);

        $response->assertSessionHasNoErrors()
            ->assertRedirect(route('employer.dashboard'));

        $this->assertAuthenticated();
        $this->assertDatabaseHas('users', [
            'email' => 'company@example.com',
            'role' => 'employer',
        ]);
    }

    public function test_registration_rejects_unknown_roles(): void
    {
        $response = $this->post(route('register.store'), [
            'name' => 'John Doe',
            'role' => 'admin',
            'email' => 'test@example.com',
            'password' => 'password',
            'password_confirmation' => 'password',
        ]);

        $response->assertSessionHasErrors('role');

        $this->assertGuest();
        $this->assertDatabaseMissing('users', ['email' => 'test@example.com']);
    }

    public function test_registration_screen_offers_seeker_and_employer_account_types(): void
    {
        $this->get(route('register'))
            ->assertOk()
            ->assertSee('نوع الحساب')
            ->assertSee('باحث عن عمل')
            ->assertSee('صاحب عمل');
    }

    public function test_registration_screen_is_arabic_and_rtl(): void
    {
        $this->get(route('register'))
            ->assertOk()
            ->assertSee('dir="rtl"', false)
            ->assertSee('إنشاء حساب')
            ->assertSee('البريد الإلكتروني');
    }
}

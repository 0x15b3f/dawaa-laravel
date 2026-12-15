<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LogoutTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
    }

    public static function portals(): array
    {
        return [
            'patient' => ['ahmed@dawaa.local', [
                '/patient/home', '/patient/search', '/patient/orders', '/patient/notifications', '/patient/profile',
            ]],
            'doctor' => ['d.mohamed@dawaa.local', [
                '/doctor/dashboard', '/doctor/patients',
            ]],
            'pharmacy' => ['shifa@dawaa.local', [
                '/pharmacy/dashboard', '/pharmacy/orders', '/pharmacy/inventory', '/pharmacy/reports',
            ]],
            'admin' => ['admin@dawaa.local', [
                '/admin/dashboard', '/admin/users',
            ]],
        ];
    }

    /**
     * @dataProvider portals
     */
    public function test_every_signed_in_page_shows_a_logout_control_that_posts_to_logout(string $email, array $paths): void
    {
        $user = User::where('email', $email)->firstOrFail();

        foreach ($paths as $path) {
            $response = $this->actingAs($user)->get($path);
            $response->assertOk();
            $response->assertSee('form="dw-logout-form"', false);
            $response->assertSee('action="' . url('/logout') . '"', false);
        }
    }

    public function test_guest_pages_have_no_logout_control(): void
    {
        foreach (['/', '/login/patient', '/login/doctor', '/login/pharmacy', '/login/admin', '/register'] as $path) {
            $response = $this->get($path);
            $response->assertOk();
            $response->assertDontSee('form="dw-logout-form"', false);
            $response->assertDontSee('id="dw-logout-form"', false);
        }
    }

    /**
     * @dataProvider portals
     */
    public function test_logout_signs_the_user_out_and_returns_to_the_landing_page(string $email, array $paths): void
    {
        $user = User::where('email', $email)->firstOrFail();

        $this->actingAs($user)
            ->post('/logout')
            ->assertRedirect(route('landing'))
            ->assertSessionHas('status', 'تم تسجيل الخروج بنجاح.');

        $this->assertGuest();

        $this->get($paths[0])->assertRedirect();
        $this->assertGuest();
    }
}

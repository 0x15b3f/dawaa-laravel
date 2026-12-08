<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AuthTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
    }

    public function test_patient_can_register_and_lands_on_patient_home(): void
    {
        $this->post('/register', [
            'name' => 'مريم أحمد السيد',
            'email' => 'maryam@example.com',
            'phone' => '01098765432',
            'password' => 'Secret@123',
            'password_confirmation' => 'Secret@123',
        ])->assertRedirect(route('patient.home'));

        $this->assertAuthenticated();
        $user = User::where('email', 'maryam@example.com')->first();
        $this->assertNotNull($user);
        $this->assertSame('patient', $user->role);
        $this->assertTrue(Hash::check('Secret@123', $user->password));
        $this->assertNotNull($user->patientProfile);
        $this->assertDatabaseHas('notifications', ['user_id' => $user->id, 'kind' => 'account']);
    }

    public function test_registration_rejects_duplicate_email_and_bad_phone(): void
    {
        $this->post('/register', [
            'name' => 'أحمد عبد الله عبد الرحمن',
            'email' => 'ahmed@dawaa.local',
            'phone' => '01012345678',
            'password' => 'Secret@123',
            'password_confirmation' => 'Secret@123',
        ])->assertSessionHasErrors(['email', 'phone']);

        $this->assertGuest();
    }

    public function test_patient_logs_in_with_email(): void
    {
        $this->post('/login/patient', ['identifier' => 'ahmed@dawaa.local', 'password' => 'Dawaa@2026'])
            ->assertRedirect(route('patient.home'));
        $this->assertSame('patient', auth()->user()->role);
    }

    public function test_doctor_logs_in_with_license_then_phone(): void
    {
        $this->post('/login/doctor', ['identifier' => '88402', 'password' => 'Dawaa@2026'])
            ->assertRedirect(route('doctor.dashboard'));
        $this->assertSame('doctor', auth()->user()->role);

        auth()->logout();

        $this->post('/login/doctor', ['identifier' => '01000000003', 'password' => 'Dawaa@2026'])
            ->assertRedirect(route('doctor.dashboard'));
        $this->assertSame('d.nourhan@dawaa.local', auth()->user()->email);
    }

    public function test_pharmacy_and_admin_log_in_with_license(): void
    {
        $this->post('/login/pharmacy', ['identifier' => 'PH-4491', 'password' => 'Dawaa@2026'])
            ->assertRedirect(route('pharmacy.dashboard'));
        $this->assertSame('pharmacy', auth()->user()->role);

        auth()->logout();

        $this->post('/login/admin', ['identifier' => 'DW-0001', 'password' => 'Dawaa@2026'])
            ->assertRedirect(route('admin.dashboard'));
        $this->assertSame('admin', auth()->user()->role);
    }

    public function test_login_rejects_wrong_password_and_wrong_portal(): void
    {
        $this->post('/login/patient', ['identifier' => 'ahmed@dawaa.local', 'password' => 'wrong-pass'])
            ->assertSessionHasErrors('identifier');
        $this->assertGuest();

        $this->post('/login/doctor', ['identifier' => 'ahmed@dawaa.local', 'password' => 'Dawaa@2026'])
            ->assertSessionHasErrors('identifier');
        $this->assertGuest();
    }

    public function test_suspended_account_cannot_log_in(): void
    {
        User::where('email', 'sara@dawaa.local')->update(['status' => 'suspended']);

        $this->post('/login/patient', ['identifier' => 'sara@dawaa.local', 'password' => 'Dawaa@2026'])
            ->assertSessionHasErrors('identifier');
        $this->assertGuest();
    }

    public function test_logout_ends_the_session(): void
    {
        $this->actingAs(User::where('email', 'ahmed@dawaa.local')->first())
            ->post('/logout')->assertRedirect(route('landing'));
        $this->assertGuest();
    }
}

<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RoleGuardTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
    }

    public function test_guest_is_redirected_to_its_portal_login(): void
    {
        $this->get('/patient/home')->assertRedirect(route('login.portal', ['portal' => 'patient']));
        $this->get('/doctor/dashboard')->assertRedirect(route('login.portal', ['portal' => 'doctor']));
        $this->get('/pharmacy/orders')->assertRedirect(route('login.portal', ['portal' => 'pharmacy']));
        $this->get('/admin/users')->assertRedirect(route('login.portal', ['portal' => 'admin']));
    }

    public function test_patient_cannot_open_doctor_admin_or_pharmacy_pages(): void
    {
        $patient = User::where('email', 'ahmed@dawaa.local')->first();

        $this->actingAs($patient)->get('/doctor/dashboard')->assertForbidden();
        $this->actingAs($patient)->get('/doctor/patients')->assertForbidden();
        $this->actingAs($patient)->get('/admin/users')->assertForbidden();
        $this->actingAs($patient)->get('/pharmacy/inventory')->assertForbidden();
    }

    public function test_doctor_cannot_open_patient_or_pharmacy_pages(): void
    {
        $doctor = User::where('email', 'd.mohamed@dawaa.local')->first();

        $this->actingAs($doctor)->get('/patient/orders')->assertForbidden();
        $this->actingAs($doctor)->get('/pharmacy/dashboard')->assertForbidden();
    }

    public function test_each_role_renders_its_own_pages(): void
    {
        $patient = User::where('email', 'ahmed@dawaa.local')->first();
        foreach (['/patient/home', '/patient/search', '/patient/orders', '/patient/orders/new', '/patient/notifications', '/patient/profile', '/patient/medicines'] as $url) {
            $this->actingAs($patient)->get($url)->assertOk();
        }
        $order = $patient->orders()->first();
        $this->actingAs($patient)->get('/patient/orders/' . $order->id)->assertOk();

        $doctor = User::where('email', 'd.mohamed@dawaa.local')->first();
        foreach (['/doctor/dashboard', '/doctor/patients', '/doctor/patients/' . $patient->id] as $url) {
            $this->actingAs($doctor)->get($url)->assertOk();
        }

        $pharmacy = User::where('email', 'shifa@dawaa.local')->first();
        foreach (['/pharmacy/dashboard', '/pharmacy/orders', '/pharmacy/inventory', '/pharmacy/reports'] as $url) {
            $this->actingAs($pharmacy)->get($url)->assertOk();
        }

        $admin = User::where('email', 'admin@dawaa.local')->first();
        foreach (['/admin/dashboard', '/admin/users'] as $url) {
            $this->actingAs($admin)->get($url)->assertOk();
        }
    }
}

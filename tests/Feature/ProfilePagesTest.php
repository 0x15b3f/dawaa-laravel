<?php

namespace Tests\Feature;

use App\Models\Order;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class ProfilePagesTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
    }

    public function test_patient_profile_shows_that_patients_own_data(): void
    {
        $sara = User::where('email', 'sara@dawaa.local')->firstOrFail();

        $this->actingAs($sara)->get('/patient/profile')
            ->assertOk()
            ->assertSee('سارة محمد المنصور')
            ->assertSee('01112345678')
            ->assertSee('A+')
            ->assertDontSee('01012345678');
    }

    public function test_patient_updates_profile_and_it_persists(): void
    {
        $sara = User::where('email', 'sara@dawaa.local')->firstOrFail();

        $this->actingAs($sara)->put('/patient/profile', [
            'name' => 'سارة محمد المنصور',
            'phone' => '01112345678',
            'birth_date' => '1998-09-02',
            'blood_type' => 'AB-',
            'allergies' => 'حساسية من الأسبرين',
            'chronic_conditions' => 'لا يوجد',
        ])->assertRedirect();

        $this->assertDatabaseHas('patient_profiles', [
            'user_id' => $sara->id,
            'blood_type' => 'AB-',
            'allergies' => 'حساسية من الأسبرين',
        ]);
    }

    public function test_patient_changes_password(): void
    {
        $sara = User::where('email', 'sara@dawaa.local')->firstOrFail();

        $this->actingAs($sara)->put('/patient/profile/password', [
            'current_password' => 'Dawaa@2026',
            'password' => 'NewPass@2026',
            'password_confirmation' => 'NewPass@2026',
        ])->assertRedirect();

        $this->assertTrue(Hash::check('NewPass@2026', $sara->fresh()->password));
    }

    public function test_order_details_show_that_orders_own_code_and_totals(): void
    {
        $patient = User::where('email', 'ahmed@dawaa.local')->firstOrFail();
        $orders = Order::where('patient_id', $patient->id)->get();
        $this->assertCount(2, $orders);

        $first = $orders->first();
        $second = $orders->last();

        $this->actingAs($patient)->get('/patient/orders/' . $first->id)
            ->assertOk()
            ->assertSee($first->code)
            ->assertDontSee($second->code)
            ->assertSee(number_format((float) $first->total, 2));
    }

    public function test_order_details_are_not_reachable_by_another_patient(): void
    {
        $ahmed = User::where('email', 'ahmed@dawaa.local')->firstOrFail();
        $sara = User::where('email', 'sara@dawaa.local')->firstOrFail();
        $order = Order::where('patient_id', $ahmed->id)->firstOrFail();

        $this->actingAs($sara)->get('/patient/orders/' . $order->id)->assertForbidden();
    }

    public function test_doctor_record_page_shows_the_selected_patient(): void
    {
        $doctor = User::where('license_no', '88402')->firstOrFail();
        $sara = User::where('email', 'sara@dawaa.local')->firstOrFail();

        $this->actingAs($doctor)->get('/doctor/patients/' . $sara->id)
            ->assertOk()
            ->assertSee('سارة محمد المنصور')
            ->assertSee('01112345678')
            ->assertDontSee('1098****32')
            ->assertDontSee('ORD-9304');
    }
}

<?php

namespace Tests\Feature;

use App\Models\Medicine;
use App\Models\Order;
use App\Models\PharmacyStock;
use App\Models\Prescription;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class WorkflowTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
    }

    public function test_patient_creates_order_and_stock_is_reserved(): void
    {
        $patient = User::where('email', 'ahmed@dawaa.local')->first();
        $medicine = Medicine::where('name_ar', 'بنادول إكسترا أحمر')->first();
        $stock = PharmacyStock::where('medicine_id', $medicine->id)->orderByDesc('quantity')->first();
        $before = $stock->quantity;

        $response = $this->actingAs($patient)->post('/patient/orders', [
            'medicine_id' => $medicine->id,
            'pharmacy_id' => $stock->pharmacy_id,
            'quantity' => 2,
            'fulfillment' => 'delivery',
            'payment_method' => 'cash',
            'recipient_name' => 'أحمد عبد الله عبد الرحمن',
            'recipient_phone' => '01012345678',
            'recipient_address' => 'المنصورة، حي الجامعة',
        ]);

        $order = Order::where('patient_id', $patient->id)->latest('id')->first();
        $response->assertRedirect(route('patient.orders.show', $order));
        $this->assertSame('new', $order->status);
        $this->assertSame($before - 2, $stock->fresh()->quantity);
        $this->assertDatabaseHas('order_items', ['order_id' => $order->id, 'quantity' => 2]);
        $this->assertDatabaseHas('order_status_history', ['order_id' => $order->id, 'status' => 'new']);
    }

    public function test_order_rejected_when_stock_is_short(): void
    {
        $patient = User::where('email', 'ahmed@dawaa.local')->first();
        $stock = PharmacyStock::where('quantity', '>', 0)->where('quantity', '<', 20)->first();

        $this->actingAs($patient)->post('/patient/orders', [
            'medicine_id' => $stock->medicine_id,
            'pharmacy_id' => $stock->pharmacy_id,
            'quantity' => 20,
            'fulfillment' => 'pickup',
            'payment_method' => 'cash',
        ])->assertSessionHasErrors('quantity');
    }

    public function test_pharmacy_cannot_skip_statuses_and_owns_only_its_orders(): void
    {
        $pharmacyUser = User::where('email', 'shifa@dawaa.local')->first();
        $order = Order::where('pharmacy_id', $pharmacyUser->pharmacy->id)->where('status', 'new')->first();

        $this->actingAs($pharmacyUser)->patch("/pharmacy/orders/{$order->id}/status", ['status' => 'ready'])
            ->assertSessionHas('error');
        $this->assertSame('new', $order->fresh()->status);

        $this->actingAs($pharmacyUser)->patch("/pharmacy/orders/{$order->id}/status", ['status' => 'review'])
            ->assertSessionHas('status');
        $this->assertSame('review', $order->fresh()->status);

        $otherPharmacy = User::where('email', 'rahma@dawaa.local')->first();
        $foreign = Order::where('pharmacy_id', '!=', $otherPharmacy->pharmacy->id)->first();
        $this->actingAs($otherPharmacy)->patch("/pharmacy/orders/{$foreign->id}/status", ['status' => 'review'])
            ->assertForbidden();
    }

    public function test_doctor_issues_prescription_and_allergy_guard_blocks_it(): void
    {
        $doctor = User::where('email', 'd.mohamed@dawaa.local')->first();
        $patient = User::where('email', 'ahmed@dawaa.local')->first();

        $this->actingAs($doctor)->post("/doctor/patients/{$patient->id}/prescriptions", [
            'diagnosis' => 'التهاب حاد في الجيوب الأنفية',
            'medicine_name' => 'بنادول إكسترا أحمر',
            'dose' => 'قرص كل 8 ساعات',
            'duration' => '5 أيام (أو حتى زوال الأعراض)',
            'instructions' => 'بعد الأكل',
        ])->assertSessionHas('status');

        $rx = Prescription::where('patient_id', $patient->id)->latest('id')->first();
        $this->assertSame('sent', $rx->status);
        $this->assertDatabaseHas('prescription_items', ['prescription_id' => $rx->id]);

        $count = Prescription::count();

        $this->actingAs($doctor)->post("/doctor/patients/{$patient->id}/prescriptions", [
            'diagnosis' => 'التهاب حاد في الجيوب الأنفية',
            'medicine_name' => 'أوجمنتين 1 جم',
            'dose' => 'قرص كل 12 ساعة',
            'duration' => '7 أيام',
        ])->assertSessionHas('error');

        $this->assertSame($count, Prescription::count());
    }

    public function test_admin_creates_a_user_and_suspends_them(): void
    {
        $admin = User::where('email', 'admin@dawaa.local')->first();

        $this->actingAs($admin)->post('/admin/users', [
            'name' => 'د. كريم حسن',
            'role' => 'doctor',
            'email' => 'k.karim@dawaa.local',
            'phone' => '01555555555',
            'license_no' => '90011',
            'password' => 'Dawaa@2026',
            'status' => 'active',
        ])->assertSessionHas('status');

        $user = User::where('email', 'k.karim@dawaa.local')->first();
        $this->assertNotNull($user);
        $this->assertNotNull($user->doctor);

        $this->actingAs($admin)->patch("/admin/users/{$user->id}/status", ['status' => 'suspended'])
            ->assertSessionHas('status');
        $this->assertSame('suspended', $user->fresh()->status);
    }
}

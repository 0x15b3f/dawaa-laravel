<?php

namespace Database\Seeders;

use App\Models\Doctor;
use App\Models\Medicine;
use App\Models\Notification;
use App\Models\Order;
use App\Models\PatientAddress;
use App\Models\PatientProfile;
use App\Models\Pharmacy;
use App\Models\PharmacyStock;
use App\Models\Prescription;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $password = Hash::make('Dawaa@2026');

        $admin = User::create([
            'name' => 'إدارة منصة دوائي', 'email' => 'admin@dawaa.local', 'phone' => '01000000001',
            'license_no' => 'DW-0001', 'password' => $password, 'role' => 'admin', 'status' => 'active',
        ]);

        $doctorUser = User::create([
            'name' => 'د. محمد مصطفى', 'email' => 'd.mohamed@dawaa.local', 'phone' => '01000000002',
            'license_no' => '88402', 'password' => $password, 'role' => 'doctor', 'status' => 'active',
        ]);
        Doctor::create([
            'user_id' => $doctorUser->id, 'specialty' => 'الباطنة العامة',
            'clinic_name' => 'عيادة دوائي التخصصية - المنصورة', 'bio' => 'استشاري باطنة، خبرة 15 سنة.',
            'consultation_fee' => 250,
        ]);

        $doctorUser2 = User::create([
            'name' => 'د. نورهان الشريف', 'email' => 'd.nourhan@dawaa.local', 'phone' => '01000000003',
            'license_no' => '88403', 'password' => $password, 'role' => 'doctor', 'status' => 'active',
        ]);
        Doctor::create([
            'user_id' => $doctorUser2->id, 'specialty' => 'طب الأطفال',
            'clinic_name' => 'عيادة دوائي التخصصية - القاهرة', 'bio' => 'أخصائية أطفال وحديثي الولادة.',
            'consultation_fee' => 300,
        ]);

        $pharmacyUser = User::create([
            'name' => 'صيدلية الشفاء الحديثة', 'email' => 'shifa@dawaa.local', 'phone' => '01234567890',
            'license_no' => 'PH-4491', 'password' => $password, 'role' => 'pharmacy', 'status' => 'active',
        ]);
        $pharmacy = Pharmacy::create([
            'user_id' => $pharmacyUser->id, 'name' => 'صيدلية الشفاء الحديثة', 'city' => 'المنصورة',
            'area' => 'حي الجامعة', 'address' => 'شارع الجمهورية، أمام مستشفى المنصورة العام',
            'phone' => '01234567890', 'delivery_fee' => 25, 'is_open' => true, 'rating' => 4.8,
        ]);

        $pharmacyUser2 = User::create([
            'name' => 'صيدلية الرحمة', 'email' => 'rahma@dawaa.local', 'phone' => '01234567891',
            'license_no' => 'PH-4492', 'password' => $password, 'role' => 'pharmacy', 'status' => 'active',
        ]);
        $pharmacy2 = Pharmacy::create([
            'user_id' => $pharmacyUser2->id, 'name' => 'صيدلية الرحمة', 'city' => 'القاهرة',
            'area' => 'مدينة نصر', 'address' => 'شارع عباس العقاد، بجوار محطة المترو',
            'phone' => '01234567891', 'delivery_fee' => 20, 'is_open' => true, 'rating' => 4.5,
        ]);

        $patient = User::create([
            'name' => 'أحمد عبد الله عبد الرحمن', 'email' => 'ahmed@dawaa.local', 'phone' => '01012345678',
            'password' => $password, 'role' => 'patient', 'status' => 'active',
        ]);
        PatientProfile::create([
            'user_id' => $patient->id, 'birth_date' => '1992-04-18', 'gender' => 'male', 'blood_type' => 'O+',
            'allergies' => 'حساسية من الأموكسيسيلين (Amoxicillin) والبنسلين.',
            'chronic_conditions' => 'ارتفاع ضغط الدم الخفيف.', 'city' => 'المنصورة', 'area' => 'حي الجامعة',
        ]);
        PatientAddress::create([
            'user_id' => $patient->id, 'label' => 'المنزل', 'address' => 'المنصورة، حي الجامعة، شارع أحمد ماهر، عمارة 12، الدور الثالث',
            'phone' => '01012345678', 'is_default' => true,
        ]);
        PatientAddress::create([
            'user_id' => $patient->id, 'label' => 'العمل', 'address' => 'المنصورة، شارع الجيش، برج النيل، الدور الخامس',
            'phone' => '01012345678', 'is_default' => false,
        ]);

        $patient2 = User::create([
            'name' => 'سارة محمد المنصور', 'email' => 'sara@dawaa.local', 'phone' => '01112345678',
            'password' => $password, 'role' => 'patient', 'status' => 'active',
        ]);
        PatientProfile::create([
            'user_id' => $patient2->id, 'birth_date' => '1998-09-02', 'gender' => 'female', 'blood_type' => 'A+',
            'allergies' => 'لا يوجد', 'chronic_conditions' => 'لا يوجد', 'city' => 'القاهرة', 'area' => 'مدينة نصر',
        ]);

        $patient3 = User::create([
            'name' => 'محمود عبد العزيز إبراهيم', 'email' => 'mahmoud@dawaa.local', 'phone' => '01512345678',
            'password' => $password, 'role' => 'patient', 'status' => 'active',
        ]);
        PatientProfile::create([
            'user_id' => $patient3->id, 'birth_date' => '1985-01-25', 'gender' => 'male', 'blood_type' => 'B+',
            'allergies' => 'حساسية موسمية من الأتربة.', 'chronic_conditions' => 'سكري من النوع الثاني.',
            'city' => 'الإسكندرية', 'area' => 'سموحة',
        ]);

        $medicines = [
            ['أوجمنتين 1 جم', 'Augmentin 1g', 'مضاد حيوي', 'أقراص', '1 جم', 96.50, true, 'يُصرف بوصفة طبية فقط. ممنوع عند حساسية البنسلين.'],
            ['بنادول إكسترا أحمر', 'Panadol Extra', 'مسكنات', 'أقراص', '500 مجم + 65 مجم', 38.00, false, null],
            ['أوميبرازول 20 ملغ', 'Omeprazole 20mg', 'أمراض مزمنة / هضمي', 'كبسولات', '20 مجم', 52.00, false, null],
            ['كونجستال أقراص', 'Congestal', 'جهاز تنفسي وحساسية', 'أقراص', '500 مجم', 30.00, false, 'قد يسبب النعاس.'],
            ['فيتامين د3 (50,000 وحدة)', 'Vitamin D3', 'فيتامينات', 'كبسولات', '50000 وحدة', 75.00, false, null],
            ['كلاريتين 10 ملغ', 'Claritine 10mg', 'جهاز تنفسي وحساسية', 'أقراص', '10 مجم', 60.00, false, null],
            ['فنتولين بخاخ', 'Ventolin Inhaler', 'جهاز تنفسي وحساسية', 'بخاخ', '100 ميكروجرام', 88.00, true, 'يُصرف بوصفة طبية.'],
            ['ميتفورمين 850 ملغ', 'Metformin 850mg', 'أمراض مزمنة / هضمي', 'أقراص', '850 مجم', 45.00, true, 'يُصرف بوصفة طبية لمرضى السكري.'],
            ['أملوديبين 5 ملغ', 'Amlodipine 5mg', 'أمراض مزمنة / هضمي', 'أقراص', '5 مجم', 40.00, true, 'يُصرف بوصفة طبية لضغط الدم.'],
            ['شراب كوفيديكس', 'Cofedex Syrup', 'جهاز تنفسي وحساسية', 'شراب', '120 مل', 34.00, false, null],
            ['سيتال 500 ملغ', 'Cetal 500mg', 'مسكنات', 'أقراص', '500 مجم', 22.00, false, null],
            ['زيثروماكس 500 ملغ', 'Zithromax 500mg', 'مضاد حيوي', 'أقراص', '500 مجم', 120.00, true, 'يُصرف بوصفة طبية.'],
        ];

        $created = [];
        foreach ($medicines as $row) {
            $created[] = Medicine::create([
                'name_ar' => $row[0], 'name_en' => $row[1], 'barcode' => '628' . random_int(100000000, 999999999),
                'category' => $row[2], 'form' => $row[3], 'strength' => $row[4], 'price' => $row[5],
                'requires_prescription' => $row[6], 'warning' => $row[7],
                'description' => 'دواء معتمد مسجل في هيئة الدواء المصرية.',
            ]);
        }

        $seedQuantities = [40, 12, 60, 0, 8, 90, 30, 6, 55, 25, 14, 100];

        foreach ([$pharmacy, $pharmacy2] as $ph) {
            foreach ($created as $i => $medicine) {
                $quantity = $seedQuantities[$i % count($seedQuantities)];
                PharmacyStock::create([
                    'pharmacy_id' => $ph->id, 'medicine_id' => $medicine->id,
                    'price' => $medicine->price + ($i % 3) * 2.5, 'quantity' => $quantity,
                    'is_available' => $quantity > 0,
                ]);
            }
        }

        $order1 = Order::create([
            'patient_id' => $patient->id, 'pharmacy_id' => $pharmacy->id, 'fulfillment' => 'delivery',
            'payment_method' => 'cash', 'status' => 'delivered', 'subtotal' => 134.50, 'delivery_fee' => 25,
            'total' => 159.50, 'recipient_name' => $patient->name, 'recipient_phone' => $patient->phone,
            'recipient_address' => 'المنصورة، حي الجامعة، شارع أحمد ماهر، عمارة 12',
        ]);
        $order1->items()->createMany([
            ['medicine_id' => $created[1]->id, 'medicine_name' => $created[1]->name_ar, 'quantity' => 1, 'unit_price' => 38.00, 'line_total' => 38.00],
            ['medicine_id' => $created[2]->id, 'medicine_name' => $created[2]->name_ar, 'quantity' => 1, 'unit_price' => 52.00, 'line_total' => 52.00],
            ['medicine_id' => $created[9]->id, 'medicine_name' => $created[9]->name_ar, 'quantity' => 1, 'unit_price' => 34.00, 'line_total' => 34.00],
        ]);
        foreach ([['new', 'تم إنشاء الطلب'], ['review', 'تم قبول الطلب وبدء التحضير'], ['preparing', 'جاري تجهيز الأدوية'], ['ready', 'جاهز للتسليم'], ['delivered', 'تم تسليم الطلب']] as [$st, $note]) {
            $order1->history()->create(['status' => $st, 'note' => $note, 'created_by' => $pharmacyUser->id]);
        }

        $order2 = Order::create([
            'patient_id' => $patient->id, 'pharmacy_id' => $pharmacy2->id, 'fulfillment' => 'pickup',
            'payment_method' => 'online', 'status' => 'preparing', 'subtotal' => 120.00, 'delivery_fee' => 0,
            'total' => 120.00, 'recipient_name' => $patient->name, 'recipient_phone' => $patient->phone,
        ]);
        $order2->items()->create([
            'medicine_id' => $created[11]->id, 'medicine_name' => $created[11]->name_ar, 'quantity' => 1, 'unit_price' => 120.00, 'line_total' => 120.00,
        ]);
        foreach ([['new', 'تم إنشاء الطلب'], ['review', 'تم قبول الطلب للمراجعة'], ['preparing', 'جاري التجهيز']] as [$st, $note]) {
            $order2->history()->create(['status' => $st, 'note' => $note, 'created_by' => $pharmacyUser2->id]);
        }

        $order3 = Order::create([
            'patient_id' => $patient2->id, 'pharmacy_id' => $pharmacy->id, 'fulfillment' => 'delivery',
            'payment_method' => 'cash', 'status' => 'new', 'subtotal' => 75.00, 'delivery_fee' => 25,
            'total' => 100.00, 'recipient_name' => $patient2->name, 'recipient_phone' => $patient2->phone,
            'recipient_address' => 'القاهرة، مدينة نصر، شارع مصطفى النحاس',
        ]);
        $order3->items()->create([
            'medicine_id' => $created[4]->id, 'medicine_name' => $created[4]->name_ar, 'quantity' => 1, 'unit_price' => 75.00, 'line_total' => 75.00,
        ]);
        $order3->history()->create(['status' => 'new', 'note' => 'تم إنشاء الطلب', 'created_by' => $patient2->id]);

        $rx1 = Prescription::create([
            'doctor_id' => $doctorUser->id, 'patient_id' => $patient->id,
            'diagnosis' => 'التهاب حاد في الجيوب الأنفية', 'notes' => 'راحة تامة وشرب سوائل دافئة.', 'status' => 'sent',
        ]);
        $rx1->items()->createMany([
            ['medicine_id' => $created[0]->id, 'medicine_name' => $created[0]->name_ar, 'dose' => 'قرص كل 12 ساعة', 'duration' => '7 أيام', 'instructions' => 'بعد الأكل.'],
            ['medicine_id' => $created[3]->id, 'medicine_name' => $created[3]->name_ar, 'dose' => 'قرص كل 8 ساعات', 'duration' => '5 أيام', 'instructions' => 'عند الحاجة.'],
        ]);

        $rx2 = Prescription::create([
            'doctor_id' => $doctorUser2->id, 'patient_id' => $patient3->id,
            'diagnosis' => 'متابعة روتينية / استشارة عامة', 'notes' => 'مراجعة بعد أسبوعين.', 'status' => 'ready',
        ]);
        $rx2->items()->create([
            'medicine_id' => $created[7]->id, 'medicine_name' => $created[7]->name_ar, 'dose' => 'قرص مرتين يومياً', 'duration' => '30 يوماً (علاج شهري)', 'instructions' => 'مع الطعام.',
        ]);

        $notifications = [
            ['تم قبول طلبك وبدء التحضير', 'صيدلية الشفاء الحديثة بدأت تجهيز طلبك #' . $order1->code . '.', 'order'],
            ['تم تسليم شحنة الأدوية بنجاح', 'تم تسليم الطلب #' . $order1->code . ' وتأكيد الاستلام.', 'order'],
            ['تم اعتماد مطابقة الوصفة الطبية', 'الوصفة ' . $rx1->code . ' تمت مطابقتها من الصيدلي.', 'prescription'],
            ['تذكير بموعد تجديد مخزون الدواء', 'متبقي 5 أيام على انتهاء علبة أوميبرازول 20 ملغ.', 'reminder'],
        ];
        foreach ($notifications as $n) {
            Notification::create([
                'user_id' => $patient->id, 'title' => $n[0], 'body' => $n[1], 'kind' => $n[2],
                'read_at' => null,
            ]);
        }
        Notification::create([
            'user_id' => $pharmacyUser->id, 'title' => 'طلب جديد بانتظار المراجعة',
            'body' => 'يوجد طلب جديد من ' . $patient2->name . '.', 'kind' => 'order',
        ]);
        Notification::create([
            'user_id' => $doctorUser->id, 'title' => 'وصفة جديدة تم إرسالها للصيدلية',
            'body' => 'الوصفة ' . $rx1->code . ' للمريض ' . $patient->name . '.', 'kind' => 'prescription',
        ]);
    }
}

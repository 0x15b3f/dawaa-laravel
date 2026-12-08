<?php

namespace App\Http\Controllers\Doctor;

use App\Http\Controllers\Controller;
use App\Models\Medicine;
use App\Models\Notification;
use App\Models\Prescription;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PatientController extends Controller
{
    public function index(Request $request)
    {
        $term = trim((string) $request->query('q'));

        $patients = User::where('role', 'patient')
            ->with('patientProfile')
            ->when($term, fn ($q) => $q->where(fn ($w) => $w
                ->where('name', 'like', "%{$term}%")
                ->orWhere('phone', 'like', "%{$term}%")
                ->orWhere('email', 'like', "%{$term}%")))
            ->orderBy('name')
            ->paginate(10)
            ->withQueryString();

        return view('pages.doctor-patients', ['patients' => $patients, 'term' => $term]);
    }

    public function record(Request $request, User $patient)
    {
        abort_unless($patient->role === 'patient', 404);

        $prescriptions = $patient->prescriptionsAsPatient()->with(['doctor', 'items'])->latest()->get();

        return view('pages.doctor-medical-record', [
            'patient' => $patient->load('patientProfile'),
            'prescriptions' => $prescriptions,
            'orders' => $patient->orders()->with(['pharmacy', 'items'])->latest()->take(5)->get(),
            'medicines' => Medicine::orderBy('name_ar')->get(),
            'diagnoses' => [
                'التهاب حاد في الجيوب الأنفية',
                'متابعة روتينية / استشارة عامة',
                'ارتجاع المريء الخفيف (10 أيام)',
                'ارتفاع ضغط الدم - متابعة',
            ],
            'durations' => ['5 أيام (أو حتى زوال الأعراض)', '7 أيام', '14 يوماً', '30 يوماً (علاج شهري)'],
        ]);
    }

    public function storePrescription(Request $request, User $patient)
    {
        abort_unless($patient->role === 'patient', 404);

        $data = $request->validate([
            'diagnosis' => ['required', 'string', 'max:190'],
            'medicine_name' => ['required', 'string', 'max:160'],
            'medicine_id' => ['nullable', 'exists:medicines,id'],
            'dose' => ['required', 'string', 'max:120'],
            'duration' => ['required', 'string', 'max:80'],
            'instructions' => ['nullable', 'string', 'max:500'],
            'notes' => ['nullable', 'string', 'max:500'],
        ], [], [
            'diagnosis' => 'التشخيص', 'medicine_name' => 'الدواء', 'dose' => 'الجرعة',
            'duration' => 'المدة', 'instructions' => 'تعليمات الاستخدام',
        ]);

        $allergies = mb_strtolower((string) $patient->patientProfile?->allergies);
        $name = mb_strtolower($data['medicine_name']);
        $blocked = $allergies !== '' && ! str_contains($allergies, 'لا يوجد')
            && (str_contains($name, 'أوجمنتين') || str_contains($name, 'augmentin') || str_contains($name, 'أموكسيسيلين') || str_contains($name, 'amoxicillin'))
            && (str_contains($allergies, 'أموكسيسيلين') || str_contains($allergies, 'amoxicillin') || str_contains($allergies, 'بنسلين'));

        if ($blocked) {
            return back()->withInput()->with('error', 'تم إيقاف الوصفة: الدواء محظور بسبب الحساسية المسجلة للمريض.');
        }

        $prescription = DB::transaction(function () use ($request, $patient, $data) {
            $rx = Prescription::create([
                'doctor_id' => $request->user()->id,
                'patient_id' => $patient->id,
                'diagnosis' => $data['diagnosis'],
                'notes' => $data['notes'] ?? null,
                'status' => 'sent',
            ]);

            $rx->items()->create([
                'medicine_id' => $data['medicine_id'] ?? null,
                'medicine_name' => $data['medicine_name'],
                'dose' => $data['dose'],
                'duration' => $data['duration'],
                'instructions' => $data['instructions'] ?? null,
            ]);

            Notification::create([
                'user_id' => $patient->id,
                'title' => 'وصفة طبية جديدة',
                'body' => 'أصدر ' . $request->user()->name . ' وصفة ' . $rx->code . ' وأرسلها للصيدلية.',
                'kind' => 'prescription',
            ]);

            return $rx;
        });

        return redirect()->route('doctor.patients.record', $patient)
            ->with('status', 'تم حفظ الوصفة ' . $prescription->code . ' وإرسالها للصيدلية.');
    }
}

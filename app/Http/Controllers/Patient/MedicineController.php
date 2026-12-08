<?php

namespace App\Http\Controllers\Patient;

use App\Http\Controllers\Controller;
use App\Models\Medicine;
use Illuminate\Http\Request;

class MedicineController extends Controller
{
    public function search(Request $request)
    {
        $term = trim((string) $request->query('q'));
        $category = $request->query('category');
        $rxOnly = $request->boolean('rx');

        $medicines = Medicine::query()
            ->search($term)
            ->when($category, fn ($q) => $q->where('category', $category))
            ->when($rxOnly, fn ($q) => $q->where('requires_prescription', true))
            ->orderBy('name_ar')
            ->paginate(12)
            ->withQueryString();

        return view('pages.patient-search', [
            'medicines' => $medicines,
            'term' => $term,
            'category' => $category,
            'rxOnly' => $rxOnly,
            'categories' => Medicine::query()->whereNotNull('category')->distinct()->orderBy('category')->pluck('category'),
        ]);
    }

    public function show(Request $request, ?Medicine $medicine = null)
    {
        $medicine ??= Medicine::orderBy('id')->first();
        abort_unless($medicine, 404);

        $stocks = $medicine->stocks()->with('pharmacy')->where('is_available', true)
            ->where('quantity', '>', 0)->orderBy('price')->take(6)->get();

        return view('pages.medicine-details', [
            'medicine' => $medicine,
            'stocks' => $stocks,
            'related' => Medicine::where('category', $medicine->category)->whereKeyNot($medicine->id)->take(4)->get(),
        ]);
    }
}

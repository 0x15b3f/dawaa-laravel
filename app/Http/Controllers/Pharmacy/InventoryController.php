<?php

namespace App\Http\Controllers\Pharmacy;

use App\Http\Controllers\Controller;
use App\Models\Medicine;
use App\Models\PharmacyStock;
use Illuminate\Http\Request;

class InventoryController extends Controller
{
    public function index(Request $request)
    {
        $pharmacy = $request->user()->pharmacy;
        abort_unless($pharmacy, 404);

        $term = trim((string) $request->query('q'));
        $status = $request->query('status');

        $stocks = $pharmacy->stocks()->with('medicine')
            ->when($term, fn ($q) => $q->whereHas('medicine', fn ($m) => $m->search($term)))
            ->when($status === 'low', fn ($q) => $q->where('quantity', '>', 0)->where('quantity', '<=', 10))
            ->when($status === 'out', fn ($q) => $q->where(fn ($w) => $w->where('quantity', '<=', 0)->orWhere('is_available', false)))
            ->when($status === 'available', fn ($q) => $q->where('quantity', '>', 10)->where('is_available', true))
            ->paginate(12)->withQueryString();

        return view('pages.pharmacy-inventory', [
            'pharmacy' => $pharmacy,
            'stocks' => $stocks,
            'term' => $term,
            'status' => $status,
            'medicines' => Medicine::orderBy('name_ar')->get(),
            'categories' => Medicine::query()->whereNotNull('category')->distinct()->orderBy('category')->pluck('category'),
            'lowCount' => $pharmacy->stocks()->where('quantity', '>', 0)->where('quantity', '<=', 10)->count(),
            'outCount' => $pharmacy->stocks()->where('quantity', '<=', 0)->count(),
        ]);
    }

    public function store(Request $request)
    {
        $pharmacy = $request->user()->pharmacy;
        abort_unless($pharmacy, 404);

        $data = $request->validate([
            'name_ar' => ['required', 'string', 'max:120'],
            'name_en' => ['nullable', 'string', 'max:120'],
            'barcode' => ['nullable', 'string', 'max:40'],
            'category' => ['required', 'string', 'max:60'],
            'form' => ['nullable', 'string', 'max:40'],
            'price' => ['required', 'numeric', 'min:0', 'max:100000'],
            'quantity' => ['required', 'integer', 'min:0', 'max:100000'],
            'requires_prescription' => ['nullable', 'boolean'],
        ], [], [
            'name_ar' => 'الاسم التجاري', 'category' => 'الفئة', 'price' => 'سعر البيع', 'quantity' => 'الكمية',
        ]);

        $medicine = Medicine::firstOrCreate(
            ['name_ar' => $data['name_ar']],
            [
                'name_en' => $data['name_en'] ?? null,
                'barcode' => $data['barcode'] ?? null,
                'category' => $data['category'],
                'form' => $data['form'] ?? null,
                'price' => $data['price'],
                'requires_prescription' => $request->boolean('requires_prescription'),
            ]
        );

        PharmacyStock::updateOrCreate(
            ['pharmacy_id' => $pharmacy->id, 'medicine_id' => $medicine->id],
            ['price' => $data['price'], 'quantity' => $data['quantity'], 'is_available' => $data['quantity'] > 0]
        );

        return back()->with('status', 'تم إضافة «' . $medicine->name_ar . '» إلى مخزون الصيدلية.');
    }

    public function update(Request $request, PharmacyStock $stock)
    {
        $pharmacy = $request->user()->pharmacy;
        abort_unless($pharmacy && $stock->pharmacy_id === $pharmacy->id, 403);

        $data = $request->validate([
            'price' => ['required', 'numeric', 'min:0', 'max:100000'],
            'quantity' => ['required', 'integer', 'min:0', 'max:100000'],
        ], [], ['price' => 'سعر البيع', 'quantity' => 'الكمية']);

        $stock->update([
            'price' => $data['price'],
            'quantity' => $data['quantity'],
            'is_available' => $data['quantity'] > 0,
        ]);

        return back()->with('status', 'تم تحديث بيانات «' . $stock->medicine->name_ar . '».');
    }
}

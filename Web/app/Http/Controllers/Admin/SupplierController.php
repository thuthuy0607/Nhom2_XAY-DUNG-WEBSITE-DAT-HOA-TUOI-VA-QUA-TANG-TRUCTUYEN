<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Supplier;
use App\Services\ActivityLogger;
use Illuminate\Http\Request;

class SupplierController extends Controller
{
    public function index(Request $request)
    {
        $query = Supplier::withTrashed()->withCount('stockImports');

        if ($request->filled('keyword')) {
            $kw = $request->keyword;
            $query->where(function ($q) use ($kw) {
                $q->where('name', 'like', "%{$kw}%")
                  ->orWhere('code', 'like', "%{$kw}%")
                  ->orWhere('phone', 'like', "%{$kw}%");
            });
        }

        if ($request->filled('status')) {
            if ($request->status === 'trashed') {
                $query->onlyTrashed();
            } else {
                $query->whereNull('deleted_at')->where('status', $request->status);
            }
        }

        $suppliers = $query->orderBy('id', 'desc')->paginate(12)->withQueryString();

        return view('admin.suppliers.index', compact('suppliers'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'code' => 'required|string|max:50|unique:suppliers,code',
            'name' => 'required|string|max:255',
            'contact_person' => 'nullable|string|max:150',
            'phone' => 'nullable|string|max:20',
            'email' => 'nullable|email|max:150',
            'address' => 'nullable|string|max:500',
            'notes' => 'nullable|string|max:1000',
            'status' => 'required|in:active,inactive',
        ]);

        $supplier = Supplier::create([
            'code' => strtoupper(trim($request->code)),
            'name' => $request->name,
            'contact_person' => $request->contact_person,
            'phone' => $request->phone,
            'email' => $request->email,
            'address' => $request->address,
            'notes' => $request->notes,
            'status' => $request->status,
        ]);

        ActivityLogger::log(
            'supplier.create',
            'Supplier',
            $supplier->id,
            $supplier->code,
            null,
            $supplier->only(['code', 'name', 'phone', 'status']),
            'Thêm nhà cung cấp mới'
        );

        return back()->with('success', 'Đã thêm nhà cung cấp "' . $supplier->name . '" thành công!');
    }

    public function update(Request $request, int $id)
    {
        $supplier = Supplier::withTrashed()->findOrFail($id);

        $request->validate([
            'name' => 'required|string|max:255',
            'contact_person' => 'nullable|string|max:150',
            'phone' => 'nullable|string|max:20',
            'email' => 'nullable|email|max:150',
            'address' => 'nullable|string|max:500',
            'notes' => 'nullable|string|max:1000',
            'status' => 'required|in:active,inactive',
        ]);

        $before = $supplier->only(['name', 'contact_person', 'phone', 'email', 'address', 'status']);

        $supplier->update($request->only([
            'name', 'contact_person', 'phone', 'email', 'address', 'notes', 'status',
        ]));

        ActivityLogger::log(
            'supplier.update',
            'Supplier',
            $supplier->id,
            $supplier->code,
            $before,
            $supplier->only(['name', 'contact_person', 'phone', 'email', 'address', 'status']),
            'Cập nhật nhà cung cấp'
        );

        return back()->with('success', 'Đã cập nhật nhà cung cấp "' . $supplier->name . '"!');
    }

    public function destroy(int $id)
    {
        $supplier = Supplier::findOrFail($id);
        $supplier->delete();

        ActivityLogger::log(
            'supplier.delete',
            'Supplier',
            $supplier->id,
            $supplier->code,
            ['deleted_at' => null],
            ['deleted_at' => now()->toDateTimeString()],
            'Ẩn / xóa mềm nhà cung cấp'
        );

        return back()->with('success', 'Đã ẩn nhà cung cấp "' . $supplier->name . '".');
    }

    public function restore(int $id)
    {
        $supplier = Supplier::onlyTrashed()->findOrFail($id);
        $supplier->restore();

        ActivityLogger::log(
            'supplier.restore',
            'Supplier',
            $supplier->id,
            $supplier->code,
            ['deleted_at' => 'trashed'],
            ['deleted_at' => null],
            'Khôi phục nhà cung cấp'
        );

        return back()->with('success', 'Đã khôi phục nhà cung cấp "' . $supplier->name . '".');
    }
}

<?php

namespace App\Http\Controllers;

use App\Models\Supplier;
use Illuminate\Http\Request;
use App\Traits\LogsActivity;

class SupplierController extends Controller
{
    use LogsActivity;

    public function index(Request $request)
    {
        $search = $request->search;

        $suppliers = Supplier::when($search, function ($query) use ($search) {

            $query->where('supplier_name', 'like', "%{$search}%")
                  ->orWhere('phone', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%");

        })
        ->latest()
        ->paginate(10)
        ->withQueryString();

        return view('suppliers.index', compact('suppliers', 'search'));
    }

    public function create()
    {
        return view('suppliers.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'supplier_name' => 'required|string|max:255',
            'contact_person' => 'nullable|string|max:255',
            'phone' => 'required|string|max:30',
            'email' => 'nullable|email|max:255',
            'address' => 'nullable|string',
        ]);

        $supplier = Supplier::create($validated);

$this->logActivity(
    'Created',
    'Suppliers',
    'Created a new supplier: ' . $supplier->supplier_name,
    null,
    $supplier->only([
        'supplier_name',
        'contact_person',
        'phone',
        'email',
        'address'
    ])
);

        return redirect()->route('suppliers.index')
            ->with('success', 'Supplier added successfully!');
    }

    public function edit(Supplier $supplier)
    {
        return view('suppliers.edit', compact('supplier'));
    }

    public function update(Request $request, Supplier $supplier)
    {
        $validated = $request->validate([
            'supplier_name' => 'required|string|max:255',
            'contact_person' => 'nullable|string|max:255',
            'phone' => 'required|string|max:30',
            'email' => 'nullable|email|max:255',
            'address' => 'nullable|string',
            'status' => 'required|boolean',
        ]);

        $oldValues = $supplier->only([
    'supplier_name',
    'contact_person',
    'phone',
    'email',
    'address',
    'status'
]);

        $supplier->update($validated);


        $this->logActivity(
    'Updated',
    'Suppliers',
    'Updated supplier: ' . $supplier->supplier_name,
    $oldValues,
    $supplier->fresh()->only([
        'supplier_name',
        'contact_person',
        'phone',
        'email',
        'address',
        'status'
    ])
);

        return redirect()->route('suppliers.index')
            ->with('success', 'Supplier updated successfully!');
    }

   public function destroy(Supplier $supplier)
{
    // Check whether this supplier is used in stock batches
    if ($supplier->stockBatches()->exists()) {
        return redirect()
            ->route('suppliers.index')
            ->with('error', 'This supplier is already assigned to stock records and cannot be deleted.');
    }

    $oldValues = $supplier->only([
        'supplier_name',
        'contact_person',
        'phone',
        'email',
        'address',
        'status'
    ]);

    $supplierName = $supplier->supplier_name;

    $supplier->delete();

    $this->logActivity(
        'Deleted',
        'Suppliers',
        'Deleted supplier: ' . $supplierName,
        $oldValues,
        null
    );

    return redirect()
        ->route('suppliers.index')
        ->with('success', 'Supplier deleted successfully!');
}
}

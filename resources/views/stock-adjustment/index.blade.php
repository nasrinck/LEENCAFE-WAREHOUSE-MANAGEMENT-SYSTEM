@extends('layouts.warehouse')

@section('content')

<div class="container-fluid">

    {{-- Page Heading --}}
    <div class="mb-4">
        <h2 class="fw-bold mb-1">Stock Adjustment</h2>
        <!--
        <p class="text-muted mb-0">
            Increase or decrease the available stock of your products.
        </p>
-->
    </div>
<!--
    {{-- Success Message --}}
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif
-->
    {{-- Validation Errors --}}
    @if($errors->any())
        <div class="alert alert-danger">
            <strong>Please check the following:</strong>
            <ul class="mb-0 mt-2">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- Stock Adjustment Form --}}
    <div class="card shadow-sm border-0 mb-4">
        <!--

        <div class="card-header bg-white py-3">
            <h5 class="mb-0 fw-bold">Add Stock Adjustment</h5>
        </div>
-->
        <div class="card-body">

            <form id="stockAdjustmentForm"
      action="{{ route('stock-adjustment.store') }}"
      method="POST">
                @csrf

                {{-- Date and Adjustment Type --}}
                <div class="row mb-2">

                    <div class="col-md-3">
                        <label class="form-label fw-semibold">
                            Adjustment Date
                        </label>

                        <input type="date"
       name="adjustment_date"
       id="adjustment_date"
       class="form-control"
       value="{{ old('adjustment_date', date('Y-m-d')) }}"
       required>
                    </div>

                    <div class="col-md-3">
                        <label class="form-label fw-semibold">
                            Adjustment Type
                        </label>

                        <select
                            name="adjustment_type"
                            id="adjustmentType"
                            class="form-select"
                            required>

                            <option value="">Select Type</option>

                            <option value="increase"
                                {{ old('adjustment_type') == 'increase' ? 'selected' : '' }}>
                                Stock Increase (+)
                            </option>

                            <option value="decrease"
                                {{ old('adjustment_type') == 'decrease' ? 'selected' : '' }}>
                                Stock Decrease (-)
                            </option>

                        </select>
                    </div>

                </div>

                {{-- Product Search --}}
                <div class="row align-items-end mb-4">

                    <div class="col-md-8">
                        <label class="form-label fw-semibold">
                            Barcode / Product Name
                        </label>

                        <input
                            type="text"
                            id="productSearch"
                            class="form-control"
                            placeholder="Scan barcode or enter product name">
                    </div>

                    <div class="col-md-3">
                        <button
                            type="button"
                            id="searchProductBtn"
                            class="btn btn-danger w-100">

                            <i class="bi bi-search me-1"></i>
                            Search

                        </button>
                    </div>

                </div>

                <div id="searchMessage" class="mb-3"></div>

                {{-- Selected Product --}}
                <h6 class="fw-bold mb-3">Selected Product</h6>

                <div class="table-responsive">

                    <table class="table table-bordered table-hover align-middle">

                        <thead class="table-light">
                            <tr>
                                <th style="width: 60px;">#</th>
                                <th>Barcode</th>
                                <th>Product Name</th>
                                <th>Available Stock</th>
                                <th>Adjustment Quantity</th>
                                <th style="width: 100px;">Action</th>
                            </tr>
                        </thead>

                        <tbody id="selectedProducts">

                            <tr id="emptyRow">
                                <td colspan="6" class="text-center py-4 text-muted">
                                    <i class="bi bi-inbox fs-2 d-block mb-2"></i>
                                    Search and select a product.
                                </td>
                            </tr>

                        </tbody>

                    </table>

                </div>

                {{-- Reason --}}
                <div class="row mt-4">

                    <div class="col-md-8">
                        <label class="form-label fw-semibold">
                            Reason for Adjustment
                        </label>

                        <textarea
                            name="reason"
                            class="form-control"
                            rows="3"
                            maxlength="255"
                            placeholder="Enter the reason for stock adjustment"
                            required>{{ old('reason') }}</textarea>
                    </div>

                </div>

                {{-- Save Button --}}
                <div class="text-end mt-4">

                    <button type="submit" class="btn btn-danger">
                        <i class="bi bi-save me-1"></i>
                        Save Adjustment
                    </button>

                </div>

            </form>

        </div>
    </div>

    <!--
    {{-- Stock Adjustment History --}}
    <div class="card shadow-sm border-0">

        <div class="card-header bg-white py-3">
            <h5 class="mb-0 fw-bold">Stock Adjustment History</h5>
        </div>

        <div class="card-body">

            <div class="table-responsive">

                <table class="table table-bordered table-hover align-middle">

                    <thead class="table-light">
                        <tr>
                            <th style="width: 60px;">#</th>
                            <th>Date</th>
                            <th>Barcode</th>
                            <th>Product Name</th>
                            <th>Adjustment Type</th>
                            <th>Quantity</th>
                            <th>Reason</th>
                        </tr>
                    </thead>

                    <tbody>

                        @forelse($adjustments as $index => $adjustment)

                            <tr>

                                <td>
                                    {{ $adjustments->firstItem() + $index }}
                                </td>

                                <td>
                                    {{ $adjustment->adjustment_date->format('d M Y') }}
                                </td>

                                <td>
                                    {{ $adjustment->product->barcode ?? '-' }}
                                </td>

                                <td class="fw-semibold">
                                    {{ $adjustment->product->product_name ?? '-' }}
                                </td>

                                <td>
                                    @if($adjustment->adjustment_type == 'increase')

                                        <span class="badge bg-success">
                                            Increase (+)
                                        </span>

                                    @else

                                        <span class="badge bg-danger">
                                            Decrease (-)
                                        </span>

                                    @endif
                                </td>

                                <td>
                                    {{ number_format((float) $adjustment->quantity, 3) }}
                                </td>

                                <td>
                                    {{ $adjustment->reason }}
                                </td>

                            </tr>

                        @empty

                            <tr>
                                <td colspan="7" class="text-center py-4 text-muted">
                                    <i class="bi bi-inbox fs-2 d-block mb-2"></i>
                                    No Stock Adjustment records found.
                                </td>
                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

            <div class="mt-3">
                {{ $adjustments->links() }}
            </div>

        </div>
    </div>

</div>
-->


@endsection


@section('scripts')

<script>

const searchInput = document.getElementById('productSearch');
const searchButton = document.getElementById('searchProductBtn');
const selectedProducts = document.getElementById('selectedProducts');
const searchMessage = document.getElementById('searchMessage');

function showMessage(message, type = 'danger') {

    searchMessage.innerHTML = `
        <div class="alert alert-${type} py-2 mb-0">
            ${message}
        </div>
    `;
}

function addProduct(product) {

// Prevent the same product from being added twice.
const duplicate = Array.from(
    selectedProducts.querySelectorAll('.product-row')
).some(function (row) {
    return row.dataset.productId == product.id;
});
if (duplicate) {
    showMessage('This product is already added to the adjustment list.', 'warning');
    return;
}

if (duplicate) {
    showMessage('This product is already added to the adjustment list.', 'warning');
    return;
}
    const emptyRow = document.getElementById('emptyRow');

    if (emptyRow) {
        emptyRow.remove();
    }

    const row = document.createElement('tr');

row.classList.add('product-row');
row.dataset.productId = product.id;

    const cells = [];

    const numberCell = document.createElement('td');
numberCell.textContent =
    selectedProducts.querySelectorAll('.product-row').length + 1;
cells.push(numberCell);

    const barcodeCell = document.createElement('td');
    barcodeCell.textContent = product.barcode;
    cells.push(barcodeCell);

    const nameCell = document.createElement('td');
    nameCell.textContent = product.product_name;
    cells.push(nameCell);

    const stockCell = document.createElement('td');
    stockCell.textContent = product.available_stock;
    stockCell.classList.add('fw-semibold');
    cells.push(stockCell);

    const quantityCell = document.createElement('td');

    const quantityInput = document.createElement('input');
    quantityInput.type = 'number';
    quantityInput.name = 'quantity[]';
    quantityInput.className = 'form-control';
    quantityInput.min = '0.001';
    quantityInput.step = '0.001';
    quantityInput.placeholder = 'Enter quantity';
    quantityInput.required = true;

    quantityCell.appendChild(quantityInput);
    cells.push(quantityCell);

    const actionCell = document.createElement('td');

    const removeButton = document.createElement('button');
    removeButton.type = 'button';
    removeButton.className = 'btn btn-sm btn-outline-danger remove-product';
    removeButton.innerHTML = '<i class="bi bi-trash"></i> Remove';

    actionCell.appendChild(removeButton);
    cells.push(actionCell);

    cells.forEach(cell => row.appendChild(cell));

    // Hidden product ID
    const productIdInput = document.createElement('input');
    productIdInput.type = 'hidden';
    productIdInput.name = 'product_id[]';
    productIdInput.value = product.id;
    row.appendChild(productIdInput);

    // Hidden barcode
    const barcodeInput = document.createElement('input');
    barcodeInput.type = 'hidden';
    barcodeInput.name = 'barcode[]';
    barcodeInput.value = product.barcode;
    row.appendChild(barcodeInput);

    selectedProducts.appendChild(row);

    showMessage('Product added successfully.', 'success');

    searchInput.value = '';
    searchInput.focus();
}

async function searchProduct() {

    const searchValue = searchInput.value.trim();

    if (!searchValue) {
        showMessage('Please enter a barcode or product name.');
        return;
    }

    searchButton.disabled = true;
    searchButton.innerHTML = 'Searching...';

    try {

        const response = await fetch(
            "{{ route('stock-adjustment.product-lookup') }}?search=" +
            encodeURIComponent(searchValue),
            {
                headers: {
                    'Accept': 'application/json'
                }
            }
        );

        const data = await response.json();

        if (!response.ok || !data.success) {
            showMessage(data.message || 'Product not found.');
            return;
        }

        if (data.products.length === 1) {

            addProduct(data.products[0]);

        } else {

            showMessage(
                'More than one product found. Please enter the exact barcode.',
                'warning'
            );

        }

    } catch (error) {

        showMessage('Something went wrong while searching for the product.');

    } finally {

        searchButton.disabled = false;
        searchButton.innerHTML = '<i class="bi bi-search me-1"></i> Search';

    }
}

searchButton.addEventListener('click', searchProduct);

searchInput.addEventListener('keydown', function(event) {

    if (event.key === 'Enter') {
        event.preventDefault();
        searchProduct();
    }

});

// Remove product with confirmation
selectedProducts.addEventListener('click', function(event) {

    const removeButton = event.target.closest('.remove-product');

    if (!removeButton) {
        return;
    }

    const confirmDelete = confirm(
        'Are you sure you want to remove this product?'
    );

    if (!confirmDelete) {
        return;
    }

    removeButton.closest('tr').remove();

    // Update row numbers after removing a product.
selectedProducts.querySelectorAll('.product-row').forEach((row, index) => {
    row.cells[0].textContent = index + 1;
});

    if (selectedProducts.querySelectorAll('.product-row').length === 0) {
        selectedProducts.innerHTML = `
            <tr id="emptyRow">
                <td colspan="6" class="text-center py-4 text-muted">
                    <i class="bi bi-inbox fs-2 d-block mb-2"></i>
                    Search and select a product.
                </td>
            </tr>
        `;
    }

});



// ========================================
// STOCK ADJUSTMENT AUTOMATIC DRAFT SYSTEM
// ========================================

const adjustmentForm = document.getElementById('stockAdjustmentForm');

const adjustmentDraftKey = 'stock-adjustment-create';

const adjustmentDraftUrl =
    "{{ url('/form-drafts') }}/" +
    encodeURIComponent(adjustmentDraftKey);

const adjustmentCsrfToken =
    adjustmentForm.querySelector('input[name="_token"]').value;

let adjustmentDraftReady = false;
let adjustmentDraftTimer = null;

// Collect all form values and selected products.
function collectAdjustmentDraft() {

    const products = Array.from(
        selectedProducts.querySelectorAll('.product-row')
    ).map(row => ({
        id: row.dataset.productId,
        barcode: row.querySelector('input[name="barcode[]"]')?.value || '',
        product_name: row.cells[2]?.textContent.trim() || '',
        available_stock: row.cells[3]?.textContent.trim() || '',
        quantity: row.querySelector('input[name="quantity[]"]')?.value || ''
    }));

    return {
        adjustment_date:
            adjustmentForm.querySelector('[name="adjustment_date"]').value,

        adjustment_type:
            adjustmentForm.querySelector('[name="adjustment_type"]').value,

        reason:
            adjustmentForm.querySelector('[name="reason"]').value,

        products: products
    };
}

// Restore selected products.
function restoreAdjustmentDraft(draft) {

    adjustmentForm.querySelector('[name="adjustment_date"]').value =
        draft.adjustment_date || '';

    adjustmentForm.querySelector('[name="adjustment_type"]').value =
        draft.adjustment_type || '';

    adjustmentForm.querySelector('[name="reason"]').value =
        draft.reason || '';

    selectedProducts.innerHTML = '';

    (draft.products || []).forEach(function (product) {

        addProduct({
            id: product.id,
            barcode: product.barcode,
            product_name: product.product_name,
            available_stock: product.available_stock
        });

        const rows = selectedProducts.querySelectorAll('.product-row');
        const row = rows[rows.length - 1];

        if (row) {
            row.querySelector('input[name="quantity[]"]').value =
                product.quantity || '';
        }

    });

    // Restore the empty message if there are no products.
    if (selectedProducts.querySelectorAll('.product-row').length === 0) {

        selectedProducts.innerHTML = `
            <tr id="emptyRow">
                <td colspan="6" class="text-center py-4 text-muted">
                    Search and select a product.
                </td>
            </tr>
        `;
    }
}

// Load existing draft.
fetch(adjustmentDraftUrl, {
    headers: {
        'Accept': 'application/json'
    }
})
.then(response => {

    if (!response.ok) {
        throw new Error('Unable to load adjustment draft.');
    }

    return response.json();

})
.then(data => {

    if (data.draft) {
        restoreAdjustmentDraft(data.draft);
        console.log('Stock Adjustment draft restored.');
    }

    adjustmentDraftReady = true;

})
.catch(error => {

    console.error('Stock Adjustment draft restoration error:', error);
    adjustmentDraftReady = true;

});

// Save draft automatically.
function scheduleAdjustmentDraftSave() {

    if (!adjustmentDraftReady) {
        return;
    }

    clearTimeout(adjustmentDraftTimer);

    adjustmentDraftTimer = setTimeout(function () {

        fetch(adjustmentDraftUrl, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': adjustmentCsrfToken
            },
            body: JSON.stringify({
                draft_data: collectAdjustmentDraft()
            })
        })
        .then(response => {

            if (!response.ok) {
                throw new Error('Draft saving failed.');
            }

            return response.json();

        })
        .then(() => {
            console.log('Stock Adjustment draft saved.');
        })
        .catch(error => {
            console.error('Stock Adjustment draft saving error:', error);
        });

    }, 800);
}

// Save changes to date, type, reason and quantities.
adjustmentForm.addEventListener('input', scheduleAdjustmentDraftSave);
adjustmentForm.addEventListener('change', scheduleAdjustmentDraftSave);

// Detect products added or removed dynamically.
const adjustmentDraftObserver = new MutationObserver(function () {
    scheduleAdjustmentDraftSave();
});

adjustmentDraftObserver.observe(selectedProducts, {
    childList: true
});

// Clear the draft only after Laravel confirms successful submission.
adjustmentForm.addEventListener('submit', function () {

    clearTimeout(adjustmentDraftTimer);

    const pendingDrafts = JSON.parse(
        sessionStorage.getItem('pendingDrafts') || '[]'
    );

    pendingDrafts.push({
        url: adjustmentDraftUrl,
        csrf: adjustmentCsrfToken
    });

    sessionStorage.setItem(
        'pendingDrafts',
        JSON.stringify(pendingDrafts)
    );

});

</script>

@endsection

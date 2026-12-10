@extends('layouts.warehouse')

@section('content')

<div class="container-fluid">

    {{-- Page Heading --}}
    <div class="mb-4">
        <h2 class="fw-bold mb-1">Stock Opening</h2>
        <p class="text-muted mb-0">
            Add the initial stock quantities for your products.
        </p>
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

    {{-- Stock Opening Form --}}
    <div class="card shadow-sm border-0 mb-4">

        

        <div class="card-body">

            <form id="stockOpeningForm"
      action="{{ route('stock-opening.store') }}"
      method="POST">
                @csrf

               {{-- Date, Product Search and Search Button --}}
<div class="row align-items-end mb-4">

    {{-- Date --}}
    <div class="col-md-3">
        <label class="form-label fw-semibold">Date</label>
        <input type="date"
               name="opening_date"
               id="opening_date"
               class="form-control"
               value="{{ old('opening_date', date('Y-m-d')) }}"
               required>
    </div>

    {{-- Product Search --}}
    <div class="col-md-6">
        <label class="form-label fw-semibold">
            Barcode / Product Name
        </label>

        <input type="text"
               id="productSearch"
               class="form-control"
               placeholder="Scan barcode or enter product name">
    </div>

    {{-- Search Button --}}

    <div class="col-md-2">
        <button type="button"
                id="searchProductBtn"
                class="btn btn-danger w-100">
            <i class="bi bi-search me-1"></i>
            Search
        </button>
    </div>

</div>

                <div id="searchMessage" class="mb-3"></div>

                {{-- Selected Products Table --}}
                <h6 class="fw-bold mb-3">Selected Products</h6>

                <div class="table-responsive">

                    <table class="table table-bordered table-hover align-middle">

                        <thead class="table-light">
                            <tr>
                                <th style="width: 60px;">#</th>
                                <th>Barcode</th>
                                <th>Product Name</th>
                                <th>Opening Stock Quantity</th>
                                <th style="width: 100px;">Action</th>
                            </tr>
                        </thead>

                        <tbody id="selectedProducts">

                            <tr id="emptyRow">
                                <td colspan="5" class="text-center py-4 text-muted">
                                    <i class="bi bi-inbox fs-2 d-block mb-2"></i>
                                    Search and add products to this table.
                                </td>
                            </tr>

                        </tbody>

                    </table>

                </div>

                {{-- Save Button --}}
                <div class="text-end mt-4">
                    <button type="submit" class="btn btn-danger">
                        <i class="bi bi-save me-1"></i>
                        Save Opening Stock
                    </button>
                </div>

            </form>

        </div>
    </div>


    <!--
    {{-- Opening Stock History --}}
    <div class="card shadow-sm border-0">

        <div class="card-header bg-white py-3">
            <h5 class="mb-0 fw-bold">Opening Stock History</h5>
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
                            <th>Opening Stock Quantity</th>
                        </tr>
                    </thead>

                    <tbody>

                        @forelse($stockOpenings as $index => $opening)

                            <tr>
                                <td>{{ $stockOpenings->firstItem() + $index }}</td>

                                <td>
                                    {{ \Carbon\Carbon::parse($opening->opening_date)->format('d M Y') }}
                                </td>

                                <td>{{ $opening->product->barcode ?? '-' }}</td>

                                <td class="fw-semibold">
                                    {{ $opening->product->product_name ?? '-' }}
                                </td>

                                <td>
                                    <span class="badge bg-danger">
                                        {{ $opening->opening_quantity }}
                                    </span>
                                </td>
                            </tr>

                        @empty

                            <tr>
                                <td colspan="5" class="text-center py-4 text-muted">
                                    <i class="bi bi-inbox fs-2 d-block mb-2"></i>
                                    No Opening Stock records found.
                                </td>
                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

            <div class="mt-3">
                {{ $stockOpenings->links() }}
            </div>

        </div>
    </div>

</div>
-->


@endsection


@section('scripts')

<script>

let productIndex = 0;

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

function updateRowNumbers() {

    const rows = selectedProducts.querySelectorAll('.product-row');

    rows.forEach((row, index) => {
        row.querySelector('.row-number').textContent = index + 1;
    });

    productIndex = rows.length;
}

function addProduct(product) {

    const existingProduct = selectedProducts.querySelector(
        `[data-product-id="${product.id}"]`
    );

    if (existingProduct) {
        showMessage('This product has already been added.', 'warning');
        return;
    }

    const emptyRow = document.getElementById('emptyRow');

    if (emptyRow) {
        emptyRow.remove();
    }

    const row = document.createElement('tr');

    row.classList.add('product-row');
    row.dataset.productId = product.id;

    row.innerHTML = `
        <td class="row-number"></td>

        <td>
            ${product.barcode}
            <input
                type="hidden"
                name="products[${productIndex}][barcode]"
                value="${product.barcode}">
        </td>

        <td>
            ${product.product_name}
            <input
                type="hidden"
                name="products[${productIndex}][product_id]"
                value="${product.id}">
        </td>

        <td>
            <input
                type="number"
                name="products[${productIndex}][quantity]"
                class="form-control"
                min="0.001"
                step="0.001"
                placeholder="Enter quantity"
                required>
        </td>

        <td>
            <button
                type="button"
                class="btn btn-sm btn-outline-danger remove-product">
                <i class="bi bi-trash"></i> Remove
            </button>
        </td>
    `;

    selectedProducts.appendChild(row);

    updateRowNumbers();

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
            "{{ route('stock-opening.product-lookup') }}?search=" +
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

// =====================================
// STOCK OPENING AUTOMATIC DRAFT SYSTEM
// =====================================

const openingForm = document.getElementById('stockOpeningForm');

const draftFormKey = 'stock-opening-create';

const draftShowUrl = "{{ url('/form-drafts') }}/" + encodeURIComponent(draftFormKey);
const draftStoreUrl = draftShowUrl;
const draftDeleteUrl = draftShowUrl;

const csrfToken = openingForm.querySelector('input[name="_token"]').value;

let draftReady = false;
let draftSaveTimer = null;

// Collect date and dynamically added products.
function collectOpeningDraft() {

    const products = Array.from(
        selectedProducts.querySelectorAll('.product-row')
    ).map(row => ({
        id: row.dataset.productId,
        barcode: row.querySelector('input[name$="[barcode]"]')?.value || '',
        product_name: row.cells[2].childNodes[0].textContent.trim(),
        quantity: row.querySelector('input[name$="[quantity]"]')?.value || ''
    }));

    return {
        opening_date: openingForm.querySelector('[name="opening_date"]').value,
        products: products
    };
}

// Restore saved products.
function restoreOpeningDraft(draft) {

    openingForm.querySelector('[name="opening_date"]').value =
        draft.opening_date || '';

    selectedProducts.innerHTML = '';
    productIndex = 0;

    (draft.products || []).forEach(function (product) {

        addProduct({
            id: product.id,
            barcode: product.barcode,
            product_name: product.product_name
        });

        const rows = selectedProducts.querySelectorAll('.product-row');
        const row = rows[rows.length - 1];

        if (row) {
            row.querySelector('input[name$="[quantity]"]').value =
                product.quantity || '';
        }

    });

    updateRowNumbers();
}

// Load saved draft from database.
fetch(draftShowUrl, {
    headers: {
        'Accept': 'application/json'
    }
})
.then(response => response.json())
.then(data => {

    if (data.draft) {
        restoreOpeningDraft(data.draft);
        console.log('Stock Opening draft restored.');
    }

    draftReady = true;

})
.catch(error => {

    console.error('Stock Opening draft restore error:', error);
    draftReady = true;

});

// Save draft automatically.
function scheduleOpeningDraftSave() {

    if (!draftReady) return;

    clearTimeout(draftSaveTimer);

    draftSaveTimer = setTimeout(function () {

        fetch(draftStoreUrl, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': csrfToken
            },
            body: JSON.stringify({
                draft_data: collectOpeningDraft()
            })
        })
        .then(response => {
            if (!response.ok) {
                throw new Error('Draft saving failed.');
            }

            return response.json();
        })
        .then(() => {
            console.log('Stock Opening draft saved.');
        })
        .catch(error => {
            console.error('Stock Opening draft saving error:', error);
        });

    }, 800);
}

openingForm.addEventListener('input', scheduleOpeningDraftSave);
openingForm.addEventListener('change', scheduleOpeningDraftSave);

// Detect dynamically added or removed products.
const openingDraftObserver = new MutationObserver(function () {
    scheduleOpeningDraftSave();
});

openingDraftObserver.observe(selectedProducts, {
    childList: true
});

// Keep draft if submission fails.
// Clear it after Laravel reports success.
openingForm.addEventListener('submit', function () {

    clearTimeout(draftSaveTimer);

    const pendingDrafts = JSON.parse(
        sessionStorage.getItem('pendingDrafts') || '[]'
    );

    pendingDrafts.push({
        url: draftDeleteUrl,
        csrf: csrfToken
    });

    sessionStorage.setItem(
        'pendingDrafts',
        JSON.stringify(pendingDrafts)
    );

});

searchInput.addEventListener('keydown', function(event) {

    if (event.key === 'Enter') {
        event.preventDefault();
        searchProduct();
    }

});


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

    updateRowNumbers();

    if (selectedProducts.querySelectorAll('.product-row').length === 0) {

        selectedProducts.innerHTML = `
            <tr id="emptyRow">
                <td colspan="5" class="text-center py-4 text-muted">
                    <i class="bi bi-inbox fs-2 d-block mb-2"></i>
                    Search and add products to this table.
                </td>
            </tr>
        `;
    }

});

</script>

@endsection
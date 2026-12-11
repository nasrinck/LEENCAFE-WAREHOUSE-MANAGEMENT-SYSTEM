@extends('layouts.warehouse')

@section('content')

<div class="container-fluid">

  {{-- Page Heading --}}
<div class="mb-4">
    <div class="d-flex justify-content-between align-items-center">
        <h2 class="fw-bold mb-1">
            {{ isset($editing) && $editing ? 'Edit Stock Out' : 'Stock Out' }}
        </h2>

        <button type="button"
                class="btn btn-outline-secondary"
                onclick="history.back()">
            <i class="bi bi-arrow-left me-1"></i>
            Back
        </button>
    </div>

    <p class="text-muted mb-0">
        Issue multiple products from warehouse stock
    </p>
</div>


    {{-- Validation Errors --}}
    @if($errors->any())
        <div class="alert alert-danger alert-dismissible fade show">
            <strong>Please check the following:</strong>
            <ul class="mb-0 mt-2">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
            <button type="button" class="btn-close"
                    data-bs-dismiss="alert"></button>
        </div>
    @endif



    
    {{-- Stock Out Form --}}
    <form action="{{ isset($editing) && $editing
                    ? route('stock-out.update', $referenceNo)
                    : route('stock-out.store') }}"
      method="POST"
      id="stockOutForm">

    @csrf

    @if(isset($editing) && $editing)
        @method('PUT')
    @endif

        {{-- Product Search Card --}}
        <div class="card border-0 shadow-sm mb-4">
            <div class="card-body p-4">

                <label class="form-label fw-semibold">
                    Search Product <span class="text-danger">*</span>
                </label>

                <div class="input-group">
                    <input type="text"
                           id="productSearch"
                           class="form-control"
                           placeholder="Enter product name or scan barcode..."
                           autocomplete="off">

                    <button type="button"
                            class="btn btn-primary"
                            id="searchButton">
                        <i class="bi bi-search me-1"></i>
                        Search
                    </button>
                </div>

                <small class="text-muted">
                    Search using the product name or barcode. You can also
                    scan a barcode directly.
                </small>

                {{-- Search Results --}}
                <div id="searchResults" class="search-results mt-2"></div>

                {{-- Search Message --}}
                <div id="searchMessage" class="mt-3"></div>

            </div>
        </div>


        {{-- Selected Products Card --}}
        <div class="card border-0 shadow-sm">

            <div class="card-header bg-white py-3 d-flex
                        justify-content-between align-items-center">

                <h5 class="mb-0 fw-bold">
                    <i class="bi bi-box-arrow-up text-primary me-2"></i>
                    Selected Products
                </h5>

                <button type="button"
                        class="btn btn-sm btn-outline-danger"
                        id="clearAllButton">
                    <i class="bi bi-trash me-1"></i>
                    Clear All
                </button>

            </div>


            <div class="card-body p-0">

                <div class="table-responsive">

                    <table class="table table-hover align-middle mb-0"
                           id="stockOutTable">

                        <thead class="table-light">
                            <tr>
                                <th>Barcode</th>
                                <th>Product Name</th>
                                <th>Available Stock</th>
                                <th style="min-width:140px;">
                                    Stock Out Quantity
                                </th>
                                <th>Unit</th>
                                <th>Remaining Stock</th>
                                <th class="text-center">Action</th>
                            </tr>
                        </thead>

                        <tbody id="selectedProducts">

                            <tr id="emptyRow">
                                <td colspan="7"
                                    class="text-center py-5 text-muted">

                                    <i class="bi bi-inbox fs-1 d-block mb-2"></i>

                                    No products added yet.

                                    <br>

                                    Search and add products above.

                                </td>
                            </tr>

                        </tbody>

                    </table>

                </div>

            </div>


            {{-- Footer --}}
            <div class="card-footer bg-white p-3">

                <div class="d-flex justify-content-between
                            align-items-center flex-wrap gap-3">

                    <div>
                        <span class="text-muted">Total Products:</span>
                        <strong id="totalProducts" class="ms-1">0</strong>
                    </div>

                    <div class="d-flex gap-2">

                        <button type="button"
                                class="btn btn-light border"
                                id="resetButton">

                            <i class="bi bi-arrow-counterclockwise me-1"></i>
                            Reset

                        </button>

                        <div class="text-end mb-2">
    <small id="draftStatus" class="text-muted">
        Draft saving is enabled.
    </small>
</div>

                        <button type="submit"
                                class="btn btn-primary px-4"
                                id="saveButton"
                                disabled>

                            <i class="bi bi-box-arrow-up me-1"></i>
                            {{ isset($editing) && $editing ? 'Update Stock Out' : 'Save Stock Out' }}

                        </button>

                    </div>

                </div>

            </div>

        </div>

    </form>



</div>


<style>

    .search-results {
        position: relative;
        z-index: 1000;
    }

    .search-result-item {
        padding: 12px 15px;
        border: 1px solid #e5e7eb;
        border-bottom: 0;
        background: #fff;
        cursor: pointer;
        transition: 0.2s;
    }

    .search-result-item:last-child {
        border-bottom: 1px solid #e5e7eb;
    }

    .search-result-item:hover {
        background: #f0f6ff;
    }

    .search-result-item strong {
        color: #17365d;
    }

    .stock-input {
        min-width: 115px;
    }

    .remaining-value {
        font-weight: 600;
        color: #198754;
    }

    .remaining-low {
        color: #dc3545;
    }

    #stockOutTable th {
        white-space: nowrap;
        font-size: 13px;
        font-weight: 600;
        color: #344054;
    }

    #stockOutTable td {
        font-size: 13px;
    }

    .product-name {
        font-weight: 600;
        color: #17365d;
    }

</style>


<script>

document.addEventListener('DOMContentLoaded', function () {

    const searchInput = document.getElementById('productSearch');
    const searchButton = document.getElementById('searchButton');

    const searchResults = document.getElementById('searchResults');
    const searchMessage = document.getElementById('searchMessage');

    const selectedProducts = document.getElementById('selectedProducts');
    const emptyRow = document.getElementById('emptyRow');

    const totalProducts = document.getElementById('totalProducts');

    const saveButton = document.getElementById('saveButton');
    const clearAllButton = document.getElementById('clearAllButton');
    const resetButton = document.getElementById('resetButton');

    const stockOutForm = document.getElementById('stockOutForm');

    // Draft settings
const draftFormKey = @json(
    isset($editing) && $editing
        ? 'stock-out-edit-' . $referenceNo
        : 'stock-out-create'
);

const draftShowUrl = @json(route('form-drafts.show', ['formKey' => '__FORM_KEY__']))
    .replace('__FORM_KEY__', encodeURIComponent(draftFormKey));

const draftStoreUrl = @json(route('form-drafts.store', ['formKey' => '__FORM_KEY__']))
    .replace('__FORM_KEY__', encodeURIComponent(draftFormKey));

const csrfToken = stockOutForm.querySelector('input[name="_token"]').value;

const draftStatus = document.getElementById('draftStatus');

    let productIndex = 0;
    let selectedProductIds = new Set();
    let searchTimer = null;
    let requestNumber = 0;


    // Escape HTML values
    function escapeHTML(value) {

        return String(value ?? '').replace(/[&<>"']/g, function (character) {

            return {
                '&': '&amp;',
                '<': '&lt;',
                '>': '&gt;',
                '"': '&quot;',
                "'": '&#039;'
            }[character];

        });

    }


    // Show message
    function showMessage(message, type = 'info') {

        searchMessage.innerHTML = `
            <div class="alert alert-${type} py-2 mb-0">
                ${escapeHTML(message)}
            </div>
        `;

    }


    // Update total products
    function updateTotalProducts() {

        const count = selectedProducts.querySelectorAll('.product-row').length;

        totalProducts.textContent = count;

        saveButton.disabled = count === 0;

        if (count === 0) {

            emptyRow.style.display = '';

        } else {

            emptyRow.style.display = 'none';

        }

    }


    // Check whether product already exists
    function isProductAdded(productId) {

        return selectedProductIds.has(Number(productId));

    }


    // Search products
    async function searchProduct() {

        const search = searchInput.value.trim();

        if (!search) {

            searchResults.innerHTML = '';

            showMessage('Please enter a product name or barcode.', 'warning');

            return;

        }

        const currentRequest = ++requestNumber;

        searchResults.innerHTML = '';

        showMessage('Searching products...', 'info');

        try {

            const response = await fetch(
                "{{ route('stock-out.product-lookup') }}?search="
                + encodeURIComponent(search),
                {
                    headers: {
                        'Accept': 'application/json'
                    }
                }
            );

            const data = await response.json();

            // Ignore older search responses
            if (currentRequest !== requestNumber) {
                return;
            }

            if (!response.ok || !data.success) {

                throw new Error(data.message || 'Product not found.');

            }


            // Exact barcode match: add directly
            const exactMatch = data.products.find(function (product) {

                return product.barcode.toLowerCase() === search.toLowerCase();

            });

            if (exactMatch) {

                addProduct(exactMatch);

                return;

            }


            // Show product search results
            displaySearchResults(data.products);

            searchMessage.innerHTML = '';

        } catch (error) {

            if (currentRequest !== requestNumber) {
                return;
            }

            searchResults.innerHTML = '';

            showMessage(error.message, 'danger');

        }

    }


    // Display search results
    function displaySearchResults(products) {

        searchResults.innerHTML = '';

        products.forEach(function (product) {

            const item = document.createElement('div');

            item.className = 'search-result-item';

            item.innerHTML = `
                <div class="d-flex justify-content-between align-items-center">

                    <div>
                        <strong>${escapeHTML(product.product_name)}</strong>

                        <div class="small text-muted">
                            Barcode: ${escapeHTML(product.barcode)}
                            |
                            Category: ${escapeHTML(product.category)}
                        </div>
                    </div>

                    <div class="text-end">

                        <div class="fw-semibold">
                            ${Number(product.available_stock).toFixed(3)}
                            ${escapeHTML(product.unit)}
                        </div>

                        <small class="text-primary">
                            Click to add
                        </small>

                    </div>

                </div>
            `;

            item.addEventListener('click', function () {

                addProduct(product);

            });

            searchResults.appendChild(item);

        });

    }


    // Add selected product to table
    function addProduct(product) {

        searchResults.innerHTML = '';

        searchInput.value = '';

        if (isProductAdded(product.id)) {

            showMessage('This product has already been added.', 'warning');

            return;

        }


        const availableStock = Number(product.available_stock);

        if (availableStock <= 0) {

            showMessage(
                product.product_name + ' has no available stock.',
                'warning'
            );

            return;

        }


        const index = productIndex++;

        const row = document.createElement('tr');

        row.className = 'product-row';

        row.dataset.productId = product.id;

        row.dataset.availableStock = availableStock;


        row.innerHTML = `

            <td>
                ${escapeHTML(product.barcode)}

                <input type="hidden"
                       name="products[${index}][barcode]"
                       value="${escapeHTML(product.barcode)}">

                <input type="hidden"
                       name="products[${index}][product_id]"
                       value="${product.id}">
            </td>


            <td>
                <span class="product-name">
                    ${escapeHTML(product.product_name)}
                </span>

                <div class="small text-muted">
                    ${escapeHTML(product.category)}
                </div>
            </td>


            <td>
                <span class="available-value">
                    ${availableStock.toFixed(3)}
                </span>
            </td>


            <td>
                <input type="number"
                       name="products[${index}][quantity]"
                       class="form-control form-control-sm stock-input quantity-input"
                       placeholder="Quantity"
                       min="0.001"
                       max="${availableStock}"
                       step="0.001"
                       required>
            </td>


            <td>
                ${escapeHTML(product.unit)}
            </td>


            <td>
                <span class="remaining-value">
                    ${availableStock.toFixed(3)}
                </span>
            </td>


            <td class="text-center">

                <button type="button"
                        class="btn btn-sm btn-outline-danger remove-product"
                        title="Remove product">

                    <i class="bi bi-trash"></i>

                </button>

            </td>

        `;


        // Newest product appears first
        selectedProducts.prepend(row);

        selectedProductIds.add(Number(product.id));
        updateTotalProducts();
        showMessage(
            product.product_name + ' added successfully.',
            'success'
        );
        // Focus quantity field
        row.querySelector('.quantity-input').focus();

    }
    // Load existing products when editing a Stock Out transaction
@if(isset($editing) && $editing)

    const existingProducts = @json($products);

    existingProducts.forEach(function (product) {

        addProduct(product);

        const row = selectedProducts.querySelector(
            '.product-row[data-product-id="' + product.id + '"]'
        );

        if (row) {

            const quantityInput = row.querySelector('.quantity-input');

            quantityInput.value = product.quantity;

            updateRemainingStock(quantityInput);

        }

    });

    showMessage(
        'You are editing Stock Out Reference: {{ $referenceNo }}',
        'info'
    );

@endif


// Restore saved Stock Out draft
let draftReady = false;

fetch(draftShowUrl)
    .then(response => response.json())
    .then(data => {
        if (!data.draft) {
            draftReady = true;
            return;
        }

        const draft = data.draft;

        // Remove currently displayed products
        selectedProducts.querySelectorAll('.product-row').forEach(row => {
            row.remove();
        });

        selectedProductIds.clear();
        productIndex = 0;

        // Restore saved products in their original order
        (draft.products || []).slice().reverse().forEach(product => {
            const productData = {
                id: Number(product.product_id),
                barcode: product.barcode,
                product_name: product.product_name,
                category: product.category,
                available_stock: Number(product.available_stock),
                unit: product.unit
            };

            addProduct(productData);

            const row = selectedProducts.querySelector(
                '.product-row[data-product-id="' + product.product_id + '"]'
            );

            if (row) {
                const quantityInput = row.querySelector('.quantity-input');
                quantityInput.value = product.quantity || '';
                updateRemainingStock(quantityInput);
            }
        });

        updateTotalProducts();

        if (draftStatus) {
            draftStatus.textContent = 'Draft restored successfully.';
        }

        draftReady = true;
    })
    .catch(error => {
        console.error('Error restoring Stock Out draft:', error);
        draftReady = true;
    });


    // Automatically save Stock Out draft
let draftSaveTimer = null;

function collectDraftData() {
    const products = Array.from(
        selectedProducts.querySelectorAll('.product-row')
    ).map(row => ({
        product_id: row.dataset.productId || '',
        barcode: row.querySelector('input[name$="[barcode]"]')?.value || '',
        product_name: row.querySelector('.product-name')?.textContent.trim() || '',
        category: row.querySelector('.product-name')
            ?.parentElement.querySelector('.small')?.textContent.trim() || '',
        available_stock: row.dataset.availableStock ||
            row.querySelector('.available-value')?.textContent.trim() || '',
        unit: row.cells[4]?.textContent.trim() || '',
        quantity: row.querySelector('.quantity-input')?.value || ''
    }));

    return { products };
}

function scheduleDraftSave() {
    if (!draftReady) return;

    clearTimeout(draftSaveTimer);

    if (draftStatus) {
        draftStatus.textContent = 'Saving draft...';
    }

    draftSaveTimer = setTimeout(() => {
        fetch(draftStoreUrl, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': csrfToken
            },
            body: JSON.stringify({
                draft_data: collectDraftData()
            })
        })
        .then(response => {
            if (!response.ok) {
                throw new Error('Draft saving failed.');
            }

            return response.json();
        })
        .then(() => {
            if (draftStatus) {
                draftStatus.textContent = 'Draft saved automatically.';
            }
        })
        .catch(error => {
            console.error('Stock Out draft saving error:', error);

            if (draftStatus) {
                draftStatus.textContent = 'Unable to save draft.';
            }
        });
    }, 800);
}

// Save when form fields change
stockOutForm.addEventListener('input', scheduleDraftSave);
stockOutForm.addEventListener('change', scheduleDraftSave);

// Save when products are added or removed
const draftObserver = new MutationObserver(scheduleDraftSave);

draftObserver.observe(selectedProducts, {
    childList: true
});


    // Calculate remaining stock
    function updateRemainingStock(input) {

        const row = input.closest('.product-row');

        const available = Number(row.dataset.availableStock);

        const quantity = Number(input.value);

        const remainingElement = row.querySelector('.remaining-value');


        if (!input.value) {

            remainingElement.textContent = available.toFixed(3);

            remainingElement.classList.remove('remaining-low');

            input.setCustomValidity('');

            return;

        }


        if (quantity <= 0) {

            input.setCustomValidity('Quantity must be greater than zero.');

            remainingElement.textContent = '-';

            return;

        }


        if (quantity > available) {

            input.setCustomValidity('Quantity cannot exceed available stock.');

            remainingElement.textContent = 'Insufficient stock';

            remainingElement.classList.add('remaining-low');

            return;

        }


        input.setCustomValidity('');

        const remaining = available - quantity;

        remainingElement.textContent = remaining.toFixed(3);

        remainingElement.classList.remove('remaining-low');

    }


    // Quantity input event
    selectedProducts.addEventListener('input', function (event) {

        if (event.target.classList.contains('quantity-input')) {

            updateRemainingStock(event.target);

        }

    });


   // Remove product with confirmation
selectedProducts.addEventListener('click', function (event) {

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

    const row = removeButton.closest('.product-row');

    const productId = Number(row.dataset.productId);

    selectedProductIds.delete(productId);

    row.remove();

    updateTotalProducts();

    searchMessage.innerHTML = '';

});


    // Search button
    searchButton.addEventListener('click', function () {

        searchProduct();

    });


    // Barcode scanner Enter key
    searchInput.addEventListener('keydown', function (event) {

        if (event.key === 'Enter') {

            event.preventDefault();

            clearTimeout(searchTimer);

            searchProduct();

        }

    });


    // Automatic product-name search
    searchInput.addEventListener('input', function () {

        clearTimeout(searchTimer);

        searchResults.innerHTML = '';

        searchMessage.innerHTML = '';

        const search = searchInput.value.trim();

        if (search.length < 2) {
            return;
        }

        searchTimer = setTimeout(function () {

            searchProduct();

        }, 500);

    });


    // Clear all selected products
    function clearProducts() {

        selectedProducts.querySelectorAll('.product-row').forEach(function (row) {

            row.remove();

        });

        selectedProductIds.clear();

        productIndex = 0;

        searchInput.value = '';

        searchResults.innerHTML = '';

        searchMessage.innerHTML = '';

        updateTotalProducts();

        searchInput.focus();

    }


    clearAllButton.addEventListener('click', function () {

        clearProducts();

    });


    resetButton.addEventListener('click', function () {

        clearProducts();

    });


    // Validate before submitting
    stockOutForm.addEventListener('submit', function (event) {

        const rows = selectedProducts.querySelectorAll('.product-row');

        if (rows.length === 0) {

            event.preventDefault();

            showMessage('Please add at least one product.', 'warning');

            return;

        }


        let valid = true;

        rows.forEach(function (row) {

            const quantityInput = row.querySelector('.quantity-input');

            const available = Number(row.dataset.availableStock);

            const quantity = Number(quantityInput.value);


            if (
                !quantityInput.value ||
                quantity <= 0 ||
                quantity > available
            ) {

                valid = false;

                quantityInput.reportValidity();

            }

        });


        if (!valid) {

            event.preventDefault();

            showMessage(
                'Please enter valid quantities for all products.',
                'danger'
            );

            return;

        }


        saveButton.disabled = true;

        saveButton.innerHTML = `
            <span class="spinner-border spinner-border-sm me-2"></span>
            Saving...
        `;

    });


    updateTotalProducts();

    searchInput.focus();

});

</script>

@endsection

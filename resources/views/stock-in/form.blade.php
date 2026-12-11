@extends('layouts.warehouse')

@section('content')

<div class="mb-4">
    <div class="d-flex justify-content-between align-items-center">
        <h4 class="fw-bold">
            {{ isset($editingReference) ? 'Edit Stock In' : 'Stock In' }}
        </h4>

        <button type="button"
                class="btn btn-outline-secondary"
                onclick="history.back()">
            <i class="bi bi-arrow-left me-1"></i>
            Back
        </button>
    </div>

    <p class="text-muted">Receive multiple products into the LEENCAFE warehouse.</p>
</div>

<style>
    .stock-card {
        background: #ffffff;
        border: 1px solid #c2c7ce;
        border-radius: 12px;
        padding: 10px;
        margin-bottom: 15px;
    }

    .section-heading {
        font-size: 16px;
        font-weight: 700;
        color: #323330;
        margin-bottom: 10px;
    }

    .form-label {
        font-weight: 600;
        color: #dae2d8;
    }

    .supplier-add-btn {
        min-width: 45px;
    }

    .product-search-wrapper {
        position: relative;
    }

    #productResults {
        position: absolute;
        top: 100%;
        left: 0;
        right: 0;
        z-index: 1000;
        background: white;
        border: 1px solid #dee2e6;
        border-radius: 8px;
        max-height: 280px;
        overflow-y: auto;
        display: none;
        box-shadow: 0 6px 18px rgb(5, 17, 3);
    }

    .product-result {
        padding: 12px 15px;
        border-bottom: 1px solid #f0f0f0;
        cursor: pointer;
    }

    .product-result:hover {
        background: #f0f6ff;
    }

    .product-result:last-child {
        border-bottom: none;
    }

    .table thead th {
        background: #f3f6fb;
        color: #185897;
        font-size: 13px;
        white-space: nowrap;
        padding: 13px 12px;
    }

    .table tbody td {
        padding: 12px;
        vertical-align: middle;
    }

    .product-table input {
        min-width: 100px;
    }

    .product-table .quantity-input {
        width: 115px;
    }

    .product-table .expiry-input {
        width: 155px;
    }

    .remove-product {
        border: none;
        background: #fff0f0;
        color: #dc3545;
        border-radius: 6px;
        padding: 7px 10px;
    }

    .remove-product:hover {
        background: #dc3545;
        color: white;
    }

    .empty-row {
        padding: 35px !important;
        color: #98a2b3;
        text-align: center;
    }

    .save-stock-btn {
        min-width: 160px;
    }
</style>


{{-- MAIN STOCK IN FORM --}}

<form action="{{ isset($editingReference) ? route('stock-in.update', $editingReference) : route('stock-in.store') }}"
      method="POST"
      id="stockInForm">

    @csrf

    @if(isset($editingReference))
        @method('PUT')
    @endif


    {{-- SUPPLIER AND REFERENCE NUMBER --}}

    <div class="stock-card">

        <h5 class="section-heading">
            <i class="bi bi-receipt me-2"></i>
            Purchase Details
        </h5>

        <div class="row">

            {{-- SUPPLIER --}}

            <div class="col-md-6 mb-3">

                <label class="form-label">
                    Supplier <span class="text-danger">*</span>
                </label>

                <div class="input-group">

                    <select name="supplier_id"
                            id="supplier_id"
                            class="form-select"
                            required>

                        <option value="">Select Supplier</option>

                        @foreach($suppliers as $supplier)

    <option value="{{ $supplier->id }}"
        {{ old('supplier_id', $stockInSupplierId ?? '') == $supplier->id ? 'selected' : '' }}>
        {{ $supplier->supplier_name }}
    </option>

@endforeach

                    </select>

                    <button type="button"
                            class="btn btn-primary supplier-add-btn"
                            data-bs-toggle="modal"
                            data-bs-target="#addSupplierModal"
                            title="Add New Supplier">

                        <i class="bi bi-plus-lg"></i>

                    </button>

                </div>

                @error('supplier_id')
                    <div class="text-danger small mt-1">{{ $message }}</div>
                @enderror

            </div>


            {{-- REFERENCE NUMBER --}}

            <div class="col-md-6 mb-3">

                <label class="form-label">
                    Reference No. <span class="text-danger">*</span>
                </label>

                <input type="text"
                       name="reference_no"
                       id="reference_no"
                       class="form-control"
                       placeholder="Enter purchase reference number"
                       value="{{ old('reference_no', $editingReference ?? '') }}"
                       required>
                    
                    <div id="referenceMessage" class="small mt-2"></div>

                @error('reference_no')
                    <div class="text-danger small mt-1">{{ $message }}</div>
                @enderror

            </div>

        </div>

    </div>


    {{-- PRODUCT SEARCH --}}

    <div class="stock-card">

        <h5 class="section-heading">
            <i class="bi bi-upc-scan me-2"></i>
            Add Products
        </h5>

        <label class="form-label">
            Product Name / Barcode
        </label>

        <div class="product-search-wrapper">

            <div class="input-group">

                <span class="input-group-text">
                    <i class="bi bi-search"></i>
                </span>

                <input type="text"
                       id="productSearch"
                       class="form-control"
                       placeholder="Enter product name, barcode or scan barcode"
                       autocomplete="off">

                <button type="button"
                        class="btn btn-primary"
                        id="searchProductBtn">

                    Search

                </button>

            </div>

            <div id="productResults"></div>

        </div>

        <div id="searchMessage" class="small mt-2"></div>
    </div>


    {{-- SELECTED PRODUCTS TABLE --}}

    <div class="stock-card">

        <div class="d-flex justify-content-between align-items-center mb-3">

            <h5 class="section-heading mb-0">
                <i class="bi bi-box-seam me-2"></i>
                Selected Products
            </h5>

            <span class="badge bg-primary" id="productCount">
                0 Products
            </span>

        </div>


        <div class="table-responsive">

            <table class="table table-bordered product-table">

                <thead>

                    <tr>
                        <th>Barcode</th>
                        <th>Product Name</th>
                        <th>Category</th>
                        <th>Purchase Quantity</th>
                        <th>Available Stock</th>
                        <th>Unit</th>
                        <th>Expiry Date</th>
                        <th>Action</th>
                    </tr>

                </thead>

                <tbody id="selectedProducts">

                    <tr id="emptyRow">
                        <td colspan="8" class="empty-row">
                            <i class="bi bi-inbox fs-3 d-block mb-2"></i>
                            No products added yet.
                        </td>
                    </tr>

                </tbody>

            </table>

        </div>

        @error('products')
            <div class="text-danger small mt-2">{{ $message }}</div>
        @enderror

    </div>


    {{-- DRAFT STATUS --}}
<div class="d-flex justify-content-end mb-2">
    <small id="draftStatus" class="text-muted">
        Draft saving is enabled.
    </small>
</div>


    {{-- SAVE BUTTON --}}

    <div class="d-flex justify-content-end gap-2 mb-4">

        <button type="button"
                class="btn btn-light border"
                id="clearAllBtn">

            <i class="bi bi-arrow-counterclockwise me-1"></i>
            Clear All

        </button>

        <button type="submit"
                class="btn btn-primary save-stock-btn"
                id="saveButton"
                disabled>

            <i class="bi bi-check-circle me-1"></i>
            Save Stock In

        </button>

    </div>

</form>


{{-- ADD SUPPLIER MODAL --}}

<div class="modal fade" id="addSupplierModal" tabindex="-1">

    <div class="modal-dialog modal-dialog-centered">

        <div class="modal-content">

            <div class="modal-header">

                <h5 class="modal-title fw-bold">
                    <i class="bi bi-person-plus me-2"></i>
                    Add New Supplier
                </h5>

                <button type="button"
                        class="btn-close"
                        data-bs-dismiss="modal">
                </button>

            </div>

            <div class="modal-body">

                <form id="supplierForm">

                    @csrf

                    <div class="mb-3">

                        <label class="form-label">
                            Supplier Name <span class="text-danger">*</span>
                        </label>

                        <input type="text"
                               name="supplier_name"
                               class="form-control"
                               required>

                    </div>

                    <div class="mb-3">

                        <label class="form-label">Contact Person</label>

                        <input type="text"
                               name="contact_person"
                               class="form-control">

                    </div>

                    <div class="mb-3">

                        <label class="form-label">Phone</label>

                        <input type="text"
                               name="phone"
                               class="form-control">

                    </div>

                    <div class="mb-3">

                        <label class="form-label">Email</label>

                        <input type="email"
                               name="email"
                               class="form-control">

                    </div>

                    <div class="mb-3">

                        <label class="form-label">Address</label>

                        <textarea name="address"
                                  class="form-control"
                                  rows="2"></textarea>

                    </div>

                    <div id="supplierMessage" class="small mb-2"></div>

                    <div class="d-flex justify-content-end gap-2">

                        <button type="button"
                                class="btn btn-light border"
                                data-bs-dismiss="modal">

                            Cancel

                        </button>

                        <button type="submit"
                                class="btn btn-primary"
                                id="saveSupplierBtn">

                            Save Supplier

                        </button>

                    </div>

                </form>

            </div>

        </div>

    </div>

</div>


{{-- PRODUCT NOT FOUND MODAL --}}
<div class="modal fade" id="productNotFoundModal" tabindex="-1" data-bs-backdrop="static" data-bs-keyboard="false">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">

            <div class="modal-header">
                <h5 class="modal-title fw-bold text-danger">
                    <i class="bi bi-exclamation-circle me-2"></i>
                    Product Not Found!
                </h5>
                <button type="button" class="btn-close"
                        data-bs-dismiss="modal"></button>
            </div>

            <div class="modal-body">
                This product is not available in the Items list.
                Would you like to add it now?
            </div>

            <div class="modal-footer">
                <button type="button" class="btn btn-light border"
                        data-bs-dismiss="modal">
                    Cancel
                </button>

                <button type="button" class="btn btn-primary"
                        id="openAddProductBtn">
                    <i class="bi bi-plus-lg me-1"></i>
                    Add New Product
                </button>
            </div>

        </div>
    </div>
</div>





{{-- ADD NEW PRODUCT MODAL --}}
<div class="modal fade" id="addProductModal" tabindex="-1" data-bs-backdrop="static" data-bs-keyboard="false">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content">

            <div class="modal-header">
                <h5 class="modal-title fw-bold">
                    <i class="bi bi-box-seam me-2"></i>
                    Add New Product
                </h5>

                <button type="button" class="btn-close"
                        data-bs-dismiss="modal"></button>
            </div>

            <div class="modal-body">

                <form id="stockInProductForm">
                    @csrf

                    <div class="row">

                        <div class="col-md-6 mb-3">
                            <label class="form-label">
                                Barcode <span class="text-danger">*</span>
                            </label>
                            <input type="text" name="barcode"
                                   id="newProductBarcode"
                                   class="form-control" required>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label">
                                Product Name <span class="text-danger">*</span>
                            </label>
                            <input type="text" name="product_name"
                                   class="form-control" required>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label">
                                Category <span class="text-danger">*</span>
                            </label>

                            <select name="category_id" class="form-select" required>
                                <option value="">Select Category</option>

                                @foreach($categories as $category)
                                    <option value="{{ $category->id }}">
                                        {{ $category->category_name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label">
                                Unit <span class="text-danger">*</span>
                            </label>

                            <select name="unit_id" class="form-select" required>
                                <option value="">Select Unit</option>

                                @foreach($units as $unit)
                                    <option value="{{ $unit->id }}">
                                        {{ $unit->unit_name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label">
                                Alert Quantity <span class="text-danger">*</span>
                            </label>

                            <input type="number" name="minimum_stock"
                                   class="form-control" min="0"
                                   step="1" required>
                        </div>

                        <div class="col-md-12 mb-3">
                            <label class="form-label">Description</label>

                            <textarea name="description"
                                      class="form-control"
                                      rows="3"></textarea>
                        </div>

                    </div>

                    <div id="newProductMessage" class="small mb-3"></div>

                    <div class="d-flex justify-content-end gap-2">

                        <button type="button" class="btn btn-light border"
                                data-bs-dismiss="modal">
                            Cancel
                        </button>

                        <button type="submit" class="btn btn-primary"
                                id="saveNewProductBtn">
                            Save Product
                        </button>

                    </div>

                </form>

            </div>
        </div>
    </div>
</div>


<script>

document.addEventListener('DOMContentLoaded', function () {

    const searchInput = document.getElementById('productSearch');
    const searchButton = document.getElementById('searchProductBtn');
    const resultsBox = document.getElementById('productResults');
    const searchMessage = document.getElementById('searchMessage');

    const selectedProducts = document.getElementById('selectedProducts');
    const productCount = document.getElementById('productCount');
    const saveButton = document.getElementById('saveButton');


    // Draft settings
const form = document.getElementById('stockInForm');

const draftFormKey = @json(
    isset($editingReference)
        ? 'stock-in-edit-' . $editingReference
        : 'stock-in-create'
);

const draftShowUrl = @json(route('form-drafts.show', ['formKey' => '__FORM_KEY__']))
    .replace('__FORM_KEY__', encodeURIComponent(draftFormKey));

const draftStoreUrl = @json(route('form-drafts.store', ['formKey' => '__FORM_KEY__']))
    .replace('__FORM_KEY__', encodeURIComponent(draftFormKey));

const draftDeleteUrl = @json(route('form-drafts.destroy', ['formKey' => '__FORM_KEY__']))
    .replace('__FORM_KEY__', encodeURIComponent(draftFormKey));

const csrfToken = form.querySelector('input[name="_token"]').value;

const draftStatus = document.getElementById('draftStatus');

    const supplierForm = document.getElementById('supplierForm');
    const supplierSelect = document.getElementById('supplier_id');

    let productIndex = 0;
    let searchTimer = null;

    let notFoundSearchValue = '';

    // Reference Number validation
const referenceInput = document.getElementById('reference_no');
const referenceMessage = document.getElementById('referenceMessage');

const currentReference = @json($editingReference ?? '');

let referenceIsValid = false;
let referenceCheckPending = false;
let referenceCheckTimer = null;
let referenceRequestId = 0;





// Check Reference Number while typing
function checkReferenceNumber() {

    clearTimeout(referenceCheckTimer);
        referenceRequestId++;

    const referenceNo = referenceInput.value.trim();

    // Reset validation while typing
    referenceIsValid = false;
    referenceCheckPending = false;

    referenceMessage.innerHTML = '';

    updateProductCount();

    if (referenceNo === '') {
        return;
    }

    referenceCheckTimer = setTimeout(async function () {

        referenceCheckPending = true;
        updateProductCount();

        const requestId = referenceRequestId;

        try {

            const response = await fetch(
                `{{ route('stock-in.check-reference') }}?reference_no=${encodeURIComponent(referenceNo)}&current_reference=${encodeURIComponent(currentReference)}`
            );

            const result = await response.json();

            // Ignore older responses
            if (requestId !== referenceRequestId) {
                return;
            }

            referenceCheckPending = false;

            if (result.exists) {

                referenceIsValid = false;

                referenceMessage.innerHTML =
                    `<span class="text-danger">${result.message}</span>`;

            } else {

                referenceIsValid = true;

                referenceMessage.innerHTML =
                    `<span class="text-success">${result.message}</span>`;
            }

        } catch (error) {

            referenceCheckPending = false;
            referenceIsValid = false;

            referenceMessage.innerHTML =
                '<span class="text-danger">Unable to check Reference Number. Please try again.</span>';
        }

        updateProductCount();

    }, 400);
}




// Check Reference Number whenever the user types
referenceInput.addEventListener('input', checkReferenceNumber);

// Check the prefilled value when editing or returning after validation
checkReferenceNumber();

    // HTML escape helper
    function escapeHTML(value) {

        return String(value ?? '').replace(/[&<>"']/g, function (char) {

            return {
                '&': '&amp;',
                '<': '&lt;',
                '>': '&gt;',
                '"': '&quot;',
                "'": '&#039;'
            }[char];

        });

    }


    // Update product count and save button
    function updateProductCount() {

        const rows = selectedProducts.querySelectorAll('.selected-product-row');

        productCount.textContent =
            rows.length + (rows.length === 1 ? ' Product' : ' Products');

        saveButton.disabled = rows.length === 0 || !referenceIsValid || referenceCheckPending;

        const emptyRow = document.getElementById('emptyRow');

        if (emptyRow) {
            emptyRow.style.display = rows.length === 0 ? '' : 'none';
        }

    }


    const today = @json(now()->toDateString());


    // Add selected product to table
    function addProduct(product, isExisting = false) {

    console.log('Selected product object:', product);

    const productId = product.id ?? product.product_id;

if (!productId) {
    console.error('Product ID is missing:', product);
    alert('Product ID is missing. Please search for the product again.');
    return;
}
    

    // Prevent the same product from being added twice.
    const duplicate = Array.from(
        selectedProducts.querySelectorAll('.selected-product-row')
    ).some(function (row) {
        return row.dataset.productId == productId;
    });
    if (duplicate) {
        searchMessage.innerHTML =
            '<span class="text-warning"><i class="bi bi-exclamation-triangle"></i> This product is already in the Stock In list.</span>';
        searchInput.value = '';
        resultsBox.style.display = 'none';
        searchInput.focus();
        return;
    }
const rows = selectedProducts.querySelectorAll('.selected-product-row');
    const emptyRow = document.getElementById('emptyRow');
    if (emptyRow) {
        emptyRow.remove();
    }
    const row = document.createElement('tr');

    row.className = 'selected-product-row';
    row.dataset.productId = productId;

    row.innerHTML = `

        <td>
            <span class="fw-semibold">${escapeHTML(product.barcode)}</span>

            <input type="hidden"
                   name="products[${productIndex}][barcode]"
                   value="${escapeHTML(product.barcode)}">
        </td>

        <td>
            <div class="fw-semibold">${escapeHTML(product.product_name)}</div>

            <input type="hidden"
                   name="products[${productIndex}][product_id]"
                   value="${escapeHTML(productId)}">
        </td>

        <td>${escapeHTML(product.category || '-')}</td>

        <td>
    <input type="number"
           name="products[${productIndex}][quantity]"
           class="form-control form-control-sm quantity-input"
           min="0.001"
           step="0.001"
           placeholder="Quantity"
           value="${isExisting ? escapeHTML(product.quantity) : ''}"
           required>
</td>

<td>
    <span class="badge bg-success">
        ${escapeHTML(product.available_stock ?? 0)}
    </span>
</td>

<td>${escapeHTML(product.unit || '-')}</td>

        <td>
           <input type="date"
       name="products[${productIndex}][expiry_date]"
       class="form-control form-control-sm expiry-input"
       min="${today}"
       value="${isExisting ? escapeHTML(product.expiry_date || '') : ''}">
        </td>

        <td>
            <button type="button"
                    class="remove-product"
                    title="Remove product">

                <i class="bi bi-trash"></i>

            </button>
        </td>

    `;

    selectedProducts.prepend(row);

    productIndex++;

    updateProductCount();

    if (!isExisting) {

        searchMessage.innerHTML =
            '<span class="text-success"><i class="bi bi-check-circle"></i> Product added successfully.</span>';

        searchInput.value = '';
        resultsBox.style.display = 'none';
        searchInput.focus();
    }
}

// Load saved products when editing an existing Stock In entry.
const existingProducts = @json($existingProducts ?? []);

existingProducts.forEach(function (product) {
    addProduct(product, true);
});

updateProductCount();



// Restore saved Stock In draft
fetch(draftShowUrl)
    .then(response => response.json())
    .then(data => {
        if (!data.draft) {
    draftReady = true;
    return;
}

        const draft = data.draft;

        // Restore supplier and reference number
        supplierSelect.value = draft.supplier_id || '';
        supplierSelect.dispatchEvent(new Event('change'));

        const referenceInput = document.getElementById('reference_no');
        referenceInput.value = draft.reference_no || '';
        referenceInput.dispatchEvent(new Event('input'));

        // Replace the initially loaded products with draft products
        selectedProducts.innerHTML = '';
        productIndex = 0;

        // addProduct() inserts at the top, so reverse the array
        (draft.products || []).slice().reverse().forEach(product => {
            addProduct(product, true);

            const rows = selectedProducts.querySelectorAll('.selected-product-row');
            const row = rows[0];

            if (row) {
                row.querySelector('.quantity-input').value = product.quantity || '';
                row.querySelector('.expiry-input').value = product.expiry_date || '';
            }
        });

        updateProductCount();
if (draftStatus) {
    draftStatus.textContent = 'Draft restored successfully.';
}

draftReady = true;
    })
    .catch(error => {
        console.error('Error restoring draft:', error);
        draftReady = true;
    });


// Automatic Stock In draft saving

let draftReady = false;
let draftSaveTimer = null;

function collectDraftData() {
    const products = Array.from(
        selectedProducts.querySelectorAll('.selected-product-row')
    ).map(row => ({
        product_id: row.querySelector('input[name$="[product_id]"]')?.value || '',
        barcode: row.querySelector('input[name$="[barcode]"]')?.value || '',
        product_name: row.cells[1].querySelector('.fw-semibold')?.textContent.trim() || '',
        category: row.cells[2]?.textContent.trim() || '',
        available_stock: row.cells[4]?.textContent.trim() || '',
        unit: row.cells[5]?.textContent.trim() || '',
        quantity: row.querySelector('.quantity-input')?.value || '',
        expiry_date: row.querySelector('.expiry-input')?.value || ''
    }));

    return {
        supplier_id: supplierSelect.value,
        reference_no: document.getElementById('reference_no').value,
        products: products
    };
}

function scheduleDraftSave() {
    if (!draftReady) return;

    clearTimeout(draftSaveTimer);

    draftStatus.textContent = 'Saving draft...';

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
        .then(data => {
            draftStatus.textContent = 'Draft saved automatically.';
        })
        .catch(error => {
            console.error('Draft saving error:', error);
            draftStatus.textContent = 'Unable to save draft.';
        });
    }, 800);
}

// Save when supplier, reference, quantity or expiry changes
form.addEventListener('input', scheduleDraftSave);
form.addEventListener('change', scheduleDraftSave);

// Detect products being added or removed
const draftObserver = new MutationObserver(scheduleDraftSave);

draftObserver.observe(selectedProducts, {
    childList: true
});

    // Search products
    async function searchProducts(showNotFoundModal = false) {

        const search = searchInput.value.trim();

        if (!search) {

            resultsBox.style.display = 'none';

            searchMessage.innerHTML =
                '<span class="text-danger">Enter a product name or barcode.</span>';

            return;

        }


        resultsBox.style.display = 'block';

        resultsBox.innerHTML =
            '<div class="p-3 text-muted">Searching products...</div>';

        searchMessage.innerHTML = '';


        try {

            const response = await fetch(
                "{{ route('stock-in.product-lookup') }}" +
                "?search=" + encodeURIComponent(search),
                {
                    headers: {
                        'Accept': 'application/json'
                    }
                }
            );

            const data = await response.json();

            // Check whether the product was not found.
if (
    response.status === 404 ||
    (response.ok && data.success && (!data.products || data.products.length === 0))
) {

    resultsBox.style.display = 'none';
    resultsBox.innerHTML = '';
    searchMessage.innerHTML = '';

    notFoundSearchValue = search;

    bootstrap.Modal.getOrCreateInstance(
        document.getElementById('productNotFoundModal')
    ).show();

    return;
}

if (!response.ok || !data.success) {
    throw new Error(data.message || 'Unable to search products.');
}


            // If barcode exactly matches, add product immediately.
            const exactBarcode = data.products.find(function (product) {

                return String(product.barcode).toLowerCase() === search.toLowerCase();

            });

            if (exactBarcode) {

                addProduct(exactBarcode);
                return;

            }


            // Otherwise show matching products for selection.
            resultsBox.innerHTML = '';

            data.products.forEach(function (product) {

                const result = document.createElement('div');

                result.className = 'product-result';

                result.innerHTML = `
                    <div class="fw-semibold">${escapeHTML(product.product_name)}</div>

                    <small class="text-muted">
                        Barcode: ${escapeHTML(product.barcode)}
                        &nbsp; | &nbsp;
                        Category: ${escapeHTML(product.category || '-')}
                        &nbsp; | &nbsp;
                        Unit: ${escapeHTML(product.unit || '-')}
                    </small>
                `;

                result.addEventListener('click', function () {

                    addProduct(product);

                });

                resultsBox.appendChild(result);

            });

            resultsBox.style.display = 'block';

        } catch (error) {

            resultsBox.innerHTML = '';

            resultsBox.style.display = 'none';

            searchMessage.innerHTML =
                '<span class="text-danger">' + escapeHTML(error.message) + '</span>';

        }

    }


    // Search button
    searchButton.addEventListener('click', () => searchProducts(true));



   // Open Add New Product popup
document.getElementById('openAddProductBtn').addEventListener('click', function () {

    const notFoundElement = document.getElementById('productNotFoundModal');
    const addProductElement = document.getElementById('addProductModal');

    const notFoundModal = bootstrap.Modal.getInstance(notFoundElement);

    // Wait until the first modal has completely closed.
    notFoundElement.addEventListener('hidden.bs.modal', function openProductModal() {

        notFoundElement.removeEventListener('hidden.bs.modal', openProductModal);

        const productForm = document.getElementById('stockInProductForm');

        productForm.reset();

        // Fill the barcode entered in the search field.
        document.getElementById('newProductBarcode').value = notFoundSearchValue;

        document.getElementById('newProductMessage').innerHTML = '';

        bootstrap.Modal.getOrCreateInstance(addProductElement).show();

    });

    if (notFoundModal) {
        notFoundModal.hide();
    }

});

// Save new product from Stock In popup
document.getElementById('stockInProductForm').addEventListener('submit', async function (event) {

    event.preventDefault();

    const form = this;
    const saveBtn = document.getElementById('saveNewProductBtn');
    const message = document.getElementById('newProductMessage');

    saveBtn.disabled = true;
    saveBtn.textContent = 'Saving...';
    message.innerHTML = '';

    try {

        const response = await fetch("{{ route('stock-in.product.store') }}", {
            method: 'POST',
            body: new FormData(form),
            headers: {
                'Accept': 'application/json',
                'X-Requested-With': 'XMLHttpRequest'
            }
        });

        const data = await response.json();

        if (!response.ok || !data.success) {

            if (data.errors) {
                throw new Error(
                    Object.values(data.errors).flat().join('\n')
                );
            }

            throw new Error(data.message || 'Unable to save product.');
        }

        // Close Add New Product popup
        const modalElement = document.getElementById('addProductModal');
        const modal = bootstrap.Modal.getInstance(modalElement);

        if (modal) {
            modal.hide();
        }

        // Automatically add the new product to Stock In table
        console.log('Product response from Laravel:', data.product);
addProduct(data.product);

        // Clear popup form
        form.reset();

    } catch (error) {

        message.innerHTML =
            '<span class="text-danger">' +
            escapeHTML(error.message).replace(/\n/g, '<br>') +
            '</span>';

    } finally {

        saveBtn.disabled = false;
        saveBtn.textContent = 'Save Product';

    }

});



    // Barcode scanner normally sends Enter after scanning.
    searchInput.addEventListener('keydown', function (event) {

        if (event.key === 'Enter') {

            event.preventDefault();

            clearTimeout(searchTimer);

            searchProducts(true);

        }

    });


    // Search suggestions while typing.
    searchInput.addEventListener('input', function () {

        clearTimeout(searchTimer);

        const value = this.value.trim();

        if (!value) {

            resultsBox.style.display = 'none';
            searchMessage.innerHTML = '';

            return;

        }

        searchTimer = setTimeout(searchProducts, 400);

    });


   // Remove individual product with confirmation
selectedProducts.addEventListener('click', function (event) {

    const button = event.target.closest('.remove-product');

    if (!button) {
        return;
    }

    const confirmDelete = confirm(
        'Are you sure you want to remove this product?'
    );

    if (!confirmDelete) {
        return;
    }

    button.closest('tr').remove();

    updateProductCount();

});


    // Clear all selected products
    document.getElementById('clearAllBtn').addEventListener('click', function () {

        if (!confirm('Are you sure you want to remove all selected products?')) {
            return;
        }

        selectedProducts.innerHTML = `
            <tr id="emptyRow">
                <td colspan="8" class="empty-row">
                    <i class="bi bi-inbox fs-3 d-block mb-2"></i>
                    No products added yet.
                </td>
            </tr>
        `;

        productIndex = 0;

        updateProductCount();

    });


    // Prevent submission if supplier or reference is missing.
    document.getElementById('stockInForm').addEventListener('submit', function (event) {

        // Prevent submission if Reference Number is invalid or still checking
    if (!referenceIsValid || referenceCheckPending) {
        event.preventDefault();

        referenceMessage.innerHTML =
            '<span class="text-danger">Please enter a valid, available Reference Number.</span>';

        referenceInput.focus();
        return;
    }

        const rows = selectedProducts.querySelectorAll('.selected-product-row');

        if (rows.length === 0) {

            event.preventDefault();

            alert('Please add at least one product.');

            return;

        }

        for (const row of rows) {

            const quantity = row.querySelector('.quantity-input');

            if (!quantity.value || Number(quantity.value) <= 0) {

                event.preventDefault();

                quantity.focus();

                alert('Please enter a valid purchase quantity for every product.');

                return;

            }

        }

       // Stop automatic draft saving when submitting Stock In.
clearTimeout(draftSaveTimer);
draftReady = false;
draftObserver.disconnect();

saveButton.disabled = true;
saveButton.innerHTML = '<span class="spinner-border spinner-border-sm me-1"></span> Saving...';

    });


    // ADD NEW SUPPLIER
    supplierForm.addEventListener('submit', async function (event) {

        event.preventDefault();

        const saveSupplierBtn = document.getElementById('saveSupplierBtn');
        const supplierMessage = document.getElementById('supplierMessage');

        saveSupplierBtn.disabled = true;
        saveSupplierBtn.textContent = 'Saving...';

        supplierMessage.innerHTML = '';


        try {

            const response = await fetch(
                "{{ route('stock-in.suppliers.store') }}",
                {
                    method: 'POST',

                    body: new FormData(supplierForm),

                    headers: {
                        'Accept': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest'
                    }
                }
            );

            const data = await response.json();

            if (!response.ok || !data.success) {

                if (data.errors) {

                    const errors = Object.values(data.errors).flat();

                    throw new Error(errors.join('<br>'));

                }

                throw new Error(data.message || 'Unable to save supplier.');

            }


            // Add the new supplier to dropdown.
            const option = document.createElement('option');

            option.value = data.supplier.id;
            option.textContent = data.supplier.supplier_name;
            option.selected = true;

            supplierSelect.appendChild(option);


            supplierMessage.innerHTML =
                '<span class="text-success">' + escapeHTML(data.message) + '</span>';

            supplierForm.reset();

            setTimeout(function () {

                const modalElement = document.getElementById('addSupplierModal');

                const modal = bootstrap.Modal.getInstance(modalElement);

                if (modal) {
                    modal.hide();
                }

            }, 600);


        } catch (error) {

            supplierMessage.innerHTML =
                '<span class="text-danger">' + escapeHTML(error.message).replace(/&lt;br&gt;/g, '<br>') + '</span>';

        } finally {

            saveSupplierBtn.disabled = false;
            saveSupplierBtn.textContent = 'Save Supplier';

        }

    });


    updateProductCount();

});

</script>

@endsection

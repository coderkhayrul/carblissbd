@extends('admin.layouts.app')

@section('admin-content')
<h4 class="mb-4">Free Delivery</h4>

@if (session('success'))
    <div class="alert alert-success" role="status">{{ session('success') }}</div>
@endif
@if ($errors->any())
    <div class="alert alert-danger" role="alert">{{ $errors->first() }}</div>
@endif

<div class="card">
    <div class="card-body">
        <p>A cart containing at least one eligible product gets free delivery for the entire order. All variations of an eligible product qualify.</p>
        <form class="row g-3 align-items-end" method="GET" action="{{ route('admin.free-delivery.index') }}">
            <div class="col-12 col-md-6">
                <label for="free-delivery-search" class="form-label">Product name or SKU</label>
                <input name="search" id="free-delivery-search" class="form-control" maxlength="100" value="{{ $filters['search'] ?? '' }}">
            </div>
            <div class="col-sm-6 col-md-3">
                <label for="free-delivery-state" class="form-label">Free delivery</label>
                <select name="enabled" id="free-delivery-state" class="form-select">
                    <option value="">All products</option>
                    <option value="1" @selected(($filters['enabled'] ?? null) === '1')>Enabled</option>
                    <option value="0" @selected(($filters['enabled'] ?? null) === '0')>Disabled</option>
                </select>
            </div>
            <div class="col-auto"><button class="btn btn-outline-primary" type="submit">Filter</button></div>
        </form>
    </div>
    <form method="POST" action="{{ route('admin.free-delivery.update') }}">
        @csrf
        @method('PATCH')
        <div class="table-responsive">
            <table class="table align-middle">
                <thead><tr>
                    <th><input type="checkbox" class="form-check-input" id="free-delivery-select-page" aria-label="Select products on this page" @disabled($products->isEmpty())></th>
                    <th>Product</th><th>SKU</th><th>Storefront</th><th>Free Delivery</th>
                </tr></thead>
                <tbody>
                    @forelse ($products as $product)
                        <tr>
                            <td><input type="checkbox" class="form-check-input" name="products[]" value="{{ $product->id }}" aria-label="Select {{ $product->name }}"></td>
                            <td>{{ $product->name }}</td>
                            <td>{{ $product->sku ?: '—' }}</td>
                            <td>{{ $product->status && $product->publish ? 'Available' : 'Hidden' }}</td>
                            <td><span class="badge {{ $product->free_delivery ? 'bg-label-success' : 'bg-label-secondary' }}">{{ $product->free_delivery ? 'Enabled' : 'Disabled' }}</span></td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="text-center py-4">No matching products.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="card-body d-flex flex-wrap gap-2">
            <button class="btn btn-primary" name="enabled" value="1" @disabled($products->isEmpty())>Enable for selected</button>
            <button class="btn btn-outline-secondary" name="enabled" value="0" @disabled($products->isEmpty())>Disable for selected</button>
        </div>
    </form>
    <div class="px-4">{{ $products->links('pagination::bootstrap-5') }}</div>
</div>
@endsection

@push('backend_script')
<script>
    (() => {
        const selectPage = document.getElementById('free-delivery-select-page');
        const rows = [...selectPage.form.querySelectorAll('[name="products[]"]')];

        selectPage.addEventListener('change', () => {
            rows.forEach(row => { row.checked = selectPage.checked; });
        });
        rows.forEach(row => row.addEventListener('change', () => {
            const count = rows.filter(item => item.checked).length;
            selectPage.checked = count === rows.length;
            selectPage.indeterminate = count > 0 && count < rows.length;
        }));
    })();
</script>
@endpush

@extends('admin.layouts.app')

@section('admin-content')
<h4 class="mb-4">Send SMS</h4>
@if (session('bulk_sms_status'))
    <div class="alert alert-success" role="status">{{ session('bulk_sms_status') }}</div>
@endif
@if (session('bulk_sms_error'))
    <div class="alert alert-warning" role="alert">{{ session('bulk_sms_error') }}</div>
@endif
@if ($errors->any())
    <div class="alert alert-danger" role="alert">{{ $errors->first() }}</div>
@endif
<form method="POST" action="{{ route('admin.customers.bulk-sms.store') }}" id="bulk-sms-form">
    @csrf
    <input type="hidden" name="token" value="{{ old('token', $token) }}">
    <input type="hidden" name="recipients" id="sms-recipients" value="{{ old('recipients', '[]') }}">
    <div class="row g-4">
        <div class="col-12 col-lg-7">
            <div class="card"><div class="card-body">
                <h5>Recipients</h5>
                <label for="sms-search" class="form-label">Search by name or mobile</label>
                <input class="form-control mb-3" type="search" id="sms-search">
                <div class="d-flex flex-wrap align-items-center gap-2 mb-3">
                    <button type="button" class="btn btn-outline-primary btn-sm" id="sms-select-all">Select all</button>
                    <button type="button" class="btn btn-outline-secondary btn-sm" id="sms-clear">Clear selection</button>
                    <label class="form-check mb-0"><input type="checkbox" class="form-check-input" id="sms-only-selected"> Show selected only</label>
                    <span class="small text-muted" id="sms-count" role="status"></span>
                </div>
                <div class="list-group overflow-auto" style="max-height: 26rem">
                    @forelse ($recipients as $recipient)
                        <label class="list-group-item d-flex align-items-center gap-3" data-sms-row>
                            <input type="checkbox" class="form-check-input flex-shrink-0" value="{{ $recipient->id }}">
                            <span class="text-break">{{ $recipient->name }}<br><small>{{ $recipient->mobile }}</small></span>
                        </label>
                    @empty
                        <p class="text-muted">No customers with valid mobile numbers.</p>
                    @endforelse
                </div>
                <p class="small text-muted mt-3 mb-0">Uncheck a number to remove it from this send. Only one recipient per valid mobile number is listed.</p>
            </div></div>
        </div>
        <div class="col-12 col-lg-5">
            <div class="card"><div class="card-body">
                <label for="sms-message" class="form-label">Custom message</label>
                <textarea id="sms-message" name="message" class="form-control" rows="7" maxlength="1000" required>{{ old('message') }}</textarea>
                <p class="small text-muted mt-2" id="sms-length"></p>
                <label class="form-check mb-3"><input class="form-check-input" type="checkbox" name="confirmed" value="1" required> I confirm the selected recipients and message.</label>
                <button type="submit" class="btn btn-primary" id="sms-submit" disabled>Queue SMS</button>
            </div></div>
        </div>
    </div>
</form>
<div class="card mt-4">
    <h5 class="card-header">Recent SMS attempts</h5>
    <div class="table-responsive">
        <table class="table align-middle">
            <thead><tr><th>Mobile</th><th>Status</th><th>Gateway response</th><th>Created</th></tr></thead>
            <tbody>
            @forelse ($recentSms as $sms)
                <tr>
                    <td>{{ $sms->phone }}</td>
                    <td>{{ ucfirst($sms->status) }}</td>
                    <td>{{ $sms->http_status ? 'HTTP ' . $sms->http_status : '' }} {{ $sms->error }}</td>
                    <td>{{ $sms->created_at }}</td>
                </tr>
            @empty
                <tr><td colspan="4">No SMS attempts yet.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection

@push('backend_script')
<script>
(() => {
    const form = document.getElementById('bulk-sms-form');
    const payload = document.getElementById('sms-recipients');
    const search = document.getElementById('sms-search');
    const selectedOnly = document.getElementById('sms-only-selected');
    const count = document.getElementById('sms-count');
    const message = document.getElementById('sms-message');
    const length = document.getElementById('sms-length');
    const submit = document.getElementById('sms-submit');
    const rows = Array.from(form.querySelectorAll('[data-sms-row]'), row => ({
        row,
        checkbox: row.querySelector('input'),
        searchText: row.textContent.toLowerCase(),
    }));
    let previous = [];
    try {
        const parsed = JSON.parse(payload.value);
        if (Array.isArray(parsed)) previous = parsed;
    } catch {}
    const selected = new Set(previous);
    rows.forEach(({checkbox}) => { checkbox.checked = selected.has(Number(checkbox.value)); });

    function refresh() {
        const query = search.value.trim().toLowerCase();
        const ids = [];
        for (const {row, checkbox, searchText} of rows) {
            if (checkbox.checked) ids.push(Number(checkbox.value));
            row.classList.toggle('d-none', !searchText.includes(query) || (selectedOnly.checked && !checkbox.checked));
        }
        payload.value = JSON.stringify(ids);
        count.textContent = ids.length + ' selected';
        length.textContent = message.value.length + ' / 1000 characters';
        submit.disabled = !ids.length || !message.value.trim();
    }

    document.getElementById('sms-select-all').addEventListener('click', () => {
        rows.forEach(({checkbox}) => { checkbox.checked = true; });
        refresh();
    });
    document.getElementById('sms-clear').addEventListener('click', () => {
        rows.forEach(({checkbox}) => { checkbox.checked = false; });
        refresh();
    });
    form.addEventListener('change', refresh);
    search.addEventListener('input', refresh);
    message.addEventListener('input', refresh);
    form.addEventListener('submit', () => { submit.disabled = true; });
    refresh();
})();
</script>
@endpush

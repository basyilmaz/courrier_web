@extends('layouts.master')

@section('title', 'Kurye Düzenle')

@section('content')
    <div class="container-fluid">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h1 class="h3 mb-0">Kurye Düzenle</h1>
            <a class="btn btn-outline-secondary" href="{{ route('master.couriers.index') }}">Geri</a>
        </div>

        @if($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @if(session('status'))
            <div class="alert alert-success">{{ session('status') }}</div>
        @endif

        <div class="card shadow-sm">
            <div class="card-body">
                <form method="POST" action="{{ route('master.couriers.update', $courier) }}">
                    @csrf
                    @method('PUT')

                    <div class="row mb-3">
                        <div class="col-md-3">
                            <label class="form-label">Kod</label>
                            <input type="text" name="code" class="form-control" value="{{ old('code', $courier->code) }}">
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">Ad</label>
                            <input type="text" name="first_name" class="form-control" value="{{ old('first_name', $courier->first_name) }}" required>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">Soyad</label>
                            <input type="text" name="last_name" class="form-control" value="{{ old('last_name', $courier->last_name) }}" required>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">Telefon</label>
                            <input type="text" name="phone" class="form-control" value="{{ old('phone', $courier->phone) }}" required>
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-3">
                            <label class="form-label">Alternatif Telefon</label>
                            <input type="text" name="phone_alt" class="form-control" value="{{ old('phone_alt', $courier->phone_alt) }}">
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">E-posta</label>
                            <input type="email" name="email" class="form-control" value="{{ old('email', $courier->email) }}">
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">Araç Tipi</label>
                            <input type="text" name="vehicle_type" class="form-control" value="{{ old('vehicle_type', $courier->vehicle_type) }}" required>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">Plaka</label>
                            <input type="text" name="vehicle_plate" class="form-control" value="{{ old('vehicle_plate', $courier->vehicle_plate) }}">
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-3">
                            <label class="form-label">Çalışma Tipi</label>
                            <input type="text" name="employment_type" class="form-control" value="{{ old('employment_type', $courier->employment_type) }}">
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">Sözleşme Tipi</label>
                            <input type="text" name="contract_type" class="form-control" value="{{ old('contract_type', $courier->contract_type) }}">
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">Durum</label>
                            <select name="status" class="form-select">
                                <option value="active" {{ old('status', $courier->status) === 'active' ? 'selected' : '' }}>Aktif</option>
                                <option value="inactive" {{ old('status', $courier->status) === 'inactive' ? 'selected' : '' }}>Pasif</option>
                                <option value="blocked" {{ old('status', $courier->status) === 'blocked' ? 'selected' : '' }}>Bloke</option>
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">Workflow State</label>
                            <input type="text" name="workflow_state" class="form-control" value="{{ old('workflow_state', $courier->workflow_state) }}">
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-4">
                            <label class="form-label">Baz Ücret</label>
                            <input type="number" step="0.01" name="base_fee" class="form-control" value="{{ old('base_fee', $courier->base_fee) }}">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Teslimat Başına Ücret</label>
                            <input type="number" step="0.01" name="per_delivery_fee" class="form-control" value="{{ old('per_delivery_fee', $courier->per_delivery_fee) }}">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">KM Başına Ücret</label>
                            <input type="number" step="0.01" name="per_km_fee" class="form-control" value="{{ old('per_km_fee', $courier->per_km_fee) }}">
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Notlar</label>
                        <textarea name="notes" class="form-control" rows="3">{{ old('notes', $courier->notes) }}</textarea>
                    </div>

                    <div class="d-flex justify-content-end">
                        <button type="submit" class="btn btn-primary">Güncelle</button>
                    </div>
                </form>
            </div>
        </div>

        {{-- Tenant İlişkileri --}}
        <div class="card shadow-sm mt-4">
            <div class="card-header">
                <h5 class="mb-0">Tenant İlişkileri</h5>
            </div>
            <div class="card-body">
                <form method="POST" action="{{ route('master.couriers.tenants.attach', ['courier' => $courier->id, 'tenant' => 0]) }}" id="attachTenantForm">
                    @csrf
                    <div class="row g-3 align-items-end">
                        <div class="col-md-6">
                            <label class="form-label">Tenant</label>
                            <select name="tenant_select" class="form-select" id="tenantSelect">
                                @foreach($tenants as $tenant)
                                    <option value="{{ $tenant->id }}">{{ $tenant->name }} ({{ $tenant->slug }})</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-2 d-grid">
                            <button type="button" class="btn btn-success" onclick="attachTenant()">İlişkilendir</button>
                        </div>
                    </div>
                </form>

                <hr>
                <h6>Bağlı Tenantlar</h6>
                @forelse($courier->tenants as $tenant)
                    <div class="d-flex justify-content-between align-items-center border rounded p-2 mb-2">
                        <div>
                            <strong>{{ $tenant->name }}</strong>
                            <span class="text-muted">({{ $tenant->slug }})</span>
                        </div>
                        <form method="POST" action="{{ route('master.couriers.tenants.detach', ['courier' => $courier->id, 'tenant' => $tenant->id]) }}">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-sm btn-outline-danger" onclick="return confirm('İlişiği kesilsin mi?')">Kaldır</button>
                        </form>
                    </div>
                @empty
                    <p class="text-muted">Bu kuryeye bağlı tenant yok.</p>
                @endforelse
            </div>
        </div>
    </div>

    <script>
        function attachTenant() {
            const select = document.getElementById('tenantSelect');
            const tenantId = select.value;
            const form = document.getElementById('attachTenantForm');
            form.action = form.action.replace('/0', '/' + tenantId);
            form.submit();
        }
    </script>
@endsection

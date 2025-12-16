@extends('layouts.master')

@section('title', 'Yeni Kurye')

@section('content')
    <div class="container-fluid">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h1 class="h3 mb-0">Yeni Kurye</h1>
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

        <div class="card shadow-sm">
            <div class="card-body">
                <form method="POST" action="{{ route('master.couriers.store') }}">
                    @csrf

                    <div class="row mb-3">
                        <div class="col-md-3">
                            <label class="form-label">Kod</label>
                            <input type="text" name="code" class="form-control" value="{{ old('code') }}">
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">Ad</label>
                            <input type="text" name="first_name" class="form-control" value="{{ old('first_name') }}" required>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">Soyad</label>
                            <input type="text" name="last_name" class="form-control" value="{{ old('last_name') }}" required>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">Telefon</label>
                            <input type="text" name="phone" class="form-control" value="{{ old('phone') }}" required>
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-3">
                            <label class="form-label">Alternatif Telefon</label>
                            <input type="text" name="phone_alt" class="form-control" value="{{ old('phone_alt') }}">
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">E-posta</label>
                            <input type="email" name="email" class="form-control" value="{{ old('email') }}">
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">Araç Tipi</label>
                            <input type="text" name="vehicle_type" class="form-control" value="{{ old('vehicle_type') }}" required>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">Plaka</label>
                            <input type="text" name="vehicle_plate" class="form-control" value="{{ old('vehicle_plate') }}">
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-3">
                            <label class="form-label">Çalışma Tipi</label>
                            <input type="text" name="employment_type" class="form-control" value="{{ old('employment_type', 'freelance') }}">
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">Sözleşme Tipi</label>
                            <input type="text" name="contract_type" class="form-control" value="{{ old('contract_type') }}">
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">Durum</label>
                            <select name="status" class="form-select">
                                <option value="active" {{ old('status', 'active') === 'active' ? 'selected' : '' }}>Aktif</option>
                                <option value="inactive" {{ old('status') === 'inactive' ? 'selected' : '' }}>Pasif</option>
                                <option value="blocked" {{ old('status') === 'blocked' ? 'selected' : '' }}>Bloke</option>
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">Workflow State</label>
                            <input type="text" name="workflow_state" class="form-control" value="{{ old('workflow_state', 'idle') }}">
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-4">
                            <label class="form-label">Baz Ücret</label>
                            <input type="number" step="0.01" name="base_fee" class="form-control" value="{{ old('base_fee') }}">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Teslimat Başına Ücret</label>
                            <input type="number" step="0.01" name="per_delivery_fee" class="form-control" value="{{ old('per_delivery_fee') }}">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">KM Başına Ücret</label>
                            <input type="number" step="0.01" name="per_km_fee" class="form-control" value="{{ old('per_km_fee') }}">
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Notlar</label>
                        <textarea name="notes" class="form-control" rows="3">{{ old('notes') }}</textarea>
                    </div>

                    <div class="d-flex justify-content-end">
                        <button type="submit" class="btn btn-primary">Kaydet</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection

@extends('layouts.master')

@section('title', 'Yeni Fiyat Kuralı')

@section('content')
    <div class="container-fluid">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h1 class="h3 mb-0">Yeni Fiyat Kuralı</h1>
            <a class="btn btn-outline-secondary" href="{{ route('tenant.pricing_rules.index', ['tenant' => request()->route('tenant')]) }}">Geri</a>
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
                <form method="POST" action="{{ route('tenant.pricing_rules.store', ['tenant' => request()->route('tenant')]) }}">
                    @csrf

                    <div class="row mb-3">
                        <div class="col-md-4">
                            <label class="form-label">Kural Tipi</label>
                            <select name="rule_type" class="form-select" required>
                                <option value="base" {{ old('rule_type') === 'distance' ? '' : 'selected' }}>Base</option>
                                <option value="distance" {{ old('rule_type') === 'distance' ? 'selected' : '' }}>Distance</option>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Ad</label>
                            <input type="text" name="name" class="form-control" value="{{ old('name') }}" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Değer Tipi</label>
                            <select name="value_type" class="form-select" required>
                                <option value="fixed" {{ old('value_type') === 'fixed' ? 'selected' : '' }}>Fixed</option>
                                <option value="per_unit" {{ old('value_type') === 'per_unit' ? 'selected' : '' }}>Per Unit</option>
                                <option value="percent" {{ old('value_type') === 'percent' ? 'selected' : '' }}>Percent</option>
                            </select>
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-4">
                            <label class="form-label">Tutar</label>
                            <input type="number" step="0.01" name="amount" class="form-control" value="{{ old('amount') }}" required>
                        </div>
                        <div class="col-md-2">
                            <label class="form-label">Para Birimi</label>
                            <input type="text" name="currency" class="form-control" value="{{ old('currency', 'TRY') }}">
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">Min Değer</label>
                            <input type="number" step="0.01" name="min_value" class="form-control" value="{{ old('min_value') }}">
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">Max Değer</label>
                            <input type="number" step="0.01" name="max_value" class="form-control" value="{{ old('max_value') }}">
                        </div>
                    </div>

                    <div class="mb-3 form-check">
                        <input type="checkbox" name="is_active" value="1" class="form-check-input" id="is_active" {{ old('is_active', true) ? 'checked' : '' }}>
                        <label for="is_active" class="form-check-label">Aktif</label>
                    </div>

                    <div class="d-flex justify-content-end">
                        <button type="submit" class="btn btn-primary">Kaydet</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection

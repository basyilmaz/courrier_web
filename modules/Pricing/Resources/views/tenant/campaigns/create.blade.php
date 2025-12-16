@extends('layouts.master')

@section('title', 'Yeni Kampanya')

@section('content')
    <div class="container-fluid">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h1 class="h3 mb-0">Yeni Kampanya</h1>
            <a class="btn btn-outline-secondary" href="{{ route('tenant.campaigns.index', ['tenant' => request()->route('tenant')]) }}">Geri</a>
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
                <form method="POST" action="{{ route('tenant.campaigns.store', ['tenant' => request()->route('tenant')]) }}">
                    @csrf

                    <div class="row mb-3">
                        <div class="col-md-4">
                            <label class="form-label">Kampanya Kodu</label>
                            <input type="text" name="code" class="form-control" value="{{ old('code') }}" required>
                        </div>
                        <div class="col-md-8">
                            <label class="form-label">Ad</label>
                            <input type="text" name="name" class="form-control" value="{{ old('name') }}" required>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Açıklama</label>
                        <textarea name="description" class="form-control" rows="3">{{ old('description') }}</textarea>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-4">
                            <label class="form-label">İndirim Tipi</label>
                            <select name="discount_type" class="form-select" required>
                                <option value="percent" {{ old('discount_type') === 'percent' ? 'selected' : '' }}>Percent</option>
                                <option value="fixed" {{ old('discount_type') === 'fixed' ? 'selected' : '' }}>Fixed</option>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">İndirim Değeri</label>
                            <input type="number" step="0.01" name="discount_value" class="form-control" value="{{ old('discount_value') }}" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Para Birimi</label>
                            <input type="text" name="currency" class="form-control" value="{{ old('currency', 'TRY') }}">
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label class="form-label">Geçerlilik Başlangıcı</label>
                            <input type="datetime-local" name="valid_from" class="form-control" value="{{ old('valid_from') }}">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Geçerlilik Bitişi</label>
                            <input type="datetime-local" name="valid_until" class="form-control" value="{{ old('valid_until') }}">
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label class="form-label">Maks Kullanım</label>
                            <input type="number" name="max_usage" class="form-control" value="{{ old('max_usage') }}">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Kişi Başı Maks Kullanım</label>
                            <input type="number" name="per_customer_max_usage" class="form-control" value="{{ old('per_customer_max_usage') }}">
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

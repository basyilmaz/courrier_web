@extends('layouts.master')

@section('title', 'Yeni Tenant Oluştur')

@section('content')
    <div class="container-fluid">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h1 class="h3 mb-0">Yeni Tenant</h1>
            <a class="btn btn-outline-secondary" href="{{ route('master.tenants.index') }}">Geri</a>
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
                <form method="POST" action="{{ route('master.tenants.store') }}">
                    @csrf

                    <div class="mb-3">
                        <label class="form-label">Ad</label>
                        <input type="text" name="name" class="form-control" value="{{ old('name') }}" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Slug</label>
                        <input type="text" name="slug" class="form-control" value="{{ old('slug') }}" required>
                        <small class="text-muted">URL'de kullanılacak benzersiz değer (örn: acme)</small>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Plan (opsiyonel)</label>
                            <input type="text" name="plan" class="form-control" value="{{ old('plan') }}">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Domain (opsiyonel)</label>
                            <input type="text" name="domain" class="form-control" value="{{ old('domain') }}">
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Trial Bitiş (opsiyonel)</label>
                            <input type="date" name="trial_ends_at" class="form-control" value="{{ old('trial_ends_at') }}">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Kod (opsiyonel)</label>
                            <input type="text" name="code" class="form-control" value="{{ old('code') }}">
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Durum</label>
                        <select name="status" class="form-select" required>
                            <option value="active" {{ old('status', 'active') === 'active' ? 'selected' : '' }}>Active</option>
                            <option value="suspended" {{ old('status') === 'suspended' ? 'selected' : '' }}>Suspended</option>
                        </select>
                    </div>

                    <div class="d-flex justify-content-end">
                        <button type="submit" class="btn btn-primary">Kaydet</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection

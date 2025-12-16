@extends('layouts.master')

@section('title', 'Yeni Gönderi')

@section('content')
    <div class="container-fluid">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h1 class="h3 mb-0">Yeni Gönderi</h1>
            <a class="btn btn-outline-secondary" href="{{ route('tenant.shipments.index', ['tenant' => request()->route('tenant')]) }}">Geri</a>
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
                <form method="POST" action="{{ route('tenant.shipments.store', ['tenant' => request()->route('tenant')]) }}">
                    @csrf

                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label class="form-label">Müşteri</label>
                            <select name="customer_id" class="form-select" required>
                                <option value="">Seçin</option>
                                @foreach($customers as $customer)
                                    <option value="{{ $customer->id }}" {{ old('customer_id') == $customer->id ? 'selected' : '' }}>
                                        {{ $customer->name ?? $customer->id }} ({{ $customer->email ?? $customer->phone ?? '' }})
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">Talep Edilen Pickup</label>
                            <input type="datetime-local" name="requested_pickup_at" class="form-control" value="{{ old('requested_pickup_at') }}">
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">Tahmini Fiyat</label>
                            <div class="input-group">
                                <input type="number" step="0.01" name="estimated_price" class="form-control" value="{{ old('estimated_price') }}">
                                <input type="text" name="currency" class="form-control" value="{{ old('currency', 'TRY') }}" style="max-width: 80px;">
                            </div>
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-3">
                            <label class="form-label">Ağırlık (kg)</label>
                            <input type="number" step="0.001" min="0" name="weight_kg"
                                   class="form-control @error('weight_kg') is-invalid @enderror"
                                   value="{{ old('weight_kg') }}">
                            @error('weight_kg') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="col-md-3">
                            <label class="form-label">Hacim (dm³ / desi)</label>
                            <input type="number" step="0.001" min="0" name="volume_dm3"
                                   class="form-control @error('volume_dm3') is-invalid @enderror"
                                   value="{{ old('volume_dm3') }}">
                            @error('volume_dm3') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="col-md-3">
                            <label class="form-label">Paket Adedi</label>
                            <input type="number" min="1" name="item_count"
                                   class="form-control @error('item_count') is-invalid @enderror"
                                   value="{{ old('item_count') }}">
                            @error('item_count') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="col-md-3">
                            <label class="form-label">Kampanya Kodu</label>
                            <input type="text" name="campaign_code"
                                   class="form-control @error('campaign_code') is-invalid @enderror"
                                   value="{{ old('campaign_code') }}">
                            @error('campaign_code') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label class="form-label">Gönderen Adı</label>
                            <input type="text" name="origin_contact_name" class="form-control" value="{{ old('origin_contact_name') }}" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Gönderen Telefon</label>
                            <input type="text" name="origin_contact_phone" class="form-control" value="{{ old('origin_contact_phone') }}" required>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Gönderen Adres</label>
                        <textarea name="origin_address" class="form-control" rows="2" required>{{ old('origin_address') }}</textarea>
                    </div>

                    <hr>
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label class="form-label">Alıcı Adı</label>
                            <input type="text" name="destination_contact_name" class="form-control" value="{{ old('destination_contact_name') }}" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Alıcı Telefon</label>
                            <input type="text" name="destination_contact_phone" class="form-control" value="{{ old('destination_contact_phone') }}" required>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Alıcı Adres</label>
                        <textarea name="destination_address" class="form-control" rows="2" required>{{ old('destination_address') }}</textarea>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Notlar</label>
                        <textarea name="notes" class="form-control" rows="3">{{ old('notes') }}</textarea>
                    </div>

                    <div class="alert alert-info">
                        Bu gönderi için otomatik olarak 1 bacak (Origin → Destination) oluşturulacaktır. İleride çok bacaklı yapı genişletilebilir.
                    </div>

                    <div class="d-flex justify-content-end">
                        <button type="submit" class="btn btn-primary">Kaydet</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection

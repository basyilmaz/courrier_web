@extends('layouts.master')

@section('title', 'Gönderi Düzenle')

@section('content')
    <div class="container-fluid">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h1 class="h3 mb-0">Gönderi Düzenle</h1>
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
                <form method="POST" action="{{ route('tenant.shipments.update', ['tenant' => request()->route('tenant'), 'shipment' => $shipment->id]) }}">
                    @csrf
                    @method('PUT')

                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label class="form-label">Müşteri</label>
                            <select name="customer_id" class="form-select" required>
                                @foreach($customers as $customer)
                                    <option value="{{ $customer->id }}" {{ old('customer_id', $shipment->customer_id) == $customer->id ? 'selected' : '' }}>
                                        {{ $customer->name ?? $customer->id }} ({{ $customer->email ?? $customer->phone ?? '' }})
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">Talep Edilen Pickup</label>
                            <input type="datetime-local" name="requested_pickup_at" class="form-control"
                                   value="{{ old('requested_pickup_at', optional($shipment->requested_pickup_at)->format('Y-m-d\TH:i')) }}">
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">Tahmini Fiyat</label>
                            <div class="input-group">
                                <input type="number" step="0.01" name="estimated_price" class="form-control" value="{{ old('estimated_price', $shipment->estimated_price) }}">
                                <input type="text" name="currency" class="form-control" value="{{ old('currency', $shipment->currency) }}" style="max-width: 80px;">
                            </div>
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-3">
                            <label class="form-label">Ağırlık (kg)</label>
                            <input type="number" step="0.001" min="0" name="weight_kg"
                                   class="form-control @error('weight_kg') is-invalid @enderror"
                                   value="{{ old('weight_kg', $shipment->weight_kg) }}">
                            @error('weight_kg') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="col-md-3">
                            <label class="form-label">Hacim (dm³ / desi)</label>
                            <input type="number" step="0.001" min="0" name="volume_dm3"
                                   class="form-control @error('volume_dm3') is-invalid @enderror"
                                   value="{{ old('volume_dm3', $shipment->volume_dm3) }}">
                            @error('volume_dm3') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="col-md-3">
                            <label class="form-label">Paket Adedi</label>
                            <input type="number" min="1" name="item_count"
                                   class="form-control @error('item_count') is-invalid @enderror"
                                   value="{{ old('item_count', $shipment->item_count) }}">
                            @error('item_count') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="col-md-3">
                            <label class="form-label">Kampanya Kodu</label>
                            <input type="text" name="campaign_code"
                                   class="form-control @error('campaign_code') is-invalid @enderror"
                                   value="{{ old('campaign_code', $shipment->campaign_code) }}">
                            @error('campaign_code') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label class="form-label">Gönderen Adı</label>
                            <input type="text" name="origin_contact_name" class="form-control" value="{{ old('origin_contact_name', $shipment->origin_contact_name) }}" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Gönderen Telefon</label>
                            <input type="text" name="origin_contact_phone" class="form-control" value="{{ old('origin_contact_phone', $shipment->origin_contact_phone) }}" required>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Gönderen Adres</label>
                        <textarea name="origin_address" class="form-control" rows="2" required>{{ old('origin_address', $shipment->origin_address) }}</textarea>
                    </div>

                    <hr>
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label class="form-label">Alıcı Adı</label>
                            <input type="text" name="destination_contact_name" class="form-control" value="{{ old('destination_contact_name', $shipment->destination_contact_name) }}" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Alıcı Telefon</label>
                            <input type="text" name="destination_contact_phone" class="form-control" value="{{ old('destination_contact_phone', $shipment->destination_contact_phone) }}" required>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Alıcı Adres</label>
                        <textarea name="destination_address" class="form-control" rows="2" required>{{ old('destination_address', $shipment->destination_address) }}</textarea>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Notlar</label>
                        <textarea name="notes" class="form-control" rows="3">{{ old('notes', $shipment->notes) }}</textarea>
                    </div>

                    <div class="alert alert-info">
                        Bacaklar güncellenirken mevcut bacaklar silinip yeniden oluşturulur.
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Bacaklar</label>
                        @foreach($shipment->legs as $idx => $leg)
                            <div class="border rounded p-3 mb-2">
                                <div class="row g-2">
                                    <div class="col-md-3">
                                        <label class="form-label">Sıra</label>
                                        <input type="number" name="legs[{{ $idx }}][sequence]" class="form-control" value="{{ old("legs.$idx.sequence", $leg->sequence) }}">
                                    </div>
                                    <div class="col-md-4">
                                        <label class="form-label">From Type</label>
                                        <input type="text" name="legs[{{ $idx }}][from_type]" class="form-control" value="{{ old("legs.$idx.from_type", $leg->from_type) }}">
                                    </div>
                                    <div class="col-md-4">
                                        <label class="form-label">To Type</label>
                                        <input type="text" name="legs[{{ $idx }}][to_type]" class="form-control" value="{{ old("legs.$idx.to_type", $leg->to_type) }}">
                                    </div>
                                </div>
                                <div class="row g-2 mt-2">
                                    <div class="col-md-6">
                                        <label class="form-label">From Açıklama</label>
                                        <textarea name="legs[{{ $idx }}][from_description]" class="form-control" rows="2">{{ old("legs.$idx.from_description", $leg->from_description) }}</textarea>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label">To Açıklama</label>
                                        <textarea name="legs[{{ $idx }}][to_description]" class="form-control" rows="2">{{ old("legs.$idx.to_description", $leg->to_description) }}</textarea>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                        @if($shipment->legs->isEmpty())
                            <p class="text-muted">Hiç bacak yok; güncellemede en az 1 bacak oluşturulacak.</p>
                        @endif
                    </div>

                    <div class="card mb-3">
                        <div class="card-header">Fiyat Bilgisi</div>
                        <div class="card-body">
                            <p class="mb-1"><strong>Tahmini Fiyat:</strong> {{ $shipment->estimated_price ? number_format($shipment->estimated_price, 2) . ' ' . $shipment->currency : '-' }}</p>
                            <p class="mb-1"><strong>Final Fiyat:</strong> {{ $shipment->final_price ? number_format($shipment->final_price, 2) . ' ' . ($shipment->pricing_breakdown['currency'] ?? $shipment->currency) : '-' }}</p>
                            @if($shipment->pricing_breakdown)
                                @php $pricing = $shipment->pricing_breakdown; @endphp
                                <ul class="list-group mb-0">
                                    <li class="list-group-item d-flex justify-content-between">
                                        <span>Base</span>
                                        <strong>{{ number_format($pricing['base'] ?? 0, 2) }} {{ $pricing['currency'] ?? 'TRY' }}</strong>
                                    </li>
                                    <li class="list-group-item d-flex justify-content-between">
                                        <span>Distance</span>
                                        <strong>{{ number_format($pricing['distance'] ?? 0, 2) }} {{ $pricing['currency'] ?? 'TRY' }}</strong>
                                    </li>
                                    <li class="list-group-item d-flex justify-content-between">
                                        <span>Ağırlık</span>
                                        <strong>{{ number_format($pricing['weight_surcharge'] ?? 0, 2) }} {{ $pricing['currency'] ?? 'TRY' }}</strong>
                                    </li>
                                    <li class="list-group-item d-flex justify-content-between">
                                        <span>Hacim</span>
                                        <strong>{{ number_format($pricing['volume_surcharge'] ?? 0, 2) }} {{ $pricing['currency'] ?? 'TRY' }}</strong>
                                    </li>
                                    <li class="list-group-item d-flex justify-content-between">
                                        <span>Zaman Dilimi</span>
                                        <strong>{{ number_format($pricing['time_surcharge'] ?? 0, 2) }} {{ $pricing['currency'] ?? 'TRY' }}</strong>
                                    </li>
                                    <li class="list-group-item d-flex justify-content-between">
                                        <span>Müşteri İndirimi</span>
                                        <strong>-{{ number_format($pricing['customer_discount'] ?? 0, 2) }} {{ $pricing['currency'] ?? 'TRY' }}</strong>
                                    </li>
                                    <li class="list-group-item d-flex justify-content-between">
                                        <span>Kampanya İndirimi</span>
                                        <strong>-{{ number_format($pricing['campaign_discount'] ?? 0, 2) }} {{ $pricing['currency'] ?? 'TRY' }}</strong>
                                    </li>
                                    <li class="list-group-item d-flex justify-content-between">
                                        <span>Toplam</span>
                                        <strong>{{ number_format($pricing['final'] ?? $shipment->final_price ?? 0, 2) }} {{ $pricing['currency'] ?? 'TRY' }}</strong>
                                    </li>
                                </ul>
                            @endif
                            <div class="mt-2">
                                <form method="POST" action="{{ route('tenant.shipments.price', ['tenant' => request()->route('tenant'), 'shipment' => $shipment->id]) }}">
                                    @csrf
                                    <button type="submit" class="btn btn-sm btn-primary">Fiyat Hesapla</button>
                                </form>
                            </div>
                        </div>
                    </div>

                    <div class="d-flex justify-content-end">
                        <button type="submit" class="btn btn-primary">Güncelle</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection

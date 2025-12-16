@extends('layouts.master')

@section('title', 'Gönderi Detay')

@section('content')
    <div class="container-fluid">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h1 class="h3 mb-0">Gönderi Detay</h1>
            <a class="btn btn-outline-secondary"
               href="{{ route('tenant.shipments.index', ['tenant' => request()->route('tenant')]) }}">
                Geri
            </a>
        </div>

        @if(session('status'))
            <div class="alert alert-success">{{ session('status') }}</div>
        @endif

        <div class="card mb-3 shadow-sm">
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <h5>Genel Bilgiler</h5>
                        <p class="mb-1"><strong>Referans:</strong> {{ $shipment->display_reference }}</p>
                        <p class="mb-1"><strong>Müşteri:</strong> {{ $shipment->customer?->name ?? '-' }}</p>
                        <p class="mb-1"><strong>Durum:</strong> {{ $shipment->status }}</p>
                        <p class="mb-1"><strong>Tahmini Fiyat:</strong>
                            {{ $shipment->estimated_price ? number_format($shipment->estimated_price, 2) . ' ' . $shipment->currency : '-' }}
                        </p>
                        <p class="mb-1"><strong>Final Fiyat:</strong>
                            {{ $shipment->final_price ? number_format($shipment->final_price, 2) . ' ' . ($shipment->pricing_breakdown['currency'] ?? $shipment->currency) : '-' }}
                        </p>
                        @if($shipment->pricing_breakdown)
                            @php $pricing = $shipment->pricing_breakdown; @endphp
                            <ul class="list-group mb-3">
                                <li class="list-group-item d-flex justify-content-between">
                                    <span>Temel Ücret (Base)</span>
                                    <strong>{{ number_format($pricing['base'] ?? 0, 2) }} {{ $pricing['currency'] ?? 'TRY' }}</strong>
                                </li>
                                <li class="list-group-item d-flex justify-content-between">
                                    <span>Mesafe (Distance)</span>
                                    <strong>{{ number_format($pricing['distance'] ?? 0, 2) }} {{ $pricing['currency'] ?? 'TRY' }}</strong>
                                </li>
                                <li class="list-group-item d-flex justify-content-between">
                                    <span>Ağırlık Ek Ücreti</span>
                                    <strong>{{ number_format($pricing['weight_surcharge'] ?? 0, 2) }} {{ $pricing['currency'] ?? 'TRY' }}</strong>
                                </li>
                                <li class="list-group-item d-flex justify-content-between">
                                    <span>Hacim Ek Ücreti</span>
                                    <strong>{{ number_format($pricing['volume_surcharge'] ?? 0, 2) }} {{ $pricing['currency'] ?? 'TRY' }}</strong>
                                </li>
                                <li class="list-group-item d-flex justify-content-between">
                                    <span>Zaman Dilimi Ek Ücreti</span>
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
                        <p class="mb-1"><strong>Kurye:</strong> {{ $shipment->currentCourier?->display_name ?? '-' }}</p>
                        <p class="mb-1"><strong>İade:</strong> {{ $shipment->is_return ? 'Evet' : 'Hayır' }}</p>
                    </div>
                    <div class="col-md-6">
                        <h5>Adresler</h5>
                        <p class="mb-1"><strong>Gönderen:</strong> {{ $shipment->origin_contact_name }} / {{ $shipment->origin_contact_phone }}</p>
                        <p class="mb-1">{{ $shipment->origin_address }}</p>
                        <p class="mb-1"><strong>Alıcı:</strong> {{ $shipment->destination_contact_name }} / {{ $shipment->destination_contact_phone }}</p>
                        <p class="mb-1">{{ $shipment->destination_address }}</p>
                    </div>
                </div>
            </div>
        </div>

        <div class="card mb-3 shadow-sm">
            <div class="card-body">
                <h5 class="mb-3">Bacaklar</h5>
                <div class="table-responsive">
                    <table class="table table-sm">
                        <thead>
                            <tr>
                                <th>Sıra</th>
                                <th>From → To</th>
                                <th>Durum</th>
                                <th>Planlanan</th>
                                <th>Gerçekleşen</th>
                                <th>Kurye</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($shipment->legs as $leg)
                                <tr>
                                    <td>{{ $leg->sequence }}</td>
                                    <td>{{ $leg->from_type }} → {{ $leg->to_type }}<br>
                                        <small>{{ $leg->from_description }}</small><br>
                                        <small>{{ $leg->to_description }}</small>
                                    </td>
                                    <td>{{ $leg->status }}</td>
                                    <td>
                                        {{ $leg->planned_pickup_at?->format('d.m.Y H:i') }} /
                                        {{ $leg->planned_delivery_at?->format('d.m.Y H:i') }}
                                    </td>
                                    <td>
                                        {{ $leg->actual_pickup_at?->format('d.m.Y H:i') }} /
                                        {{ $leg->actual_delivery_at?->format('d.m.Y H:i') }}
                                    </td>
                                    <td>{{ $leg->courier?->display_name ?? '-' }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="text-muted text-center py-3">Bacak bulunamadı.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-md-6">
                <div class="card shadow-sm mb-3">
                    <div class="card-header">Kurye Atama / Değiştirme</div>
                    <div class="card-body">
                        <form method="POST"
                              action="{{ route('tenant.shipments.assign_courier', ['tenant' => request()->route('tenant'), 'shipment' => $shipment->id]) }}">
                            @csrf
                            <div class="mb-3">
                                <label class="form-label">Kurye</label>
                                <select name="courier_id" class="form-select">
                                    <option value="">Atama yok</option>
                                    @foreach($couriers as $courier)
                                        <option value="{{ $courier->id }}" {{ $shipment->current_courier_id === $courier->id ? 'selected' : '' }}>
                                            {{ $courier->display_name }} ({{ $courier->vehicle_type }})
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Sebep</label>
                                <input type="text" name="reason" class="form-control" value="{{ old('reason') }}">
                            </div>
                            <button type="submit" class="btn btn-primary">Kurye Ata / Değiştir</button>
                        </form>
                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="card shadow-sm mb-3">
                    <div class="card-header">Durum Güncelle</div>
                    <div class="card-body">
                        <form method="POST"
                              action="{{ route('tenant.shipments.status.update', ['tenant' => request()->route('tenant'), 'shipment' => $shipment->id]) }}">
                            @csrf
                            <div class="mb-3">
                                <label class="form-label">Durum</label>
                                <select name="status" class="form-select" required>
                                    @foreach([
                                        'draft','pending_pickup','assigned_to_courier','on_way_to_pickup','at_pickup',
                                        'picked_up','on_way_to_delivery','at_delivery','delivered','cancelled','returned'
                                    ] as $status)
                                        <option value="{{ $status }}" {{ $shipment->status === $status ? 'selected' : '' }}>
                                            {{ $status }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <button type="submit" class="btn btn-primary">Durum Güncelle</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-md-6">
                <div class="card shadow-sm mb-3">
                    <div class="card-header">Fiyat Hesapla</div>
                    <div class="card-body">
                        <form method="POST"
                              action="{{ route('tenant.shipments.price', ['tenant' => request()->route('tenant'), 'shipment' => $shipment->id]) }}">
                            @csrf
                            <button type="submit" class="btn btn-primary">Fiyat Hesapla</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>

        <div class="card shadow-sm">
            <div class="card-header">Kurye Değişim Geçmişi</div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table mb-0">
                        <thead>
                            <tr>
                                <th>Tarih</th>
                                <th>From → To</th>
                                <th>Changed By</th>
                                <th>Sebep</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($shipment->courierHistory as $history)
                                <tr>
                                    <td>{{ $history->created_at?->format('d.m.Y H:i') }}</td>
                                    <td>{{ $history->fromCourier?->display_name ?? '-' }} → {{ $history->toCourier?->display_name ?? '-' }}</td>
                                    <td>{{ $history->changedBy?->email ?? '-' }}</td>
                                    <td>{{ $history->reason ?? '-' }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="text-center text-muted py-3">Henüz tarihçe yok.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
@endsection

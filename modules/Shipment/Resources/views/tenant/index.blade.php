@extends('layouts.master')

@section('title', 'Gönderiler')

@section('content')
    <div class="container-fluid">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h1 class="h3 mb-0">Gönderiler</h1>
                <p class="text-muted mb-0">Tenant’a bağlı gönderiler</p>
            </div>
            <a class="btn btn-primary" href="{{ route('tenant.shipments.create', ['tenant' => request()->route('tenant')]) }}">
                Yeni Gönderi
            </a>
        </div>

        @if(session('status'))
            <div class="alert alert-success">{{ session('status') }}</div>
        @endif

        <div class="card shadow-sm">
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead>
                            <tr>
                                <th>Ref</th>
                                <th>Müşteri</th>
                                <th>Durum</th>
                                <th>Kurye</th>
                                <th>Tahmini Fiyat</th>
                                <th>Oluşturulma</th>
                                <th class="text-end">İşlemler</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($shipments as $shipment)
                                <tr>
                                    <td>{{ $shipment->display_reference }}</td>
                                    <td>{{ $shipment->customer?->name ?? '-' }}</td>
                                    <td>{{ $shipment->status }}</td>
                                    <td>{{ $shipment->currentCourier?->display_name ?? '-' }}</td>
                                    <td>{{ $shipment->estimated_price ? number_format($shipment->estimated_price, 2) . ' ' . $shipment->currency : '-' }}</td>
                                    <td>{{ $shipment->created_at?->format('d.m.Y') }}</td>
                                    <td class="text-end">
                                        <a class="btn btn-sm btn-outline-primary"
                                           href="{{ route('tenant.shipments.show', ['tenant' => request()->route('tenant'), 'shipment' => $shipment->id]) }}">
                                            Detay
                                        </a>
                                        <a class="btn btn-sm btn-outline-secondary"
                                           href="{{ route('tenant.shipments.edit', ['tenant' => request()->route('tenant'), 'shipment' => $shipment->id]) }}">
                                            Düzenle
                                        </a>
                                        <form method="POST"
                                              action="{{ route('tenant.shipments.destroy', ['tenant' => request()->route('tenant'), 'shipment' => $shipment->id]) }}"
                                              class="d-inline">
                                            @csrf
                                            @method('DELETE')
                                            <button class="btn btn-sm btn-outline-danger"
                                                    onclick="return confirm('Bu gönderiyi silmek istiyor musun?')">
                                                Sil
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="text-center text-muted py-4">Henüz gönderi yok.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="card-footer">
                {{ $shipments->links() }}
            </div>
        </div>
    </div>
@endsection

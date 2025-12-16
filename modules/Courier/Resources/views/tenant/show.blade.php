@extends('layouts.master')

@section('title', 'Kurye Detay')

@section('content')
    <div class="container-fluid">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h1 class="h3 mb-0">Kurye Detay</h1>
            <a class="btn btn-outline-secondary"
               href="{{ route('tenant.couriers.index', ['tenant' => request()->route('tenant')]) }}">
                Geri
            </a>
        </div>

        <div class="card shadow-sm">
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <h5>Kimlik / İletişim</h5>
                        <p class="mb-1"><strong>Ad Soyad:</strong> {{ $courier->display_name }}</p>
                        <p class="mb-1"><strong>Telefon:</strong> {{ $courier->phone }}</p>
                        <p class="mb-1"><strong>E-posta:</strong> {{ $courier->email ?? '-' }}</p>
                        <p class="mb-1"><strong>Tip:</strong> {{ $courier->employment_type ?? '-' }}</p>
                        <p class="mb-1"><strong>Durum:</strong> {{ $courier->status }}</p>
                        <p class="mb-1"><strong>Workflow:</strong> {{ $courier->workflow_state }}</p>
                    </div>
                    <div class="col-md-6">
                        <h5>Araç ve Operasyon</h5>
                        <p class="mb-1"><strong>Araç:</strong> {{ $courier->vehicle_type }}</p>
                        <p class="mb-1"><strong>Plaka:</strong> {{ $courier->vehicle_plate ?? '-' }}</p>
                        <p class="mb-1"><strong>Online:</strong> {{ $courier->is_online ? 'Evet' : 'Hayır' }}</p>
                        <p class="mb-1"><strong>Aktif Görev:</strong> {{ $courier->active_task_count }}</p>
                        @if($courier->last_location_at)
                            <p class="mb-1">
                                <strong>Son Konum:</strong>
                                {{ $courier->last_latitude }}, {{ $courier->last_longitude }}
                                ({{ $courier->last_location_at?->format('d.m.Y H:i') }})
                            </p>
                        @endif
                        @if($pivot)
                            <p class="mb-1"><strong>Tenant Alias:</strong> {{ $pivot->alias ?? '-' }}</p>
                            <p class="mb-1"><strong>Tenant Statü:</strong> {{ $pivot->status ?? '-' }}</p>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

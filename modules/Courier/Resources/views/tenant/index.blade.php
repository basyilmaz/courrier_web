@extends('layouts.master')

@section('title', 'Kuryelerim')

@section('content')
    <div class="container-fluid">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h1 class="h3 mb-0">Kuryelerim</h1>
            <p class="text-muted mb-0">Bu tenant’a bağlı kuryeler</p>
        </div>

        <div class="card shadow-sm">
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Ad Soyad</th>
                                <th>Araç</th>
                                <th>Durum</th>
                                <th>Online</th>
                                <th>Aktif Görev</th>
                                <th></th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($couriers as $courier)
                                <tr>
                                    <td>{{ $courier->id }}</td>
                                    <td>{{ $courier->display_name }}</td>
                                    <td>{{ $courier->vehicle_type }}</td>
                                    <td>{{ $courier->status }}</td>
                                    <td>{{ $courier->is_online ? 'Online' : 'Offline' }}</td>
                                    <td>{{ $courier->active_task_count }}</td>
                                    <td class="text-end">
                                        <a class="btn btn-sm btn-outline-primary"
                                           href="{{ route('tenant.couriers.show', ['tenant' => request()->route('tenant'), 'courier' => $courier->id]) }}">
                                            Detay
                                        </a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="text-center text-muted py-4">Kayıtlı kurye yok.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="card-footer">
                {{ $couriers->links() }}
            </div>
        </div>
    </div>
@endsection

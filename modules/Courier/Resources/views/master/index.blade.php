@extends('layouts.master')

@section('title', 'Kuryeler')

@section('content')
    <div class="container-fluid">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h1 class="h3 mb-0">Kuryeler</h1>
                <p class="text-muted mb-0">Platformdaki tüm kuryeler</p>
            </div>
            <a class="btn btn-primary" href="{{ route('master.couriers.create') }}">Yeni Kurye</a>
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
                                <th>ID</th>
                                <th>Ad Soyad</th>
                                <th>Telefon</th>
                                <th>Araç</th>
                                <th>Durum</th>
                                <th>Online</th>
                                <th>Aktif Görev</th>
                                <th class="text-end">İşlemler</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($couriers as $courier)
                                <tr>
                                    <td>{{ $courier->id }}</td>
                                    <td>{{ $courier->display_name }}</td>
                                    <td>{{ $courier->phone }}</td>
                                    <td>{{ $courier->vehicle_type }}</td>
                                    <td>
                                        <span class="badge bg-{{ $courier->status === 'active' ? 'success' : 'secondary' }}">
                                            {{ $courier->status }}
                                        </span>
                                    </td>
                                    <td>
                                        <span class="badge bg-{{ $courier->is_online ? 'success' : 'secondary' }}">
                                            {{ $courier->is_online ? 'Online' : 'Offline' }}
                                        </span>
                                    </td>
                                    <td>{{ $courier->active_task_count }}</td>
                                    <td class="text-end">
                                        <a class="btn btn-sm btn-outline-primary" href="{{ route('master.couriers.edit', $courier) }}">Düzenle</a>
                                        <form action="{{ route('master.couriers.destroy', $courier) }}" method="POST" class="d-inline">
                                            @csrf
                                            @method('DELETE')
                                            <button class="btn btn-sm btn-outline-danger" onclick="return confirm('Silmek istiyor musun?')">Sil</button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="8" class="text-center text-muted py-4">Henüz kurye yok.</td>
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

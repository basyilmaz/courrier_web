@extends('layouts.master')

@section('title', 'Müşteriler')

@section('content')
    <div class="container-fluid">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h1 class="h3 mb-0">Müşteriler</h1>
                <p class="text-muted mb-0">Tenant bazlı müşteri yönetimi</p>
            </div>
            <div>
                <a class="btn btn-primary"
                   href="{{ route('tenant.customers.create', ['tenant' => request()->route('tenant')]) }}">
                    Yeni Müşteri
                </a>
            </div>
        </div>

        @if(session('status'))
            <div class="alert alert-success">
                {{ session('status') }}
            </div>
        @endif

        <form method="GET" class="row g-2 mb-3">
            <div class="col-md-4">
                <input type="text" name="q" class="form-control" placeholder="Ad, şirket, telefon, e-posta"
                       value="{{ $search ?? '' }}">
            </div>
            <div class="col-md-2">
                <button class="btn btn-outline-secondary w-100" type="submit">Ara</button>
            </div>
        </form>

        <div class="card shadow-sm">
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Tür</th>
                                <th>Ad / Ünvan</th>
                                <th>Telefon</th>
                                <th>Çalışma Tipi</th>
                                <th>Durum</th>
                                <th>Oluşturulma</th>
                                <th class="text-end">İşlemler</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($customers as $customer)
                                <tr>
                                    <td>{{ $customer->id }}</td>
                                    <td class="text-capitalize">{{ $customer->type }}</td>
                                    <td>{{ $customer->display_name ?: '-' }}</td>
                                    <td>{{ $customer->phone }}</td>
                                    <td class="text-capitalize">{{ $customer->work_type }}</td>
                                    <td>
                                        <span class="badge bg-{{ $customer->status === 'active' ? 'success' : 'secondary' }}">
                                            {{ $customer->status }}
                                        </span>
                                    </td>
                                    <td>{{ $customer->created_at?->format('d.m.Y') }}</td>
                                    <td class="text-end">
                                        <a href="{{ route('tenant.customers.edit', ['tenant' => request()->route('tenant'), 'customer' => $customer]) }}"
                                           class="btn btn-sm btn-outline-primary">
                                            Düzenle
                                        </a>
                                        <form method="POST"
                                              action="{{ route('tenant.customers.destroy', ['tenant' => request()->route('tenant'), 'customer' => $customer]) }}"
                                              class="d-inline">
                                            @csrf
                                            @method('DELETE')
                                            <button class="btn btn-sm btn-outline-danger"
                                                    onclick="return confirm('Bu müşteriyi silmek istiyor musun?')">
                                                Sil
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="8" class="text-center text-muted py-4">
                                        Henüz müşteri yok.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="card-footer">
                {{ $customers->withQueryString()->links() }}
            </div>
        </div>
    </div>
@endsection

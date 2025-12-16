@extends('layouts.master')

@section('title', 'Tenant Yönetimi')

@section('content')
    <div class="container-fluid">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h1 class="h3 mb-0">Tenantlar</h1>
            <a class="btn btn-primary" href="{{ route('master.tenants.create') }}">
                Yeni Tenant
            </a>
        </div>

        @if(session('status'))
            <div class="alert alert-success">
                {{ session('status') }}
            </div>
        @endif

        <div class="card shadow-sm">
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Ad</th>
                                <th>Slug</th>
                                <th>Plan</th>
                                <th>Durum</th>
                                <th>Trial Ends</th>
                                <th>Domain</th>
                                <th>Oluşturulma</th>
                                <th></th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($tenants as $tenant)
                                <tr>
                                    <td>{{ $tenant->id }}</td>
                                    <td>{{ $tenant->name }}</td>
                                    <td>{{ $tenant->slug }}</td>
                                    <td>{{ $tenant->plan ?? '-' }}</td>
                                    <td>
                                        <span class="badge bg-{{ $tenant->status === 'active' ? 'success' : 'secondary' }}">
                                            {{ $tenant->status }}
                                        </span>
                                    </td>
                                    <td>{{ $tenant->trial_ends_at ? $tenant->trial_ends_at->format('d.m.Y') : '-' }}</td>
                                    <td>{{ $tenant->domain ?? '-' }}</td>
                                    <td>{{ $tenant->created_at?->format('d.m.Y') }}</td>
                                    <td class="text-end">
                                        <a class="btn btn-sm btn-outline-primary"
                                           href="{{ route('tenant.dashboard', ['tenant' => $tenant->slug]) }}">
                                            Dashboard
                                        </a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="9" class="text-center text-muted py-4">Henüz tenant yok.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="card-footer">
                {{ $tenants->links() }}
            </div>
        </div>
    </div>
@endsection

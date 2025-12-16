@extends('layouts.master')

@section('title', 'Tenant Dashboard')

@section('content')
    <div class="container-fluid">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h1 class="h3 mb-0">Tenant Dashboard</h1>
                @if($tenant)
                    <p class="text-muted mb-0">
                        {{ $tenant->name }} &mdash; Slug: {{ $tenant->slug }} &mdash; Plan: {{ $tenant->plan ?? 'Belirtilmedi' }}
                    </p>
                @endif
            </div>
            @if($tenant)
                <span class="badge bg-{{ $tenant->status === 'active' ? 'success' : 'secondary' }}">
                    {{ $tenant->status }}
                </span>
            @endif
        </div>

        @if($tenant)
            <div class="row mb-4">
                <div class="col-md-4 mb-3">
                    <div class="card border-info">
                        <div class="card-body">
                            <div class="small text-info text-uppercase mb-1">
                                Tenant Bilgisi
                            </div>
                            <div class="mb-1">Slug: {{ $tenant->slug }}</div>
                            <div class="mb-1">Plan: {{ $tenant->plan ?? 'Belirtilmedi' }}</div>
                            <div class="mb-0">Domain: {{ $tenant->domain ?? '-' }}</div>
                        </div>
                    </div>
                </div>

                <div class="col-md-4 mb-3">
                    <div class="card border-secondary">
                        <div class="card-body">
                            <div class="small text-secondary text-uppercase mb-1">
                                Durum
                            </div>
                            <div class="h5 mb-1 text-capitalize">
                                {{ $tenant->status }}
                            </div>
                            <div class="mb-0 text-muted">
                                Deneme sonu:
                                {{ $tenant->trial_ends_at ? $tenant->trial_ends_at->format('d.m.Y') : 'Tanımlı değil' }}
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card shadow-sm">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <span>Örnek Tenant Notları</span>
                    <small class="text-muted">tenant_id ile scope edilen örnek tablo</small>
                </div>
                <div class="card-body">
                    @if(isset($recentNotes) && $recentNotes->count())
                        <ul class="list-group list-group-flush">
                            @foreach($recentNotes as $note)
                                <li class="list-group-item">
                                    <strong>{{ $note->title }}</strong>
                                    <div class="small text-muted">{{ $note->created_at?->format('d.m.Y H:i') }}</div>
                                    @if($note->body)
                                        <p class="mb-0 mt-1">{{ $note->body }}</p>
                                    @endif
                                </li>
                            @endforeach
                        </ul>
                    @else
                        <p class="mb-0 text-muted">Henüz not yok. tenant_notes tablosu tenant_id ile eşleşir.</p>
                    @endif
                </div>
            </div>
        @else
            <div class="alert alert-warning">
                Tenant bulunamadı veya context set edilmedi.
            </div>
        @endif
    </div>
@endsection

@extends('layouts.master')

@section('title', 'Kampanyalar')

@section('content')
    <div class="container-fluid">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h1 class="h3 mb-0">Kampanyalar</h1>
            <a class="btn btn-primary" href="{{ route('tenant.campaigns.create', ['tenant' => request()->route('tenant')]) }}">
                Yeni Kampanya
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
                                <th>Kod</th>
                                <th>Ad</th>
                                <th>Tip</th>
                                <th>Değer</th>
                                <th>Tarih Aralığı</th>
                                <th>Aktif</th>
                                <th class="text-end">İşlemler</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($campaigns as $campaign)
                                <tr>
                                    <td>{{ $campaign->code }}</td>
                                    <td>{{ $campaign->name }}</td>
                                    <td>{{ $campaign->discount_type }}</td>
                                    <td>{{ number_format($campaign->discount_value, 2) }} {{ $campaign->currency ?? 'TRY' }}</td>
                                    <td>
                                        {{ $campaign->valid_from ? $campaign->valid_from->format('d.m.Y') : '-' }}
                                        -
                                        {{ $campaign->valid_until ? $campaign->valid_until->format('d.m.Y') : '-' }}
                                    </td>
                                    <td>
                                        <span class="badge bg-{{ $campaign->is_active ? 'success' : 'secondary' }}">
                                            {{ $campaign->is_active ? 'Aktif' : 'Pasif' }}
                                        </span>
                                    </td>
                                    <td class="text-end">
                                        <a class="btn btn-sm btn-outline-primary"
                                           href="{{ route('tenant.campaigns.edit', ['tenant' => request()->route('tenant'), 'campaign' => $campaign->id]) }}">
                                            Düzenle
                                        </a>
                                        <form method="POST"
                                              action="{{ route('tenant.campaigns.destroy', ['tenant' => request()->route('tenant'), 'campaign' => $campaign->id]) }}"
                                              class="d-inline">
                                            @csrf
                                            @method('DELETE')
                                            <button class="btn btn-sm btn-outline-danger" onclick="return confirm('Silinsin mi?')">Sil</button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="text-center text-muted py-4">Kampanya yok.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="card-footer">
                {{ $campaigns->links() }}
            </div>
        </div>
    </div>
@endsection

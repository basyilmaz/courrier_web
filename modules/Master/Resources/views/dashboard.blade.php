@extends('layouts.master')

@section('title', 'Master Dashboard')

@section('content')
    <div class="container-fluid">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h1 class="h3 mb-0">Master Dashboard</h1>
        </div>

        <div class="row mb-4">
            <div class="col-md-4 mb-3">
                <div class="card border-success">
                    <div class="card-body">
                        <div class="small text-success text-uppercase mb-1">
                            Aktif Modül Sayısı
                        </div>
                        <div class="h4 mb-0">
                            {{ $activeModuleCount ?? 0 }}
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-4 mb-3">
                <div class="card border-secondary">
                    <div class="card-body">
                        <div class="small text-secondary text-uppercase mb-1">
                            Pasif Modül Sayısı
                        </div>
                        <div class="h4 mb-0">
                            {{ $inactiveModuleCount ?? 0 }}
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-4 mb-3">
                <div class="card border-info">
                    <div class="card-body">
                        <div class="small text-info text-uppercase mb-1">
                            Toplam Modül
                        </div>
                        <div class="h4 mb-0">
                            {{ ($activeModuleCount ?? 0) + ($inactiveModuleCount ?? 0) }}
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Recent audit logs --}}
        <div class="card shadow-sm">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span>Son İşlemler (Audit Log)</span>
                <a href="{{ route('master.audit.index') }}" class="btn btn-sm btn-outline-primary">
                    Tüm Logları Gör
                </a>
            </div>
            <div class="card-body p-0">
                @if(isset($recentAuditLogs) && $recentAuditLogs->count())
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead>
                                <tr>
                                    <th>Tarih</th>
                                    <th>Kullanıcı</th>
                                    <th>İşlem</th>
                                    <th>Açıklama</th>
                                    <th>IP</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($recentAuditLogs as $log)
                                    <tr>
                                        <td>{{ $log->created_at?->format('d.m.Y H:i') }}</td>
                                        <td>{{ optional($log->user)->email ?? 'Sistem' }}</td>
                                        <td>{{ $log->action }}</td>
                                        <td class="text-truncate" style="max-width: 260px;">
                                            {{ \Illuminate\Support\Str::limit($log->description, 80) }}
                                        </td>
                                        <td>{{ $log->ip_address }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <div class="p-4">
                        <p class="mb-0 text-muted">
                            Henüz kayıtlı bir audit log yok.
                        </p>
                    </div>
                @endif
            </div>
        </div>
    </div>
@endsection

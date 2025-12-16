@extends('layouts.master')

@section('title', 'Audit Log')

@section('content')
    <div class="container-fluid">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h1 class="h3 mb-0">Audit Log</h1>
        </div>

        <div class="card">
            <div class="card-header">
                Kayıtlı İşlemler
            </div>
            <div class="card-body p-0">
                @if(isset($logs) && $logs->count())
                    <div class="table-responsive">
                        <table class="table table-striped table-hover mb-0">
                            <thead>
                                <tr>
                                    <th>Tarih</th>
                                    <th>Kullanıcı</th>
                                    <th>İşlem</th>
                                    <th>Açıklama</th>
                                    <th>IP</th>
                                    <th>User Agent</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($logs as $log)
                                    <tr>
                                        <td>{{ $log->created_at?->format('d.m.Y H:i:s') }}</td>
                                        <td>{{ optional($log->user)->email ?? 'Sistem' }}</td>
                                        <td>{{ $log->action }}</td>
                                        <td class="text-truncate" style="max-width: 260px;">
                                            {{ \Illuminate\Support\Str::limit($log->description, 120) }}
                                        </td>
                                        <td>{{ $log->ip_address ?? '-' }}</td>
                                        <td class="text-truncate" style="max-width: 260px;">
                                            {{ \Illuminate\Support\Str::limit($log->user_agent, 120) }}
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    @if(method_exists($logs, 'links'))
                        <div class="p-3">
                            {{ $logs->links() }}
                        </div>
                    @endif
                @else
                    <div class="p-4">
                        <p class="mb-0 text-muted">
                            Henüz audit log kaydı bulunmuyor.
                        </p>
                    </div>
                @endif
            </div>
        </div>
    </div>
@endsection

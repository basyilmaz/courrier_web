@extends('layouts.master')

@section('title', 'Fiyatlandırma Kuralları')

@section('content')
    <div class="container-fluid">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h1 class="h3 mb-0">Fiyatlandırma Kuralları</h1>
            <a class="btn btn-primary" href="{{ route('tenant.pricing_rules.create', ['tenant' => request()->route('tenant')]) }}">
                Yeni Kural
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
                                <th>Tip</th>
                                <th>Ad</th>
                                <th>Değer Tipi</th>
                                <th>Tutar</th>
                                <th>Aralık</th>
                                <th>Aktif</th>
                                <th class="text-end">İşlemler</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($rules as $rule)
                                <tr>
                                    <td>{{ $rule->rule_type }}</td>
                                    <td>{{ $rule->name }}</td>
                                    <td>{{ $rule->value_type }}</td>
                                    <td>{{ number_format($rule->amount, 2) }} {{ $rule->currency }}</td>
                                    <td>
                                        @if($rule->min_value || $rule->max_value)
                                            {{ $rule->min_value ?? '-' }} - {{ $rule->max_value ?? '-' }}
                                        @else
                                            -
                                        @endif
                                    </td>
                                    <td>
                                        <span class="badge bg-{{ $rule->is_active ? 'success' : 'secondary' }}">
                                            {{ $rule->is_active ? 'Aktif' : 'Pasif' }}
                                        </span>
                                    </td>
                                    <td class="text-end">
                                        <a class="btn btn-sm btn-outline-primary"
                                           href="{{ route('tenant.pricing_rules.edit', ['tenant' => request()->route('tenant'), 'rule' => $rule->id]) }}">
                                            Düzenle
                                        </a>
                                        <form method="POST"
                                              action="{{ route('tenant.pricing_rules.destroy', ['tenant' => request()->route('tenant'), 'rule' => $rule->id]) }}"
                                              class="d-inline">
                                            @csrf
                                            @method('DELETE')
                                            <button class="btn btn-sm btn-outline-danger"
                                                    onclick="return confirm('Silinsin mi?')">
                                                Sil
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="text-center text-muted py-4">Kural yok.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="card-footer">
                {{ $rules->links() }}
            </div>
        </div>
    </div>
@endsection

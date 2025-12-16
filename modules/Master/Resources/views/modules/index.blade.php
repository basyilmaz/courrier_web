@extends('layouts.master')

@section('title', 'Modül Yönetimi')

@section('content')
    <div class="container-fluid">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h1 class="h3 mb-0">Modül Yönetimi</h1>
        </div>

        <div class="card mb-4">
            <div class="card-header">
                Yeni Modül Kaydı
            </div>
            <div class="card-body">
                <form method="POST" action="{{ route('master.modules.store') }}">
                    @csrf
                    <div class="row g-3">
                        <div class="col-md-3">
                            <label class="form-label">Slug</label>
                            <input type="text"
                                   name="slug"
                                   class="form-control @error('slug') is-invalid @enderror"
                                   placeholder="ör: master, musteri, kurye"
                                   value="{{ old('slug') }}"
                                   required>
                            @error('slug')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-3">
                            <label class="form-label">Modül Adı</label>
                            <input type="text"
                                   name="name"
                                   class="form-control @error('name') is-invalid @enderror"
                                   placeholder="ör: Master, Müşteri Modülü"
                                   value="{{ old('name') }}"
                                   required>
                            @error('name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-3">
                            <label class="form-label">Versiyon</label>
                            <input type="text"
                                   name="version"
                                   class="form-control @error('version') is-invalid @enderror"
                                   placeholder="ör: 1.0.0"
                                   value="{{ old('version') }}">
                            @error('version')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-12">
                            <label class="form-label">Açıklama</label>
                            <textarea
                                name="description"
                                rows="2"
                                class="form-control @error('description') is-invalid @enderror"
                                placeholder="Bu modül ne iş yapar?">{{ old('description') }}</textarea>
                            @error('description')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-12">
                            <button type="submit" class="btn btn-primary">
                                Modül Ekle
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>

        <div class="card">
            <div class="card-header">
                Kayıtlı Modüller
            </div>
            <div class="card-body p-0">
                @if(isset($modules) && $modules->count())
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Slug</th>
                                    <th>Ad</th>
                                    <th>Versiyon</th>
                                    <th>Durum</th>
                                    <th>Oluşturulma</th>
                                    <th class="text-end">İşlemler</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($modules as $module)
                                    <tr>
                                        <td>{{ $module->id }}</td>
                                        <td><code>{{ $module->slug }}</code></td>
                                        <td>{{ $module->name }}</td>
                                        <td>{{ $module->version ?? '-' }}</td>
                                        <td>
                                            @if($module->is_enabled)
                                                <span class="badge bg-success">Aktif</span>
                                            @else
                                                <span class="badge bg-secondary">Pasif</span>
                                            @endif
                                        </td>
                                        <td>{{ $module->created_at?->format('d.m.Y H:i') }}</td>
                                        <td class="text-end">
                                            <form method="POST"
                                                  action="{{ route('master.modules.toggle', $module) }}"
                                                  class="d-inline">
                                                @csrf
                                                @method('PATCH')
                                                @if($module->is_enabled)
                                                    <button type="submit" class="btn btn-sm btn-outline-danger">
                                                        Pasif Yap
                                                    </button>
                                                @else
                                                    <button type="submit" class="btn btn-sm btn-outline-success">
                                                        Aktif Yap
                                                    </button>
                                                @endif
                                            </form>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    @if(method_exists($modules, 'links'))
                        <div class="p-3">
                            {{ $modules->links() }}
                        </div>
                    @endif
                @else
                    <div class="p-4">
                        <p class="mb-0 text-muted">
                            Henüz kayıtlı bir modül bulunmuyor.
                        </p>
                    </div>
                @endif
            </div>
        </div>
    </div>
@endsection

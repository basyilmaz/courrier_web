<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tenant Seç</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
</head>
<body class="bg-light">
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-8 col-lg-6">
            <div class="card shadow-sm">
                <div class="card-header bg-primary text-white">
                    <strong>Tenant Seç</strong>
                </div>
                <div class="card-body">
                    <p class="text-muted mb-4">Lütfen devam etmek istediğiniz şirketi / tenant'ı seçin.</p>

                    @if($tenants->isEmpty())
                        <div class="alert alert-warning">
                            Herhangi bir tenant ile eşleşmiyorsunuz. Lütfen yönetici ile iletişime geçin.
                        </div>
                        <a href="{{ route('master.dashboard') }}" class="btn btn-outline-secondary">Master Dashboard'a Dön</a>
                    @else
                        <form method="POST" action="{{ route('tenant.select.post') }}">
                            @csrf
                            <div class="mb-3">
                                <label class="form-label" for="tenant_id">Tenant</label>
                                <select name="tenant_id" id="tenant_id" class="form-select @error('tenant_id') is-invalid @enderror" required>
                                    <option value="">Seçiniz</option>
                                    @foreach($tenants as $tenant)
                                        <option value="{{ $tenant->id }}" @selected(old('tenant_id') == $tenant->id)>
                                            {{ $tenant->name }} ({{ $tenant->slug }})
                                        </option>
                                    @endforeach
                                </select>
                                @error('tenant_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="d-grid">
                                <button type="submit" class="btn btn-primary">Devam Et</button>
                            </div>
                        </form>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
</body>
</html>

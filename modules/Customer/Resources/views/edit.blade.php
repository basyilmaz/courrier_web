@extends('layouts.master')

@section('title', 'Müşteri Düzenle')

@section('content')
    <div class="container-fluid">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h1 class="h3 mb-0">Müşteri Düzenle</h1>
            <a class="btn btn-outline-secondary"
               href="{{ route('tenant.customers.index', ['tenant' => request()->route('tenant')]) }}">
                Geri
            </a>
        </div>

        @if($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="card shadow-sm">
            <div class="card-body">
                <form method="POST"
                      action="{{ route('tenant.customers.update', ['tenant' => request()->route('tenant'), 'customer' => $customer]) }}">
                    @csrf
                    @method('PUT')

                    <div class="row mb-3">
                        <div class="col-md-4">
                            <label class="form-label">Müşteri Tipi</label>
                            <select name="type" class="form-select" required>
                                <option value="individual" {{ old('type', $customer->type) === 'individual' ? 'selected' : '' }}>Bireysel</option>
                                <option value="corporate" {{ old('type', $customer->type) === 'corporate' ? 'selected' : '' }}>Kurumsal</option>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Çalışma Tipi</label>
                            <select name="work_type" class="form-select">
                                <option value="spot" {{ old('work_type', $customer->work_type) === 'spot' ? 'selected' : '' }}>Tek Seferlik</option>
                                <option value="contract" {{ old('work_type', $customer->work_type) === 'contract' ? 'selected' : '' }}>Anlaşmalı</option>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Durum</label>
                            <select name="status" class="form-select">
                                <option value="active" {{ old('status', $customer->status) === 'active' ? 'selected' : '' }}>Aktif</option>
                                <option value="suspended" {{ old('status', $customer->status) === 'suspended' ? 'selected' : '' }}>Pasif</option>
                            </select>
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label class="form-label">Ad</label>
                            <input type="text" name="first_name" class="form-control" value="{{ old('first_name', $customer->first_name) }}">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Soyad</label>
                            <input type="text" name="last_name" class="form-control" value="{{ old('last_name', $customer->last_name) }}">
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label class="form-label">Şirket Ünvanı</label>
                            <input type="text" name="company_name" class="form-control" value="{{ old('company_name', $customer->company_name) }}">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Yetkili Kişi</label>
                            <input type="text" name="contact_name" class="form-control" value="{{ old('contact_name', $customer->contact_name) }}">
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label class="form-label">Telefon</label>
                            <input type="text" name="phone" class="form-control" value="{{ old('phone', $customer->phone) }}" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Alternatif Telefon</label>
                            <input type="text" name="phone_alt" class="form-control" value="{{ old('phone_alt', $customer->phone_alt) }}">
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-4">
                            <label class="form-label">E-posta</label>
                            <input type="email" name="email" class="form-control" value="{{ old('email', $customer->email) }}">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">WhatsApp Telefon</label>
                            <input type="text" name="whatsapp_phone" class="form-control" value="{{ old('whatsapp_phone', $customer->whatsapp_phone) }}">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Vergi No / TCKN</label>
                            <input type="text" name="tax_number" class="form-control" value="{{ old('tax_number', $customer->tax_number) }}">
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-4">
                            <label class="form-label">Vergi No Tipi</label>
                            <input type="text" name="tax_number_type" class="form-control" value="{{ old('tax_number_type', $customer->tax_number_type) }}">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Vergi Dairesi</label>
                            <input type="text" name="tax_office" class="form-control" value="{{ old('tax_office', $customer->tax_office) }}">
                        </div>
                        <div class="col-md-4 form-check mt-4">
                            <input type="checkbox" name="e_invoice_enabled" value="1"
                                   class="form-check-input" id="e_invoice"
                                   {{ old('e_invoice_enabled', $customer->e_invoice_enabled) ? 'checked' : '' }}>
                            <label for="e_invoice" class="form-check-label">E-Fatura</label>
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-4">
                            <label class="form-label">Ödeme Yöntemi</label>
                            <input type="text" name="default_payment_method" class="form-control" value="{{ old('default_payment_method', $customer->default_payment_method) }}">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Vade (gün)</label>
                            <input type="number" name="payment_term_days" class="form-control" value="{{ old('payment_term_days', $customer->payment_term_days) }}">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Kredi Limiti</label>
                            <input type="number" step="0.01" name="credit_limit" class="form-control" value="{{ old('credit_limit', $customer->credit_limit) }}">
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-4 form-check">
                            <input type="checkbox" name="is_on_account_allowed" value="1"
                                   class="form-check-input" id="on_account"
                                   {{ old('is_on_account_allowed', $customer->is_on_account_allowed) ? 'checked' : '' }}>
                            <label for="on_account" class="form-check-label">Açık hesap izni</label>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Risk Seviyesi</label>
                            <input type="text" name="risk_level" class="form-control" value="{{ old('risk_level', $customer->risk_level) }}">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Segment</label>
                            <input type="text" name="segment" class="form-control" value="{{ old('segment', $customer->segment) }}">
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-4">
                            <label class="form-label">Kaynak</label>
                            <input type="text" name="source" class="form-control" value="{{ old('source', $customer->source) }}">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">İndirim Tipi</label>
                            <input type="text" name="discount_type" class="form-control" value="{{ old('discount_type', $customer->discount_type) }}">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">İndirim Değeri</label>
                            <input type="number" step="0.01" name="discount_value" class="form-control" value="{{ old('discount_value', $customer->discount_value) }}">
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-6 form-check">
                            <input type="checkbox" name="allow_global_campaigns" value="1"
                                   class="form-check-input" id="global_campaign"
                                   {{ old('allow_global_campaigns', $customer->allow_global_campaigns) ? 'checked' : '' }}>
                            <label for="global_campaign" class="form-check-label">Global kampanyalara dahil</label>
                        </div>
                        <div class="col-md-6 form-check">
                            <input type="checkbox" name="allow_custom_campaigns" value="1"
                                   class="form-check-input" id="custom_campaign"
                                   {{ old('allow_custom_campaigns', $customer->allow_custom_campaigns) ? 'checked' : '' }}>
                            <label for="custom_campaign" class="form-check-label">Özel kampanyalara dahil</label>
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label class="form-label">Kampanya Grubu</label>
                            <input type="text" name="campaign_group" class="form-control" value="{{ old('campaign_group', $customer->campaign_group) }}">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Notlar</label>
                            <textarea name="notes" class="form-control" rows="3">{{ old('notes', $customer->notes) }}</textarea>
                        </div>
                    </div>

                    <hr>
                    <h5 class="mb-3">Adres (opsiyonel)</h5>

                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label class="form-label">Adres Etiketi</label>
                            <input type="text" name="address_label" class="form-control" value="{{ old('address_label', optional($customer->addresses->first())->label) }}">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">İlgili Kişi</label>
                            <input type="text" name="address_contact" class="form-control" value="{{ old('address_contact', optional($customer->addresses->first())->contact_name) }}">
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-4">
                            <label class="form-label">Adres Telefon</label>
                            <input type="text" name="address_phone" class="form-control" value="{{ old('address_phone', optional($customer->addresses->first())->phone) }}">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">İl</label>
                            <input type="text" name="address_city" class="form-control" value="{{ old('address_city', optional($customer->addresses->first())->city) }}">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">İlçe</label>
                            <input type="text" name="address_district" class="form-control" value="{{ old('address_district', optional($customer->addresses->first())->district) }}">
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Adres</label>
                        <textarea name="address_line" class="form-control" rows="3">{{ old('address_line', optional($customer->addresses->first())->address_line) }}</textarea>
                    </div>

                    <div class="d-flex justify-content-end">
                        <button type="submit" class="btn btn-primary">Güncelle</button>
                    </div>
                </form>
            </div>
        </div>

        {{-- Müşteri Notları --}}
        <div class="card shadow-sm mt-4">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0">Müşteri Notları</h5>
            </div>
            <div class="card-body">
                <form method="POST"
                      action="{{ route('tenant.customers.notes.store', ['tenant' => request()->route('tenant'), 'customer' => $customer->id]) }}">
                    @csrf
                    <div class="row g-3">
                        <div class="col-md-4">
                            <label class="form-label">Başlık</label>
                            <input type="text" name="title" class="form-control" value="{{ old('title') }}">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Not Tipi</label>
                            <input type="text" name="note_type" class="form-control" value="{{ old('note_type') }}">
                        </div>
                        <div class="col-md-2 form-check mt-4">
                            <input type="checkbox" class="form-check-input" id="is_pinned" name="is_pinned" value="1"
                                   {{ old('is_pinned') ? 'checked' : '' }}>
                            <label class="form-check-label" for="is_pinned">Pinle</label>
                        </div>
                    </div>
                    <div class="mt-3">
                        <label class="form-label">Not</label>
                        <textarea name="body" class="form-control" rows="3" required>{{ old('body') }}</textarea>
                    </div>
                    <div class="d-flex justify-content-end mt-3">
                        <button type="submit" class="btn btn-success">Not Ekle</button>
                    </div>
                </form>

                <hr>
                <h6>Not Listesi</h6>
                @forelse($customer->notes()->with('user')->orderByDesc('is_pinned')->latest()->get() as $note)
                    <div class="border rounded p-3 mb-3">
                        <div class="d-flex justify-content-between align-items-start">
                            <div>
                                <div class="small text-muted">
                                    {{ $note->created_at?->format('d.m.Y H:i') }}
                                    @if($note->user)
                                        — {{ $note->user->email }}
                                    @endif
                                    @if($note->note_type)
                                        — Tip: {{ $note->note_type }}
                                    @endif
                                    @if($note->is_pinned)
                                        <span class="badge bg-warning text-dark ms-2">Pinli</span>
                                    @endif
                                </div>
                                @if($note->title)
                                    <strong>{{ $note->title }}</strong><br>
                                @endif
                                <div class="mt-1">{!! nl2br(e($note->body)) !!}</div>
                            </div>
                            <form method="POST"
                                  action="{{ route('tenant.customers.notes.destroy', ['tenant' => request()->route('tenant'), 'customer' => $customer->id, 'note' => $note->id]) }}">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-sm btn-outline-danger"
                                        onclick="return confirm('Bu notu silmek istiyor musun?')">
                                    Sil
                                </button>
                            </form>
                        </div>
                    </div>
                @empty
                    <p class="text-muted">Henüz not eklenmemiş.</p>
                @endforelse
            </div>
        </div>

        {{-- Müşteri Dosyaları --}}
        <div class="card shadow-sm mt-4">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0">Müşteri Dosyaları</h5>
            </div>
            <div class="card-body">
                <form method="POST"
                      action="{{ route('tenant.customers.files.store', ['tenant' => request()->route('tenant'), 'customer' => $customer->id]) }}"
                      enctype="multipart/form-data">
                    @csrf
                    <div class="row g-3 align-items-end">
                        <div class="col-md-6">
                            <label class="form-label">Dosya</label>
                            <input type="file" name="file" class="form-control" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Açıklama</label>
                            <input type="text" name="description" class="form-control" value="{{ old('description') }}">
                        </div>
                        <div class="col-md-2 d-grid">
                            <button type="submit" class="btn btn-success">Dosya Yükle</button>
                        </div>
                    </div>
                </form>

                <hr>
                <h6>Dosya Listesi</h6>
                @forelse($customer->files()->orderByDesc('created_at')->get() as $file)
                    <div class="d-flex justify-content-between align-items-center border rounded p-3 mb-2">
                        <div>
                            <strong>{{ $file->original_name }}</strong>
                            @if($file->description)
                                <div class="text-muted small">{{ $file->description }}</div>
                            @endif
                            <div class="small text-muted">
                                {{ $file->created_at?->format('d.m.Y H:i') }} — {{ number_format(($file->size ?? 0) / 1024, 1) }} KB
                            </div>
                            <a href="{{ asset('storage/' . $file->stored_path) }}" target="_blank">Görüntüle/İndir</a>
                        </div>
                        <form method="POST"
                              action="{{ route('tenant.customers.files.destroy', ['tenant' => request()->route('tenant'), 'customer' => $customer->id, 'file' => $file->id]) }}">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-sm btn-outline-danger"
                                    onclick="return confirm('Bu dosyayı silmek istiyor musun?')">
                                Sil
                            </button>
                        </form>
                    </div>
                @empty
                    <p class="text-muted">Henüz dosya yüklenmemiş.</p>
                @endforelse
            </div>
        </div>
    </div>
@endsection

@extends('layouts.master')

@section('title', 'Yeni Müşteri')

@section('content')
    <div class="container-fluid">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h1 class="h3 mb-0">Yeni Müşteri</h1>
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
                <form method="POST" action="{{ route('tenant.customers.store', ['tenant' => request()->route('tenant')]) }}">
                    @csrf

                    <div class="row mb-3">
                        <div class="col-md-4">
                            <label class="form-label">Müşteri Tipi</label>
                            <select name="type" class="form-select" required>
                                <option value="individual" {{ old('type') === 'corporate' ? '' : 'selected' }}>Bireysel</option>
                                <option value="corporate" {{ old('type') === 'corporate' ? 'selected' : '' }}>Kurumsal</option>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Çalışma Tipi</label>
                            <select name="work_type" class="form-select">
                                <option value="spot" {{ old('work_type', 'spot') === 'spot' ? 'selected' : '' }}>Tek Seferlik</option>
                                <option value="contract" {{ old('work_type') === 'contract' ? 'selected' : '' }}>Anlaşmalı</option>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Durum</label>
                            <select name="status" class="form-select">
                                <option value="active" {{ old('status', 'active') === 'active' ? 'selected' : '' }}>Aktif</option>
                                <option value="suspended" {{ old('status') === 'suspended' ? 'selected' : '' }}>Pasif</option>
                            </select>
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label class="form-label">Ad</label>
                            <input type="text" name="first_name" class="form-control" value="{{ old('first_name') }}">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Soyad</label>
                            <input type="text" name="last_name" class="form-control" value="{{ old('last_name') }}">
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label class="form-label">Şirket Ünvanı</label>
                            <input type="text" name="company_name" class="form-control" value="{{ old('company_name') }}">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Yetkili Kişi</label>
                            <input type="text" name="contact_name" class="form-control" value="{{ old('contact_name') }}">
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label class="form-label">Telefon</label>
                            <input type="text" name="phone" class="form-control" value="{{ old('phone') }}" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Alternatif Telefon</label>
                            <input type="text" name="phone_alt" class="form-control" value="{{ old('phone_alt') }}">
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-4">
                            <label class="form-label">E-posta</label>
                            <input type="email" name="email" class="form-control" value="{{ old('email') }}">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">WhatsApp Telefon</label>
                            <input type="text" name="whatsapp_phone" class="form-control" value="{{ old('whatsapp_phone') }}">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Vergi No / TCKN</label>
                            <input type="text" name="tax_number" class="form-control" value="{{ old('tax_number') }}">
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-4">
                            <label class="form-label">Vergi No Tipi</label>
                            <input type="text" name="tax_number_type" class="form-control" value="{{ old('tax_number_type') }}">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Vergi Dairesi</label>
                            <input type="text" name="tax_office" class="form-control" value="{{ old('tax_office') }}">
                        </div>
                        <div class="col-md-4 form-check mt-4">
                            <input type="checkbox" name="e_invoice_enabled" value="1"
                                   class="form-check-input" id="e_invoice"
                                   {{ old('e_invoice_enabled') ? 'checked' : '' }}>
                            <label for="e_invoice" class="form-check-label">E-Fatura</label>
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-4">
                            <label class="form-label">Ödeme Yöntemi</label>
                            <input type="text" name="default_payment_method" class="form-control" value="{{ old('default_payment_method') }}">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Vade (gün)</label>
                            <input type="number" name="payment_term_days" class="form-control" value="{{ old('payment_term_days') }}">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Kredi Limiti</label>
                            <input type="number" step="0.01" name="credit_limit" class="form-control" value="{{ old('credit_limit') }}">
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-4 form-check">
                            <input type="checkbox" name="is_on_account_allowed" value="1"
                                   class="form-check-input" id="on_account"
                                   {{ old('is_on_account_allowed') ? 'checked' : '' }}>
                            <label for="on_account" class="form-check-label">Açık hesap izni</label>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Risk Seviyesi</label>
                            <input type="text" name="risk_level" class="form-control" value="{{ old('risk_level') }}">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Segment</label>
                            <input type="text" name="segment" class="form-control" value="{{ old('segment') }}">
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-4">
                            <label class="form-label">Kaynak</label>
                            <input type="text" name="source" class="form-control" value="{{ old('source') }}">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">İndirim Tipi</label>
                            <input type="text" name="discount_type" class="form-control" value="{{ old('discount_type') }}">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">İndirim Değeri</label>
                            <input type="number" step="0.01" name="discount_value" class="form-control" value="{{ old('discount_value') }}">
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-6 form-check">
                            <input type="checkbox" name="allow_global_campaigns" value="1"
                                   class="form-check-input" id="global_campaign"
                                   {{ old('allow_global_campaigns', true) ? 'checked' : '' }}>
                            <label for="global_campaign" class="form-check-label">Global kampanyalara dahil</label>
                        </div>
                        <div class="col-md-6 form-check">
                            <input type="checkbox" name="allow_custom_campaigns" value="1"
                                   class="form-check-input" id="custom_campaign"
                                   {{ old('allow_custom_campaigns', true) ? 'checked' : '' }}>
                            <label for="custom_campaign" class="form-check-label">Özel kampanyalara dahil</label>
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label class="form-label">Kampanya Grubu</label>
                            <input type="text" name="campaign_group" class="form-control" value="{{ old('campaign_group') }}">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Notlar</label>
                            <textarea name="notes" class="form-control" rows="3">{{ old('notes') }}</textarea>
                        </div>
                    </div>

                    <hr>
                    <h5 class="mb-3">Adres (opsiyonel)</h5>

                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label class="form-label">Adres Etiketi</label>
                            <input type="text" name="address_label" class="form-control" value="{{ old('address_label') }}">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">İlgili Kişi</label>
                            <input type="text" name="address_contact" class="form-control" value="{{ old('address_contact') }}">
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-4">
                            <label class="form-label">Adres Telefon</label>
                            <input type="text" name="address_phone" class="form-control" value="{{ old('address_phone') }}">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">İl</label>
                            <input type="text" name="address_city" class="form-control" value="{{ old('address_city') }}">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">İlçe</label>
                            <input type="text" name="address_district" class="form-control" value="{{ old('address_district') }}">
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Adres</label>
                        <textarea name="address_line" class="form-control" rows="3">{{ old('address_line') }}</textarea>
                    </div>

                    <div class="d-flex justify-content-end">
                        <button type="submit" class="btn btn-primary">Kaydet</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection

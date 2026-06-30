@extends('layouts.app')
@section('title', 'Pengaturan')

@php $get = fn ($k, $d = '') => $settings[$k] ?? $d; @endphp

@section('content')
    <form method="POST" action="{{ route('settings.update') }}">
        @csrf
        @method('PUT')

        <div class="row g-3">
            <div class="col-lg-6">
                <div class="card h-100">
                    <div class="card-header"><i class="bi bi-building me-1"></i> Perusahaan</div>
                    <div class="card-body">
                        <div class="mb-2"><label class="form-label">Nama</label>
                            <input name="company_name" class="form-control" value="{{ $get('company_name') }}"></div>
                        <div class="mb-2"><label class="form-label">Alamat</label>
                            <input name="company_address" class="form-control" value="{{ $get('company_address') }}"></div>
                        <div class="row">
                            <div class="col-6 mb-2"><label class="form-label">Telepon</label>
                                <input name="company_phone" class="form-control" value="{{ $get('company_phone') }}"></div>
                            <div class="col-6 mb-2"><label class="form-label">Email</label>
                                <input name="company_email" class="form-control" value="{{ $get('company_email') }}"></div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-6">
                <div class="card h-100">
                    <div class="card-header"><i class="bi bi-receipt me-1"></i> Billing</div>
                    <div class="card-body">
                        <div class="mb-2"><label class="form-label">Pajak (%)</label>
                            <input type="number" step="0.01" name="tax_percent" class="form-control" value="{{ $get('tax_percent', '0') }}"></div>
                        <div class="row">
                            <div class="col-6 mb-2"><label class="form-label">Generate H- (hari)</label>
                                <input type="number" name="billing_generate_days_before" class="form-control" value="{{ $get('billing_generate_days_before', '5') }}"></div>
                            <div class="col-6 mb-2"><label class="form-label">Grace Isolir (hari)</label>
                                <input type="number" name="billing_grace_days" class="form-control" value="{{ $get('billing_grace_days', '3') }}"></div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-6">
                <div class="card h-100">
                    <div class="card-header"><i class="bi bi-credit-card me-1"></i> Payment Gateway</div>
                    <div class="card-body">
                        <div class="mb-2"><label class="form-label">Gateway</label>
                            <select name="payment_gateway" class="form-select">
                                <option value="midtrans" {{ $get('payment_gateway', 'midtrans') === 'midtrans' ? 'selected' : '' }}>Midtrans</option>
                                <option value="tripay" {{ $get('payment_gateway') === 'tripay' ? 'selected' : '' }}>Tripay</option>
                            </select></div>
                        <div class="mb-2"><label class="form-label">Midtrans Server Key</label>
                            <input name="midtrans_server_key" class="form-control" value="{{ $get('midtrans_server_key') }}"></div>
                        <div class="mb-2"><label class="form-label">Midtrans Client Key</label>
                            <input name="midtrans_client_key" class="form-control" value="{{ $get('midtrans_client_key') }}"></div>
                        <input type="hidden" name="midtrans_is_production" value="0">
                        <div class="form-check form-switch">
                            <input type="checkbox" name="midtrans_is_production" value="1" class="form-check-input" id="mtprod"
                                   {{ $get('midtrans_is_production') == '1' ? 'checked' : '' }}>
                            <label class="form-check-label" for="mtprod">Mode Produksi</label>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-6">
                <div class="card h-100">
                    <div class="card-header"><i class="bi bi-whatsapp me-1"></i> Notifikasi WhatsApp</div>
                    <div class="card-body">
                        <div class="mb-2"><label class="form-label">Gateway WA</label>
                            <select name="wa_gateway" class="form-select">
                                <option value="fonnte" {{ $get('wa_gateway', 'fonnte') === 'fonnte' ? 'selected' : '' }}>Fonnte</option>
                                <option value="wablas" {{ $get('wa_gateway') === 'wablas' ? 'selected' : '' }}>Wablas</option>
                            </select></div>
                        <div class="mb-2"><label class="form-label">Fonnte Token</label>
                            <input name="wa_fonnte_token" class="form-control" value="{{ $get('wa_fonnte_token') }}"></div>
                        <div class="form-text">Email memakai konfigurasi SMTP di file <code>.env</code> engine.</div>
                    </div>
                </div>
            </div>
        </div>

        <div class="mt-3">
            <button class="btn btn-primary"><i class="bi bi-save me-1"></i> Simpan Pengaturan</button>
        </div>
    </form>
@endsection

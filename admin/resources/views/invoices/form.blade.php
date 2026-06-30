@extends('layouts.app')
@section('title', 'Buat Tagihan')

@section('content')
    <div class="card">
        <div class="card-body">
            <form method="POST" action="{{ route('invoices.store') }}">
                @csrf
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label">Pelanggan <span class="text-danger">*</span></label>
                        <select name="customer_id" class="form-select @error('customer_id') is-invalid @enderror" required>
                            <option value="">— Pilih pelanggan —</option>
                            @foreach ($customers as $c)
                                <option value="{{ $c['id'] }}" {{ (string) old('customer_id', $selectedCustomer) === (string) $c['id'] ? 'selected' : '' }}>
                                    {{ $c['customer_no'] }} — {{ $c['name'] }}
                                </option>
                            @endforeach
                        </select>
                        @error('customer_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        <div class="form-text">Nominal dihitung otomatis dari paket pelanggan (server-side).</div>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Paket (opsional, override)</label>
                        <select name="package_id" class="form-select">
                            <option value="">— Pakai paket pelanggan —</option>
                            @foreach ($packages as $p)
                                <option value="{{ $p['id'] }}" {{ (string) old('package_id') === (string) $p['id'] ? 'selected' : '' }}>
                                    {{ $p['name'] }} — {{ rupiah($p['price']) }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Mulai Periode</label>
                        <input type="date" name="period_start" class="form-control" value="{{ old('period_start') }}">
                        <div class="form-text">Kosong = pakai jatuh tempo berikutnya.</div>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Jatuh Tempo</label>
                        <input type="date" name="due_date" class="form-control" value="{{ old('due_date') }}">
                    </div>
                    <div class="col-12">
                        <label class="form-label">Catatan</label>
                        <textarea name="notes" class="form-control" rows="2">{{ old('notes') }}</textarea>
                    </div>
                </div>

                <div class="mt-4 d-flex gap-2">
                    <button class="btn btn-primary"><i class="bi bi-save me-1"></i> Buat Tagihan</button>
                    <a href="{{ route('invoices.index') }}" class="btn btn-light">Batal</a>
                </div>
            </form>
        </div>
    </div>
@endsection

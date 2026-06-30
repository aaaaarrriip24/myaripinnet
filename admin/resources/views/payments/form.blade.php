@extends('layouts.app')
@section('title', 'Catat Pembayaran')

@section('content')
    <div class="card">
        <div class="card-body">
            <form method="POST" action="{{ route('payments.store') }}">
                @csrf
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label">Pelanggan <span class="text-danger">*</span></label>
                        <select name="customer_id" class="form-select @error('customer_id') is-invalid @enderror" required>
                            <option value="">— Pilih pelanggan —</option>
                            @foreach ($customers as $c)
                                <option value="{{ $c['id'] }}" {{ (string) old('customer_id', request('customer_id')) === (string) $c['id'] ? 'selected' : '' }}>
                                    {{ $c['customer_no'] }} — {{ $c['name'] }}
                                </option>
                            @endforeach
                        </select>
                        @error('customer_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">ID Tagihan (opsional)</label>
                        <input type="number" name="invoice_id" class="form-control" value="{{ old('invoice_id', request('invoice_id')) }}">
                        <div class="form-text">Isi untuk mengaitkan pembayaran ke tagihan tertentu.</div>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Nominal <span class="text-danger">*</span></label>
                        <input type="number" step="0.01" name="amount" class="form-control @error('amount') is-invalid @enderror" value="{{ old('amount') }}" required>
                        @error('amount')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Metode</label>
                        <select name="method" class="form-select">
                            <option value="cash">Tunai</option>
                            <option value="transfer">Transfer</option>
                        </select>
                    </div>
                    <div class="col-12">
                        <label class="form-label">Catatan</label>
                        <textarea name="notes" class="form-control" rows="2">{{ old('notes') }}</textarea>
                    </div>
                </div>

                <div class="mt-4 d-flex gap-2">
                    <button class="btn btn-success"><i class="bi bi-check-lg me-1"></i> Simpan</button>
                    <a href="{{ route('payments.index') }}" class="btn btn-light">Batal</a>
                </div>
            </form>
        </div>
    </div>
@endsection

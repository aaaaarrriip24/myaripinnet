<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Kesalahan · {{ config('app.name') }}</title>
    <link rel="stylesheet" href="{{ asset('vendor/bootstrap/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('vendor/bootstrap-icons/bootstrap-icons.min.css') }}">
</head>
<body class="bg-light">
<div class="container" style="max-width:520px; margin-top:12vh;">
    <div class="card shadow-sm">
        <div class="card-body text-center p-4">
            <i class="bi bi-exclamation-triangle text-warning" style="font-size:2.5rem;"></i>
            <h5 class="mt-2">Gagal memproses permintaan</h5>
            <p class="text-muted">{{ $message ?? 'Terjadi kesalahan saat menghubungi backend.' }}</p>
            <a href="{{ url()->previous() }}" class="btn btn-secondary"><i class="bi bi-arrow-left me-1"></i> Kembali</a>
            <a href="{{ route('dashboard') }}" class="btn btn-primary"><i class="bi bi-house me-1"></i> Dashboard</a>
        </div>
    </div>
</div>
</body>
</html>

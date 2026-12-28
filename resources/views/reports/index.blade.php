
@extends('layouts.app')

@section('title', 'Laporan Keuangan')

@section('content')

<div class="container-fluid">

    {{-- Judul halaman laporan --}}
    <div class="mb-4">
        <h4 class="fw-bold">Laporan Keuangan</h4>
        <p class="text-muted mb-0">
            Ringkasan pemasukan dan pengeluaran berdasarkan periode.
        </p>
    </div>

    {{-- Menampilkan pesan validasi jika filter tanggal tidak sesuai --}}
    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- Form filter periode laporan --}}
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body">
            <form action="{{ route('reports.index') }}" method="GET">
                <div class="row g-3 align-items-end">

                    <div class="col-md-4">
                        <label for="start_date" class="form-label">
                            Tanggal Awal
                        </label>
                        <input
                            type="date"
                            name="start_date"
                            id="start_date"
                            class="form-control"
                            value="{{ request('start_date', $startDate->format('Y-m-d')) }}"
                        >
                    </div>

                    <div class="col-md-4">
                        <label for="end_date" class="form-label">
                            Tanggal Akhir
                        </label>
                        <input
                            type="date"
                            name="end_date"
                            id="end_date"
                            class="form-control"
                            value="{{ request('end_date', $endDate->format('Y-m-d')) }}"
                        >
                    </div>

                    <div class="col-md-4 d-flex gap-2">
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-filter"></i> Tampilkan
                        </button>

                        <a href="{{ route('reports.index') }}" class="btn btn-secondary">
                            Reset
                        </a>

                        {{-- Tombol untuk mengunduh laporan PDF sesuai periode --}}
                        <a href="{{ route('reports.pdf', [
                                'start_date' => $startDate->format('Y-m-d'),
                                'end_date' => $endDate->format('Y-m-d')
                            ]) }}"
                            class="btn btn-danger">
                            <i class="bi bi-file-earmark-pdf"></i> Export PDF
                        </a>
                    </div>

                </div>
            </form>
        </div>
    </div>

    {{-- Menampilkan periode laporan yang sedang dipilih --}}
    <div class="mb-3">
        <span class="text-muted">
            Periode:
            <strong>{{ $startDate->format('d-m-Y') }}</strong>
            sampai
            <strong>{{ $endDate->format('d-m-Y') }}</strong>
        </span>
    </div>

    {{-- Ringkasan total keuangan --}}
    <div class="row g-3 mb-4">

        {{-- Total pemasukan --}}
        <div class="col-md-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="text-muted mb-2">Total Pemasukan</div>
                    <h4 class="fw-bold text-success mb-0">
                        Rp {{ number_format($totalIncome, 0, ',', '.') }}
                    </h4>
                </div>
            </div>
        </div>

        {{-- Total pengeluaran --}}
        <div class="col-md-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="text-muted mb-2">Total Pengeluaran</div>
                    <h4 class="fw-bold text-danger mb-0">
                        Rp {{ number_format($totalExpense, 0, ',', '.') }}
                    </h4>
                </div>
            </div>
        </div>

        {{-- Saldo akhir --}}
        <div class="col-md-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="text-muted mb-2">Saldo Akhir</div>
                    <h4 class="fw-bold {{ $balance >= 0 ? 'text-primary' : 'text-danger' }} mb-0">
                        Rp {{ number_format($balance, 0, ',', '.') }}
                    </h4>
                </div>
            </div>
        </div>

    </div>

    {{-- Ringkasan transaksi berdasarkan kategori --}}
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-header bg-white py-3">
            <h5 class="fw-bold mb-0">Ringkasan per Kategori</h5>
        </div>

        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Kategori</th>
                            <th>Jenis</th>
                            <th class="text-center">Jumlah Transaksi</th>
                            <th class="text-end">Total</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse ($categorySummaries as $summary)
                            <tr>
                                <td>
                                    {{ $summary->category->name ?? 'Kategori tidak tersedia' }}
                                </td>

                                <td>
                                    @if ($summary->type === 'income')
                                        <span class="badge bg-success">Pemasukan</span>
                                    @else
                                        <span class="badge bg-danger">Pengeluaran</span>
                                    @endif
                                </td>

                                <td class="text-center">
                                    {{ $summary->total_transactions }}
                                </td>

                                <td class="text-end fw-semibold">
                                    Rp {{ number_format($summary->total_amount, 0, ',', '.') }}
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="text-center py-4 text-muted">
                                    Tidak ada data kategori pada periode ini.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    {{-- Rincian transaksi pada periode laporan --}}
    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white py-3">
            <h5 class="fw-bold mb-0">Rincian Transaksi</h5>
        </div>

        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Tanggal</th>
                            <th>Kategori</th>
                            <th>Deskripsi</th>
                            <th>Jenis</th>
                            <th class="text-end">Jumlah</th>
                            <th>Dicatat Oleh</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse ($transactions as $transaction)
                            <tr>
                                <td>
                                    {{ \Carbon\Carbon::parse($transaction->transaction_date)->format('d-m-Y') }}
                                </td>

                                <td>
                                    {{ $transaction->category->name ?? '-' }}
                                </td>

                                <td>
                                    {{ $transaction->description ?: '-' }}
                                </td>

                                <td>
                                    @if ($transaction->type === 'income')
                                        <span class="badge bg-success">Pemasukan</span>
                                    @else
                                        <span class="badge bg-danger">Pengeluaran</span>
                                    @endif
                                </td>

                                <td class="text-end fw-semibold">
                                    Rp {{ number_format($transaction->amount, 0, ',', '.') }}
                                </td>

                                <td>
                                    {{ $transaction->user->name ?? '-' }}
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center py-4 text-muted">
                                    Tidak ada transaksi pada periode ini.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        {{-- Navigasi halaman rincian transaksi --}}
        @if ($transactions->hasPages())
            <div class="card-footer bg-white">
                {{ $transactions->links('pagination::bootstrap-5') }}
            </div>
        @endif
    </div>

</div>

@endsection

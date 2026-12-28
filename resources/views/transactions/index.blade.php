
@extends('layouts.app')

@section('title', 'Data Transaksi')

@section('content')

<div class="container-fluid">

    {{-- Judul halaman dan tombol tambah transaksi --}}
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="fw-bold mb-1">Data Transaksi</h3>
            <p class="text-muted mb-0">Kelola dan pantau seluruh transaksi keuangan.</p>
        </div>

        {{-- Tombol tambah hanya untuk Admin dan Finance --}}
        @if(in_array(auth()->user()->role, ['admin', 'finance']))
            <a href="{{ route('transactions.create') }}" class="btn btn-primary">
                <i class="bi bi-plus-circle me-1"></i>
                Tambah Transaksi
            </a>
        @endif
    </div>

    {{-- Menampilkan notifikasi berhasil --}}
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    {{-- Menampilkan notifikasi kesalahan --}}
    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    {{-- Form pencarian dan filter transaksi --}}
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body">

            <form action="{{ route('transactions.index') }}" method="GET">

                <div class="row g-3">

                    {{-- Pencarian deskripsi atau kategori --}}
                    <div class="col-md-4">
                        <label class="form-label">Pencarian</label>
                        <input
                            type="text"
                            name="search"
                            class="form-control"
                            placeholder="Cari deskripsi atau kategori..."
                            value="{{ request('search') }}"
                        >
                    </div>

                    {{-- Filter jenis transaksi --}}
                    <div class="col-md-2">
                        <label class="form-label">Jenis Transaksi</label>
                        <select name="type" class="form-select">
                            <option value="">Semua Jenis</option>
                            <option value="income" {{ request('type') == 'income' ? 'selected' : '' }}>
                                Pemasukan
                            </option>
                            <option value="expense" {{ request('type') == 'expense' ? 'selected' : '' }}>
                                Pengeluaran
                            </option>
                        </select>
                    </div>

                    {{-- Filter kategori --}}
                    <div class="col-md-2">
                        <label class="form-label">Kategori</label>
                        <select name="category_id" class="form-select">
                            <option value="">Semua Kategori</option>

                            @foreach($categories as $category)
                                <option
                                    value="{{ $category->id }}"
                                    {{ request('category_id') == $category->id ? 'selected' : '' }}
                                >
                                    {{ $category->name }}
                                </option>
                            @endforeach

                        </select>
                    </div>

                    {{-- Filter tanggal mulai --}}
                    <div class="col-md-2">
                        <label class="form-label">Dari Tanggal</label>
                        <input
                            type="date"
                            name="start_date"
                            class="form-control"
                            value="{{ request('start_date') }}"
                        >
                    </div>

                    {{-- Filter tanggal akhir --}}
                    <div class="col-md-2">
                        <label class="form-label">Sampai Tanggal</label>
                        <input
                            type="date"
                            name="end_date"
                            class="form-control"
                            value="{{ request('end_date') }}"
                        >
                    </div>

                    {{-- Tombol pencarian dan reset --}}
                    <div class="col-12 d-flex gap-2">
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-search me-1"></i>
                            Cari
                        </button>

                        <a href="{{ route('transactions.index') }}" class="btn btn-light border">
                            Reset Filter
                        </a>
                    </div>

                </div>

            </form>

        </div>
    </div>

    {{-- Tabel daftar transaksi --}}
    <div class="card border-0 shadow-sm">

        <div class="card-header bg-white py-3">
            <h5 class="mb-0 fw-semibold">Daftar Transaksi</h5>
        </div>

        <div class="card-body">

            <div class="table-responsive">

                <table class="table table-hover align-middle">

                    <thead class="table-light">
                        <tr>
                            <th>No</th>
                            <th>Tanggal</th>
                            <th>Kategori</th>
                            <th>Deskripsi</th>
                            <th>Jenis</th>
                            <th>Jumlah</th>
                            <th>Pencatat</th>

                            {{-- Kolom aksi hanya untuk Admin dan Finance --}}
                            @if(in_array(auth()->user()->role, ['admin', 'finance']))
                                <th width="150">Aksi</th>
                            @endif
                        </tr>
                    </thead>

                    <tbody>

                        @forelse($transactions as $index => $transaction)

                            <tr>
                                {{-- Nomor urut berdasarkan halaman pagination --}}
                                <td>
                                    {{ $transactions->firstItem() + $index }}
                                </td>

                                {{-- Tanggal transaksi --}}
                                <td>
                                    {{ \Carbon\Carbon::parse($transaction->transaction_date)->format('d-m-Y') }}
                                </td>

                                {{-- Nama kategori --}}
                                <td>
                                    {{ $transaction->category->name ?? '-' }}
                                </td>

                                {{-- Deskripsi transaksi --}}
                                <td>
                                    {{ $transaction->description ?: '-' }}
                                </td>

                                {{-- Jenis transaksi --}}
                                <td>
                                    @if($transaction->type == 'income')
                                        <span class="badge bg-success">Pemasukan</span>
                                    @else
                                        <span class="badge bg-danger">Pengeluaran</span>
                                    @endif
                                </td>

                                {{-- Nominal transaksi --}}
                                <td class="fw-semibold">
                                    Rp {{ number_format($transaction->amount, 0, ',', '.') }}
                                </td>

                                {{-- Pengguna yang mencatat transaksi --}}
                                <td>
                                    {{ $transaction->user->name ?? '-' }}
                                </td>

                                {{-- Tombol aksi --}}
                                @if(in_array(auth()->user()->role, ['admin', 'finance']))
                                    <td>
                                        <div class="d-flex gap-1">

                                            {{-- Tombol edit --}}
                                            <a
                                                href="{{ route('transactions.edit', $transaction->id) }}"
                                                class="btn btn-sm btn-warning"
                                                title="Edit"
                                            >
                                                <i class="bi bi-pencil"></i>
                                            </a>

                                            {{-- Form hapus --}}
                                            <form
                                                action="{{ route('transactions.destroy', $transaction->id) }}"
                                                method="POST"
                                                onsubmit="return confirm('Yakin ingin menghapus transaksi ini?')"
                                            >
                                                @csrf
                                                @method('DELETE')

                                                <button
                                                    type="submit"
                                                    class="btn btn-sm btn-danger"
                                                    title="Hapus"
                                                >
                                                    <i class="bi bi-trash"></i>
                                                </button>
                                            </form>

                                        </div>
                                    </td>
                                @endif

                            </tr>

                        @empty

                            {{-- Tampilan ketika belum ada transaksi --}}
                            <tr>
                                <td
                                    colspan="{{ in_array(auth()->user()->role, ['admin', 'finance']) ? 8 : 7 }}"
                                    class="text-center text-muted py-4"
                                >
                                    <i class="bi bi-inbox fs-3 d-block mb-2"></i>
                                    Data transaksi belum tersedia.
                                </td>
                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

            {{-- Informasi jumlah data dan pagination --}}
            <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mt-3">

                <small class="text-muted">
                    Menampilkan
                    {{ $transactions->firstItem() ?? 0 }}
                    sampai
                    {{ $transactions->lastItem() ?? 0 }}
                    dari
                    {{ $transactions->total() }}
                    transaksi
                </small>

                {{ $transactions->links('pagination::bootstrap-5') }}

            </div>

        </div>

    </div>

</div>

@endsection

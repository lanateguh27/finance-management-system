
@extends('layouts.app')

@section('title', 'Data Kategori - Finance Management')

@section('content')

    <!-- Judul halaman dan tombol tambah kategori. -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="fw-bold mb-1">Data Kategori</h3>
            <p class="text-muted mb-0">
                Kelola kategori pemasukan dan pengeluaran.
            </p>
        </div>

        <!-- Tombol tambah hanya ditampilkan untuk Admin. -->
        @if (Auth::user()->role === 'admin')
            <a href="{{ route('categories.create') }}" class="btn btn-primary">
                + Tambah Kategori
            </a>
        @endif
    </div>

    <!-- Menampilkan pesan error dari proses kategori. -->
    @if (session('error'))
        <div class="alert alert-danger">
            {{ session('error') }}
        </div>
    @endif

    <!-- Form pencarian kategori berdasarkan nama atau jenis. -->
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body">

            <form action="{{ route('categories.index') }}" method="GET">
                <div class="row g-2">

                    <div class="col-md-10">
                        <input
                            type="text"
                            name="search"
                            class="form-control"
                            placeholder="Cari nama atau jenis kategori..."
                            value="{{ $search }}"
                        >
                    </div>

                    <div class="col-md-2 d-flex gap-2">
                        <button type="submit" class="btn btn-primary w-100">
                            Cari
                        </button>

                        <a href="{{ route('categories.index') }}"
                            class="btn btn-secondary w-100">
                            Reset
                        </a>
                    </div>

                </div>
            </form>

        </div>
    </div>

    <!-- Tabel daftar kategori. -->
    <div class="card border-0 shadow-sm">
        <div class="card-body">

            <div class="d-flex justify-content-between align-items-center mb-3">
                <h5 class="fw-bold mb-0">Daftar Kategori</h5>

                <span class="text-muted small">
                    Total: {{ $categories->total() }} kategori
                </span>
            </div>

            <div class="table-responsive">
                <table class="table table-hover align-middle">

                    <thead class="table-light">
                        <tr>
                            <th width="5%">No</th>
                            <th>Nama Kategori</th>
                            <th>Jenis</th>
                            <th>Deskripsi</th>

                            @if (Auth::user()->role === 'admin')
                                <th width="20%" class="text-center">Aksi</th>
                            @endif
                        </tr>
                    </thead>

                    <tbody>

                        <!-- Menampilkan seluruh kategori dari database. -->
                        @forelse ($categories as $index => $category)

                            <tr>
                                <td>
                                    {{ $categories->firstItem() + $index }}
                                </td>

                                <td class="fw-semibold">
                                    {{ $category->name }}
                                </td>

                                <td>
                                    @if ($category->type === 'income')
                                        <span class="badge bg-success">
                                            Pemasukan
                                        </span>
                                    @else
                                        <span class="badge bg-danger">
                                            Pengeluaran
                                        </span>
                                    @endif
                                </td>

                                <td>
                                    {{ $category->description ?: '-' }}
                                </td>

                                <!-- Tombol aksi hanya untuk Admin. -->
                                @if (Auth::user()->role === 'admin')
                                    <td class="text-center">

                                        <div class="d-flex justify-content-center gap-2">

                                            <a href="{{ route('categories.edit', $category->id) }}"
                                                class="btn btn-sm btn-warning">
                                                Edit
                                            </a>

                                            <!-- Form untuk menghapus kategori. -->
                                            <form
                                                action="{{ route('categories.destroy', $category->id) }}"
                                                method="POST"
                                                onsubmit="return confirm('Apakah Anda yakin ingin menghapus kategori ini?')"
                                            >
                                                @csrf
                                                @method('DELETE')

                                                <button type="submit" class="btn btn-sm btn-danger">
                                                    Hapus
                                                </button>
                                            </form>

                                        </div>

                                    </td>
                                @endif

                            </tr>

                        @empty

                            <tr>
                                <td
                                    colspan="{{ Auth::user()->role === 'admin' ? 5 : 4 }}"
                                    class="text-center text-muted py-4"
                                >
                                    Data kategori belum tersedia.
                                </td>
                            </tr>

                        @endforelse

                    </tbody>

                </table>
            </div>

            <!-- Navigasi pagination kategori. -->
            <div class="mt-3">
                {{ $categories->links() }}
            </div>

        </div>
    </div>

@endsection

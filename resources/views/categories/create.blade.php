
@extends('layouts.app')

@section('title', 'Tambah Kategori - Finance Management')

@section('content')

    <!-- Judul halaman tambah kategori. -->
    <div class="mb-4">
        <h3 class="fw-bold mb-1">Tambah Kategori</h3>
        <p class="text-muted mb-0">
            Tambahkan kategori pemasukan atau pengeluaran baru.
        </p>
    </div>

    <div class="row justify-content-center">
        <div class="col-md-8">

            <div class="card border-0 shadow-sm">
                <div class="card-body p-4">

                    <h5 class="fw-bold mb-4">Formulir Kategori</h5>

                    <!-- Menampilkan kesalahan validasi dari server. -->
                    @if ($errors->any())
                        <div class="alert alert-danger">
                            <strong>Periksa kembali data yang dimasukkan.</strong>

                            <ul class="mb-0 mt-2">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <!-- Mengirim data kategori baru ke method store. -->
                    <form action="{{ route('categories.store') }}" method="POST">
                        @csrf

                        <!-- Input nama kategori. -->
                        <div class="mb-3">
                            <label for="name" class="form-label">
                                Nama Kategori
                            </label>

                            <input
                                type="text"
                                id="name"
                                name="name"
                                class="form-control @error('name') is-invalid @enderror"
                                value="{{ old('name') }}"
                                placeholder="Contoh: Gaji, Penjualan, Operasional"
                                maxlength="100"
                                required
                            >

                            @error('name')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>

                        <!-- Pilihan jenis kategori. -->
                        <div class="mb-3">
                            <label for="type" class="form-label">
                                Jenis Kategori
                            </label>

                            <select
                                id="type"
                                name="type"
                                class="form-select @error('type') is-invalid @enderror"
                                required
                            >
                                <option value="">-- Pilih Jenis Kategori --</option>

                                <option value="income"
                                    {{ old('type') === 'income' ? 'selected' : '' }}>
                                    Pemasukan
                                </option>

                                <option value="expense"
                                    {{ old('type') === 'expense' ? 'selected' : '' }}>
                                    Pengeluaran
                                </option>
                            </select>

                            @error('type')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>

                        <!-- Input deskripsi kategori. -->
                        <div class="mb-4">
                            <label for="description" class="form-label">
                                Deskripsi
                            </label>

                            <textarea
                                id="description"
                                name="description"
                                class="form-control @error('description') is-invalid @enderror"
                                rows="3"
                                maxlength="255"
                                placeholder="Masukkan deskripsi kategori (opsional)"
                            >{{ old('description') }}</textarea>

                            @error('description')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>

                        <!-- Tombol simpan dan kembali ke daftar kategori. -->
                        <div class="d-flex gap-2">

                            <button type="submit" class="btn btn-primary">
                                Simpan Kategori
                            </button>

                            <a href="{{ route('categories.index') }}"
                                class="btn btn-secondary">
                                Batal
                            </a>

                        </div>

                    </form>

                </div>
            </div>

        </div>
    </div>

@endsection

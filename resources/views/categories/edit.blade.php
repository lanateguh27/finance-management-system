
@extends('layouts.app')

@section('title', 'Edit Kategori - Finance Management')

@section('content')

    <!-- Judul halaman edit kategori. -->
    <div class="mb-4">
        <h3 class="fw-bold mb-1">Edit Kategori</h3>
        <p class="text-muted mb-0">
            Perbarui informasi kategori:
            <strong>{{ $category->name }}</strong>
        </p>
    </div>

    <div class="row justify-content-center">
        <div class="col-md-8">

            <div class="card border-0 shadow-sm">
                <div class="card-body p-4">

                    <h5 class="fw-bold mb-4">Formulir Edit Kategori</h5>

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

                    <!-- Mengirim perubahan kategori ke method update. -->
                    <form action="{{ route('categories.update', $category->id) }}" method="POST">
                        @csrf
                        @method('PUT')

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
                                value="{{ old('name', $category->name) }}"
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
                                <option value="income"
                                    {{ old('type', $category->type) === 'income' ? 'selected' : '' }}>
                                    Pemasukan
                                </option>

                                <option value="expense"
                                    {{ old('type', $category->type) === 'expense' ? 'selected' : '' }}>
                                    Pengeluaran
                                </option>
                            </select>

                            @error('type')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror

                            <small class="text-muted">
                                Jenis kategori tidak dapat diubah jika sudah digunakan dalam transaksi.
                            </small>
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
                            >{{ old('description', $category->description) }}</textarea>

                            @error('description')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>

                        <!-- Tombol untuk menyimpan atau membatalkan perubahan. -->
                        <div class="d-flex gap-2">

                            <button type="submit" class="btn btn-primary">
                                Simpan Perubahan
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

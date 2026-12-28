
@extends('layouts.app')

@section('title', 'Tambah Transaksi')

@section('content')

<div class="container-fluid">

    {{-- Judul halaman --}}
    <div class="mb-4">
        <h3 class="fw-bold mb-1">Tambah Transaksi</h3>
        <p class="text-muted mb-0">
            Masukkan informasi transaksi pemasukan atau pengeluaran.
        </p>
    </div>

    {{-- Menampilkan ringkasan kesalahan validasi --}}
    @if($errors->any())
        <div class="alert alert-danger">
            <strong>Terjadi kesalahan!</strong>
            <ul class="mb-0 mt-2">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="card border-0 shadow-sm">
        <div class="card-body p-4">

            <form action="{{ route('transactions.store') }}" method="POST">
                @csrf

                <div class="row g-3">

                    {{-- Jenis transaksi --}}
                    <div class="col-md-6">
                        <label for="type" class="form-label">
                            Jenis Transaksi <span class="text-danger">*</span>
                        </label>

                        <select
                            name="type"
                            id="type"
                            class="form-select @error('type') is-invalid @enderror"
                            required
                        >
                            <option value="">Pilih Jenis Transaksi</option>

                            <option value="income"
                                {{ old('type') == 'income' ? 'selected' : '' }}>
                                Pemasukan
                            </option>

                            <option value="expense"
                                {{ old('type') == 'expense' ? 'selected' : '' }}>
                                Pengeluaran
                            </option>
                        </select>

                        @error('type')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- Kategori transaksi --}}
                    <div class="col-md-6">
                        <label for="category_id" class="form-label">
                            Kategori <span class="text-danger">*</span>
                        </label>

                        <select
                            name="category_id"
                            id="category_id"
                            class="form-select @error('category_id') is-invalid @enderror"
                            required
                        >
                            <option value="">Pilih Kategori</option>

                            @foreach($categories as $category)
                                <option
                                    value="{{ $category->id }}"
                                    data-type="{{ $category->type }}"
                                    {{ old('category_id') == $category->id ? 'selected' : '' }}
                                >
                                    {{ $category->name }}
                                    ({{ $category->type == 'income' ? 'Pemasukan' : 'Pengeluaran' }})
                                </option>
                            @endforeach

                        </select>

                        @error('category_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- Nominal transaksi --}}
                    <div class="col-md-6">
                        <label for="amount" class="form-label">
                            Nominal Transaksi <span class="text-danger">*</span>
                        </label>

                        <div class="input-group">
                            <span class="input-group-text">Rp</span>

                            <input
                                type="number"
                                name="amount"
                                id="amount"
                                class="form-control @error('amount') is-invalid @enderror"
                                placeholder="Contoh: 1000000"
                                min="0.01"
                                step="0.01"
                                value="{{ old('amount') }}"
                                required
                            >

                            @error('amount')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <small class="text-muted">
                            Masukkan nominal tanpa tanda titik atau koma pemisah ribuan.
                        </small>
                    </div>

                    {{-- Tanggal transaksi --}}
                    <div class="col-md-6">
                        <label for="transaction_date" class="form-label">
                            Tanggal Transaksi <span class="text-danger">*</span>
                        </label>

                        <input
                            type="date"
                            name="transaction_date"
                            id="transaction_date"
                            class="form-control @error('transaction_date') is-invalid @enderror"
                            value="{{ old('transaction_date', now()->format('Y-m-d')) }}"
                            required
                        >

                        @error('transaction_date')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- Deskripsi transaksi --}}
                    <div class="col-12">
                        <label for="description" class="form-label">
                            Deskripsi
                        </label>

                        <textarea
                            name="description"
                            id="description"
                            rows="3"
                            maxlength="255"
                            class="form-control @error('description') is-invalid @enderror"
                            placeholder="Masukkan keterangan transaksi (opsional)"
                        >{{ old('description') }}</textarea>

                        @error('description')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                </div>

                {{-- Tombol aksi formulir --}}
                <div class="d-flex justify-content-end gap-2 mt-4">

                    <a href="{{ route('transactions.index') }}"
                        class="btn btn-light border">
                        Batal
                    </a>

                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-save me-1"></i>
                        Simpan Transaksi
                    </button>

                </div>

            </form>

        </div>
    </div>

</div>

@endsection

@push('scripts')
<script>
    // Mengambil elemen pilihan jenis dan kategori transaksi.
    const typeSelect = document.getElementById('type');
    const categorySelect = document.getElementById('category_id');

    // Menyimpan seluruh pilihan kategori sebelum dilakukan penyaringan.
    const categoryOptions = Array.from(categorySelect.options);

    // Menampilkan kategori sesuai dengan jenis transaksi yang dipilih.
    function filterCategories() {
        const selectedType = typeSelect.value;
        const selectedCategory = categorySelect.value;

        // Mengosongkan pilihan kategori sebelum mengisi ulang.
        categorySelect.innerHTML = '';

        // Menambahkan pilihan awal.
        const defaultOption = document.createElement('option');
        defaultOption.value = '';
        defaultOption.textContent = 'Pilih Kategori';
        categorySelect.appendChild(defaultOption);

        // Menampilkan kategori yang sesuai dengan jenis transaksi.
        categoryOptions.forEach(function(option) {
            if (option.value === '') {
                return;
            }

            if (option.dataset.type === selectedType) {
                categorySelect.appendChild(option);
            }
        });

        // Mempertahankan kategori lama jika masih sesuai dengan jenis transaksi.
        const categoryStillExists = Array.from(categorySelect.options)
            .some(option => option.value === selectedCategory);

        if (categoryStillExists) {
            categorySelect.value = selectedCategory;
        }
    }

    // Menjalankan penyaringan saat jenis transaksi berubah.
    typeSelect.addEventListener('change', filterCategories);

    // Menjalankan penyaringan saat halaman pertama kali dibuka.
    filterCategories();
</script>
@endpush

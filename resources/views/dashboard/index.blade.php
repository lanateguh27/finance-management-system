
@extends('layouts.app')

@section('title', 'Dashboard - Finance Management')

@section('content')

    <!-- Judul halaman dashboard. -->
    <div class="mb-4">
        <h3 class="fw-bold mb-1">Dashboard</h3>
        <p class="text-muted mb-0">
            Ringkasan kondisi keuangan perusahaan.
        </p>
    </div>

    <!-- Kartu ringkasan keuangan. -->
    <div class="row g-3 mb-4">

        <div class="col-md-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <p class="text-muted mb-2">Total Pemasukan</p>
                    <h4 class="fw-bold text-success mb-0">
                        Rp {{ number_format($totalIncome, 0, ',', '.') }}
                    </h4>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <p class="text-muted mb-2">Total Pengeluaran</p>
                    <h4 class="fw-bold text-danger mb-0">
                        Rp {{ number_format($totalExpense, 0, ',', '.') }}
                    </h4>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <p class="text-muted mb-2">Saldo Akhir</p>
                    <h4 class="fw-bold text-primary mb-0">
                        Rp {{ number_format($balance, 0, ',', '.') }}
                    </h4>
                </div>
            </div>
        </div>

    </div>

    <!-- Grafik pemasukan dan pengeluaran. -->
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body">
            <h5 class="fw-bold mb-3">Grafik Keuangan</h5>

            <div style="height: 320px;">
                <canvas id="financeChart"></canvas>
            </div>
        </div>
    </div>

    <!-- Tabel transaksi terbaru. -->
    <div class="card border-0 shadow-sm">
        <div class="card-body">

            <h5 class="fw-bold mb-3">Transaksi Terbaru</h5>

            <div class="table-responsive">
                <table class="table table-hover align-middle">

                    <thead class="table-light">
                        <tr>
                            <th>Tanggal</th>
                            <th>Deskripsi</th>
                            <th>Kategori</th>
                            <th>Pengguna</th>
                            <th>Jenis</th>
                            <th class="text-end">Nominal</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse ($latestTransactions as $transaction)
                            <tr>
                                <td>
                                    {{ \Carbon\Carbon::parse($transaction->transaction_date)->format('d/m/Y') }}
                                </td>

                                <td>{{ $transaction->description ?: '-' }}</td>

                                <td>{{ $transaction->category->name ?? '-' }}</td>

                                <td>{{ $transaction->user->name ?? '-' }}</td>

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
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center text-muted py-4">
                                    Belum ada transaksi.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>

                </table>
            </div>

        </div>
    </div>

@endsection

@push('scripts')

    <!-- Memuat Chart.js untuk membuat grafik keuangan. -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <script>
        // Mengambil elemen canvas untuk menampilkan grafik.
        const financeChart = document.getElementById('financeChart');

        // Membuat grafik perbandingan pemasukan dan pengeluaran.
        new Chart(financeChart, {
            type: 'bar',

            data: {
                labels: @json($chartLabels),

                datasets: [
                    {
                        label: 'Pemasukan',
                        data: @json($chartIncome),
                        backgroundColor: 'rgba(25, 135, 84, 0.7)',
                        borderColor: 'rgb(25, 135, 84)',
                        borderWidth: 1
                    },
                    {
                        label: 'Pengeluaran',
                        data: @json($chartExpense),
                        backgroundColor: 'rgba(220, 53, 69, 0.7)',
                        borderColor: 'rgb(220, 53, 69)',
                        borderWidth: 1
                    }
                ]
            },

            options: {
                responsive: true,
                maintainAspectRatio: false,

                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            // Mengubah angka pada sumbu Y menjadi format Rupiah.
                            callback: function(value) {
                                return 'Rp ' + new Intl.NumberFormat('id-ID').format(value);
                            }
                        }
                    }
                },

                plugins: {
                    tooltip: {
                        // Menampilkan nominal dalam format Rupiah.
                        callbacks: {
                            label: function(context) {
                                return context.dataset.label + ': Rp ' +
                                    new Intl.NumberFormat('id-ID').format(context.raw);
                            }
                        }
                    }
                }
            }
        });
    </script>

@endpush

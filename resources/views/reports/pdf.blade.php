
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Keuangan</title>

    <style>
        /* Mengatur tampilan dasar dokumen PDF. */
        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 10px;
            color: #333;
        }

        /* Mengatur judul laporan. */
        .header {
            text-align: center;
            margin-bottom: 20px;
        }

        .header h2 {
            margin-bottom: 5px;
            font-size: 18px;
        }

        .header p {
            margin: 3px 0;
            color: #666;
        }

        /* Mengatur tabel ringkasan keuangan. */
        .summary {
            width: 100%;
            margin-bottom: 20px;
            border-collapse: collapse;
        }

        .summary td {
            width: 33.33%;
            padding: 12px;
            border: 1px solid #ddd;
        }

        .summary-label {
            color: #666;
            margin-bottom: 6px;
        }

        .summary-value {
            font-size: 14px;
            font-weight: bold;
        }

        .income {
            color: #198754;
        }

        .expense {
            color: #dc3545;
        }

        .balance {
            color: #0d6efd;
        }

        /* Mengatur judul setiap bagian laporan. */
        h3 {
            font-size: 13px;
            margin-bottom: 8px;
        }

        /* Mengatur tabel data laporan. */
        table.data {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }

        table.data th,
        table.data td {
            border: 1px solid #ddd;
            padding: 7px;
        }

        table.data th {
            background-color: #f1f3f5;
            text-align: left;
        }

        .text-right {
            text-align: right;
        }

        .text-center {
            text-align: center;
        }

        /* Mengatur informasi footer dokumen. */
        .footer {
            margin-top: 20px;
            font-size: 9px;
            color: #777;
            text-align: right;
        }
    </style>
</head>

<body>

    {{-- Judul dan periode laporan --}}
    <div class="header">
        <h2>LAPORAN KEUANGAN</h2>
        <p>Sistem Informasi Manajemen Keuangan</p>
        <p>
            Periode:
            {{ $startDate->format('d-m-Y') }}
            sampai
            {{ $endDate->format('d-m-Y') }}
        </p>
    </div>

    {{-- Ringkasan pemasukan, pengeluaran, dan saldo --}}
    <table class="summary">
        <tr>
            <td>
                <div class="summary-label">Total Pemasukan</div>
                <div class="summary-value income">
                    Rp {{ number_format($totalIncome, 0, ',', '.') }}
                </div>
            </td>

            <td>
                <div class="summary-label">Total Pengeluaran</div>
                <div class="summary-value expense">
                    Rp {{ number_format($totalExpense, 0, ',', '.') }}
                </div>
            </td>

            <td>
                <div class="summary-label">Saldo Akhir</div>
                <div class="summary-value balance">
                    Rp {{ number_format($balance, 0, ',', '.') }}
                </div>
            </td>
        </tr>
    </table>

    {{-- Ringkasan transaksi berdasarkan kategori --}}
    <h3>Ringkasan per Kategori</h3>

    <table class="data">
        <thead>
            <tr>
                <th>Kategori</th>
                <th>Jenis</th>
                <th class="text-center">Jumlah Transaksi</th>
                <th class="text-right">Total</th>
            </tr>
        </thead>

        <tbody>
            @forelse ($categorySummaries as $summary)
                <tr>
                    <td>
                        {{ $summary->category->name ?? 'Kategori tidak tersedia' }}
                    </td>

                    <td>
                        {{ $summary->type === 'income' ? 'Pemasukan' : 'Pengeluaran' }}
                    </td>

                    <td class="text-center">
                        {{ $summary->total_transactions }}
                    </td>

                    <td class="text-right">
                        Rp {{ number_format($summary->total_amount, 0, ',', '.') }}
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="4" class="text-center">
                        Tidak ada data kategori.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>

    {{-- Rincian seluruh transaksi --}}
    <h3>Rincian Transaksi</h3>

    <table class="data">
        <thead>
            <tr>
                <th>Tanggal</th>
                <th>Kategori</th>
                <th>Deskripsi</th>
                <th>Jenis</th>
                <th class="text-right">Jumlah</th>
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
                        {{ $transaction->type === 'income' ? 'Pemasukan' : 'Pengeluaran' }}
                    </td>

                    <td class="text-right">
                        Rp {{ number_format($transaction->amount, 0, ',', '.') }}
                    </td>

                    <td>
                        {{ $transaction->user->name ?? '-' }}
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="text-center">
                        Tidak ada transaksi pada periode ini.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>

    {{-- Informasi waktu pembuatan dokumen --}}
    <div class="footer">
        Dicetak pada: {{ now()->format('d-m-Y H:i:s') }}
    </div>

</body>
</html>

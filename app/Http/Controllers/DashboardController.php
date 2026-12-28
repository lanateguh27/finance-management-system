<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use Illuminate\Http\Request;
use Carbon\Carbon;

class DashboardController extends Controller
{
    // Menampilkan dashboard berisi ringkasan keuangan dan transaksi terbaru.
    public function index()
    {
        // Menghitung total seluruh pemasukan.
        $totalIncome = Transaction::where('type', 'income')->sum('amount');

        // Menghitung total seluruh pengeluaran.
        $totalExpense = Transaction::where('type', 'expense')->sum('amount');

        // Menghitung saldo dari selisih pemasukan dan pengeluaran.
        $balance = $totalIncome - $totalExpense;

        // Mengambil lima transaksi terbaru beserta informasi kategori dan pengguna.
        $latestTransactions = Transaction::with(['category', 'user'])
            ->orderBy('transaction_date', 'desc')
            ->orderBy('id', 'desc')
            ->limit(5)
            ->get();

        // Menentukan rentang enam bulan terakhir untuk data grafik.
        $startDate = Carbon::now()->subMonths(5)->startOfMonth();
        $endDate = Carbon::now()->endOfMonth();

        // Mengambil transaksi dalam rentang enam bulan terakhir.
        $monthlyTransactions = Transaction::whereBetween('transaction_date', [
            $startDate->toDateString(),
            $endDate->toDateString()
        ])->get();

        // Menyiapkan label bulan dan nilai pemasukan serta pengeluaran untuk grafik.
        $chartLabels = [];
        $chartIncome = [];
        $chartExpense = [];

        // Membuat data untuk setiap bulan, termasuk bulan yang belum memiliki transaksi.
        for ($date = $startDate->copy(); $date <= $endDate; $date->addMonth()) {
            $month = $date->format('Y-m');

            $chartLabels[] = $date->translatedFormat('M Y');

            $chartIncome[] = (float) $monthlyTransactions
                ->filter(function ($transaction) use ($month) {
                    return $transaction->type === 'income'
                        && Carbon::parse($transaction->transaction_date)->format('Y-m') === $month;
                })
                ->sum('amount');

            $chartExpense[] = (float) $monthlyTransactions
                ->filter(function ($transaction) use ($month) {
                    return $transaction->type === 'expense'
                        && Carbon::parse($transaction->transaction_date)->format('Y-m') === $month;
                })
                ->sum('amount');
        }

        // Mengirim seluruh data ringkasan ke halaman dashboard.
        return view('dashboard.index', compact(
            'totalIncome',
            'totalExpense',
            'balance',
            'latestTransactions',
            'chartLabels',
            'chartIncome',
            'chartExpense'
        ));
    }
}
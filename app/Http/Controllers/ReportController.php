<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Transaction;
use Carbon\Carbon;
use Barryvdh\DomPDF\Facade\Pdf;

class ReportController extends Controller
{
    // Menampilkan laporan keuangan berdasarkan periode tanggal.
    public function index(Request $request)
    {
        // Memvalidasi filter periode yang dikirimkan pengguna.
        $request->validate([
            'start_date' => 'nullable|date_format:Y-m-d',
            'end_date' => 'nullable|date_format:Y-m-d|after_or_equal:start_date',
        ], [
            'start_date.date_format' => 'Format tanggal awal tidak valid.',
            'end_date.date_format' => 'Format tanggal akhir tidak valid.',
            'end_date.after_or_equal' => 'Tanggal akhir tidak boleh sebelum tanggal awal.',
        ]);

        // Menggunakan awal dan akhir bulan berjalan jika filter belum diisi.
        $startDate = $request->start_date
            ? Carbon::parse($request->start_date)->startOfDay()
            : Carbon::now()->startOfMonth();

        $endDate = $request->end_date
            ? Carbon::parse($request->end_date)->endOfDay()
            : Carbon::now()->endOfMonth();

        // Membuat query dasar transaksi sesuai periode laporan.
        $transactionQuery = Transaction::with(['category', 'user'])
            ->whereBetween('transaction_date', [
                $startDate->toDateString(),
                $endDate->toDateString(),
            ]);

        // Menghitung total pemasukan pada periode tersebut.
        $totalIncome = (clone $transactionQuery)
            ->where('type', 'income')
            ->sum('amount');

        // Menghitung total pengeluaran pada periode tersebut.
        $totalExpense = (clone $transactionQuery)
            ->where('type', 'expense')
            ->sum('amount');

        // Menghitung saldo akhir dari pemasukan dikurangi pengeluaran.
        $balance = $totalIncome - $totalExpense;

        // Mengelompokkan transaksi berdasarkan kategori dan jenisnya.
        $categorySummaries = (clone $transactionQuery)
            ->selectRaw('category_id, type, SUM(amount) as total_amount, COUNT(*) as total_transactions')
            ->groupBy('category_id', 'type')
            ->with('category')
            ->orderBy('type')
            ->get();

        // Mengambil rincian transaksi dan membaginya menjadi beberapa halaman.
        $transactions = (clone $transactionQuery)
            ->orderByDesc('transaction_date')
            ->orderByDesc('id')
            ->paginate(10)
            ->withQueryString();

        // Mengirimkan seluruh data laporan ke halaman Blade.
        return view('reports.index', compact(
            'startDate',
            'endDate',
            'totalIncome',
            'totalExpense',
            'balance',
            'categorySummaries',
            'transactions'
        ));
    }


    // Mengunduh laporan keuangan dalam format PDF.
    public function exportPdf(Request $request)
    {
        // Memvalidasi filter periode laporan.
        $request->validate([
            'start_date' => 'nullable|date_format:Y-m-d',
            'end_date' => 'nullable|date_format:Y-m-d|after_or_equal:start_date',
        ], [
            'start_date.date_format' => 'Format tanggal awal tidak valid.',
            'end_date.date_format' => 'Format tanggal akhir tidak valid.',
            'end_date.after_or_equal' => 'Tanggal akhir tidak boleh sebelum tanggal awal.',
        ]);

        // Menggunakan periode bulan berjalan jika tanggal tidak diisi.
        $startDate = $request->start_date
            ? Carbon::parse($request->start_date)->startOfDay()
            : Carbon::now()->startOfMonth();

        $endDate = $request->end_date
            ? Carbon::parse($request->end_date)->endOfDay()
            : Carbon::now()->endOfMonth();

        // Mengambil transaksi berdasarkan periode laporan.
        $transactionQuery = Transaction::with(['category', 'user'])
            ->whereBetween('transaction_date', [
                $startDate->toDateString(),
                $endDate->toDateString(),
            ]);

        // Menghitung total pemasukan.
        $totalIncome = (clone $transactionQuery)
            ->where('type', 'income')
            ->sum('amount');

        // Menghitung total pengeluaran.
        $totalExpense = (clone $transactionQuery)
            ->where('type', 'expense')
            ->sum('amount');

        // Menghitung saldo akhir.
        $balance = $totalIncome - $totalExpense;

        // Mengelompokkan transaksi berdasarkan kategori dan jenis.
        $categorySummaries = (clone $transactionQuery)
            ->selectRaw('category_id, type, SUM(amount) as total_amount, COUNT(*) as total_transactions')
            ->groupBy('category_id', 'type')
            ->with('category')
            ->orderBy('type')
            ->get();

        // Mengambil seluruh rincian transaksi tanpa pagination.
        $transactions = (clone $transactionQuery)
            ->orderByDesc('transaction_date')
            ->orderByDesc('id')
            ->get();

        // Membuat dokumen PDF dari tampilan Blade.
        $pdf = Pdf::loadView('reports.pdf', compact(
            'startDate',
            'endDate',
            'totalIncome',
            'totalExpense',
            'balance',
            'categorySummaries',
            'transactions'
        ));

        // Mengatur ukuran kertas dan orientasi PDF.
        $pdf->setPaper('A4', 'landscape');

        // Mengunduh file PDF dengan nama sesuai periode laporan.
        return $pdf->download(
            'laporan-keuangan-' .
            $startDate->format('Y-m-d') . '-sampai-' .
            $endDate->format('Y-m-d') . '.pdf'
        );
    }

}

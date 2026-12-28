<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Transaction;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class TransactionController extends Controller
{
    /**
     * Menampilkan daftar transaksi dengan pencarian dan filter.
     */
    public function index(Request $request)
    {
        // Memvalidasi filter tanggal agar tanggal awal tidak melebihi tanggal akhir.
        $request->validate([
            'search' => 'nullable|string|max:255',
            'type' => ['nullable', Rule::in(['income', 'expense'])],
            'category_id' => 'nullable|integer|exists:categories,id',
            'start_date' => 'nullable|date_format:Y-m-d',
            'end_date' => [
                'nullable',
                'date_format:Y-m-d',
                'after_or_equal:start_date',
            ],
        ]);

        // Mengambil transaksi beserta relasi kategori dan pengguna.
        $transactions = Transaction::with(['category', 'user'])
            ->when($request->search, function ($query, $search) {
                // Mencari berdasarkan deskripsi atau nama kategori.
                $query->where(function ($subQuery) use ($search) {
                    $subQuery->where('description', 'like', "%{$search}%")
                        ->orWhereHas('category', function ($categoryQuery) use ($search) {
                            $categoryQuery->where('name', 'like', "%{$search}%");
                        });
                });
            })
            ->when($request->type, function ($query, $type) {
                // Memfilter berdasarkan jenis transaksi.
                $query->where('type', $type);
            })
            ->when($request->category_id, function ($query, $categoryId) {
                // Memfilter berdasarkan kategori.
                $query->where('category_id', $categoryId);
            })
            ->when($request->start_date, function ($query, $date) {
                // Mengambil transaksi mulai tanggal yang dipilih.
                $query->whereDate('transaction_date', '>=', $date);
            })
            ->when($request->end_date, function ($query, $date) {
                // Mengambil transaksi sampai tanggal yang dipilih.
                $query->whereDate('transaction_date', '<=', $date);
            })
            ->orderByDesc('transaction_date')
            ->orderByDesc('id')
            ->paginate(10)
            ->withQueryString();

        // Mengambil kategori untuk pilihan filter.
        $categories = Category::orderBy('name')->get();

        return view('transactions.index', compact('transactions', 'categories'));
    }

    /**
     * Menampilkan formulir tambah transaksi.
     */
    public function create()
    {
        // Mengambil seluruh kategori untuk pilihan formulir.
        $categories = Category::orderBy('name')->get();

        return view('transactions.create', compact('categories'));
    }

    /**
     * Memvalidasi dan menyimpan transaksi baru.
     */
    public function store(Request $request)
    {
        // Memvalidasi seluruh data transaksi.
        $validated = $request->validate([
            'category_id' => 'required|integer|exists:categories,id',
            'type' => ['required', Rule::in(['income', 'expense'])],
            'amount' => 'required|numeric|min:0.01',
            'transaction_date' => 'required|date_format:Y-m-d',
            'description' => 'nullable|string|max:255',
        ]);

        // Memastikan kategori memiliki jenis yang sama dengan transaksi.
        $category = Category::findOrFail($validated['category_id']);

        if ($category->type !== $validated['type']) {
            return back()
                ->withErrors([
                    'category_id' => 'Kategori tidak sesuai dengan jenis transaksi.',
                ])
                ->withInput();
        }

        // Menentukan pengguna yang mencatat transaksi berdasarkan akun login.
        $validated['user_id'] = auth()->id();

        // Menyimpan transaksi ke database.
        Transaction::create($validated);

        return redirect()
            ->route('transactions.index')
            ->with('success', 'Transaksi berhasil ditambahkan.');
    }

    /**
     * Menampilkan formulir edit transaksi.
     */
    public function edit(Transaction $transaction)
    {
        // Mengambil kategori untuk pilihan formulir edit.
        $categories = Category::orderBy('name')->get();

        return view('transactions.edit', compact('transaction', 'categories'));
    }

    /**
     * Memvalidasi dan memperbarui transaksi.
     */
    public function update(Request $request, Transaction $transaction)
    {
        // Memvalidasi data perubahan transaksi.
        $validated = $request->validate([
            'category_id' => 'required|integer|exists:categories,id',
            'type' => ['required', Rule::in(['income', 'expense'])],
            'amount' => 'required|numeric|min:0.01',
            'transaction_date' => 'required|date_format:Y-m-d',
            'description' => 'nullable|string|max:255',
        ]);

        // Memastikan kategori sesuai dengan jenis transaksi.
        $category = Category::findOrFail($validated['category_id']);

        if ($category->type !== $validated['type']) {
            return back()
                ->withErrors([
                    'category_id' => 'Kategori tidak sesuai dengan jenis transaksi.',
                ])
                ->withInput();
        }

        // Memperbarui transaksi tanpa mengubah pengguna pencatat.
        $transaction->update($validated);

        return redirect()
            ->route('transactions.index')
            ->with('success', 'Transaksi berhasil diperbarui.');
    }

    /**
     * Menghapus transaksi yang dipilih.
     */
    public function destroy(Transaction $transaction)
    {
        // Menghapus transaksi berdasarkan ID.
        $transaction->delete();

        return redirect()
            ->route('transactions.index')
            ->with('success', 'Transaksi berhasil dihapus.');
    }
}

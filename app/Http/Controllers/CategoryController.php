<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class CategoryController extends Controller
{
    // Menampilkan daftar kategori dengan fitur pencarian dan pagination.
    public function index(Request $request)
    {
        // Mengambil kata kunci pencarian dari formulir.
        $search = $request->search;

        // Mengambil data kategori berdasarkan nama atau jenis kategori.
        $categories = Category::query()
            ->when($search, function ($query) use ($search) {
                $query->where(function ($subQuery) use ($search) {
                    $subQuery->where('name', 'like', '%' . $search . '%')
                        ->orWhere('type', 'like', '%' . $search . '%');
                });
            })
            ->orderBy('type')
            ->orderBy('name')
            ->paginate(10)
            ->withQueryString();

        // Mengirim daftar kategori ke halaman.
        return view('categories.index', compact('categories', 'search'));
    }

    // Menampilkan formulir untuk menambahkan kategori baru.
    public function create()
    {
        return view('categories.create');
    }

    // Menyimpan kategori baru ke database.
    public function store(Request $request)
    {
        // Memvalidasi data kategori sebelum disimpan.
        $validated = $request->validate([
            'type' => 'required|in:income,expense',
            'name' => [
                'required',
                'string',
                'max:100',
                Rule::unique('categories')->where(function ($query) use ($request) {
                    return $query->where('type', $request->type);
                }),
            ],
            'description' => 'nullable|string|max:255',
        ], [
            'name.required' => 'Nama kategori wajib diisi.',
            'name.unique' => 'Nama kategori dengan jenis tersebut sudah tersedia.',
            'type.required' => 'Jenis kategori wajib dipilih.',
            'type.in' => 'Jenis kategori tidak valid.',
        ]);

        // Menyimpan kategori baru menggunakan data yang sudah tervalidasi.
        Category::create($validated);

        return redirect()->route('categories.index')
            ->with('success', 'Kategori berhasil ditambahkan.');
    }

    // Menampilkan formulir untuk mengedit kategori yang dipilih.
    public function edit(Category $category)
    {
        return view('categories.edit', compact('category'));
    }

    // Memperbarui informasi kategori di database.
    public function update(Request $request, Category $category)
    {
        // Memvalidasi data kategori sebelum diperbarui.
        $validated = $request->validate([
            'type' => 'required|in:income,expense',
            'name' => [
                'required',
                'string',
                'max:100',
                Rule::unique('categories')
                    ->where(function ($query) use ($request) {
                        return $query->where('type', $request->type);
                    })
                    ->ignore($category->id),
            ],
            'description' => 'nullable|string|max:255',
        ], [
            'name.required' => 'Nama kategori wajib diisi.',
            'name.unique' => 'Nama kategori dengan jenis tersebut sudah tersedia.',
            'type.required' => 'Jenis kategori wajib dipilih.',
            'type.in' => 'Jenis kategori tidak valid.',
        ]);

        // Mencegah perubahan jenis kategori jika sudah digunakan transaksi.
        if (
            $category->type !== $validated['type'] &&
            $category->transactions()->exists()
        ) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Jenis kategori tidak dapat diubah karena sudah digunakan dalam transaksi.');
        }

        // Memperbarui data kategori berdasarkan hasil validasi.
        $category->update($validated);

        return redirect()->route('categories.index')
            ->with('success', 'Kategori berhasil diperbarui.');
    }

    // Menghapus kategori jika belum digunakan dalam transaksi.
    public function destroy(Category $category)
    {
        // Memeriksa apakah kategori masih memiliki transaksi.
        if ($category->transactions()->exists()) {
            return redirect()->route('categories.index')
                ->with('error', 'Kategori tidak dapat dihapus karena masih digunakan dalam transaksi.');
        }

        // Menghapus kategori yang tidak memiliki transaksi.
        $category->delete();

        return redirect()->route('categories.index')
            ->with('success', 'Kategori berhasil dihapus.');
    }
}

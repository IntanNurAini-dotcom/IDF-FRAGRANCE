<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class AdminProductController extends Controller
{
    /**
     * Display a listing of products with search and category filtering.
     */
    public function index(Request $request)
    {
        $query = Product::with('category')->withCount('orderItems');

        // Search by keyword
        if ($request->filled('q')) {
            $keyword = $request->input('q');
            $query->where(function ($q) use ($keyword) {
                $q->where('name', 'like', "%{$keyword}%")
                  ->orWhere('description', 'like', "%{$keyword}%")
                  ->orWhere('top_notes', 'like', "%{$keyword}%")
                  ->orWhere('middle_notes', 'like', "%{$keyword}%")
                  ->orWhere('base_notes', 'like', "%{$keyword}%");
            });
        }

        // Filter by category
        if ($request->filled('category')) {
            $query->where('category_id', $request->input('category'));
        }

        // Filter by status
        if ($request->filled('status')) {
            $status = $request->input('status');
            if ($status === 'active') {
                $query->where('is_active', true);
            } elseif ($status === 'inactive') {
                $query->where('is_active', false);
            } elseif ($status === 'featured') {
                $query->where('is_featured', true);
            }
        }

        $products = $query->latest()->paginate(10)->withQueryString();
        $categories = Category::orderBy('name')->get();

        $stats = [
            'total' => Product::count(),
            'active' => Product::where('is_active', true)->count(),
            'featured' => Product::where('is_featured', true)->count(),
            'low_stock' => Product::where('stock', '<=', 5)->count(),
        ];

        return view('admin.products.index', compact('products', 'categories', 'stats'));
    }

    /**
     * Show the form for creating a new product.
     */
    public function create()
    {
        $categories = Category::orderBy('name')->get();
        return view('admin.products.create', compact('categories'));
    }

    /**
     * Store a newly created product in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'category_id' => 'required|exists:categories,id',
            'price' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0',
            'size' => 'required|string|max:50',
            'description' => 'required|string',
            'top_notes' => 'nullable|string|max:255',
            'middle_notes' => 'nullable|string|max:255',
            'base_notes' => 'nullable|string|max:255',
            'image' => 'required|image|mimes:jpg,jpeg,png,webp|max:2048',
            'is_featured' => 'nullable|boolean',
            'is_active' => 'nullable|boolean',
        ], [
            'name.required' => 'Nama produk wewangian wajib diisi.',
            'category_id.required' => 'Kategori produk wajib dipilih.',
            'category_id.exists' => 'Kategori yang dipilih tidak valid dalam sistem.',
            'price.required' => 'Harga produk wewangian wajib diisi.',
            'price.numeric' => 'Harga produk harus berupa angka nominal yang valid.',
            'price.min' => 'Harga produk tidak boleh bernilai negatif.',
            'stock.required' => 'Jumlah stok botol produk wajib diisi.',
            'stock.integer' => 'Stok produk harus berupa bilangan bulat.',
            'stock.min' => 'Stok produk tidak boleh bernilai negatif.',
            'size.required' => 'Ukuran botol produk wajib diisi (misal: 50 ml atau 100 ml).',
            'description.required' => 'Deskripsi daya pikat dan karakter aroma produk wajib diisi.',
            'image.required' => 'Foto produk wajib diunggah.',
            'image.image' => 'Berkas yang diunggah harus berupa file gambar.',
            'image.mimes' => 'Format foto harus berupa JPG, JPEG, PNG, atau WEBP.',
            'image.max' => 'Ukuran berkas foto produk maksimal adalah 2 MB.',
        ]);

        // Generate unique slug from product name
        $baseSlug = Str::slug($validated['name']);
        $slug = $baseSlug;
        $counter = 1;
        while (Product::where('slug', $slug)->exists()) {
            $slug = $baseSlug . '-' . $counter++;
        }

        // Store image on public storage disk under products folder
        $imagePath = $request->file('image')->store('products', 'public');

        $product = Product::create([
            'category_id' => $validated['category_id'],
            'name' => $validated['name'],
            'slug' => $slug,
            'description' => $validated['description'],
            'price' => $validated['price'],
            'stock' => $validated['stock'],
            'size' => $validated['size'],
            'top_notes' => $validated['top_notes'] ?? null,
            'middle_notes' => $validated['middle_notes'] ?? null,
            'base_notes' => $validated['base_notes'] ?? null,
            'image' => $imagePath,
            'is_featured' => $request->boolean('is_featured'),
            'is_active' => $request->boolean('is_active', true),
        ]);

        return redirect()->route('admin.products.index')
            ->with('success', 'Produk wewangian "' . $product->name . '" berhasil ditambahkan ke katalog.');
    }

    /**
     * Show the form for editing the specified product.
     */
    public function edit(Product $product)
    {
        $categories = Category::orderBy('name')->get();
        return view('admin.products.edit', compact('product', 'categories'));
    }

    /**
     * Update the specified product in storage.
     */
    public function update(Request $request, Product $product)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'category_id' => 'required|exists:categories,id',
            'price' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0',
            'size' => 'required|string|max:50',
            'description' => 'required|string',
            'top_notes' => 'nullable|string|max:255',
            'middle_notes' => 'nullable|string|max:255',
            'base_notes' => 'nullable|string|max:255',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'is_featured' => 'nullable|boolean',
            'is_active' => 'nullable|boolean',
        ], [
            'name.required' => 'Nama produk wewangian wajib diisi.',
            'category_id.required' => 'Kategori produk wajib dipilih.',
            'category_id.exists' => 'Kategori yang dipilih tidak valid dalam sistem.',
            'price.required' => 'Harga produk wewangian wajib diisi.',
            'price.numeric' => 'Harga produk harus berupa angka nominal yang valid.',
            'price.min' => 'Harga produk tidak boleh bernilai negatif.',
            'stock.required' => 'Jumlah stok botol produk wajib diisi.',
            'stock.integer' => 'Stok produk harus berupa bilangan bulat.',
            'stock.min' => 'Stok produk tidak boleh bernilai negatif.',
            'size.required' => 'Ukuran botol produk wajib diisi (misal: 50 ml atau 100 ml).',
            'description.required' => 'Deskripsi daya pikat dan karakter aroma produk wajib diisi.',
            'image.image' => 'Berkas yang diunggah harus berupa file gambar.',
            'image.mimes' => 'Format foto harus berupa JPG, JPEG, PNG, atau WEBP.',
            'image.max' => 'Ukuran berkas foto produk maksimal adalah 2 MB.',
        ]);

        // Generate unique slug excluding self
        $baseSlug = Str::slug($validated['name']);
        $slug = $baseSlug;
        $counter = 1;
        while (Product::where('slug', $slug)->where('id', '!=', $product->id)->exists()) {
            $slug = $baseSlug . '-' . $counter++;
        }

        // Image replacement handling
        $imagePath = $product->image;
        if ($request->hasFile('image')) {
            // Delete old physical image from public storage disk if exists
            if ($product->image && !str_starts_with($product->image, 'http')) {
                Storage::disk('public')->delete($product->image);
            }
            $imagePath = $request->file('image')->store('products', 'public');
        }

        $product->update([
            'category_id' => $validated['category_id'],
            'name' => $validated['name'],
            'slug' => $slug,
            'description' => $validated['description'],
            'price' => $validated['price'],
            'stock' => $validated['stock'],
            'size' => $validated['size'],
            'top_notes' => $validated['top_notes'] ?? null,
            'middle_notes' => $validated['middle_notes'] ?? null,
            'base_notes' => $validated['base_notes'] ?? null,
            'image' => $imagePath,
            'is_featured' => $request->boolean('is_featured'),
            'is_active' => $request->boolean('is_active'),
        ]);

        return redirect()->route('admin.products.index')
            ->with('success', 'Data produk wewangian "' . $product->name . '" berhasil diperbarui.');
    }

    /**
     * Remove the specified product from storage.
     * If the product has been ordered (present in order_items), do not delete;
     * deactivate it instead (is_active = false) with an explanation notice.
     */
    public function destroy(Product $product)
    {
        // Check if product exists in order_items
        if ($product->orderItems()->exists()) {
            $product->update(['is_active' => false]);

            return redirect()->route('admin.products.index')
                ->with('info', 'Produk "' . $product->name . '" tidak dapat dihapus permanen karena terdapat dalam riwayat transaksi pesanan pelanggan. Status produk telah dinonaktifkan (Non-Aktif).');
        }

        // Safe to permanently delete since never ordered
        if ($product->image && !str_starts_with($product->image, 'http')) {
            Storage::disk('public')->delete($product->image);
        }

        $productName = $product->name;
        $product->delete();

        return redirect()->route('admin.products.index')
            ->with('success', 'Produk "' . $productName . '" dan berkas fotonya berhasil dihapus secara permanen.');
    }
}

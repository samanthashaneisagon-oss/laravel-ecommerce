<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ProductController extends Controller
{
    // Display all products (kusa nang maglo-load ng images mula sa public/file/image kung empty pa)
    public function index(Request $request)
    {
        if (Product::count() === 0) {
            $this->autoLoadFolderImages();
        }

        $products = Product::with('category')
            ->when($request->filled('search'), function ($query) use ($request) {
                $search = $request->search;

                $query->where(function ($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
                      ->orWhere('description', 'like', "%{$search}%");
                });
            })
            ->when($request->filled('category'), function ($query) use ($request) {
                $query->where('category_id', $request->category);
            })
            ->latest()
            ->paginate(12)
            ->withQueryString();

        $categories = Category::orderBy('name')->get();

        return view('products.index', compact('products', 'categories'));
    }

    // Show the create product form
    public function create()
    {
        $categories = Category::orderBy('name')->get();

        return view('products.create', compact('categories'));
    }

    // Save a new product
    public function store(Request $request)
    {
        $validated = $request->validate([
            'category_id' => ['required', 'exists:categories,id'],
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'price' => ['required', 'numeric', 'min:0'],
            'stock' => ['required', 'integer', 'min:0'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
        ]);

        $validated['slug'] = $this->makeUniqueSlug($validated['name']);

        if ($request->hasFile('image')) {
            $validated['image'] = $request->file('image')
                ->store('products', 'public');
        }

        $validated['is_active'] = true;

        Product::create($validated);

        return redirect()
            ->route('products.index')
            ->with('success', 'Product added successfully!');
    }

    // Display one product
    public function show(Product $product)
    {
        $product->load('category');

        return view('products.show', compact('product'));
    }

    // Show the edit product form
    public function edit(Product $product)
    {
        $categories = Category::orderBy('name')->get();

        return view('products.edit', compact('product', 'categories'));
    }

    // Update an existing product
    public function update(Request $request, Product $product)
    {
        $validated = $request->validate([
            'category_id' => ['required', 'exists:categories,id'],
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'price' => ['required', 'numeric', 'min:0'],
            'stock' => ['required', 'integer', 'min:0'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
        ]);

        $validated['slug'] = Str::slug($validated['name']);

        if (Product::where('slug', $validated['slug'])
            ->where('id', '!=', $product->id)
            ->exists()) {
            $validated['slug'] .= '-' . time();
        }

        if ($request->hasFile('image')) {
            if ($product->image) {
                Storage::disk('public')->delete($product->image);
            }

            $validated['image'] = $request->file('image')
                ->store('products', 'public');
        }

        $product->update($validated);

        return redirect()
            ->route('products.index')
            ->with('success', 'Product updated successfully!');
    }

    // Delete a product and its image
    public function destroy(Product $product)
    {
        if ($product->image) {
            Storage::disk('public')->delete($product->image);
        }

        $product->delete();

        return redirect()
            ->route('products.index')
            ->with('success', 'Product deleted successfully!');
    }

    // Kusang maglo-load ng lahat ng images mula sa public/file/image
    private function autoLoadFolderImages(): void
    {
        $sourceFolder = public_path('file/image');

        if (!File::exists($sourceFolder)) {
            return;
        }

        $defaultCategory = Category::first() ?? Category::create([
            'name' => 'Musical Instruments',
            'slug' => 'musical-instruments',
        ]);

        foreach (File::files($sourceFolder) as $index => $file) {
            $ext = strtolower($file->getExtension());
            if (!in_array($ext, ['jpg', 'jpeg', 'png', 'webp'])) {
                continue;
            }

            $rawName = pathinfo($file->getFilename(), PATHINFO_FILENAME);
            $cleanName = preg_replace('/^\d+/', '', $rawName);
            $cleanName = preg_replace('/_\d+$/', '', $cleanName);
            $cleanName = trim(str_replace(['-', '_'], ' ', $cleanName)) ?: 'Instrument ' . ($index + 1);

            $newFilename = 'products/' . Str::random(20) . '.' . $ext;
            Storage::disk('public')->put($newFilename, File::get($file->getPathname()));

            Product::create([
                'category_id' => $defaultCategory->id,
                'name'        => $cleanName,
                'slug'        => $this->makeUniqueSlug($cleanName),
                'description' => 'High-quality ' . $cleanName . ' available at SoundSpace.',
                'price'       => rand(15, 180) * 100,
                'stock'       => rand(5, 25),
                'image'       => $newFilename,
                'is_active'   => true,
            ]);
        }
    }

    // Generate a unique slug
    private function makeUniqueSlug(string $name): string
    {
        $slug = Str::slug($name);
        $originalSlug = $slug;
        $counter = 1;

        while (Product::where('slug', $slug)->exists()) {
            $slug = $originalSlug . '-' . $counter;
            $counter++;
        }

        return $slug;
    }
}
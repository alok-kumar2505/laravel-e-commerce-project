<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Models\Category;
use App\Models\Product;
use Cloudinary\Cloudinary;
use Illuminate\Support\Str;

class ProductController extends Controller
{
    public function index()
    {
        $products = Product::with('category')->latest()->get();
        return view('admin.products.index', compact('products'));
    }

    public function create()
    {
        $categories = Category::all();
        return view('admin.products.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => [
                'required', 'string', 'max:255',
                function ($attribute, $value, $fail) {
                    if (Product::where('slug', Str::slug($value))->exists()) {
                        $fail('A product with this name (or similar) already exists.');
                    }
                },
            ],
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'category_id' => 'required|exists:categories,id',
            'image' => 'nullable|image|max:2048',
        ]);

        $imageUrl = null;
        $publicId = null;

        if ($request->hasFile('image')) {
            $cloudinaryUrl = env('CLOUDINARY_URL');
            if (!$cloudinaryUrl) {
                return back()->withInput()->withErrors(['image' => 'Cloudinary URL is not configured in the .env file. Please add it to upload images.']);
            }
            
            try {
                $cloudinary = new Cloudinary($cloudinaryUrl);
                $response = $cloudinary->uploadApi()->upload($request->file('image')->getRealPath(), [
                    'folder' => 'ecommerce_products',
                ]);
                $imageUrl = $response['secure_url'];
                $publicId = $response['public_id'];
            } catch (\Exception $e) {
                return back()->withInput()->withErrors(['image' => 'Image upload failed: ' . $e->getMessage()]);
            }
        }

        Product::create([
            'name' => $request->name,
            'slug' => Str::slug($request->name),
            'description' => $request->description,
            'price' => $request->price,
            'category_id' => $request->category_id,
            'image_url' => $imageUrl,
            'cloudinary_public_id' => $publicId,
        ]);

        return redirect()->route('admin.products.index')->with('success', 'Product created successfully.');
    }

    public function edit(Product $product)
    {
        $categories = Category::all();
        return view('admin.products.edit', compact('product', 'categories'));
    }

    public function update(Request $request, Product $product)
    {
        $request->validate([
            'name' => [
                'required', 'string', 'max:255',
                function ($attribute, $value, $fail) use ($product) {
                    if (Product::where('slug', Str::slug($value))->where('id', '!=', $product->id)->exists()) {
                        $fail('A product with this name (or similar) already exists.');
                    }
                },
            ],
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'category_id' => 'required|exists:categories,id',
            'image' => 'nullable|image|max:2048',
        ]);

        $imageUrl = $product->image_url;
        $publicId = $product->cloudinary_public_id;

        if ($request->hasFile('image')) {
            $cloudinaryUrl = env('CLOUDINARY_URL');
            if (!$cloudinaryUrl) {
                return back()->withInput()->withErrors(['image' => 'Cloudinary URL is not configured in the .env file. Please add it to upload images.']);
            }
            
            try {
                $cloudinary = new Cloudinary($cloudinaryUrl);
                
                // Delete old image if it exists
                if ($publicId) {
                    try {
                        $cloudinary->uploadApi()->destroy($publicId);
                    } catch (\Exception $e) {}
                }

                $response = $cloudinary->uploadApi()->upload($request->file('image')->getRealPath(), [
                    'folder' => 'ecommerce_products',
                ]);
                $imageUrl = $response['secure_url'];
                $publicId = $response['public_id'];
            } catch (\Exception $e) {
                return back()->withInput()->withErrors(['image' => 'Image upload failed: ' . $e->getMessage()]);
            }
        }

        $product->update([
            'name' => $request->name,
            'slug' => Str::slug($request->name),
            'description' => $request->description,
            'price' => $request->price,
            'category_id' => $request->category_id,
            'image_url' => $imageUrl,
            'cloudinary_public_id' => $publicId,
        ]);

        return redirect()->route('admin.products.index')->with('success', 'Product updated successfully.');
    }

    public function destroy(Product $product)
    {
        if ($product->cloudinary_public_id) {
            $cloudinaryUrl = env('CLOUDINARY_URL');
            if ($cloudinaryUrl) {
                try {
                    $cloudinary = new Cloudinary($cloudinaryUrl);
                    $cloudinary->uploadApi()->destroy($product->cloudinary_public_id);
                } catch (\Exception $e) {}
            }
        }

        $product->delete();
        return redirect()->route('admin.products.index')->with('success', 'Product deleted successfully.');
    }
}

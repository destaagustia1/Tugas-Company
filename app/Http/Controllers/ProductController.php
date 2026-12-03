<?php
namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Barryvdh\DomPDF\Facade\Pdf;

class ProductController extends Controller
{
    public function index(){
        return view('products.index', ['products' => Product::all()]);
    }

    public function show(Product $product){
        return view('products.show', compact('product'));
    }

    public function create(){
        return view('products.create');
    }

    public function store(Request $request){
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'status' => 'required|string',
            'teknologi' => 'nullable|string|max:255',
            'material' => 'nullable|string|max:255',
            'color' => 'nullable|string|max:255',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        if ($request->hasFile('image')) {
            $filename = time() . '_' . Str::slug($request->title) . '.jpg';
            $request->file('image')->move(public_path('images'), $filename);
            $validated['image'] = pathinfo($filename, PATHINFO_FILENAME);
        } else {
            $validated['image'] = '-';
        }

        if (empty($validated['teknologi'])) $validated['teknologi'] = 'Sablon';
        if (empty($validated['material'])) $validated['material'] = 'Cotton';
        if (empty($validated['color'])) $validated['color'] = 'Hitam';

        Product::create($validated);
        return redirect()->route('products.index')->with('success', 'Product berhasil ditambah!');
    }

    public function edit(Product $product){
        return view('products.edit', compact('product'));
    }

    public function update(Request $request, Product $product){
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'status' => 'required|string',
            'teknologi' => 'nullable|string|max:255',
            'material' => 'nullable|string|max:255',
            'color' => 'nullable|string|max:255',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        if ($request->hasFile('image')) {
            if ($product->image && $product->image !== '-' && file_exists(public_path('images/'.$product->image.'.jpg'))) {
                unlink(public_path('images/'.$product->image.'.jpg'));
            }
            $filename = time() . '_' . Str::slug($request->title) . '.jpg';
            $request->file('image')->move(public_path('images'), $filename);
            $validated['image'] = pathinfo($filename, PATHINFO_FILENAME);
        } else {
            unset($validated['image']);
        }

        if (empty($validated['teknologi'])) $validated['teknologi'] = 'Sablon';
        if (empty($validated['material'])) $validated['material'] = 'Cotton';
        if (empty($validated['color'])) $validated['color'] = 'Hitam';

        $product->update($validated);
        return redirect()->route('products.index')->with('success', 'Product berhasil diupdate!');
    }

    public function destroy(Product $product){
        if ($product->image && $product->image !== '-' && file_exists(public_path('images/'.$product->image.'.jpg'))) {
            unlink(public_path('images/'.$product->image.'.jpg'));
        }
        $product->delete();
        return redirect()->route('products.index')->with('success', 'Product berhasil dihapus!');
    }

    public function pdf()
    {
        $products = Product::latest()->get();
        $pdf = Pdf::loadView('products.pdf', compact('products'));
        return $pdf->download('laporan-product-pt-xin-liang.pdf');
    }
}
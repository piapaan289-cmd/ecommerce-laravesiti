<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Distributor;
use Illuminate\Support\Facades\Validator;
use RealRashid\SweetAlert\Facades\Alert;
use Illuminate\Support\Facades\File;

class ProductController extends Controller
{
    /**
     * Menampilkan daftar produk
     */
    public function index()
    {
        $products = Product::with('distributor')->get();
        return view('pages.admin.product.index', compact('products'));
    }

    /**
     * Menampilkan halaman form tambah produk
     */
    public function create()
    {
        $distributors = Distributor::all();  // ← Pakai 's'
        return view('pages.admin.product.create', compact('distributors'));
    }

    /**
     * Menyimpan data produk baru ke database
     */
    public function store(Request $request)
    {
        $request->validate([
            'id_distributor' => 'required|exists:distributors,id',
            'name' => 'required|string|max:255',
            'price' => 'required|numeric|min:0',
            'category' => 'required|string|max:255',
            'description' => 'required|string',
            'image' => 'required|image|mimes:png,jpeg,jpg|max:2048',
        ]);

        // Upload gambar
        $imageName = null;
        if ($request->hasFile('image')) {
            $image = $request->file('image');
            $imageName = time() . '.' . $image->getClientOriginalExtension();
            $image->move(public_path('images'), $imageName);
        }

        // Simpan ke database
        Product::create([
            'id_distributor' => $request->id_distributor,
            'name' => $request->name,
            'price' => $request->price,
            'category' => $request->category,
            'description' => $request->description,
            'image' => $imageName,
        ]);

        Alert::success('Berhasil!', 'Produk berhasil ditambahkan!');
        return redirect()->route('admin.product');
    }

    /**
     * Menampilkan detail produk
     */
    public function detail($id)
    {
        $data = Product::with('distributor')->findOrFail($id);
        return view('pages.admin.product.detail', compact('data'));
    }

    /**
     * Menampilkan halaman form edit produk
     */
    public function edit($id)
    {
        $product = Product::findOrFail($id);
        $distributors = Distributor::all();  // ← Pakai 's'
        return view('pages.admin.product.edit', compact('product', 'distributors'));
    }

    /**
     * Mengupdate data produk
     */
    public function update(Request $request, $id)
    {
        $validator = Validator::make($request->all(), [
            'id_distributor' => 'required|exists:distributors,id',
            'name' => 'required|string|max:255',
            'price' => 'required|numeric|min:0',
            'category' => 'required|string|max:255',
            'description' => 'required|string',
            'image' => 'nullable|image|mimes:png,jpeg,jpg|max:2048',
        ]);

        if ($validator->fails()) {
            Alert::error('Gagal!', 'Pastikan semua terisi dengan benar!');
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        $product = Product::findOrFail($id);

        if ($request->hasFile('image')) {
            $oldPath = public_path('images/' . $product->image);
            if (File::exists($oldPath)) {
                File::delete($oldPath);
            }

            $image = $request->file('image');
            $imageName = time() . '.' . $image->getClientOriginalExtension();
            $image->move(public_path('images'), $imageName);
        } else {
            $imageName = $product->image;
        }

        $product->update([
            'id_distributor' => $request->id_distributor,
            'name' => $request->name,
            'price' => $request->price,
            'category' => $request->category,
            'description' => $request->description,
            'image' => $imageName,
        ]);

        Alert::success('Berhasil!', 'Produk berhasil diperbarui!');
        return redirect()->route('admin.product');
    }

    /**
     * Menghapus data produk
     */
    public function delete($id)
    {
        $product = Product::findOrFail($id);

        $oldPath = public_path('images/' . $product->image);
        if (File::exists($oldPath)) {
            File::delete($oldPath);
        }

        $product->delete();

        Alert::success('Berhasil!', 'Produk berhasil dihapus!');
        return redirect()->back();
    }
}
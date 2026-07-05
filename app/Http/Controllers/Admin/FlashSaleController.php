<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\FlashSale;
use Illuminate\Http\Request;
use RealRashid\SweetAlert\Facades\Alert;
use Illuminate\Support\Facades\Validator;

class FlashSaleController extends Controller
{
    /**
     * Menampilkan daftar semua flash sale
     */
    public function index()
    {
        $flashSales = FlashSale::with('product')->orderBy('created_at', 'desc')->get();
        return view('pages.admin.flashsale.index', compact('flashSales'));
    }

    /**
     * Menampilkan halaman form tambah flash sale
     */
    public function create()
    {
        $products = Product::all();
        return view('pages.admin.flashsale.create', compact('products'));
    }

    /**
     * Menyimpan data flash sale baru ke database
     */
    public function store(Request $request)
    {
        // Validasi input
        $validator = Validator::make($request->all(), [
            'product_id' => 'required|exists:products,id',
            'discount_price' => 'required|numeric|min:0',
            'discount_percentage' => 'required|numeric|min:0|max:100',
            'start_time' => 'required|date|after:now',
            'end_time' => 'required|date|after:start_time',
        ]);

        if ($validator->fails()) {
            Alert::error('Error', 'Pastikan semua data terisi dengan benar!');
            return redirect()->back()->withErrors($validator)->withInput();
        }

        // Cek apakah produk sudah memiliki flash sale aktif
        $existing = FlashSale::where('product_id', $request->product_id)
                             ->where('is_active', true)
                             ->first();

        if ($existing) {
            Alert::error('Error', 'Produk ini sudah memiliki flash sale aktif!');
            return redirect()->back();
        }

        // Cek apakah produk sudah memiliki flash sale yang akan datang
        $upcoming = FlashSale::where('product_id', $request->product_id)
                             ->where('is_active', true)
                             ->where('start_time', '>', now())
                             ->first();

        if ($upcoming) {
            Alert::error('Error', 'Produk ini sudah memiliki flash sale yang akan datang!');
            return redirect()->back();
        }

        // Simpan data flash sale
        FlashSale::create([
            'product_id' => $request->product_id,
            'discount_price' => $request->discount_price,
            'discount_percentage' => $request->discount_percentage,
            'start_time' => $request->start_time,
            'end_time' => $request->end_time,
            'is_active' => true
        ]);

        Alert::success('Berhasil!', 'Flash sale berhasil ditambahkan!');
        return redirect()->route('admin.flashsale');
    }

    /**
     * Menampilkan halaman form edit flash sale
     */
    public function edit($id)
    {
        $flashSale = FlashSale::findOrFail($id);
        $products = Product::all();
        return view('pages.admin.flashsale.edit', compact('flashSale', 'products'));
    }

    /**
     * Mengupdate data flash sale di database
     */
    public function update(Request $request, $id)
    {
        $flashSale = FlashSale::findOrFail($id);

        // Validasi input
        $validator = Validator::make($request->all(), [
            'product_id' => 'required|exists:products,id',
            'discount_price' => 'required|numeric|min:0',
            'discount_percentage' => 'required|numeric|min:0|max:100',
            'start_time' => 'required|date',
            'end_time' => 'required|date|after:start_time',
        ]);

        if ($validator->fails()) {
            Alert::error('Error', 'Pastikan semua data terisi dengan benar!');
            return redirect()->back()->withErrors($validator)->withInput();
        }

        // Update data flash sale
        $flashSale->update([
            'product_id' => $request->product_id,
            'discount_price' => $request->discount_price,
            'discount_percentage' => $request->discount_percentage,
            'start_time' => $request->start_time,
            'end_time' => $request->end_time,
        ]);

        Alert::success('Berhasil!', 'Flash sale berhasil diupdate!');
        return redirect()->route('admin.flashsale');
    }

    /**
     * Menghapus data flash sale dari database
     */
    public function delete($id)
    {
        $flashSale = FlashSale::findOrFail($id);
        $flashSale->delete();

        Alert::success('Berhasil!', 'Flash sale berhasil dihapus!');
        return redirect()->route('admin.flashsale');
    }

    /**
     * Mengaktifkan atau menonaktifkan flash sale
     */
    public function toggle($id)
    {
        $flashSale = FlashSale::findOrFail($id);
        $flashSale->is_active = !$flashSale->is_active;
        $flashSale->save();

        $status = $flashSale->is_active ? 'diaktifkan' : 'dinonaktifkan';
        Alert::success('Berhasil!', "Flash sale berhasil {$status}!");
        return redirect()->route('admin.flashsale');
    }
}
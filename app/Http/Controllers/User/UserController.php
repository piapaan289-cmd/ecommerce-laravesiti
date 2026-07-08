<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\User;
use App\Models\FlashSale;
use RealRashid\SweetAlert\Facades\Alert;
use App\Models\History; // Tambahkan ini
use Illuminate\Support\Facades\DB; // ← TAMBAHKAN INI

class UserController extends Controller
{
    public function history($id)
    {
        $data = DB::table('histories')
            ->join('products', 'histories.id_product', '=', 'products.id')
            ->select('histories.*', 'products.name', 'products.image')
            ->where('histories.id_user', '=', $id)
            ->get();

        return view('pages.user.history', compact('data'));
    }
    public function index()
    {
        $products = Product::all();
        return view('pages.user.index', compact('products'));
    }

    public function detail_product($id)
    {
        $product = Product::findOrFail($id);
        return view('pages.user.detail', compact('product'));
    }

    public function purchase($productId, $userId)
{
    try {
        $user = User::find($userId);
        $product = Product::find($productId);

        if (!$user || !$product) {
            Alert::error('Error!', 'Data tidak ditemukan!');
            return redirect()->back();
        }

        if ($user->point < $product->price) {
            Alert::error('Gagal!', 'Point anda tidak cukup!');
            return redirect()->back();
        }

        // Kurangi point user
        $user->point -= $product->price;
        $user->save();

        // === INI YANG PALING PENTING ===
        // Simpan history
        $history = History::create([
            'id_user' => $userId,
            'id_product' => $productId,
            'total_harga' => $product->price,
        ]);

        // DEBUG: Cek apakah history tersimpan
        // dd($history);

        Alert::success('Berhasil!', 'Produk berhasil dibeli!');
        return redirect()->back();

    } catch (\Exception $e) {
        Alert::error('Gagal!', 'Error: ' . $e->getMessage());
        return redirect()->back();
    }
}

    // Method untuk menampilkan flash sale di halaman user
    public function flashSale()
    {
        // Ambil data flash sale yang aktif
        $flashSales = FlashSale::with('product')
            ->active()
            ->orderBy('created_at', 'desc')
            ->get();

        return view('pages.user.flashsale', compact('flashSales'));
    }
    public function detail_history($id)
    {
        $data = DB::table('histories')
            ->join('products', 'histories.id_product', '=', 'products.id')
            ->select('histories.*', 'products.name', 'products.image', 'products.price', 'products.category', 'products.description')
            ->where('histories.id', '=', $id)
            ->first();

        return view('pages.user.detail-history', compact('data'));
    }
}
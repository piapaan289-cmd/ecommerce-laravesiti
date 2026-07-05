<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\User;
use App\Models\FlashSale;
use RealRashid\SweetAlert\Facades\Alert;

class UserController extends Controller
{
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
        // Cari user dan product
        $user = User::find($userId);
        $product = Product::find($productId);

        // Cek apakah user dan product ditemukan
        if (!$user || !$product) {
            Alert::error('Error!', 'Data tidak ditemukan!');
            return redirect()->back();
        }

        // Cek apakah point cukup
        if ($user->point < $product->price) {
            Alert::error('Gagal!', 'Point anda tidak cukup!');
            return redirect()->back();
        }

        // Kurangi point user
        $user->point -= $product->price;
        $user->save();

        Alert::success('Berhasil!', 'Produk berhasil dibeli!');
        return redirect()->back();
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
}
<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Product;
use App\Models\Distributor;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function dashboard()
    {
        $totalUsers = User::count();
        $totalProducts = Product::count();
        $distributors = Distributor::all();

        return view('pages.admin.dashboard', compact('totalUsers', 'totalProducts', 'distributors'));
    }
}
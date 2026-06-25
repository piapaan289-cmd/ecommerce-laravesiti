<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Product;

class UsertController extends Controller
{
    public  function index ()
    {
        $products = Product::all();

        return view ('pages.user.index', compact ('products'));
    }
}

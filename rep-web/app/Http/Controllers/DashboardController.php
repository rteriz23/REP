<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Transaction;
use App\Models\User;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $totalProducts = Product::count();
        $totalStock = Product::sum('stock');
        $lowStockCount = Product::where('stock', '<=', 5)->count();
        
        $recentTransactions = Transaction::with(['user', 'product'])->latest()->take(5)->get();
        $totalUsers = User::count();

        return view('dashboard', compact(
            'totalProducts', 
            'totalStock', 
            'lowStockCount', 
            'recentTransactions',
            'totalUsers'
        ));
    }
}

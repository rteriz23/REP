<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TransactionController extends Controller
{
    public function index()
    {
        $transactions = Transaction::with(['user', 'product'])->latest()->paginate(15);
        return view('transactions.index', compact('transactions'));
    }

    public function create()
    {
        $products = Product::all();
        return view('transactions.create', compact('products'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'product_id' => 'required|exists:products,id',
            'type' => 'required|in:incoming,outgoing',
            'quantity' => 'required|integer|min:1',
            'notes' => 'nullable|string'
        ]);

        $product = Product::findOrFail($validated['product_id']);
        
        // Finalize transaction cost based on real-time price
        $validated['total_price'] = $product->price * $validated['quantity'];
        $validated['user_id'] = Auth::id();

        // Prevent Negative Stock on Outgoing
        if ($validated['type'] === 'outgoing' && $product->stock < $validated['quantity']) {
            return back()->withErrors(['quantity' => 'Insufficient stock for this dispatch.'])->withInput();
        }

        // Apply Stock Changes
        if ($validated['type'] === 'incoming') {
            $product->increment('stock', $validated['quantity']);
        } else {
            $product->decrement('stock', $validated['quantity']);
        }

        Transaction::create($validated);

        return redirect()->route('transactions.index')->with('success', 'Transaction successfully logged and inventory updated.');
    }
}

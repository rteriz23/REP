<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class InventoryController extends Controller
{
    public function index()
    {
        // For now, grabbing from raw DB to avoid model missing issues
        $products = DB::table('products')->get();
        return response()->json($products);
    }

    public function show($id)
    {
        $product = DB::table('products')->where('id', $id)->first();
        if (!$product) {
            return response()->json(['message' => 'Not Found'], 404);
        }
        return response()->json($product);
    }
}

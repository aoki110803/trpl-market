<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class ProductController extends Controller
{
    public function index()
    {
        $data = Product::orderBy('name', 'asc')->get();
        return response()->json([
            'status'  => true,
            'message' => 'data ditemukan',
            'data'    => $data,
        ]);
    }

    public function store(Request $request)
    {
        $rules = [
            'name'        => 'required|string|max:255',
            'price'       => 'required|numeric',
            'description' => 'required|string',
        ];

        $validator = Validator::make($request->all(), $rules);

        if ($validator->fails()) {
            return response()->json([
                'status'  => false,
                'message' => 'gagal input data',
                'data'    => $validator->errors(),
            ], 401);
        }

        Product::create([
            'name'        => $request->name,
            'price'       => $request->price,
            'description' => $request->description,
            'stock'       => $request->stock ?? 0,
        ]);

        return response()->json([
            'status'  => true,
            'message' => 'berhasil input data',
        ]);
    }
}
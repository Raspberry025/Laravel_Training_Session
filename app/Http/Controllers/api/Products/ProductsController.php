<?php

namespace App\Http\Controllers\api\Products;
use App\Http\Resources\ProductCollection;
use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\Request;


class ProductsController extends Controller
{
    public function index(Request $request){
        $query = Product::query();

        // Sort by field
        $sortBy = $request->input("sort_by", "created_at");
        $sortOrder = $request->input("sort_order", "desc");
        $query->orderBy($sortBy, $sortOrder);

        // Pagination
        $perPage = $request->input("per_page", 10);
        $products = $query->paginate($perPage);
        return response()->json([
            'success' => true,
            'message' => 'Products retrieved successfully',
            'data' => new ProductCollection($products)
        ]);
    }
}

<?php
namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Product;
use Storage;

class ProductController extends Controller
{
   
    public function index()
    {
        $product = Product::latest()->get;
        $res     = [
            'success' => true,
            'data'    => $product,
            'message' => 'List Product',

        ];

        return response()->json($res, 200);
    }

    public function store(Request $request)
    {
        $request->validate([
            'name'        => 'required',
            'description' => 'required',
            'price'       => 'required|numeric',
            'image'       => 'required|image|mimes:jpg,png,jpeg|max:2048',
        ]);

        $product              = new Product;
        $product->name        = $request->name;
        $product->description = $request->description;
        $product->price       = $request->price;

        if ($request->hasFile('image')) {
            $path           = $request->file('image')->store('products', 'public');
            $product->image = $path;
        }
        $product->save();

        $res = [
            'success' => true,
            'data'    => $product,
            'message' => 'Store Product',
        ];

        return response()->json($res, 201);

    }
   
    public function show(string $id)
    {
        $product = Product::find($id);
        if (! $product) {
            return response()->json([
                'message' => 'Data Not Found',

            ], 404);
        }
    }

    public function update(Request $request, string $id)
    {
        $request->validate([
            'name'        => 'required',
            'description' => 'required',
            'price'       => 'required|numeric',
            'image'       => 'nullable|image|mimes:jpg,png,jpeg|max:2048',
        ]);

        $product              = Product::find($id);
        $product->name        = $request->name;
        $product->description = $request->description;
        $product->price       = $request->price;

        if ($request->hasFile('image')) {
            if ($product->image && Storage::disk('public')->exists($product->image)) {

                Storage::disk('public')->delete($product->image);
                $path           = $request->file('image')->store('products', 'public');
                $product->image = $path;
            }

        }
        $product->save();

        $res = [
            'success' => true,
            'data'    => $product,
            'message' => 'Store Product',
        ];

        return response()->json($res, 201);

    }

    public function destroy(string $id)
    {
        $product = Product::find($id);
        if (! $product) {
            return response()->json(['message' => 'Data Not Found'], 404);
        }

        if ($product->image && Storage::disk('public')->exists($product->image)) {
            Storage::disk('public')->delete($product->image);
        }

        $product->delete();
        return response()->json([
            'success' => true,
            'message' => 'Data Deleted',
        ], 200);
    }

}



















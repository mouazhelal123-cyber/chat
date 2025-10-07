<?php

namespace App\Http\Controllers;

use App\Http\Resources\ProductResource;
use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    function create(Request $request){
        $data = $request->validate([
            'brand_id' => 'required|exists:brands,id',
            'category_id' => 'required|exists:categories,id',
            'name' => 'required|string',
            'description' => 'required|string',
            'price' => 'required|numeric',
            'discount_type' => 'in:percentage,assign,constant',
            'discount_value' => 'numeric',

        ]);

        $object = Product::create($data);

        return response()->json([
            'status' => true,
            'message' => 'OK',
            'data' => $object
        ]);
    }

    function read(){
        $data = Product::with('brand','category')->get();
        $newData = ProductResource::collection($data); //if array of objects
        //$newData = new ProductResource($object); if one object
        return response()->json([
            'status' => true,
            'message' => 'OK',
            'data' => $newData
        ]);
    }

    function update(Request $request,$id){
        $data = $request->validate([
            'brand_id' => 'required|exists:brands,id',
            'category_id' => 'required|exists:categories,id',
            'name' => 'required|string',
            'description' => 'required|string',
            'price' => 'required|numeric',
            'discount_type' => 'in:percentage,assign,constant',
            'discount_value' => 'numeric',

        ]);

        $object = Product::find($id);
        $object->update($data);

        return response()->json([
            'status' => true,
            'message' => 'OK',
            'data' => $object
        ]);

    }

    function delete(Request $request,$id){
        $object = Product::find($id);
        $object->delete();

        return response()->json([
            'status' => true,
            'message' => 'OK'
        ]);
    }

    function newFunction(){
    }
    
}

<?php

namespace App\Http\Controllers;

use App\Models\Brand;
use Illuminate\Http\Request;

class BrandController extends Controller
{
    function create(Request $request){
        $data = $request->validate([
            'name' => 'required|string'
        ]);

        $object = Brand::create($data);

        return response()->json([
            'status' => true,
            'message' => 'OK',
            'data' => $object
        ]);
    }

    function read(){
        $data = Brand::get();
        return response()->json([
            'status' => true,
            'message' => 'OK',
            'data' => $data
        ]);
    }

    function update(Request $request,$id){
        $data = $request->validate([
            'name' => 'required|string'
        ]);

        $object = Brand::find($id);
        $object->update($data);

        return response()->json([
            'status' => true,
            'message' => 'OK',
            'data' => $object
        ]);

    }

    function delete(Request $request,$id){
        $object = Brand::find($id);
        $object->delete();

        return response()->json([
            'status' => true,
            'message' => 'OK'
        ]);
    }


}

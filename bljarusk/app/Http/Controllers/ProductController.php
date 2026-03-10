<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class ProductController extends Controller
{
     public function index(Request $request){
        $producs = Product::all();

        return response([
        'status' => 200,
        'product'=> $producs,
        ]);
    }
    public function store(Request $request){
         $val = Validator::make($request->all(),[
            'name' => "required|unique:product,name",
            'category_id'=>"required|exists:categories,id",
        ]);
        if(!$val){
            return response()->json([
                'status' => "failed",
                'errors' => $val->errors(), 
            ]);
        }
        $produc = Product::create([
            'name'=>$request->name,
            'category_id' => $request->category_id,
        ]);

        return response()->json([
            'status'=>"succes",
            'product'=>$produc,
        ]);
    }

    public function update(Request $request, $id){
        $produc = Product::where("id",$id)->first();

        if(!$produc){
            return response()->json([
                'status' => "failed",
                'message' => "fail update"
            ]);
        }

        $val = Validator::make($request->all(),[
            "name"=>"required",
            "category_id"=>"required"
        ]);

            if($val->fails()){
            return response()->json([
            "status"=>"failed",
            "errors"=>$val->errors()
            ]);
        }

        $produc= Product::update([
        'name'=>$request->name,
        'category_id' => $request->category_id,        
        ]);
        return response()->json([
            'status' => "succes",
            'product' => $produc
        ]);
    }

    public function destroy($id){
        $produc = Product::Where("id",$id)->first();

        if(!$produc){
            return response()->json([
              'status' => "failed",
              'message' => "category not found",
            ]);
         }
        $produc->delete();

        return response()->json([
            'status' => "succes",
            'message' => "data has been successfully deleted"
        ]);
    }
}

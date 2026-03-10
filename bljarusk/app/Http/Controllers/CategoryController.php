<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Support\Facades\Validator;
use Illuminate\Http\Request;

class CategoryController extends Controller
{ 
    public function index(Request $request){
        $cates = Category::all();

        return response([
        'status' => 200,
        'cate'=> $cates,
        ]);
    }
    public function store(Request $request){
        $val = Validator::make($request->all(),[
            'name' => "required",
        ]);

        if($val->fails()){
            return response([
                'status' => "failed",
                'errors' => $val->errors(),
            ]);
        }
        $cate = Category::create([
            'name'=> $request->name,
        ]);
        return response()->json([
            'status' => "succes",
            'data' => $cate,
        ]);
    }
    public function update(Request $request , $id ){
        $cate = Category::Where("id" ,$id)->first();

        if(!$cate){
            return response()->json([
                'status' => "failed",
                'message' => "fail update"
            ]);
        }

         $val = Validator::make($request->all(),[
            "name"=>"required"
        ]);
       
        if($val->fails()){
            return response()->json([
                'status' => "failed",
                'errors' => $val->errors(),
            ]);
        }

        $cate = Category::update([
            'name'=> $request->name,
        ]);
        return response()->json([
            'status' => "succes",
            'data' => $cate,
        ]);
    }
    public function destroy($id){
         $cate = Category::Where("id" ,$id)->first();

         if(!$cate){
            return response()->json([
              'status' => "failed",
              'message' => "category not found",
            ]);
         }
        $cate->delete();

        return response()->json([
            'status' => "succes",
            'message' => "data has been successfully deleted"
        ]);
    }


}

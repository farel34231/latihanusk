<?php

namespace App\Http\Controllers;

use App\Models\suplier;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class SuplierController extends Controller
{
    public function index(Request $request){
        $supliers = suplier::all();

        return response([
        'status' => 200,
        'supliers'=> $supliers,
        ]);
    }
    public function store(Request $request){
         $val = Validator::make($request->all(),[
            "name"=>"required",
            "phone"=>"required",
            "address"=>"required"
        ]);
        if(!$val){
            return response()->json([
                'status' => "failed",
                'errors' => $val->errors(), 
            ]);
        }
        $suplier = suplier::create([
            "name"=>$request->name,
            "phone"=>$request->phone,
            "address"=>$request->address
        ]);

        return response()->json([
            'status'=>"succes",
            'suplier'=>$suplier,
        ]);
    }
}

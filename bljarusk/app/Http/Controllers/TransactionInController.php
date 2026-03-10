<?php

namespace App\Http\Controllers;

use App\Models\TransactionIn;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class TransactionInController extends Controller
{
    public function index(){
    $trans = TransactionIn::all();

    return response()->json([
            "status"=>200,
            "data"=>$trans
        ]);
    }

    public function store(Request $request){
    $val = Validator::make($request->all(),[
        "product_id"=>"required|exists:products,id",
        "suplier_id"=>"required|exists:supliers,id",
        "quantity"=>"required",
    ]);

    if($val->fails()){
    return response()->json([
        "status"=>"failed",
        "errors"=>$val->errors()
    ]);
    }

    $trans = TransactionIn::create([
        "product_id"=>$request->product_id,
        "suplier_id"=>$request->suplier_id,
        "quantity"=>$request->quantity,
        "date_time"=>now()
    ]);

    return response()->json([
        "status"=>"success",
        "data"=>$trans
    ]);

    }
}

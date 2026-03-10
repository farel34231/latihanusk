<?php

namespace App\Http\Controllers;

use App\Models\TransactionOut;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class TransactionOutController extends Controller
{
    public function index(){

    $trans = TransactionOut::with("product")->get();

    return response()->json([
            "status"=>200,
            "data"=>$trans
        ]);

    }

    public function store(Request $request){

    $val = Validator::make($request->all(),[
        "product_id"=>"required|exists:products,id",
        "quantity"=>"required",
        "destination"=>"required"
    ]);

    if($val->fails()){
    return response()->json([
        "status"=>"failed",
        "errors"=>$val->errors()
    ]);
    }

    $trans = TransactionOut::create([
        "product_id"=>$request->product_id,
        "quantity"=>$request->quantity,
        "destination"=>$request->destination,
        "date_time"=>now()
    ]);

    return response()->json([
        "status"=>"success",
        "data"=>$trans
    ]);

    }

}

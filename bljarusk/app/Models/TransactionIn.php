<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TransactionIn extends Model
{
     public function product(){
        return $this->belongsTo(Product::class);
    }
     public function suplier(){
        return $this->belongsTo(suplier::class);
    }
}

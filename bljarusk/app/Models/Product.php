<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    public function Category(){
        return $this->belongsTo(Category::class);
    }

    public function transactionIns(){
        return $this->belongsTo(TransactionIn::class);
    }
    public function transactionOuts(){
        return $this->belongsTo(TransactionOut::class);
    }
}

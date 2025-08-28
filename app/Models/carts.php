<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class carts extends Model
{
    protected $fillable = ['product_id','user_id','quantity'];

    public function product(){
        return $this->hasOne(product::class,'id','product_id');
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class orders extends Model
{
    protected $fillable = ['user_id','product_id','product_price','product_quantity','total_price','location','status'];

    public function users(){
        return $this->hasOne(User::class,'id','user_id');
    }

    public function product(){
        return $this->hasOne(product::class,'id','product_id');
    }
}

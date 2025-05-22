<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    public function category(){
        return $this-> belongsTo(Category::class);
    }
    public function user(){
        return $this->belongsTo(User::class);
    }
    protected $fillable = ['name', 'description', 'price', 'image', 'category_id'];

}

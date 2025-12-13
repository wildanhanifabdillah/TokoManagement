<?php

namespace App\Models;

use App\Traits\ApiFilterable;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use ApiFilterable;

    protected $fillable = ['name','stock','price','category_id','supplier_id'];

    public function orderItems() {
        return $this->hasMany(OrderItem::class);
    }

    public function category() {
        return $this->belongsTo(Category::class);
    }

    public function supplier() {
        return $this->belongsTo(Supplier::class);
    }
}

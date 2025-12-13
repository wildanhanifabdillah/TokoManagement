<?php

namespace App\Models;

use App\Traits\ApiFilterable;
use Illuminate\Database\Eloquent\Model;

class Supplier extends Model
{
    use ApiFilterable;

    protected $fillable = ['name', 'email', 'phone', 'address', 'notes'];

    public function products()
    {
        return $this->hasMany(Product::class);
    }
}

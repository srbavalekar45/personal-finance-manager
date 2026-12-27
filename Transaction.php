<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Transaction extends Model
{
    protected $fillable = ['category_id', 'date', 'description', 'amount', 'payment_method'];

    protected $casts = ['date' => 'date:Y-m-d', 'amount' => 'float'];

    public function category()
    {
        return $this->belongsTo(Category::class);
    }
}

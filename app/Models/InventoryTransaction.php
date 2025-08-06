<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class InventoryTransaction extends Model
{
    protected $fillable = ['product_id','type','quantity','description','created_at'];

    public function product()
    {
        return $this->belongsTo(Product::class,'product_id');
    }

    public $transaction_types = [
        '0' => 'in',
        '1' => 'out',
    ];

    public function getTypeTextAttribute()
    {
        return $this->transaction_types[$this->type] ?? '';
    }
}

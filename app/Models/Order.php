<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    protected $guarded = ['id' , 'created_at' , 'updated_at'];

    protected $fillable = ['company_name' ,'order_type' ,'order_date' ,'status'];

    public function products()
    {
        return $this->belongsToMany(Product::class,'order_product')->withPivot('quantity');
    }

    public $statuses = [
        '0' => 'pending',
        '1' => 'processing',
        '2' => 'approved',
        '3' => 'shipped',
    ];

    public function getStatusTextAttribute()
    {
        return $this->statuses[$this->status] ?? '';
    }

    public $order_types = [
        '0' => 'import',
        '1' => 'export',
    ];

    public function getTypeTextAttribute()
    {
        return $this->order_types[$this->order_type] ?? '';
    }

}

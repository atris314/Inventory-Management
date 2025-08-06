<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $guarded = ['id' , 'created_at' , 'updated_at'];

    protected $fillable = ['name' ,'code' ,'weight' ,'type' ,'origin_country' ,'destination_country'];

    public function orders()
    {
        return $this->belongsToMany(Order::class,'order_product')->withPivot('quantity');
    }

    public function inventory()
    {
        return $this->hasOne(Inventory::class);

    }

    public function inventoryTransactions()
    {
        return $this->hasMany(InventoryTransaction::class);
    }
}

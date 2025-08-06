<?php

namespace App\Services;

use App\Models\Inventory;
use App\Models\InventoryTransaction;
use App\Models\Order;

/**
 * Class OrderService.
 */
class OrderService
{

    public function store(array $order_param)
    {
        $order = new Order();
        $order->company_name = $order_param['company_name'];
        $order->order_type = $order_param['order_type'];
        $order->order_date = $order_param['order_date'];
        $order->status = '0';
        $order->save();


        $order->products()->attach($order_param['products'], [
            'quantity' => $order_param['quantity']
        ]);

        return $order;
    }

    public function approved(Order $order , array $order_param)
    {
        if ($order->status == 2) {
            throw new \Exception('این سفارش قبلاً تأیید شده است.');
        }
        $order->status = $order_param['status'];
        $order->update();
        $inventory = null;
            foreach ($order->products as $product)
            {
//                $inventory = Inventory::where('product_id' , $product->id)->first();
                $inventory = Inventory::firstOrCreate(
                    ['product_id' => $product->id],
                    ['stock' => 0]
                );
                if ($order->order_type == 0)
                {
                    $inventory->stock += $product->pivot->quantity;
                }
                if ($order->order_type == 1)
                {
                    if ($inventory->stock < $product->pivot->quantity) {
                        throw new \Exception('موجودی ' . $product->name. ' کافی نیست  ');
                    }
                    $inventory->stock -= $product->pivot->quantity;
                }
                $inventory->update();

                $inventoryTransaction = new InventoryTransaction();
                $inventoryTransaction->product_id = $product->id;
                $inventoryTransaction->type = $order->order_type == 0 ? '0' : '1';
                $inventoryTransaction->quantity = $product->pivot->quantity;
                $inventoryTransaction->description = 'سفارش شماره ' . $order->id . ' (' . ($order->order_type == 0 ? 'واردات' : 'صادرات') . ')';
                $inventoryTransaction->save();
            }
            return $inventory;
    }

}

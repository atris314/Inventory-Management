<?php

namespace App\Http\Controllers\api;

use App\Http\Controllers\Controller;
use App\Http\Requests\OrderApproveRequest;
use App\Http\Requests\OrderRequest;
use App\Http\Resources\OrderResource;
use App\Models\Order;
use App\Services\OrderService;
use Illuminate\Http\Request;

class OrderController extends Controller
{

    /**
     * @var OrderService
     */
    private $OrderService;

    public function __construct(OrderService $OrderService)
    {
        $this->OrderService = $OrderService;
    }
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $orders = Order::get();
        return OrderResource::collection($orders);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(OrderRequest $request)
    {
        try {
            $this->OrderService->store($request->all());
            return response()->json([
                'status' => true,
                'message' => 'سفارش با موفقیت ثبت شد',
            ],201);
        }
        catch (\Exception $exception)
        {
            return response()->json([
                'status' =>false,
                'message' => 'خطایی رخ داده است!',
            ],500);
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(Order $order)
    {
        return OrderResource::make($order);
    }


    public function approve(Order $order , OrderApproveRequest $request)
    {
        try {
            $this->OrderService->approved($order , $request->all());

            return response()->json([
                'status' => true,
                'order_status' => $order->StatusText,
                'message' => 'تایید شد',
            ],201);
        }
        catch (\Exception $exception)
        {
            return response()->json([
                'status' =>false,
                'message' => $exception->getMessage(),
            ],500);
        }
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Order $order)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Order $order)
    {
        //
    }
}

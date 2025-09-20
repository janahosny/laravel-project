<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\Order;
use App\Models\OrderDetail;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $user_id = auth()->user()->id;



        $name = request()->name;
        $email = request()->email;
        $address = request()->address;
        $phone = request()->phone;
        $msg = request()->msg;
        // if(request()->msg != null){
        // $msg = request()->msg;
        // }
        $order = new Order;
        $order->name = $name;
        $order->email = $email;
        $order->address = $address;
        $order->phone = $phone;
        $order->msg = $msg;
        $order->user_id = $user_id;
        $order->save();
        
        $cart = Cart::where('user_id' ,$user_id )->get();
        foreach($cart as $c){
            $orderDetail = new OrderDetail;
            $orderDetail->price = $c->product->price;
            $orderDetail->quantity = $c->quantity;
            $orderDetail->product_id = $c->product_id;
            $orderDetail->order_id = $order->id;
            $orderDetail->save();
        }
        Cart::where('user_id', $user_id)->delete();
        return to_route('welcome');

    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}

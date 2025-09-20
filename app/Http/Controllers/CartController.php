<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\Product;
use Illuminate\Http\Request;

class CartController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $id =auth()->user()->id;
        $cart = Cart::where('user_id' , $id)->get();
        return view('cart' , ["cart" =>$cart]);
        // return view('cart');
    }

    public function create()
    {
        //
    }
    public function store($id)
    {
        $id_user =auth()->user()->id;
        $res = Cart::where('user_id' , $id_user)->where('product_id' , $id)->get();
        if($res->count()>0){
            $res->first()->quantity += 1;
            $res->first()->save();
        }else{
        // $p = Product::find($id);
        $cart = new Cart;
        $cart->product_id = $id;
        $cart->user_id = auth()->user()->id;
        $cart->quantity = 1;
        $cart->save();
        }
        return to_route('cart.index');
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
       $cart=Cart::findOrFail($id);
       $cart->forceDelete();
       return to_route('cart.index');
    }
    public function checkoutForm(){
         $id =auth()->user()->id;
        $cart = Cart::where('user_id' , $id)->get();
        return view('checkoutForm' , ["cart" =>$cart]);
    }
}

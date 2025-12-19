<?php

namespace App\Http\Controllers;
use Illuminate\Support\Facades\DB;

use Illuminate\Http\Request;

class cartcontroller extends Controller
{
    public function add($id){
        $temp = DB::table('cart_items')->where('id',$id)->first();
        if($temp){
            DB::table('cart_items')->where('id',$id)->update([
                'quantity'=>$temp->quantity+1
            ]);
        }else{
            DB::table('cart_items')->insert([
                'id'=>$id,
                'quantity'=>1
            ]);
        }
        return redirect()->back();
    }

    public function view(){
        $updcart = DB::table('cart_items')->join('products','cart_items.id','=','products.id')->get();
        $record = compact('updcart');
        return view('cartview')->with($record);
    }

    public function remove($id){
        DB::table('cart_items')->where('id',$id)->delete();
        return redirect()->back();
    }
}

<?php

namespace App\Http\Controllers;
use Illuminate\Support\Facades\DB;

use Illuminate\Http\Request;

class searchcontroller extends Controller
{
    public function search(){
        if(isset($_GET['search'])){
            $productd = $_GET['productsearch'];
            $temp = DB::table('products')->where('description',$productd)->first();
            if($temp){
                if($productd=="ethinicwear"){
                    $ethinicwear = DB::table('products')->where('description','ethinicwear')->get();
                    $data = compact('ethinicwear');
                    return view('ethinicwear')->with($data);
                }elseif($productd=="menswear"){
                    $ethinicwear = DB::table('products')->where('description','menswear')->get();
                    $data = compact('ethinicwear');
                    return view('ethinicwear')->with($data);
                }else{
                    $ethinicwear = DB::table('products')->where('description','beauty')->get();
                    $data = compact('ethinicwear');
                    return view('beauty')->with($data);
                }
            }else{
                return "Product Not Found";
            }
        }
    }
}

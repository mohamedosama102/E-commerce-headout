<?php

namespace App\Http\Controllers\Front;
use App\Http\Controllers\Controller;
use App\Models\Product;


class HomeController extends Controller
{
    public function index(){
        $products = Product::orderBy("id","desc")->get();
        return view("pages.index",compact("products"));
    }
    public function singleProduct($id)
{
    // المنتج الأساسي
    $product = Product::with('images')->findOrFail($id);

    // منتجات من نفس الكاتيجوري (ماعدا المنتج نفسه)
    $relatedProducts = Product::with('images')
        ->where('category_id', $product->category_id)
        ->where('id', '!=', $product->id)
        ->get();

    return view('pages.product', compact('product', 'relatedProducts'));
}
public function shop(){
    $products = Product::orderBy('id','desc')->get();
    return view('pages.shop',compact('products'));
}

}

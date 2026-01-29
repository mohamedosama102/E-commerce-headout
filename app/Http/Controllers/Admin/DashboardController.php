<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Order;
use App\Models\user;
use App\Models\Product;
use App\Models\Customer;

class DashboardController extends Controller
{
    public function index($id) {
    $categories = Category::all();
    $totalSales = Order::where('order_status', 'shipped')->sum('total_amount');
    $products = Product::all();
    $orders = Order::all();
    $customers = Customer::all();
    $admin = user::find($id);

    return view("dashboard.index", compact('categories','products','orders','totalSales','customers','admin'));
}

   

   
   

}
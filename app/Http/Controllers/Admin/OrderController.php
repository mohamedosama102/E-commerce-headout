<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\Customer;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class OrderController extends Controller
{
  
    // صفحة إضافة أوردر جديد
    public function create()
    {
        $products = Product::all(); 
        return view('dashboard.add_order', compact('products'));
    }

    // تخزين أوردر جديد
    public function store(Request $request)
    {
        $validated = $request->validate([
            'order_status'    => 'required|string',
            'customer_name'   => 'required|string|max:255',
            'customer_email'  => 'required|email|max:255',
            'customer_phone'  => 'nullable|string|max:20',
            'customer_address'=> 'nullable|string|max:500',
            'product_id'      => 'required|array',
            'quantity'        => 'required|array',
            'quantity.*'      => 'required|integer|min:1',
        ]);

        DB::transaction(function () use ($request) {
            // إنشاء الأوردر
            $order = Order::create([
                'order_status'    => $request->order_status,
                'customer_name'   => $request->customer_name,
                'customer_email'  => $request->customer_email,
                'customer_phone'  => $request->customer_phone,
                'customer_address'=> $request->customer_address,
                'total_amount'    => 0, 
            ]);

            // جلب كل المنتجات مرة واحدة
            $products = Product::whereIn('id', $request->product_id)->get()->keyBy('id');
            $total = 0;

            // إضافة الـ Order Items وحساب الإجمالي
            foreach ($request->product_id as $index => $productId) {
                $product = $products[$productId];
                $quantity = $request->quantity[$index];
                $lineTotal = $quantity * $product->price;
                $total += $lineTotal;

                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $productId,
                    'quantity' => $quantity,
                ]);
            }

            // تحديث إجمالي الأوردر
            $order->update(['total_amount' => $total]);

            // إضافة العميل إذا مش موجود
            Customer::firstOrCreate(
                [
                    'name' => $request->customer_name,
                    'phone' => $request->customer_phone
                ],
                [
                    'email' => $request->customer_email
                ]
            );
        });

        return redirect()->route('dashboard.index')->with('success', 'Order created successfully!');
    }

    // صفحة تعديل أوردر
    public function edit($id)
    {
        $order = Order::findOrFail($id);
        $products = Product::all();
        return view('dashboard.edit_order', compact('products', 'order'));
    }

    // تحديث أوردر
    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'order_status' => 'required|string',
            'customer_name' => 'required|string|max:255',
            'customer_email' => 'required|email|max:255',
            'customer_phone' => 'nullable|string|max:20',
            'customer_address' => 'nullable|string|max:500',
            'product_id' => 'required|array',
            'quantity' => 'required|array',
            'quantity.*' => 'required|integer|min:1',
        ]);

        DB::transaction(function () use ($id, $request) {
            $order = Order::findOrFail($id);

            // تحديث بيانات الأوردر
            $order->update([
                'order_status' => $request->order_status,
                'customer_name' => $request->customer_name,
                'customer_email' => $request->customer_email,
                'customer_phone' => $request->customer_phone,
                'customer_address' => $request->customer_address,
            ]);

            // حذف الـ items القديمة
            $order->items()->delete();

            // جلب كل المنتجات مرة واحدة
            $products = Product::whereIn('id', $request->product_id)->get()->keyBy('id');
            $total = 0;

            // إعادة إضافة الـ items وحساب الإجمالي
            foreach ($request->product_id as $index => $productId) {
                $product = $products[$productId];
                $quantity = $request->quantity[$index];
                $lineTotal = $quantity * $product->price;
                $total += $lineTotal;

                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $productId,
                    'quantity' => $quantity,
                ]);
            }

            // تحديث إجمالي الأوردر
            $order->update(['total_amount' => $total]);
        });

        return redirect()->route('dashboard.index')->with('success', 'Order updated successfully!');
    }

    // حذف أوردر
    public function destroy($id)
    {
        $order = Order::findOrFail($id);
        $order->items()->delete();
        $order->delete();

        return redirect()->route('dashboard.index')->with('success', 'Order deleted successfully!');
    }
}

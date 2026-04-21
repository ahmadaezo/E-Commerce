<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\Location;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Cache;

class OrderController extends Controller
{
    // عرض جميع الطلبات (للأدمن)
    public function index()
    {
        $orders = Order::with(['user', 'items.product'])->paginate(20);

        if ($orders->isEmpty()) {
            return response()->json('there is no orders', 200);
        }

        return response()->json($orders, 200);
    }

    // عرض طلب واحد محدد
    public function show($id)
    {
        $order = Order::with(['user', 'location', 'items.product'])->find($id);

        if (!$order) {
            return response()->json('Order not found', 404);
        }

        return response()->json($order, 200);
    }


    public function store(Request $request)
    {
        $request->validate([
            'order_items' => 'required|array',
            'total_price' => 'required',
            'date_of_delivery' => 'required'
        ]);

        // جلب الموقع مع التأكد من وجوده لتجنب خطأ null
        $location = Location::where('user_id', Auth::id())->first();

        if (!$location) {
            return response()->json(['message' => 'User location not found. Please add a location first.'], 422);
        }

        // استخدام Transaction لضمان سلامة البيانات (المطلب 8 - ACID)
        return DB::transaction(function () use ($request, $location) {

            // إنشاء رأس الطلب
            $order = Order::create([
                'user_id' => Auth::id(),
                'location_id' => $location->id,
                'total_price' => $request->total_price,
                'date_of_delivery' => $request->date_of_delivery,
            ]);

            // معالجة عناصر الطلب باستخدام الأقفال الذرية (Atomic Locks)
            foreach ($request->order_items as $item_data) {
                $this->atomicProcessOrderItem($order, $item_data);
            }

            return response()->json([
                'success' => true,
                'message' => 'تم إنشاء الطلب بنجاح',
                'order' => $order
            ], 201);
        });
    }


    private function atomicProcessOrderItem(Order $order, array $item_data)
    {
        // تعريف مفتاح القفل لكل منتج (المطلب 1)
        $lockKey = "purchase_product_" . $item_data['product_id'];
        $lock = Cache::lock($lockKey, 300); // القفل صالح لمدة 300 ثانية

        // محاولة الحصول على القفل
        if (!$lock->get()) {
            throw new \Exception("المنتج (ID: {$item_data['product_id']}) قيد المعالجة حالياً، يرجى المحاولة لاحقاً.");
        }

        try {
            // تنفيذ الخصم الفعلي من المخزون
            $this->proceedInventoryUpdate($order, $item_data);
        } finally {
            // تحرير القفل لضمان إدارة الموارد (المطلب 2)
            $lock->release();
        }
    }


    private function proceedInventoryUpdate(Order $order, array $item_data)
    {
        // جلب المنتج مع استخدام lockForUpdate لمنع التضارب على مستوى القاعدة
        $product = Product::where('id', $item_data['product_id'])
                          ->lockForUpdate()
                          ->first();

        if ($product && $product->amount >= $item_data['quantity']) {
            // إنشاء عنصر الطلب
            OrderItem::create([
                'order_id' => $order->id,
                'price' => $item_data['price'],
                'product_id' => $item_data['product_id'],
                'quantity' => $item_data['quantity'],
            ]);

            // تحديث كمية المنتج في المخزن (المطلب 1)
            $product->decrement('amount', $item_data['quantity']);
        } else {
            // في حال فشل الكمية، التراجع عن كل شي (Rollback) بفضل الـ Transaction
            throw new \Exception("عذراً، الكمية غير كافية للمنتج رقم: " . $item_data['product_id']);
        }
    }

    // جلب عناصر طلب معين
    public function get_order_items($id)
    {
        $order_items = OrderItem::with('product')->where('order_id', $id)->get();

        if ($order_items->isEmpty()) {
            return response()->json('no items found', 200);
        }

        return response()->json($order_items, 200);
    }

    // جلب جميع طلبات مستخدم معين
    public function get_user_orders($id)
    {
        $orders = Order::where('user_id', $id)
            ->with(['items.product'])
            ->orderBy('created_at', 'desc')
            ->get();

        if ($orders->isEmpty()) {
            return response()->json('no orders found for this user', 200);
        }

        return response()->json($orders, 200);
    }

    // تغيير حالة الطلب
    public function change_order_status($id, Request $request)
    {
        $order = Order::find($id);

        if ($order) {
            $order->update(['status' => $request->status]);
            return response()->json('Status changed successfully', 200);
        }

        return response()->json('Order was not found', 404);
    }
}

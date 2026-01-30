<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Http\Requests\OrderRequest;
use App\Http\Services\OrderService;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    protected OrderService $service;

    public function __construct(OrderService $service)
    {
        $this->service = $service;
    }

    // قائمة الطلبات
    public function index(Request $request)
    {
        $orders = $this->service->list();
        return response()->json([
            'status' => true,
            'message' => 'قائمة الطلبات',
            'data' => $orders
        ]);
    }

    // عرض طلب واحد
    public function show($id)
    {
        try {
            $order = $this->service->get($id);
            return response()->json([
                'status' => true,
                'message' => 'تفاصيل الطلب',
                'data' => $order
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'status' => false,
                'message' => 'الطلب غير موجود'
            ], 404);
        }
    }

    // إنشاء طلب جديد
    public function store(OrderRequest $request)
    {
        try {
            $order = $this->service->create($request->validated());
            return response()->json([
                'status' => true,
                'message' => 'تم إنشاء الطلب بنجاح',
                'data' => $order
            ], 201);
        } catch (\Exception $e) {
            return response()->json([
                'status' => false,
                'message' => 'حدث خطأ أثناء إنشاء الطلب'
            ], 500);
        }
    }

    // تعديل طلب موجود
    public function update(OrderRequest $request, $id)
    {
        try {
            $order = $this->service->update($id, $request->validated());
            return response()->json([
                'status' => true,
                'message' => 'تم تحديث الطلب بنجاح',
                'data' => $order
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'status' => false,
                'message' => 'الطلب غير موجود أو حدث خطأ'
            ], 404);
        }
    }

    // حذف طلب
    public function destroy($id)
    {
        try {
            $this->service->delete($id);
            return response()->json([
                'status' => true,
                'message' => 'تم حذف الطلب بنجاح'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'status' => false,
                'message' => 'الطلب غير موجود أو حدث خطأ'
            ], 404);
        }
    }
}

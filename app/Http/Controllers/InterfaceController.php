<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Http\Services\InterfaceService;
use Illuminate\Http\Request;
use Laravel\Sanctum\PersonalAccessToken;

class InterfaceController extends Controller
{
    protected InterfaceService $service;

    public function __construct(InterfaceService $service)
    {
        $this->service = $service;
    }

    private function getAuthUserFromRequest(Request $request)
    {
        $authHeader = $request->header('Authorization', '');
        if (!$authHeader || !str_starts_with($authHeader, 'Bearer ')) {
            return null;
        }
        $token = trim(substr($authHeader, 7));
        $tokenModel = PersonalAccessToken::findToken($token);
        return $tokenModel ? $tokenModel->tokenable : null;
    }

    public function categories(Request $request)
    {
        $categories = $this->service->getAllCategories();
        $user = $this->getAuthUserFromRequest($request);

        return response()->json([
            'status' => true,
            'message' => 'قائمة الأقسام',
            'data' => $categories,
            'auth_user' => $user,
        ]);
    }

    public function showCategory($id, Request $request)
    {
        $category = $this->service->getCategoryById($id);
        if (!$category) {
            return response()->json([
                'status' => false,
                'message' => 'القسم غير موجود'
            ], 404);
        }

        $user = $this->getAuthUserFromRequest($request);

        return response()->json([
            'status' => true,
            'message' => 'تفاصيل القسم',
            'data' => $category,
            'auth_user' => $user,
        ]);
    }

    public function categoryProducts($id, Request $request)
    {
        $perPage = (int) $request->query('perPage', 10);
        $search = $request->query('search', null);

        $result = $this->service->getProductsByCategory($id, $perPage, $search);

        if (!$result['category']) {
            return response()->json([
                'status' => false,
                'message' => 'القسم غير موجود'
            ], 404);
        }

        $user = $this->getAuthUserFromRequest($request);

        return response()->json([
            'status' => true,
            'message' => 'منتجات القسم',
            'data' => [
                'category' => $result['category'],
                'products' => $result['products']
            ],
            'auth_user' => $user,
        ]);
    }

    public function products(Request $request)
    {
        $perPage = (int) $request->query('perPage', 10);
        $search = $request->query('search', null);
        $categoryId = $request->query('category_id', null);

        $paginator = $this->service->getAllProducts($perPage, $search, $categoryId);

        $user = $this->getAuthUserFromRequest($request);

        return response()->json([
            'status' => true,
            'message' => 'قائمة المنتجات',
            'data' => $paginator,
            'auth_user' => $user,
        ]);
    }

    public function showProduct($id, Request $request)
    {
        $product = $this->service->getProductById($id);

        if (!$product) {
            return response()->json([
                'status' => false,
                'message' => 'المنتج غير موجود'
            ], 404);
        }

        $user = $this->getAuthUserFromRequest($request);

        return response()->json([
            'status' => true,
            'message' => 'تفاصيل المنتج',
            'data' => $product,
            'auth_user' => $user,
        ]);
    }
    public function storeOrder(Request $request)
{
    $user = $this->getAuthUserFromRequest($request);
    if (!$user) {
        return response()->json([
            'status' => false,
            'message' => 'المستخدم غير مسجل'
        ], 401);
    }

    $request->validate([
        'items' => 'required|array',
        'items.*.product_id' => 'required|exists:products,id',
        'items.*.quantity' => 'required|integer|min:1',
    ]);

    $order = $this->service->createOrder($user, $request->items);

    return response()->json([
        'status' => true,
        'message' => 'تم إنشاء الأوردر بنجاح',
        'data' => $order
    ]);
}
public function orders(Request $request)
{
    $user = $this->getAuthUserFromRequest($request);
    if (!$user) {
        return response()->json([
            'status' => false,
            'message' => 'المستخدم غير مسجل'
        ], 401);
    }

    $orders = $this->service->getUserOrders($user);

    return response()->json([
        'status' => true,
        'data' => $orders
    ]);
}
public function showOrder($id, Request $request)
{
    $user = $this->getAuthUserFromRequest($request);
    if (!$user) {
        return response()->json([
            'status' => false,
            'message' => 'المستخدم غير مسجل'
        ], 401);
    }

    $order = $this->service->getOrderById($user, $id);
    if (!$order) {
        return response()->json([
            'status' => false,
            'message' => 'الأوردر غير موجود'
        ], 404);
    }

    return response()->json([
        'status' => true,
        'data' => $order
    ]);
}

}

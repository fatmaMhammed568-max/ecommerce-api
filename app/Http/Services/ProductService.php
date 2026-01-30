<?php

namespace App\Http\Services;

use App\Models\Product;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;

class ProductService
{
    protected Product $model;

    public function __construct(Product $model)
    {
        $this->model = $model;
    }

    public function indexProduct($search = null, $perPage = 10)
    {
        return $this->model
            ->with(['images', 'variants.values'])
            ->when($search, function ($query) use ($search) {
                $query->where('name', 'like', "%{$search}%")
                      ->orWhere('sku', 'like', "%{$search}%");
            })
            ->paginate($perPage);
    }

    public function storeProduct(array $requestData)
    {
        DB::beginTransaction();

        try {
            $data = Arr::only($requestData, [
                'sku',
                'name',
                'slug',
                'description',
                'details',
                'features',
                'price',
                'compare_price',
                'cost_price',
                'weight',
                'dimensions',
                'catogery_id', // ✅ نفس اسم العمود في SQL
            ]);

            $data['user_add_id'] = Auth::id();

            // ✅ الصورة الأساسية → main_image
            if (isset($requestData['main_image']) && $requestData['main_image'] instanceof \Illuminate\Http\UploadedFile) {
                $folder = public_path('product');
                if (!file_exists($folder)) {
                    mkdir($folder, 0777, true);
                }

                $filename = uniqid('product_') . '.' . $requestData['main_image']->getClientOriginalExtension();
                $requestData['main_image']->move($folder, $filename);

                $data['main_image'] = 'product/' . $filename;
            }

            $product = $this->model->create($data);

            DB::commit();

            return [
                'status'  => true,
                'message' => 'تم إنشاء المنتج بنجاح',
                'data'    => $product
            ];

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error($e->getMessage());

            return [
                'status'  => false,
                'message' => 'حدث خطأ أثناء إنشاء المنتج'
            ];
        }
    }

    public function editProduct($id)
    {
        return $this->model->with(['images', 'variants.values'])->find($id);
    }

    public function updateProduct(array $requestData, $id)
    {
        DB::beginTransaction();

        try {
            $product = $this->model->find($id);

            if (!$product) {
                return [
                    'status' => false,
                    'message' => 'المنتج غير موجود'
                ];
            }

            $data = Arr::only($requestData, [
                'sku',
                'name',
                'slug',
                'description',
                'details',
                'features',
                'price',
                'compare_price',
                'cost_price',
                'weight',
                'dimensions',
                'catogery_id',
            ]);

            // تحديث الصورة الأساسية
            if (isset($requestData['main_image']) && $requestData['main_image'] instanceof \Illuminate\Http\UploadedFile) {

                if ($product->main_image && file_exists(public_path($product->main_image))) {
                    unlink(public_path($product->main_image));
                }

                $folder = public_path('product');
                if (!file_exists($folder)) {
                    mkdir($folder, 0777, true);
                }

                $filename = uniqid('product_') . '.' . $requestData['main_image']->getClientOriginalExtension();
                $requestData['main_image']->move($folder, $filename);

                $data['main_image'] = 'product/' . $filename;
            }

            $product->update($data);

            DB::commit();

            return [
                'status'  => true,
                'message' => 'تم تحديث المنتج بنجاح',
                'data'    => $product
            ];

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error($e->getMessage());

            return [
                'status'  => false,
                'message' => 'حدث خطأ أثناء التحديث'
            ];
        }
    }

    public function destroyProduct($id)
    {
        try {
            $product = $this->model->find($id);

            if (!$product) {
                return [
                    'status' => false,
                    'message' => 'المنتج غير موجود'
                ];
            }

            if ($product->main_image && file_exists(public_path($product->main_image))) {
                unlink(public_path($product->main_image));
            }

            $product->delete();

            return [
                'status' => true,
                'message' => 'تم حذف المنتج بنجاح'
            ];

        } catch (\Exception $e) {
            Log::error($e->getMessage());

            return [
                'status' => false,
                'message' => 'حدث خطأ أثناء الحذف'
            ];
        }
    }
}

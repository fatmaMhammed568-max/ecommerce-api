<?php

namespace App\Http\Services;

use App\Models\Product;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\UploadedFile;

class ProductService
{
    protected Product $model;

    public function __construct(Product $model)
    {
        $this->model = $model;
    }

    /* ===================== List ===================== */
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

    /* ===================== Store ===================== */
    public function storeProduct(array $requestData)
    {
        try {
            DB::beginTransaction();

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
                'quantity',
                'dimensions',
                'category_id',
            ]);

            // المستخدم من السيشن
            $data['user_add_id'] = Auth::id();

            // رفع الصورة الأساسية
            if (
                isset($requestData['main_image']) &&
                $requestData['main_image'] instanceof UploadedFile
            ) {
                $data['main_image'] = $this->uploadImage(
                    $requestData['main_image'],
                    'product'
                );
            }

            $product = $this->model->create($data);

            DB::commit();

            return [
                'status'  => true,
                'message' => 'تم إنشاء المنتج بنجاح',
                'data'    => $product,
            ];

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Product Store Error: ' . $e->getMessage());

            return [
                'status'  => false,
                'message' => 'حدث خطأ أثناء إنشاء المنتج',
            ];
        }
    }

    /* ===================== Show ===================== */
    public function editProduct($id)
    {
        return $this->model
            ->with(['images', 'variants.values'])
            ->find($id);
    }

    /* ===================== Update ===================== */
    public function updateProduct(array $requestData, $id)
    {
        try {
            DB::beginTransaction();

            $product = $this->model->find($id);

            if (!$product) {
                return [
                    'status'  => false,
                    'message' => 'المنتج غير موجود',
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
                'quantity',
                'dimensions',
                'category_id',
            ]);

            // تحديث الصورة الأساسية
            if (
                isset($requestData['main_image']) &&
                $requestData['main_image'] instanceof UploadedFile
            ) {
                if (
                    $product->main_image &&
                    file_exists(public_path($product->main_image))
                ) {
                    @unlink(public_path($product->main_image));
                }

                $data['main_image'] = $this->uploadImage(
                    $requestData['main_image'],
                    'product'
                );
            }

            $product->update($data);

            DB::commit();

            return [
                'status'  => true,
                'message' => 'تم تحديث المنتج بنجاح',
                'data'    => $product,
            ];

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Product Update Error: ' . $e->getMessage());

            return [
                'status'  => false,
                'message' => 'حدث خطأ أثناء التحديث',
            ];
        }
    }

    /* ===================== Delete ===================== */
    public function destroyProduct($id)
    {
        try {
            $product = $this->model->find($id);

            if (!$product) {
                return [
                    'status'  => false,
                    'message' => 'المنتج غير موجود',
                ];
            }

            if (
                $product->main_image &&
                file_exists(public_path($product->main_image))
            ) {
                @unlink(public_path($product->main_image));
            }

            $product->delete();

            return [
                'status'  => true,
                'message' => 'تم حذف المنتج بنجاح',
            ];

        } catch (\Exception $e) {
            Log::error('Product Delete Error: ' . $e->getMessage());

            return [
                'status'  => false,
                'message' => 'حدث خطأ أثناء الحذف',
            ];
        }
    }

    /* ===================== Helpers ===================== */
    private function uploadImage(UploadedFile $file, string $folder): string
    {
        $path = public_path($folder);

        if (!file_exists($path)) {
            mkdir($path, 0777, true);
        }

        $filename = uniqid($folder . '_') . '.' . $file->getClientOriginalExtension();
        $file->move($path, $filename);

        return $folder . '/' . $filename;
    }
}

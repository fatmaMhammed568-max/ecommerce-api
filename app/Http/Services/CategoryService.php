<?php

namespace App\Http\Services;

use App\Models\Category;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class CategoryService
{
    protected Category $model;

    public function __construct(Category $model)
    {
        $this->model = $model;
    }

    public function indexCategory()
    {
        return $this->model
            ->with('children')
            ->whereNull('category_id')
            ->get();
    }

    public function storeCategory(array $requestData)
    {
        try {
            $data = Arr::only($requestData, [
                'name',
                'note',
                'category_id',
            ]);

            $data['slug'] = Str::slug($data['name']);
            $data['user_add_id'] = Auth::id();

            if (isset($requestData['image']) && $requestData['image'] instanceof \Illuminate\Http\UploadedFile) {
                $folder = public_path('category');
                if (!file_exists($folder)) {
                    mkdir($folder, 0777, true);
                }

                $filename = uniqid('category_') . '.' . $requestData['image']->getClientOriginalExtension();
                $requestData['image']->move($folder, $filename);
                $data['image'] = 'category/' . $filename;
            }

            $category = $this->model->create($data);

            return [
                'status' => true,
                'message' => 'تم إنشاء القسم بنجاح',
                'data' => $category
            ];
        } catch (\Exception $e) {
            Log::error($e->getMessage());
            return [
                'status' => false,
                'message' => 'حدث خطأ أثناء إنشاء القسم'
            ];
        }
    }

    public function updateCategory(array $requestData, $id)
    {
        $category = $this->model->find($id);

        if (!$category) {
            return [
                'status' => false,
                'message' => 'القسم غير موجود'
            ];
        }

        $data = Arr::only($requestData, [
            'name',
            'note',
            'category_id',
        ]);

        if (isset($data['name'])) {
            $data['slug'] = Str::slug($data['name']);
        }

        if (isset($requestData['image']) && $requestData['image'] instanceof \Illuminate\Http\UploadedFile) {
            if ($category->image && file_exists(public_path($category->image))) {
                unlink(public_path($category->image));
            }

            $folder = public_path('category');
            if (!file_exists($folder)) {
                mkdir($folder, 0777, true);
            }

            $filename = uniqid('category_') . '.' . $requestData['image']->getClientOriginalExtension();
            $requestData['image']->move($folder, $filename);
            $data['image'] = 'category/' . $filename;
        }

        $category->update($data);

        return [
            'status' => true,
            'message' => 'تم تحديث القسم بنجاح',
            'data' => $category
        ];
    }

    public function destroyCategory($id)
    {
        $category = $this->model->find($id);

        if (!$category) {
            return [
                'status' => false,
                'message' => 'القسم غير موجود'
            ];
        }

        if ($category->image && file_exists(public_path($category->image))) {
            unlink(public_path($category->image));
        }

        $category->delete();

        return [
            'status' => true,
            'message' => 'تم حذف القسم بنجاح'
        ];
    }
}

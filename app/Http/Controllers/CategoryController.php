<?php

namespace App\Http\Controllers;

use App\Http\Requests\CategoryRequest;
use App\Http\Services\CategoryService;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    protected CategoryService $service;

    public function __construct(CategoryService $service)
    {
        $this->service = $service;
    }

    // GET categories?search=&perPage=
    public function index(Request $request)
    {
        $search  = $request->query('search');
        $perPage = $request->query('perPage', 10);

        return response()->json([
            'status'  => true,
            'message' => 'قائمة الأقسام',
            'data'    => $this->service->indexCategory($search, $perPage),
        ]);
    }

    // POST category
    public function store(CategoryRequest $request)
    {
        $result = $this->service->storeCategory($request->validated());
        return response()->json($result, $result['status'] ? 201 : 500);
    }

    // GET category/{id}
    public function show($id)
    {
        $category = $this->service->showCategory($id);

        if (!$category) {
            return response()->json([
                'status' => false,
                'message' => 'القسم غير موجود'
            ], 404);
        }

        return response()->json([
            'status'  => true,
            'message' => 'تفاصيل القسم',
            'data'    => $category
        ]);
    }

    // PUT/PATCH category/{id}
    public function update(CategoryRequest $request, $id)
    {
        $result = $this->service->updateCategory($request->validated(), $id);
        return response()->json($result, $result['status'] ? 200 : 404);
    }

    // DELETE category/{id}
    public function destroy($id)
    {
        $result = $this->service->destroyCategory($id);
        return response()->json($result, $result['status'] ? 200 : 404);
    }
}

<?php

namespace App\Http\Controllers;

use App\Http\Requests\CategoryRequest;
use App\Http\Services\CategoryService;

class CategoryController extends Controller
{
    protected CategoryService $service;

    public function __construct(CategoryService $service)
    {
        $this->service = $service;
    }

    public function index()
    {
        return response()->json([
            'status' => true,
            'data' => $this->service->indexCategory()
        ]);
    }

    public function store(CategoryRequest $request)
    {
        return response()->json(
            $this->service->storeCategory($request->validated()),
            201
        );
    }

    public function update(CategoryRequest $request, $id)
    {
        return response()->json(
            $this->service->updateCategory($request->validated(), $id)
        );
    }

    public function destroy($id)
    {
        return response()->json(
            $this->service->destroyCategory($id)
        );
    }
}

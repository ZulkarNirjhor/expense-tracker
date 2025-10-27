<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\CategoryRequest;
use App\Http\Resources\CategoryResource;
use App\Services\CategoryService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    public function __construct(private CategoryService $service)
    {
        $this->middleware('auth:sanctum');
    }

    public function index(Request $request)
    {
        $perPage = (int) $request->get('per_page', 15);
        $items = $this->service->list($perPage);
        return CategoryResource::collection($items);
    }

    public function store(CategoryRequest $request): JsonResponse
    {
        $category = $this->service->create($request->validated());
        return response()->json(new CategoryResource($category), 201);
    }

    public function show($id)
    {
        $category = $this->service->findForUser($id);
        if (!$category) return response()->json(['message' => 'Not found'], 404);
        return new CategoryResource($category);
    }

    public function update(CategoryRequest $request, $id): JsonResponse
    {
        $data = $request->validated();

        $existing = $this->service->findForUser($id);
        if (!$existing) return response()->json(['message'=>'Not found'], 404);

        if ($existing->name !== $data['name']) {
            $duplicate = $existing->where('user_id', $existing->user_id)
                                  ->where('name', $data['name'])
                                  ->where('id', '!=', $id)
                                  ->first();
            if ($duplicate) {
                return response()->json(['message' => 'Category name already exists'], 422);
            }
        }

        $category = $this->service->update($id, $data);
        return response()->json(new CategoryResource($category));
    }

    public function destroy($id): JsonResponse
    {
        $deleted = $this->service->delete($id);
        if (!$deleted) return response()->json(['message'=>'Not found'], 404);
        return response()->json(['message' => 'Deleted']);
    }
}

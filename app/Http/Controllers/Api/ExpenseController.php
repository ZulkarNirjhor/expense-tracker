<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\ExpenseService;
use App\Http\Requests\ExpenseRequest;
use App\Http\Resources\ExpenseResource;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class ExpenseController extends Controller
{
    public function __construct(private ExpenseService $service)
    {
        $this->middleware('auth:sanctum');
    }

    public function index(Request $request)
    {
        $filters = $request->only(['category_id', 'from', 'to']);
        $perPage = (int) $request->get('per_page', 15);
        $items = $this->service->list($filters, $perPage);
        return ExpenseResource::collection($items);
    }

    public function store(ExpenseRequest $request): JsonResponse
    {
        $expense = $this->service->create($request->validated());
        return response()->json(new ExpenseResource($expense), 201);
    }

    public function show($id)
    {
        $expense = $this->service->findForUser($id);
        if (!$expense) return response()->json(['message'=>'Not found'], 404);
        return new ExpenseResource($expense);
    }

    public function update(ExpenseRequest $request, $id): JsonResponse
    {
        $expense = $this->service->update($id, $request->validated());
        if (!$expense) return response()->json(['message'=>'Not found'], 404);
        return response()->json(new ExpenseResource($expense));
    }

    public function destroy($id): JsonResponse
    {
        $deleted = $this->service->delete($id);
        if (!$deleted) return response()->json(['message'=>'Not found'], 404);
        return response()->json(['message' => 'Deleted']);
    }
}

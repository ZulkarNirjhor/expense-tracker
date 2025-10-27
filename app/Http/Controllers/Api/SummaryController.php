<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\ExpenseService;
use Illuminate\Http\Request;

class SummaryController extends Controller
{
    public function __construct(private ExpenseService $service)
    {
        $this->middleware('auth:sanctum');
    }

    public function index(Request $request)
    {
        $filters = $request->only(['category_id','from','to']);
        $summary = $this->service->summary($filters);
        return response()->json($summary);
    }
}

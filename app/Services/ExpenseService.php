<?php

namespace App\Services;

use App\Models\Expense;
use App\Models\Category;
use Illuminate\Support\Facades\Auth;
use Illuminate\Database\Eloquent\Collection;

class ExpenseService
{
    public function list(array $filters = [], int $perPage = 15)
    {
        $query = Expense::where('user_id', Auth::id())->with('category');

        if (!empty($filters['category_id'])) {
            $query->where('category_id', $filters['category_id']);
        }

        if (!empty($filters['from'])) {
            $query->whereDate('date', '>=', $filters['from']);
        }

        if (!empty($filters['to'])) {
            $query->whereDate('date', '<=', $filters['to']);
        }

        return $query->orderBy('date','desc')->paginate($perPage);
    }

    public function create(array $data): Expense
    {
        $data['user_id'] = Auth::id();

        $category = Category::where('id', $data['category_id'])
                            ->where('user_id', Auth::id())
                            ->firstOrFail();

        return Expense::create($data);
    }

    public function findForUser(int $id): ?Expense
    {
        return Expense::where('id', $id)->where('user_id', Auth::id())->first();
    }

    public function update(int $id, array $data): ?Expense
    {
        $expense = $this->findForUser($id);
        if (!$expense) return null;

        if (isset($data['category_id'])) {
            Category::where('id', $data['category_id'])
                ->where('user_id', Auth::id())
                ->firstOrFail();
        }

        $expense->update($data);
        return $expense->fresh();
    }

    public function delete(int $id): bool
    {
        $expense = $this->findForUser($id);
        if (!$expense) return false;
        return (bool) $expense->delete();
    }

    public function summary(array $filters = []): array
    {
        $query = Expense::where('user_id', Auth::id());

        if (!empty($filters['category_id'])) {
            $query->where('category_id', $filters['category_id']);
        }
        if (!empty($filters['from'])) {
            $query->whereDate('date', '>=', $filters['from']);
        }
        if (!empty($filters['to'])) {
            $query->whereDate('date', '<=', $filters['to']);
        }

        $total = (float) $query->sum('amount');

        $byCategory = $query->selectRaw('categories.name as category_name, sum(expenses.amount) as total')
            ->join('categories', 'expenses.category_id', '=', 'categories.id')
            ->groupBy('categories.name')
            ->get()
            ->pluck('total', 'category_name')
            ->map(fn($v) => (float) $v)
            ->toArray();

        return [
            'total_expense' => $total,
            'by_category' => $byCategory,
        ];
    }
}

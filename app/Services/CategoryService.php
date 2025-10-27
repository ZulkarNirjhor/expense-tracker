<?php

namespace App\Services;

use App\Models\Category;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\Auth;

class CategoryService
{
    public function list(int $perPage = 15)
    {
        return Category::where('user_id', Auth::id())->paginate($perPage);
    }

    public function all(): Collection
    {
        return Category::where('user_id', Auth::id())->get();
    }

    public function create(array $data): Category
    {
        $data['user_id'] = Auth::id();
        return Category::create($data);
    }

    public function findForUser(int $id): ?Category
    {
        return Category::where('id', $id)->where('user_id', Auth::id())->first();
    }

    public function update(int $id, array $data): ?Category
    {
        $category = $this->findForUser($id);
        if (!$category) return null;
        $category->update($data);
        return $category;
    }

    public function delete(int $id): bool
    {
        $category = $this->findForUser($id);
        if (!$category) return false;
        return (bool) $category->delete();
    }
}

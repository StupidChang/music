<?php

namespace App\Repositories;

use App\Models\Plugin;
use Illuminate\Pagination\LengthAwarePaginator;

class PluginRepository
{
    public function getAll(array $filters = []): LengthAwarePaginator
    {
        $query = Plugin::query();

        if (!empty($filters['search'])) {
            $query->where(function ($q) use ($filters) {
                $q->where('name', 'like', '%' . $filters['search'] . '%')
                  ->orWhere('brand', 'like', '%' . $filters['search'] . '%')
                  ->orWhere('description', 'like', '%' . $filters['search'] . '%');
            });
        }

        if (!empty($filters['brand'])) {
            $query->where('brand', $filters['brand']);
        }

        if (!empty($filters['category'])) {
            $query->where('category', $filters['category']);
        }

        return $query->latest()->paginate($filters['per_page'] ?? 15);
    }

    public function findById(int $id): ?Plugin
    {
        return Plugin::find($id);
    }

    public function create(array $data): Plugin
    {
        return Plugin::create($data);
    }

    public function update(int $id, array $data): ?Plugin
    {
        $plugin = $this->findById($id);
        if (!$plugin) return null;
        $plugin->update($data);
        return $plugin->fresh();
    }

    public function delete(int $id): bool
    {
        $plugin = $this->findById($id);
        if (!$plugin) return false;
        return $plugin->delete();
    }
}

<?php

namespace App\Repositories;

use App\Models\Instrument;
use Illuminate\Pagination\LengthAwarePaginator;

class InstrumentRepository
{
    public function getAll(array $filters = []): LengthAwarePaginator
    {
        $query = Instrument::query();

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

    public function findById(int $id): ?Instrument
    {
        return Instrument::find($id);
    }

    public function create(array $data): Instrument
    {
        return Instrument::create($data);
    }

    public function update(int $id, array $data): ?Instrument
    {
        $instrument = $this->findById($id);
        if (!$instrument) return null;
        $instrument->update($data);
        return $instrument->fresh();
    }

    public function delete(int $id): bool
    {
        $instrument = $this->findById($id);
        if (!$instrument) return false;
        return $instrument->delete();
    }
}

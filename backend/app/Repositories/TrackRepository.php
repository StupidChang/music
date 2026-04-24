<?php

namespace App\Repositories;

use App\Models\Track;
use Illuminate\Pagination\LengthAwarePaginator;

class TrackRepository
{
    public function getByUserId(int $userId): LengthAwarePaginator
    {
        return Track::where('user_id', $userId)->latest()->paginate(20);
    }

    public function create(array $data): Track
    {
        return Track::create($data);
    }

    public function findById(int $id): ?Track
    {
        return Track::find($id);
    }

    public function delete(int $id): bool
    {
        $track = $this->findById($id);
        if (!$track) return false;
        return $track->delete();
    }
}

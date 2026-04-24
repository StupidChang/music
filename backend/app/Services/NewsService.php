<?php

namespace App\Services;

use App\Models\News;
use App\Repositories\NewsRepository;
use Illuminate\Pagination\LengthAwarePaginator;

class NewsService
{
    public function __construct(
        private NewsRepository $newsRepo,
    ) {}

    public function getAll(array $filters = []): LengthAwarePaginator
    {
        return $this->newsRepo->getAll($filters);
    }

    public function getById(int $id): ?News
    {
        return $this->newsRepo->findById($id);
    }
}

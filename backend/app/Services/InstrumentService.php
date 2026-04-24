<?php

namespace App\Services;

use App\Models\Instrument;
use App\Models\Like;
use App\Models\Bookmark;
use App\Repositories\InstrumentRepository;
use App\Repositories\CommentRepository;
use Illuminate\Pagination\LengthAwarePaginator;

class InstrumentService
{
    public function __construct(
        private InstrumentRepository $instrumentRepo,
        private CommentRepository    $commentRepo,
    ) {}

    public function getAll(array $filters = []): LengthAwarePaginator
    {
        return $this->instrumentRepo->getAll($filters);
    }

    public function getById(int $id): ?Instrument
    {
        return $this->instrumentRepo->findById($id);
    }

    public function toggleLike(int $instrumentId, int $userId): array
    {
        $instrument = $this->instrumentRepo->findById($instrumentId);
        if (!$instrument) return ['error' => '找不到樂器'];

        $existing = Like::where('user_id', $userId)
            ->where('likeable_type', Instrument::class)
            ->where('likeable_id', $instrumentId)
            ->first();

        if ($existing) {
            $existing->delete();
            $instrument->decrement('likes_count');
            return ['liked' => false, 'likes_count' => $instrument->fresh()->likes_count];
        }

        Like::create([
            'user_id'      => $userId,
            'likeable_type' => Instrument::class,
            'likeable_id'   => $instrumentId,
        ]);
        $instrument->increment('likes_count');
        return ['liked' => true, 'likes_count' => $instrument->fresh()->likes_count];
    }

    public function toggleBookmark(int $instrumentId, int $userId): array
    {
        $instrument = $this->instrumentRepo->findById($instrumentId);
        if (!$instrument) return ['error' => '找不到樂器'];

        $existing = Bookmark::where('user_id', $userId)
            ->where('bookmarkable_type', Instrument::class)
            ->where('bookmarkable_id', $instrumentId)
            ->first();

        if ($existing) {
            $existing->delete();
            $instrument->decrement('bookmarks_count');
            return ['bookmarked' => false, 'bookmarks_count' => $instrument->fresh()->bookmarks_count];
        }

        Bookmark::create([
            'user_id'           => $userId,
            'bookmarkable_type'  => Instrument::class,
            'bookmarkable_id'    => $instrumentId,
        ]);
        $instrument->increment('bookmarks_count');
        return ['bookmarked' => true, 'bookmarks_count' => $instrument->fresh()->bookmarks_count];
    }

    public function addComment(int $instrumentId, int $userId, string $content): array
    {
        $instrument = $this->instrumentRepo->findById($instrumentId);
        if (!$instrument) return ['error' => '找不到樂器'];

        $comment = $this->commentRepo->create([
            'user_id'          => $userId,
            'commentable_type'  => Instrument::class,
            'commentable_id'    => $instrumentId,
            'content'           => $content,
        ]);

        $instrument->increment('comments_count');

        return ['comment' => $comment->load('user')];
    }
}

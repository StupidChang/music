<?php

namespace App\Services;

use App\Models\Plugin;
use App\Models\Like;
use App\Models\Bookmark;
use App\Repositories\PluginRepository;
use App\Repositories\CommentRepository;
use Illuminate\Pagination\LengthAwarePaginator;

class PluginService
{
    public function __construct(
        private PluginRepository  $pluginRepo,
        private CommentRepository $commentRepo,
    ) {}

    public function getAll(array $filters = []): LengthAwarePaginator
    {
        return $this->pluginRepo->getAll($filters);
    }

    public function getById(int $id): ?Plugin
    {
        return $this->pluginRepo->findById($id);
    }

    public function toggleLike(int $pluginId, int $userId): array
    {
        $plugin = $this->pluginRepo->findById($pluginId);
        if (!$plugin) return ['error' => '找不到音源'];

        $existing = Like::where('user_id', $userId)
            ->where('likeable_type', Plugin::class)
            ->where('likeable_id', $pluginId)
            ->first();

        if ($existing) {
            $existing->delete();
            $plugin->decrement('likes_count');
            return ['liked' => false, 'likes_count' => $plugin->fresh()->likes_count];
        }

        Like::create([
            'user_id'      => $userId,
            'likeable_type' => Plugin::class,
            'likeable_id'   => $pluginId,
        ]);
        $plugin->increment('likes_count');
        return ['liked' => true, 'likes_count' => $plugin->fresh()->likes_count];
    }

    public function toggleBookmark(int $pluginId, int $userId): array
    {
        $plugin = $this->pluginRepo->findById($pluginId);
        if (!$plugin) return ['error' => '找不到音源'];

        $existing = Bookmark::where('user_id', $userId)
            ->where('bookmarkable_type', Plugin::class)
            ->where('bookmarkable_id', $pluginId)
            ->first();

        if ($existing) {
            $existing->delete();
            $plugin->decrement('bookmarks_count');
            return ['bookmarked' => false, 'bookmarks_count' => $plugin->fresh()->bookmarks_count];
        }

        Bookmark::create([
            'user_id'           => $userId,
            'bookmarkable_type'  => Plugin::class,
            'bookmarkable_id'    => $pluginId,
        ]);
        $plugin->increment('bookmarks_count');
        return ['bookmarked' => true, 'bookmarks_count' => $plugin->fresh()->bookmarks_count];
    }

    public function addComment(int $pluginId, int $userId, string $content): array
    {
        $plugin = $this->pluginRepo->findById($pluginId);
        if (!$plugin) return ['error' => '找不到音源'];

        $comment = $this->commentRepo->create([
            'user_id'          => $userId,
            'commentable_type'  => Plugin::class,
            'commentable_id'    => $pluginId,
            'content'           => $content,
        ]);

        $plugin->increment('comments_count');

        return ['comment' => $comment->load('user')];
    }
}

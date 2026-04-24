<?php

namespace App\Services;

use App\Models\Track;
use App\Repositories\TrackRepository;
use App\Services\AvatarService;
use Illuminate\Http\UploadedFile;
use Illuminate\Pagination\LengthAwarePaginator;

class TrackService
{
    public function __construct(
        private TrackRepository $trackRepo,
        private AvatarService   $avatarService,
    ) {}

    public function getByUser(int $userId): LengthAwarePaginator
    {
        return $this->trackRepo->getByUserId($userId);
    }

    public function upload(int $userId, array $data, ?UploadedFile $coverFile, UploadedFile $audioFile): Track
    {
        // 上傳音訊到 R2
        $audioPath = $audioFile->storeAs(
            "tracks/audio/{$userId}",
            uniqid() . '.' . $audioFile->getClientOriginalExtension(),
            'r2'
        );
        $audioUrl = config('filesystems.disks.r2.public_url') . '/' . $audioPath;

        // 上傳封面（選填）
        $coverUrl = null;
        if ($coverFile) {
            $coverPath = $coverFile->storeAs(
                "tracks/covers/{$userId}",
                uniqid() . '.' . $coverFile->getClientOriginalExtension(),
                'r2'
            );
            $coverUrl = config('filesystems.disks.r2.public_url') . '/' . $coverPath;
        }

        return $this->trackRepo->create([
            'user_id'     => $userId,
            'title'       => $data['title'],
            'description' => $data['description'] ?? null,
            'cover_url'   => $coverUrl,
            'audio_url'   => $audioUrl,
        ]);
    }

    public function delete(int $trackId, int $userId): bool
    {
        $track = $this->trackRepo->findById($trackId);
        if (!$track || $track->user_id !== $userId) return false;
        return $this->trackRepo->delete($trackId);
    }
}

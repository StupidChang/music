<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasFactory, Notifiable, HasApiTokens;

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [
        'name',
        'username',
        'email',
        'password',
        'google_id',
        'avatar',
        'banner',
        'bio',
        'location',
        'role',
        'is_admin',
        'is_featured',
        'available',
        'socials',
        'gear',
        'tags',
        'roles',
        'plan',
        'plan_type',
        'join_date',
        'completed_tests',
        'total_hours',
        'level',
    ];

    /**
     * The attributes that should be hidden for serialization.
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * The accessors to append to the model's array form.
     */
    protected $appends = ['stats', 'follower_count', 'following_count', 'track_count'];

    /**
     * Get the attributes that should be cast.
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password'          => 'hashed',
            'join_date'         => 'datetime',
            'completed_tests'   => 'integer',
            'total_hours'       => 'decimal:2',
            'is_admin'          => 'boolean',
            'is_featured'       => 'boolean',
            'available'         => 'boolean',
            'socials'           => 'array',
            'gear'              => 'array',
            'tags'              => 'array',
            'roles'             => 'array',
        ];
    }

    /**
     * Get the user's stats attribute.
     */
    public function getStatsAttribute(): array
    {
        return [
            'completedTests' => $this->completed_tests ?? 0,
            'totalHours'     => (float) ($this->total_hours ?? 0),
            'level'          => $this->level ?? '探索者',
        ];
    }

    /**
     * 追蹤者數量（暫為 tracks 數量，待 follows 表建立後替換）
     */
    public function getFollowerCountAttribute(): int
    {
        return 0; // TODO: 建立 follows 關聯表後實作
    }

    /**
     * 追蹤中數量
     */
    public function getFollowingCountAttribute(): int
    {
        return 0; // TODO: 建立 follows 關聯表後實作
    }

    /**
     * 作品數量
     */
    public function getTrackCountAttribute(): int
    {
        return $this->tracks()->count();
    }

    /**
     * 取得用戶的測驗結果
     */
    public function testResults()
    {
        return $this->hasMany(UserTestResult::class);
    }

    /**
     * 取得用戶的 MBTI 測驗記錄
     */
    public function mbtiTests()
    {
        return $this->testResults()->ofType('mbti')->latest();
    }

    /**
     * 取得用戶的音樂作品
     */
    public function tracks()
    {
        return $this->hasMany(Track::class);
    }

    /**
     * 判斷是否為管理員
     */
    public function isAdmin(): bool
    {
        return (bool) $this->is_admin;
    }

    /**
     * 判斷是否為音樂人
     */
    public function isMusician(): bool
    {
        return $this->role === 'musician';
    }
}

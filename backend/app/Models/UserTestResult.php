<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class UserTestResult extends Model
{
    /**
     * 資料表名稱
     */
    protected $table = 'user_test_result';

    /**
     * 可批量賦值的屬性
     */
    protected $fillable = [
        'user_id',
        'test_type',
        'test_title',
        'result',
        'score',
        'duration',
        'total_questions',
        'scores',
        'metadata',
        'emoji',
        'completed_at',
    ];

    /**
     * 屬性類型轉換
     */
    protected $casts = [
        'scores' => 'array',
        'metadata' => 'array',
        'duration' => 'integer',
        'total_questions' => 'integer',
        'completed_at' => 'datetime',
    ];

    /**
     * 追加到模型陣列形式的屬性
     */
    protected $appends = ['date', 'duration_text'];

    /**
     * 取得測驗所屬的用戶
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * 取得格式化的日期（配合前端顯示）
     */
    public function getDateAttribute(): string
    {
        return $this->completed_at->format('Y-m-d');
    }

    /**
     * 取得格式化的用時（配合前端顯示）
     */
    public function getDurationTextAttribute(): string
    {
        if (!$this->duration) {
            return '';
        }
        return $this->duration . '分鐘';
    }

    /**
     * 查詢範圍：根據測驗類型篩選
     */
    public function scopeOfType($query, string $type)
    {
        return $query->where('test_type', $type);
    }

    /**
     * 查詢範圍：根據用戶篩選
     */
    public function scopeForUser($query, int $userId)
    {
        return $query->where('user_id', $userId);
    }

    /**
     * 查詢範圍：依完成時間排序
     */
    public function scopeLatest($query)
    {
        return $query->orderBy('completed_at', 'desc');
    }
}

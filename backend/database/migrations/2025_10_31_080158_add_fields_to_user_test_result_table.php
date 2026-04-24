<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('user_test_result', function (Blueprint $table) {
            // 用戶關聯
            $table->foreignId('user_id')->after('id')->constrained()->onDelete('cascade');

            // 測驗基本資訊
            $table->string('test_type')->after('user_id')->comment('測驗類型: mbti, iq, horoscope, personality 等');
            $table->string('test_title')->nullable()->after('test_type')->comment('測驗標題');
            $table->string('result')->after('test_title')->comment('測驗結果: ENFP, IQ 125 等');

            // 測驗分數與統計
            $table->string('score')->nullable()->after('result')->comment('總分/得分');
            $table->integer('duration')->nullable()->after('score')->comment('用時（分鐘）');
            $table->integer('total_questions')->nullable()->after('duration')->comment('總題數');

            // JSON 數據
            $table->json('scores')->nullable()->after('total_questions')->comment('詳細分數 (MBTI 各維度分數等)');
            $table->json('metadata')->nullable()->after('scores')->comment('額外數據（用於未來擴展）');

            // UI 相關
            $table->string('emoji', 10)->nullable()->after('metadata')->comment('圖標');

            // 完成時間
            $table->timestamp('completed_at')->after('emoji')->comment('完成時間');

            // 索引
            $table->index(['user_id', 'test_type']);
            $table->index('completed_at');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('user_test_result', function (Blueprint $table) {
            $table->dropForeign(['user_id']);
            $table->dropIndex(['user_id', 'test_type']);
            $table->dropIndex(['completed_at']);

            $table->dropColumn([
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
                'completed_at'
            ]);
        });
    }
};

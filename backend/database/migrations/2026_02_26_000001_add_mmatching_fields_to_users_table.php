<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     * 新增 Mmatching 音樂媒合平台所需的使用者欄位
     */
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            // 使用者名稱 (唯一)
            $table->string('username')->unique()->nullable()->after('name');

            // 使用者角色：musician（音樂人）| client（客戶）| admin（管理員）
            $table->string('role')->default('musician')->after('username');

            // 是否為管理員
            $table->boolean('is_admin')->default(false)->after('role');

            // 是否為精選音樂人（首頁顯示）
            $table->boolean('is_featured')->default(false)->after('is_admin');

            // 接案狀態
            $table->boolean('available')->default(true)->after('is_featured');

            // 個人簡介
            $table->text('bio')->nullable()->after('available');

            // 個人橫幅圖片 URL
            $table->string('banner')->nullable()->after('bio');

            // 地區
            $table->string('location')->nullable()->after('banner');

            // 社群連結（JSON）
            $table->json('socials')->nullable()->after('location');

            // 器材列表（JSON）
            $table->json('gear')->nullable()->after('socials');

            // 專業標籤（JSON）
            $table->json('tags')->nullable()->after('gear');

            // 專業角色（JSON，e.g. ["音樂製作人", "混音師"]）
            $table->json('roles')->nullable()->after('tags');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn([
                'username',
                'role',
                'is_admin',
                'is_featured',
                'available',
                'bio',
                'banner',
                'location',
                'socials',
                'gear',
                'tags',
                'roles',
            ]);
        });
    }
};

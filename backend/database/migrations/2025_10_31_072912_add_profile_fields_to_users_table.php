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
        Schema::table('users', function (Blueprint $table) {
            $table->string('plan')->default('免費會員')->after('avatar');
            $table->string('plan_type')->default('free')->after('plan');
            $table->timestamp('join_date')->nullable()->after('plan_type');
            $table->integer('completed_tests')->default(0)->after('join_date');
            $table->decimal('total_hours', 8, 2)->default(0)->after('completed_tests');
            $table->string('level')->default('探索者')->after('total_hours');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn([
                'plan',
                'plan_type',
                'join_date',
                'completed_tests',
                'total_hours',
                'level'
            ]);
        });
    }
};

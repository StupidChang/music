<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\UserTestResult;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class UserTestResultSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // 取得第一個用戶（如果沒有用戶，請先創建）
        $user = User::first();

        if (!$user) {
            $this->command->warn('沒有找到用戶，請先創建用戶！');
            return;
        }

        // 創建 MBTI 測驗記錄
        $mbtiTests = [
            [
                'user_id' => $user->id,
                'test_type' => 'mbti',
                'test_title' => 'MBTI 人格測驗',
                'result' => 'ENFP',
                'duration' => 12,
                'total_questions' => 60,
                'scores' => [
                    'E' => 72,
                    'N' => 85,
                    'F' => 68,
                    'P' => 79
                ],
                'emoji' => '🌈',
                'completed_at' => now()->subMonths(0)->subDays(12),
            ],
            [
                'user_id' => $user->id,
                'test_type' => 'mbti',
                'test_title' => 'MBTI 人格測驗',
                'result' => 'ENFJ',
                'duration' => 15,
                'total_questions' => 60,
                'scores' => [
                    'E' => 75,
                    'N' => 82,
                    'F' => 71,
                    'J' => 63
                ],
                'emoji' => '🌟',
                'completed_at' => now()->subMonths(4)->subDays(15),
            ],
            [
                'user_id' => $user->id,
                'test_type' => 'mbti',
                'test_title' => 'MBTI 人格測驗',
                'result' => 'INFP',
                'duration' => 18,
                'total_questions' => 60,
                'scores' => [
                    'I' => 58,
                    'N' => 88,
                    'F' => 76,
                    'P' => 84
                ],
                'emoji' => '🌸',
                'completed_at' => now()->subMonths(7)->subDays(20),
            ],
        ];

        foreach ($mbtiTests as $test) {
            UserTestResult::create($test);
        }

        // 創建其他測驗記錄
        $otherTests = [
            [
                'user_id' => $user->id,
                'test_type' => 'iq',
                'test_title' => '智商測驗',
                'result' => 'IQ 125',
                'score' => '125',
                'duration' => 8,
                'emoji' => '⚡',
                'completed_at' => now()->subMonths(0)->subDays(13),
            ],
            [
                'user_id' => $user->id,
                'test_type' => 'horoscope',
                'test_title' => '星座分析',
                'result' => '獅子座',
                'score' => '完成',
                'duration' => 3,
                'emoji' => '⭐',
                'completed_at' => now()->subMonths(0)->subDays(14),
            ],
            [
                'user_id' => $user->id,
                'test_type' => 'personality',
                'test_title' => '九型人格測驗',
                'result' => '第7型 - 享樂主義者',
                'score' => '完成',
                'duration' => 10,
                'emoji' => '🎭',
                'completed_at' => now()->subMonths(1)->subDays(5),
            ],
        ];

        foreach ($otherTests as $test) {
            UserTestResult::create($test);
        }

        $this->command->info('測驗記錄創建成功！');
    }
}

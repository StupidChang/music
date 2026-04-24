<?php

namespace Database\Seeders;

use App\Models\Plugin;
use Illuminate\Database\Seeder;

class PluginSeeder extends Seeder
{
    public function run(): void
    {
        $plugins = [
            [
                'name' => 'Kontakt 7',
                'brand' => 'Native Instruments',
                'category' => '取樣器',
                'description' => '業界標準的取樣器，擁有龐大的音色庫生態系統，幾乎涵蓋所有樂器類型。',
                'features' => ['超過1000個專業音色庫', '強大的腳本引擎', '支援多格式取樣', '內建效果鏈'],
                'rating' => 4.8,
                'likes_count' => 456,
                'comments_count' => 38,
                'bookmarks_count' => 234,
            ],
            [
                'name' => 'Omnisphere',
                'brand' => 'Spectrasonics',
                'category' => '合成器',
                'description' => '功能最全面的軟體合成器之一，結合取樣和合成，音色種類幾乎無限。',
                'features' => ['14000+種音色', '硬體合成器整合', '多引擎合成', 'Steam引擎音源庫'],
                'rating' => 4.9,
                'likes_count' => 534,
                'comments_count' => 45,
                'bookmarks_count' => 312,
            ],
            [
                'name' => 'V Collection',
                'brand' => 'Arturia',
                'category' => '合成器',
                'description' => '收錄30+款經典合成器的完整復刻集合，從Minimoog到DX7一次擁有。',
                'features' => ['30+款經典合成器', '精確的硬體模擬', '現代界面設計', 'TAE音訊引擎'],
                'rating' => 4.7,
                'likes_count' => 389,
                'comments_count' => 31,
                'bookmarks_count' => 198,
            ],
            [
                'name' => 'Pro-Q 3',
                'brand' => 'FabFilter',
                'category' => '效果器',
                'description' => '業界最受推崇的參數等化器，直覺的介面配合強大的分析功能。',
                'features' => ['24個EQ頻段', '動態EQ功能', '頻譜分析', '零延遲模式'],
                'rating' => 4.9,
                'likes_count' => 612,
                'comments_count' => 52,
                'bookmarks_count' => 345,
            ],
            [
                'name' => 'BBC Symphony Orchestra',
                'brand' => 'Spitfire Audio',
                'category' => '管弦樂',
                'description' => '與BBC合作錄製的頂級管弦樂音色庫，在Abbey Road Studios完成錄製。',
                'features' => ['完整管弦樂編制', 'Abbey Road錄音', '多種麥克風位置', 'Spitfire Player界面'],
                'rating' => 4.8,
                'likes_count' => 423,
                'comments_count' => 36,
                'bookmarks_count' => 267,
            ],
            [
                'name' => 'Superior Drummer 3',
                'brand' => 'Toontrack',
                'category' => '鼓組',
                'description' => '最專業的虛擬鼓組音源，提供極度真實的打擊聲音和強大的混音引擎。',
                'features' => ['230GB音色庫', '智能鼓組佈局', '內建混音台', 'MIDI鼓譜庫'],
                'rating' => 4.7,
                'likes_count' => 312,
                'comments_count' => 27,
                'bookmarks_count' => 178,
            ],
            [
                'name' => 'Ozone 10',
                'brand' => 'iZotope',
                'category' => '母帶處理',
                'description' => '業界標準的母帶處理套件，AI輔助的智能母帶功能讓製作更高效。',
                'features' => ['AI智能母帶', '頻譜塑形', '立體聲展開', '響度控制'],
                'rating' => 4.6,
                'likes_count' => 278,
                'comments_count' => 23,
                'bookmarks_count' => 156,
            ],
            [
                'name' => 'H-Reverb',
                'brand' => 'Waves',
                'category' => '效果器',
                'description' => '基於FIR技術的混響效果器，提供極度自然的空間感和細膩的尾音。',
                'features' => ['FIR混響技術', '長達10秒混響', '完整參數控制', '低延遲模式'],
                'rating' => 4.5,
                'likes_count' => 198,
                'comments_count' => 16,
                'bookmarks_count' => 98,
            ],
        ];

        foreach ($plugins as $data) {
            Plugin::create($data);
        }
    }
}

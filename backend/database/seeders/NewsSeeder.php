<?php

namespace Database\Seeders;

use App\Models\News;
use Illuminate\Database\Seeder;

class NewsSeeder extends Seeder
{
    public function run(): void
    {
        $news = [
            ['title' => '歡迎來到 Sonic Archive', 'summary' => '我們正式上線，歡迎所有音樂人加入這個平台。', 'category' => '網站公告', 'published_at' => now()->subDays(30)],
            ['title' => '新增 100+ 樂器評測', 'summary' => '本次更新新增超過百款樂器的詳細評測與規格資料。', 'category' => '產品更新', 'published_at' => now()->subDays(25)],
            ['title' => '創作者分享會即將開始', 'summary' => '下週六將舉辦線上創作者交流分享活動，歡迎報名。', 'category' => '社群活動', 'published_at' => now()->subDays(20)],
            ['title' => '音源插件資料庫大更新', 'summary' => '音源分類新增效果器與母帶處理類別，資料更完整。', 'category' => '產品更新', 'published_at' => now()->subDays(18)],
            ['title' => '會員系統正式啟用', 'summary' => '現在可以收藏喜愛的樂器與音源，並上傳自己的作品。', 'category' => '網站公告', 'published_at' => now()->subDays(15)],
            ['title' => '黑色星期五優惠情報整理', 'summary' => '整理各大音樂軟體品牌的年度最大折扣活動資訊。', 'category' => '社群活動', 'published_at' => now()->subDays(10)],
            ['title' => '線上工作坊：MIDI 編曲入門', 'summary' => '適合初學者的 MIDI 編曲線上課程，免費參加。', 'category' => '社群活動', 'published_at' => now()->subDays(7)],
            ['title' => '精選創作者計劃啟動', 'summary' => '開放申請平台認證創作者，享有專屬展示版面。', 'category' => '網站公告', 'published_at' => now()->subDays(5)],
            ['title' => '復古合成器專題報導', 'summary' => '深度探討 70-90 年代經典合成器的歷史與影響力。', 'category' => '產品更新', 'published_at' => now()->subDays(2)],
        ];

        foreach ($news as $data) {
            News::create($data);
        }
    }
}

<?php

namespace Database\Seeders;

use App\Models\Instrument;
use Illuminate\Database\Seeder;

class InstrumentSeeder extends Seeder
{
    public function run(): void
    {
        $instruments = [
            [
                'name' => 'Stratocaster',
                'brand' => 'Fender',
                'category' => '吉他',
                'description' => '世界上最具代表性的電吉他之一，以其清脆明亮的音色和舒適的演奏性著稱。',
                'specs' => ['琴身材質: 白蠟木', '琴頸材質: 楓木', '指板材質: 玫瑰木', '拾音器: SSS', '顫音系統: 同步顫音'],
                'rating' => 4.8,
                'likes_count' => 342,
                'comments_count' => 28,
                'bookmarks_count' => 156,
            ],
            [
                'name' => 'Les Paul Standard',
                'brand' => 'Gibson',
                'category' => '吉他',
                'description' => '厚實溫暖的音色，搭配雙線圈拾音器，是搖滾與藍調的經典選擇。',
                'specs' => ['琴身材質: 桃花心木+楓木', '琴頸材質: 桃花心木', '指板材質: 玫瑰木', '拾音器: HH'],
                'rating' => 4.7,
                'likes_count' => 289,
                'comments_count' => 22,
                'bookmarks_count' => 134,
            ],
            [
                'name' => 'Precision Bass',
                'brand' => 'Fender',
                'category' => '貝斯',
                'description' => '定義了現代電貝斯的聲音，穩定紮實的低頻是各類音樂風格的基礎。',
                'specs' => ['琴身材質: 白蠟木', '拾音器: 單線圈分裂式', '琴弦數: 4弦'],
                'rating' => 4.6,
                'likes_count' => 198,
                'comments_count' => 15,
                'bookmarks_count' => 87,
            ],
            [
                'name' => 'Juno-106',
                'brand' => 'Roland',
                'category' => '合成器',
                'description' => '80年代最受歡迎的多音色合成器，溫暖的音色至今仍廣泛應用於流行與電子音樂。',
                'specs' => ['音源: 模擬', '音色數: 6', '鍵盤: 61鍵', 'MIDI: 有'],
                'rating' => 4.9,
                'likes_count' => 412,
                'comments_count' => 35,
                'bookmarks_count' => 221,
            ],
            [
                'name' => 'Minimoog',
                'brand' => 'Moog',
                'category' => '合成器',
                'description' => '史上最具影響力的單音合成器，厚實的低頻和鮮明的音色令人難以忘懷。',
                'specs' => ['音源: 模擬減法合成', '音色數: 1（單音）', '鍵盤: 44鍵'],
                'rating' => 4.9,
                'likes_count' => 387,
                'comments_count' => 31,
                'bookmarks_count' => 198,
            ],
            [
                'name' => 'CFX Concert Grand',
                'brand' => 'Yamaha',
                'category' => '鍵盤',
                'description' => 'Yamaha 旗艦演奏會鋼琴，擁有極致的動態表現和清澈透亮的音色。',
                'specs' => ['琴鍵數: 88鍵', '琴鍵: 象牙模擬', '踏板: 三踏板'],
                'rating' => 4.8,
                'likes_count' => 256,
                'comments_count' => 19,
                'bookmarks_count' => 112,
            ],
            [
                'name' => 'TR-808',
                'brand' => 'Roland',
                'category' => '鼓組',
                'description' => '定義了Hip-Hop、電子舞曲和流行音樂的打擊聲音，標誌性的底鼓和嗶嗶聲無可取代。',
                'specs' => ['音源: 模擬', '音軌數: 16', '步進器: 32步'],
                'rating' => 4.9,
                'likes_count' => 523,
                'comments_count' => 47,
                'bookmarks_count' => 289,
            ],
            [
                'name' => 'Maschine MK3',
                'brand' => 'Native Instruments',
                'category' => '鼓組',
                'description' => '強大的打擊墊控制器與音樂製作系統，結合硬體手感與軟體靈活性。',
                'specs' => ['打擊墊: 16個', '顯示: 彩色螢幕', '連接: USB', 'DAW整合: 完整支援'],
                'rating' => 4.6,
                'likes_count' => 178,
                'comments_count' => 14,
                'bookmarks_count' => 89,
            ],
        ];

        foreach ($instruments as $data) {
            Instrument::create($data);
        }
    }
}

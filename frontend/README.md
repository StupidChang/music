# Mmatching - 音樂人才媒合平台

連結音樂人才、製作人、錄音師與客戶的專業媒合平台。

## 特色功能

### 核心功能
- **樂器總覽** - 瀏覽各大樂器品牌，依品牌或類型篩選
- **音源總覽** - 探索音源插件與軟體，找到你需要的聲音
- **個人頁面** - 音樂人名片風格的個人展示頁
- **評論系統** - 使用者可留言、按讚、倒讚、收藏
- **後台管理** - 管理員專用的內容管理系統

### 使用者功能
- 頭像上傳與更換
- 編輯個人資料、標籤
- 上傳音樂作品（前端介面+API接口預留）
- 收藏喜愛的樂器和音源
- 查看其他使用者資料（Popover預覽）

### 介面特色
- 杏仁色與黑金色配色主題
- 卡片/表格雙視圖切換
- 響應式設計
- 直覺的使用者體驗

## 技術架構

- **框架**: Nuxt 4.2.1
- **UI 庫**: Nuxt UI 4.2.1
- **語言**: TypeScript
- **樣式**: Tailwind CSS
- **圖示**: Lucide Icons

## 專案結構

```
app/
├── pages/
│   ├── index.vue              # 首頁
│   ├── profile.vue            # 個人頁面
│   ├── instruments.vue        # 樂器總覽
│   ├── instruments/[id].vue   # 樂器詳細頁
│   ├── plugins.vue            # 音源總覽
│   ├── plugins/[id].vue       # 音源詳細頁
│   └── admin.vue              # 後台管理
├── components/
│   ├── Navbar.vue             # 導航欄（含下拉選單）
│   ├── UserAvatar.vue         # 使用者頭像（含Popover）
│   └── Footer.vue             # 頁尾
└── assets/
    └── css/
        └── main.css           # 自訂配色主題
```

## 配色主題

### 杏仁色系
- Primary: #ddc9ad
- Light: #f5ede0
- Dark: #35271f

### 黑金色系
- Primary: #b09d83
- Light: #f0ede7
- Dark: #2b231c

### 背景色
- Base: #1a1510
- Dark: #0f0b08
- Darker: #0a0705

## 安裝與執行

安裝相依套件：

```bash
npm install
```

啟動開發伺服器（http://localhost:3000）：

```bash
npm run dev
```

建置正式環境：

```bash
npm run build
```

預覽正式環境：

```bash
npm run preview
```

## API 接口說明

目前所有資料為 Mock Data，實際開發時需要實作以下 API：

### 使用者相關
- `GET /api/users/:id` - 取得使用者資料
- `PUT /api/users/:id` - 更新使用者資料
- `POST /api/users/:id/avatar` - 上傳頭像
- `POST /api/users/:id/tracks` - 上傳音樂作品

### 樂器相關
- `GET /api/instruments` - 取得樂器列表
- `GET /api/instruments/:id` - 取得樂器詳情
- `POST /api/instruments/:id/like` - 按讚
- `POST /api/instruments/:id/bookmark` - 收藏
- `POST /api/instruments/:id/comments` - 新增評論

### 音源相關
- `GET /api/plugins` - 取得音源列表
- `GET /api/plugins/:id` - 取得音源詳情
- `POST /api/plugins/:id/like` - 按讚
- `POST /api/plugins/:id/bookmark` - 收藏
- `POST /api/plugins/:id/comments` - 新增評論

### 評論相關
- `PUT /api/comments/:id/like` - 評論按讚
- `PUT /api/comments/:id/dislike` - 評論倒讚

## 待實作功能

- [ ] 後端 API 整合
- [ ] 使用者認證系統
- [ ] 檔案上傳實作（頭像、音樂作品）
- [ ] 搜尋功能優化
- [ ] 分頁功能
- [ ] 排序功能
- [ ] 通知系統
- [ ] 社交分享功能

## 開發注意事項

1. 所有使用者互動功能目前使用 console.log 標記待實作
2. 圖片使用 dicebear API 生成範例頭像
3. 配色使用 CSS 變數定義在 `assets/css/main.css`
4. 組件使用 Nuxt UI 的 composable 與元件

## 授權

Private

# Tailwind CSS Grid/Flex 系統指南

## 📌 Bootstrap vs Tailwind 核心概念

### Bootstrap 的 Row/Col 系統
```html
<div class="container">
  <div class="row">
    <div class="col-6">左邊 50%</div>
    <div class="col-6">右邊 50%</div>
  </div>
</div>
```

### Tailwind 有兩種方式實現

## 方法 1️⃣: Flexbox (最接近 Bootstrap)

```html
<div class="max-w-7xl mx-auto">
  <div class="flex flex-wrap -mx-4">
    <div class="w-1/2 px-4">左邊 50%</div>
    <div class="w-1/2 px-4">右邊 50%</div>
  </div>
</div>
```

## 方法 2️⃣: CSS Grid (推薦，更簡潔)

```html
<div class="max-w-7xl mx-auto">
  <div class="grid grid-cols-2 gap-4">
    <div>左邊 50%</div>
    <div>右邊 50%</div>
  </div>
</div>
```

---

## 🎯 快速對照表

### Bootstrap → Tailwind (Flexbox 方式)

| Bootstrap | Tailwind Flexbox | 說明 |
|-----------|------------------|------|
| `container` | `max-w-7xl mx-auto px-4` | 容器 |
| `row` | `flex flex-wrap -mx-4` | 行 |
| `col-12` | `w-full px-4` | 100% 寬度 |
| `col-6` | `w-1/2 px-4` | 50% 寬度 |
| `col-4` | `w-1/3 px-4` | 33.33% 寬度 |
| `col-3` | `w-1/4 px-4` | 25% 寬度 |
| `col-8` | `w-2/3 px-4` | 66.67% 寬度 |
| `col-md-6` | `md:w-1/2 px-4` | 中等螢幕 50% |
| `col-lg-4` | `lg:w-1/3 px-4` | 大螢幕 33.33% |

### Bootstrap → Tailwind (Grid 方式) ⭐推薦

| Bootstrap | Tailwind Grid | 說明 |
|-----------|---------------|------|
| `row` + `col-*` | `grid grid-cols-12 gap-4` | 12 欄格線 |
| `col-6` | `col-span-6` | 佔據 6 欄 |
| `col-4` | `col-span-4` | 佔據 4 欄 |
| `col-3` | `col-span-3` | 佔據 3 欄 |
| `col-md-6` | `md:col-span-6` | 響應式 |

---

## 📝 實用範例

### 範例 1: 兩欄佈局 (50/50)

#### Bootstrap
```html
<div class="container">
  <div class="row">
    <div class="col-6">左側內容</div>
    <div class="col-6">右側內容</div>
  </div>
</div>
```

#### Tailwind - Flexbox
```html
<div class="max-w-7xl mx-auto px-4">
  <div class="flex flex-wrap -mx-4">
    <div class="w-1/2 px-4">左側內容</div>
    <div class="w-1/2 px-4">右側內容</div>
  </div>
</div>
```

#### Tailwind - Grid ⭐ 最簡單
```html
<div class="max-w-7xl mx-auto px-4">
  <div class="grid grid-cols-2 gap-4">
    <div>左側內容</div>
    <div>右側內容</div>
  </div>
</div>
```

---

### 範例 2: 三欄佈局 (33/33/33)

#### Bootstrap
```html
<div class="row">
  <div class="col-4">第一欄</div>
  <div class="col-4">第二欄</div>
  <div class="col-4">第三欄</div>
</div>
```

#### Tailwind - Grid ⭐
```html
<div class="grid grid-cols-3 gap-4">
  <div>第一欄</div>
  <div>第二欄</div>
  <div>第三欄</div>
</div>
```

---

### 範例 3: 響應式佈局 (手機 1 欄，平板 2 欄，桌機 4 欄)

#### Bootstrap
```html
<div class="row">
  <div class="col-12 col-md-6 col-lg-3">項目 1</div>
  <div class="col-12 col-md-6 col-lg-3">項目 2</div>
  <div class="col-12 col-md-6 col-lg-3">項目 3</div>
  <div class="col-12 col-md-6 col-lg-3">項目 4</div>
</div>
```

#### Tailwind - Grid ⭐ 超簡潔
```html
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
  <div>項目 1</div>
  <div>項目 2</div>
  <div>項目 3</div>
  <div>項目 4</div>
</div>
```

---

### 範例 4: 不等寬佈局 (sidebar + main content)

#### Bootstrap
```html
<div class="row">
  <div class="col-3">側邊欄 25%</div>
  <div class="col-9">主要內容 75%</div>
</div>
```

#### Tailwind - Flexbox
```html
<div class="flex gap-4">
  <div class="w-1/4">側邊欄 25%</div>
  <div class="w-3/4">主要內容 75%</div>
</div>
```

#### Tailwind - Grid ⭐
```html
<div class="grid grid-cols-4 gap-4">
  <div class="col-span-1">側邊欄 25%</div>
  <div class="col-span-3">主要內容 75%</div>
</div>
```

---

### 範例 5: 卡片網格（常用於商品列表）

#### Bootstrap
```html
<div class="row">
  <div class="col-md-4" v-for="item in items">
    <div class="card">卡片內容</div>
  </div>
</div>
```

#### Tailwind - Grid ⭐ 最佳方案
```html
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
  <div v-for="item in items" class="bg-white rounded-lg shadow p-4">
    卡片內容
  </div>
</div>
```

---

## 🎨 完整頁面佈局範例

```vue
<template>
  <div class="min-h-screen bg-gray-50">
    <!-- Container -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">

      <!-- Header Section -->
      <div class="grid grid-cols-1 md:grid-cols-2 gap-8 mb-12">
        <div class="bg-white p-6 rounded-lg shadow">
          <h2 class="text-2xl font-bold mb-4">標題 1</h2>
          <p>內容...</p>
        </div>
        <div class="bg-white p-6 rounded-lg shadow">
          <h2 class="text-2xl font-bold mb-4">標題 2</h2>
          <p>內容...</p>
        </div>
      </div>

      <!-- Main Content: Sidebar + Content -->
      <div class="grid grid-cols-1 lg:grid-cols-4 gap-8 mb-12">
        <!-- Sidebar (25%) -->
        <div class="lg:col-span-1 bg-white p-6 rounded-lg shadow">
          <h3 class="font-bold mb-4">側邊欄</h3>
          <ul class="space-y-2">
            <li>選項 1</li>
            <li>選項 2</li>
            <li>選項 3</li>
          </ul>
        </div>

        <!-- Main Content (75%) -->
        <div class="lg:col-span-3 bg-white p-6 rounded-lg shadow">
          <h3 class="text-xl font-bold mb-4">主要內容</h3>
          <p>這裡是主要內容區域...</p>
        </div>
      </div>

      <!-- Card Grid -->
      <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
        <div v-for="n in 8" :key="n" class="bg-white rounded-lg shadow overflow-hidden">
          <div class="aspect-video bg-gray-200"></div>
          <div class="p-4">
            <h4 class="font-bold">卡片 {{ n }}</h4>
            <p class="text-sm text-gray-600">描述文字</p>
          </div>
        </div>
      </div>

    </div>
  </div>
</template>
```

---

## 🔧 常用的 Grid 類別

### 定義欄數
- `grid-cols-1` - 1 欄
- `grid-cols-2` - 2 欄
- `grid-cols-3` - 3 欄
- `grid-cols-4` - 4 欄
- `grid-cols-12` - 12 欄（像 Bootstrap）

### 響應式
- `grid-cols-1 md:grid-cols-2 lg:grid-cols-4` - 手機 1 欄、平板 2 欄、桌機 4 欄

### 佔據欄位
- `col-span-1` - 佔 1 欄
- `col-span-2` - 佔 2 欄
- `col-span-6` - 佔 6 欄
- `col-span-full` - 佔滿整行

### 間距
- `gap-4` - 所有方向間距 1rem
- `gap-x-4` - 水平間距
- `gap-y-4` - 垂直間距
- `gap-6` - 間距 1.5rem

---

## 💡 最佳實踐建議

### ✅ 推薦使用 Grid（簡潔、現代）
```html
<div class="grid grid-cols-3 gap-4">
  <div>項目</div>
  <div>項目</div>
  <div>項目</div>
</div>
```

### ⚠️ Flexbox 適用場景
- 需要項目自動換行且寬度不固定
- 需要垂直置中對齊
- 單行佈局

```html
<div class="flex items-center gap-4">
  <div>Logo</div>
  <div class="flex-1">搜尋欄</div>
  <div>按鈕</div>
</div>
```

---

## 🎯 快速起始模板

### 基本頁面模板
```vue
<template>
  <div class="min-h-screen bg-gray-50">
    <!-- 容器 -->
    <div class="max-w-7xl mx-auto px-4 py-8">

      <!-- 兩欄佈局 -->
      <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
        <div class="bg-white p-6 rounded-lg shadow">
          左側內容
        </div>
        <div class="bg-white p-6 rounded-lg shadow">
          右側內容
        </div>
      </div>

    </div>
  </div>
</template>
```

### 商品/卡片網格模板
```vue
<template>
  <div class="max-w-7xl mx-auto px-4 py-8">
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
      <div v-for="item in items" :key="item.id"
           class="bg-white rounded-lg shadow hover:shadow-lg transition">
        <!-- 卡片內容 -->
      </div>
    </div>
  </div>
</template>
```

---

## 📱 響應式斷點對照

| Tailwind | 最小寬度 | 相當於 Bootstrap |
|----------|---------|-----------------|
| (預設) | 0px | xs (extra small) |
| `sm:` | 640px | sm (small) |
| `md:` | 768px | md (medium) |
| `lg:` | 1024px | lg (large) |
| `xl:` | 1280px | xl (extra large) |
| `2xl:` | 1536px | xxl |

---

## ✨ 總結

1. **Grid 是首選**：語法更簡潔，功能更強大
2. **Flexbox 作為輔助**：用於需要靈活排列的場景
3. **不需要 row/col 的概念**：直接用 `grid grid-cols-*` 即可
4. **響應式超簡單**：`grid-cols-1 md:grid-cols-2 lg:grid-cols-4`

**從今天開始，忘掉 row/col，擁抱 Grid！** 🚀

# Sonic Archive 設計系統指南

## 配色方案

### 主要顏色
- **Almond** (`#f5f0ec`) - 淺杏仁色，用於主背景和淺色文字
- **Gold** (`#cbbbae`) - 金色，用於裝飾、強調和hover狀態
- **Leather** (`#5e3f2d`) - 皮革棕，用於主要文字和次要背景  
- **Charcoal** (`#3a332d`) - 深炭色，用於深色背景和強調元素

### CSS 變數使用
```css
background-color: var(--color-almond);
color: var(--color-leather);
border-color: var(--color-gold);
```

## 字體系統

- **Sans-serif**: Inter - 用於正文和按鈕
- **Serif**: Cormorant Garamond - 用於標題和品牌名稱（斜體效果）

### 使用方式
```html
<h1 class="font-serif italic">Sonic Archive</h1>
<p class="font-sans">Regular text</p>
```

## 特殊效果

### 圖片灰階過渡
```html
<div class="group">
  <img class="grayscale-hover" src="..." />
</div>
```
圖片預設灰階，hover時顯示彩色並微微放大

### 懸停縮放效果
```html
<div class="hover-scale">...</div>
```

### 懸停提升效果
```html
<div class="hover-lift">...</div>
```

### 淡入動畫
```html
<div class="animate-fade-in">...</div>
```

## 組件樣式

### 按鈕

**Primary Button**
```html
<button class="btn-primary">Click me</button>
```

**Secondary Button**
```html
<button class="btn-secondary">Click me</button>
```

**Gold Button**
```html
<button class="btn-gold">Click me</button>
```

### 卡片
```html
<div class="card">...</div>
<!-- 或 -->
<div class="card-almond">...</div>
```

### 表格
```html
<thead class="table-header">...</thead>
<tr class="table-row">...</tr>
```

## 下拉選單

需要配合 CSS 的 `.dropdown-content` 類別：

```html
<div class="group relative">
  <span>Menu</span>
  <div class="dropdown-content">
    <a href="#">Item 1</a>
    <a href="#">Item 2</a>
  </div>
</div>
```

## 文字樣式

### 字間距工具類
- `uppercase-wide` - letter-spacing: 0.15em
- `uppercase-wider` - letter-spacing: 0.2em
- `uppercase-widest` - letter-spacing: 0.4em

### 標題裝飾線
```html
<div class="title-border pb-4">
  <h2>Title</h2>
</div>
```

## 響應式設計

Hero 標題會根據螢幕大小自動調整：
- 手機: 2.5rem
- 平板: 4rem
- 桌面: 6rem

使用 `hero-title` 類別即可自動套用

## 陰影效果

```html
<div class="shadow-custom">...</div>
<div class="shadow-custom-lg">...</div>
```

## Popover 樣式

```html
<div class="popover">
  <!-- Popover content -->
</div>
```

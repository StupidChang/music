<template>
  <div class="min-h-screen bg-almond animate-fade-in">
    <div class="bg-white border-b border-stone-300 pt-20 pb-8 px-6">
      <div class="max-w-3xl mx-auto">
        <h1 class="text-3xl font-bold text-charcoal mb-1">版權聲明</h1>
        <p class="text-sm text-stone-400">最後更新：2025 年 3 月</p>
      </div>
    </div>
    <div class="max-w-3xl mx-auto px-6 py-10">
      <div class="bg-white rounded-2xl border border-stone-300 shadow-sm p-8 prose-content space-y-8">

        <section>
          <h2>1. 平台著作權</h2>
          <p>本網站（Mmatching）的設計、介面、程式碼、文字內容、標誌及商標，均受著作權法保護，版權歸 Mmatching 所有。未經書面授權，不得擅自複製、轉載、修改或散佈本平台的任何內容。</p>
        </section>

        <section>
          <h2>2. 用戶內容著作權</h2>
          <p>用戶上傳至本平台的音樂作品、圖片、文字等內容，著作權歸原始創作者（即用戶）所有。本平台不主張對用戶內容的所有權。</p>
          <p>用戶上傳內容即表示授予本平台非獨家授權，以在必要範圍內使用、展示及推廣該內容（例如：在搜尋結果中顯示封面圖、在推薦頁面中展示作品）。此授權不影響您對自身作品的所有權。</p>
        </section>

        <section>
          <h2>3. 第三方內容</h2>
          <p>本平台可能包含第三方提供的內容或連結，這些內容的著作權歸各自的所有者所有。本平台不對第三方內容負責，亦不代表背書其觀點。</p>
        </section>

        <section>
          <h2>4. 著作權侵害申訴</h2>
          <p>若您認為本平台上的某些內容侵犯了您的著作權，請依照以下步驟提出申訴：</p>
          <ul>
            <li>說明被侵權的著作內容及其著作權歸屬</li>
            <li>指出平台上涉嫌侵權的內容位置（URL）</li>
            <li>提供您的聯絡資訊</li>
            <li>聲明您確信該使用並未獲得授權</li>
          </ul>
          <p>請將申訴寄送至：<strong>dmca@mmatching.tw</strong></p>
          <p>收到有效申訴後，我們將在合理時間內處理，必要時下架相關內容。</p>
        </section>

        <section>
          <h2>5. 開源軟體聲明</h2>
          <p>本平台使用了以下開源軟體，感謝這些優秀的專案：</p>
          <ul>
            <li><strong>Nuxt.js</strong> — MIT License</li>
            <li><strong>Vue.js</strong> — MIT License</li>
            <li><strong>Tailwind CSS</strong> — MIT License</li>
            <li><strong>Laravel</strong> — MIT License</li>
            <li><strong>Lucide Icons</strong> — ISC License</li>
          </ul>
        </section>

        <section>
          <h2>6. 商標</h2>
          <p>「Mmatching」名稱及標誌為本平台的商標。未經授權不得將其用於任何商業目的或可能造成混淆的方式。</p>
        </section>

        <section>
          <h2>7. 聯絡我們</h2>
          <p>若您對本版權聲明有任何疑問，請聯絡：<strong>legal@mmatching.tw</strong></p>
        </section>

      </div>
    </div>
  </div>
</template>

<script setup lang="ts">
useHead({ title: '版權聲明 - Mmatching' })
</script>

<style scoped>
.text-charcoal { color: var(--color-charcoal); }
.prose-content h2 {
  font-size: 1.125rem;
  font-weight: 700;
  color: var(--color-charcoal);
  margin-bottom: 0.75rem;
  padding-bottom: 0.5rem;
  border-bottom: 1px solid #e7e5e4;
}
.prose-content p { font-size: 0.875rem; color: #57534e; line-height: 1.75; margin-bottom: 0.5rem; }
.prose-content ul { padding-left: 1.25rem; }
.prose-content li { font-size: 0.875rem; color: #57534e; line-height: 1.75; list-style-type: disc; }
.prose-content strong { color: var(--color-charcoal); }
</style>

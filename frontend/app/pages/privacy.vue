<template>
  <div class="min-h-screen bg-almond animate-fade-in">
    <div class="bg-white border-b border-stone-300 pt-20 pb-8 px-6">
      <div class="max-w-3xl mx-auto">
        <h1 class="text-3xl font-bold text-charcoal mb-1">隱私政策</h1>
        <p class="text-sm text-stone-400">最後更新：2025 年 3 月</p>
      </div>
    </div>
    <div class="max-w-3xl mx-auto px-6 py-10">
      <div class="bg-white rounded-2xl border border-stone-300 shadow-sm p-8 prose-content space-y-8">

        <section>
          <h2>1. 我們收集哪些資訊</h2>
          <p>當您使用 Mmatching 平台時，我們可能收集以下資訊：</p>
          <ul>
            <li><strong>帳號資訊：</strong>姓名、電子郵件、用戶名、大頭照、自我介紹</li>
            <li><strong>服務資料：</strong>您上傳的音樂作品、作品集、技能標籤、工作經歷</li>
            <li><strong>使用紀錄：</strong>頁面瀏覽記錄、搜尋關鍵字、互動行為（點讚、收藏）</li>
            <li><strong>裝置資訊：</strong>IP 位址、瀏覽器類型、作業系統</li>
            <li><strong>第三方登入：</strong>透過 Google 登入時，我們會取得您的公開個人資料（姓名、大頭照、電子郵件）</li>
          </ul>
        </section>

        <section>
          <h2>2. 如何使用您的資訊</h2>
          <p>我們使用收集的資訊用於：</p>
          <ul>
            <li>提供、維護和改善平台服務</li>
            <li>個人化您的使用體驗與推薦</li>
            <li>傳送服務通知、更新與行銷資訊（您可隨時取消訂閱）</li>
            <li>分析平台使用狀況以優化功能</li>
            <li>偵測並防範詐欺、濫用及安全威脅</li>
          </ul>
        </section>

        <section>
          <h2>3. 資訊分享</h2>
          <p>我們不會將您的個人資訊出售給第三方。以下情況下我們可能分享您的資訊：</p>
          <ul>
            <li><strong>公開個人資料：</strong>您在個人檔案中標記為公開的資訊，任何訪客均可瀏覽</li>
            <li><strong>服務提供商：</strong>Cloudflare（檔案儲存）、雲端主機服務提供商</li>
            <li><strong>法律要求：</strong>依法院命令或政府機關要求</li>
          </ul>
        </section>

        <section>
          <h2>4. 資料儲存與安全</h2>
          <p>您的個人資料及上傳的媒體檔案儲存於 Cloudflare R2 雲端儲存服務。我們採取合理的技術與管理措施保護您的資料，包括 HTTPS 加密傳輸、密碼雜湊加密（bcrypt）等。</p>
        </section>

        <section>
          <h2>5. Cookie 使用</h2>
          <p>我們使用 Cookie 維持登入狀態與分析使用行為。詳細說明請參閱我們的 <NuxtLink to="/cookie-policy" class="text-brand hover:underline">Cookie 政策</NuxtLink>。</p>
        </section>

        <section>
          <h2>6. 您的權利</h2>
          <p>您有權要求：</p>
          <ul>
            <li>查閱我們持有的您的個人資料</li>
            <li>更正不正確的個人資料</li>
            <li>刪除您的帳號及相關資料</li>
            <li>匯出您的資料</li>
          </ul>
          <p>如需行使上述權利，請透過下方聯絡方式與我們聯繫。</p>
        </section>

        <section>
          <h2>7. 聯絡我們</h2>
          <p>若您對本隱私政策有任何疑問，請聯絡：<strong>privacy@mmatching.tw</strong></p>
        </section>

      </div>
    </div>
  </div>
</template>

<script setup lang="ts">
useHead({ title: '隱私政策 - Mmatching' })
</script>

<style scoped>
.text-charcoal { color: var(--color-charcoal); }
.text-brand { color: var(--color-brand); }
.prose-content h2 {
  font-size: 1.125rem;
  font-weight: 700;
  color: var(--color-charcoal);
  margin-bottom: 0.75rem;
  padding-bottom: 0.5rem;
  border-bottom: 1px solid #e7e5e4;
}
.prose-content p { font-size: 0.875rem; color: #57534e; line-height: 1.75; }
.prose-content ul { padding-left: 1.25rem; }
.prose-content li { font-size: 0.875rem; color: #57534e; line-height: 1.75; list-style-type: disc; }
.prose-content strong { color: var(--color-charcoal); }
</style>

<template>
  <div class="min-h-screen bg-almond animate-fade-in">
    <div class="bg-white border-b border-stone-300 pt-20 pb-8 px-6">
      <div class="max-w-3xl mx-auto">
        <h1 class="text-3xl font-bold text-charcoal mb-1">Cookie 政策</h1>
        <p class="text-sm text-stone-400">最後更新：2025 年 3 月</p>
      </div>
    </div>
    <div class="max-w-3xl mx-auto px-6 py-10">
      <div class="bg-white rounded-2xl border border-stone-300 shadow-sm p-8 prose-content space-y-8">

        <section>
          <h2>1. 什麼是 Cookie</h2>
          <p>Cookie 是當您造訪網站時，由網站儲存在您瀏覽器中的小型文字檔案。Cookie 讓我們得以識別您的裝置、記憶您的偏好設定，並提供更個人化的使用體驗。</p>
        </section>

        <section>
          <h2>2. 我們使用的 Cookie 類型</h2>

          <div class="cookie-table">
            <div class="cookie-row header">
              <span>類型</span><span>名稱</span><span>用途</span><span>存續時間</span>
            </div>
            <div class="cookie-row">
              <span class="tag-essential">必要</span>
              <span><code>mmatching_token</code></span>
              <span>維持登入狀態的身份驗證 Token</span>
              <span>30 天</span>
            </div>
            <div class="cookie-row">
              <span class="tag-essential">必要</span>
              <span><code>XSRF-TOKEN</code></span>
              <span>防止 CSRF 跨站請求偽造攻擊</span>
              <span>Session</span>
            </div>
            <div class="cookie-row">
              <span class="tag-functional">功能性</span>
              <span><code>color_mode</code></span>
              <span>記住您的深色/淺色模式偏好</span>
              <span>1 年</span>
            </div>
            <div class="cookie-row">
              <span class="tag-analytics">分析</span>
              <span><code>_ga</code></span>
              <span>Google Analytics 匿名使用統計</span>
              <span>2 年</span>
            </div>
          </div>
        </section>

        <section>
          <h2>3. 必要 Cookie</h2>
          <p>必要 Cookie 是網站正常運作所必需的，無法在我們的系統中關閉。它們通常只在回應您的操作（如登入、設定偏好）時才會設定。您可以將瀏覽器設定為封鎖或警示這些 Cookie，但部分網站功能將無法正常使用。</p>
        </section>

        <section>
          <h2>4. 功能性 Cookie</h2>
          <p>功能性 Cookie 讓網站得以提供增強的功能與個人化設定，例如記住您的語言偏好或主題設定。如果您不允許這些 Cookie，部分或所有功能可能無法正常運作。</p>
        </section>

        <section>
          <h2>5. 分析 Cookie</h2>
          <p>分析 Cookie 讓我們得以統計訪客數量和流量來源，以便評估和改善我們的服務表現。這些 Cookie 收集的所有資訊均為匿名彙總資料。如果您不允許這些 Cookie，我們將無法得知您何時造訪過本網站。</p>
        </section>

        <section>
          <h2>6. 如何管理 Cookie</h2>
          <p>您可以透過瀏覽器設定管理 Cookie：</p>
          <ul>
            <li><strong>Chrome：</strong>設定 → 隱私權和安全性 → Cookie 及其他網站資料</li>
            <li><strong>Firefox：</strong>選項 → 隱私權與安全性 → Cookie 和網站資料</li>
            <li><strong>Safari：</strong>偏好設定 → 隱私權 → 管理網站資料</li>
            <li><strong>Edge：</strong>設定 → Cookie 和網站權限</li>
          </ul>
          <p>請注意，封鎖所有 Cookie 可能會影響您在本平台及其他網站的使用體驗。</p>
        </section>

        <section>
          <h2>7. 聯絡我們</h2>
          <p>若您對本 Cookie 政策有任何疑問，請聯絡：<strong>privacy@mmatching.tw</strong></p>
        </section>

      </div>
    </div>
  </div>
</template>

<script setup lang="ts">
useHead({ title: 'Cookie 政策 - Mmatching' })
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
.prose-content code { background: #f5f0ec; padding: 0.1rem 0.4rem; border-radius: 4px; font-size: 0.8rem; color: #5e3f2d; }

.cookie-table { border: 1px solid #e7e5e4; border-radius: 0.75rem; overflow: hidden; font-size: 0.8rem; }
.cookie-row { display: grid; grid-template-columns: 80px 160px 1fr 90px; gap: 0.75rem; padding: 0.6rem 1rem; align-items: center; border-bottom: 1px solid #f5f0ec; color: #57534e; }
.cookie-row:last-child { border-bottom: none; }
.cookie-row.header { font-weight: 700; color: var(--color-charcoal); background: #fafafa; font-size: 0.75rem; text-transform: uppercase; letter-spacing: 0.05em; }
.tag-essential { display: inline-block; padding: 0.15rem 0.5rem; border-radius: 999px; font-size: 0.7rem; font-weight: 700; background: #dcfce7; color: #166534; }
.tag-functional { display: inline-block; padding: 0.15rem 0.5rem; border-radius: 999px; font-size: 0.7rem; font-weight: 700; background: #dbeafe; color: #1e40af; }
.tag-analytics { display: inline-block; padding: 0.15rem 0.5rem; border-radius: 999px; font-size: 0.7rem; font-weight: 700; background: #fef9c3; color: #713f12; }
</style>

<template>
  <div class="min-h-screen bg-almond animate-fade-in">
    <div class="bg-white border-b border-stone-300 pt-20 pb-8 px-6">
      <div class="max-w-3xl mx-auto">
        <h1 class="text-3xl font-bold text-charcoal mb-1">服務條款</h1>
        <p class="text-sm text-stone-400">最後更新：2025 年 3 月</p>
      </div>
    </div>
    <div class="max-w-3xl mx-auto px-6 py-10">
      <div class="bg-white rounded-2xl border border-stone-300 shadow-sm p-8 prose-content space-y-8">

        <section>
          <h2>1. 服務說明</h2>
          <p>Mmatching（以下簡稱「本平台」）是一個音樂人才媒合平台，提供音樂創作者、製作人、錄音師、混音師等音樂專業人士與品牌客戶之間的媒合服務。使用本平台即表示您同意遵守以下條款。</p>
        </section>

        <section>
          <h2>2. 帳號資格與責任</h2>
          <ul>
            <li>您必須年滿 18 歲或在父母/監護人同意下使用本平台</li>
            <li>您須提供真實、準確的個人資訊進行註冊</li>
            <li>您有責任保管帳號密碼，並對帳號下所有活動負責</li>
            <li>每人限建立一個帳號；禁止建立虛假或冒充他人的帳號</li>
          </ul>
        </section>

        <section>
          <h2>3. 禁止行為</h2>
          <p>使用本平台時，您不得：</p>
          <ul>
            <li>上傳侵犯他人著作權、商標或其他智慧財產權的內容</li>
            <li>散佈垃圾訊息、騷擾或威脅其他用戶</li>
            <li>利用本平台從事詐欺、洗錢或其他非法活動</li>
            <li>試圖未授權存取本平台的系統或資料</li>
            <li>使用自動化工具（爬蟲、機器人）大量抓取資料</li>
          </ul>
        </section>

        <section>
          <h2>4. 內容所有權</h2>
          <p>您上傳至本平台的內容（音樂作品、圖片、文字等）的智慧財產權仍屬於您。您授予本平台非獨家、全球性的授權，以在提供服務的必要範圍內使用、展示您的內容。</p>
        </section>

        <section>
          <h2>5. 訂閱與付費</h2>
          <p>本平台提供免費與付費（Pro）方案。付費方案以月為單位計費，除非主動取消，否則將自動續訂。退款政策請參考帳號設定頁面。</p>
        </section>

        <section>
          <h2>6. 免責聲明</h2>
          <p>本平台以「現狀」提供服務，不保證服務永不中斷或無誤。本平台不對用戶之間的交易或合作糾紛負責，媒合結果僅供參考。</p>
        </section>

        <section>
          <h2>7. 帳號終止</h2>
          <p>本平台保留在不事先通知的情況下，因違反本條款暫停或終止用戶帳號的權利。您也可隨時在設定頁面刪除自己的帳號。</p>
        </section>

        <section>
          <h2>8. 條款修改</h2>
          <p>本平台保留隨時修改本條款的權利。修改後將於平台公告，繼續使用即表示同意修改後的條款。</p>
        </section>

        <section>
          <h2>9. 聯絡我們</h2>
          <p>若您對本服務條款有任何疑問，請聯絡：<strong>legal@mmatching.tw</strong></p>
        </section>

      </div>
    </div>
  </div>
</template>

<script setup lang="ts">
useHead({ title: '服務條款 - Mmatching' })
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
.prose-content p { font-size: 0.875rem; color: #57534e; line-height: 1.75; }
.prose-content ul { padding-left: 1.25rem; }
.prose-content li { font-size: 0.875rem; color: #57534e; line-height: 1.75; list-style-type: disc; }
.prose-content strong { color: var(--color-charcoal); }
</style>

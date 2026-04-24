<template>
  <div class="min-h-screen">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
      <!-- Back Button -->
      <UButton
        icon="i-lucide-arrow-left"
        variant="ghost"
        color="gray"
        class="mb-6"
        @click="navigateTo('/instruments')"
      >
        返回列表
      </UButton>

      <!-- Main Content -->
      <div class="grid lg:grid-cols-3 gap-8">
        <!-- Left Column - Details -->
        <div class="lg:col-span-2 space-y-6">
          <!-- Header Card -->
          <div class="rounded-xl border-2 border-almond p-8 bg-dark">
            <div class="flex items-start justify-between mb-6">
              <div>
                <h1 class="text-4xl font-bold mb-3" style="color: var(--color-almond-200)">
                  {{ item.name }}
                </h1>
                <div class="flex items-center gap-3">
                  <UBadge :label="item.brand" size="lg" color="gray" />
                  <UBadge :label="item.category" size="lg" variant="subtle" />
                </div>
              </div>
              <div class="text-6xl">{{ item.icon }}</div>
            </div>

            <!-- Image -->
            <div class="aspect-video bg-darker rounded-lg mb-6 flex items-center justify-center overflow-hidden">
              <img
                v-if="item.image"
                :src="item.image"
                :alt="item.name"
                class="w-full h-full object-cover"
              >
              <span v-else class="text-8xl">{{ item.icon }}</span>
            </div>

            <!-- Description -->
            <div class="prose prose-invert max-w-none">
              <h3 class="text-xl font-semibold mb-3 text-almond">產品介紹</h3>
              <p class="text-almond leading-relaxed">
                {{ item.description }}
              </p>
              <p class="text-almond leading-relaxed mt-4">
                {{ item.detailedDescription }}
              </p>
            </div>

            <!-- Specifications -->
            <div class="mt-6 pt-6 border-t border-almond">
              <h3 class="text-xl font-semibold mb-4 text-almond">規格特色</h3>
              <div class="grid md:grid-cols-2 gap-4">
                <div v-for="spec in item.specs" :key="spec.label" class="flex justify-between">
                  <span class="text-gold">{{ spec.label }}</span>
                  <span class="text-almond">{{ spec.value }}</span>
                </div>
              </div>
            </div>
          </div>

          <!-- Comments Section -->
          <div class="rounded-xl border border-almond p-8 bg-dark">
            <h2 class="text-2xl font-bold mb-6" style="color: var(--color-almond-200)">
              使用者評論 ({{ comments.length }})
            </h2>

            <!-- Comment Input -->
            <div class="mb-8 p-4 rounded-lg bg-darker border border-almond">
              <UTextarea
                v-model="newComment"
                placeholder="分享你的使用心得..."
                :rows="3"
                class="mb-3"
              />
              <div class="flex justify-end">
                <UButton color="primary" @click="submitComment">
                  發表評論
                </UButton>
              </div>
            </div>

            <!-- Comments List -->
            <div class="space-y-6">
              <div
                v-for="comment in comments"
                :key="comment.id"
                class="flex gap-4"
              >
                <UserAvatar :user="comment.user" />

                <div class="flex-1">
                  <div class="flex items-center gap-2 mb-2">
                    <span class="font-semibold text-almond">{{ comment.user.name }}</span>
                    <span class="text-sm text-gold">{{ comment.date }}</span>
                  </div>
                  <p class="text-almond mb-3 leading-relaxed">{{ comment.content }}</p>
                  <div class="flex items-center gap-4">
                    <button
                      class="flex items-center gap-1 text-sm hover:text-gold transition-colors"
                      :class="comment.userLiked ? 'text-gold' : 'text-almond'"
                      @click="toggleCommentLike(comment)"
                    >
                      <UIcon name="i-lucide-thumbs-up" />
                      {{ comment.likes }}
                    </button>
                    <button
                      class="flex items-center gap-1 text-sm hover:text-gold transition-colors"
                      :class="comment.userDisliked ? 'text-gold' : 'text-almond'"
                      @click="toggleCommentDislike(comment)"
                    >
                      <UIcon name="i-lucide-thumbs-down" />
                      {{ comment.dislikes }}
                    </button>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>

        <!-- Right Column - Actions & Stats -->
        <div class="space-y-6">
          <!-- Actions Card -->
          <div class="rounded-xl border border-almond p-6 bg-dark sticky top-24">
            <div class="space-y-4">
              <UButton
                block
                size="lg"
                :color="isLiked ? 'primary' : 'gray'"
                :variant="isLiked ? 'solid' : 'soft'"
                icon="i-lucide-thumbs-up"
                @click="toggleLike"
              >
                {{ isLiked ? '已按讚' : '按讚' }} ({{ item.likes }})
              </UButton>

              <UButton
                block
                size="lg"
                :color="isBookmarked ? 'primary' : 'gray'"
                :variant="isBookmarked ? 'solid' : 'soft'"
                icon="i-lucide-bookmark"
                @click="toggleBookmark"
              >
                {{ isBookmarked ? '已收藏' : '收藏' }}
              </UButton>

              <UButton
                block
                size="lg"
                color="gray"
                variant="soft"
                icon="i-lucide-share-2"
                @click="share"
              >
                分享
              </UButton>
            </div>

            <div class="mt-6 pt-6 border-t border-almond space-y-3">
              <div class="flex justify-between text-sm">
                <span class="text-gold">總評價</span>
                <span class="text-almond font-semibold">{{ item.likes }}</span>
              </div>
              <div class="flex justify-between text-sm">
                <span class="text-gold">評論數</span>
                <span class="text-almond font-semibold">{{ comments.length }}</span>
              </div>
              <div class="flex justify-between text-sm">
                <span class="text-gold">收藏數</span>
                <span class="text-almond font-semibold">{{ item.bookmarks }}</span>
              </div>
            </div>
          </div>

          <!-- Related Items -->
          <div class="rounded-xl border border-almond p-6 bg-dark">
            <h3 class="text-lg font-semibold mb-4 text-almond">相關產品</h3>
            <div class="space-y-3">
              <NuxtLink
                v-for="related in relatedItems"
                :key="related.id"
                :to="`/instruments/${related.id}`"
                class="flex items-center gap-3 p-3 rounded-lg hover:bg-darker transition-colors"
              >
                <span class="text-2xl">{{ related.icon }}</span>
                <div class="flex-1">
                  <div class="font-medium text-almond text-sm">{{ related.name }}</div>
                  <div class="text-xs text-gold">{{ related.brand }}</div>
                </div>
              </NuxtLink>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup lang="ts">
const route = useRoute()
const itemId = route.params.id

useHead({
  title: '樂器詳情'
})

// Mock data - 實際應該從API獲取
const item = ref({
  id: itemId,
  name: 'Stratocaster',
  brand: 'Fender',
  category: '吉他',
  description: '經典電吉他，擁有清晰明亮的音色，適合多種音樂風格',
  detailedDescription: 'Fender Stratocaster 自1954年推出以來，一直是搖滾樂史上最具代表性的樂器之一。其獨特的三單線圈拾音器配置、顫音系統和人體工學設計，讓它成為無數傳奇吉他手的首選。無論是藍調、搖滾、流行還是放克，Strat都能完美勝任。',
  icon: '🎸',
  image: '',
  likes: 245,
  bookmarks: 89,
  specs: [
    { label: '產地', value: '美國' },
    { label: '琴身', value: '赤楊木' },
    { label: '琴頸', value: '楓木' },
    { label: '指板', value: '玫瑰木' },
    { label: '拾音器', value: '3x單線圈' },
    { label: '顫音系統', value: '同步式' }
  ]
})

const isLiked = ref(false)
const isBookmarked = ref(false)
const newComment = ref('')

const comments = ref([
  {
    id: 1,
    user: {
      name: 'John Doe',
      avatar: 'https://api.dicebear.com/7.x/avataaars/svg?seed=John',
      bio: '吉他手 · 10年經驗'
    },
    content: '這把琴的音色真的很棒，特別適合clean tone和輕微破音的演奏。顫音系統也很穩定，推薦給想要一把全能吉他的朋友。',
    date: '2天前',
    likes: 12,
    dislikes: 1,
    userLiked: false,
    userDisliked: false
  },
  {
    id: 2,
    user: {
      name: 'Jane Smith',
      avatar: 'https://api.dicebear.com/7.x/avataaars/svg?seed=Jane',
      bio: '音樂製作人'
    },
    content: '經典中的經典！錄音時的表現非常出色，EQ調整空間很大。雖然價格不便宜，但絕對值得投資。',
    date: '5天前',
    likes: 23,
    dislikes: 2,
    userLiked: false,
    userDisliked: false
  }
])

const relatedItems = ref([
  { id: 2, name: 'Les Paul Standard', brand: 'Gibson', icon: '🎸' },
  { id: 3, name: 'Telecaster', brand: 'Fender', icon: '🎸' },
  { id: 4, name: 'SG Standard', brand: 'Gibson', icon: '🎸' }
])

const toggleLike = () => {
  isLiked.value = !isLiked.value
  item.value.likes += isLiked.value ? 1 : -1
}

const toggleBookmark = () => {
  isBookmarked.value = !isBookmarked.value
  // TODO: 呼叫API儲存收藏狀態
}

const share = () => {
  // TODO: 實作分享功能
  console.log('Share')
}

const submitComment = () => {
  if (!newComment.value.trim()) return

  // TODO: 呼叫API提交評論
  comments.value.unshift({
    id: Date.now(),
    user: {
      name: '音樂製作人',
      avatar: 'https://api.dicebear.com/7.x/avataaars/svg?seed=Felix',
      bio: '製作人'
    },
    content: newComment.value,
    date: '剛剛',
    likes: 0,
    dislikes: 0,
    userLiked: false,
    userDisliked: false
  })

  newComment.value = ''
}

const toggleCommentLike = (comment: any) => {
  if (comment.userDisliked) {
    comment.dislikes--
    comment.userDisliked = false
  }
  comment.userLiked = !comment.userLiked
  comment.likes += comment.userLiked ? 1 : -1
}

const toggleCommentDislike = (comment: any) => {
  if (comment.userLiked) {
    comment.likes--
    comment.userLiked = false
  }
  comment.userDisliked = !comment.userDisliked
  comment.dislikes += comment.userDisliked ? 1 : -1
}
</script>

<template>
  <UPopover :popper="{ placement: 'top', offsetDistance: 8 }">
    <UAvatar
      :src="user.avatar"
      :alt="user.name"
      size="md"
      class="cursor-pointer hover:ring-2 hover:ring-gold transition-all"
    />

    <template>
      <div class="w-72 p-4 bg-dark border border-gold rounded-lg">
        <div class="flex items-start gap-3 mb-3">
          <UAvatar
            :src="user.avatar"
            :alt="user.name"
            size="lg"
            class="ring-2 ring-black-gold-700"
          />
          <div class="flex-1 min-w-0">
            <h4 class="font-semibold text-almond truncate">{{ user.name }}</h4>
            <p class="text-sm text-gold">@{{ user.username || generateUsername(user.name) }}</p>
          </div>
        </div>

        <p v-if="user.bio" class="text-sm text-almond mb-3 line-clamp-2">
          {{ user.bio }}
        </p>

        <div v-if="user.tags && user.tags.length" class="flex flex-wrap gap-1 mb-3">
          <UBadge
            v-for="tag in user.tags.slice(0, 3)"
            :key="tag"
            size="xs"
            color="gray"
            variant="subtle"
          >
            {{ tag }}
          </UBadge>
        </div>

        <div class="flex gap-4 text-xs mb-3">
          <div>
            <span class="font-semibold text-almond">{{ user.stats?.tracks || 0 }}</span>
            <span class="text-gold ml-1">作品</span>
          </div>
          <div>
            <span class="font-semibold text-almond">{{ user.stats?.followers || 0 }}</span>
            <span class="text-gold ml-1">追蹤者</span>
          </div>
        </div>

        <UButton
          v-if="user.id"
          block
          size="sm"
          color="gray"
          variant="soft"
          @click="viewProfile"
        >
          查看個人頁面
        </UButton>
      </div>
    </template>
  </UPopover>
</template>

<script setup lang="ts">
interface User {
  id?: string | number
  name: string
  username?: string
  avatar: string
  bio?: string
  tags?: string[]
  stats?: {
    tracks?: number
    followers?: number
    following?: number
  }
}

interface Props {
  user: User
}

const props = defineProps<Props>()

const generateUsername = (name: string) => {
  return name.toLowerCase().replace(/\s+/g, '_')
}

const viewProfile = () => {
  if (props.user.id) {
    navigateTo(`/profile/${props.user.id}`)
  }
}
</script>

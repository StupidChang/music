// https://nuxt.com/docs/api/configuration/nuxt-config
export default defineNuxtConfig({
  compatibilityDate: '2025-07-15',
  devtools: { enabled: true },
  modules: ['@nuxt/ui'],

  runtimeConfig: {
    public: {
      apiBase: process.env.NUXT_PUBLIC_API_BASE || 'http://43.213.67.146/api',
      wsUrl: process.env.NUXT_PUBLIC_WS_URL || 'ws://43.213.67.146/ws',
    }
  },

  css: ['~/assets/css/main.css'],

  ui: {
    theme: {
      colors: ['primary', 'gray', 'green', 'red', 'yellow', 'black', 'white', 'almond', 'gold', 'leather', 'charcoal']
    }
  },

  icon: {
    serverBundle: {
      collections: ['lucide']
    }
  },

  colorMode: {
    preference: 'light'
  },

  app: {
    head: {
      title: 'Mmatching - 音樂人才媒合平台',
      meta: [
        { charset: 'utf-8' },
        { name: 'viewport', content: 'width=device-width, initial-scale=1' },
        { name: 'description', content: 'Mmatching 是專為音樂人打造的媒合平台，連結音樂人才、製作人、錄音師與客戶，讓您的音樂事業更上一層樓。' }
      ],
      link: [
        { rel: 'preconnect', href: 'https://fonts.googleapis.com' },
        { rel: 'preconnect', href: 'https://fonts.gstatic.com', crossorigin: '' },
        { rel: 'stylesheet', href: 'https://fonts.googleapis.com/css2?family=Noto+Sans+TC:wght@300;400;500;700;900&family=Cormorant+Garamond:ital,wght@0,400;0,600;1,400&display=swap' }
      ]
    }
  }
})

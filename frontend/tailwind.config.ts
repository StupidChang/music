import type { Config } from 'tailwindcss'

export default <Config>{
  content: [
    './components/**/*.{js,vue,ts}',
    './layouts/**/*.vue',
    './pages/**/*.vue',
    './plugins/**/*.{js,ts}',
    './app.vue',
    './error.vue',
    './node_modules/@nuxt/ui/dist/**/*.{js,mjs,ts,vue}'
  ],
  theme: {
    extend: {
      colors: {
        almond: '#f5f0ec',
        gold: '#cbbbae',
        leather: '#5e3f2d',
        charcoal: '#3a332d',
      }
    }
  }
}

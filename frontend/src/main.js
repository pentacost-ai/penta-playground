import { createApp } from 'vue'
import App from './App.vue'
import router from './router'
import './assets/css/design-tokens.css'
import './assets/css/global.css'

createApp(App).use(router).mount('#app')

import { createApp } from 'vue'
import TicketsApp from './components/TicketsApp.vue'
import AdminTicketsApp from './components/AdminTicketsApp.vue'


createApp(TicketsApp).mount('#app')
createApp(AdminTicketsApp).mount('#admin-app')


import { createApp } from 'vue'
import { createPinia } from 'pinia'
import App from './App.vue'

// import '@/assets/styles/main.css'
import router from './router'
import stylesheet from '@/assets/styles/main.css?inline'
import MainView from './views/MainView.vue?inline'

const app = createApp(App)

app.use(router)
app.use(createPinia())

const host = document.getElementById('app')!
const shadow = host?.attachShadow({ mode: 'open' })
const container = document.createElement('div')
const style = document.createElement('style')
style.textContent = stylesheet
shadow.appendChild(style)
shadow?.appendChild(container)

app.mount(container)

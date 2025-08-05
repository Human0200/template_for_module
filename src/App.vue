<template>
    <MainView />
</template>

<script setup lang="ts">
import MainView from '@/views/MainView.vue'
import { onMounted } from 'vue'

function loadMontserrat() {
    const tag = document.createElement('link')
    tag.type = 'text/css'
    tag.rel = 'stylesheet'
    tag.href = `https://fonts.googleapis.com/css2?family=Montserrat:wght@300;400;600;700&display=swap`
    document.head.appendChild(tag)
}

function loadOpenSans() {
    const tag = document.createElement('link')
    tag.type = 'text/css'
    tag.rel = 'stylesheet'
    tag.href = `https://fonts.googleapis.com/css2?family=Open+Sans:ital,wght@0,300..800;1,300..800&display=swap`
    document.head.appendChild(tag)
}

onMounted(() => {
    loadMontserrat()
    loadOpenSans()
})
</script>

<style>
#app {
    min-height: 100vh;
}
</style>

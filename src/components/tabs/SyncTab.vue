<template>
    <nav class="tabs-sync">
        <RouterLink
            v-for="tab in tabs"
            :key="tab.path"
            :class="['tab-sync', { active: $route.name === tab.path }]"
            :to="{ name: tab.path }"
        >
            {{ tab.name }}
        </RouterLink>
    </nav>

    <h1>Синхронизация полей</h1>
    <div class="sync-tab">
        <RouterView />
    </div>
</template>

<script setup lang="ts">
import { useSyncStore } from '@/stores'
import { onMounted, ref } from 'vue'
import { useRoute, useRouter } from 'vue-router'

interface Tab {
    path: string
    name: string
}

const tabs = ref<Tab[]>([
    { path: 'deals', name: 'Поля сделки' },
    { path: 'contacts', name: 'Поля контактов' },
    { path: 'company', name: 'Поля компании' },
    // { path: 'products', name: 'Поля товаров' },
])

const route = useRoute()
const router = useRouter()
const syncStore = useSyncStore()

onMounted(async () => {
    await syncStore.fetchLocalFields() // Options
    await syncStore.fetchOrderFields() // БУС

    if (route.path === '/sync') {
        router.replace({ name: 'deals' }) // or 'sync-default' if you renamed
    }
})
</script>

<template>
    <div class="changelog-tab">
        <h1>Журнал изменений</h1>

        <div class="storage-settings">
            <div class="storage-title">Хранение данных:</div>
            <div class="storage-options">
                <label>
                    <input
                        type="radio"
                        name="storage"
                        :value="3"
                        :checked="changelogStore.state.storageSettings.days === 3"
                        @change="handleStorageChange(3)"
                    />
                    3 дня
                </label>
                <label>
                    <input
                        type="radio"
                        name="storage"
                        :value="5"
                        :checked="changelogStore.state.storageSettings.days === 5"
                        @change="handleStorageChange(5)"
                    />
                    5 дней
                </label>
                <label>
                    <input
                        type="radio"
                        name="storage"
                        :value="7"
                        :checked="changelogStore.state.storageSettings.days === 7"
                        @change="handleStorageChange(7)"
                    />
                    7 дней
                </label>
            </div>
        </div>

        <BaseButton
            class="sync-button"
            :loading="changelogStore.state.isLoading"
            @click="handleManualSync"
        >
            {{
                changelogStore.state.isLoading
                    ? 'Синхронизация...'
                    : 'Запустить ручную синхронизацию'
            }}
        </BaseButton>

        <div class="changes-table-container">
            <table class="changes-table">
                <thead>
                    <tr>
                        <th>Сущность</th>
                        <th>Кто изменил</th>
                        <th>Дата</th>
                        <th>Изменения</th>
                    </tr>
                </thead>
                <tbody>
                    <tr v-for="entry in changelogStore.state.entries" :key="entry.id">
                        <td class="td-url">
                            <a :href="entry.entity" target="_blank">{{ entry.entity }}</a>
                        </td>
                        <td class="td-name">{{ entry.changedBy }}</td>
                        <td class="td-date">
                            <div class="date-time-cell">
                                <span class="date">{{ entry.date }}</span>
                                <span class="time">{{ entry.time }}</span>
                            </div>
                        </td>
                        <td
                            class="td-status"
                            :class="{
                                'td-bitrixc': entry.system === 'bitrix24',
                                'td-bitrix': entry.system === 'ts-entrix',
                            }"
                        >
                            {{ entry.changes }}
                        </td>
                    </tr>
                </tbody>
            </table>

            <div class="changes-count">
                Всего изменений: {{ changelogStore.state.totalChanges }}
            </div>
        </div>
    </div>
</template>

<script setup lang="ts">
import { onMounted } from 'vue'
import { useChangeLogStore } from '../../stores'
import BaseButton from '../common/BaseButton.vue'

const changelogStore = useChangeLogStore()

const handleStorageChange = (days: 3 | 5 | 7) => {
    changelogStore.setStorageDays(days)
}

const handleManualSync = async () => {
    await changelogStore.runManualSync()
}

onMounted(() => {
    changelogStore.loadChangeLog()
})
</script>

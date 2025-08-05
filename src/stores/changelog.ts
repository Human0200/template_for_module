import { defineStore } from 'pinia'
import { ref } from 'vue'
import type { ChangeLogState, ChangeLogEntry } from '../types/changelog'

export const useChangeLogStore = defineStore('changelog', () => {
    const state = ref<ChangeLogState>({
        entries: [
            {
                id: '1',
                entity: 'https://www.bitrix24.ru/journal/novinki-reliza-bitriks24-nevesomost/#part4',
                changedBy: 'Иван Иванов',
                date: '09.07.2025',
                time: '17:43',
                changes: 'Подтвержден → Отгружен',
                system: 'bitrix24',
            },
            {
                id: '2',
                entity: 'https://www.bitrix24.ru/journal/novinki-reliza-bitriks24-nevesomost/#part4',
                changedBy: 'Иван Иванов',
                date: '09.07.2025',
                time: '17:43',
                changes: 'Подтвержден → Отгружен',
                system: 'ts-entrix',
            },
            {
                id: '3',
                entity: 'https://www.bitrix24.ru/journal/novinki-reliza-bitriks24-nevesomost/#part4',
                changedBy: 'Иван Иванов',
                date: '09.07.2025',
                time: '17:43',
                changes: 'Подтвержден → Отгружен',
                system: 'both',
            },
            {
                id: '4',
                entity: 'https://www.bitrix24.ru/journal/novinki-reliza-bitriks24-nevesomost/#part4',
                changedBy: 'Иван Иванов',
                date: '09.07.2025',
                time: '17:43',
                changes: 'Подтвержден → Отгружен',
                system: 'both',
            },
        ],
        storageSettings: {
            days: 3,
        },
        totalChanges: 4,
        isLoading: false,
    })

    const setStorageDays = (days: 3 | 5 | 7) => {
        state.value.storageSettings.days = days
    }

    const runManualSync = async () => {
        state.value.isLoading = true
        try {
            //console.log('Запуск ручной синхронизации...')
            await new Promise((resolve) => setTimeout(resolve, 2000))
            //console.log('Синхронизация завершена')
        } finally {
            state.value.isLoading = false
        }
    }

    const loadChangeLog = async () => {
        state.value.isLoading = true
        try {
            // Имитация загрузки данных
            await new Promise((resolve) => setTimeout(resolve, 1000))
            //console.log('Журнал изменений загружен')
        } finally {
            state.value.isLoading = false
        }
    }

    return {
        state,
        setStorageDays,
        runManualSync,
        loadChangeLog,
    }
})

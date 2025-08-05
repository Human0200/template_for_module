import { defineStore } from 'pinia'
import { ref } from 'vue'
import type { AuthState } from '../types/auth'
import { ajax } from '@/utils/utils'

export const useAuthStore = defineStore('auth', () => {
    const state = ref<AuthState>({
        bitrixUrl: '',
        isConnected: false,
        isLoading: false,
    })

    const checkConnection = async () => {
        state.value.isLoading = true
        try {
            const response = await ajax({
                url: '/bitrix/admin/html/api.php',
                data: {
                    action: 'checkDomainConn',
                    params: {
                        domain: state.value.bitrixUrl,
                    },
                },
                dataType: 'json',
                method: 'POST',
            })
            if (response.success) {
                state.value.isConnected = true
                state.value.error = ''
                //console.log('Successfull connection:', state.value.bitrixUrl)
                //console.log('error:', state.value.error)
            } else {
                throw new Error('Не удалось подключиться')
            }
        } catch (error) {
            state.value.isConnected = false
            if (error instanceof Error) {
                state.value.error = error.message
            }
            //console.error('Ошибка подключения:', error)
        } finally {
            state.value.isLoading = false
        }
    }

    const saveSettings = async () => {
        try {
            const response = await ajax({
                url: '/bitrix/admin/html/api.php',
                data: {
                    action: 'saveDomain',
                    params: {
                        domain: state.value.bitrixUrl,
                    },
                },
                dataType: 'json',
                method: 'POST',
            })
            if (response.success) {
                //console.log('Портал сохранён: ', state.value.bitrixUrl)
            }
        } catch (error) {
            if (error instanceof Error) {
                state.value.error = error.message
            }
            //console.error('Ошибка сохранения портала:', error)
        }
    }

    return {
        state,
        checkConnection,
        saveSettings,
    }
})

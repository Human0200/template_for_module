<template>
    <div class="auth-tab">
        <h1>Авторизация</h1>
        <p class="auth-tab--input-label">Вставьте ссылку на Битрикс24</p>

        <BaseInput
            v-model:model="authStore.state.bitrixUrl"
            :error="authStore.state.error"
            placeholder="https://"
            class="url-input"
        />

        <div class="info-tab-one">
            <div class="settings">
                <span
                    :class="{
                        'settings-success': authStore.state.error === '',
                        'settings-error':
                            authStore.state.error !== undefined && authStore.state.error !== '',
                    }"
                >
                    <template v-if="authStore.state.error === undefined">
                        Проверить подключение
                    </template>
                    <template v-else>
                        {{
                            authStore.state.error
                                ? 'Не удалось подключиться к порталу'
                                : 'Подключение к порталу успешно'
                        }}
                    </template>
                </span>

                <!-- SVG иконка здесь -->
                <div
                    class="connection-icon"
                    @click="handleCheckConnection"
                    :disabled="authStore.state.isLoading"
                >
                    <svg
                        width="28"
                        height="28"
                        viewBox="0 0 28 28"
                        class="auth-svg"
                        fill="#3D81F0"
                        xmlns="http://www.w3.org/2000/svg"
                    >
                        <circle cx="14" cy="14" r="14" />
                        <rect width="17" height="17" transform="translate(22 5) rotate(90)" />
                        <path
                            d="M7.99976 11.8333L7.6462 11.4798L7.29265 11.8333L7.6462 12.1869L7.99976 11.8333ZM18.8331 13.25C18.8331 13.5261 19.0569 13.75 19.3331 13.75C19.6092 13.75 19.8331 13.5261 19.8331 13.25H18.8331ZM10.8331 9L10.4795 8.64645L7.6462 11.4798L7.99976 11.8333L8.35331 12.1869L11.1866 9.35355L10.8331 9ZM7.99976 11.8333L7.6462 12.1869L10.4795 15.0202L10.8331 14.6667L11.1866 14.3131L8.35331 11.4798L7.99976 11.8333ZM7.99976 11.8333V12.3333H17.9164V11.8333V11.3333H7.99976V11.8333ZM17.9164 11.8333V12.3333C18.4227 12.3333 18.8331 12.7437 18.8331 13.25H19.3331H19.8331C19.8331 12.1915 18.975 11.3333 17.9164 11.3333V11.8333Z"
                            fill="white"
                        />
                        <path
                            d="M19.9998 17.5003L20.3533 17.1468L20.7069 17.5003L20.3533 17.8539L19.9998 17.5003ZM9.37476 17.5003L9.37476 17.0003L9.37476 17.5003ZM7.45809 16.0837C7.45809 15.8075 7.68195 15.5837 7.95809 15.5837C8.23423 15.5837 8.45809 15.8075 8.45809 16.0837L7.45809 16.0837ZM17.1664 14.667L17.52 14.3134L20.3533 17.1468L19.9998 17.5003L19.6462 17.8539L16.8129 15.0205L17.1664 14.667ZM19.9998 17.5003L20.3533 17.8539L17.52 20.6872L17.1664 20.3337L16.8129 19.9801L19.6462 17.1468L19.9998 17.5003ZM19.9998 17.5003L19.9998 18.0003L9.37476 18.0003L9.37476 17.5003L9.37476 17.0003L19.9998 17.0003L19.9998 17.5003ZM9.37476 17.5003L9.37476 18.0003C8.31621 18.0003 7.45809 17.1422 7.45809 16.0837L7.95809 16.0837L8.45809 16.0837C8.45809 16.5899 8.8685 17.0003 9.37476 17.0003L9.37476 17.5003Z"
                            fill="white"
                        />
                    </svg>
                </div>
            </div>
            <div class="settings-button">
                <BaseButton variant="gray" @click="handleSave" class="button-gray">
                    Сохранить
                </BaseButton>
                <BaseButton variant="blue" @click="$router.push({ name: 'funnel' })">
                    Далее
                </BaseButton>
            </div>
        </div>
    </div>
</template>

<script setup lang="ts">
import { onMounted } from 'vue'
import { useAuthStore } from '../../stores'
import BaseButton from '../common/BaseButton.vue'
import BaseInput from '../common/BaseInput.vue'
import { ajax } from '@/utils/utils'

const authStore = useAuthStore()

const handleCheckConnection = async () => {
    await authStore.checkConnection()
}

const handleSave = async () => {
    await authStore.saveSettings()
}

onMounted(async () => {
    const response = await ajax({
        url: '/bitrix/admin/html/api.php',
        data: {
            action: 'getDomain',
        },
        dataType: 'json',
        method: 'POST',
    })
    if (response.success) {
        authStore.state.bitrixUrl = response.data ?? ''
    }
})
</script>

<style scoped></style>

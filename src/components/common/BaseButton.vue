<template>
    <button
        :class="['base-button', `base-button--${variant}`, { 'base-button--loading': loading }]"
        :disabled="disabled || loading"
        @click="handleClick"
    >
        <span v-if="loading" class="loading-spinner"></span>
        <slot v-else />
    </button>
</template>

<script setup lang="ts">
interface Props {
    variant?: 'blue' | 'white' | 'gray' | 'transparent'
    loading?: boolean
    disabled?: boolean
}

interface Emits {
    (e: 'click'): void
}

withDefaults(defineProps<Props>(), {
    variant: 'blue',
    loading: false,
    disabled: false,
})

const emit = defineEmits<Emits>()

const handleClick = () => {
    emit('click')
}
</script>

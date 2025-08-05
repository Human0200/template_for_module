<template>
    <div class="select-wrapper">
        <select
            :value="modelValue"
            :class="[
                'base-select',
                { 'selected-option': !!modelValue, 'base-select--error': error },
            ]"
            @change="handleChange"
            @focus="isOpen = true"
            @blur="isOpen = false"
        >
            <option value="" disabled>{{ placeholder }}</option>
            <option v-for="option in options" :key="option.value" :value="option.value" :disabled>
                {{ option.label }}
            </option>
        </select>
        <button
            v-if="modelValue"
            class="remove-selected-option-btn"
            @click="emit('update:modelValue', '')"
        >
            &#10005;
        </button>
        <img
            width="24"
            height="24"
            :src="isOpen ? arrowUp : arrowDown"
            class="select-arrow-icon"
            alt="Arrow"
        />
    </div>
</template>

<script setup lang="ts">
import { ref } from 'vue'
import arrowUp from '@/assets/images/expand_up.svg'
import arrowDown from '@/assets/images/expand_down.svg'

interface Option {
    value: string
    label: string
}

interface Props {
    modelValue: string
    options: Option[]
    placeholder?: string
    error?: boolean
    disabled?: boolean
}

interface Emits {
    (e: 'update:modelValue', value: string): void
}

withDefaults(defineProps<Props>(), {
    placeholder: 'Выберите опцию',
    error: false,
})

const emit = defineEmits<Emits>()

const isOpen = ref(false)

const handleChange = (event: Event) => {
    const target = event.target as HTMLSelectElement
    emit('update:modelValue', target.value)
}
</script>

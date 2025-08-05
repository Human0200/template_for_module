import { defineStore } from 'pinia'
import { computed, ref } from 'vue'
import type { ProductState, FieldMapping } from '@/types/product'
import { ajax } from '@/utils/utils'

export const useProductStore = defineStore('product', () => {
    const state = ref<ProductState>({
        idx: 0,
        fieldMappings: [],
        availableFields: {
            products: [],
        },
    })

    const addFieldMapping = () => {
        const newMapping: FieldMapping = {
            id: state.value.idx++,
            productField: '',
            orderField: '',
        }
        state.value.fieldMappings.push(newMapping)
    }

    const updateFieldMapping = (
        id: number,
        field: 'productField' | 'orderField',
        value: string,
    ) => {
        const mapping = state.value.fieldMappings.find((m) => m.id === id)
        if (mapping) {
            mapping[field] = value
        }
    }

    const removeFieldMapping = (id: number) => {
        const index = state.value.fieldMappings.findIndex((m) => m.id === id)
        if (index > -1) {
            state.value.fieldMappings.splice(index, 1)
        }
    }

    const fetchProductFields = async () => {
        try {
            const response = await ajax({
                url: '/bitrix/admin/html/api.php',
                data: {
                    action: 'getFieldsProducts',
                },
                method: 'POST',
                dataType: 'json',
            })
            state.value.availableFields.products = response.data.result.result ?? {}
        } catch (error: unknown) {
            if (error instanceof Error) {
                //console.error('getFieldsProducts:', error)
            }
        }
    }

    const productFieldOptions = computed(() =>
        Object.entries(state.value.availableFields.products).map(([key, value]) => ({
            value: key,
            label: `${value.formLabel || value.title} (${key})`,
        })),
    )

    return {
        state,
        productFieldOptions,
        fetchProductFields,
        addFieldMapping,
        updateFieldMapping,
        removeFieldMapping,
    }
})

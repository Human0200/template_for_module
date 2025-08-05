import { defineStore } from 'pinia'
import { computed, ref } from 'vue'
import type { DealState, FieldMapping } from '@/types/deal'
import { ajax } from '@/utils/utils'

export const useDealStore = defineStore('deal', () => {
    const state = ref<DealState>({
        idx: 0,
        dealName: '',
        fieldMappings: [],
        availableFields: {
            deals: [],
        },
    })

    const setDealName = (name: string) => {
        state.value.dealName = name
    }

    const addFieldMapping = () => {
        const newMapping: FieldMapping = {
            id: state.value.idx++,
            dealField: '',
            orderField: '',
        }
        state.value.fieldMappings.push(newMapping)
    }

    const updateFieldMapping = (id: number, field: 'dealField' | 'orderField', value: string) => {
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

    const fetchDealFields = async () => {
        try {
            const response = await ajax({
                url: '/bitrix/admin/html/api.php',
                data: {
                    action: 'getFieldsDeals',
                },
                method: 'POST',
                dataType: 'json',
            })
            state.value.availableFields.deals = response.data.result.result ?? {}
        } catch (error: unknown) {
            if (error instanceof Error) {
                //console.error('getFieldsDeals:', error)
            }
        }
    }

    const dealFieldOptions = computed(() =>
        Object.entries(state.value.availableFields.deals).map(([key, value]) => ({
            value: key,
            label: `${value.formLabel || value.title} (${key})`,
        })),
    )

    return {
        state,
        dealFieldOptions,
        fetchDealFields,
        setDealName,
        addFieldMapping,
        updateFieldMapping,
        removeFieldMapping,
    }
})

import { defineStore } from 'pinia'
import { computed, ref } from 'vue'
import type { ContactState, FieldMapping } from '@/types/contact'
import { ajax } from '@/utils/utils'

export const useContactStore = defineStore('contact', () => {
    const state = ref<ContactState>({
        idx: 0,
        fieldMappings: [],
        availableFields: {
            contacts: [],
        },
    })

    const addFieldMapping = () => {
        const newMapping: FieldMapping = {
            id: state.value.idx++,
            contactField: '',
            userField: '',
        }
        state.value.fieldMappings.push(newMapping)
    }

    const updateFieldMapping = (id: number, field: 'contactField' | 'userField', value: string) => {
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

    const fetchContactFields = async () => {
        try {
            const response = await ajax({
                url: '/bitrix/admin/html/api.php',
                data: {
                    action: 'getFieldsContacts',
                },
                method: 'POST',
                dataType: 'json',
            })
            state.value.availableFields.contacts = response.data.result.result ?? {}
        } catch (error: unknown) {
            if (error instanceof Error) {
                //console.error('getFieldsContacts:', error)
            }
        }
    }

    const contactFieldOptions = computed(() =>
        Object.entries(state.value.availableFields.contacts).map(([key, value]) => ({
            value: key,
            label: `${value.formLabel || value.title} (${key})`,
        })),
    )

    return {
        state,
        contactFieldOptions,
        fetchContactFields,
        addFieldMapping,
        updateFieldMapping,
        removeFieldMapping,
    }
})

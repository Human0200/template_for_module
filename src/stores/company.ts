import { defineStore } from 'pinia'
import { computed, ref } from 'vue'
import type { CompanyState, FieldMapping } from '@/types/company'
import { ajax } from '@/utils/utils'

export const useCompanyStore = defineStore('company', () => {
    const state = ref<CompanyState>({
        idx: 0,
        fieldMappings: [],
        availableFields: {
            companies: [],
        },
    })

    const addFieldMapping = () => {
        const newMapping: FieldMapping = {
            id: state.value.idx++,
            companyField: '',
            userField: '',
        }
        state.value.fieldMappings.push(newMapping)
    }

    const updateFieldMapping = (id: number, field: 'companyField' | 'userField', value: string) => {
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

    const fetchCompanyFields = async () => {
        try {
            const response = await ajax({
                url: '/bitrix/admin/html/api.php',
                data: {
                    action: 'getFieldsCompanies',
                },
                method: 'POST',
                dataType: 'json',
            })
            state.value.availableFields.companies = response.data.result.result ?? {}
        } catch (error: unknown) {
            if (error instanceof Error) {
                //console.error('getFieldscompanies:', error)
            }
        }
    }

    const companyFieldOptions = computed(() =>
        Object.entries(state.value.availableFields.companies).map(([key, value]) => ({
            value: key,
            label: `${value.formLabel || value.title} (${key})`,
        })),
    )

    return {
        state,
        companyFieldOptions,
        fetchCompanyFields,
        addFieldMapping,
        updateFieldMapping,
        removeFieldMapping,
    }
})

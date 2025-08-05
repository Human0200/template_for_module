import { defineStore } from 'pinia'
import { ajax } from '@/utils/utils'
import { useDealStore } from './deal'
import { useContactStore } from './contact'
import type { SelectOption } from '@/types/sync'
import { ref } from 'vue'
import { useCompanyStore } from './company'
import { useProductStore } from './product'

export const useSyncStore = defineStore('sync', () => {
    const orders = ref<SelectOption[]>([])
    const users = ref<SelectOption[]>([])

    const dealStore = useDealStore()
    const contactStore = useContactStore()
    const companyStore = useCompanyStore()
    const productStore = useProductStore()

    const fetchOrderFields = async () => {
        try {
            const response = await ajax({
                url: '/bitrix/admin/html/api.php',
                data: {
                    action: 'getFieldsBus',
                },
                method: 'POST',
                dataType: 'json',
            })
            orders.value = Object.entries({
                ...response.data.orders.standard_fields,
                ...response.data.orders.custom_fields,
            }).map(([key, field]: [string, any]) => ({
                value: key,
                label: `${field.formLabel || field.title} (${key})`,
            }))
            users.value = Object.entries({
                ...response.data.users.standard_fields,
                ...response.data.users.custom_fields,
            }).map(([key, field]: [string, any]) => ({
                value: key,
                label: `${field.formLabel || field.title} (${key})`,
            }))
            //console.log('users:', users.value)
        } catch (error: unknown) {
            if (error instanceof Error) {
                //console.error('getFieldsBus:', error)
            }
        }
    }

    const fetchLocalFields = async () => {
        try {
            const res = await ajax({
                url: '/bitrix/admin/html/api.php',
                data: {
                    action: 'getLocalFields',
                },
                method: 'POST',
                dataType: 'json',
            })

            if (res.success) {
                //console.log('saved:', res.data)
                dealStore.$patch((state) => {
                    state.state.fieldMappings =
                        Object.entries(res.data.bitrix_deals_fields ?? {}).map(([key, value]) => {
                            return {
                                id: dealStore.state.idx++,
                                dealField: key,
                                orderField: value as string,
                            }
                        }) ?? []

                    state.state.dealName = res.data.titledeal ?? ''
                })

                contactStore.$patch((state) => {
                    state.state.fieldMappings =
                        Object.entries(res.data.bitrix_contact_fields ?? {}).map(([key, value]) => {
                            return {
                                id: contactStore.state.idx++,
                                contactField: key,
                                userField: value as string,
                            }
                        }) ?? []
                })

                companyStore.$patch((state) => {
                    state.state.fieldMappings =
                        Object.entries(res.data.bitrix_company_fields ?? {}).map(([key, value]) => {
                            return {
                                id: companyStore.state.idx++,
                                companyField: key,
                                userField: value as string,
                            }
                        }) ?? []
                })

                productStore.$patch((state) => {
                    state.state.fieldMappings =
                        Object.entries(res.data.bitrix_order_fields ?? {}).map(([key, value]) => {
                            return {
                                id: productStore.state.idx++,
                                productField: key,
                                orderField: value as string,
                            }
                        }) ?? []
                })
            }
        } catch (error) {
            if (error instanceof Error) {
                //console.error('getLocalFields:', error)
            }
        }
    }

    const saveSyncSettings = async () => {
        const titledeal = dealStore.state.dealName
        const bitrixDealsFields = dealStore.state.fieldMappings
            .filter((fm) => fm.dealField && fm.orderField)
            .reduce((acc, cur) => {
                return { ...acc, [cur.dealField]: cur.orderField }
            }, {})

        const bitrixContactFields = contactStore.state.fieldMappings
            .filter((fm) => fm.contactField && fm.userField)
            .reduce((acc, cur) => {
                return { ...acc, [cur.contactField]: cur.userField }
            }, {})

        const bitrixCompanyFields = companyStore.state.fieldMappings
            .filter((fm) => fm.companyField && fm.userField)
            .reduce((acc, cur) => {
                return { ...acc, [cur.companyField]: cur.userField }
            }, {})

        const bitrixProductFields = productStore.state.fieldMappings
            .filter((fm) => fm.productField && fm.orderField)
            .reduce((acc, cur) => {
                return { ...acc, [cur.productField]: cur.orderField }
            }, {})

        const fieldsMapping: Record<string, object> = {}
        fieldsMapping.bitrix_deals_fields = bitrixDealsFields
        fieldsMapping.bitrix_contact_fields = bitrixDealsFields
        fieldsMapping.bitrix_company_fields = bitrixCompanyFields
        fieldsMapping.bitrix_product_fields = bitrixProductFields

        //console.log('titledeal:', titledeal)
        //console.log('sync state:', fieldsMapping)
        try {
            const res = await ajax({
                url: '/bitrix/admin/html/api.php',
                data: {
                    action: 'SaveFields',
                    params: {
                        titledeal,
                        bitrixDealsFields,
                        bitrixContactFields,
                        bitrixCompanyFields,
                        bitrixOrderFields: bitrixProductFields,
                        fieldsMapping,
                    },
                },
                method: 'POST',
                dataType: 'json',
            })
            if (res.success) {
                //console.log('Настройки полей успешно сохранены')
            }
        } catch (error) {
            if (error instanceof Error) {
                //console.error('SaveFields:', error)
            }
        }
    }

    return {
        orders,
        users,
        saveSyncSettings,
        fetchLocalFields,
        fetchOrderFields,
    }
})

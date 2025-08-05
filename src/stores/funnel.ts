import { defineStore } from 'pinia'
import { computed, ref } from 'vue'
import type { FunnelState, StatusMapping, BitrixStatus } from '../types/funnel'
import { ajax } from '@/utils/utils'

export const useFunnelStore = defineStore('funnel', () => {
    const idx = ref<number>(0)
    const state = ref<FunnelState>({
        funnels: [],
        statusMappings: [],
        selectedFunnel: '',
        availableStatuses: {
            bitrix24: [],
            bitrix1C: [],
        },
    })

    const setSelectedFunnel = (funnel: string) => {
        state.value.selectedFunnel = funnel
    }

    const addStatusMapping = () => {
        const newMapping: StatusMapping = {
            id: idx.value++,
            categoryId: state.value.selectedFunnel,
            bitrix24Status: '',
            bitrix1CStatus: '',
            bitrix24StatusOriginal: '',
        }
        state.value.statusMappings.push(newMapping)
    }

    const updateStatusMapping = (
        id: number,
        field: 'bitrix24Status' | 'bitrix1CStatus',
        value: string,
    ) => {
        const mapping = state.value.statusMappings.find((m) => m.id === id)
        if (mapping) {
            mapping[field] = value
            const originalMapping = state.value.availableStatuses.bitrix24.find(
                (bx) => mapping.bitrix24Status === bx.STATUS_ID,
            )
            if (originalMapping) {
                if (originalMapping.ORIGINAL_STATUS) {
                    mapping['bitrix24StatusOriginal'] = originalMapping.ORIGINAL_STATUS
                } else {
                    mapping['bitrix24StatusOriginal'] = originalMapping.STATUS_ID
                }
            } else {
            }
        }
    }

    const removeStatusMapping = (id: number) => {
        const index = state.value.statusMappings.findIndex((m) => m.id === id)
        if (index > -1) {
            state.value.statusMappings.splice(index, 1)
        }
    }

    const saveFunnelSettings = async () => {
        const mapping = state.value.statusMappings
            .filter(
                (sm) =>
                    sm.bitrix1CStatus &&
                    sm.bitrix24Status &&
                    sm.categoryId.toString() === state.value.selectedFunnel,
            )
            .map((sm) => ({
                [sm.bitrix24StatusOriginal]: sm.bitrix1CStatus,
            }))

        // console.log('mapping from save:', mapping)
        try {
            let res = await ajax({
                url: '/bitrix/admin/html/api.php',
                data: {
                    action: 'SaveFunnel',
                    params: {
                        funnelId: state.value.selectedFunnel ?? '',
                    },
                },
                method: 'POST',
                dataType: 'json',
            })
            if (res.success) {
                // console.log('Настройки воронки успешно сохранены:', res.data)
            }
            res = await ajax({
                url: '/bitrix/admin/html/api.php',
                data: {
                    action: 'SaveStagesAndStatuses',
                    params: {
                        mapping,
                    },
                },
                method: 'POST',
                dataType: 'json',
            })
            if (res.success) {
                // console.log('Настройки воронки успешно сохранены:', res.data)
            }
        } catch (error) {
            if (error instanceof Error) {
                // console.error('Не удалось сохранить настройки воронки:')
            }
        }
    }

    const funnelOptions = computed(() =>
        state.value.funnels.map((f) => ({ value: f.id.toString(), label: f.name })),
    )

    const statusMappingOptions = computed(() =>
        state.value.statusMappings.filter(
            (sm) => sm.categoryId.toString() === state.value.selectedFunnel || sm.categoryId === '',
        ),
    )

    const fetchCurrentFunnel = async () => {
        try {
            const res = await ajax({
                url: '/bitrix/admin/html/api.php',
                data: {
                    action: 'getFunnel',
                },
                method: 'POST',
                dataType: 'json',
            })
            state.value.selectedFunnel = res.data ?? ''
        } catch (error: unknown) {
            if (error instanceof Error) {
                // console.error('getFunnel:', error)
            }
        }
    }

    const fetchFunnels = async () => {
        try {
            const response = await ajax({
                url: '/bitrix/admin/html/api.php',
                data: {
                    action: 'getCategories',
                },
                method: 'POST',
                dataType: 'json',
            })
            state.value.funnels = response.data.result.result.categories ?? []
        } catch (error: unknown) {
            if (error instanceof Error) {
                // console.error('getCategories:', error)
            }
        }
    }

    const fetchBitrixMappings = async () => {
        try {
            const response = await ajax({
                url: '/bitrix/admin/html/api.php',
                data: {
                    action: 'getStagesAndOrderStatuses',
                    params: {
                        id: state.value.selectedFunnel,
                    },
                },
                method: 'POST',
                dataType: 'json',
            })
            state.value.availableStatuses.bitrix24 = (
                response.data.bitrixStages.result.result ?? []
            ).map((bs: BitrixStatus) => {
                const split = bs.STATUS_ID.split(':')

                return {
                    NAME: bs.NAME,
                    STATUS_ID: split.length === 2 ? split[1] : bs.STATUS_ID,
                    ORIGINAL_STATUS: bs.STATUS_ID,
                } as BitrixStatus
            })

            state.value.availableStatuses.bitrix1C = response.data.bitrix1CStages ?? []

            state.value.statusMappings = Array.isArray(response.data.options)
                ? response.data.options.map((opt: Record<string, string>) => {
                      const [key, value] = Object.entries(opt)[0]
                      const split = key.split(':')
                      return {
                          id: idx.value++,
                          categoryId: split.length === 2 ? extractInt(split[0]) : 0,
                          bitrix24Status: split.length === 2 ? split[1] : key,
                          bitrix1CStatus: value,
                          bitrix24StatusOriginal: key,
                      }
                  })
                : []

            // check if 24 and 1c stages are the same length
        } catch (error: unknown) {
            if (error instanceof Error) {
                // console.error('getStagesAndOrderStatuses:', error)
            }
        }
    }

    const bitrix1COptions = computed(() =>
        state.value.availableStatuses.bitrix1C.map((s) => ({
            value: s.STATUS_ID,
            label: s.NAME,
        })),
    )

    const bitrix24Options = computed(() =>
        state.value.availableStatuses.bitrix24.map((s) => ({
            value: s.STATUS_ID,
            label: s.NAME,
        })),
    )

    function extractInt(str: string) {
        let queue = [str]
        const seen = new Set()

        while (queue.length) {
            const current = queue.shift()
            if (!current) break

            if (seen.has(current)) continue
            seen.add(current)

            if (/^-?\d+$/.test(current)) {
                return parseInt(current, 10)
            }

            // Try removing each character once
            for (let i = 0; i < current.length; i++) {
                const next = current.slice(0, i) + current.slice(i + 1)
                if (next) queue.push(next)
            }
        }

        return 0 // No valid integer could be formed
    }

    return {
        state,
        funnelOptions,
        statusMappingOptions,
        bitrix1COptions,
        bitrix24Options,
        fetchCurrentFunnel,
        fetchFunnels,
        fetchBitrixMappings,
        setSelectedFunnel,
        addStatusMapping,
        updateStatusMapping,
        removeStatusMapping,
        saveFunnelSettings,
    }
})

export interface Funnel {
    id: number
    name: string
}
export interface FunnelOption {
    value: string
    label: string
}

export interface StatusMapping {
    id: number
    categoryId: string
    bitrix24Status: string
    bitrix1CStatus: string
    bitrix24StatusOriginal: string
}

export interface BitrixStatus {
    STATUS_ID: string
    NAME: string
    ORIGINAL_STATUS: string
}

export interface FunnelState {
    funnels: Funnel[]
    statusMappings: StatusMapping[]
    selectedFunnel: string
    availableStatuses: {
        bitrix24: BitrixStatus[]
        bitrix1C: BitrixStatus[]
    }
}

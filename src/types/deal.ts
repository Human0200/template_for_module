export interface FieldMapping {
    id: number
    dealField: string
    orderField: string
}

export interface DealState {
    idx: number
    dealName: string
    fieldMappings: FieldMapping[]
    availableFields: {
        deals: object
    }
}

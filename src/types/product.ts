export interface FieldMapping {
    id: number
    productField: string
    orderField: string
}

export interface ProductState {
    idx: number
    fieldMappings: FieldMapping[]
    availableFields: {
        products: object
    }
}

export interface FieldMapping {
    id: number
    contactField: string
    userField: string
}

export interface ContactState {
    idx: number
    fieldMappings: FieldMapping[]
    availableFields: {
        contacts: object
    }
}

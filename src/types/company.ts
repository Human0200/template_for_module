export interface FieldMapping {
    id: number
    companyField: string
    userField: string
}

export interface CompanyState {
    idx: number
    fieldMappings: FieldMapping[]
    availableFields: {
        companies: object
    }
}

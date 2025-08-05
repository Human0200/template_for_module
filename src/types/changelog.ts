export interface ChangeLogEntry {
    id: string
    entity: string
    changedBy: string
    date: string
    time: string
    changes: string
    system: 'bitrix24' | 'ts-entrix' | 'both'
}

export interface ChangeLogState {
    entries: ChangeLogEntry[]
    storageSettings: {
        days: 3 | 5 | 7
    }
    totalChanges: number
    isLoading: boolean
}

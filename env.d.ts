/// <reference types="vite/client" />
export {}

declare global {
    interface BXAjaxOptions {
        url: string
        method: 'GET' | 'POST' | 'PATCH' | 'DELETE'
        data?: object
        dataType: string
        onsuccess?: (response: any) => void
        onfailure?: (error: any) => void
    }
    interface BX {
        ajax: (options: BXAjaxOptions) => void
    }
    interface Window {
        BX: BX
    }
}

export function ajax(options: BXAjaxOptions): Promise<any> {
    return new Promise((resolve, reject) => {
        window.BX.ajax({
            url: options.url,
            data: options.data,
            method: options.method || 'POST',
            dataType: options.dataType || 'json',
            onsuccess: (response: any) => {
                if (response.success) {
                    resolve(response)
                } else {
                    reject(new Error(response.error))
                }
            },
            onfailure: () => reject(new Error('Не удалось подключиться к порталу')),
        })
    })
}

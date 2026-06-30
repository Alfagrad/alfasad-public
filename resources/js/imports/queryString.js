/** Объединяем параметры из формы с ГЕТ параметрами */
// export default function queryString(params) {
//     return new URLSearchParams({
//         ...Object.fromEntries(new URLSearchParams(window.location.search)),
//         ...Object.fromEntries(new URLSearchParams(params))
//         // ...Object.fromEntries(new URLSearchParams(new FormData(form)))
//     })
//         .toString()
// }

const queryString = {
    merge(params) {
        return new URLSearchParams({
            ...Object.fromEntries(new URLSearchParams(window.location.search)),
            ...Object.fromEntries(new URLSearchParams(params))
            // ...Object.fromEntries(new URLSearchParams(new FormData(form)))
        })
            .toString()
    },

    replace(url) {
        window.history.pushState({}, '', url);
    },

    url(params) {
        return `${window.location.pathname}?${params}`
    }
}

export default queryString
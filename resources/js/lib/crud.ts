import { api } from "./api"
import { serialize } from "./helper/object"

export enum CrudFieldType {
    Number = "number",
    String = "string",
    Enum = "enum",
}

export interface CrudField {
    type: CrudFieldType
    name: string
    label: string
    value?: (row: any) => {}
    sortable?: boolean
    searchable?: Boolean
    fitContent?: Boolean
    expandContent?: Boolean
    nowrap?: Boolean
    truncate?: Boolean
    link?: Boolean
    align?: string
}

export enum Sort {
    ASC = "",
    DESC = "-",
}

export interface CrudSort {
    field: string
    sort: Sort
}

export interface CrudUrl {
    path: string
    expand?: Array<String> | String
    fields?: Array<String> | String
    filter?: String
    sort?: Array<CrudSort> | CrudSort
    page: number
    perPage?: number
    params?: any
}

export interface CrudFetchData<T> {
    data: T
    total: number
    page: number
    perPage: number
    pages: number
}

export function createUrl (url: CrudUrl, columns: Array<CrudField> = []): string {
    const params: any = []
    if (url.expand) {
        params.push(
            `expand=${Array.isArray(url.expand) ? url.expand.join(",") : url.expand}`,
        )
    }
    if (url.fields) {
        params.push(
            `fields=${Array.isArray(url.fields) ? url.fields.join(",") : url.fields}`,
        )
    }
    if (url.filter) {
        let filter: any = []
        for (const column of columns) {
            if (column.searchable) {
                const obj: any = {}
                if (
                    column.type === CrudFieldType.Number && /^\d+\.{0,1}\d{0,}$/.test(url.filter as string)
                ) {
                    obj[column.name] = url.filter
                } else if (
                    column.type === CrudFieldType.String ||
                    column.type === CrudFieldType.Enum
                ) {
                    obj[column.name] = { like: url.filter }
                }
                if (Object.keys(obj).length > 0) {
                    filter.push(obj)
                }
            }
        }
        filter = { or: filter }
        params.push(serialize(filter, "filter"))
    }
    if (url.sort) {
        params.push(
            `sort=${Array.isArray(url.sort)
                ? url.sort.map((item: CrudSort) => item.sort + item.field).join(",")
                : url.sort.sort + url.sort.field
            }`,
        )
    }
    params.push(`page=${url.page}`)
    if (url.perPage) {
        params.push(`per-page=${url.perPage}`)
    }
    if (url.params && Object.keys(url.params).length > 0) {
        for (let i in url.params) {
            if(typeof url.params[i] === "object"){
                params.push(serialize(url.params[i], i))
            }else{
                params.push(`${i}=${url.params[i]}`)
            }

        }
    }
    return `${url.path}${params.length > 0 ? "?" : ""}${params.join("&")}`
}

export function fetch<T> (
    url: CrudUrl,
    columns: Array<CrudField> = [],
): Promise<CrudFetchData<T>> {
    return new Promise((resolve, reject) => {
        api()
            .track()
            .get(createUrl(url, columns))
            .then(({ data, header }: any) => {
                resolve({
                    data,
                    total: parseInt(header("x-pagination-total-count")) ?? 0,
                    page: parseInt(header("x-pagination-current-page")) ?? 1,
                    perPage: parseInt(header("x-pagination-per-page")) ?? 1,
                    pages: parseInt(header("x-pagination-page-count")) ?? 0,
                })
            }).catch((error) => {
                reject(error);
            })
    })
}

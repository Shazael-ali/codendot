<script setup lang="ts">
import { CrudField, CrudSort, fetch as fetchCrud } from "../lib/crud";
import { can, translate } from "@/lib/init"
import Pagination from "./Pagination.vue";
import Search from "./Search.vue";
import { ref, computed, useSlots, getCurrentInstance } from 'vue';

const slots = useSlots()

const instance: any = getCurrentInstance()

const props: any = defineProps({
    columns: Array as () => Array<CrudField>,
    path: String,
    relation: {
        type: [Array as () => Array<String>, String],
        default: () => null,
    },
    fields: {
        type: [Array as () => Array<String>, String],
        default: () => null,
    },
    sort: {
        type: [Array as () => Array<CrudSort>, Object as () => CrudSort],
        default: () => null,
    },
    params: {
        type: [Object, Function],
        default: () => null,
    },
    paginationSize: {
        type: Number,
        default: () => 5,
    },
    children: {
        type: String,
        default: () => null,
    },
    childrenHandler: {
        type: Function,
        default: () => { },
    },
    permission: {
        type: String,
        default: () => null,
    },
    childrenHandlerPermission: {
        type: String,
        default: () => null,
    },
    noSearchable: {
        type: Boolean,
        default: () => false,
    },
    refreshSelector: {
        type: String,
        default: () => "#refresh-crud-icon",
    },
    loaderLight: {
        type: Boolean,
        default: () => false,
    }
})

const data = ref<any>([])
const page = ref(1)
const perPage = ref(props.paginationSize)
const total = ref(0)
const pages = ref(0)
const display = ref(5)
const filter = ref("")
const loading = ref(false)
const expand = ref({})
const expandChild = ref({})
const sortName = ref(
    (Array.isArray(props.sort) ? props.sort[0].field : props.sort?.field) ??
    null)
const sortDirection = ref(
    (Array.isArray(props.sort)
        ? props.sort[0].sort === "-"
            ? "desc"
            : "asc"
        : props.sort?.sort === "-"
            ? "desc"
            : "asc") ?? null)

const sortBy = computed(() => {
    if (sortName.value) {
        return {
            field: sortName.value,
            sort: sortDirection.value === "asc" ? "" : "-",
        };
    }
    return props.sort;
})

const emit = defineEmits(['empty', 'no-empty'])

const length = computed(() => {
    return (
        props.columns.filter(
            (col) => !col.hasOwnProperty("visible") || col.visible
        ).length +
        (slots.actions ? 1 : 0) +
        (slots.expand ? 1 : 0) +
        (props.children ? 1 : 0)
    );
})
const permitted = computed(() => {
    return !props.permission || can(props.permission);
})

const search = () => {
    page.value = 1;
    return fetch();
}
const clear = () => {
    page.value = 1;
    filter.value = "";
    fetch();
}
const refresh = () => {
    return fetch();
}
const fetchData = async (options: any = {}) => {
    return new Promise(async (resolve, reject) => {
        if (permitted.value) {
            loading.value = true;
            try {
                const response = await fetchCrud(
                    {
                        path: options.path ?? props.path,
                        expand: options.relation ?? props.relation,
                        fields: options.fields ?? props.fields,
                        sort: options.sortBy ?? sortBy.value,
                        filter: options.filter ?? filter.value,
                        page: options.page ?? page.value,
                        perPage: options.perPage ?? perPage.value,
                        params:
                            typeof props.params === "function"
                                ? props.params()
                                : props.params,
                    },
                    props.columns
                );
                resolve(response);
            } catch (error) {
                loading.value = false;
                reject(error);
            }
        }
    });
}
const fetch = async () => {
    return new Promise(async (resolve, reject) => {
        try {
            const response: any = await fetchData();
            data.value = response.data;
            page.value = response.page;
            perPage.value = response.perPage;
            total.value = response.total;
            pages.value = response.pages;
            loading.value = false;
            if (data.value.length === 0) {
                emit("empty");
            } else {
                emit("no-empty");
            }
            resolve(response);
        } catch (e) {
            reject(e)
        }
    });
}
const changePage = (pagination) => {
    page.value = pagination.page.value
    perPage.value = pagination.perPage.value
    expand.value = {};
    fetch();
}
const sortByColumn = (column) => {
    if (sortName.value !== column.name) {
        sortName.value = column.name;
        sortDirection.value = "asc";
    } else {
        sortDirection.value = sortDirection.value === "asc" ? "desc" : "asc";
    }
    fetch();
}
const onParentClick = (model) => {
    if (props.childrenHandler) {
        props.childrenHandler(model);
    }
}
const expandAction = (model) => {
    if (slots.expand) {
        expand.value[model.id] = !expand.value[model.id];
    } else if (
        props.children &&
        model[props.children] &&
        model[props.children].length > 0
    ) {
        expandChild.value[model.id] = !expandChild.value[model.id];
    }
}
const canShowField = (col) => {
    return (
        (!col.hasOwnProperty("visible") || col.visible)/* &&
        (col.name !== "id" ||
            (col.name === "id" && ["master", "developer"].includes(user().type)))*/
    );
}

fetch()

defineExpose({ search, clear, refresh, fetchData, fetch, changePage, loading, page, perPage, pages, total })

</script>
<style scoped lang="scss">
@import "@scss/config/config";
@import "@scss/mixins/local";
@import "@scss/mixins/user-select";

.crud-component {
    position: relative;

    .top-actions {
        position: relative;
    }

    .table-responsive {
        .table {
            $hover: rgba($yellow, 0.1);
            --bs-table-hover-bg: #{$hover};
            border-color: $gray-2;
            margin-bottom: 0;

            th,
            td {
                border-color: $gray-2;

                &.fit-content {
                    text-align: center;
                    white-space: nowrap;
                    width: 1%;
                }

                .expand-icon {
                    position: relative;
                    top: 4px;
                    font-size: 18px;
                    color: $blue;
                    cursor: pointer;
                }

                .add-child-icon {
                    position: relative;
                    top: 4px;
                    font-size: 18px;
                    color: $blue;
                    cursor: pointer;
                }

                .child-icon {
                    position: relative;
                    top: 4px;
                    font-size: 14px;
                    color: $gray-6;
                }
            }

            thead {
                th {
                    color: $gray-6;
                    @include user-select(none);

                    @include en {
                        text-align: left;
                    }

                    @include ar {
                        text-align: right;
                    }

                    &.sortable {
                        padding: 0;
                        vertical-align: middle;

                        >.link {
                            display: flex;
                            flex-direction: row;
                            text-decoration: none;
                            align-items: center;
                            color: $blue;
                            height: 100%;
                            padding: 0 10px;

                            .name {
                                &.active {
                                    @include en {
                                        margin-right: 10px;
                                    }

                                    @include ar {
                                        margin-left: 10px;
                                    }
                                }
                            }

                            .direction {
                                @include en {
                                    margin-left: auto;
                                }

                                @include ar {
                                    margin-right: auto;
                                }

                                color: $gray-6;
                            }
                        }
                    }
                }
            }

            tbody {
                border-top: 5px solid $gray-3 !important;
                border-bottom: 5px solid $gray-3 !important;

                tr {
                    &.empty-row {
                        td {
                            padding: 0;

                            @include en {
                                text-align: left;
                            }

                            @include ar {
                                text-align: right;
                            }

                            .alert {
                                margin: 0;
                                border-radius: 0;
                                border: none;
                                background: transparent;
                            }
                        }
                    }

                    &.expand {
                        >td {
                            padding: 0;

                            @include en {
                                text-align: left;
                            }

                            @include ar {
                                text-align: right;
                            }

                            .alert {
                                margin: 0;
                                border-radius: 0;
                                border: none;
                                background: transparent;
                            }
                        }
                    }
                }
            }
        }
    }
}
</style>
<template>
    <div
        class="crud-component"
        v-if="permitted"
    >
        <slot name="first"> </slot>
        <div class="top-actions mb-3">
            <div class="row">
                <div class="col-md-6">
                    <Search
                        v-model="filter"
                        @clear="clear"
                        @search="search"
                        v-if="!noSearchable"
                    >
                        <template
                            v-if="$slots['start-search']"
                            #start-search
                        >
                            <slot name="start-search"> </slot>
                        </template>
                        <template
                            v-if="$slots['before-search']"
                            #before-search
                        >
                            <slot name="before-search"> </slot>
                        </template>
                        <template
                            v-if="$slots['after-search']"
                            #after-search
                        >
                            <slot name="after-search"> </slot>
                        </template>
                        <template
                            v-if="$slots['end-search']"
                            #end-search
                        >
                            <slot name="end-search"> </slot>
                        </template>
                    </Search>
                    <slot
                        v-else
                        name="header-start"
                        :data="instance.ctx"
                        :exposed="instance.exposed"
                    ></slot>
                </div>
                <div class="col-md-6 d-flex flex-row justify-content-end">
                    <slot name="header-actions"> </slot>
                </div>
            </div>
        </div>
        <slot name="before"> </slot>
        <div class="table-responsive">
            <table class="table table-sm table-hover table-bordered table-striped">
                <thead>
                    <tr>
                        <th
                            v-if="$slots.expand || (children && !$slots.expand)"
                            class="fit-content"
                        >
                            &nbsp;
                        </th>
                        <template
                            v-for="(col, i) in columns"
                            :key="i"
                        >
                            <th
                                v-if="canShowField(col)"
                                scope="col"
                                :class="{
                                    'fit-content': col.fitContent,
                                    sortable: col.sortable,
                                }"
                            >
                                <template v-if="col.sortable">
                                    <a
                                        href="#"
                                        class="link"
                                        @click.prevent="sortByColumn(col)"
                                    >
                                        <slot :name="'label-' + col.name">
                                            <span
                                                class="name"
                                                :class="{ active: sortName === col.name }"
                                            >
                                                {{ col.label }}
                                            </span>
                                        </slot>
                                        <i
                                            v-if="sortName === col.name"
                                            class="direction mdi"
                                            :class="{
                                                'mdi-sort-alphabetical-descending':
                                                    sortDirection === 'desc',
                                                'mdi-sort-alphabetical-ascending':
                                                    sortDirection === 'asc',
                                            }"
                                        >
                                        </i>
                                    </a>
                                </template>
                                <template v-else>
                                    <slot :name="'label-' + col.name">
                                        <span class="name"> {{ col.label }} </span>
                                    </slot>
                                </template>
                            </th>
                        </template>
                        <th
                            v-if="$slots.actions"
                            class="fit-content"
                        >
                            {{ translate("Actions") }}
                        </th>
                    </tr>
                </thead>
                <tbody>
                    <slot
                        name="body"
                        v-bind:columns="columns"
                        v-bind:models="data"
                    >
                        <template v-if="data.length > 0">
                            <template
                                v-for="(model, i) in data"
                                :key="i"
                            >
                                <tr>
                                    <td
                                        v-if="$slots.expand"
                                        class="fit-content"
                                        @click="expandAction(model)"
                                    >
                                        <span class="name">
                                            <i
                                                class="expand-icon mdi"
                                                :class="{
                                                    'mdi-plus': !expand[model.id],
                                                    'mdi-minus': expand[model.id],
                                                }"
                                            >
                                            </i>
                                        </span>
                                    </td>
                                    <td
                                        v-if="children && model[children] && !$slots.expand"
                                        class="fit-content"
                                        @click="onParentClick(model)"
                                    >
                                        <span
                                            class="name"
                                            v-can="childrenHandlerPermission"
                                        >
                                            <i class="add-child-icon mdi mdi-plus"> </i>
                                        </span>
                                    </td>
                                    <template
                                        v-for="(col, j) in columns"
                                        :key="j"
                                    >
                                        <td
                                            :class="{
                                                'fit-content': col.fitContent,
                                                [`text-${col.align ? col.align : 'left'}`]: true,
                                                'align-middle': true,
                                            }"
                                            style="user-select: all"
                                            v-if="canShowField(col)"
                                        >
                                            <slot
                                                :name="'value-' + col.name"
                                                :model="model"
                                            >
                                                <span v-html="col.value && col.value(model)"> </span>
                                            </slot>
                                        </td>
                                    </template>
                                    <td
                                        v-if="$slots.actions"
                                        class="fit-content"
                                    >
                                        <slot
                                            name="actions"
                                            v-bind:model="model"
                                        > </slot>
                                    </td>
                                </tr>
                                <template v-if="
                                    children &&
                                    model[children] &&
                                    model[children].length > 0 &&
                                    expandChild[model.id]
                                ">
                                    <tr
                                        v-for="(child, j) in model[children]"
                                        :key="j"
                                    >
                                        <td class="fit-content">&nbsp;</td>
                                        <template
                                            v-for="(col, j) in columns"
                                            :key="j"
                                        >
                                            <td
                                                :class="{
                                                    'fit-content': col.fitContent,
                                                    [`text-${col.align ? col.align : 'left'}`]: true,
                                                    'align-middle': true,
                                                }"
                                                v-if="canShowField(col)"
                                            >
                                                <slot
                                                    :name="'value-' + col.name"
                                                    :model="child"
                                                >
                                                    <span v-html="col.value && col.value(child)"> </span>
                                                </slot>
                                            </td>
                                        </template>
                                        <td
                                            v-if="$slots.actions"
                                            class="fit-content"
                                        >
                                            <slot
                                                name="actions"
                                                v-bind:model="child"
                                            > </slot>
                                        </td>
                                    </tr>
                                </template>
                                <template v-if="$slots.expand && expand[model.id]">
                                    <tr class="expand">
                                        <td :colspan="length">
                                            <slot
                                                name="expand"
                                                v-bind:columns="columns"
                                                v-bind:model="model"
                                            >
                                            </slot>
                                        </td>
                                    </tr>
                                </template>
                            </template>
                        </template>
                        <template v-else>
                            <tr class="empty-row">
                                <td :colspan="length">
                                    <slot
                                        v-if="filter.length > 0"
                                        name="no-search-results"
                                    >
                                        <div
                                            class="alert alert-secondary"
                                            role="alert"
                                        >
                                            {{ translate("No search results for `:?`", filter) }}
                                        </div>
                                    </slot>
                                    <slot
                                        v-else
                                        name="no-data-found"
                                    >
                                        <div
                                            class="alert alert-secondary"
                                            role="alert"
                                        >
                                            {{ translate("No data found") }}.
                                        </div>
                                    </slot>
                                </td>
                            </tr>
                        </template>
                    </slot>
                </tbody>
                <tfoot v-if="$slots.footer">
                    <tr>
                        <td :colspan="length">
                            <slot name="footer"> </slot>
                        </td>
                    </tr>
                </tfoot>
            </table>
        </div>
        <slot name="after"> </slot>
        <pagination
            v-model:page="page"
            v-model:per-page="perPage"
            v-model:total="total"
            v-model:display="display"
            @change="changePage"
        >
        </pagination>
        <slot name="end"> </slot>
    </div>
    <div
        v-else
        class="text-muted text-center"
    >
        <i class="mdi mdi-lock"> </i>
        {{ translate("You don't have permission to view this data") }}.
    </div>
    <slot name="refresher">
        <Teleport
            v-if="refreshSelector"
            :to="refreshSelector"
        >
            <div
                class="spinner-border"
                :class="{ 'text-dark': !loaderLight, 'text-light': loaderLight }"
                role="status"
                v-if="loading"
            >
                <span class="visually-hidden">Loading...</span>
            </div>
            <span
                v-else
                class="mdi mdi-refresh"
                :class="{ 'text-dark': !loaderLight, 'text-light': loaderLight }"
                style="font-size:2em;cursor:pointer;"
                @click="refresh()"
            ></span>
        </Teleport>
    </slot>
</template>

<script setup lang="ts">
import { pagination } from "@/lib/helper/functions";
import { translate } from "@/lib/init";
import { computed, ref, watch } from "vue";
import DropDownMenu from "./bootstrap/DropDownMenu.vue";

const props: any = defineProps({
    page: {
        type: Number,
        default: () => 1,
    },
    perPage: {
        type: Number,
        default: () => 5,
    },
    total: {
        type: Number,
        default: () => 0,
    },
    pages: {
        type: Number,
        default: () => null,
    },
    display: {
        type: Number,
        default: () => 5,
    },
    sizes: {
        type: Array,
        default: () => [5, 10, 25, 50, 100],
    },
})

const emit = defineEmits(['update:page', 'update:perPage', 'update:total', 'update:display', 'change'])

const currentPage = ref(props.page);
const customPage = ref(props.page);
const pageSize = ref(props.perPage);
const pages = computed(() => Math.ceil(props.total / pageSize.value));
const items = computed(() =>
    pagination(currentPage.value, props.perPage, props.total, props.display)
);
const dropDown: any = ref(null);

watch([currentPage, pageSize], (v, ov) => {
    emit("update:page", currentPage);
    emit("update:perPage", pageSize);
    emit("update:total", props.total);
    emit("update:display", props.display);
    emit("change", {
        page: currentPage,
        perPage: pageSize,
        total: props.total,
        pages: pages,
        display: props.display,
    });
});

watch(pageSize, (v, ov) => {
    currentPage.value = 1
})

const goTo = (page) => {
    currentPage.value = page;
}
const increment = () => {
    customPage.value++;
    if (customPage.value > pages.value) {
        customPage.value = 1;
    }
}
const decrement = () => {
    customPage.value--;
    if (customPage.value < 1) {
        customPage.value = pages.value;
    }
}
const changeSize = (size) => {
    pageSize.value = size;
    dropDown.close()
}

defineExpose({ goTo, increment, decrement, changeSize })
</script>
<style scoped lang="scss">
@import "@scss/config/config";
@import "@scss/mixins/local";

.pagination-component {
    display: flex;
    flex-direction: row;
    justify-content: space-between;
    width: 100%;
    height: 40px;

    >.count {
        width: 150px;
        height: 100%;
        display: flex;
        flex-direction: column;
        justify-content: center;
        color: $gray-6;

        @include en {
            text-align: left;
        }

        @include ar {
            text-align: right;
        }
    }

    >.pages {
        flex: 1 1 0%;
        display: flex;
        flex-direction: column;
        height: 100%;

        .pagination {
            flex: 1 1 0%;
            display: flex;
            flex-direction: row;
            align-items: center;
            justify-content: flex-end;
            margin: 0;
            padding: 0;
            gap: 0;

            >.page-item {
                >.page-link {
                    border-radius: 0 !important;
                    color: $blue;
                    border-color: $gray-6;

                    &:focus {
                        box-shadow: none;
                    }
                }

                &.active {
                    .page-link {
                        background: $blue;
                        border-color: $blue;
                        color: $white;
                    }
                }

                &.disabled {
                    cursor: not-allowed;

                    .page-link {
                        color: $gray-3;
                    }
                }
            }
        }
    }

    >.per-page {
        width: 100px;
        min-width: 100px;
        height: 100%;
        display: flex;
        flex-direction: column;

        .dropdown {
            flex: auto;
            display: flex;
            flex-direction: column;
            justify-items: flex-end;
            justify-content: center;

            @include en() {
                margin-left: 10px;
            }

            @include ar() {
                margin-right: 10px;
            }

            .btn {
                width: auto;
            }

            .dropdown-menu {
                border-radius: 0;

                .dropdown-item {
                    @include en {
                        text-align: left;
                    }

                    @include ar {
                        text-align: right;
                    }
                }
            }
        }
    }
}
</style>
<template>
    <div class="pagination-component">
        <div
            class="count"
            v-if="total > 0"
        >{{ translate(':?-:? of :? rows', ((perPage * currentPage) - (perPage - 1)), perPage * currentPage <= total ? perPage * currentPage : total, total) }}</div>

        <nav
            aria-label="Page navigation"
            v-if="items.length > 1"
            class="pages"
        >
            <ul class="pagination pagination-sm">
                <li
                    class="page-item"
                    :class="{ 'disabled': currentPage === 1 }"
                >
                    <a
                        class="page-link"
                        href="#"
                        tabindex="-1"
                        aria-disabled="true"
                        @click.prevent="goTo(currentPage - 1)"
                    >
                        <i class="mdi mdi-chevron-left"></i>
                    </a>
                </li>
                <li
                    class="page-item"
                    v-for="p in items"
                    :key="p"
                    :class="{ 'active': p === currentPage }"
                >
                    <span
                        class="page-link"
                        v-if="p === currentPage"
                    >{{ p }}</span>
                    <a
                        v-else
                        class="page-link"
                        href="#"
                        @click.prevent="goTo(p)"
                    >{{ p }}</a>
                </li>
                <li
                    class="page-item"
                    :class="{ 'disabled': currentPage === pages }"
                >
                    <a
                        class="page-link"
                        href="#"
                        @click.prevent="goTo(currentPage + 1)"
                    >
                        <i class="mdi mdi-chevron-right"></i>
                    </a>
                </li>
            </ul>
        </nav>
        <div class="per-page">
            <DropDownMenu
                v-if="total > 0"
                ref="dropDown"
                :title="`${perPage} ${translate('rows')}`"
            >
                <template v-for="(size, i) in sizes">
                    <li
                        v-if="i === 0 || (sizes.at(i - 1) ?? 0) <= total"
                        :key="i"
                    >
                        <a
                            class="dropdown-item"
                            href="#"
                            @click.prevent="changeSize(size)"
                        >{{ size }} {{ translate("rows") }}</a>
                    </li>
                </template>
            </DropDownMenu>
        </div>
    </div>
</template>

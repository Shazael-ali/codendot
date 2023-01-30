<template>
    <div
        class="dropdown"
        v-click-outside="close"
    >
        <button
            class="btn btn-primary btn-sm dropdown-toggle"
            type="button"
            :id="id"
            data-bs-toggle="dropdown"
            aria-expanded="false"
            ref="dropdown"
        >{{ title }}</button>
        <ul
            class="dropdown-menu"
            :aria-labelledby="id"
            :class="{ 'dropdown-menu-right': language() === 'en', 'dropdown-menu-left': language() === 'ar' }"
        >
            <slot name="default"></slot>
        </ul>
    </div>
</template>
<script lang="ts">
import { computed, ref, nextTick, onMounted } from "vue"
import { Dropdown } from "bootstrap"
import { language } from "@/lib/init";

export default {
    name: 'drop-down-menu',
    props: {
        title: String,
    },
    setup (props, context) {
        const dropdown = ref(null);
        const dd: any = ref(null)
        const id = computed(() => `drop-down-menu-${new Date().getTime()}`)

        const open = () => {
            dd.value._menu.style.display = "block";
        }

        const close = () => {
            dd.value._menu.style.display = "none";
        }

        onMounted(() => {
            nextTick(() => {
                setTimeout(() => {
                    dd.value = new Dropdown(dropdown.value)
                    dd.value._element.addEventListener('show.bs.dropdown', function (e) {
                        open()
                    })
                }, 1000)
            })
        })

        return { dropdown, dd, id, open, close, language };
    }
}
</script>

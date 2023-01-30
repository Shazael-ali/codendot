<script setup lang="ts">
import { ref } from 'vue';

type Tab = {
    name: string
    label: string
    disabled?: boolean
    icon?: string | false
}

type Props = {
    type?: 'tabs' | 'pills' | 'nav'
    tabs: Tab[],
    alignment?: 'start' | 'center' | 'end'
    vertical?: boolean
    fill?: boolean
    justified?: boolean
    responsive?: boolean
}

const { type, tabs, alignment, vertical, fill, justified, responsive } = withDefaults(defineProps<Props>(), {
    type: 'nav',
    alignment: 'start',
    vertical: false,
    fill: false,
    justified: false,
    responsive: false,
})

const active = ref<string>(tabs[0]?.name ?? '')

const emit = defineEmits(['select'])

const select = (tab: Tab) => {
    active.value = tab.name
    emit('select', tab)
}
</script>
<style scoped lang="scss">

</style>
<template>
    <ul
        class="nav"
        :class="{
            'nav-tabs': type === 'tabs',
            'nav-pills': type === 'pills',
            'nav-fill': fill,
            'nav-justified': justified,
            'flex-column': vertical,
            'justify-content-start': alignment === 'start',
            'justify-content-center': alignment === 'center',
            'justify-content-end': alignment === 'end',
            'flex-sm-row': responsive,
        }"
        role="tablist"
    >
        <template
            v-for="(tab, i) in tabs"
            :key="i"
        >
            <li
                class="nav-item"
                :class="{
                    'flex-sm-fill': responsive,
                    'text-sm-center': responsive,
                }"
            >
                <a
                    href="#"
                    class="nav-link"
                    :class="{ disabled: tab.disabled ?? false, active: active === tab.name }"
                    :id="`tab-${tab.name}`"
                    aria-current="page"
                    @click.prevent="select(tab)"
                    :disabled="tab.disabled"
                >
                    <slot
                        :name="`${tab.name}-tab`"
                        :tab="tab"
                    >
                        <template v-if="tab.icon">
                            <span :class="{ mdi: true, [tab.icon]: true }"></span>&nbsp;</template><span>{{ tab.label }}</span>
                    </slot>
                </a>
            </li>
        </template>
    </ul>
</template>

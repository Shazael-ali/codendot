<script lang="ts">
export default {
    name: "Badge",
    inheritAttrs: false,
};  
</script>
<script setup lang="ts">
interface Props {
    h?: number; //Select text heading size(default type)
    text?: string;
    badge?: string;
    button: boolean;
    positioned: boolean;
    count?: string; //just for the positioned type
    popup?: boolean;//just for the positioned type
    popupLabel?: string;//just for the positioned type
}
const { h, text, button, positioned, count, popup, popupLabel } = withDefaults(defineProps<Props>(), {
    h: 1,
    text: 'Content',
    badge: 'Badge',
    button: false,
    positioned: false,
    count:'99+',
    popup: false,
    popupLabel: 'unread messages',
});
</script>
<style scoped lang="scss">

</style>
<template>
    <template v-if="button">
        <button type="button" class="btn btn-light " v-bind="$attrs">
            <slot>{{ text }}</slot>
            <span class="badge bg-secondary">4</span>
        </button>
    </template>
    <template v-else-if="positioned">
        <button type="button" class="btn btn-light position-relative" v-bind="$attrs">
            <slot>{{ text }}</slot>
            <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">
                {{ count }}
                <span :class="{ 'visually-visible': popup ,'visually-hidden': !popup}">{{ popupLabel }}</span>
            </span>
        </button>
    </template>
    <template v-else>
        <template v-if="h == 1">
            <h1 v-bind="$attrs">
                <slot>
                    {{ text }}
                </slot>
                <span class="badge bg-secondary">
                    <slot name="badge">{{ badge }}</slot>
                </span>
            </h1>
        </template>
        <template v-else-if="h == 2">
            <h2 v-bind="$attrs">
                <slot>
                    {{ text }}
                </slot>
                <span class="badge bg-secondary">
                    <slot name="badge">{{ badge }}</slot>
                </span>
            </h2>
        </template>
        <template v-else-if="h == 3">
            <h3 v-bind="$attrs">
                <slot>
                    {{ text }}
                </slot>
                <span class="badge bg-secondary">
                    <slot name="badge">{{ badge }}</slot>
                </span>
            </h3>
        </template>
        <template v-else-if="h == 4">
            <h4 v-bind="$attrs">
                <slot>
                    {{ text }}
                </slot>
                <span class="badge bg-secondary">
                    <slot name="badge">{{ badge }}</slot>
                </span>
            </h4>
        </template>
        <template v-else-if="h == 5">
            <h5 v-bind="$attrs">
                <slot>
                    {{ text }}
                </slot>
                <span class="badge bg-secondary">
                    <slot name="badge">{{ badge }}</slot>
                </span>
            </h5>
        </template>
    </template>
</template>

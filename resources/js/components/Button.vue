<script lang="ts">
export default {
    name: "Button",
    inheritAttrs: false,
};
</script>
<script setup lang="ts">
import { withDefaults, ref } from 'vue';

type Props = {
    text?: string | false,
    loadingText?: string | false,
}

const { text, loadingText } = withDefaults(defineProps<Props>(), {
    text: false,
    loadingText: false,
})

const loader = ref(false);
const disabled = ref(false);

const stop = () => {
    loader.value = false;
    disabled.value = false;
};

const start = () => {
    loader.value = true;
    disabled.value = true;
    return stop;
};

defineExpose({ start, stop })
</script>
<style scoped lang="scss">

</style>
<template>
    <button
        class="button"
        v-bind="$attrs"
        :disabled="disabled"
    >
        <template v-if="loader">
            <div
                class="spinner-border spinner-border-sm"
                role="status"
            >
                <span class="visually-hidden">Loading...</span>
            </div>
            &nbsp;
            <span v-if="loadingText">{{ loadingText }}</span>
        </template>
        <slot v-else>
            <span>{{ text }}</span>
        </slot>
    </button>
</template>

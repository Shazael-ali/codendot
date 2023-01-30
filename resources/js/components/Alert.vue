<script lang="ts">
export default {
    name: "Alert",
    inheritAttrs: false,
};  
</script>
<script setup lang="ts">
interface Props {
    content?: any;
}
const { content } = withDefaults(defineProps<Props>(), {
    content: 'Alert',
});
</script>
<style scoped lang="scss">
</style>
<template>
    <div class="alert" v-bind="$attrs" role="alert">
        <slot>
            {{ content }}
        </slot>
    </div>
</template>
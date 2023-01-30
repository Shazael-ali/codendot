<script lang="ts">
export default {
    name: "Popover",
    inheritAttrs: false,
};
</script>
<script setup lang="ts">
import { onMounted, ref, nextTick, onUnmounted } from 'vue';
import { Popover } from 'bootstrap';
import { createSlotRef } from "@/hooks/slot-ref"

type OffsetsFunction = ({
    popper,
    reference,
    placement,
}: any) => [number, number];

interface Props {
    title?: string;
    trigger?: 'hover' | 'focus' | 'click' | 'manual';
    animation?: boolean;
    delay?: number | any;
    customClass?: string;
    container?: any;
    disabled?: boolean;
    placement?: 'auto' | 'top' | 'bottom' | 'left' | 'right';
    offset?: string | OffsetsFunction | number[];
}
const { title, animation, delay, customClass, container, trigger, disabled,
    placement, offset } = withDefaults(defineProps<Props>(), {
        title: '',
        trigger: 'hover',
        animation: true,
        delay: 0,
        customClass: '',
        container: false,
        placement: 'auto',
        disabled: false,
        offset: () => [0, 8],
    });

const popover = ref<any>(null)

const [target, setTarget] = createSlotRef()
const [content, setContent] = createSlotRef()
const [template, setTemplate] = createSlotRef()

const toX = ref<any>(null)


const createPopover = () => {
    popover.value = new Popover(target.value, {
        title: title,
        content: content.value, // content.value?.cloneNode(true),
        trigger: trigger,
        animation: animation,
        delay: delay,
        customClass: customClass,
        container: container,
        placement: placement,
        template: template.value.outerHTML,
        offset: offset,
        html: true,
    })
    nextTick(() => {
        toX.value?.remove();
    })
}

const toggle = () => {
    popover.value.toggle()
}
const open = () => {
    popover.value.show()
}
const close = () => {
    popover.value.hide()
}

defineExpose({ open, close, toggle })

onMounted(() => {
    createPopover()
})

onUnmounted(() => {
    popover.value?.dispose()
})
</script>
<style scoped lang="scss">

</style>

<template>
    <slot :element="setTarget">
        <button type="button" class="btn" ref="popoverElt">btn</button>
    </slot>
    <Teleport to="body">
        <div style="display: none;" ref="toX">
            <slot name="content" :element="setContent"></slot>
            <slot name="template" :element="setTemplate">
                <div class="popover" role="tooltip" v-bind="$attrs" :ref="setTemplate">
                    <div class="popover-arrow"></div>
                    <h3 class="popover-header"></h3>
                    <div class="popover-body"></div>
                </div>
            </slot>
        </div>
    </Teleport>
</template>
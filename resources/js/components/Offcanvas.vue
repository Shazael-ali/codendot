<script lang="ts">
export default {
    name: "Offcanvas",
    inheritAttrs: false,
};  
</script>
<script setup lang="ts">
import { onMounted, onUnmounted, ref, Teleport } from 'vue';
import { Offcanvas } from 'bootstrap';


interface Props {
    title?: string | false;
    type?: string;
    fullScreen?: boolean;
    label?: string;
    empty?: boolean;
    buttonAttrs?: any;
    backdrop?: boolean;
    keyborad?: boolean;
    scroll?: boolean;
    container?: boolean;

}
const { title, label, type, fullScreen, empty, buttonAttrs, backdrop, keyborad, scroll, container } = withDefaults(defineProps<Props>(), {
    title: false,
    type: 'end',
    fullScreen: false,
    empty: false,
    label: 'Offcanvas',
    buttonAttrs: {},
    backdrop: true,
    keyborad: true,
    scroll: true,
    container: false,
});

const offElement = ref<any>(null)
const offcanvas = ref<any>(null)

const createOffcanvas = () => {
    offcanvas.value = new Offcanvas(offElement.value, {
        backdrop: backdrop,
        keyborad: keyborad,
        scroll: scroll,
    })
}

const open = () => {
    offcanvas.value.show()

}

const close = () => {
    offcanvas.value.hide()
}
//The function defineExpose give to possibality of use  some component functions from outside 
defineExpose({ open, close })

onMounted(() => {
    createOffcanvas()
})
onUnmounted(() => {
    offcanvas.value?.dispose()
})
</script>
<style scoped lang="scss">
.fullScreen {
    width: 100vw;
    height: 100vh;
}

.btn {
    border: none;
    outline: none;

    &:focus {
        border: none;
        outline: none;
    }
}

.offcanvas-body {
    padding: 0;
}
</style>
<style lang="scss">
.btn-close {

    box-shadow: none;

    &:focus {
        box-shadow: none;
    }
}
</style>
<template>
    <button @click="open" class="btn" v-bind="buttonAttrs" type="button">
        <slot name="button">{{ label }}</slot>
    </button>
    <Teleport to="body">
        <div tabindex="-1" :class="[{ 'fullScreen': fullScreen }, 'offcanvas offcanvas-' + type]" ref="offElement"
            v-bind="$attrs">
            <div v-if="!empty" class="offcanvas-header" :class="{ container: 'container' }">
                <h5 v-if="title">{{ title }}</h5>
                <slot name="logo"></slot>
                <button @click="close" type="button" class="btn-close btn-close-white text-reset"></button>
            </div>
            <button v-else @click="close" type="button" class="btn-close  btn-close-white text-reset"></button>
            <div class="offcanvas-body">
                <slot></slot>
            </div>
        </div>
    </Teleport>
</template>
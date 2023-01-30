<script lang="ts">
export default {
    name: "Collapse",
    inheritAttrs: false,
};  
</script>
<script setup lang="ts">
import { computed, getCurrentInstance, onMounted, ref } from 'vue';
import { Collapse } from 'bootstrap';

interface Props {
    label?: string;
    content?: string;
    toggle?: boolean;
    parent?: boolean;
    buttonAttrs?: any;
}
const { label, content, parent, toggle, buttonAttrs } = withDefaults(defineProps<Props>(), {
    label: 'Collapse',
    content: 'content',
    toggle: false,
    parent: false,
    buttonAttrs: {},
});

const instance = getCurrentInstance()
const parentName = instance?.ctx?.$parent?.name ?? null
const isAccordion = computed(() => parentName === 'Accordion')

const collElement = ref<any>(null)
const collapser = ref<any>(null)
const collapsed = ref<boolean>(!toggle)

const createCollapse = () => {

    collapser.value = new Collapse(collElement.value, {
        toggle: toggle,
        parent: parent
    })
}


const toggler = () => {
    console.log(collapser.value);

    collapser.value?.toggle()
    collapsed.value = !collapsed.value
}

const open = () => {

    collapser.value?.show()
    if (collapsed.value) {
        collapsed.value = !collapsed.value
    }
}

const close = () => {
    collapser.value?.hide()
    if (!collapsed.value) {
        collapsed.value = !collapsed.value
    }
}


defineExpose({ open, close, toggler })

onMounted(() => {
    createCollapse()
})

</script>
<style scoped lang="scss">
.accordion-collapse {
    .card {
        border-radius: 0;
    }
}
</style>
<template>
    <template v-if="isAccordion">
        <div @click="$emit('closeOthers') ; toggler();" class="btn w-100 text-start accordion-button"
            :class="{ 'collapsed': collapsed }" v-bind="buttonAttrs" type="button">
            <slot name="button">{{ label }}</slot>
        </div>
    </template>
    <template v-else>
        <button @click="toggler" class="btn" v-bind="buttonAttrs" type="button">
            <slot name="button">{{ label }}</slot>
        </button>
    </template>
    <div class="collapse" :class="{ 'accordion-collapse': isAccordion }" v-bind="$attrs" ref="collElement">
        <div class="card card-body">
            <slot>{{ content }}</slot>
        </div>
    </div>

</template>
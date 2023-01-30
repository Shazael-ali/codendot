<script lang="ts">
export default {
    name: "Accordion",
    inheritAttrs: false,
};  
</script>
<script setup lang="ts">
import { ref } from 'vue';
import Collapse from '@/components/Collapse.vue';

interface item {
    label: string;
    content: any;
    toggle?: boolean;
    parent?: boolean;
}

interface Props {
    items?: item[];
    solo?: boolean;
}
const { items, solo } = withDefaults(defineProps<Props>(), {
    solo: true,
});

const references = ref<any>([])

const closeOthers = (index: number) => {
    if (solo) {
        let arr = references.value
        arr.forEach((element, i: number) => {
            if (index !== i) {
                element.close()
            }
        });
    }
}

defineExpose({ closeOthers, name: 'Accordion' })

</script>

<style scoped lang="scss">

</style>

<template>
    <div class="accordion">
        <slot>
            <Collapse v-if="items" v-for="(item, l) in items" @close-others="() => closeOthers(l)"
                :ref="(el) => references.push(el)" :parent="item.parent" :toggle="item.toggle" :label="item.label"
                :content="item.content"></Collapse>
        </slot>
    </div>
</template>
<script setup lang="ts">
import { ref } from 'vue';
import Nodes from './Nodes.vue';

type Props = {
    modelsFactory: (parent: any, callback: (data: any) => void) => void,
}

const { modelsFactory } = defineProps<Props>()

const children = ref<any>([])

modelsFactory(null, (data: any) => {
    children.value = data
})
</script>
<style scoped lang="scss">

</style>
<template>
    <KeepAlive>
        <Nodes :models-factory="modelsFactory" :children="children">
            <template #="{ model }">
                <slot name="default" :model="model"></slot>
            </template>
        </Nodes>
    </KeepAlive>
</template>
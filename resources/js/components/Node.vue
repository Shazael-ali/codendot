<script setup lang="ts">
import { ref } from 'vue';
import Nodes from './Nodes.vue';

type Props = {
    model: any
    index: number
    modelsFactory: (parent: any, callback: (data: any) => void) => void,
}

const { model, index, modelsFactory } = defineProps<Props>()

const expanded = ref<boolean>(false)
const children = ref<any>([])

const toggle = () => {
    expanded.value = !expanded.value
}

modelsFactory(model, (data: any) => {
    children.value = data
})

</script>
<style scoped lang="scss">
.node {

    .node-header {
        display: flex;
        border: none;

        .toggle {}

        .content {
            display: flex;
            margin-left: auto;
        }
    }

}
</style>
<template>
    <KeepAlive>
        <div class="node">
            <div class="node-header">
                <div v-if="(children.length > 0)" class="toggle" @click.stop="toggle">
                    <span class="mdi" :class="{ 'mdi-menu-down': !expanded, 'mdi-menu-up': expanded }"></span>

                </div>
                <div class="content">
                    <slot name="default" :model="model"></slot>
                </div>
            </div>
            <div v-if="expanded" class="node-body">
                <Nodes :parent="model" :models-factory="modelsFactory" :children="children">
                    <template #="{ model }">
                        <slot name="default" :model="model"></slot>
                    </template>
                </Nodes>
            </div>
        </div>
    </KeepAlive>
    
</template>
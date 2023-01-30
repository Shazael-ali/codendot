<script setup lang="ts">
import Node from "./Node.vue";

type Props = {
    modelsFactory: (parent: any, callback: (data: any) => void) => void,
    parent?: any,
    children: any[],

}
const { modelsFactory, parent, children } = withDefaults(defineProps<Props>(), {
    parent: null
});
</script> 
<style scoped lang="scss">
.nodes {
    margin-top: 1rem;

    ul {
        list-style: none;
        margin: 0;
        padding: 0;

        li {
            font-size: 1.4rem;
            width: 100%;
        }
    }
}
</style>
<template>
    <!-- <KeepAlive> -->
    <div v-if="(children.length > 0)" class="nodes">
        <ul>
            <li v-for="(model, index) in children" :key="index">
                <Node :model="model" :index="index" :models-factory="modelsFactory">
                    <template #="{ model }">
                        <slot name="default" :model="model"></slot>
                    </template>
                </Node>
            </li>
        </ul>
    </div>
    <!-- </KeepAlive> -->
</template>
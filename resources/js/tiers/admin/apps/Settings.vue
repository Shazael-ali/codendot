<script setup lang="ts">
import TabContent from '@/components/bootstrap/TabContent.vue';
import Navs from '@/components/bootstrap/Navs.vue';
import { computed, onMounted, ref } from 'vue';
import { system } from '@/lib/init';
import AttrsInput from '@/components/form/inputs/AttrsInput.vue';


const tabContent = ref<any>(null)

const tabs = computed(() => {
    return [...Object.entries(system()?.setting).map(([key, config]: any) => {
        return {
            name: key,
            label: config.title,
            icon: 'mdi-tune-vertical'
        }
    })]
})

const select = (tab: any) => {
    tabContent.value.select(tab)
}

onMounted(() => {
    Object.entries(system()?.setting).forEach(([key, config]: any) => {
        console.log('key', key)
        console.log('config', config)
    })
})

</script>
<style scoped lang = "scss" >

</style>
<template>
    <Navs type="pills" :tabs="tabs" alignment="center" @select="select" style="flex: auto;"></Navs>
    <TabContent :tabs="tabs" type="tabs" disable-navs ref="tabContent">
        <template #navs></template>
        <template v-for="(group, i) in tabs" :key="group.name" #[group.name]="{ tab }">
            <div v-if="model.attrs3.length > 0" :class="{ [settingsCols]: true }">
                <AttrsInput :model="model.attrs3" />
            </div>
        </template>
    </TabContent>
</template>
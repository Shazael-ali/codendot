<script setup lang="ts">
import TabContent from '@/components/bootstrap/TabContent.vue';
import Navs from '@/components/bootstrap/Navs.vue';
import { computed, onMounted, ref } from 'vue';
import { system } from '@/lib/init';
import SettingItem from '../components/SettingItem.vue';


const tabContent = ref<any>(null)

const fieldsList = Object.entries(system()?.['setting']).map(([key, config]: any) => {
    return {
        name: key,
        fields: config.fields,
    }
})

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

</script>
<style scoped lang = "scss" >

</style>
<template>
    <Navs type="pills" :tabs="tabs" alignment="center" @select="select" style="flex: auto;"></Navs>
    <TabContent :tabs="tabs" type="tabs" disable-navs ref="tabContent">
        <template #navs></template>
        <template v-for="(group, i) in fieldsList" :key="i" #[group.name]="{ tab }">
            <div class="row">
                <template v-for="(setting, l) in group.fields" :key="l">
                    <SettingItem :field="setting" :groupName="group.name"></SettingItem>
                </template>
            </div>
        </template>
    </TabContent>
</template>
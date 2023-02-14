<script setup lang="ts">
import TabContent from '@/components/bootstrap/TabContent.vue';
import Navs from '@/components/bootstrap/Navs.vue';
import { computed, ref } from 'vue';
import { system } from '@/lib/init';
import SettingInput from '@/components/form/inputs/SettingInput.vue';
import { Setting } from '@/forms/setting';
import { createModel } from '@/hooks/model';
import { api } from '@/lib/api';

const [model, newModel, destroyModel] = createModel(Setting)

const tabContent = ref<any>(null)
const fieldsList = ref<any>([])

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

const generateModel = (setting: any) => {
    newModel(setting)
    return model.value;
}

const fetchSettings = (groups: any[]) => {
    for (let i = 0; i < groups.length; i++) {
        let startWith = groups[i];
        api().get(`/settings?startWith=${startWith}`).then(({ data }: any) => {
            let settingGroup = {
                name: startWith,
                settings: data
            }
            fieldsList.value.push(settingGroup)
        })
    }
}

fetchSettings(Object.keys(system()?.setting));

</script>
<style scoped lang = "scss" >

</style>
<template>
    <Navs type="pills" :tabs="tabs" alignment="center" @select="select" style="flex: auto;"></Navs>
    <TabContent :tabs="tabs" type="tabs" disable-navs ref="tabContent">
        <template #navs></template>
        <template v-for="(group, i) in tabs" :key="group.name" #[group.name]="{ tab }">
            <template v-if="fieldsList.length > 0" v-for="(settingGroup, l) in fieldsList" :key="l">
                <template v-if="settingGroup.name == group.name" v-for="(setting, i) in settingGroup.settings" :key="i">
                    <SettingInput :model="generateModel(setting)"></SettingInput>
                </template>
            </template>
        </template>
    </TabContent>
</template>
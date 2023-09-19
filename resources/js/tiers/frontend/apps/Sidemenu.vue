
<script setup lang="ts">
import Menu from '@/tiers/frontend/apps/Menu.vue';
import Offcanvas from '@/components/Offcanvas.vue';
import { onMounted, ref } from 'vue';
interface Item {
    label: string;
    url: string;
    sub: Item[];
    id?: string;
}
interface Props {
    list: Item[];
    location?: string;
}
const { list, location } = withDefaults(defineProps<Props>(), {
    location: '',
});

const offElt = ref<any>(null)

onMounted(() => {
    const projectsScrollElement = document.getElementById('projectsScroll-mobile') as HTMLElement

    if (projectsScrollElement) {
        projectsScrollElement.addEventListener('click', () => {

            offElt?.value.close()
        });
    }
})

</script>
<style scoped lang="scss"></style>
<template>
    <Offcanvas empty ref="offElt">
        <template #button>
            <div class="burger"></div>
        </template>
        <Menu :list="list" :location="location" socials></Menu>
    </Offcanvas>
</template>

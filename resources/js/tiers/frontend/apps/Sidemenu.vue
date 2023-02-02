
<script setup lang="ts">
import Menu from '@/tiers/frontend/apps/Menu.vue';
import Offcanvas from '@/components/Offcanvas.vue';
interface Item {
    'label': string;
    'url': string;
    'sub': Item[];
}
interface Props {
    list: Item[];
    location?: string;
}
const { list, location } = withDefaults(defineProps<Props>(), {
    location: '',
});


</script>
<style scoped lang="scss">

</style>
<template>
    <Offcanvas empty>
        <template #button>
            <span>Menu</span>
            <div class="burger"></div>
        </template>
        <Menu :list="list" :location="location" socials></Menu>
    </Offcanvas>

</template>

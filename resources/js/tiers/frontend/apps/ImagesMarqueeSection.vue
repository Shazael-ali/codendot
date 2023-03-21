<script setup lang="ts">
import ImagesMarquee from '@/components/ImagesMarquee.vue';
import { ref, onMounted, nextTick } from 'vue';

type Props = {
    images: any[],
}
const props = defineProps<Props>();
const images = ref<string[]>(props.images)


const marqueeOne = ref<any>(null)


const toggle1 = () => {
    if (marqueeOne.value.state() === 'running') {
        marqueeOne.value.pause()
    } else {
        marqueeOne.value.play()
    }
}

onMounted(() => {

})

</script>
<style scoped lang="scss"></style>
<template>
    <ImagesMarquee :images="images" :speed="30" ref="marqueeOne" @click="toggle1">

    </ImagesMarquee>
</template>
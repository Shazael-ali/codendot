<script setup lang="ts">
import { onMounted, ref } from 'vue';
import Swiper from 'swiper';
import { info } from "@/lib/init"

interface item {
    image?: string;
}

type Props = {
    gallery: any
}

const props = withDefaults(defineProps<Props>(), {

})

const swiper = ref<any>(null)
const swiperElt = ref<any>(null);
const list = props.gallery.attrs.images

onMounted(() => {
    if (info().isMobile) {
        swiper.value = new Swiper(swiperElt.value, {
            slidesPerView: "auto",
            spaceBetween: 30,
            // slidesPerGroup: 1,
            loop: true,
        });
    } else if (info().isTablet) {
        swiper.value = new Swiper(swiperElt.value, {
            slidesPerView: "auto",
            spaceBetween: 30,
            // slidesPerGroup: 1,
            loop: true,
        });
    } else {
        swiper.value = new Swiper(swiperElt.value, {
            slidesPerView: "auto",
            spaceBetween: 30,
            // slidesPerGroup: 1,
            loop: true,
        });
    }
})
</script>
<style scoped lang="scss"></style>
<template>
    <div v-if="list.length > 0" ref="swiperElt" class="swiper images-swiper">
        <div class="swiper-wrapper">
            <div v-for="(item, i) in list" :key="i" class="swiper-slide">
                <div class="content">
                    <img :src="item.url" alt="" class="slide-image">
                </div>
            </div>
        </div>
    </div>
</template>

<script setup lang="ts">
import { onMounted, ref } from 'vue';
import Swiper from 'swiper';
import { info } from "@/lib/init"

interface item {
    logo?: string;
    bgImage?: string;
    description?: string;
    technologies?: string[];
    accentColor?: string;
}

type Props = {
    list: item[]
}

const props = withDefaults(defineProps<Props>(), {

})

const swiper = ref<any>(null)
const swiperElt = ref<any>(null);

onMounted(() => {
    console.log(props.list);


    if (info().isMobile) {
        swiper.value = new Swiper(swiperElt.value, {
            slidesPerView: 1.2,
            spaceBetween: 0,
            slidesPerGroup: 1,
            loop: false,
        });
    } else if (info().isTablet) {
        swiper.value = new Swiper(swiperElt.value, {
            slidesPerView: 2.2,
            spaceBetween: 0,
            slidesPerGroup: 1,
            loop: false,
        });
    } else {
        swiper.value = new Swiper(swiperElt.value, {
            slidesPerView: 3.2,
            spaceBetween: 0,
            slidesPerGroup: 1,
            loop: false,
        });
    }

})
</script>
<style scoped lang="scss">

</style>
<template>
    <div v-if="list.length > 0" ref="swiperElt" class="swiper projects-swiper">
        <div class="swiper-wrapper">
            <div v-for="(item, i) in list" :key="i" class="swiper-slide" v-css-vars="{
                '--projectColor': `${item.accentColor}`,
                '--projectLogo': `url(${item.logo})`,
                '--projectBg': `url(${item.bgImage})`
            }">
                <div class="content">
                    <div class="logo"></div>
                    <div class="technologies">
                    </div>
                    <div class="bottom-popup">
                        <p>{{ item.description }}</p>
                        <ul>
                            <li v-for="(tech, l) in item.technologies" :key="l">
                                {{ tech }}
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>

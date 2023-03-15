<script setup lang="ts">
import { onMounted, ref } from 'vue';
import Swiper from 'swiper';
import { info } from "@/lib/init"
import { api } from '@/lib/api';

// interface item {
//     logo?: string;
//     backgroundImage?: string;
//     description?: string;
//     features?: string[];
//     accentColor?: string;
// }

// type Props = {
//     list: item[]
// }

// const props = withDefaults(defineProps<Props>(), {

// })


const list = ref<any>([])
const swiper = ref<any>(null)
const swiperElt = ref<any>(null);
const baseUrl = info().url?.base

const fetchProjects = () => {
    list.value = []
    api().get('/contents/projects?expand=local,seo,url').then(({ data }: any) => {
        list.value = data;
    })
}

fetchProjects();

onMounted(() => {
    console.log(list);

    if (info().isMobile) {
        swiper.value = new Swiper(swiperElt.value, {
            slidesPerView: 1.2,
            spaceBetween: 0,
            slidesPerGroup: 1,
            loop: true,
        });
    } else if (info().isTablet) {
        swiper.value = new Swiper(swiperElt.value, {
            slidesPerView: 2.2,
            spaceBetween: 0,
            slidesPerGroup: 1,
            loop: true,
        });
    } else {
        swiper.value = new Swiper(swiperElt.value, {
            slidesPerView: 3.2,
            spaceBetween: 0,
            slidesPerGroup: 1,
            loop: true,
        });
    }

})
</script>
<style scoped lang="scss"></style>
<template>
    <div ref="swiperElt" class="swiper projects-swiper">
        <div class="swiper-wrapper">
            <div v-if="list.length > 0" v-for="(item, i) in list" :key="i" class="swiper-slide" v-css-vars="{
                '--projectColor': `${item.attrs.accentColor}`,
                '--projectLogo': `url(${item.attrs.logo.url})`,
                '--projectBg': `url(${item.attrs.backgroundImage.url})`
            }">
                <a :href="item.url" class="content">
                    <div class="logo">
                        <div class="bg"></div>
                    </div>
                    <div class="technologies">
                        <div class="device" :class="item.attrs.direction"></div>
                    </div>
                    <div class="bottom-popup">
                        <p>{{ item.attrs.description }}</p>
                        <ul>
                            <li v-for="(tech, l) in item.attrs.features" :key="l">
                                {{ tech.name }}
                            </li>
                        </ul>
                    </div>
                </a>
            </div>
        </div>
    </div>
</template>

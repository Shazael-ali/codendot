<script setup lang="ts">
import { onMounted, ref } from 'vue';
import Swiper from 'swiper';
import { info } from "@/lib/init"

interface item {
    clientName?: string;
    clientPosition?: string;
    testimonial?: string;
    companyLogo?: string;
}

type Props = {
    list: item[]
}

const props = withDefaults(defineProps<Props>(), {

})

const swiper = ref<any>(null)
const swiperElt = ref<any>(null);
const paginationElt = ref<any>(null);

onMounted(() => {

    if (info().isMobile) {
        swiper.value = new Swiper(swiperElt.value, {
            slidesPerView: 1,
            slidesPerGroup: 1,
            loop: true,
            pagination: {
                el: paginationElt.value,
                clickable: true,
            },
        });
    } else if (info().isTablet) {
        swiper.value = new Swiper(swiperElt.value, {
            slidesPerView: 1,
            slidesPerGroup: 1,
            loop: true,
            pagination: {
                el: paginationElt.value,
                clickable: true,
            },
        });
    } else {
        swiper.value = new Swiper(swiperElt.value, {
            slidesPerView: 1,
            slidesPerGroup: 1,
            loop: true,
            pagination: {
                el: '.swiper-pagination',
                clickable: true,
            },
        });
    }
})
</script>
<style scoped lang="scss">
@import "@scss/sections/swiper";
@import "@scss/sections/swiper-bundle.min";
</style>
<template>
    <div v-if="list.length > 0" ref="swiperElt" class="swiper testimonials-swiper">
        <div class="swiper-wrapper">
            <div v-for="(item, i) in list" :key="i" class="swiper-slide">
                <div class="content">
                    <div class="testimonial">
                        <p>{{ item.testimonial }}</p>
                    </div>
                    <div class="source">
                        <div class="company" v-css-vars="{
                            '--companyLogo': `url(${item.companyLogo})`,
                        }"></div>
                        <div class="client">
                            <p class="name">{{ item.clientName }}</p>
                            <p class="position">{{ item.clientPosition }}</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="swiper-pagination" ref="paginationElt"></div>
    </div>
</template>

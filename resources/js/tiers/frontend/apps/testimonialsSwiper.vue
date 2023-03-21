<script setup lang="ts">
import { onMounted, ref } from 'vue';
import Swiper from 'swiper';
import { info } from "@/lib/init"

type Props = {
    list: any[]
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
        <div class="swiper-wrapper" data-aos="fade">
            <div v-for="(item, i) in list" :key="i" class="swiper-slide">
                <div class="content">
                    <div class="testimonial">
                        <p>{{ item.attrs.testimonial }}</p>
                    </div>
                    <div class="source">
                        <div class="company" v-css-vars="{
                            '--companyLogo': `url(${item.attrs.companyLogo.url})`,
                        }"></div>
                        <div class="client">
                            <p class="name">{{ item.attrs.clientName }}</p>
                            <p class="position">{{ item.attrs.clientPosition }}</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="swiper-pagination" ref="paginationElt"></div>
    </div>
</template>

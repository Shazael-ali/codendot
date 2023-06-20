<script setup lang="ts">
import { ref, computed, nextTick } from 'vue';

type Props = {
    images: any[],
    reverse?: boolean,
    speed?: number
    state?: 'running' | 'paused'
}

const props = withDefaults(defineProps<Props>(), {
    reverse: false,
    speed: 30,
    state: 'running'
})

const width = ref<number>(0)
const marquee = ref<any>(null)
const state = ref<'running' | 'paused'>(props.state)

const images = computed(() => props.reverse ? [...[...props.images].reverse(), ...[...props.images].reverse()] : [...props.images, ...props.images])
const listWidth = computed(() => `${width.value * 2}px`)
const translateFrom = computed(() => `0`)
const translateTo = computed(() => `-${width.value}px`)
const direction = computed(() => props.reverse ? 'reverse' : 'normal')
const marqueeWidth = computed(() => marquee.value ? `${marquee.value.clientWidth}px` : 0)
const speed = computed(() => `${props.speed}s`)

const elementRef = (el: any, index: number) => {
    if (index === 0) {
        width.value = 0
    }
    if (index < images.value.length / 2) {
        nextTick(() => {
            setTimeout(() => {
                width.value += el.clientWidth
            }, 1000);
        })
    }
}

const play = () => {
    state.value = 'running'
}

const pause = () => {
    state.value = 'paused'
}

defineExpose({ play, pause, state: () => state.value })
</script>
<style scoped lang="scss">
@import "@scss/mixins/inline-animation";

.marquee {
    width: v-bind(marqueeWidth);
    overflow: hidden;

    .list {
        min-width: auto;
        display: flex;
        flex-direction: row;
        flex-wrap: nowrap;
        width: v-bind(listWidth);

        @include inline-animation(v-bind(speed), infinite, linear, 0, v-bind(direction)) {
            0% {
                transform: translateX(v-bind(translateFrom));
            }

            100% {
                transform: translateX(v-bind(translateTo))
            }
        }

        animation-play-state: v-bind(state);

        .item {
            width: auto;
            height: 100%;
            white-space: nowrap;
            user-select: none;
        }
    }
}
</style>
<template>
    <div :class="{ marquee: true, reverse }" ref="marquee">
        <div v-if="marqueeWidth !== 0" class="list">
            <template v-for="(image, i) in images" :key="i">
                <div class="item" :ref="(el: any) => elementRef(el, i)">
                    <slot name="default" :image="image" :index="i">
                        <img :src="image.url" alt="">
                    </slot>
                </div>
            </template>
        </div>
    </div>
</template>
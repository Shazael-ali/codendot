<script setup lang="ts">
import Contents from "@/tiers/admin/components/Contents.vue";

type Props = {
    type: string
}

const { type } = defineProps<Props>()


</script>
<style scoped lang="scss">

</style>
<template>
    <Contents :type="type"></Contents>
</template>

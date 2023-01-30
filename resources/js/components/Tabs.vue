<script setup lang="ts">
import { na } from '@/lib/helper/string';
import { random } from '@/lib/helper/number';
import { ref, watch } from 'vue';

type Props = {
    names: string[]
    labels: string[]
    enabled: any
    active?: string | null
}

const { names, labels, enabled, active } = withDefaults(defineProps<Props>(), {
    active: null,
})

const emit = defineEmits(['select'])

const activeName = ref<any>(active)
const ids = ref<any>([])

watch((c) => active, () => { init() })
const init = () => {
    activeName.value = active;
    names.forEach((name) => {
        ids.value.push(
            `${name}-${random(1000, 9999)}-${random(1000, 9999)}-${random(1000, 9999)}-${random(1000, 9999)}-${random(1000, 9999)}`
        );
    });
}
const selectTab = (name: string) => {
    activeName.value = name;
    emit("select", name);

}

</script>
<template>
    <ul class="nav nav-pills mb-3 nav-justified">
        <template v-for="(name, i) in names" :key="i">
            <li v-if="enabled[name]" class="nav-item">
                <a class="nav-link" :class="{ active: activeName === name, disabled: !enabled[name] }"
                    :aria-current="name" href="#" @click.prevent="selectTab(name)" :id="`${ids[i]}-tab`"
                    data-bs-toggle="tab" :data-bs-target="`#${ids[i]}`"
                    :aria-disabled="enabled[name] ? 'false' : 'true'" v-html="labels[i] ?? na"></a>
            </li>
        </template>
    </ul>
    <div class="tab-content" ref="contents">
        <template v-for="(name, i) in names" :key="i">
            <div class="tab-pane fade show" :class="{ [`${name}-tab`]: true, active: activeName === name }"
                role="tabpanel" :aria-labelledby="`${name}-tab`" :id="ids[i]">
                <slot :name="name" :key="`slot-${name}`">{{ name }}</slot>
            </div>
        </template>
    </div>
</template>
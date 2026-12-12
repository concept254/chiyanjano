<script setup>
import { ref } from 'vue';

const props = defineProps({ src: String, fallback: String, alt: { type: String, default: '' } });
const current = ref(props.src || props.fallback);
const loaded = ref(false);

function failed() {
    if (current.value !== props.fallback) current.value = props.fallback;
    else loaded.value = true;
}
</script>

<template>
    <div class="smart-img">
        <span v-if="!loaded" class="spinner"></span>
        <img :src="current" :alt="alt" :class="{ 'is-loaded': loaded }" @load="loaded = true" @error="failed">
    </div>
</template>

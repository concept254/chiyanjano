<script setup>
import { onBeforeUnmount, onMounted, ref } from 'vue';
import SmartImage from './SmartImage.vue';

const props = defineProps({ slides: { type: Array, required: true }, fallback: String });
const index = ref(0);
const paused = ref(false);
let timer;

const go = (n) => (index.value = (n + props.slides.length) % props.slides.length);
const reduced = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

onMounted(() => {
    if (!reduced) timer = setInterval(() => !paused.value && go(index.value + 1), 7000);
});
onBeforeUnmount(() => clearInterval(timer));
</script>

<template>
    <section class="relative overflow-hidden bg-brand-50" aria-roledescription="carousel"
             @mouseenter="paused = true" @mouseleave="paused = false" @focusin="paused = true" @focusout="paused = false">
        <div class="grid">
            <div v-for="(slide, i) in slides" :key="i" class="relative col-start-1 row-start-1 transition-opacity duration-700"
                 :class="i === index ? 'opacity-100' : 'pointer-events-none invisible opacity-0'">
                <SmartImage :src="slide.image" :fallback="fallback" class="!absolute inset-0" />
                <div class="absolute inset-0 bg-gradient-to-r from-white via-white/85 to-white/10"></div>
                <div class="wrap relative flex min-h-[26rem] flex-col justify-center py-14 md:min-h-[29rem]">
                    <div class="max-w-xl">
                        <component :is="i === 0 ? 'h1' : 'h2'" class="!text-3xl md:!text-4xl">{{ slide.heading }}</component>
                        <p class="mt-4 text-base text-slate-600">{{ slide.subheading }}</p>
                        <div class="mt-7 flex flex-wrap gap-3">
                            <a v-if="slide.primaryLabel" :href="slide.primaryUrl" class="btn-primary">{{ slide.primaryLabel }} →</a>
                            <a v-if="slide.secondaryLabel" :href="slide.secondaryUrl" class="btn-ghost">{{ slide.secondaryLabel }}</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div v-if="slides.length > 1" class="wrap absolute inset-x-0 bottom-4 flex items-center gap-2">
            <button type="button" class="btn-ghost btn-sm" aria-label="Previous slide" @click="go(index - 1)">‹</button>
            <button v-for="(slide, i) in slides" :key="i" type="button" class="h-2 cursor-pointer rounded-full transition-all"
                    :class="i === index ? 'w-7 bg-brand-700' : 'w-2 bg-brand-200'" :aria-label="`Show slide ${i + 1}`"
                    :aria-current="i === index" @click="go(i)"></button>
            <button type="button" class="btn-ghost btn-sm" aria-label="Next slide" @click="go(index + 1)">›</button>
        </div>
    </section>
</template>

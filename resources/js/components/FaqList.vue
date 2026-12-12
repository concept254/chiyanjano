<script setup>
import { computed, ref } from 'vue';

const props = defineProps({ items: { type: Array, required: true }, searchable: Boolean });
const open = ref(null);
const query = ref('');
const shown = computed(() => {
    const q = query.value.trim().toLowerCase();
    return q ? props.items.filter((f) => `${f.question} ${f.answer}`.toLowerCase().includes(q)) : props.items;
});
</script>

<template>
    <div>
        <input v-if="searchable" v-model="query" type="search" class="input mb-4" placeholder="Search questions" aria-label="Search questions">
        <div class="space-y-2">
            <div v-for="faq in shown" :key="faq.id" class="card overflow-hidden">
                <button type="button" class="flex w-full cursor-pointer items-center justify-between gap-4 px-4 py-3 text-left text-sm font-semibold text-brand-800"
                        :aria-expanded="open === faq.id" @click="open = open === faq.id ? null : faq.id">
                    <span>{{ faq.question }}</span>
                    <span class="text-lg text-leaf-700">{{ open === faq.id ? '−' : '+' }}</span>
                </button>
                <div v-show="open === faq.id" class="border-t border-slate-100 px-4 py-3 text-sm">{{ faq.answer }}</div>
            </div>
            <p v-if="!shown.length" class="text-sm">No questions match your search.</p>
        </div>
    </div>
</template>

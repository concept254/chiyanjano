<script setup>
import { ref } from 'vue';

const props = defineProps({ action: String, token: String });
const email = ref('');
const website = ref('');
const busy = ref(false);
const message = ref('');
const error = ref('');

async function submit() {
    busy.value = true;
    message.value = error.value = '';
    try {
        const response = await fetch(props.action, {
            method: 'POST',
            headers: { 'Content-Type': 'application/json', Accept: 'application/json', 'X-CSRF-TOKEN': props.token },
            body: JSON.stringify({ email: email.value, website: website.value }),
        });
        const data = await response.json().catch(() => ({}));
        if (response.ok) {
            message.value = data.message;
            email.value = '';
        } else {
            error.value = response.status === 422 ? data.message : 'Sorry, that did not work. Please refresh the page and try again.';
        }
    } catch {
        error.value = 'We could not reach the server. Please try again.';
    } finally {
        busy.value = false;
    }
}
</script>

<template>
    <form @submit.prevent="submit">
        <div class="flex flex-col gap-2 sm:flex-row">
            <input v-model="email" type="email" required class="input" placeholder="Your email address" aria-label="Your email address">
            <input v-model="website" type="text" name="website" tabindex="-1" autocomplete="off" class="hidden" aria-hidden="true">
            <button type="submit" class="btn-primary shrink-0" :disabled="busy">
                <span v-if="busy" class="size-4 animate-spin rounded-full border-2 border-white/40 border-t-white"></span>
                Subscribe
            </button>
        </div>
        <p v-if="message" class="mt-2 text-sm text-leaf-700" role="status">{{ message }}</p>
        <p v-if="error" class="mt-2 text-sm text-red-700" role="alert">{{ error }}</p>
    </form>
</template>

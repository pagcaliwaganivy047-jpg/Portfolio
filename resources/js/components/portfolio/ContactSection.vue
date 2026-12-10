<script setup lang="ts">
import { useForm } from '@inertiajs/vue3';
import { ref } from 'vue';

const form = useForm({ name: '', email: '', message: '' });
const sent = ref(false);

function submit() {
  form.post('/contact', {
    preserveScroll: true,
    onSuccess: () => {
      form.reset();
      sent.value = true;
    },
  });
}

const inputClass =
  'mt-1 w-full rounded-md border bg-background px-3 py-2 text-sm outline-none focus:ring-2 focus:ring-ring';
</script>

<template>
  <section id="contact" class="mx-auto max-w-5xl scroll-mt-16 px-4 py-16">
    <h2 class="text-2xl font-semibold tracking-tight">Contact Me</h2>

    <form class="mt-6 max-w-xl space-y-4 rounded-xl border bg-card p-6" @submit.prevent="submit">
      <p v-if="sent" class="rounded-md bg-muted px-3 py-2 text-sm">
        Thanks! Your message has been sent.
      </p>

      <div>
        <label for="name" class="text-sm font-medium">Name</label>
        <input id="name" v-model="form.name" type="text" :class="inputClass" />
        <p v-if="form.errors.name" class="mt-1 text-sm text-red-500">{{ form.errors.name }}</p>
      </div>

      <div>
        <label for="email" class="text-sm font-medium">Email</label>
        <input id="email" v-model="form.email" type="email" :class="inputClass" />
        <p v-if="form.errors.email" class="mt-1 text-sm text-red-500">{{ form.errors.email }}</p>
      </div>

      <div>
        <label for="message" class="text-sm font-medium">Message</label>
        <textarea id="message" v-model="form.message" rows="5" :class="inputClass"></textarea>
        <p v-if="form.errors.message" class="mt-1 text-sm text-red-500">{{ form.errors.message }}</p>
      </div>

      <button type="submit" :disabled="form.processing"
              class="rounded-md bg-primary px-4 py-2 text-sm text-primary-foreground hover:opacity-90 disabled:opacity-50">
        {{ form.processing ? 'Sending…' : 'Send Message' }}
      </button>
    </form>
  </section>
</template>
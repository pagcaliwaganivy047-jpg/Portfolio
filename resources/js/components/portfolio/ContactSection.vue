<script setup lang="ts">
const fields = [
  { id: 'name', label: 'Name', type: 'text' },
  { id: 'email', label: 'Email', type: 'email' },
  { id: 'subject', label: 'Subject', type: 'text' },
];
</script>

<template>
  <section id="contact" class="mx-auto max-w-5xl scroll-mt-16 px-4 py-16">
    <h2 class="text-2xl font-semibold tracking-tight">Contact Me</h2>
    <form class="mt-6 max-w-xl space-y-4 rounded-xl border bg-card p-6" @submit.prevent>
      <div v-for="f in fields" :key="f.id">
        <label :for="f.id" class="text-sm font-medium">{{ f.label }}</label>
        <input :id="f.id" :type="f.type"
               class="mt-1 w-full rounded-md border bg-background px-3 py-2 text-sm outline-none focus:ring-2 focus:ring-ring" />
      </div>
      <div>
        <label for="message" class="text-sm font-medium">Message</label>
        <textarea id="message" rows="5"
                  class="mt-1 w-full rounded-md border bg-background px-3 py-2 text-sm outline-none focus:ring-2 focus:ring-ring"></textarea>
      </div>
      <button type="submit" class="rounded-md bg-primary px-4 py-2 text-sm text-primary-foreground hover:opacity-90">
        Send Message
      </button>
    </form>
  </section>
</template>
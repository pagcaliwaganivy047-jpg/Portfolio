<script setup lang="ts">
const items = [
  { year: '2023 – Present', title: 'BS Information Systems', desc: 'Studying information systems, web development, and technology.' },
  { year: '2025', title: 'Portfolio Website Project', desc: 'Created a personal portfolio using HTML, CSS, Git, and GitHub.' },
  { year: '2025', title: 'Figma Prototype Projects', desc: 'Designed interactive prototypes for school projects using Figma.' },
];
</script>

<template>
  <section id="experience" class="mx-auto max-w-5xl scroll-mt-16 px-4 py-16">
    <h2 class="text-2xl font-semibold tracking-tight">Education and Experience</h2>
    <ol class="mt-6 space-y-6 border-l pl-6">
      <li v-for="item in items" :key="item.title" class="relative">
        <span class="absolute -left-[29px] top-1.5 h-2.5 w-2.5 rounded-full bg-primary"></span>
        <p class="text-xs text-muted-foreground">{{ item.year }}</p>
        <h3 class="font-semibold">{{ item.title }}</h3>
        <p class="text-sm text-muted-foreground">{{ item.desc }}</p>
      </li>
    </ol>
  </section>
</template>
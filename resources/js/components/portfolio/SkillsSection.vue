<script setup lang="ts">
const skills = ['HTML', 'CSS', 'Git', 'GitHub', 'Problem Solving', 'Communication'];
</script>

<template>
  <section id="skills" class="mx-auto max-w-5xl scroll-mt-16 px-4 py-16">
    <h2 class="text-2xl font-semibold tracking-tight">Skills</h2>
    <div class="mt-6 flex flex-wrap gap-2">
      <span v-for="skill in skills" :key="skill"
            class="rounded-full border bg-card px-4 py-1.5 text-sm">
        {{ skill }}
      </span>
    </div>
  </section>
</template>
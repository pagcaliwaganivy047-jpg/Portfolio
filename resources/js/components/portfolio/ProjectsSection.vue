<script setup lang="ts">
defineProps<{
  projects: {
    id: number;
    title: string;
    description: string | null;
    category: string | null;
    project_url: string | null;
  }[];
}>();
</script>

<template>
  <section id="projects" class="mx-auto max-w-5xl scroll-mt-16 px-4 py-16">
    <h2 class="text-2xl font-semibold tracking-tight">Projects</h2>
    <p v-if="projects.length === 0" class="mt-4 text-muted-foreground">No projects yet.</p>
    <div class="mt-6 grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
      <article v-for="project in projects" :key="project.id"
               class="flex flex-col rounded-xl border bg-card p-5 transition hover:shadow-md">
        <span v-if="project.category"
              class="w-fit rounded-full bg-muted px-2.5 py-0.5 text-xs text-muted-foreground">
          {{ project.category }}
        </span>
        <h3 class="mt-3 font-semibold">{{ project.title }}</h3>
        <p v-if="project.description" class="mt-1 flex-1 text-sm text-muted-foreground">
          {{ project.description }}
        </p>
        <a v-if="project.project_url" :href="project.project_url" target="_blank"
           class="mt-4 text-sm font-medium hover:underline">
          View Project →
        </a>
      </article>
    </div>
  </section>
</template>
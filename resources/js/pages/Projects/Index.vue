<script setup lang="ts">
import AppLayout from '@/layouts/AppLayout.vue';
import { Head, router } from '@inertiajs/vue3';
import { ref } from 'vue';

type Project = {
  id: number;
  title: string;
  description: string | null;
  category: string | null;
  project_url: string | null;
};

defineProps<{ projects: Project[] }>();

const breadcrumbs = [{ title: 'Manage Projects', href: '/manage-projects' }];
const empty = { title: '', description: '', category: '', project_url: '' };

const values = ref({ ...empty });
const editing = ref<Project | null>(null);
const formKey = ref(0);

function submit(data: typeof empty, node: any) {
  const options = {
    preserveScroll: true,
    onSuccess: () => resetForm(),
    // Show Laravel's validation errors under each field
    onError: (errors: Record<string, string>) => node.setErrors([], errors),
  };

  if (editing.value) {
    router.put(`/projects/${editing.value.id}`, data, options);
  } else {
    router.post('/projects', data, options);
  }
}

function startEdit(project: Project) {
  editing.value = project;
  values.value = {
    title: project.title,
    description: project.description ?? '',
    category: project.category ?? '',
    project_url: project.project_url ?? '',
  };
}

function resetForm() {
  editing.value = null;
  values.value = { ...empty };
  formKey.value++; // remounts the form to clear old errors
}

function remove(project: Project) {
  if (confirm(`Delete "${project.title}"?`)) {
    router.delete(`/projects/${project.id}`, { preserveScroll: true });
  }
}
</script>

<template>
  <Head title="Manage Projects" />
  <AppLayout :breadcrumbs="breadcrumbs">
    <div class="grid gap-6 p-4 lg:grid-cols-[360px_1fr]">
      <!-- Form -->
      <section class="rounded-xl border p-4">
        <h2 class="mb-4 text-lg font-semibold">
          {{ editing ? 'Edit Project' : 'Add Project' }}
        </h2>
        <FormKit
          :key="formKey"
          type="form"
          v-model="values"
          :submit-label="editing ? 'Update Project' : 'Add Project'"
          @submit="submit"
        >
          <FormKit type="text" name="title" label="Title" />
          <FormKit type="textarea" name="description" label="Description" />
          <FormKit type="text" name="category" label="Technologies / Category" />
          <FormKit type="url" name="project_url" label="Project URL" />
        </FormKit>
        <button v-if="editing" class="text-sm underline" @click="resetForm">
          Cancel editing
        </button>
      </section>

      <!-- List -->
      <section class="rounded-xl border p-4">
        <h2 class="mb-4 text-lg font-semibold">Your Projects ({{ projects.length }})</h2>
        <p v-if="projects.length === 0" class="text-sm opacity-70">No projects yet.</p>
        <ul class="space-y-3">
          <li v-for="project in projects" :key="project.id"
              class="flex flex-col gap-2 rounded-lg border p-3 sm:flex-row sm:items-center sm:justify-between">
            <div>
              <p class="font-medium">{{ project.title }}</p>
              <p class="text-sm opacity-70">{{ project.category }}</p>
            </div>
            <div class="flex gap-2">
              <button class="rounded border px-3 py-1 text-sm" @click="startEdit(project)">Edit</button>
              <button class="rounded border border-red-500 px-3 py-1 text-sm text-red-500"
                      @click="remove(project)">Delete</button>
            </div>
          </li>
        </ul>
      </section>
    </div>
  </AppLayout>
</template>
<script setup lang="ts">
import { Link, usePage } from '@inertiajs/vue3';
const page = usePage<{ auth: { user: unknown } }>();
const links = ['About', 'Skills', 'Projects', 'Experience', 'Contact'];
</script>

<template>
  <header class="sticky top-0 z-50 border-b bg-background/80 backdrop-blur">
    <div class="mx-auto flex h-14 max-w-5xl items-center justify-between px-4">
      <a href="#home" class="font-semibold">Ivy Pagcaliwagan</a>
      <nav class="flex items-center gap-6 text-sm">
        <a v-for="link in links" :key="link" :href="`#${link.toLowerCase()}`"
           class="hidden text-muted-foreground transition hover:text-foreground md:inline">
          {{ link }}
        </a>
        <Link :href="page.props.auth.user ? '/dashboard' : '/login'"
              class="rounded-md bg-primary px-3 py-1.5 text-primary-foreground transition hover:opacity-90">
          {{ page.props.auth.user ? 'Dashboard' : 'Log in' }}
        </Link>
      </nav>
    </div>
  </header>
</template>
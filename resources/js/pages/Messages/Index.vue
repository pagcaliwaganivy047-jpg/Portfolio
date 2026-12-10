<script setup lang="ts">
import AppLayout from '@/layouts/AppLayout.vue';
import { Head, router } from '@inertiajs/vue3';
import { computed } from 'vue';

type Message = {
  id: number;
  name: string;
  email: string;
  message: string;
  read_at: string | null;
  created_at: string;
};

const props = defineProps<{ messages: Message[] }>();
const breadcrumbs = [{ title: 'Inbox', href: '/inbox' }];
const unreadCount = computed(() => props.messages.filter((m) => !m.read_at).length);

function markAsRead(message: Message) {
  router.patch(`/messages/${message.id}/read`, {}, { preserveScroll: true });
}
</script>

<template>
  <Head title="Inbox" />
  <AppLayout :breadcrumbs="breadcrumbs">
    <div class="p-4">
      <h2 class="mb-4 text-lg font-semibold">
        Inbox <span class="text-sm font-normal opacity-70">({{ unreadCount }} unread)</span>
      </h2>

      <p v-if="messages.length === 0" class="text-sm opacity-70">No messages yet.</p>

      <ul class="space-y-3">
        <li v-for="m in messages" :key="m.id"
            class="rounded-xl border p-4"
            :class="m.read_at ? 'opacity-60' : 'border-primary'">
          <div class="flex flex-col gap-1 sm:flex-row sm:items-center sm:justify-between">
            <div>
              <p class="font-medium">
                {{ m.name }}
                <span v-if="!m.read_at" class="ml-2 rounded-full bg-primary px-2 py-0.5 text-xs text-primary-foreground">New</span>
              </p>
              <a :href="`mailto:${m.email}`" class="text-sm opacity-70 hover:underline">{{ m.email }}</a>
            </div>
            <p class="text-xs opacity-60">{{ new Date(m.created_at).toLocaleString() }}</p>
          </div>

          <p class="mt-3 whitespace-pre-line text-sm">{{ m.message }}</p>

          <button v-if="!m.read_at" class="mt-3 rounded border px-3 py-1 text-sm"
                  @click="markAsRead(m)">
            Mark as read
          </button>
        </li>
      </ul>
    </div>
  </AppLayout>
</template>
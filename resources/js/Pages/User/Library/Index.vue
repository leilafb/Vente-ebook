<script setup>
import AppLayout from "@/Layouts/AppLayout.vue";
import { Link } from "@inertiajs/vue3";

const props = defineProps({
  ebooks: Object, // paginator
});
</script>

<template>
  <AppLayout title="Ma bibliothèque">
    <template #header>
      <div>
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Ma bibliothèque</h2>
        <p class="text-sm text-gray-500">Télécharge tes eBooks achetés.</p>
      </div>
    </template>

    <div class="py-8">
      <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
        <div v-if="!props.ebooks.data?.length" class="bg-white rounded-2xl border border-gray-100 shadow-sm p-10 text-center text-sm text-gray-500">
          Aucun eBook acheté pour le moment.
        </div>

        <div v-else class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5">
          <div
            v-for="e in props.ebooks.data"
            :key="e.id"
            class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden"
          >
            <div class="aspect-[4/3] bg-gray-100 overflow-hidden">
              <img v-if="e.cover_path" :src="`/storage/${e.cover_path}`" class="h-full w-full object-cover" />
              <div v-else class="h-full w-full flex items-center justify-center text-gray-400 text-sm">No cover</div>
            </div>

            <div class="p-5 space-y-2">
              <div class="font-bold text-gray-900 line-clamp-1">{{ e.title }}</div>
              <div class="text-sm text-gray-500 line-clamp-1">{{ e.author || "Auteur non renseigné" }}</div>

              <div class="pt-3 flex items-center gap-2">
                <a
                  :href="route('user.library.download', e.id)"
                  class="inline-flex items-center justify-center rounded-xl bg-gray-900 px-4 py-2 text-sm font-semibold text-white hover:bg-black w-full"
                >
                  Télécharger (PDF)
                </a>
              </div>

              <div v-if="e.purchased_at" class="text-xs text-gray-400 pt-2">
                Acheté le: {{ e.purchased_at }}
              </div>
            </div>
          </div>
        </div>

        <!-- Pagination -->
        <div v-if="props.ebooks.links?.length" class="bg-white rounded-2xl border border-gray-100 shadow-sm p-4">
          <nav class="flex flex-wrap gap-2">
            <template v-for="(l, i) in props.ebooks.links" :key="i">
              <Link
                v-if="l.url"
                :href="l.url"
                v-html="l.label"
                class="rounded-xl px-3 py-2 text-sm font-semibold border"
                :class="l.active ? 'bg-gray-900 text-white border-gray-900' : 'border-gray-200 text-gray-700 hover:bg-gray-50'"
                preserve-scroll
              />
              <span v-else v-html="l.label" class="rounded-xl px-3 py-2 text-sm font-semibold text-gray-300 cursor-not-allowed" />
            </template>
          </nav>
        </div>
      </div>
    </div>
  </AppLayout>
</template>
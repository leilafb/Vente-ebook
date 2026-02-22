<!-- resources/js/Pages/Admin/Ebooks/Index.vue -->
<script setup>
import AppLayout from "@/Layouts/AppLayout.vue";
import { Link, router, useForm } from "@inertiajs/vue3";

const props = defineProps({
  ebooks: Object, // paginator
  filters: Object,
});

const form = useForm({
  q: props.filters?.q ?? "",
});

function submit() {
  router.get(route("admin.ebooks.index"), { q: form.q }, { preserveState: true, replace: true });
}

function destroyEbook(id) {
  if (!confirm("Supprimer cet eBook ?")) return;
  router.delete(route("admin.ebooks.destroy", id), { preserveScroll: true });
}
</script>

<template>
  <AppLayout title="Admin — eBooks">
    <template #header>
      <div class="flex items-center justify-between">
        <div>
          <h2 class="font-semibold text-xl text-gray-800 leading-tight">eBooks</h2>
          <p class="text-sm text-gray-500">Gérer le catalogue (uploads, statut, prix)</p>
        </div>

        <Link
          :href="route('admin.ebooks.create')"
          class="inline-flex items-center gap-2 rounded-xl bg-gray-900 px-4 py-2 text-sm font-semibold text-white shadow-sm hover:bg-black"
        >
          <span class="text-lg leading-none">+</span>
          Nouvel eBook
        </Link>
      </div>
    </template>

    <div class="py-8">
      <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
        <!-- Toolbar -->
        <div class="bg-white shadow-sm rounded-2xl border border-gray-100">
          <div class="p-4 sm:p-6 flex flex-col sm:flex-row gap-3 sm:items-center sm:justify-between">
            <form class="flex-1 flex gap-3" @submit.prevent="submit">
              <div class="flex-1">
                <input
                  v-model="form.q"
                  type="text"
                  placeholder="Rechercher (titre, auteur)…"
                  class="w-full rounded-xl border-gray-200 focus:border-gray-300 focus:ring-0"
                />
              </div>
              <button
                type="submit"
                class="rounded-xl border border-gray-200 px-4 py-2 text-sm font-semibold text-gray-700 hover:bg-gray-50"
              >
                Filtrer
              </button>
              <button
                type="button"
                @click="form.q=''; submit();"
                class="rounded-xl px-4 py-2 text-sm font-semibold text-gray-500 hover:bg-gray-50"
              >
                Reset
              </button>
            </form>

            <div class="text-sm text-gray-500">
              Total: <span class="font-semibold text-gray-800">{{ ebooks?.total ?? 0 }}</span>
            </div>
          </div>
        </div>

        <!-- Table -->
        <div class="bg-white shadow-sm rounded-2xl border border-gray-100 overflow-hidden">
          <div class="overflow-x-auto">
            <table class="min-w-full">
              <thead class="bg-gray-50">
                <tr class="text-left text-xs font-semibold tracking-wide text-gray-600">
                  <th class="px-6 py-3">eBook</th>
                  <th class="px-6 py-3">Prix</th>
                  <th class="px-6 py-3">Statut</th>
                  <th class="px-6 py-3 text-right">Actions</th>
                </tr>
              </thead>

              <tbody class="divide-y divide-gray-100">
                <tr v-for="e in ebooks.data" :key="e.id" class="hover:bg-gray-50/60">
                  <td class="px-6 py-4">
                    <div class="flex items-center gap-4">
                      <div class="h-12 w-12 rounded-xl bg-gray-100 overflow-hidden flex items-center justify-center">
                        <img
                          v-if="e.cover_path"
                          :src="`/storage/${e.cover_path}`"
                          class="h-full w-full object-cover"
                          alt="cover"
                        />
                        <span v-else class="text-xs text-gray-400">No cover</span>
                      </div>

                      <div class="min-w-0">
                        <div class="font-semibold text-gray-900 truncate">{{ e.title }}</div>
                        <div class="text-sm text-gray-500 truncate">
                          <span v-if="e.author">{{ e.author }}</span>
                          <span v-else class="italic">Auteur non renseigné</span>
                          <span class="mx-2">•</span>
                          <span class="text-gray-400">/{{ e.slug }}</span>
                        </div>
                      </div>
                    </div>
                  </td>

                  <td class="px-6 py-4">
                    <div class="font-semibold text-gray-900">
                      {{ Number(e.price).toFixed(2) }} {{ e.currency }}
                    </div>
                  </td>

                  <td class="px-6 py-4">
                    <span
                      class="inline-flex items-center rounded-full px-3 py-1 text-xs font-semibold"
                      :class="e.status === 'published'
                        ? 'bg-emerald-50 text-emerald-700 ring-1 ring-emerald-200'
                        : 'bg-amber-50 text-amber-700 ring-1 ring-amber-200'"
                    >
                      {{ e.status }}
                    </span>
                  </td>

                  <td class="px-6 py-4">
                    <div class="flex items-center justify-end gap-2">
                      <Link
                        :href="route('admin.ebooks.edit', e.id)"
                        class="rounded-xl border border-gray-200 px-3 py-2 text-sm font-semibold text-gray-700 hover:bg-gray-50"
                      >
                        Modifier
                      </Link>

                      <button
                        type="button"
                        @click="destroyEbook(e.id)"
                        class="rounded-xl border border-red-200 bg-red-50 px-3 py-2 text-sm font-semibold text-red-700 hover:bg-red-100"
                      >
                        Supprimer
                      </button>
                    </div>
                  </td>
                </tr>

                <tr v-if="!ebooks.data?.length">
                  <td colspan="4" class="px-6 py-10 text-center text-sm text-gray-500">
                    Aucun eBook trouvé.
                  </td>
                </tr>
              </tbody>
            </table>
          </div>

          <!-- Pagination -->
          <div v-if="ebooks.links?.length" class="border-t border-gray-100 px-4 py-3">
            <nav class="flex flex-wrap gap-2">
              <Link
                v-for="(l, i) in ebooks.links"
                :key="i"
                :href="l.url ?? ''"
                v-html="l.label"
                class="rounded-xl px-3 py-2 text-sm font-semibold"
                :class="l.active
                  ? 'bg-gray-900 text-white'
                  : l.url
                    ? 'border border-gray-200 text-gray-700 hover:bg-gray-50'
                    : 'text-gray-300 cursor-not-allowed'"
                preserve-scroll
              />
            </nav>
          </div>
        </div>
      </div>
    </div>
  </AppLayout>
</template>
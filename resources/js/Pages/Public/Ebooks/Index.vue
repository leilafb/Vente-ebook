<script setup>
import PublicLayout from "@/Layouts/PublicLayout.vue";
import { Link, router, useForm } from "@inertiajs/vue3";

const props = defineProps({
  ebooks: Object,   // paginator
  filters: Object,  // { q, min, max }
});

const form = useForm({
  q: props.filters?.q ?? "",
  min: props.filters?.min ?? "",
  max: props.filters?.max ?? "",
});

function submit() {
  router.get(route("ebooks.index"), {
    q: form.q || undefined,
    min: form.min || undefined,
    max: form.max || undefined,
  }, { preserveState: true, replace: true, preserveScroll: true });
}

function reset() {
  form.q = ""; form.min = ""; form.max = "";
  submit();
}
</script>

<template>
  <PublicLayout title="Catalogue eBooks">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10 space-y-6">
      <div class="flex items-end justify-between gap-4">
        <div>
          <h1 class="text-2xl font-bold text-gray-900">Catalogue eBooks</h1>
          <p class="text-sm text-gray-500">Découvre et achète des eBooks.</p>
        </div>
        <Link
          v-if="$page.props.auth?.user"
          :href="route('user.library')"
          class="rounded-xl bg-gray-900 px-4 py-2 text-sm font-semibold text-white hover:bg-black"
        >
          Ma bibliothèque
        </Link>
      </div>

      <!-- Filters -->
      <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-4 sm:p-6">
        <form class="grid grid-cols-1 sm:grid-cols-4 gap-3" @submit.prevent="submit">
          <input v-model="form.q" type="text" placeholder="Rechercher (titre, auteur)…"
                 class="rounded-xl border-gray-200 focus:border-gray-300 focus:ring-0 sm:col-span-2" />
          <input v-model="form.min" type="number" step="0.01" min="0" placeholder="Prix min"
                 class="rounded-xl border-gray-200 focus:border-gray-300 focus:ring-0" />
          <input v-model="form.max" type="number" step="0.01" min="0" placeholder="Prix max"
                 class="rounded-xl border-gray-200 focus:border-gray-300 focus:ring-0" />

          <div class="sm:col-span-4 flex gap-2">
            <button type="submit"
              class="rounded-xl border border-gray-200 px-4 py-2 text-sm font-semibold text-gray-700 hover:bg-gray-50">
              Filtrer
            </button>
            <button type="button" @click="reset"
              class="rounded-xl px-4 py-2 text-sm font-semibold text-gray-500 hover:bg-gray-50">
              Reset
            </button>
            <div class="ms-auto text-sm text-gray-500 self-center">
              Total: <span class="font-semibold text-gray-900">{{ ebooks?.total ?? 0 }}</span>
            </div>
          </div>
        </form>
      </div>

      <!-- Grid -->
      <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5">
        <Link
          v-for="e in ebooks.data"
          :key="e.id"
          :href="route('ebooks.show', e.slug)"
          class="group bg-white rounded-2xl border border-gray-100 shadow-sm hover:shadow-md transition overflow-hidden"
        >
          <div class="aspect-[4/3] bg-gray-100 overflow-hidden">
            <img v-if="e.cover_path" :src="`/storage/${e.cover_path}`" class="h-full w-full object-cover group-hover:scale-[1.02] transition" />
            <div v-else class="h-full w-full flex items-center justify-center text-gray-400 text-sm">No cover</div>
          </div>

          <div class="p-5 space-y-2">
            <div class="font-bold text-gray-900 line-clamp-1">{{ e.title }}</div>
            <div class="text-sm text-gray-500 line-clamp-1">{{ e.author || "Auteur non renseigné" }}</div>

            <div class="pt-2 flex items-center justify-between">
              <div class="font-semibold text-gray-900">
                {{ Number(e.price ?? 0).toFixed(2) }} {{ e.currency }}
              </div>
              <span class="text-sm font-semibold text-gray-700 group-hover:text-black">Voir</span>
            </div>
          </div>
        </Link>
      </div>

      <!-- Pagination -->
      <div v-if="ebooks.links?.length" class="bg-white rounded-2xl border border-gray-100 shadow-sm p-4">
        <nav class="flex flex-wrap gap-2">
          <template v-for="(l, i) in ebooks.links" :key="i">
            <Link v-if="l.url" :href="l.url" v-html="l.label"
              class="rounded-xl px-3 py-2 text-sm font-semibold border"
              :class="l.active ? 'bg-gray-900 text-white border-gray-900' : 'border-gray-200 text-gray-700 hover:bg-gray-50'"
              preserve-scroll
            />
            <span v-else v-html="l.label"
              class="rounded-xl px-3 py-2 text-sm font-semibold text-gray-300 cursor-not-allowed" />
          </template>
        </nav>
      </div>
    </div>
  </PublicLayout>
</template>
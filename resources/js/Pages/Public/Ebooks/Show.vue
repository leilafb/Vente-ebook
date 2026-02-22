<script setup>
import PublicLayout from "@/Layouts/PublicLayout.vue";
import { Link } from "@inertiajs/vue3";

const props = defineProps({
  ebook: { type: Object, required: true },
});
</script>

<template>
  <PublicLayout :title="ebook.title">
    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
      <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
        <!-- Cover -->
        <div class="lg:col-span-5">
          <div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden">
            <div class="aspect-[4/5] bg-gray-100">
              <img
                v-if="ebook.cover_path"
                :src="`/storage/${ebook.cover_path}`"
                class="h-full w-full object-cover"
                alt="cover"
              />
              <div v-else class="h-full w-full flex items-center justify-center text-gray-400 text-sm">
                No cover
              </div>
            </div>
          </div>
        </div>

        <!-- Details -->
        <div class="lg:col-span-7 space-y-5">
          <div>
            <p class="text-sm text-gray-500">
              <Link :href="route('ebooks.index')" class="hover:text-gray-800">Catalogue</Link>
              <span class="mx-2">/</span>
              <span class="text-gray-400">{{ ebook.slug }}</span>
            </p>

            <h1 class="mt-2 text-3xl font-bold text-gray-900">{{ ebook.title }}</h1>
            <p class="mt-1 text-gray-600">
              <span class="font-semibold">Auteur:</span>
              <span>{{ ebook.author || "Non renseigné" }}</span>
            </p>
          </div>

          <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-6 space-y-4">
            <div class="flex items-center justify-between">
              <div class="text-sm text-gray-500">Prix</div>
              <div class="text-xl font-bold text-gray-900">
                {{ Number(ebook.price ?? 0).toFixed(2) }} {{ ebook.currency }}
              </div>
            </div>

            <div class="flex flex-col sm:flex-row gap-3">
              <!-- Placeholder achat -->
              <Link
                v-if="$page.props.auth?.user"
                :href="route('checkout.index', { ebook: ebook.id })"
                class="inline-flex items-center justify-center rounded-xl bg-gray-900 px-5 py-3 text-sm font-semibold text-white hover:bg-black w-full sm:w-auto"
              >
                Acheter maintenant
              </Link>

              <Link
                v-else
                :href="route('login')"
                class="inline-flex items-center justify-center rounded-xl border border-gray-200 px-5 py-3 text-sm font-semibold text-gray-700 hover:bg-gray-50 w-full sm:w-auto"
              >
                Se connecter pour acheter
              </Link>

              <Link
                v-if="$page.props.auth?.user"
                :href="route('user.library')"
                class="inline-flex items-center justify-center rounded-xl border border-gray-200 px-5 py-3 text-sm font-semibold text-gray-700 hover:bg-gray-50 w-full sm:w-auto"
              >
                Ma bibliothèque
              </Link>
            </div>

            <p class="text-xs text-gray-400">
              Après paiement, l’eBook sera disponible dans “Ma bibliothèque” (téléchargement direct).
            </p>
          </div>

          <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-6">
            <h2 class="font-semibold text-gray-900">Description</h2>
            <p class="mt-3 text-gray-700 whitespace-pre-line">
              {{ ebook.description || "Aucune description." }}
            </p>
          </div>
        </div>
      </div>
    </div>
  </PublicLayout>
</template>
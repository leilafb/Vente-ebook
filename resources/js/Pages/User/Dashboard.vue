<script setup>
import AppLayout from "@/Layouts/AppLayout.vue";
import { Link } from "@inertiajs/vue3";
</script>

<template>
  <AppLayout title="Espace client">
    <template #header>
      <div>
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Espace client</h2>
        <p class="text-sm text-gray-500">Bibliothèque, commandes, recommandations</p>
      </div>
    </template>

    <div class="py-8">
      <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-6">
          <h3 class="font-semibold text-gray-900">Accès rapide</h3>

          <div class="mt-4 flex flex-col sm:flex-row gap-3">
            <Link
              :href="route('user.library')"
              class="rounded-xl bg-gray-900 px-4 py-2 text-sm font-semibold text-white hover:bg-black"
            >
              Ma bibliothèque
            </Link>

            <Link
              v-if="route().has('user.orders')"
              :href="route('user.orders')"
              class="rounded-xl border border-gray-200 px-4 py-2 text-sm font-semibold text-gray-700 hover:bg-gray-50"
            >
              Mes commandes
            </Link>

            <Link
              :href="route('ebooks.index')"
              class="rounded-xl border border-gray-200 px-4 py-2 text-sm font-semibold text-gray-700 hover:bg-gray-50"
            >
              Catalogue
            </Link>
          </div>

          <p class="mt-4 text-sm text-gray-500">
            Ensuite on branchera ici: derniers achats + recommandations.
          </p>
        </div>
      </div>
    </div>
  </AppLayout>
</template>
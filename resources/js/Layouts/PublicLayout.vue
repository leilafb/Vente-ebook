<script setup>
import { Head, Link } from "@inertiajs/vue3";

const props = defineProps({
  title: { type: String, default: "eBooks" },
});
</script>

<template>
  <div class="min-h-screen bg-gray-50">
    <Head :title="props.title" />

    <!-- Topbar -->
    <header class="bg-white border-b border-gray-100">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-16 flex items-center justify-between">
        <div class="flex items-center gap-6">
          <Link :href="route('ebooks.index')" class="font-extrabold tracking-tight text-gray-900">
            Vente eBooks
          </Link>

          <nav class="hidden sm:flex items-center gap-4 text-sm font-semibold text-gray-600">
            <Link :href="route('ebooks.index')" class="hover:text-gray-900">
              Catalogue
            </Link>
          </nav>
        </div>

        <div class="flex items-center gap-2">
          <template v-if="$page.props.auth?.user">
            <Link
              :href="route('user.library')"
              class="rounded-xl border border-gray-200 px-3 py-2 text-sm font-semibold text-gray-700 hover:bg-gray-50"
            >
              Ma bibliothèque
            </Link>

            <Link
              :href="route('dashboard')"
              class="rounded-xl bg-gray-900 px-3 py-2 text-sm font-semibold text-white hover:bg-black"
            >
              Dashboard
            </Link>
          </template>

          <template v-else>
            <Link
              :href="route('login')"
              class="rounded-xl border border-gray-200 px-3 py-2 text-sm font-semibold text-gray-700 hover:bg-gray-50"
            >
              Se connecter
            </Link>

            <Link
              :href="route('register')"
              class="rounded-xl bg-gray-900 px-3 py-2 text-sm font-semibold text-white hover:bg-black"
            >
              Créer un compte
            </Link>
          </template>
        </div>
      </div>
    </header>

    <!-- Content -->
    <main>
      <slot />
    </main>

    <!-- Footer -->
    <footer class="border-t border-gray-100 bg-white mt-10">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 text-sm text-gray-500 flex flex-col sm:flex-row gap-2 sm:items-center sm:justify-between">
        <div>© {{ new Date().getFullYear() }} Vente eBooks</div>
        <div class="flex items-center gap-4">
          <Link :href="route('ebooks.index')" class="hover:text-gray-700">Catalogue</Link>
        </div>
      </div>
    </footer>
  </div>
</template>
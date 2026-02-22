<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue'
import { Head, Link, usePage } from '@inertiajs/vue3'

const page = usePage()
const user = page.props.auth?.user
</script>

<template>
  <Head title="Dashboard" />

  <AuthenticatedLayout>
    <template #header>
      <div class="flex items-center justify-between">
        <h2 class="text-xl font-semibold leading-tight text-gray-800">
          Dashboard
        </h2>

        <div class="flex items-center gap-3">
          <!-- Lien profil -->
          <Link
            :href="route('profile.edit')"
            class="rounded-lg border px-4 py-2 text-sm font-medium hover:bg-gray-50"
          >
            Profil
          </Link>

          <!-- Lien admin seulement si admin -->
          <Link
            v-if="user?.role === 'admin'"
            :href="route('admin.ebooks.index')"
            class="rounded-lg bg-gray-900 px-4 py-2 text-sm font-semibold text-white hover:bg-black"
          >
            Admin eBooks
          </Link>
        </div>
      </div>
    </template>

    <div class="py-12">
      <div class="mx-auto max-w-7xl sm:px-6 lg:px-8">
        <div class="overflow-hidden bg-white shadow-sm sm:rounded-lg">
          <div class="p-6 text-gray-900">
            You're logged in!
            <div v-if="user" class="mt-2 text-sm text-gray-500">
              Connecté en tant que: <span class="font-medium">{{ user.email }}</span>
              <span class="mx-2">•</span>
              Rôle: <span class="font-medium">{{ user.role ?? 'user' }}</span>
            </div>
          </div>
        </div>
      </div>
    </div>
  </AuthenticatedLayout>
</template>

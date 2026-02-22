<script setup>
import AppLayout from '@/Layouts/AppLayout.vue'
import { Head, Link, useForm } from '@inertiajs/vue3'

const form = useForm({
  title: '',
  author: '',
  description: '',
  price: 0,
  currency: 'TND',
  status: 'draft',
  cover: null,
  file: null,
})

const submit = () => {
  form.post(route('admin.ebooks.store'), {
    forceFormData: true,     // IMPORTANT pour upload fichiers
    preserveScroll: true,
  })
}
</script>

<template>
  <AppLayout title="Ajouter un eBook">
    <Head title="Ajouter un eBook" />

    <template #header>
      <h2 class="font-semibold text-xl text-gray-800 leading-tight">
        Ajouter un eBook
      </h2>
    </template>

    <div class="py-8">
      <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white shadow rounded-xl p-8">

          <!-- erreurs globales -->
          <div v-if="form.hasErrors" class="mb-6 rounded-lg border border-red-200 bg-red-50 p-4 text-sm text-red-700">
            <div class="font-semibold mb-2">Corrige les champs :</div>
            <ul class="list-disc pl-5 space-y-1">
              <li v-for="(msg, key) in form.errors" :key="key">{{ msg }}</li>
            </ul>
          </div>

          <form class="space-y-6" @submit.prevent="submit">
            <div>
              <label class="block text-sm font-medium mb-1">Titre</label>
              <input v-model="form.title" type="text"
                class="w-full border rounded-lg px-4 py-2" />
              <p v-if="form.errors.title" class="text-sm text-red-600 mt-1">{{ form.errors.title }}</p>
            </div>

            <div>
              <label class="block text-sm font-medium mb-1">Auteur</label>
              <input v-model="form.author" type="text"
                class="w-full border rounded-lg px-4 py-2" />
              <p v-if="form.errors.author" class="text-sm text-red-600 mt-1">{{ form.errors.author }}</p>
            </div>

            <div>
              <label class="block text-sm font-medium mb-1">Description</label>
              <textarea v-model="form.description"
                class="w-full border rounded-lg px-4 py-2 h-28"></textarea>
              <p v-if="form.errors.description" class="text-sm text-red-600 mt-1">{{ form.errors.description }}</p>
            </div>

            <div class="grid grid-cols-2 gap-4">
              <div>
                <label class="block text-sm font-medium mb-1">Prix</label>
                <input v-model="form.price" type="number" step="0.01"
                  class="w-full border rounded-lg px-4 py-2" />
                <p v-if="form.errors.price" class="text-sm text-red-600 mt-1">{{ form.errors.price }}</p>
              </div>

              <div>
                <label class="block text-sm font-medium mb-1">Devise</label>
                <input v-model="form.currency" type="text"
                  class="w-full border rounded-lg px-4 py-2" />
                <p v-if="form.errors.currency" class="text-sm text-red-600 mt-1">{{ form.errors.currency }}</p>
              </div>
            </div>

            <div>
              <label class="block text-sm font-medium mb-1">Statut</label>
              <select v-model="form.status" class="w-full border rounded-lg px-4 py-2">
                <option value="draft">Draft</option>
                <option value="published">Published</option>
              </select>
              <p v-if="form.errors.status" class="text-sm text-red-600 mt-1">{{ form.errors.status }}</p>
            </div>

            <div>
              <label class="block text-sm font-medium mb-1">Cover (public)</label>
              <input type="file" accept="image/*"
                @change="e => form.cover = e.target.files?.[0] ?? null" />
              <p v-if="form.errors.cover" class="text-sm text-red-600 mt-1">{{ form.errors.cover }}</p>
            </div>

            <div>
              <label class="block text-sm font-medium mb-1">Fichier eBook (private)</label>
              <input type="file" accept=".pdf,.epub"
                @change="e => form.file = e.target.files?.[0] ?? null" />
              <p v-if="form.errors.file" class="text-sm text-red-600 mt-1">{{ form.errors.file }}</p>
            </div>

            <div class="flex justify-end gap-3">
              <Link :href="route('admin.ebooks.index')" class="px-4 py-2 border rounded-lg">
                Retour
              </Link>

              <button type="submit"
                :disabled="form.processing"
                class="px-6 py-2 bg-black text-white rounded-lg disabled:opacity-60">
                {{ form.processing ? 'Enregistrement...' : 'Enregistrer' }}
              </button>
            </div>
          </form>

        </div>
      </div>
    </div>
  </AppLayout>
</template>
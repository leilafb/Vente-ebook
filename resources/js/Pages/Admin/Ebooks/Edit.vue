<!-- resources/js/Pages/Admin/Ebooks/Edit.vue -->
<script setup>
import AppLayout from "@/Layouts/AppLayout.vue";
import { Link, useForm, router } from "@inertiajs/vue3";

const props = defineProps({
  ebook: Object,
});

const form = useForm({
  title: props.ebook.title ?? "",
  slug: props.ebook.slug ?? "",
  author: props.ebook.author ?? "",
  description: props.ebook.description ?? "",
  price: props.ebook.price ?? 0,
  currency: props.ebook.currency ?? "USD",
  status: props.ebook.status ?? "draft",
  cover: null,
  preview: null,
  file: null,
});

function pickCover(e) { form.cover = e.target.files?.[0] ?? null; }
function pickPreview(e) { form.preview = e.target.files?.[0] ?? null; }
function pickFile(e) { form.file = e.target.files?.[0] ?? null; }

function submit() {
  form.put(route("admin.ebooks.update", props.ebook.id), {
    forceFormData: true,
    preserveScroll: true,
  });
}

function destroyEbook() {
  if (!confirm("Supprimer cet eBook ?")) return;
  router.delete(route("admin.ebooks.destroy", props.ebook.id), { preserveScroll: true });
}
</script>

<template>
  <AppLayout title="Admin — Modifier eBook">
    <template #header>
      <div class="flex items-center justify-between">
        <div>
          <h2 class="font-semibold text-xl text-gray-800 leading-tight">Modifier eBook</h2>
          <p class="text-sm text-gray-500">Mettre à jour les infos et les fichiers</p>
        </div>

        <div class="flex items-center gap-2">
          <Link
            :href="route('admin.ebooks.index')"
            class="rounded-xl border border-gray-200 px-4 py-2 text-sm font-semibold text-gray-700 hover:bg-gray-50"
          >
            Retour
          </Link>

          <button
            type="button"
            @click="destroyEbook"
            class="rounded-xl border border-red-200 bg-red-50 px-4 py-2 text-sm font-semibold text-red-700 hover:bg-red-100"
          >
            Supprimer
          </button>
        </div>
      </div>
    </template>

    <div class="py-8">
      <div class="max-w-4xl mx-auto sm:px-6 lg:px-8 space-y-6">
        <!-- Preview card -->
        <div class="bg-white shadow-sm rounded-2xl border border-gray-100 p-6">
          <div class="flex items-center gap-4">
            <div class="h-16 w-16 rounded-2xl bg-gray-100 overflow-hidden flex items-center justify-center">
              <img
                v-if="ebook.cover_path"
                :src="`/storage/${ebook.cover_path}`"
                class="h-full w-full object-cover"
                alt="cover"
              />
              <span v-else class="text-xs text-gray-400">No cover</span>
            </div>

            <div class="min-w-0">
              <div class="font-semibold text-gray-900 truncate">{{ ebook.title }}</div>
              <div class="text-sm text-gray-500 truncate">
                <span class="text-gray-400">/{{ ebook.slug }}</span>
                <span class="mx-2">•</span>
                <span>{{ Number(ebook.price).toFixed(2) }} {{ ebook.currency }}</span>
                <span class="mx-2">•</span>
                <span class="uppercase">{{ ebook.status }}</span>
              </div>
            </div>
          </div>
        </div>

        <!-- Form -->
        <div class="bg-white shadow-sm rounded-2xl border border-gray-100 overflow-hidden">
          <form class="p-6 space-y-6" @submit.prevent="submit" enctype="multipart/form-data">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
              <div>
                <label class="text-sm font-semibold text-gray-700">Titre *</label>
                <input v-model="form.title" class="mt-1 w-full rounded-xl border-gray-200 focus:border-gray-300 focus:ring-0" />
                <div v-if="form.errors.title" class="mt-1 text-sm text-red-600">{{ form.errors.title }}</div>
              </div>

              <div>
                <label class="text-sm font-semibold text-gray-700">Slug</label>
                <input v-model="form.slug" class="mt-1 w-full rounded-xl border-gray-200 focus:border-gray-300 focus:ring-0" />
                <div v-if="form.errors.slug" class="mt-1 text-sm text-red-600">{{ form.errors.slug }}</div>
              </div>

              <div>
                <label class="text-sm font-semibold text-gray-700">Auteur</label>
                <input v-model="form.author" class="mt-1 w-full rounded-xl border-gray-200 focus:border-gray-300 focus:ring-0" />
              </div>

              <div class="grid grid-cols-2 gap-3">
                <div>
                  <label class="text-sm font-semibold text-gray-700">Prix *</label>
                  <input type="number" step="0.01" v-model="form.price" class="mt-1 w-full rounded-xl border-gray-200 focus:border-gray-300 focus:ring-0" />
                  <div v-if="form.errors.price" class="mt-1 text-sm text-red-600">{{ form.errors.price }}</div>
                </div>

                <div>
                  <label class="text-sm font-semibold text-gray-700">Devise *</label>
                  <input v-model="form.currency" maxlength="3" class="mt-1 w-full rounded-xl border-gray-200 focus:border-gray-300 focus:ring-0 uppercase" />
                  <div v-if="form.errors.currency" class="mt-1 text-sm text-red-600">{{ form.errors.currency }}</div>
                </div>
              </div>

              <div>
                <label class="text-sm font-semibold text-gray-700">Statut</label>
                <select v-model="form.status" class="mt-1 w-full rounded-xl border-gray-200 focus:border-gray-300 focus:ring-0">
                  <option value="draft">draft</option>
                  <option value="published">published</option>
                </select>
              </div>
            </div>

            <div>
              <label class="text-sm font-semibold text-gray-700">Description</label>
              <textarea v-model="form.description" rows="5" class="mt-1 w-full rounded-xl border-gray-200 focus:border-gray-300 focus:ring-0" />
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
              <div class="rounded-2xl border border-gray-200 p-4">
                <div class="text-sm font-semibold text-gray-800">Cover (public)</div>
                <p class="text-xs text-gray-500 mt-1">Remplacer si nécessaire.</p>
                <input type="file" accept="image/*" class="mt-3 w-full text-sm" @change="pickCover" />
                <div v-if="form.errors.cover" class="mt-2 text-sm text-red-600">{{ form.errors.cover }}</div>
              </div>

              <div class="rounded-2xl border border-gray-200 p-4">
                <div class="text-sm font-semibold text-gray-800">Preview (public)</div>
                <p class="text-xs text-gray-500 mt-1">Remplacer si nécessaire.</p>
                <input type="file" accept="application/pdf" class="mt-3 w-full text-sm" @change="pickPreview" />
                <div v-if="form.errors.preview" class="mt-2 text-sm text-red-600">{{ form.errors.preview }}</div>
              </div>

              <div class="rounded-2xl border border-gray-200 p-4">
                <div class="text-sm font-semibold text-gray-800">Fichier complet (private)</div>
                <p class="text-xs text-gray-500 mt-1">Optionnel (laisser vide pour conserver).</p>
                <input type="file" accept="application/pdf" class="mt-3 w-full text-sm" @change="pickFile" />
                <div v-if="form.errors.file" class="mt-2 text-sm text-red-600">{{ form.errors.file }}</div>
              </div>
            </div>

            <div class="flex items-center justify-end gap-3">
              <Link :href="route('admin.ebooks.index')" class="rounded-xl px-4 py-2 text-sm font-semibold text-gray-600 hover:bg-gray-50">
                Annuler
              </Link>

              <button
                type="submit"
                :disabled="form.processing"
                class="rounded-xl bg-gray-900 px-5 py-2.5 text-sm font-semibold text-white shadow-sm hover:bg-black disabled:opacity-50"
              >
                {{ form.processing ? "Mise à jour..." : "Mettre à jour" }}
              </button>
            </div>

            <div v-if="Object.keys(form.errors).length" class="rounded-2xl border border-red-200 bg-red-50 p-4 text-sm text-red-700">
              Certains champs sont invalides. Corrige puis réessaie.
            </div>
          </form>
        </div>
      </div>
    </div>
  </AppLayout>
</template>
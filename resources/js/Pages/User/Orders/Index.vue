<script setup>
import AppLayout from "@/Layouts/AppLayout.vue";
import { Link } from "@inertiajs/vue3";

const props = defineProps({
  orders: { type: Object, default: null }, // paginator optionnel
});
</script>

<template>
  <AppLayout title="Mes commandes">
    <template #header>
      <div class="flex items-center justify-between">
        <div>
          <h2 class="font-semibold text-xl text-gray-800 leading-tight">Mes commandes</h2>
          <p class="text-sm text-gray-500">Historique de paiement et achats.</p>
        </div>

        <Link
          :href="route('user.library')"
          class="rounded-xl bg-gray-900 px-4 py-2 text-sm font-semibold text-white hover:bg-black"
        >
          Ma bibliothèque
        </Link>
      </div>
    </template>

    <div class="py-8">
      <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
        <!-- Si pas encore branché -->
        <div v-if="!orders" class="bg-white rounded-2xl border border-gray-100 shadow-sm p-10">
          <div class="text-sm text-gray-700 font-semibold">Module commandes pas encore connecté.</div>
          <div class="mt-2 text-sm text-gray-500">
            Quand tu auras `orders` (paginator) côté controller, cette page affichera l’historique.
          </div>
        </div>

        <!-- Liste commandes (quand branché) -->
        <div v-else class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden">
          <div class="overflow-x-auto">
            <table class="min-w-full">
              <thead class="bg-gray-50">
                <tr class="text-left text-xs font-semibold tracking-wide text-gray-600">
                  <th class="px-6 py-3">Référence</th>
                  <th class="px-6 py-3">Montant</th>
                  <th class="px-6 py-3">Statut</th>
                  <th class="px-6 py-3">Date</th>
                </tr>
              </thead>
              <tbody class="divide-y divide-gray-100">
                <tr v-for="o in orders.data" :key="o.id" class="hover:bg-gray-50/60">
                  <td class="px-6 py-4 font-semibold text-gray-900">{{ o.reference ?? o.id }}</td>
                  <td class="px-6 py-4 text-gray-900">
                    {{ Number(o.amount ?? 0).toFixed(2) }} {{ o.currency ?? "TND" }}
                  </td>
                  <td class="px-6 py-4">
                    <span class="inline-flex items-center rounded-full px-3 py-1 text-xs font-semibold"
                          :class="o.status === 'paid'
                            ? 'bg-emerald-50 text-emerald-700 ring-1 ring-emerald-200'
                            : 'bg-amber-50 text-amber-700 ring-1 ring-amber-200'">
                      {{ o.status ?? "pending" }}
                    </span>
                  </td>
                  <td class="px-6 py-4 text-sm text-gray-500">{{ o.created_at ?? "-" }}</td>
                </tr>

                <tr v-if="!orders.data?.length">
                  <td colspan="4" class="px-6 py-10 text-center text-sm text-gray-500">
                    Aucune commande.
                  </td>
                </tr>
              </tbody>
            </table>
          </div>

          <div v-if="orders.links?.length" class="border-t border-gray-100 px-4 py-3">
            <nav class="flex flex-wrap gap-2">
              <template v-for="(l, i) in orders.links" :key="i">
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
    </div>
  </AppLayout>
</template>
<script setup lang="ts">
import { Form, Link, router } from '@inertiajs/vue3'
import { SettingsLayout, type Named } from '@larahome/sdk'
defineProps<{
  widget: Named & { dashboard_id: number; sensor_id: number }
  preview: boolean
  config?: Record<string, string | number> | null
  history?: Record<string, number | string>[]
  controls?: { id: string; name: string }[]
  failures?: { data: { created_at: string }[]; prev_page_url?: string; next_page_url?: string }
}>()
const labels: Record<string, string> = { day: 'Jour', hour: 'Heure', temp_avg: 'Moyenne (°C)', value: 'Valeur', created_at: 'Date', total: 'Détections', month: 'Mois', kwh: 'kWh', prix: 'Coût' }
</script>
<template>
  <SettingsLayout :widget="widget" :preview="preview">
    <Form v-if="!config" class="panel" method="post" :action="'/widgets/cycles/' + widget.id + '/config'">
      <h2>Compteur de cycles</h2>
      <p>Créez la configuration avant de recevoir les cycles. Cette étape ne commande pas la porte.</p>
      <button>Créer la configuration</button>
    </Form>
    <template v-if="config">
      <Form class="panel" method="post" :action="'/widget/infos/' + config.id">
        <h2>{{ config.nb_cycles }} cycles</h2>
        <div class="fields">
          <label>Temps d’ouverture<input type="number" required name="tempsouv" :value="config.temps_ouverture"></label>
          <label>Intervalle<input type="number" required name="intervalcycle" :value="config.interval_cyclage"></label>
          <label>Erreurs maximum<input type="number" required name="nberreur" :value="config.nb_erreurs_max"></label>
        </div>
        <label>Commentaire<input name="commentaire" required :value="config.commentaire"></label><button :disabled="preview">Envoyer la configuration</button>
      </Form>
      <div class="panel">
        <div class="actions">
          <button v-for="control in controls" :key="control.id" :disabled="preview"
            @click="router.post('/widget/commande/' + config.id, { action: control.id })">{{ control.name }}</button>
        </div>
        <h2>Erreurs</h2><p v-for="(e,i) in failures?.data" :key="i">{{ new Date(e.created_at).toLocaleString('fr-FR') }}</p>
        <Link v-if="failures?.prev_page_url" :href="failures.prev_page_url">Précédent</Link><Link v-if="failures?.next_page_url" :href="failures.next_page_url">Suivant</Link>
      </div>
    </template>
    <section v-if="history" class="panel overflow-auto">
      <h2>Historique</h2><p v-if="!history.length">Aucune mesure.</p>
      <table v-else><thead><tr><th v-for="key in Object.keys(history[0])" :key="key">{{ labels[key] ?? key }}</th></tr></thead>
        <tbody><tr v-for="(row,i) in history" :key="i"><td v-for="(value,key) in row" :key="key">{{ key === 'created_at' ? new Date(value).toLocaleString('fr-FR') : value }}</td></tr></tbody>
      </table>
    </section>
  </SettingsLayout>
</template>

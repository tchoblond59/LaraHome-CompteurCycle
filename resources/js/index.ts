import { definePlugin } from '@larahome/sdk'

export default definePlugin({
  id: 'tchoblond59/compteurcycle',
  widgets: { cycles: () => import('./Widgets/CompteurCycle.vue') },
  pages: { Settings: () => import('./Pages/Settings.vue') },
})

import { createRouter, createWebHashHistory } from 'vue-router'
import LoginView from './views/LoginView.vue'
import HomeView from './views/HomeView.vue'
import ProfileView from './views/ProfileView.vue'
import PendingReportsView from './views/PendingReportsView.vue'
import ApprovedReportsView from './views/ApprovedReportsView.vue'
import ArchivedReportsView from './views/ArchivedReportsView.vue'
import CancelledReportsView from './views/CancelledReportsView.vue'
import ManualNotificationView from './views/ManualNotificationView.vue'
import WorkAccidentView from './views/WorkAccidentView.vue'
import MahsuplastirmaView from './views/MahsuplastirmaView.vue'
import WorkplacesView from './views/WorkplacesView.vue'
import UsersView from './views/UsersView.vue'
import { MODULES } from './services/modules.js'
import { auth } from './services/auth.js'
import { startNavigation, finishNavigation } from './services/navigation.js'

const MODULE_VIEWS = {
  'pending-reports': PendingReportsView,
  'approved-reports': ApprovedReportsView,
  'archived-reports': ArchivedReportsView,
  'cancelled-reports': CancelledReportsView,
  'manual-notification': ManualNotificationView,
  'work-accident': WorkAccidentView,
  mahsuplastirma: MahsuplastirmaView,
  workplaces: WorkplacesView,
  users: UsersView,
}

const routes = [
  {
    path: '/giris',
    name: 'login',
    component: LoginView,
    meta: { guestOnly: true },
  },
  {
    path: '/',
    name: 'home',
    component: HomeView,
    meta: { requiresAuth: true },
  },
  {
    path: '/profil',
    name: 'profile',
    component: ProfileView,
    meta: { requiresAuth: true },
  },
  ...MODULES.map((m) => ({
    path: m.to,
    name: `module-${m.key}`,
    component: MODULE_VIEWS[m.key],
    meta: { requiresAuth: true, module: m.key, permission: m.permission },
  })),
  {
    path: '/:pathMatch(.*)*',
    redirect: '/',
  },
]

const router = createRouter({
  history: createWebHashHistory(),
  routes,
})

router.beforeEach(async (to, from) => {
  if (to.fullPath !== from.fullPath) startNavigation()
  await auth.bootstrap()

  if (to.meta.requiresAuth && !auth.state.authenticated) {
    return { name: 'login' }
  }

  if (to.meta.guestOnly && auth.state.authenticated) {
    return { name: 'home' }
  }

  if (to.meta.permission && !auth.can(to.meta.permission)) {
    return { name: 'home' }
  }

  return true
})

router.afterEach(() => finishNavigation())
router.onError(() => finishNavigation())

export default router

<script setup>
import { computed, onMounted, ref } from 'vue'
import { useRouter } from 'vue-router'
import {
  Archive,
  Building2,
  ChevronRight,
  ClipboardCheck,
  Clock,
  FilePlus2,
  Receipt,
  ShieldAlert,
  TrendingUp,
} from '@lucide/vue'
import TopBar from '../components/TopBar.vue'
import { apiGet } from '../services/api.js'
import { auth } from '../services/auth.js'

const router = useRouter()
const loading = ref(true)
const error = ref('')
const data = ref(null)

const summary = computed(() => data.value?.summary || {})
const subscription = computed(() => data.value?.subscription || null)
const recentApproved = computed(() => data.value?.recent_approved || [])

async function load() {
  loading.value = true
  error.value = ''
  try {
    data.value = await apiGet('dashboard.php')
  } catch (err) {
    error.value = err.message || 'Özet veriler alınamadı.'
  } finally {
    loading.value = false
  }
}

onMounted(load)
</script>

<template>
  <div class="page-wrap">
    <TopBar subtitle="SGK vizite ve işgöremezlik özeti" @firma-changed="load" />

    <main class="page-body">
      <div v-if="error" class="m-alert m-alert--err">{{ error }}</div>

      <div v-if="!loading && !summary.has_workplace" class="m-card" style="background:#fffbeb;border:1px solid #fde68a;">
        <div class="m-card__top">
          <div>
            <strong>Aktif İşyeri Seçilmedi</strong>
            <small>SGK raporlarını sorgulamak için işyeri ekleyin veya seçin.</small>
          </div>
          <button type="button" class="m-btn m-btn--primary m-btn--sm" @click="router.push('/isyerlerim')">
            İşyerlerim
          </button>
        </div>
      </div>

      <section class="hero-card">
        <div class="hero-card__head">
          <div>
            <span class="hero-card__kicker">TOPLAM ONAYLI RAPOR</span>
            <strong class="hero-card__val">{{ summary.total_approved ?? 0 }}</strong>
          </div>
          <span class="hero-card__badge">
            <TrendingUp :size="14" /> Ort. {{ summary.avg_days ?? 0 }} gün
          </span>
        </div>
        <div class="hero-card__grid">
          <div class="hero-stat">
            <span>Bu Ay</span>
            <strong>{{ summary.monthly_approved ?? 0 }}</strong>
          </div>
          <div class="hero-stat">
            <span>Son 7 Gün</span>
            <strong>{{ summary.weekly_approved ?? 0 }}</strong>
          </div>
          <div class="hero-stat">
            <span>Arşiv / İşyeri</span>
            <strong>{{ summary.archived_count ?? 0 }} / {{ summary.workplace_count ?? 0 }}</strong>
          </div>
        </div>
      </section>

      <section v-if="subscription" class="m-card" style="padding:14px 16px;">
        <div class="m-card__top">
          <div>
            <strong>Abonelik Durumu</strong>
            <small v-if="subscription.end_date">
              Bitiş: {{ subscription.end_date.slice(0, 10) }}
              <template v-if="subscription.days_left !== null"> ({{ subscription.days_left }} gün)</template>
            </small>
            <small v-else>Aktif abonelik</small>
          </div>
          <span
            class="status-pill"
            :class="subscription.days_left !== null && subscription.days_left <= 7 ? 'status-pill--warn' : 'status-pill--ok'"
          >
            {{ subscription.status === 'aktif' ? 'Aktif' : subscription.status }}
          </span>
        </div>
      </section>

      <section class="kpi-grid">
        <button type="button" class="kpi-tile" @click="router.push('/onay-bekleyen')">
          <span class="kpi-tile__icon kpi-tile__icon--amber"><Clock :size="18" /></span>
          <span class="kpi-tile__label">Onay Bekleyen</span>
          <strong class="kpi-tile__num" style="font-size:15px;">SGK Sorgula →</strong>
        </button>

        <button type="button" class="kpi-tile" @click="router.push('/onayli-raporlar')">
          <span class="kpi-tile__icon kpi-tile__icon--emerald"><ClipboardCheck :size="18" /></span>
          <span class="kpi-tile__label">Onaylı Raporlar</span>
          <strong class="kpi-tile__num">{{ summary.total_approved ?? 0 }}</strong>
        </button>

        <button type="button" class="kpi-tile" @click="router.push('/mahsuplastirma')">
          <span class="kpi-tile__icon kpi-tile__icon--blue"><Receipt :size="18" /></span>
          <span class="kpi-tile__label">Mahsuplaştırma</span>
          <strong class="kpi-tile__num" style="font-size:15px;">Görüntüle →</strong>
        </button>

        <button type="button" class="kpi-tile" @click="router.push('/arsiv-raporlar')">
          <span class="kpi-tile__icon kpi-tile__icon--purple"><Archive :size="18" /></span>
          <span class="kpi-tile__label">Arşivlenen</span>
          <strong class="kpi-tile__num">{{ summary.archived_count ?? 0 }}</strong>
        </button>
      </section>

      <section class="quick-section">
        <h2 class="section-heading">Hızlı İşlemler</h2>
        <div class="quick-grid">
          <button type="button" class="quick-btn" @click="router.push('/manuel-bildirim')">
            <FilePlus2 :size="18" />
            <span>Manuel Bildirim</span>
          </button>
          <button type="button" class="quick-btn" @click="router.push('/is-kazasi')">
            <ShieldAlert :size="18" />
            <span>İş Kazası</span>
          </button>
          <button v-if="auth.can('workplaces')" type="button" class="quick-btn" @click="router.push('/isyerlerim')">
            <Building2 :size="18" />
            <span>İşyerlerim</span>
          </button>
          <button type="button" class="quick-btn" @click="router.push('/onay-bekleyen')">
            <Clock :size="18" />
            <span>Rapor Onayla</span>
          </button>
        </div>
      </section>

      <section class="panel-card">
        <div class="panel-card__head">
          <h2>Son Onaylanan Raporlar</h2>
          <button type="button" class="panel-link" @click="router.push('/onayli-raporlar')">
            Tümü <ChevronRight :size="15" />
          </button>
        </div>
        <div v-if="loading" class="skeleton-list">
          <div v-for="i in 3" :key="i" class="skeleton-row" />
        </div>
        <div v-else-if="!recentApproved.length" class="empty-note">Henüz onaylı rapor kaydı bulunmuyor.</div>
        <div v-else class="mini-list">
          <div v-for="r in recentApproved" :key="r.id" class="mini-row" @click="router.push('/onayli-raporlar')">
            <div>
              <strong>{{ r.name }}</strong>
              <small>{{ r.tc_masked }} · {{ r.vaka }} · {{ r.days }} gün</small>
            </div>
            <span class="status-pill status-pill--ok">Onaylı</span>
          </div>
        </div>
      </section>
    </main>
  </div>
</template>

<style scoped>
.hero-card {
  padding: 20px;
  border-radius: var(--ds-radius-card);
  background: linear-gradient(155deg, #090d18 0%, #151c30 62%, #241422 100%);
  color: #fff;
  box-shadow: var(--ds-shadow-bento-dark);
  display: grid;
  gap: 16px;
}
.hero-card__head { display: flex; align-items: flex-start; justify-content: space-between; gap: 12px; }
.hero-card__kicker { display: block; font-size: 11px; font-weight: 800; letter-spacing: .16em; color: rgba(255,255,255,.65); }
.hero-card__val { display: block; margin-top: 4px; font-size: 36px; font-weight: 800; letter-spacing: -.03em; line-height: 1; }
.hero-card__badge {
  display: inline-flex;
  align-items: center;
  gap: 5px;
  padding: 6px 10px;
  border-radius: 999px;
  background: rgba(16, 185, 129, .18);
  color: #6ee7b7;
  font-size: 12px;
  font-weight: 800;
}
.hero-card__grid {
  display: grid;
  grid-template-columns: repeat(3, 1fr);
  gap: 10px;
  padding-top: 12px;
  border-top: 1px solid rgba(255,255,255,.12);
}
.hero-stat span { display: block; font-size: 11px; color: rgba(255,255,255,.62); }
.hero-stat strong { display: block; margin-top: 2px; font-size: 16px; font-weight: 800; }

.kpi-grid { display: grid; grid-template-columns: repeat(2, 1fr); gap: 10px; }
.kpi-tile {
  padding: 14px;
  border: 0;
  border-radius: 22px;
  background: var(--ds-surface);
  box-shadow: var(--ds-shadow-tile);
  display: grid;
  gap: 8px;
  text-align: left;
  cursor: pointer;
}
.kpi-tile:active { transform: scale(.98); }
.kpi-tile__icon {
  width: 36px;
  height: 36px;
  border-radius: 12px;
  display: grid;
  place-items: center;
}
.kpi-tile__icon--emerald { background: #d1fae5; color: #059669; }
.kpi-tile__icon--blue { background: #e0e7ff; color: #1f2a44; }
.kpi-tile__icon--amber { background: #fef3c7; color: #d97706; }
.kpi-tile__icon--purple { background: #ede9fe; color: #7c3aed; }
.kpi-tile__label { font-size: 12px; font-weight: 700; color: var(--ds-muted); }
.kpi-tile__num { font-size: 20px; font-weight: 800; color: var(--ds-ink); }

.section-heading { margin: 2px 0 8px 2px; font-size: 13px; font-weight: 800; color: var(--ds-muted); text-transform: uppercase; letter-spacing: .08em; }
.quick-grid { display: grid; grid-template-columns: repeat(2, 1fr); gap: 8px; }
.quick-btn {
  display: flex;
  align-items: center;
  gap: 10px;
  padding: 13px 14px;
  border: 0;
  border-radius: 18px;
  background: var(--ds-surface);
  box-shadow: var(--ds-shadow-tile);
  font-size: 13px;
  font-weight: 800;
  color: var(--ds-ink);
  cursor: pointer;
}
.quick-btn:active { transform: scale(.98); }

.panel-card {
  padding: 16px;
  border-radius: 24px;
  background: var(--ds-surface);
  box-shadow: var(--ds-shadow-bento);
  display: grid;
  gap: 12px;
}
.panel-card__head { display: flex; align-items: center; justify-content: space-between; }
.panel-card__head h2 { margin: 0; font-size: 15px; font-weight: 800; }
.panel-link {
  display: inline-flex;
  align-items: center;
  gap: 2px;
  border: 0;
  background: transparent;
  color: #d70e1d;
  font-size: 12px;
  font-weight: 800;
  cursor: pointer;
}
.mini-list { display: grid; gap: 10px; }
.mini-row {
  display: flex;
  align-items: center;
  justify-content: space-between;
  gap: 10px;
  padding: 10px 12px;
  border-radius: 16px;
  background: var(--ds-surface-subtle);
  cursor: pointer;
}
.mini-row strong { display: block; font-size: 13px; font-weight: 800; }
.mini-row small { display: block; font-size: 11px; color: var(--ds-muted); }
</style>

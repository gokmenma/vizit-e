<script setup>
import { onMounted, ref } from 'vue'
import { useRouter } from 'vue-router'
import { Building2, KeyRound, LogOut, Mail, ShieldCheck, UserRound } from '@lucide/vue'
import TopBar from '../components/TopBar.vue'
import { apiGet, apiPost } from '../services/api.js'
import { auth } from '../services/auth.js'
import { useToast } from '../composables/useToast.js'

const router = useRouter()
const toast = useToast()

const loading = ref(true)
const subscription = ref(null)
const profileForm = ref({ name: '', email: '', phone: '' })
const passwordForm = ref({ current_password: '', new_password: '' })
const sgkForm = ref({ eposta: '', cepTel: '' })
const hasSgkContact = ref(false)
const busyProfile = ref(false)
const busyPass = ref(false)
const busySgk = ref(false)

async function load() {
  loading.value = true
  try {
    const res = await apiGet('profile.php')
    profileForm.value = {
      name: res.user?.name || '',
      email: res.user?.email || '',
      phone: res.user?.phone || '',
    }
    subscription.value = res.subscription || null
    if (res.sgk_contact) {
      hasSgkContact.value = true
      sgkForm.value = {
        eposta: res.sgk_contact.eposta || '',
        cepTel: res.sgk_contact.cepTel || '',
      }
    } else {
      hasSgkContact.value = false
    }
  } catch (err) {
    toast.error(err.message || 'Profil yüklenemedi.')
  } finally {
    loading.value = false
  }
}

async function saveProfile() {
  busyProfile.value = true
  try {
    const res = await apiPost('profile.php', { action: 'update_profile', ...profileForm.value })
    toast.success(res.message)
    await auth.bootstrap(true)
  } catch (err) {
    toast.error(err.message)
  } finally {
    busyProfile.value = false
  }
}

async function changePassword() {
  busyPass.value = true
  try {
    const res = await apiPost('profile.php', { action: 'change_password', ...passwordForm.value })
    toast.success(res.message)
    passwordForm.value = { current_password: '', new_password: '' }
  } catch (err) {
    toast.error(err.message)
  } finally {
    busyPass.value = false
  }
}

async function saveSgkContact() {
  busySgk.value = true
  try {
    const res = await apiPost('profile.php', { action: 'update_sgk_contact', ...sgkForm.value })
    toast.success(res.message)
  } catch (err) {
    toast.error(err.message)
  } finally {
    busySgk.value = false
  }
}

async function logout() {
  await auth.logout()
  await router.replace('/giris')
}

onMounted(load)
</script>

<template>
  <div class="m-page">
    <TopBar eyebrow="HESAP" title="Profil &amp; Ayarlar" @firma-changed="load" />

    <main class="m-main">
      <div class="m-card">
        <div class="m-card__top">
          <div class="m-card__id">
            <span class="m-avatar"><UserRound :size="20" /></span>
            <div>
              <strong>{{ auth.state.user?.name }}</strong>
              <small>@{{ auth.state.user?.username }} · {{ auth.state.user?.role }}</small>
            </div>
          </div>
          <span v-if="subscription" class="m-badge m-tone-emerald">
            {{ subscription.end_date ? `Bitiş: ${subscription.end_date.slice(0, 10)}` : 'Aktif' }}
          </span>
        </div>
      </div>

      <form class="m-card" @submit.prevent="saveProfile">
        <h3><UserRound :size="17" /> Kişisel Bilgiler</h3>
        <label class="m-field"><span>Ad Soyad</span><input v-model.trim="profileForm.name" type="text" required /></label>
        <label class="m-field"><span>E-posta</span><input v-model.trim="profileForm.email" type="email" /></label>
        <label class="m-field"><span>Telefon</span><input v-model.trim="profileForm.phone" type="tel" /></label>
        <button type="submit" class="m-btn m-btn--primary" :disabled="busyProfile">
          {{ busyProfile ? 'Kaydediliyor...' : 'Bilgileri Güncelle' }}
        </button>
      </form>

      <form v-if="hasSgkContact" class="m-card" @submit.prevent="saveSgkContact">
        <h3><Building2 :size="17" /> SGK İşyeri İletişim Bilgileri</h3>
        <label class="m-field"><span>SGK Bildirim E-posta</span><input v-model.trim="sgkForm.eposta" type="email" required /></label>
        <label class="m-field"><span>SGK Cep Telefonu</span><input v-model.trim="sgkForm.cepTel" type="tel" required /></label>
        <button type="submit" class="m-btn m-btn--dark" :disabled="busySgk">
          <Mail :size="16" /> {{ busySgk ? 'Güncelleniyor...' : 'SGK\'da Güncelle' }}
        </button>
      </form>

      <form class="m-card" @submit.prevent="changePassword">
        <h3><KeyRound :size="17" /> Şifre Değiştir</h3>
        <label class="m-field">
          <span>Mevcut Şifre</span>
          <input v-model="passwordForm.current_password" type="password" required />
        </label>
        <label class="m-field">
          <span>Yeni Şifre (en az 6 karakter)</span>
          <input v-model="passwordForm.new_password" type="password" minlength="6" required />
        </label>
        <button type="submit" class="m-btn m-btn--light" :disabled="busyPass">
          <ShieldCheck :size="16" /> {{ busyPass ? 'Güncelleniyor...' : 'Şifreyi Değiştir' }}
        </button>
      </form>

      <button type="button" class="m-btn m-btn--danger" @click="logout">
        <LogOut :size="18" /> Güvenli Çıkış Yap
      </button>
    </main>
  </div>
</template>

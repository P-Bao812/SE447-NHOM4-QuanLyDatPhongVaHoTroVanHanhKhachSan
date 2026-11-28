<template>
  <header class="app-header">
    <!-- Breadcrumb & Role Badge -->
    <div class="d-flex align-items-center gap-2 text-truncate">
      <span class="text-secondary-custom">Phân hệ PMS</span>
      <i class="bi bi-chevron-right text-secondary-custom fs-7"></i>
      <span class="fw-bold text-main-dark text-truncate">
        {{ currentRoleTitle }}
      </span>
      <div>
        <span
          class="d-none d-md-inline-flex px-2.5 py-1 rounded-pill text-uppercase fw-bold badge-role bg-light text-success border">
          {{ currentRole }}
        </span>
      </div>
    </div>

    <div class="d-flex align-items-center gap-3">
      <!-- Switch to Guest Portal -->
      <router-link to="/"
        class="d-none d-sm-inline-flex align-items-center gap-2 px-3 py-2 rounded-xl btn-guest border-0 text-decoration-none">
        <i class="bi bi-globe"></i>
        <span>Cổng khách hàng</span>
      </router-link>

      <!-- Staff Profile Dropdown -->
      <div class="dropdown">
        <button
          class="d-flex align-items-center gap-2 text-left bg-transparent border-0 p-1 rounded-xl user-toggle-btn dropdown-toggle"
          type="button" data-bs-toggle="dropdown" aria-expanded="false">
          <div
            class="avatar-box rounded-circle text-xs fw-bold d-flex align-items-center justify-content-center shadow-sm bg-success text-white">
            {{ userInitials }}
          </div>
          <div class="d-none d-sm-block text-start">
            <div class="fw-bold text-main-dark lh-sm" style="font-size: 0.85rem;">
              {{ userName }}
            </div>
            <div class="text-secondary-custom mt-0.5 lh-1" style="font-size: 0.7rem;">
              {{ currentRole }}
            </div>
          </div>
        </button>

        <!-- Dropdown Menu -->
        <ul class="dropdown-menu dropdown-menu-end shadow-lg p-2 rounded-4 border-0 mt-2" style="width: 260px;">
          <li class="px-3 py-2 border-bottom mb-2 bg-light rounded-3">
            <div class="fw-bold text-main-dark small">{{ userName }}</div>
            <small class="text-muted d-block">{{ userEmail }}</small>
            <span class="badge bg-success-subtle text-success border border-success-subtle mt-1"
              style="font-size: 0.65rem;">
              {{ currentRole }}
            </span>
          </li>
          <li>
            <router-link class="dropdown-item rounded-3 py-2 text-success fw-semibold d-flex align-items-center gap-2"
              to="/">
              <i class="bi bi-globe"></i>
              <span>Mở Cổng khách hàng →</span>
            </router-link>
          </li>
          <li>
            <hr class="dropdown-divider my-1">
          </li>
          <li>
            <button type="button"
              class="dropdown-item rounded-3 py-2 text-danger d-flex align-items-center gap-2 border-0 bg-transparent w-100"
              @click="handleLogout">
              <i class="bi bi-box-arrow-right"></i>
              <span>Đăng xuất ca trực</span>
            </button>
          </li>
        </ul>
      </div>
    </div>
  </header>
</template>

<script setup>
import { ref, computed, onMounted } from 'vue'
import { useRouter } from 'vue-router'

const router = useRouter()
const currentUser = ref({})

const loadCurrentUser = () => {
  try {
    const userStr = localStorage.getItem('user')
    if (userStr) {
      currentUser.value = JSON.parse(userStr)
    }
  } catch {
    currentUser.value = {}
  }
}

const currentRole = computed(() => {
  return currentUser.value.vaiTro || localStorage.getItem('vaiTro') || 'Nhân viên'
})

const currentRoleTitle = computed(() => {
  const role = currentRole.value.toLowerCase()
  if (role === 'quản lý' || role === 'admin') return 'Quản trị hệ thống'
  if (role === 'lễ tân') return 'Lễ tân & Đón tiếp'
  if (role === 'buồng phòng') return 'Nghiệp vụ Buồng phòng'
  return 'Bàn làm việc'
})

const userName = computed(() => {
  return currentUser.value.hoTen || currentUser.value.tenDangNhap || 'Nhân viên trực ca'
})

const userEmail = computed(() => {
  return currentUser.value.email || 'staff@hotel.vn'
})

const userInitials = computed(() => {
  const name = userName.value.trim()
  if (!name) return 'NV'
  const parts = name.split(/\s+/).filter(Boolean)
  if (parts.length >= 2) {
    return (parts[0][0] + parts[parts.length - 1][0]).toUpperCase()
  }
  return name.slice(0, 2).toUpperCase()
})

const handleLogout = () => {
  localStorage.removeItem('access_token')
  localStorage.removeItem('user')
  localStorage.removeItem('vaiTro')
  router.push('/dang-nhap')
}

</script>

<style>
.app-header {
  height: 64px;
  background-color: #ffffff;
  border-bottom: 1px solid #EAE8E1;
  padding: 0 16px;
  display: flex;
  align-items: center;
  justify-content: space-between;
  position: sticky;
  top: 0;
  z-index: 30;
}

@media (min-width: 640px) {
  .app-header {
    padding: 0 32px;
  }
}

.text-secondary-custom {
  color: #7A857F;
}

.text-main-dark {
  color: #172620;
}

.badge-role {
  background-color: #f1f3f2;
  color: #172620;
  font-size: 10px;
  letter-spacing: 0.05em;
}

.btn-guest {
  background-color: #EAF3EE;
  color: #1E5E49;
  font-size: 0.75rem;
  font-weight: 600;
  transition: background-color 0.2s;
  border-radius: 12px;
}

.btn-guest:hover {
  background-color: #DCECE4;
}

.user-toggle-btn:hover {
  background-color: #FAF9F5;
}

.avatar-box {
  width: 32px;
  height: 32px;
}
</style>

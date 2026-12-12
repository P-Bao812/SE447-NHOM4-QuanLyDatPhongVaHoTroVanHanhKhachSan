<template>
  <aside class="app-sidebar">
    <!-- Brand / Logo -->
    <div class="sidebar-brand">
      <div class="d-flex align-items-center gap-2">
        <div class="brand-icon">
          <i class="bi bi-buildings-fill text-white"></i>
        </div>
        <div>
          <h5 class="mb-0 fw-bold text-white" style="font-size: 0.95rem;">RoomBook PMS</h5>
          <small class="text-muted-custom" style="font-size: 0.7rem;">Phân quyền theo vai trò</small>
        </div>
      </div>
    </div>

    <!-- Thông tin ca trực hiện tại -->
    <div class="shift-card">
      <div class="d-flex justify-content-between align-items-center mb-1">
        <span class="text-uppercase text-muted-custom" style="font-size: 0.65rem; letter-spacing: 0.5px;">Ca trực hiện
          tại:</span>
        <span class="badge bg-success-custom text-white" style="font-size: 0.6rem; padding: 2px 6px;">{{ currentRole
          }}</span>
      </div>
      <div class="fw-bold text-white d-flex align-items-center gap-1.5" style="font-size: 0.85rem;">
        <span>👩‍💼</span> {{ currentName }}
      </div>
      <small class="text-muted-custom d-block mt-1 lh-sm" style="font-size: 0.7rem;">
        Hệ thống quản lý khách sạn RoomBook PMS.
      </small>
    </div>

    <!-- Menu điều hướng -->
    <div class="sidebar-menu">
      <!-- 1. Vận hành Lễ tân (Front Desk / Front Office) -->
      <div v-if="!isHousekeeper" class="menu-category">Vận hành</div>
      <router-link v-if="!isHousekeeper" to="/receptionist/front-desk" class="menu-item">
        <i class="bi bi-grid"></i> Tổng quan quầy
      </router-link>

      <!-- Sơ đồ phòng đưa lên đầu làm trung tâm thao tác đặt phòng quầy và nhận/trả -->
      <router-link to="/receptionist/room-map" class="menu-item d-flex align-items-center justify-content-between">
        <div>
          <i class="bi bi-map"></i> Sơ đồ phòng
        </div>
        <span class="badge bg-success-custom text-white rounded-pill px-2 py-0.5" style="font-size: 0.65rem;">
          Walk-in
        </span>
      </router-link>

      <router-link v-if="!isHousekeeper" to="/receptionist/check-in-out" class="menu-item">
        <i class="bi bi-arrow-left-right"></i> Nhận & trả phòng
      </router-link>

      <router-link v-if="!isHousekeeper" to="/receptionist/bookings" class="menu-item">
        <i class="bi bi-journal-text"></i> Quản lý đơn đặt
      </router-link>

      <router-link v-if="!isHousekeeper" to="/receptionist/booking" class="menu-item">
        <i class="bi bi-calendar-check"></i> Đặt phòng nâng cao
      </router-link>

      <router-link v-if="!isHousekeeper" to="/receptionist/cancellations" class="menu-item">
        <i class="bi bi-calendar-x"></i> Theo dõi & Hủy phòng
      </router-link>

      <router-link to="/housekeeping" class="menu-item">
        <i class="bi bi-house-door"></i> Buồng phòng
      </router-link>

      <router-link v-if="!isHousekeeper" :to="servicePath" class="menu-item">
        <i class="bi bi-bell"></i> Yêu cầu dịch vụ
      </router-link>

      <!-- 2. Kinh doanh & Thu ngân -->
      <div v-if="!isHousekeeper" class="menu-category mt-3">Kinh doanh</div>
      <router-link v-if="!isHousekeeper" to="/receptionist/invoices" class="menu-item">
        <i class="bi bi-receipt"></i> Hóa đơn & thanh toán
      </router-link>
      <router-link v-if="!isHousekeeper" to="/receptionist/customers" class="menu-item">
        <i class="bi bi-people"></i> Hồ sơ khách hàng
      </router-link>

      <!-- Minibar & tài sản (Cả Buồng phòng và Lễ tân đều dùng) -->
      <router-link to="/minibar-assets" class="menu-item">
        <i class="bi bi-box-seam"></i> Minibar & tài sản
      </router-link>

      <!-- 3. Quản trị & Cấu hình (Chỉ Quản lý / Admin) -->
      <div v-if="isManagerOrAdmin" class="menu-category mt-3">Quản trị</div>
      <router-link v-if="isManagerOrAdmin" to="/admin/reports" class="menu-item">
        <i class="bi bi-graph-up-arrow"></i> Báo cáo & Thống kê
      </router-link>
      <router-link v-if="isManagerOrAdmin" to="/admin/rooms" class="menu-item">
        <i class="bi bi-door-open"></i> Quản lý phòng vật lý
      </router-link>
      <router-link v-if="isManagerOrAdmin" to="/admin/room-types" class="menu-item">
        <i class="bi bi-grid-3x3-gap"></i> Quản lý loại phòng
      </router-link>
      <router-link v-if="isManagerOrAdmin" to="/admin/services" class="menu-item">
        <i class="bi bi-card-checklist"></i> Danh mục dịch vụ
      </router-link>
      <router-link v-if="isManagerOrAdmin" to="/admin/minibar-assets" class="menu-item">
        <i class="bi bi-cup-straw"></i> Danh mục Minibar & Tài sản
      </router-link>
      <router-link v-if="isManagerOrAdmin" to="/admin/promotions" class="menu-item">
        <i class="bi bi-percent"></i> Quản lý khuyến mãi
      </router-link>
      <router-link v-if="isManagerOrAdmin" to="/admin/reviews" class="menu-item">
        <i class="bi bi-star"></i> Đánh giá & phản hồi
      </router-link>
      <router-link v-if="isManagerOrAdmin" to="/admin/accounts" class="menu-item">
        <i class="bi bi-person-gear"></i> Quản lý tài khoản
      </router-link>
      <router-link v-if="isManagerOrAdmin" to="/admin/roles-permissions" class="menu-item">
        <i class="bi bi-shield-lock"></i> Phân quyền người dùng
      </router-link>
      <router-link v-if="isManagerOrAdmin" to="/admin/employees" class="menu-item">
        <i class="bi bi-people-fill"></i> Quản lý nhân viên
      </router-link>
      <!-- Hồ sơ cá nhân (Mọi vai trò) -->
      <div class="menu-category mt-3">Cá nhân</div>
      <router-link :to="profilePath" class="menu-item">
        <i class="bi bi-person-badge"></i> Hồ sơ cá nhân
      </router-link>
    </div>

    <!-- Footer Sidebar: Nút mở cổng khách hàng & đăng xuất ca -->
    <div class="sidebar-footer">
      <router-link to="/"
        class="btn btn-sidebar-action w-100 mb-2 text-start d-flex align-items-center gap-2 text-decoration-none text-white">
        <i class="bi bi-globe"></i> Mở Cổng khách hàng
      </router-link>
      <button type="button" class="btn btn-sidebar-danger w-100 text-start d-flex align-items-center gap-2 border-0"
        @click="handleLogout">
        <i class="bi bi-box-arrow-right"></i> Đăng xuất ca trực
      </button>
    </div>
  </aside>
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
  return (currentUser.value.vaiTro || localStorage.getItem('vaiTro') || 'Nhân viên').toUpperCase()
})

const isManagerOrAdmin = computed(() => {
  const role = (currentUser.value.vaiTro || localStorage.getItem('vaiTro') || '').toLowerCase().trim()
  return role === 'quản lý' || role === 'quan ly' || role === 'admin'
})

const isHousekeeper = computed(() => {
  const role = (currentUser.value.vaiTro || localStorage.getItem('vaiTro') || '').toLowerCase().trim()
  return role === 'buồng phòng' || role === 'buong phong'
})

const isReceptionist = computed(() => {
  const role = (currentUser.value.vaiTro || localStorage.getItem('vaiTro') || '').toLowerCase().trim()
  return role === 'lễ tân' || role === 'le tan'
})

const currentName = computed(() => {
  return currentUser.value.hoTen || currentUser.value.tenDangNhap || 'Nhân sự'
})
const profilePath = computed(() => {
  const user = JSON.parse(localStorage.getItem('user') || '{}')
  const role = (user.vaiTro || '').toLowerCase().trim()

  if (role === 'quản lý' || role === 'admin') return '/admin/profile'
  if (role === 'lễ tân') return '/le-tan/profile'
  if (role === 'buồng phòng') return '/buong-phong/profile'
  return '/profile' // Mặc định cho khách hàng
})
const servicePath = computed(() => {
  const user = JSON.parse(localStorage.getItem('user') || '{}')
  const role = (user.vaiTro || '').toLowerCase().trim()

  if (role === 'quản lý' || role === 'admin') return '/admin/services'
  if (role === 'lễ tân') return '/receptionist/service-requests'
  return '/profile' // Mặc định cho khách hàng
})
const handleLogout = () => {
  localStorage.removeItem('access_token')
  localStorage.removeItem('user')
  localStorage.removeItem('vaiTro')
  router.push('/dang-nhap')
}

onMounted(() => {
  loadCurrentUser()
})
</script>
<style>
.app-sidebar {
  width: 260px;
  background-color: #0d231e;
  /* Màu xanh tối đặc trưng của khách sạn */
  color: #fff;
  display: flex;
  flex-direction: column;
  height: 100vh;
  position: sticky;
  top: 0;
  overflow-y: auto;
  border-right: 1px solid rgba(255, 255, 255, 0.05);
}

.router-link {
  text-decoration: none
}

.sidebar-brand {
  padding: 16px;
  border-bottom: 1px solid rgba(255, 255, 255, 0.08);
}

.brand-icon {
  width: 32px;
  height: 32px;
  background-color: #163830;
  border-radius: 8px;
  display: flex;
  align-items: center;
  justify-content: center;
}

.shift-card {
  margin: 12px;
  padding: 10px 12px;
  background-color: rgba(255, 255, 255, 0.04);
  border: 1px solid rgba(255, 255, 255, 0.06);
  border-radius: 10px;
}

.text-muted-custom {
  color: #8da298;
}

.bg-success-custom {
  background-color: #1e5e49;
}

.sidebar-menu {
  flex: 1;
  padding: 8px 12px;
}

.menu-category {
  font-size: 0.65rem;
  text-transform: uppercase;
  color: #728a7e;
  margin-bottom: 6px;
  margin-top: 12px;
  padding-left: 8px;
  letter-spacing: 0.5px;
  font-weight: 700;
}

.menu-item {
  display: flex;
  align-items: center;
  padding: 9px 12px;
  color: #b0c2b9;
  text-decoration: none;
  border-radius: 8px;
  margin-bottom: 2px;
  font-size: 0.85rem;
  transition: all 0.15s ease;
}

.menu-item i {
  margin-right: 10px;
  font-size: 1rem;
}

.menu-item:hover {
  background-color: rgba(255, 255, 255, 0.06);
  color: #ffffff;
}

.menu-item.active {
  background-color: #163830;
  color: #ffffff;
  font-weight: 600;
}

.sidebar-footer {
  padding: 12px;
  border-top: 1px solid rgba(255, 255, 255, 0.08);
  background-color: rgba(0, 0, 0, 0.1);
}

.btn-sidebar-action {
  background-color: rgba(255, 255, 255, 0.06);
  color: #ffffff;
  border: 1px solid rgba(255, 255, 255, 0.08);
  font-size: 0.8rem;
  border-radius: 8px;
  padding: 8px 12px;
  transition: background-color 0.15s;
}

.btn-sidebar-action:hover {
  background-color: rgba(255, 255, 255, 0.12);
  color: #ffffff;
}

.btn-sidebar-danger {
  background-color: transparent;
  color: #ff8b8b;
  border: 1px solid transparent;
  font-size: 0.8rem;
  border-radius: 8px;
  padding: 8px 12px;
  transition: all 0.15s;
}

.btn-sidebar-danger:hover {
  background-color: rgba(255, 75, 75, 0.1);
  color: #ff6b6b;
}

.sidebar a,
.menu-item {
  text-decoration: none !important;
  display: flex;
  align-items: center;
  gap: 10px;
  padding: 10px 14px;
  border-radius: 8px;
  color: #94a3b8;
  transition: all 0.2s ease;
}

.menu-item:hover {
  background-color: rgba(255, 255, 255, 0.06);
  color: #f8fafc;
}

/* Tự động sáng lên khi đường dẫn trùng khớp với mục đang chọn */
.menu-item.active,
.menu-item.router-link-active,
.menu-item.router-link-exact-active {
  background-color: rgba(15, 118, 110, 0.25);
  /* Nền Teal mờ giống ô Tổng quan */
  color: #ffffff !important;
  font-weight: 600;
  border-left: 3px solid #0F766E;
  /* Viền nhấn Teal đồng bộ design token */
}
</style>

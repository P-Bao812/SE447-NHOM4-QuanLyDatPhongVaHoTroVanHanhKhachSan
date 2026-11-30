<template>
  <header class="guest-header bg-white border-bottom sticky-top">
    <div class="container-fluid px-3 px-lg-5 h-100 d-flex align-items-center justify-content-between">
      <!-- 1. Logo & Brand -->
      <router-link to="/" class="d-flex align-items-center gap-3 text-decoration-none brand-wrap">
        <div class="brand-logo-box d-flex align-items-center justify-content-center">
          <i class="bi bi-buildings"></i>
        </div>
        <div>
          <div class="fw-bold text-main-dark lh-1" style="font-size: 1.15rem;">RoomBook</div>
          <div class="text-uppercase text-secondary-custom mt-1" style="font-size: 0.65rem; letter-spacing: 0.8px;">
            HOTEL & RESORT · HỘI AN
          </div>
        </div>
      </router-link>

      <!-- 2. Desktop Navigation Menu -->
      <nav class="d-none d-xl-flex align-items-center h-100 gap-3 gap-xxl-4">
        <!-- 2.1. Mục công khai cho TẤT CẢ (Khách vãng lai & Khách hàng) -->
        <router-link to="/rooms" class="nav-tab-item">
          <i class="bi bi-bed"></i>
          <span>Phòng nghỉ & Giá tốt</span>
        </router-link>

        <!-- <router-link to="/tien-ich" class="nav-tab-item">
          <i class="bi bi-stars"></i>
          <span>Tiện ích & Trải nghiệm</span>
        </router-link> -->

        <router-link to="/promotions" class="nav-tab-item">
          <i class="bi bi-gift"></i>
          <span>Ưu đãi & Khuyến mãi</span>
        </router-link>

        <!-- 2.2. Mục CHỈ hiển thị khi ĐÃ ĐĂNG NHẬP (Khách hàng) -->
        <template v-if="hasToken && isCustomer">
          <router-link to="/booking" class="nav-tab-item">
            <i class="bi bi-calendar-check"></i>
            <span>Đặt phòng</span>
          </router-link>

          <router-link to="/my-bookings" class="nav-tab-item">
            <i class="bi bi-journal-text"></i>
            <span>Lịch sử đặt phòng</span>
          </router-link>

          <router-link to="/services" class="nav-tab-item">
            <i class="bi bi-cup-hot"></i>
            <span>Dịch vụ phòng</span>
          </router-link>

          <router-link to="/reviews" class="nav-tab-item">
            <i class="bi bi-star"></i>
            <span>Đánh giá</span>
          </router-link>
        </template>
      </nav>

      <!-- 3. Khu vực Hành động / Tài khoản (Góc phải) -->
      <div class="d-flex align-items-center gap-2 gap-md-3">
        <!-- 3.1. KHI CHƯA ĐĂNG NHẬP (Khách vãng lai) -->
        <template v-if="!hasToken">
          <router-link to="/dang-nhap" class="text-decoration-none">
            <button class="btn btn-outline-teal d-flex align-items-center gap-1.5 rounded-pill px-3 py-1.5 small fw-semibold">
              <i class="bi bi-box-arrow-in-right"></i>
              <span>Đăng nhập</span>
            </button>
          </router-link>
          <router-link to="/dang-ky" class="text-decoration-none">
            <button class="btn btn-teal text-white d-flex align-items-center gap-1.5 rounded-pill px-3 py-1.5 small fw-semibold shadow-sm">
              <i class="bi bi-person-plus"></i>
              <span>Đăng ký</span>
            </button>
          </router-link>
        </template>

        <!-- 3.2. KHI ĐÃ ĐĂNG NHẬP -->
        <template v-else>
          <!-- A. Tài khoản Nhân viên / Quản lý đang duyệt Cổng khách hàng -->
          <div v-if="isStaffOrAdmin" class="d-flex align-items-center gap-2">
            <router-link :to="staffPortalPath" class="text-decoration-none">
              <button class="btn btn-portal d-flex align-items-center gap-2 rounded-pill px-3 py-1.5 small fw-semibold">
                <i class="bi bi-speedometer2"></i>
                <span class="d-none d-sm-inline">{{ staffPortalLabel }}</span>
                <span class="d-sm-none">Quản trị</span>
              </button>
            </router-link>
            <button
              class="btn btn-outline-danger btn-sm rounded-pill px-2.5 py-1.5"
              @click="handleLogout"
              title="Đăng xuất"
            >
              <i class="bi bi-box-arrow-right"></i>
            </button>
          </div>

          <!-- B. Tài khoản Khách hàng (Hiển thị Avatar, Dropdown menu) -->
          <div v-else class="position-relative user-dropdown-container">
            <button
              type="button"
              class="user-profile-pill d-flex align-items-center gap-2 border-0 bg-transparent"
              @click="toggleUserDropdown"
            >
              <div class="user-avatar">{{ userInitials }}</div>
              <div class="text-start d-none d-sm-block lh-1">
                <div class="fw-semibold text-main-dark" style="font-size: 0.85rem;">
                  {{ userName }}
                </div>
                <div class="text-teal mt-1 d-flex align-items-center gap-1" style="font-size: 0.7rem; font-weight: 600;">
                  <i class="bi bi-patch-check-fill" style="font-size: 0.7rem;"></i>
                  <span>Khách hàng</span>
                </div>
              </div>
              <i
                class="bi bi-chevron-down text-secondary-custom ms-1 chevron-icon"
                :class="{ 'rotate-180': isUserDropdownOpen }"
              ></i>
            </button>

            <!-- Dropdown Menu Khách hàng -->
            <div v-if="isUserDropdownOpen" class="custom-dropdown user-dropdown shadow-lg">
              <div class="px-3 py-2.5 border-bottom-custom bg-cream rounded-top-3">
                <div class="fw-bold text-main-dark small">{{ userName }}</div>
                <div class="text-secondary-custom text-truncate" style="font-size: 0.75rem;">{{ userEmail }}</div>
                <span class="badge bg-teal-subtle text-teal border border-teal-subtle mt-1" style="font-size: 0.65rem;">
                  Tài khoản Khách hàng
                </span>
              </div>

              <div class="py-1.5 px-1.5">
                <router-link to="/profile" class="dropdown-menu-link" @click="isUserDropdownOpen = false">
                  <i class="bi bi-person"></i>
                  <span>Hồ sơ cá nhân</span>
                </router-link>

                <router-link to="/my-bookings" class="dropdown-menu-link" @click="isUserDropdownOpen = false">
                  <i class="bi bi-journal-text"></i>
                  <span>Lịch sử đặt phòng</span>
                </router-link>

                <router-link to="/services" class="dropdown-menu-link" @click="isUserDropdownOpen = false">
                  <i class="bi bi-cup-hot"></i>
                  <span>Dịch vụ phòng</span>
                </router-link>

                <router-link to="/reviews" class="dropdown-menu-link" @click="isUserDropdownOpen = false">
                  <i class="bi bi-star"></i>
                  <span>Đánh giá của tôi</span>
                </router-link>

                <router-link to="/promotions" class="dropdown-menu-link" @click="isUserDropdownOpen = false">
                  <i class="bi bi-gift"></i>
                  <span>Ưu đãi & Điểm thưởng</span>
                </router-link>
              </div>

              <div class="p-1.5 border-top-custom">
                <button
                  type="button"
                  class="dropdown-menu-link text-danger w-100 border-0 bg-transparent text-start"
                  @click="handleLogout"
                >
                  <i class="bi bi-box-arrow-right"></i>
                  <span>Đăng xuất</span>
                </button>
              </div>
            </div>
          </div>
        </template>

        <!-- 3.3. Mobile Menu Toggle Button (d-xl-none) -->
        <button
          type="button"
          class="btn btn-icon-circle d-xl-none ms-1"
          @click="toggleMobileMenu"
          title="Menu điều hướng"
        >
          <i class="bi" :class="isMobileMenuOpen ? 'bi-x-lg' : 'bi-list'"></i>
        </button>
      </div>
    </div>

    <!-- 4. Mobile Navigation Drawer / Dropdown -->
    <div v-if="isMobileMenuOpen" class="mobile-nav-panel border-top d-xl-none bg-white shadow-sm px-3 py-3">
      <div class="d-flex flex-column gap-2">
        <router-link to="/rooms" class="mobile-nav-link" @click="isMobileMenuOpen = false">
          <i class="bi bi-bed me-2 text-teal"></i> Phòng nghỉ & Giá tốt
        </router-link>

        <!-- <router-link to="/tien-ich" class="mobile-nav-link" @click="isMobileMenuOpen = false">
          <i class="bi bi-stars me-2 text-teal"></i> Tiện ích & Trải nghiệm
        </router-link> -->

        <router-link to="/promotions" class="mobile-nav-link" @click="isMobileMenuOpen = false">
          <i class="bi bi-gift me-2 text-teal"></i> Ưu đãi & Khuyến mãi
        </router-link>

        <!-- Khi đã đăng nhập (Khách hàng) -->
        <template v-if="hasToken && isCustomer">
          <hr class="my-1 border-secondary-subtle" />
          <router-link to="/booking" class="mobile-nav-link" @click="isMobileMenuOpen = false">
            <i class="bi bi-calendar-check me-2 text-teal"></i> Đặt phòng
          </router-link>

          <router-link to="/my-bookings" class="mobile-nav-link" @click="isMobileMenuOpen = false">
            <i class="bi bi-journal-text me-2 text-teal"></i> Lịch sử đặt phòng
          </router-link>

          <router-link to="/services" class="mobile-nav-link" @click="isMobileMenuOpen = false">
            <i class="bi bi-cup-hot me-2 text-teal"></i> Dịch vụ phòng
          </router-link>

          <router-link to="/reviews" class="mobile-nav-link" @click="isMobileMenuOpen = false">
            <i class="bi bi-star me-2 text-teal"></i> Đánh giá
          </router-link>

          <router-link to="/profile" class="mobile-nav-link" @click="isMobileMenuOpen = false">
            <i class="bi bi-person me-2 text-teal"></i> Hồ sơ cá nhân
          </router-link>
        </template>
      </div>
    </div>
  </header>
</template>

<script setup>
import { ref, computed, onMounted, onUnmounted, watch } from 'vue'
import { useRouter, useRoute } from 'vue-router'

const router = useRouter()
const route = useRoute()

const hasToken = ref(false)
const user = ref(null)
const isUserDropdownOpen = ref(false)
const isMobileMenuOpen = ref(false)

const syncUserState = () => {
  const token = localStorage.getItem('access_token')
  hasToken.value = !!token

  const userStr = localStorage.getItem('user')
  if (userStr) {
    try {
      user.value = JSON.parse(userStr)
    } catch {
      user.value = null
    }
  } else {
    user.value = null
  }
}

// User computed properties
const userName = computed(() => {
  return user.value?.hoTen || user.value?.tenDangNhap || 'Khách hàng'
})

const userEmail = computed(() => {
  return user.value?.email || 'khachhang@hotel.vn'
})

const userRole = computed(() => {
  return (user.value?.vaiTro || localStorage.getItem('vaiTro') || 'Khách hàng').trim()
})

const isCustomer = computed(() => {
  const role = userRole.value.toLowerCase()
  return !role || role === 'khách hàng' || role === 'customer'
})

const isStaffOrAdmin = computed(() => {
  const role = userRole.value.toLowerCase()
  return ['quản lý', 'admin', 'lễ tân', 'buồng phòng', 'receptionist', 'housekeeping'].includes(role)
})

const staffPortalPath = computed(() => {
  const role = userRole.value.toLowerCase()
  if (role === 'quản lý' || role === 'admin') return '/admin/dashboard'
  if (role === 'lễ tân' || role === 'receptionist') return '/receptionist/front-desk'
  if (role === 'buồng phòng' || role === 'housekeeping') return '/housekeeping'
  return '/admin/dashboard'
})

const staffPortalLabel = computed(() => {
  const role = userRole.value.toLowerCase()
  if (role === 'quản lý' || role === 'admin') return 'Trang Quản trị PMS'
  if (role === 'lễ tân' || role === 'receptionist') return 'Bàn làm việc Lễ tân'
  if (role === 'buồng phòng' || role === 'housekeeping') return 'Nghiệp vụ Buồng phòng'
  return 'Quản trị'
})

const userInitials = computed(() => {
  const name = userName.value.trim()
  if (!name) return 'KH'
  const words = name.split(/\s+/).filter(Boolean)
  if (words.length >= 2) {
    return (words[0][0] + words[words.length - 1][0]).toUpperCase()
  }
  return name.slice(0, 2).toUpperCase()
})

const toggleUserDropdown = () => {
  isUserDropdownOpen.value = !isUserDropdownOpen.value
}

const toggleMobileMenu = () => {
  isMobileMenuOpen.value = !isMobileMenuOpen.value
}

const handleClickOutside = (e) => {
  if (!e.target.closest('.user-dropdown-container')) {
    isUserDropdownOpen.value = false
  }
}

const handleLogout = () => {
  localStorage.removeItem('access_token')
  localStorage.removeItem('user')
  localStorage.removeItem('vaiTro')
  syncUserState()
  isUserDropdownOpen.value = false
  isMobileMenuOpen.value = false
  router.push('/dang-nhap')
}

onMounted(() => {
  syncUserState()
  document.addEventListener('click', handleClickOutside)
  window.addEventListener('storage', syncUserState)
})

onUnmounted(() => {
  document.removeEventListener('click', handleClickOutside)
  window.removeEventListener('storage', syncUserState)
})

watch(() => route.path, () => {
  syncUserState()
  isUserDropdownOpen.value = false
  isMobileMenuOpen.value = false
})
</script>

<style scoped>
.guest-header {
  height: 76px;
  border-color: #EAE8E1 !important;
  z-index: 1030;
}

.text-main-dark {
  color: #172620;
}

.text-secondary-custom {
  color: #7A857F;
}

.text-teal {
  color: #0F766E !important;
}

.bg-teal {
  background-color: #0F766E !important;
}

.bg-teal-subtle {
  background-color: rgba(15, 118, 110, 0.1) !important;
}

.border-teal-subtle {
  border-color: rgba(15, 118, 110, 0.25) !important;
}

.bg-cream {
  background-color: #FAF9F5;
}

.border-bottom-custom {
  border-bottom: 1px solid #EAE8E1;
}

.border-top-custom {
  border-top: 1px solid #EAE8E1;
}

/* Brand Logo Box */
.brand-logo-box {
  width: 42px;
  height: 42px;
  background-color: #EAF3EE;
  color: #1E5E49;
  border-radius: 12px;
  font-size: 1.25rem;
}

/* Navigation Tabs */
.nav-tab-item {
  display: inline-flex;
  align-items: center;
  gap: 8px;
  height: 76px;
  color: #5C6862;
  text-decoration: none !important;
  font-size: 0.9rem;
  font-weight: 500;
  border-bottom: 3px solid transparent;
  padding: 0 4px;
  transition: all 0.2s ease;
}

.nav-tab-item i {
  font-size: 1.05rem;
}

.nav-tab-item:hover {
  color: #0F766E;
}

.nav-tab-item.router-link-active,
.nav-tab-item.router-link-exact-active {
  color: #0F766E !important;
  font-weight: 700;
  border-bottom-color: #0F766E;
}

/* Action Buttons */
.btn-teal {
  background-color: #0F766E;
  border-color: #0F766E;
  transition: all 0.2s ease;
}

.btn-teal:hover {
  background-color: #0c625c;
  border-color: #0c625c;
}

.btn-outline-teal {
  color: #0F766E;
  border-color: #0F766E;
  background-color: transparent;
  transition: all 0.2s ease;
}

.btn-outline-teal:hover {
  background-color: #0F766E;
  color: #ffffff;
}

.btn-portal {
  background-color: #EAF3EE;
  color: #1E5E49;
  border: 1px solid rgba(30, 94, 73, 0.2);
  transition: all 0.2s ease;
}

.btn-portal:hover {
  background-color: #DCECE4;
}

/* Profile Pill */
.user-profile-pill {
  padding: 4px 12px 4px 6px;
  border-radius: 9999px;
  background-color: #FAF9F5;
  border: 1px solid #E2E0D8;
  cursor: pointer;
  transition: all 0.2s ease;
}

.user-profile-pill:hover {
  background-color: #F3F1E9;
}

.user-avatar {
  width: 34px;
  height: 34px;
  border-radius: 50%;
  background: linear-gradient(135deg, #0F766E, #1E3A5F);
  color: #ffffff;
  font-size: 0.8rem;
  font-weight: 700;
  display: flex;
  align-items: center;
  justify-content: center;
  flex-shrink: 0;
}

.chevron-icon {
  font-size: 0.75rem;
  transition: transform 0.2s ease;
}

.rotate-180 {
  transform: rotate(180deg);
}

/* Dropdown Menu */
.custom-dropdown.user-dropdown {
  position: absolute;
  top: calc(100% + 8px);
  right: 0;
  width: 250px;
  background: #ffffff;
  border: 1px solid #EAE8E1;
  border-radius: 16px;
  z-index: 1050;
  animation: fadeIn 0.15s ease-out;
}

.dropdown-menu-link {
  display: flex;
  align-items: center;
  gap: 10px;
  padding: 8px 12px;
  color: #172620;
  border-radius: 8px;
  text-decoration: none !important;
  font-size: 0.85rem;
  font-weight: 500;
  transition: all 0.15s ease;
}

.dropdown-menu-link:hover {
  background-color: #FAF9F5;
  color: #0F766E;
}

.dropdown-menu-link i {
  font-size: 1rem;
  color: #7A857F;
}

.dropdown-menu-link:hover i {
  color: #0F766E;
}

/* Mobile Icon Circle */
.btn-icon-circle {
  width: 40px;
  height: 40px;
  border-radius: 50%;
  background-color: #FAF9F5;
  border: 1px solid #E2E0D8;
  color: #172620;
  display: flex;
  align-items: center;
  justify-content: center;
  font-size: 1.2rem;
}

.mobile-nav-panel {
  animation: slideDown 0.2s ease-out;
}

.mobile-nav-link {
  display: flex;
  align-items: center;
  padding: 8px 12px;
  border-radius: 8px;
  color: #172620;
  text-decoration: none !important;
  font-size: 0.9rem;
  font-weight: 500;
}

.mobile-nav-link:hover,
.mobile-nav-link.router-link-active {
  background-color: #FAF9F5;
  color: #0F766E;
  font-weight: 600;
}

@keyframes fadeIn {
  from { opacity: 0; transform: translateY(-4px); }
  to { opacity: 1; transform: translateY(0); }
}

@keyframes slideDown {
  from { opacity: 0; transform: translateY(-8px); }
  to { opacity: 1; transform: translateY(0); }
}
</style>

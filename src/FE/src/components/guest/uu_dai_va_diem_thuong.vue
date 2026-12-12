<template>
  <div class="container py-5">
    <div class="text-center mb-5">
      <span class="badge bg-teal-subtle text-teal px-3 py-2 rounded-pill fw-semibold mb-2">
        <i class="bi bi-gift-fill me-1"></i> Đặc quyền &amp; Ưu đãi
      </span>
      <h2 class="fw-bold text-navy mb-2">Ưu Đãi &amp; Khuyến Mãi Đang Áp Dụng</h2>
      <p class="text-muted mx-auto" style="max-width: 650px;">
        Khám phá các chương trình ưu đãi đang còn hiệu lực tại RoomBook Hotel và chọn áp dụng trực tiếp khi đặt phòng.
      </p>
    </div>

    <!-- Thanh tìm kiếm nhanh -->
    <div class="row justify-content-center mb-4">
      <div class="col-md-8 col-lg-6">
        <form class="input-group shadow-sm rounded-3 overflow-hidden" @submit.prevent="fetchPublicPromotions">
          <span class="input-group-text bg-white border-end-0 text-muted">
            <i class="bi bi-search"></i>
          </span>
          <input
            v-model.trim="searchKeyword"
            type="text"
            class="form-control border-start-0"
            placeholder="Tìm ưu đãi theo tên hoặc điều kiện áp dụng..."
            :disabled="isLoading"
          />
          <button type="submit" class="btn btn-teal text-white px-4 fw-semibold" :disabled="isLoading">
            Tìm ưu đãi
          </button>
        </form>
      </div>
    </div>

    <!-- Loading state -->
    <div v-if="isLoading" class="text-center py-5">
      <div class="spinner-border text-teal mb-3" role="status">
        <span class="visually-hidden">Đang tải ưu đãi...</span>
      </div>
      <div class="text-muted small">Đang nạp danh sách chương trình khuyến mãi đang áp dụng...</div>
    </div>

    <!-- Error state -->
    <div
      v-else-if="errorMessage"
      class="alert alert-danger rounded-4 p-4 d-flex flex-wrap align-items-center justify-content-between gap-3 mb-4"
      role="alert"
    >
      <div class="d-flex align-items-center gap-2">
        <i class="bi bi-exclamation-octagon-fill fs-4"></i>
        <span>{{ errorMessage }}</span>
      </div>
      <button type="button" class="btn btn-sm btn-outline-danger rounded-3" @click="fetchPublicPromotions">
        <i class="bi bi-arrow-clockwise me-1"></i>Thử lại
      </button>
    </div>

    <!-- Empty state -->
    <div v-else-if="promotions.length === 0" class="card border-0 shadow-sm rounded-4 p-5 text-center mb-5">
      <i class="bi bi-gift fs-1 text-secondary mb-2 d-block"></i>
      <h5 class="fw-bold text-navy mb-1">Hiện chưa có chương trình khuyến mãi phù hợp</h5>
      <p class="text-muted small mb-3">
        Vui lòng thử lại với từ khóa khác hoặc đặt phòng trực tiếp để nhận giá tiêu chuẩn tốt nhất.
      </p>
      <div class="d-flex justify-content-center gap-2">
        <button
          v-if="searchKeyword"
          type="button"
          class="btn btn-outline-navy btn-sm rounded-3 px-3"
          @click="resetSearch"
        >
          Xem tất cả ưu đãi
        </button>
        <router-link to="/booking" class="btn btn-teal text-white btn-sm rounded-3 px-3">
          Đặt phòng ngay
        </router-link>
      </div>
    </div>

    <!-- Danh sách khuyến mãi từ API -->
    <div v-else class="row g-4 mb-5">
      <div v-for="promo in promotions" :key="promo.id" class="col-md-6 col-lg-4">
        <div class="card h-100 border-0 shadow-sm rounded-4 p-3 bg-white promo-card">
          <div class="card-body d-flex flex-column">
            <div class="d-flex justify-content-between align-items-start gap-2 mb-3">
              <div class="rounded-3 bg-teal-subtle text-teal d-inline-flex p-3">
                <i
                  :class="
                    promo.loaiKhuyenMai === 'Phần trăm'
                      ? 'bi bi-percent fs-4'
                      : 'bi bi-cash-coin fs-4'
                  "
                ></i>
              </div>
              <span class="badge bg-teal text-white px-3 py-2 rounded-pill fw-bold">
                {{ formatDiscount(promo) }}
              </span>
            </div>

            <h5 class="fw-bold text-navy mb-2">{{ promo.tenKhuyenMai }}</h5>
            <p class="text-muted small mb-3 flex-grow-1">
              {{ promo.dieuKienApDung }}
            </p>

            <div class="bg-light rounded-3 p-2 px-3 small text-muted mb-3 border">
              <div>
                <i class="bi bi-calendar-event me-1 text-teal"></i>
                <strong>Hiệu lực:</strong> {{ formatDate(promo.ngayBatDau) }} – {{ formatDate(promo.ngayKetThuc) }}
              </div>
            </div>

            <router-link
              :to="{ path: '/booking', query: { maKhuyenMai: String(promo.id) } }"
              class="btn btn-outline-teal w-100 rounded-3 fw-semibold"
            >
              <i class="bi bi-check2-circle me-1"></i>Áp dụng đặt phòng
            </router-link>
          </div>
        </div>
      </div>
    </div>

    <!-- Booking CTA banner -->
    <div class="p-4 rounded-4 bg-navy text-white text-center shadow-sm">
      <h4 class="fw-bold mb-2">Sẵn sàng tận hưởng kỳ nghỉ mơ ước?</h4>
      <p class="text-white-50 small mb-3">
        Đặt phòng ngay hôm nay để nhận mức giá tốt nhất cùng các ưu đãi độc quyền.
      </p>
      <router-link to="/booking" class="btn btn-teal text-white rounded-3 px-4 fw-semibold">
        <i class="bi bi-calendar-check me-1"></i> Đặt phòng ngay
      </router-link>
    </div>
  </div>
</template>

<script setup>
import { ref, onMounted } from 'vue'
import axios from 'axios'

const API_BASE = import.meta.env.VITE_API_URL || 'http://127.0.0.1:8000'
const PUBLIC_PROMOTIONS_ENDPOINT = `${API_BASE}/api/v1/promotions/public`

const isLoading = ref(false)
const promotions = ref([])
const errorMessage = ref('')
const searchKeyword = ref('')

const fetchPublicPromotions = async () => {
  isLoading.value = true
  errorMessage.value = ''

  try {
    const params = {}
    if (searchKeyword.value) {
      params.keyword = searchKeyword.value
    }

    const res = await axios.get(PUBLIC_PROMOTIONS_ENDPOINT, {
      params,
      headers: { Accept: 'application/json' },
    })

    if (res.data?.success) {
      promotions.value = Array.isArray(res.data.data) ? res.data.data : []
    } else {
      errorMessage.value = 'Không thể đọc danh sách khuyến mãi từ hệ thống.'
    }
  } catch (err) {
    errorMessage.value =
      err.response?.data?.message || 'Không thể tải danh sách ưu đãi lúc này. Vui lòng thử lại.'
  } finally {
    isLoading.value = false
  }
}

const resetSearch = () => {
  searchKeyword.value = ''
  fetchPublicPromotions()
}

const formatDiscount = (promo) => {
  if (promo.loaiKhuyenMai === 'Phần trăm') {
    return `Giảm ${promo.giaTriGiam}%`
  }
  return `-${new Intl.NumberFormat('vi-VN', {
    style: 'currency',
    currency: 'VND',
    maximumFractionDigits: 0,
  }).format(promo.giaTriGiam || 0)}`
}

const formatDate = (val) => {
  if (!val) return '--/--/----'
  const d = new Date(String(val).replace(' ', 'T'))
  if (Number.isNaN(d.getTime())) return val
  return d.toLocaleDateString('vi-VN', {
    day: '2-digit',
    month: '2-digit',
    year: 'numeric',
  })
}

onMounted(() => {
  fetchPublicPromotions()
})
</script>

<style scoped>
.text-navy {
  color: #1e3a5f !important;
}

.text-teal {
  color: #0f766e !important;
}

.bg-navy {
  background-color: #1e3a5f !important;
}

.bg-teal {
  background-color: #0f766e !important;
}

.bg-teal-subtle {
  background-color: rgba(15, 118, 110, 0.12) !important;
}

.btn-teal {
  background-color: #0f766e;
  border-color: #0f766e;
}

.btn-teal:hover {
  background-color: #115e59;
  border-color: #115e59;
}

.btn-outline-teal {
  color: #0f766e;
  border-color: #0f766e;
}

.btn-outline-teal:hover {
  background-color: #0f766e;
  color: #ffffff;
}

.btn-outline-navy {
  color: #1e3a5f;
  border-color: #1e3a5f;
}

.btn-outline-navy:hover {
  background-color: #1e3a5f;
  color: #ffffff;
}

.promo-card {
  transition: transform 0.2s ease, box-shadow 0.2s ease;
}

.promo-card:hover {
  transform: translateY(-4px);
  box-shadow: 0 12px 24px rgba(30, 58, 95, 0.1) !important;
}
</style>

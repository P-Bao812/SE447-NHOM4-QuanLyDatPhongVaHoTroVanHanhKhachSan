<template>
  <div class="review-page py-4">
    <div class="container-xl">
      <!-- Breadcrumb -->
      <nav aria-label="breadcrumb" class="mb-3">
        <ol class="breadcrumb small">
          <li class="breadcrumb-item">
            <router-link to="/" class="text-decoration-none text-teal">Trang chủ</router-link>
          </li>
          <li class="breadcrumb-item">
            <router-link to="/my-bookings" class="text-decoration-none text-teal">Lịch sử đặt phòng</router-link>
          </li>
          <li class="breadcrumb-item active" aria-current="page">Đánh giá lưu trú</li>
        </ol>
      </nav>

      <!-- Page Header -->
      <div class="row align-items-center mb-4 g-3">
        <div class="col-lg-8">
          <div class="d-flex align-items-center gap-3">
            <div class="header-icon-box bg-teal-subtle text-teal rounded-3 d-flex align-items-center justify-content-center shadow-sm">
              <i class="bi bi-star-half fs-3"></i>
            </div>
            <div>
              <h2 class="fw-bold text-navy mb-1">Đánh Giá Trải Nghiệm Lưu Trú</h2>
              <p class="text-muted mb-0 small">
                Chia sẻ ý kiến đánh giá về chất lượng phòng và dịch vụ sau kỳ nghỉ tại RoomBook Resort.
              </p>
            </div>
          </div>
        </div>

        <div class="col-lg-4 text-lg-end">
          <button
            class="btn btn-outline-navy btn-sm rounded-pill px-3 py-2 fw-medium d-inline-flex align-items-center gap-2"
            @click="fetchEligibleStays"
            :disabled="isLoading"
          >
            <i class="bi bi-arrow-clockwise" :class="{ 'spin-animation': isLoading }"></i>
            <span>Làm mới danh sách</span>
          </button>
        </div>
      </div>

      <!-- Policy Info Notice (BR07.6, BR07.7) -->
      <div class="alert alert-info border-0 shadow-sm rounded-3 py-2.5 px-3 mb-4 d-flex align-items-center gap-3">
        <i class="bi bi-info-circle-fill text-info fs-5 flex-shrink-0"></i>
        <div class="small">
          <strong>Quy định đánh giá:</strong> Mỗi đơn đặt phòng chỉ được gửi đánh giá một lần sau khi hoàn tất thủ tục trả phòng.
          Đánh giá sau khi gửi là <strong>bất biến</strong> và không thể chỉnh sửa hoặc xóa.
        </div>
      </div>

      <!-- Global Alert Messages -->
      <div v-if="successMessage" class="alert alert-success alert-dismissible fade show border-0 shadow-sm rounded-3 mb-4 d-flex align-items-center gap-2" role="alert">
        <i class="bi bi-check-circle-fill fs-5 flex-shrink-0"></i>
        <div class="flex-grow-1">{{ successMessage }}</div>
        <button type="button" class="btn-close" @click="successMessage = ''" aria-label="Close"></button>
      </div>

      <div v-if="errorMessage" class="alert alert-danger alert-dismissible fade show border-0 shadow-sm rounded-3 mb-4 d-flex align-items-center gap-2" role="alert">
        <i class="bi bi-exclamation-triangle-fill fs-5 flex-shrink-0"></i>
        <div class="flex-grow-1">{{ errorMessage }}</div>
        <button type="button" class="btn-close" @click="errorMessage = ''" aria-label="Close"></button>
      </div>

      <!-- Main Content -->
      <!-- 1. Loading State -->
      <div v-if="isLoading" class="card border-0 shadow-sm rounded-4 py-5 text-center my-3">
        <div class="card-body">
          <div class="spinner-border text-teal mb-3" role="status" style="width: 2.75rem; height: 2.75rem;">
            <span class="visually-hidden">Đang tải...</span>
          </div>
          <h5 class="fw-semibold text-navy">Đang tải danh sách đợt lưu trú đủ điều kiện...</h5>
          <p class="text-muted small mb-0">Hệ thống đang kiểm tra các kỳ nghỉ đã hoàn tất của bạn.</p>
        </div>
      </div>

      <!-- 2. Empty State -->
      <div v-else-if="eligibleStays.length === 0" class="card border-0 shadow-sm rounded-4 text-center py-5 my-3">
        <div class="card-body px-4">
          <div class="empty-icon-wrap mx-auto mb-3 bg-light rounded-circle d-flex align-items-center justify-content-center text-muted">
            <i class="bi bi-chat-square-heart fs-1 text-teal"></i>
          </div>
          <h5 class="fw-bold text-navy mb-2">Chưa có đợt lưu trú nào cần đánh giá</h5>
          <p class="text-muted mx-auto mb-4" style="max-width: 520px; font-size: 0.95rem;">
            Chỉ những đợt lưu trú đã hoàn tất (trả phòng) và chưa từng được gửi đánh giá mới hiển thị tại đây.
            Nếu bạn vừa trả phòng, vui lòng đợi trong giây lát hoặc làm mới danh sách.
          </p>
          <div class="d-flex justify-content-center gap-2 flex-wrap">
            <button class="btn btn-teal rounded-pill px-4 py-2 fw-medium shadow-sm" @click="fetchEligibleStays">
              <i class="bi bi-arrow-repeat me-1"></i> Tải lại danh sách
            </button>
            <router-link to="/my-bookings" class="btn btn-outline-navy rounded-pill px-4 py-2 fw-medium">
              <i class="bi bi-journal-text me-1"></i> Lịch sử đặt phòng
            </router-link>
            <router-link to="/rooms" class="btn btn-outline-secondary rounded-pill px-4 py-2 fw-medium">
              <i class="bi bi-calendar-plus me-1"></i> Khám phá phòng nghỉ
            </router-link>
          </div>
        </div>
      </div>

      <!-- 3. Eligible Stays Grid -->
      <div v-else>
        <div class="d-flex align-items-center justify-content-between mb-3">
          <h6 class="fw-bold text-navy mb-0 text-uppercase small" style="letter-spacing: 0.5px;">
            Đợt lưu trú sẵn sàng đánh giá ({{ eligibleStays.length }})
          </h6>
          <span class="text-muted small">Chọn một đợt lưu trú để gửi cảm nhận của bạn</span>
        </div>

        <div class="row g-3">
          <div
            v-for="stay in eligibleStays"
            :key="stay.maLuuTru"
            class="col-md-6 col-lg-4"
          >
            <div class="card stay-card h-100 border-0 shadow-sm rounded-4 transition-hover">
              <div class="card-body p-4 d-flex flex-column justify-content-between">
                <div>
                  <!-- Stay Badge & Booking Code -->
                  <div class="d-flex align-items-center justify-content-between mb-3">
                    <span class="badge bg-teal-subtle text-teal px-3 py-1.5 rounded-pill fw-semibold font-monospace">
                      #DP{{ stay.maDatPhong }}
                    </span>
                    <span class="badge bg-success-subtle text-success px-2.5 py-1.5 rounded-pill small fw-medium">
                      <i class="bi bi-check2-circle me-1"></i> Đã hoàn tất
                    </span>
                  </div>

                  <!-- Room & Type Info -->
                  <h5 class="fw-bold text-navy mb-1 text-truncate" :title="stay.tenPhong">
                    {{ stay.tenPhong || 'Phòng nghỉ' }}
                  </h5>
                  <div class="text-teal fw-medium small mb-3">
                    <i class="bi bi-door-open me-1"></i>
                    {{ stay.tenLoaiPhong || 'Tiêu chuẩn Resort' }}
                  </div>

                  <!-- Stay Details -->
                  <div class="stay-meta-box p-3 rounded-3 bg-light mb-3 small">
                    <div class="d-flex align-items-center justify-content-between mb-2">
                      <span class="text-muted"><i class="bi bi-calendar-check me-1.5"></i>Nhận phòng:</span>
                      <span class="fw-semibold text-navy">{{ formatDateTime(stay.thoiGianNhan || stay.ngayNhanPhong) }}</span>
                    </div>
                    <div class="d-flex align-items-center justify-content-between">
                      <span class="text-muted"><i class="bi bi-calendar-x me-1.5"></i>Trả phòng:</span>
                      <span class="fw-semibold text-navy">{{ formatDateTime(stay.thoiGianTra || stay.ngayTraPhong) }}</span>
                    </div>
                  </div>
                </div>

                <!-- Action Button -->
                <button
                  class="btn btn-navy w-100 rounded-pill py-2.5 fw-semibold d-flex align-items-center justify-content-center gap-2 shadow-sm"
                  @click="openReviewModal(stay)"
                >
                  <i class="bi bi-pencil-square"></i>
                  <span>Gửi đánh giá</span>
                </button>
              </div>
            </div>
          </div>
        </div>
      </div>

      <!-- Review Form Modal -->
      <div
        v-if="showModal"
        class="modal fade show d-block review-modal-backdrop"
        tabindex="-1"
        role="dialog"
        aria-modal="true"
        @click.self="cancelReview"
      >
        <div class="modal-dialog modal-dialog-centered modal-lg">
          <div class="modal-content border-0 shadow-lg rounded-4 overflow-hidden">
            <!-- Modal Header -->
            <div class="modal-header bg-navy text-white px-4 py-3 border-0">
              <div class="d-flex align-items-center gap-2">
                <i class="bi bi-stars text-warning fs-4"></i>
                <div>
                  <h5 class="modal-title fw-bold mb-0">Gửi Đánh Giá Đợt Lưu Trú</h5>
                  <small class="text-white-50">
                    Phòng {{ currentStay?.tenPhong }} · Đơn đặt phòng #DP{{ currentStay?.maDatPhong }}
                  </small>
                </div>
              </div>
              <button
                type="button"
                class="btn-close btn-close-white"
                @click="cancelReview"
                :disabled="isSubmitting"
                aria-label="Close"
              ></button>
            </div>

            <!-- Modal Body -->
            <div class="modal-body p-4">
              <!-- Selected Stay Overview -->
              <div class="card bg-light border-0 rounded-3 p-3 mb-4">
                <div class="row g-2 small">
                  <div class="col-sm-6">
                    <span class="text-muted">Loại phòng: </span>
                    <strong class="text-navy">{{ currentStay?.tenLoaiPhong }}</strong>
                  </div>
                  <div class="col-sm-6">
                    <span class="text-muted">Mã đợt lưu trú: </span>
                    <strong class="text-navy">#LT{{ currentStay?.maLuuTru }}</strong>
                  </div>
                  <div class="col-sm-6">
                    <span class="text-muted">Thời gian nhận: </span>
                    <span class="text-navy fw-medium">{{ formatDateTime(currentStay?.thoiGianNhan || currentStay?.ngayNhanPhong) }}</span>
                  </div>
                  <div class="col-sm-6">
                    <span class="text-muted">Thời gian trả: </span>
                    <span class="text-navy fw-medium">{{ formatDateTime(currentStay?.thoiGianTra || currentStay?.ngayTraPhong) }}</span>
                  </div>
                </div>
              </div>

              <!-- Form Error Alert -->
              <div v-if="formErrorMessage" class="alert alert-danger border-0 shadow-sm rounded-3 py-2 px-3 mb-3 small d-flex align-items-center gap-2">
                <i class="bi bi-exclamation-triangle-fill fs-5 flex-shrink-0"></i>
                <div>{{ formErrorMessage }}</div>
              </div>

              <!-- 1. Star Rating Section -->
              <div class="mb-4 text-center">
                <label class="form-label fw-bold text-navy mb-2 d-block">
                  Mức độ hài lòng của bạn <span class="text-danger">*</span>
                </label>
                <div class="star-rating-box d-inline-flex align-items-center gap-2 py-2 px-3 rounded-pill bg-light">
                  <button
                    v-for="star in 5"
                    :key="star"
                    type="button"
                    class="btn btn-link p-0 border-0 star-btn"
                    @click="setRating(star)"
                    @mouseover="hoverRating = star"
                    @mouseleave="hoverRating = 0"
                    :disabled="isSubmitting"
                    :title="`${star} sao - ${ratingLabels[star]}`"
                  >
                    <i
                      class="bi fs-2"
                      :class="(hoverRating || formData.diemDanhGia) >= star ? 'bi-star-fill text-warning' : 'bi-star text-muted opacity-50'"
                    ></i>
                  </button>
                </div>
                <div class="mt-2 fw-semibold text-teal" style="min-height: 1.5rem;">
                  {{ ratingLabelText }}
                </div>
                <div v-if="formErrors.diemDanhGia" class="text-danger small mt-1">
                  {{ formErrors.diemDanhGia }}
                </div>
              </div>

              <!-- 2. Comment Section -->
              <div class="mb-3">
                <div class="d-flex align-items-center justify-content-between mb-1.5">
                  <label for="reviewContent" class="form-label fw-semibold text-navy mb-0">
                    Nhận xét trải nghiệm (Tùy chọn)
                  </label>
                  <span
                    class="badge rounded-pill small"
                    :class="formData.noiDung.length > 50 ? 'bg-danger text-white' : 'bg-light text-muted border'"
                  >
                    {{ formData.noiDung.length }} / 50 ký tự
                  </span>
                </div>
                <textarea
                  id="reviewContent"
                  v-model="formData.noiDung"
                  class="form-control rounded-3"
                  :class="{ 'is-invalid': formErrors.noiDung || formData.noiDung.length > 50 }"
                  rows="3"
                  maxlength="50"
                  placeholder="Chia sẻ ngắn gọn cảm nhận về phòng nghỉ, dịch vụ, nhân viên..."
                  :disabled="isSubmitting"
                ></textarea>
                <div v-if="formErrors.noiDung" class="invalid-feedback">
                  {{ formErrors.noiDung }}
                </div>
                <div class="form-text small text-muted mt-1">
                  Tối đa 50 ký tự theo quy định hệ thống. Bạn có thể để trống nếu chỉ muốn chấm điểm sao.
                </div>
              </div>

              <!-- Warning regarding Immutability -->
              <div class="alert alert-warning border-0 rounded-3 py-2 px-3 small mb-0 d-flex align-items-center gap-2">
                <i class="bi bi-shield-exclamation text-warning fs-5 flex-shrink-0"></i>
                <div class="text-dark">
                  Đánh giá sau khi gửi sẽ được lưu vĩnh viễn và không thể chỉnh sửa hoặc xóa.
                </div>
              </div>
            </div>

            <!-- Modal Footer -->
            <div class="modal-footer bg-light px-4 py-3 border-0 d-flex justify-content-end gap-2">
              <button
                type="button"
                class="btn btn-outline-secondary rounded-pill px-4 py-2 fw-medium"
                @click="cancelReview"
                :disabled="isSubmitting"
              >
                Hủy bỏ
              </button>
              <button
                type="button"
                class="btn btn-navy rounded-pill px-4 py-2 fw-semibold d-inline-flex align-items-center gap-2 shadow-sm"
                @click="submitReview"
                :disabled="isSubmitting || !isFormValid"
              >
                <span v-if="isSubmitting" class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>
                <i v-else class="bi bi-send-check"></i>
                <span>{{ isSubmitting ? 'Đang gửi...' : 'Xác nhận gửi đánh giá' }}</span>
              </button>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, reactive, computed, onMounted } from 'vue'
import { useRouter } from 'vue-router'
import axios from 'axios'

const router = useRouter()

// Trạng thái tải dữ liệu và gửi form
const isLoading = ref(false)
const isSubmitting = ref(false)

// Dữ liệu đợt lưu trú
const eligibleStays = ref([])
const currentStay = ref(null)
const showModal = ref(false)

// Thông báo hệ thống
const successMessage = ref('')
const errorMessage = ref('')
const formErrorMessage = ref('')

// Dữ liệu form đánh giá
const formData = reactive({
  maLuuTru: null,
  diemDanhGia: 0,
  noiDung: '',
})

const hoverRating = ref(0)
const formErrors = reactive({
  diemDanhGia: '',
  noiDung: '',
})

// Nhãn mô tả điểm số sao (1 -> 5)
const ratingLabels = {
  1: 'Rất không hài lòng',
  2: 'Chưa hài lòng',
  3: 'Bình thường',
  4: 'Hài lòng',
  5: 'Tuyệt vời',
}

const ratingLabelText = computed(() => {
  const current = hoverRating.value || formData.diemDanhGia
  return current && ratingLabels[current] ? `${current} sao - ${ratingLabels[current]}` : 'Nhấp để chọn số sao (1 đến 5)'
})

const isFormValid = computed(() => {
  return (
    formData.diemDanhGia >= 1 &&
    formData.diemDanhGia <= 5 &&
    formData.noiDung.length <= 50
  )
})

/**
 * Format ngày giờ hiển thị thân thiện (DD/MM/YYYY HH:mm)
 */
const formatDateTime = (dateStr) => {
  if (!dateStr) return '---'
  try {
    const d = new Date(dateStr)
    if (isNaN(d.getTime())) return dateStr
    const day = String(d.getDate()).padStart(2, '0')
    const month = String(d.getMonth() + 1).padStart(2, '0')
    const year = d.getFullYear()
    const hours = String(d.getHours()).padStart(2, '0')
    const minutes = String(d.getMinutes()).padStart(2, '0')
    return `${day}/${month}/${year} ${hours}:${minutes}`
  } catch {
    return dateStr
  }
}

/**
 * Lấy Bearer Token từ localStorage
 */
const getAuthHeaders = () => {
  const token = localStorage.getItem('access_token')
  return {
    headers: {
      Authorization: `Bearer ${token}`,
      Accept: 'application/json',
    },
  }
}

/**
 * Tải danh sách đợt lưu trú đủ điều kiện đánh giá (UC26)
 */
const fetchEligibleStays = async () => {
  isLoading.value = true
  errorMessage.value = ''

  try {
    const response = await axios.get('/api/v1/reviews/eligible-stays', getAuthHeaders())
    if (response.data && response.data.success) {
      eligibleStays.value = Array.isArray(response.data.data) ? response.data.data : []
    } else {
      eligibleStays.value = []
    }
  } catch (error) {
    handleApiError(error, 'Không thể tải danh sách đợt lưu trú đủ điều kiện đánh giá.')
  } finally {
    isLoading.value = false
  }
}

/**
 * Mở modal gửi đánh giá cho đợt lưu trú được chọn
 */
const openReviewModal = (stay) => {
  currentStay.value = stay
  formData.maLuuTru = stay.maLuuTru
  formData.diemDanhGia = 0
  formData.noiDung = ''
  hoverRating.value = 0
  formErrors.diemDanhGia = ''
  formErrors.noiDung = ''
  formErrorMessage.value = ''
  showModal.value = true
}

/**
 * Đặt số sao đánh giá
 */
const setRating = (star) => {
  formData.diemDanhGia = star
  formErrors.diemDanhGia = ''
}

/**
 * Hủy bỏ thao tác gửi đánh giá
 */
const cancelReview = () => {
  if (isSubmitting.value) return
  showModal.value = false
  currentStay.value = null
  formData.maLuuTru = null
  formData.diemDanhGia = 0
  formData.noiDung = ''
  hoverRating.value = 0
  formErrors.diemDanhGia = ''
  formErrors.noiDung = ''
  formErrorMessage.value = ''
}

/**
 * Kiểm tra dữ liệu đầu vào phía Client
 */
const validateForm = () => {
  let valid = true
  formErrors.diemDanhGia = ''
  formErrors.noiDung = ''
  formErrorMessage.value = ''

  if (!formData.diemDanhGia || formData.diemDanhGia < 1 || formData.diemDanhGia > 5) {
    formErrors.diemDanhGia = 'Vui lòng chọn mức điểm đánh giá từ 1 đến 5 sao.'
    valid = false
  }

  if (formData.noiDung && formData.noiDung.length > 50) {
    formErrors.noiDung = 'Nội dung nhận xét không được vượt quá 50 ký tự.'
    valid = false
  }

  return valid
}

/**
 * Gửi đánh giá lên máy chủ (UC26)
 */
const submitReview = async () => {
  if (!validateForm()) return

  isSubmitting.value = true
  formErrorMessage.value = ''

  try {
    const payload = {
      maLuuTru: formData.maLuuTru,
      diemDanhGia: formData.diemDanhGia,
      noiDung: formData.noiDung ? formData.noiDung.trim() : '',
    }

    const response = await axios.post('/api/v1/reviews', payload, getAuthHeaders())

    if (response.data && response.data.success) {
      const stayDone = currentStay.value
      successMessage.value = response.data.message || 'Gửi đánh giá thành công. Cảm ơn bạn đã đóng góp ý kiến!'

      // Loại bỏ đợt lưu trú (và các lưu trú cùng booking nếu có) khỏi danh sách
      if (stayDone) {
        eligibleStays.value = eligibleStays.value.filter(
          (s) => s.maDatPhong !== stayDone.maDatPhong && s.maLuuTru !== stayDone.maLuuTru
        )
      }

      showModal.value = false
      currentStay.value = null
      formData.maLuuTru = null
      formData.diemDanhGia = 0
      formData.noiDung = ''
    }
  } catch (error) {
    handleFormSubmitError(error)
  } finally {
    isSubmitting.value = false
  }
}

/**
 * Xử lý lỗi khi submit form
 */
const handleFormSubmitError = (error) => {
  if (!error.response) {
    formErrorMessage.value = 'Không thể kết nối đến máy chủ. Vui lòng kiểm tra lại kết nối mạng.'
    return
  }

  const { status, data } = error.response
  const serverMsg = data?.message || ''

  switch (status) {
    case 401:
      localStorage.removeItem('access_token')
      localStorage.removeItem('user')
      router.push({ path: '/dang-nhap', query: { redirect: '/reviews' } })
      break

    case 403:
      formErrorMessage.value = serverMsg || 'Bạn không có quyền thực hiện đánh giá. Chức năng chỉ dành cho Khách hàng.'
      break

    case 404:
      formErrorMessage.value = serverMsg || 'Đợt lưu trú không tồn tại hoặc không thuộc quyền sở hữu của bạn.'
      // Tải lại danh sách để đồng bộ trạng thái
      fetchEligibleStays()
      break

    case 409:
      formErrorMessage.value = serverMsg || 'Đợt lưu trú chưa hoàn tất hoặc đơn đặt phòng này đã được đánh giá trước đó.'
      // Loại bỏ khỏi danh sách và reload
      fetchEligibleStays()
      break

    case 422:
      if (data?.errors) {
        if (data.errors.diemDanhGia) {
          formErrors.diemDanhGia = data.errors.diemDanhGia[0]
        }
        if (data.errors.noiDung) {
          formErrors.noiDung = data.errors.noiDung[0]
        }
      }
      formErrorMessage.value = serverMsg || 'Dữ liệu không hợp lệ. Vui lòng kiểm tra lại các trường thông tin.'
      break

    case 500:
    default:
      formErrorMessage.value = serverMsg || 'Đã có lỗi xảy ra trên hệ thống. Vui lòng thử lại sau.'
      break
  }
}

/**
 * Xử lý lỗi chung khi gọi API danh sách
 */
const handleApiError = (error, defaultMsg) => {
  if (!error.response) {
    errorMessage.value = 'Không thể kết nối đến máy chủ. Vui lòng kiểm tra lại mạng.'
    return
  }

  const { status, data } = error.response
  const serverMsg = data?.message || ''

  switch (status) {
    case 401:
      localStorage.removeItem('access_token')
      localStorage.removeItem('user')
      router.push({ path: '/dang-nhap', query: { redirect: '/reviews' } })
      break

    case 403:
      errorMessage.value = serverMsg || 'Bạn không có quyền truy cập chức năng này. Chức năng chỉ dành cho Khách hàng.'
      break

    case 404:
      errorMessage.value = serverMsg || 'Tài nguyên không tìm thấy.'
      break

    case 500:
    default:
      errorMessage.value = serverMsg || defaultMsg || 'Đã có lỗi xảy ra trên hệ thống. Vui lòng thử lại sau.'
      break
  }
}

onMounted(() => {
  fetchEligibleStays()
})
</script>

<style scoped>
/* Design Tokens */
.text-navy {
  color: #1e3a5f;
}

.bg-navy {
  background-color: #1e3a5f;
}

.btn-navy {
  background-color: #1e3a5f;
  color: #ffffff;
  border: 1px solid #1e3a5f;
  transition: all 0.2s ease-in-out;
}

.btn-navy:hover:not(:disabled) {
  background-color: #152943;
  color: #ffffff;
  border-color: #152943;
  transform: translateY(-1px);
}

.btn-outline-navy {
  color: #1e3a5f;
  border-color: #1e3a5f;
  background-color: transparent;
  transition: all 0.2s ease-in-out;
}

.btn-outline-navy:hover:not(:disabled) {
  background-color: #1e3a5f;
  color: #ffffff;
}

.text-teal {
  color: #0f766e;
}

.bg-teal-subtle {
  background-color: #ccfbf1;
}

.btn-teal {
  background-color: #0f766e;
  color: #ffffff;
  border: 1px solid #0f766e;
  transition: all 0.2s ease-in-out;
}

.btn-teal:hover:not(:disabled) {
  background-color: #0d635c;
  color: #ffffff;
  border-color: #0d635c;
  transform: translateY(-1px);
}

.review-page {
  background-color: #f8fafc;
  min-height: calc(100vh - 160px);
  font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
}

.header-icon-box {
  width: 52px;
  height: 52px;
}

.empty-icon-wrap {
  width: 80px;
  height: 80px;
}

.stay-card {
  transition: transform 0.2s ease, box-shadow 0.2s ease;
  background-color: #ffffff;
}

.stay-card:hover {
  transform: translateY(-3px);
  box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.08), 0 8px 10px -6px rgba(0, 0, 0, 0.04) !important;
}

.stay-meta-box {
  border: 1px solid #e2e8f0;
}

.star-rating-box {
  border: 1px solid #e2e8f0;
}

.star-btn {
  text-decoration: none;
  cursor: pointer;
  transition: transform 0.15s ease;
}

.star-btn:hover:not(:disabled) {
  transform: scale(1.15);
}

.review-modal-backdrop {
  background-color: rgba(15, 23, 42, 0.65);
  backdrop-filter: blur(4px);
}

.spin-animation {
  animation: spin 1s linear infinite;
}

@keyframes spin {
  100% {
    transform: rotate(360deg);
  }
}
</style>

<template>
  <div class="guest-home">
    <!-- 1. Hero Section với Banner sang trọng & Khung tìm kiếm phòng nhanh -->
    <section class="hero-section text-white position-relative py-5">
      <div class="container py-4 position-relative" style="z-index: 2;">
        <div class="row align-items-center mb-4">
          <div class="col-lg-8 mx-auto text-center">
            <span
              class="badge bg-teal-subtle text-teal text-uppercase px-3 py-1.5 rounded-pill mb-3 fw-bold tracking-wider">
              <i class="bi bi-geo-alt-fill me-1"></i> Hội An, Việt Nam
            </span>
            <h1 class="display-4 fw-bold mb-3 text-white hero-title">
              RoomBook Hotel & Resort
            </h1>
            <p class="lead text-white-50 mb-0">
              Kỳ nghỉ trọn vẹn và đẳng cấp quốc tế bên bờ di sản văn hóa thế giới.
            </p>
          </div>
        </div>

        <!-- Khung tìm kiếm phòng nhanh (Hero Search Box) -->
        <div class="card border-0 shadow-lg rounded-4 overflow-hidden bg-white text-dark mt-2 search-box-hero">
          <div class="card-body p-3 p-lg-4">
            <form @submit.prevent="submitHeroSearch">
              <div class="row g-3 align-items-end">
                <!-- Ngày nhận phòng -->
                <div class="col-md-6 col-lg-3">
                  <label class="form-label small fw-bold text-navy mb-1">
                    <i class="bi bi-calendar-event me-1 text-teal"></i> Ngày nhận phòng
                  </label>
                  <input type="date" class="form-control rounded-3" v-model="heroSearch.ngayNhanPhong"
                    :min="todayDateStr" @change="onHeroDateChange" required />
                </div>

                <!-- Ngày trả phòng -->
                <div class="col-md-6 col-lg-3">
                  <label class="form-label small fw-bold text-navy mb-1">
                    <i class="bi bi-calendar-check me-1 text-teal"></i> Ngày trả phòng
                  </label>
                  <input type="date" class="form-control rounded-3" v-model="heroSearch.ngayTraPhong"
                    :min="heroMinCheckoutStr" @change="onHeroDateChange" required />
                </div>

                <!-- Số lượng khách -->
                <div class="col-md-6 col-lg-2">
                  <label class="form-label small fw-bold text-navy mb-1">
                    <i class="bi bi-people-fill me-1 text-teal"></i> Số khách
                  </label>
                  <select class="form-select rounded-3" v-model.number="heroSearch.soLuongKhach">
                    <option :value="1">1 người</option>
                    <option :value="2">2 người</option>
                    <option :value="3">3 người</option>
                    <option :value="4">4 người</option>
                    <option :value="5">5+ người</option>
                  </select>
                </div>

                <!-- Loại phòng (Tùy chọn) -->
                <div class="col-md-6 col-lg-2">
                  <label class="form-label small fw-bold text-navy mb-1">
                    <i class="bi bi-door-open me-1 text-teal"></i> Loại phòng
                  </label>
                  <select class="form-select rounded-3" v-model="heroSearch.maLoaiPhong">
                    <option value="">Tất cả loại phòng</option>
                    <option v-for="t in roomTypeList" :key="t.id" :value="t.id">
                      {{ t.tenLoai }}
                    </option>
                  </select>
                </div>

                <!-- Nút tìm kiếm -->
                <div class="col-12 col-lg-2">
                  <button type="submit"
                    class="btn btn-teal text-white w-100 rounded-3 py-2 fw-semibold d-flex align-items-center justify-content-center gap-1 shadow-sm">
                    <i class="bi bi-search me-1"></i>
                    <span>Tìm phòng</span>
                  </button>
                </div>
              </div>
            </form>
          </div>
        </div>
      </div>
    </section>

    <!-- 2. Section Giới thiệu Tiện ích nổi bật -->
    <section class="py-4 bg-white border-bottom">
      <div class="container">
        <div class="row g-3 text-center">
          <div class="col-6 col-md-3">
            <div class="d-flex align-items-center justify-content-center gap-2 p-2">
              <i class="bi bi-shield-check text-teal fs-3"></i>
              <div class="text-start">
                <div class="fw-bold text-navy small">Giá tốt nhất</div>
                <div class="text-muted" style="font-size: 0.75rem;">Không phí ẩn</div>
              </div>
            </div>
          </div>
          <div class="col-6 col-md-3">
            <div class="d-flex align-items-center justify-content-center gap-2 p-2">
              <i class="bi bi-lightning-charge text-warning fs-3"></i>
              <div class="text-start">
                <div class="fw-bold text-navy small">Xác nhận tức thì</div>
                <div class="text-muted" style="font-size: 0.75rem;">Đảm bảo giữ phòng</div>
              </div>
            </div>
          </div>
          <div class="col-6 col-md-3">
            <div class="d-flex align-items-center justify-content-center gap-2 p-2">
              <i class="bi bi-wifi text-primary fs-3"></i>
              <div class="text-start">
                <div class="fw-bold text-navy small">Wi-Fi miễn phí</div>
                <div class="text-muted" style="font-size: 0.75rem;">Toàn bộ khuôn viên</div>
              </div>
            </div>
          </div>
          <div class="col-6 col-md-3">
            <div class="d-flex align-items-center justify-content-center gap-2 p-2">
              <i class="bi bi-headset text-success fs-3"></i>
              <div class="text-start">
                <div class="fw-bold text-navy small">Hỗ trợ 24/7</div>
                <div class="text-muted" style="font-size: 0.75rem;">Lễ tân tận tâm</div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- 3. Section Danh sách phòng nghỉ đang trống & nổi bật (UC03) -->
    <section class="py-5 bg-light-subtle" id="room-results-section">
      <div class="container">
        <div class="d-flex flex-wrap align-items-end justify-content-between gap-3 mb-4">
          <div>
            <span class="badge bg-teal text-white rounded-pill px-3 py-1.5 small mb-2">
              <i class="bi bi-door-closed me-1"></i> Phòng nghỉ khả dụng
            </span>
            <h2 class="fw-bold text-navy mb-1">Khám Phá Phòng Nghỉ Đang Sẵn Sàng</h2>
            <p class="text-muted mb-0 small">
              Danh sách phòng đáp ứng sức chứa và trống xuyên suốt khoảng ngày {{
                formatDateDisplay(heroSearch.ngayNhanPhong) }} ➔ {{ formatDateDisplay(heroSearch.ngayTraPhong) }}.
            </p>
          </div>

          <div class="d-flex align-items-center gap-2">
            <router-link
              :to="{ path: '/rooms', query: { ngayNhanPhong: heroSearch.ngayNhanPhong, ngayTraPhong: heroSearch.ngayTraPhong, soLuongKhach: heroSearch.soLuongKhach } }"
              class="btn btn-outline-navy rounded-3 px-3 py-2 small fw-semibold">
              <i class="bi bi-sliders me-1"></i> Bộ lọc nâng cao & phân trang
            </router-link>
          </div>
        </div>

        <!-- Trạng thái Loading -->
        <div v-if="isLoading" class="text-center py-5 my-4">
          <div class="spinner-border text-teal mb-3" role="status"></div>
          <p class="text-muted small">Đang kiểm tra tình trạng phòng trống...</p>
        </div>

        <!-- Trạng thái Empty -->
        <div v-else-if="featuredRooms.length === 0"
          class="card border-0 shadow-sm rounded-4 text-center py-5 px-4 bg-white">
          <div class="my-3">
            <i class="bi bi-calendar-x fs-1 text-muted mb-3 d-block"></i>
            <h5 class="fw-bold text-navy">Không có phòng trống trong khoảng thời gian này</h5>
            <p class="text-muted small mx-auto mb-3" style="max-width: 450px;">
              Quý khách vui lòng chọn khoảng ngày lưu trú khác hoặc xem thêm tại trang tra cứu mở rộng.
            </p>
            <router-link to="/rooms" class="btn btn-teal text-white rounded-3 px-3 py-2 small fw-semibold">
              <i class="bi bi-search me-1"></i> Mở trang tra cứu toàn bộ
            </router-link>
          </div>
        </div>

        <!-- Grid thẻ phòng -->
        <div v-else class="row row-cols-1 row-cols-md-2 row-cols-xl-3 g-4 mb-4">
          <div v-for="room in roomList" :key="room.id" class="col">
            <div class="card h-100 border-0 shadow-sm rounded-4 room-card bg-white overflow-hidden d-flex flex-column">
              <!-- Room Image / Real Image with Local Stylized Fallback (Tuân thủ BR01.3 & task rules) -->
              <div
                class="room-card-image position-relative d-flex align-items-center justify-content-center overflow-hidden">
                <img v-if="room.hinhAnh && !failedImages[room.id]" :src="room.hinhAnh" :alt="room.tenPhong"
                  class="room-actual-img w-100 h-100 object-fit-cover" @error="failedImages[room.id] = true" />
                <!-- SVG Local Illustration Pattern Fallback -->
                <svg v-else class="room-illustration-svg" viewBox="0 0 400 220" preserveAspectRatio="xMidYMid slice"
                  xmlns="http://www.w3.org/2000/svg">
                  <defs>
                    <linearGradient :id="'grad-' + room.id" x1="0%" y1="0%" x2="100%" y2="100%">
                      <stop offset="0%" stop-color="#1E3A5F" />
                      <stop offset="60%" stop-color="#0F766E" />
                      <stop offset="100%" stop-color="#115E59" />
                    </linearGradient>
                  </defs>
                  <rect width="400" height="220" :fill="'url(#grad-' + room.id + ')'" />
                  <circle cx="340" cy="50" r="80" fill="rgba(255,255,255,0.06)" />
                  <circle cx="80" cy="180" r="110" fill="rgba(255,255,255,0.04)" />
                  <!-- Biểu tượng phòng khách sạn -->
                  <path d="M160 140 L160 100 A40 40 0 0 1 240 100 L240 140 Z" fill="rgba(255,255,255,0.12)" />
                  <rect x="150" y="140" width="100" height="10" rx="3" fill="rgba(255,255,255,0.2)" />
                  <rect x="175" y="110" width="20" height="20" rx="3" fill="rgba(255,255,255,0.25)" />
                  <rect x="205" y="110" width="20" height="20" rx="3" fill="rgba(255,255,255,0.25)" />
                </svg>

                <!-- Huy hiệu tầng & trạng thái -->
                <div class="position-absolute top-0 start-0 m-3 d-flex flex-column gap-1">
                  <span class="badge bg-white text-navy shadow-sm fw-semibold px-2.5 py-1.5 rounded-pill">
                    <i class="bi bi-building me-1 text-teal"></i>Tầng {{ room.tang }}
                  </span>
                  <span class="badge bg-teal text-white shadow-sm fw-semibold px-2.5 py-1 rounded-pill">
                    <i class="bi bi-check-circle-fill me-1"></i>{{ room.trangThai || 'Còn trống' }}
                  </span>
                </div>

                <!-- Đánh giá tổng hợp sao -->
                <div class="position-absolute top-0 end-0 m-3">
                  <span
                    class="badge bg-dark bg-opacity-75 text-white shadow-sm px-2.5 py-1.5 rounded-pill d-flex align-items-center gap-1">
                    <i class="bi bi-star-fill text-warning"></i>
                    <span class="fw-bold">{{ room.danhGia?.diemTrungBinh > 0 ? room.danhGia.diemTrungBinh : '5.0'
                      }}</span>
                    <span class="opacity-75" style="font-size: 0.7rem;">
                      ({{ room.danhGia?.soLuotDanhGia || 0 }})
                    </span>
                  </span>
                </div>

                <!-- Tên phòng lớn đè trên ảnh -->
                <div class="position-absolute bottom-0 start-0 w-100 p-3 bg-gradient-dark text-white">
                  <div class="d-flex align-items-baseline justify-content-between">
                    <h4 class="fw-bold mb-0 text-white text-shadow">{{ room.tenPhong }}</h4>
                    <span class="small badge bg-white bg-opacity-25 rounded-pill px-2 py-0.5 text-white">
                      {{ room.loaiPhong?.tenLoai || 'Tiêu chuẩn' }}
                    </span>
                  </div>
                </div>
              </div>

              <!-- Nội dung chi tiết phòng -->
              <div class="card-body p-3 d-flex flex-column flex-grow-1">
                <!-- Thông tin sức chứa & loại phòng -->
                <div class="d-flex align-items-center justify-content-between mb-2">
                  <span class="text-muted small">
                    <i class="bi bi-people-fill text-teal me-1"></i>Sức chứa tối đa:
                    <strong class="text-navy">{{ room.sucChuaToiDa }} người</strong>
                  </span>
                  <span class="text-muted small">
                    <i class="bi bi-aspect-ratio text-teal me-1"></i>Phòng nghỉ cao cấp
                  </span>
                </div>

                <!-- Mô tả tóm tắt loại phòng -->
                <p class="text-muted small line-clamp-2 mb-3">
                  {{ room.loaiPhong?.moTa || 'Phòng nghỉ tiện nghi hiện đại với đầy đủ trang thiết bị đạt tiêu chuẩn quốc tế, mang đến kỳ nghỉ hoàn hảo.' }}
                </p>

                <!-- Tiện ích tiêu biểu nổi bật -->
                <div class="d-flex flex-wrap gap-1 mb-3">
                  <span class="badge bg-light text-secondary border rounded-pill px-2 py-1 small">
                    <i class="bi bi-wifi text-teal me-1"></i>Wifi Free
                  </span>
                  <span class="badge bg-light text-secondary border rounded-pill px-2 py-1 small">
                    <i class="bi bi-tv text-teal me-1"></i>Smart TV
                  </span>
                  <span class="badge bg-light text-secondary border rounded-pill px-2 py-1 small">
                    <i class="bi bi-snow text-teal me-1"></i>Điều hòa
                  </span>
                  <span class="badge bg-light text-secondary border rounded-pill px-2 py-1 small">
                    <i class="bi bi-cup-hot text-teal me-1"></i>Minibar
                  </span>
                </div>

                <div class="mt-auto pt-3 border-top">
                  <!-- Giá tiêu chuẩn & Tạm tính -->
                  <div class="d-flex align-items-end justify-content-between mb-3">
                    <div>
                      <span class="text-muted small d-block">Giá tiêu chuẩn</span>
                      <span class="fs-5 fw-bold text-navy">{{ formatCurrency(room.giaTieuChuan) }}</span>
                      <span class="text-muted small"> / đêm</span>
                    </div>
                    <div class="text-end" v-if="totalNights > 1">
                      <span class="text-muted small d-block">Tạm tính {{ totalNights }} đêm</span>
                      <span class="fw-semibold text-teal small">{{ formatCurrency(room.giaTieuChuan * totalNights)
                        }}</span>
                    </div>
                  </div>

                  <!-- Nút thao tác: Xem chi tiết & Đặt phòng -->
                  <div class="d-flex gap-2">
                    <button type="button" class="btn btn-outline-navy flex-fill rounded-3 py-2 small fw-semibold"
                      @click="openRoomDetailModal(room.id)">
                      <i class="bi bi-eye me-1"></i> Chi tiết
                    </button>
                    <button type="button"
                      class="btn btn-teal text-white flex-fill rounded-3 py-2 small fw-semibold shadow-sm"
                      @click="goToBooking(room)">
                      <i class="bi bi-calendar2-check me-1"></i> Đặt ngay
                    </button>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>

        <div class="text-center mt-4">
          <router-link
            :to="{ path: '/rooms', query: { ngayNhanPhong: heroSearch.ngayNhanPhong, ngayTraPhong: heroSearch.ngayTraPhong, soLuongKhach: heroSearch.soLuongKhach } }"
            class="btn btn-outline-navy rounded-pill px-4 py-2 fw-semibold">
            Xem tất cả phòng & lọc theo tầng / mức giá <i class="bi bi-arrow-right ms-1"></i>
          </router-link>
        </div>
      </div>
    </section>

    <!-- 4. Modal Chi Tiết Phòng (UC03) -->
    <div class="modal fade" id="homeRoomDetailModal" tabindex="-1" aria-hidden="true" ref="homeModalRef">
      <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content border-0 shadow-lg rounded-4 overflow-hidden">
          <div class="modal-header bg-navy text-white px-4 py-3 border-0">
            <h5 class="modal-title fw-bold mb-0">
              <i class="bi bi-door-open-fill text-warning me-2"></i>
              {{ currentDetail?.tenPhong }} - {{ currentDetail?.loaiPhong?.tenLoai }}
            </h5>
            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Đóng"></button>
          </div>

          <div class="modal-body p-4">
            <div v-if="isLoadingDetail" class="text-center py-4">
              <div class="spinner-border text-teal mb-2" role="status"></div>
              <p class="text-muted small">Đang nạp chi tiết phòng...</p>
            </div>

            <div v-else-if="currentDetail">
              <div class="alert rounded-3 mb-3 p-3"
                :class="currentDetail.khaDung ? 'alert-success border-success' : 'alert-warning border-warning'">
                <div class="d-flex align-items-center gap-2">
                  <i
                    :class="currentDetail.khaDung ? 'bi bi-check-circle-fill fs-5 text-success' : 'bi bi-exclamation-triangle-fill fs-5 text-warning'"></i>
                  <span class="small fw-semibold">
                    {{ currentDetail.tinhTrangKhaDung || 'Khả dụng trong khoảng ngày đã chọn' }}
                  </span>
                </div>
              </div>

              <div class="row g-3 mb-3 text-center">
                <div class="col-4">
                  <div class="p-2 bg-light rounded-3">
                    <div class="text-muted small">Vị trí</div>
                    <div class="fw-bold text-navy">Tầng {{ currentDetail.tang }}</div>
                  </div>
                </div>
                <div class="col-4">
                  <div class="p-2 bg-light rounded-3">
                    <div class="text-muted small">Sức chứa</div>
                    <div class="fw-bold text-teal">{{ currentDetail.sucChuaToiDa }} người</div>
                  </div>
                </div>
                <div class="col-4">
                  <div class="p-2 bg-light rounded-3">
                    <div class="text-muted small">Giá / đêm</div>
                    <div class="fw-bold text-navy">{{ formatCurrency(currentDetail.giaTieuChuan) }}</div>
                  </div>
                </div>
              </div>

              <div class="mb-3">
                <h6 class="fw-bold text-navy mb-1">Mô tả phòng</h6>
                <p class="text-muted small mb-0">
                  {{ currentDetail.loaiPhong?.moTa || 'Phòng nghỉ chất lượng cao với thiết kế tinh tế và đầy đủ trang thiết bị hiện đại.' }}
                </p>
              </div>

              <div class="mb-3">
                <h6 class="fw-bold text-navy mb-2">Tiện nghi có sẵn</h6>
                <div class="row row-cols-2 g-2">
                  <div v-for="tn in currentDetail.tienNghi" :key="tn.id" class="col">
                    <div class="p-2 border rounded-3 bg-white small d-flex align-items-center gap-2">
                      <i class="bi bi-check2 text-teal"></i>
                      <span>{{ tn.tenTienNghi }}</span>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>

          <div class="modal-footer bg-light px-4 py-3 border-0">
            <button type="button" class="btn btn-outline-secondary rounded-3 px-3" data-bs-dismiss="modal">
              Đóng
            </button>
            <button type="button" class="btn btn-teal text-white rounded-3 px-4 fw-semibold" @click="bookFromModal"
              :disabled="!currentDetail?.khaDung">
              <i class="bi bi-calendar2-check-fill me-1"></i> Đặt phòng này
            </button>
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
import * as bootstrap from 'bootstrap'

const router = useRouter()

// 1. Format date helper
const formatDateISO = (d) => {
  const pad = (n) => String(n).padStart(2, '0')
  return `${d.getFullYear()}-${pad(d.getMonth() + 1)}-${pad(d.getDate())}`
}

const now = new Date()
const tomorrow = new Date(now)
tomorrow.setDate(now.getDate() + 1)
const dayAfter = new Date(now)
dayAfter.setDate(now.getDate() + 2)

const todayDateStr = formatDateISO(now)

// 2. Trạng thái Form Hero Search
const heroSearch = reactive({
  ngayNhanPhong: formatDateISO(tomorrow),
  ngayTraPhong: formatDateISO(dayAfter),
  soLuongKhach: 2,
  maLoaiPhong: '',
})

const isLoading = ref(false)
const isLoadingDetail = ref(false)
const featuredRooms = ref([])
const roomTypeList = ref([])
const currentDetail = ref(null)
const homeModalRef = ref(null)
let modalInstance = null

// 3. Computed Properties
const heroMinCheckoutStr = computed(() => {
  if (!heroSearch.ngayNhanPhong) return todayDateStr
  const checkin = new Date(heroSearch.ngayNhanPhong)
  if (isNaN(checkin.getTime())) return todayDateStr
  const next = new Date(checkin)
  next.setDate(checkin.getDate() + 1)
  return formatDateISO(next)
})

const totalNights = computed(() => {
  if (!heroSearch.ngayNhanPhong || !heroSearch.ngayTraPhong) return 1
  const start = new Date(heroSearch.ngayNhanPhong)
  const end = new Date(heroSearch.ngayTraPhong)
  if (isNaN(start.getTime()) || isNaN(end.getTime()) || end <= start) return 1
  const diffTime = Math.abs(end - start)
  return Math.ceil(diffTime / (1000 * 60 * 60 * 24))
})

const onHeroDateChange = () => {
  if (heroSearch.ngayNhanPhong && heroSearch.ngayTraPhong) {
    if (heroSearch.ngayTraPhong <= heroSearch.ngayNhanPhong) {
      const start = new Date(heroSearch.ngayNhanPhong)
      const nextDay = new Date(start)
      nextDay.setDate(start.getDate() + 1)
      heroSearch.ngayTraPhong = formatDateISO(nextDay)
    }
  }
}

// 4. Lấy danh sách loại phòng cho dropdown
const fetchRoomTypes = async () => {
  try {
    const res = await axios.get('/api/v1/room-types/public')
    if (res.data?.success && Array.isArray(res.data.data)) {
      roomTypeList.value = res.data.data
    }
  } catch (err) {
    console.error('Lỗi khi tải loại phòng public:', err)
  }
}

// 5. Tải danh sách phòng trống khả dụng (UC03)
const fetchAvailableRooms = async () => {
  isLoading.value = true
  try {
    const params = {
      ngayNhanPhong: heroSearch.ngayNhanPhong,
      ngayTraPhong: heroSearch.ngayTraPhong,
      soLuongKhach: heroSearch.soLuongKhach,
      per_page: 6,
    }
    if (heroSearch.maLoaiPhong) {
      params.maLoaiPhong = heroSearch.maLoaiPhong
    }

    const res = await axios.get('/api/v1/rooms/search', { params })
    if (res.data?.success) {
      featuredRooms.value = res.data.data || []
    }
  } catch (err) {
    console.error('Lỗi khi tải phòng khả dụng trang chủ:', err)
  } finally {
    isLoading.value = false
  }
}

// 6. Submit tìm kiếm từ Hero
const submitHeroSearch = () => {
  fetchAvailableRooms()
  const el = document.getElementById('room-results-section')
  if (el) {
    el.scrollIntoView({ behavior: 'smooth' })
  }
}

// 7. Modal chi tiết
const openDetail = async (roomId) => {
  isLoadingDetail.value = true
  currentDetail.value = null

  if (!modalInstance && homeModalRef.value) {
    modalInstance = new bootstrap.Modal(homeModalRef.value)
  }
  modalInstance?.show()

  try {
    const res = await axios.get(`/api/v1/rooms/${roomId}/public`, {
      params: {
        ngayNhanPhong: heroSearch.ngayNhanPhong,
        ngayTraPhong: heroSearch.ngayTraPhong,
      },
    })
    if (res.data?.success) {
      currentDetail.value = res.data.data
    }
  } catch (err) {
    console.error('Lỗi khi tải chi tiết phòng:', err)
  } finally {
    isLoadingDetail.value = false
  }
}

// 8. Đặt phòng
const bookNow = (room) => {
  router.push({
    path: '/booking',
    query: {
      maPhong: room.id,
      ngayNhanPhong: `${heroSearch.ngayNhanPhong}T14:00`,
      ngayTraPhong: `${heroSearch.ngayTraPhong}T12:00`,
      soLuongKhach: heroSearch.soLuongKhach,
    },
  })
}

const bookFromModal = () => {
  if (!currentDetail.value) return
  if (modalInstance) modalInstance.hide()
  bookNow(currentDetail.value)
}

// 9. Formatters
const formatCurrency = (val) => {
  return new Intl.NumberFormat('vi-VN', { style: 'currency', currency: 'VND' }).format(val || 0)
}

const formatDateDisplay = (dateStr) => {
  if (!dateStr) return 'N/A'
  const parts = dateStr.split('-')
  if (parts.length === 3) {
    return `${parts[2]}/${parts[1]}/${parts[0]}`
  }
  return dateStr
}

onMounted(async () => {
  await fetchRoomTypes()
  await fetchAvailableRooms()
})
</script>

<style scoped>
.guest-home {
  font-family: 'Inter', sans-serif;
  background-color: #f8fafc;
}

.text-navy {
  color: #1e3a5f !important;
}

.bg-navy {
  background-color: #1e3a5f !important;
}

.text-teal {
  color: #0f766e !important;
}

.bg-teal {
  background-color: #0f766e !important;
}

.bg-teal-subtle {
  background-color: #ccfbf1 !important;
}

.btn-teal {
  background-color: #0f766e;
  border-color: #0f766e;
}

.btn-teal:hover {
  background-color: #115e59;
  border-color: #115e59;
}

.btn-outline-navy {
  color: #1e3a5f;
  border-color: #1e3a5f;
}

.btn-outline-navy:hover {
  background-color: #1e3a5f;
  color: #ffffff;
}

.hero-section {
  background: linear-gradient(135deg, #1e3a5f 0%, #0f766e 100%);
  min-height: 420px;
}

.hero-title {
  letter-spacing: -0.5px;
}

.tracking-wider {
  letter-spacing: 1px;
}

.search-box-hero {
  border-top: 4px solid #0f766e;
  transform: translateY(20px);
}

.room-card {
  transition: transform 0.25s ease, box-shadow 0.25s ease;
}

.room-card:hover {
  transform: translateY(-4px);
  box-shadow: 0 10px 25px rgba(30, 58, 95, 0.1) !important;
}

.room-card-image {
  height: 180px;
  background-color: #1e3a5f;
  overflow: hidden;
}

.room-illustration-svg {
  width: 100%;
  height: 100%;
  object-fit: cover;
}

.bg-gradient-dark {
  background: linear-gradient(180deg, rgba(0, 0, 0, 0) 0%, rgba(0, 0, 0, 0.8) 100%);
}

.line-clamp-2 {
  display: -webkit-box;
  -webkit-line-clamp: 2;
  -webkit-box-orient: vertical;
  overflow: hidden;
}
</style>

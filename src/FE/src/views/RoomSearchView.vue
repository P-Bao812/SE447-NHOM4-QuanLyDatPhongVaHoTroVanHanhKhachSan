<template>
  <div class="room-search-page py-4">
    <div class="container-xl">
      <!-- 1. Breadcrumb -->
      <nav aria-label="breadcrumb" class="mb-3">
        <ol class="breadcrumb small">
          <li class="breadcrumb-item">
            <router-link to="/" class="text-decoration-none text-teal">Trang chủ</router-link>
          </li>
          <li class="breadcrumb-item active" aria-current="page">Tra cứu phòng & giá tốt (UC03)</li>
        </ol>
      </nav>

      <!-- 2. Header giới thiệu -->
      <div class="row align-items-center mb-4 g-3">
        <div class="col-lg-8">
          <div class="d-flex align-items-center gap-3">
            <div class="header-icon-box bg-teal-subtle text-teal rounded-3 d-flex align-items-center justify-content-center">
              <i class="bi bi-search fs-3"></i>
            </div>
            <div>
              <h2 class="fw-bold text-navy mb-1">Tra Cứu & Xem Chi Tiết Phòng</h2>
              <p class="text-muted mb-0 small">
                Tìm kiếm phòng trống theo ngày lưu trú, số lượng khách, tiện nghi và mức giá phù hợp nhất tại RoomBook Hotel & Resort.
              </p>
            </div>
          </div>
        </div>

        <div class="col-lg-4 text-lg-end">
          <router-link to="/booking" class="btn btn-teal text-white rounded-3 px-3 py-2 fw-semibold shadow-sm">
            <i class="bi bi-calendar-check-fill me-1"></i> Trang đặt phòng trực tiếp
          </router-link>
        </div>
      </div>

      <!-- 3. Form Tìm Kiếm & Bộ Lọc Đa Tiêu Chí -->
      <div class="card border-0 shadow-sm rounded-4 mb-4 search-card bg-white">
        <div class="card-body p-4">
          <!-- Hàng tiêu chí chính: Ngày nhận, Ngày trả, Số khách, Nút tìm -->
          <div class="row g-3 align-items-end">
            <!-- Ngày nhận phòng -->
            <div class="col-md-6 col-lg-3">
              <label class="form-label fw-semibold small text-navy mb-1">
                <i class="bi bi-calendar-event me-1 text-teal"></i> Ngày nhận phòng <span class="text-danger">*</span>
              </label>
              <input
                type="date"
                class="form-control rounded-3"
                :class="{ 'is-invalid': validationErrors.ngayNhanPhong }"
                v-model="searchForm.ngayNhanPhong"
                :min="todayDateStr"
                @change="handleDateChange"
              />
              <div class="invalid-feedback small" v-if="validationErrors.ngayNhanPhong">
                {{ validationErrors.ngayNhanPhong }}
              </div>
            </div>

            <!-- Ngày trả phòng -->
            <div class="col-md-6 col-lg-3">
              <label class="form-label fw-semibold small text-navy mb-1">
                <i class="bi bi-calendar-check me-1 text-teal"></i> Ngày trả phòng <span class="text-danger">*</span>
              </label>
              <input
                type="date"
                class="form-control rounded-3"
                :class="{ 'is-invalid': validationErrors.ngayTraPhong }"
                v-model="searchForm.ngayTraPhong"
                :min="minCheckoutDateStr"
                @change="handleDateChange"
              />
              <div class="invalid-feedback small" v-if="validationErrors.ngayTraPhong">
                {{ validationErrors.ngayTraPhong }}
              </div>
            </div>

            <!-- Số lượng khách -->
            <div class="col-md-6 col-lg-2">
              <label class="form-label fw-semibold small text-navy mb-1">
                <i class="bi bi-people-fill me-1 text-teal"></i> Số khách <span class="text-danger">*</span>
              </label>
              <div class="input-group">
                <button
                  type="button"
                  class="btn btn-outline-secondary btn-sm"
                  @click="adjustGuests(-1)"
                  :disabled="searchForm.soLuongKhach <= 1"
                >
                  <i class="bi bi-dash"></i>
                </button>
                <input
                  type="number"
                  class="form-control text-center rounded-0"
                  :class="{ 'is-invalid': validationErrors.soLuongKhach }"
                  v-model.number="searchForm.soLuongKhach"
                  min="1"
                  max="20"
                />
                <button
                  type="button"
                  class="btn btn-outline-secondary btn-sm"
                  @click="adjustGuests(1)"
                  :disabled="searchForm.soLuongKhach >= 20"
                >
                  <i class="bi bi-plus"></i>
                </button>
              </div>
              <div class="invalid-feedback small d-block" v-if="validationErrors.soLuongKhach">
                {{ validationErrors.soLuongKhach }}
              </div>
            </div>

            <!-- Loại phòng -->
            <div class="col-md-6 col-lg-2">
              <label class="form-label fw-semibold small text-navy mb-1">
                <i class="bi bi-door-open-fill me-1 text-teal"></i> Loại phòng
              </label>
              <select class="form-select rounded-3" v-model="searchForm.maLoaiPhong">
                <option value="">Tất cả loại phòng</option>
                <option v-for="type in roomTypeList" :key="type.id" :value="type.id">
                  {{ type.tenLoai }} (tối đa {{ type.sucChuaToiDa }} khách)
                </option>
              </select>
            </div>

            <!-- Nút hành động -->
            <div class="col-12 col-lg-2 d-flex gap-2">
              <button
                type="button"
                class="btn btn-teal text-white w-100 rounded-3 py-2 fw-semibold d-flex align-items-center justify-content-center gap-1 shadow-sm"
                @click="handleSearch(1)"
                :disabled="isLoading"
              >
                <span v-if="isLoading" class="spinner-border spinner-border-sm me-1" role="status"></span>
                <i v-else class="bi bi-search me-1"></i>
                <span>Tìm phòng</span>
              </button>
              <button
                type="button"
                class="btn btn-outline-secondary rounded-3 px-2.5 py-2"
                @click="showAdvancedFilters = !showAdvancedFilters"
                :class="{ 'active': showAdvancedFilters || hasAdvancedFilters }"
                :title="showAdvancedFilters ? 'Thu gọn bộ lọc nâng cao' : 'Mở rộng bộ lọc nâng cao'"
              >
                <i class="bi bi-funnel"></i>
              </button>
            </div>
          </div>

          <!-- Quick Date Presets -->
          <div class="d-flex flex-wrap align-items-center gap-2 mt-3 pt-3 border-top">
            <span class="small text-muted fw-semibold me-1">
              <i class="bi bi-lightning-charge text-warning me-1"></i>Chọn nhanh:
            </span>
            <button
              type="button"
              class="btn btn-sm btn-light border rounded-pill px-2.5 py-1 text-muted"
              @click="setQuickDates('tonight')"
            >
              Hôm nay (1 đêm)
            </button>
            <button
              type="button"
              class="btn btn-sm btn-light border rounded-pill px-2.5 py-1 text-muted"
              @click="setQuickDates('tomorrow')"
            >
              Ngày mai (1 đêm)
            </button>
            <button
              type="button"
              class="btn btn-sm btn-light border rounded-pill px-2.5 py-1 text-muted"
              @click="setQuickDates('weekend')"
            >
              Cuối tuần này (2 đêm)
            </button>
            <button
              type="button"
              class="btn btn-sm btn-light border rounded-pill px-2.5 py-1 text-muted"
              @click="setQuickDates('nextWeek')"
            >
              Tuần sau (3 đêm)
            </button>

            <span class="ms-auto small text-teal fw-semibold" v-if="totalNights > 0">
              <i class="bi bi-moon-stars me-1"></i>Thời gian lưu trú: <strong>{{ totalNights }} đêm</strong>
            </span>
          </div>

          <!-- Bộ lọc nâng cao (Mức giá, Tầng, Từ khóa tìm kiếm) -->
          <div v-show="showAdvancedFilters" class="advanced-filters mt-3 pt-3 border-top">
            <div class="row g-3">
              <!-- Khoảng giá từ -->
              <div class="col-md-6 col-lg-3">
                <label class="form-label small fw-semibold text-navy mb-1">
                  Giá từ (VNĐ/đêm)
                </label>
                <input
                  type="number"
                  class="form-control rounded-3"
                  v-model.number="searchForm.giaTu"
                  placeholder="Ví dụ: 300,000"
                  step="50000"
                  min="0"
                />
              </div>

              <!-- Khoảng giá đến -->
              <div class="col-md-6 col-lg-3">
                <label class="form-label small fw-semibold text-navy mb-1">
                  Giá đến (VNĐ/đêm)
                </label>
                <input
                  type="number"
                  class="form-control rounded-3"
                  :class="{ 'is-invalid': validationErrors.giaDen }"
                  v-model.number="searchForm.giaDen"
                  placeholder="Ví dụ: 2,000,000"
                  step="50000"
                  min="0"
                />
                <div class="invalid-feedback small" v-if="validationErrors.giaDen">
                  {{ validationErrors.giaDen }}
                </div>
              </div>

              <!-- Tầng -->
              <div class="col-md-6 col-lg-3">
                <label class="form-label small fw-semibold text-navy mb-1">
                  Vị trí Tầng
                </label>
                <select class="form-select rounded-3" v-model="searchForm.tang">
                  <option value="">Tất cả các tầng</option>
                  <option value="1">Tầng 1 (Trệt)</option>
                  <option value="2">Tầng 2</option>
                  <option value="3">Tầng 3</option>
                  <option value="4">Tầng 4</option>
                  <option value="5">Tầng 5</option>
                </select>
              </div>

              <!-- Từ khóa số phòng / tên phòng -->
              <div class="col-md-6 col-lg-3">
                <label class="form-label small fw-semibold text-navy mb-1">
                  Từ khóa / Số phòng
                </label>
                <div class="input-group">
                  <input
                    type="text"
                    class="form-control rounded-start-3"
                    v-model.trim="searchForm.keyword"
                    placeholder="Ví dụ: P101, Deluxe..."
                    @keyup.enter="handleSearch(1)"
                  />
                  <button
                    v-if="hasAdvancedFilters"
                    type="button"
                    class="btn btn-outline-danger btn-sm"
                    @click="resetAdvancedFilters"
                    title="Xóa bộ lọc phụ"
                  >
                    <i class="bi bi-x-lg"></i>
                  </button>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>

      <!-- 4. Thông báo lỗi toàn cục nếu có (Validation 422 hoặc Network 500) -->
      <div v-if="apiErrorMessage" class="alert alert-danger border-0 shadow-sm rounded-4 mb-4 d-flex align-items-center justify-content-between p-3">
        <div class="d-flex align-items-center gap-2">
          <i class="bi bi-exclamation-triangle-fill fs-5 text-danger"></i>
          <span>{{ apiErrorMessage }}</span>
        </div>
        <button type="button" class="btn btn-sm btn-outline-danger rounded-3" @click="handleSearch(pagination.currentPage)">
          <i class="bi bi-arrow-clockwise me-1"></i> Thử lại
        </button>
      </div>

      <!-- 5. Thanh tóm tắt kết quả tìm kiếm -->
      <div class="d-flex flex-wrap align-items-center justify-content-between gap-3 mb-3">
        <div class="d-flex align-items-center gap-2">
          <span class="fs-5 fw-bold text-navy">
            Kết quả tra cứu
          </span>
          <span class="badge bg-teal-subtle text-teal rounded-pill px-3 py-1.5 fw-semibold" v-if="!isLoading">
            {{ pagination.total }} phòng khả dụng
          </span>
        </div>

        <div class="d-flex align-items-center gap-2 text-muted small">
          <i class="bi bi-shield-check text-success"></i>
          <span>Giá niêm yết minh bạch · Khả dụng đảm bảo trong toàn khoảng ngày</span>
        </div>
      </div>

      <!-- 6. Trạng thái Loading (Skeleton / Spinner) -->
      <div v-if="isLoading" class="text-center py-5 my-4">
        <div class="spinner-border text-teal mb-3" style="width: 3rem; height: 3rem;" role="status">
          <span class="visually-hidden">Đang tải...</span>
        </div>
        <h5 class="fw-semibold text-navy">Đang kiểm tra phòng trống khả dụng...</h5>
        <p class="text-muted small">Hệ thống đang quét lịch đặt phòng từ {{ formatDateDisplay(searchForm.ngayNhanPhong) }} đến {{ formatDateDisplay(searchForm.ngayTraPhong) }}</p>
      </div>

      <!-- 7. Trạng thái Empty (Không tìm thấy phòng) -->
      <div v-else-if="roomList.length === 0" class="card border-0 shadow-sm rounded-4 text-center py-5 px-4 mb-4 bg-white">
        <div class="my-3">
          <div class="empty-icon-box bg-light rounded-circle d-inline-flex align-items-center justify-content-center text-muted mb-3" style="width: 80px; height: 80px;">
            <i class="bi bi-door-closed fs-1 text-secondary"></i>
          </div>
          <h4 class="fw-bold text-navy mb-2">Không tìm thấy phòng phù hợp</h4>
          <p class="text-muted mx-auto mb-4" style="max-width: 500px;">
            Rất tiếc, các phòng trong khoảng ngày từ <strong>{{ formatDateDisplay(searchForm.ngayNhanPhong) }}</strong> đến <strong>{{ formatDateDisplay(searchForm.ngayTraPhong) }}</strong> cho <strong>{{ searchForm.soLuongKhach }} khách</strong> đã kín lịch hoặc không thỏa mãn bộ lọc hiện tại.
          </p>
          <div class="d-flex justify-content-center gap-2">
            <button type="button" class="btn btn-outline-secondary rounded-3 px-3 py-2" @click="handleResetAllFilters">
              <i class="bi bi-arrow-counterclockwise me-1"></i> Xóa toàn bộ bộ lọc
            </button>
            <button type="button" class="btn btn-teal text-white rounded-3 px-3 py-2" @click="setQuickDates('nextWeek')">
              <i class="bi bi-calendar-plus me-1"></i> Thử tìm tuần sau
            </button>
          </div>
        </div>
      </div>

      <!-- 8. Danh sách thẻ phòng (Grid Cards) -->
      <div v-else class="row row-cols-1 row-cols-md-2 row-cols-xl-3 g-4 mb-4">
        <div v-for="room in roomList" :key="room.id" class="col">
          <div class="card h-100 border-0 shadow-sm rounded-4 room-card bg-white overflow-hidden d-flex flex-column">
            <!-- Room Image / Real Image with Local Stylized Fallback (Tuân thủ BR01.3 & task rules) -->
            <div class="room-card-image position-relative d-flex align-items-center justify-content-center overflow-hidden">
              <img
                v-if="room.hinhAnh && !failedImages[room.id]"
                :src="room.hinhAnh"
                :alt="room.tenPhong"
                class="room-actual-img w-100 h-100 object-fit-cover"
                @error="failedImages[room.id] = true"
              />
              <!-- SVG Local Illustration Pattern Fallback -->
              <svg
                v-else
                class="room-illustration-svg"
                viewBox="0 0 400 220"
                preserveAspectRatio="xMidYMid slice"
                xmlns="http://www.w3.org/2000/svg"
              >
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
                <span class="badge bg-dark bg-opacity-75 text-white shadow-sm px-2.5 py-1.5 rounded-pill d-flex align-items-center gap-1">
                  <i class="bi bi-star-fill text-warning"></i>
                  <span class="fw-bold">{{ room.danhGia?.diemTrungBinh > 0 ? room.danhGia.diemTrungBinh : '5.0' }}</span>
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
                    <span class="fw-semibold text-teal small">{{ formatCurrency(room.giaTieuChuan * totalNights) }}</span>
                  </div>
                </div>

                <!-- Nút thao tác: Xem chi tiết & Đặt phòng -->
                <div class="d-flex gap-2">
                  <button
                    type="button"
                    class="btn btn-outline-navy flex-fill rounded-3 py-2 small fw-semibold"
                    @click="openRoomDetailModal(room.id)"
                  >
                    <i class="bi bi-eye me-1"></i> Chi tiết
                  </button>
                  <button
                    type="button"
                    class="btn btn-teal text-white flex-fill rounded-3 py-2 small fw-semibold shadow-sm"
                    @click="goToBooking(room)"
                  >
                    <i class="bi bi-calendar2-check me-1"></i> Đặt ngay
                  </button>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>

      <!-- 9. Phân trang (Pagination) -->
      <div v-if="pagination.total > 0" class="d-flex flex-wrap align-items-center justify-content-between gap-3 pt-3 border-top">
        <div class="small text-muted">
          Hiển thị trang <strong>{{ pagination.currentPage }}</strong> / <strong>{{ pagination.lastPage }}</strong> (Tổng cộng <strong>{{ pagination.total }}</strong> phòng khả dụng)
        </div>

        <nav aria-label="Phân trang phòng" v-if="pagination.lastPage > 1">
          <ul class="pagination pagination-sm mb-0">
            <li class="page-item" :class="{ disabled: pagination.currentPage <= 1 }">
              <button class="page-link rounded-start-3" @click="handleSearch(pagination.currentPage - 1)">
                <i class="bi bi-chevron-left"></i>
              </button>
            </li>
            <li
              v-for="p in paginationPages"
              :key="p"
              class="page-item"
              :class="{ active: p === pagination.currentPage }"
            >
              <button class="page-link" @click="handleSearch(p)">{{ p }}</button>
            </li>
            <li class="page-item" :class="{ disabled: pagination.currentPage >= pagination.lastPage }">
              <button class="page-link rounded-end-3" @click="handleSearch(pagination.currentPage + 1)">
                <i class="bi bi-chevron-right"></i>
              </button>
            </li>
          </ul>
        </nav>
      </div>
    </div>

    <!-- 10. Modal Xem Chi Tiết Phòng (UC03 Public Detail) -->
    <div
      class="modal fade"
      id="roomDetailModal"
      tabindex="-1"
      aria-labelledby="roomDetailModalLabel"
      aria-hidden="true"
      ref="detailModalRef"
    >
      <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content border-0 shadow-lg rounded-4 overflow-hidden">
          <!-- Modal Header -->
          <div class="modal-header bg-navy text-white px-4 py-3 border-0">
            <div class="d-flex align-items-center gap-2">
              <i class="bi bi-door-open-fill text-warning fs-4"></i>
              <div>
                <h5 class="modal-title fw-bold mb-0" id="roomDetailModalLabel">
                  {{ selectedRoomDetail?.tenPhong || 'Chi tiết phòng' }} - {{ selectedRoomDetail?.loaiPhong?.tenLoai || 'Loại phòng' }}
                </h5>
                <span class="small text-white-50">Tầng {{ selectedRoomDetail?.tang }} · CDIO4 Hotel & Resort</span>
              </div>
            </div>
            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Đóng"></button>
          </div>

          <!-- Modal Body -->
          <div class="modal-body p-4">
            <!-- Loading Modal -->
            <div v-if="isLoadingDetail" class="text-center py-5">
              <div class="spinner-border text-teal mb-2" role="status"></div>
              <p class="text-muted small mb-0">Đang tải thông tin chi tiết phòng...</p>
            </div>

            <div v-else-if="selectedRoomDetail">
              <!-- Modal Room Image Banner -->
              <div v-if="selectedRoomDetail.hinhAnh && !failedImages['modal_' + selectedRoomDetail.id]" class="room-modal-image-banner rounded-3 overflow-hidden mb-4 shadow-sm" style="height: 220px;">
                <img
                  :src="selectedRoomDetail.hinhAnh"
                  :alt="selectedRoomDetail.tenPhong"
                  class="w-100 h-100 object-fit-cover"
                  @error="failedImages['modal_' + selectedRoomDetail.id] = true"
                />
              </div>

              <!-- Banner tình trạng khả dụng -->
              <div
                class="alert rounded-3 mb-4 d-flex align-items-center justify-content-between p-3"
                :class="selectedRoomDetail.khaDung ? 'alert-success border-success' : 'alert-warning border-warning'"
              >
                <div class="d-flex align-items-center gap-2">
                  <i :class="selectedRoomDetail.khaDung ? 'bi bi-check-circle-fill fs-5 text-success' : 'bi bi-exclamation-triangle-fill fs-5 text-warning'"></i>
                  <div>
                    <strong>Tình trạng trong khoảng ngày đã chọn:</strong>
                    <div class="small">
                      {{ selectedRoomDetail.tinhTrangKhaDung || (selectedRoomDetail.khaDung ? 'Sẵn sàng tiếp nhận đặt phòng' : 'Không khả dụng') }}
                    </div>
                  </div>
                </div>
                <span class="badge rounded-pill px-3 py-1.5" :class="selectedRoomDetail.khaDung ? 'bg-success text-white' : 'bg-warning text-dark'">
                  {{ selectedRoomDetail.khaDung ? 'Khả dụng' : 'Không khả dụng' }}
                </span>
              </div>

              <!-- Thẻ thông số tóm tắt -->
              <div class="row g-3 mb-4 text-center">
                <div class="col-sm-3 col-6">
                  <div class="p-3 bg-light rounded-3">
                    <div class="text-muted small mb-1">Số phòng</div>
                    <div class="fw-bold text-navy fs-5">{{ selectedRoomDetail.tenPhong }}</div>
                  </div>
                </div>
                <div class="col-sm-3 col-6">
                  <div class="p-3 bg-light rounded-3">
                    <div class="text-muted small mb-1">Vị trí</div>
                    <div class="fw-bold text-navy fs-5">Tầng {{ selectedRoomDetail.tang }}</div>
                  </div>
                </div>
                <div class="col-sm-3 col-6">
                  <div class="p-3 bg-light rounded-3">
                    <div class="text-muted small mb-1">Sức chứa tối đa</div>
                    <div class="fw-bold text-teal fs-5">{{ selectedRoomDetail.sucChuaToiDa }} khách</div>
                  </div>
                </div>
                <div class="col-sm-3 col-6">
                  <div class="p-3 bg-light rounded-3">
                    <div class="text-muted small mb-1">Đánh giá</div>
                    <div class="fw-bold text-warning fs-5">
                      <i class="bi bi-star-fill me-1"></i>
                      {{ selectedRoomDetail.danhGia?.diemTrungBinh > 0 ? selectedRoomDetail.danhGia.diemTrungBinh : '5.0' }}
                    </div>
                  </div>
                </div>
              </div>

              <!-- Mô tả loại phòng -->
              <div class="mb-4">
                <h6 class="fw-bold text-navy mb-2">
                  <i class="bi bi-info-circle text-teal me-1"></i> Mô tả loại phòng
                </h6>
                <p class="text-muted small lh-base mb-0">
                  {{ selectedRoomDetail.loaiPhong?.moTa || 'Phòng nghỉ với kiến trúc hiện đại, nội thất sang trọng, hướng nhìn thoáng đãng và trang bị tiện nghi đầy đủ phục vụ kỳ nghỉ trọn vẹn của quý khách.' }}
                </p>
              </div>

              <!-- Danh sách tiện nghi (Loại phòng tiện nghi) -->
              <div class="mb-4">
                <h6 class="fw-bold text-navy mb-2">
                  <i class="bi bi-stars text-teal me-1"></i> Trang thiết bị & Tiện nghi đi kèm
                </h6>
                <div v-if="selectedRoomDetail.tienNghi && selectedRoomDetail.tienNghi.length > 0" class="row row-cols-1 row-cols-sm-2 g-2">
                  <div v-for="tn in selectedRoomDetail.tienNghi" :key="tn.id" class="col">
                    <div class="p-2 border rounded-3 bg-white d-flex align-items-center gap-2 small">
                      <i class="bi bi-check2-circle text-teal fs-6"></i>
                      <div>
                        <strong>{{ tn.tenTienNghi }}</strong>
                        <div v-if="tn.moTa" class="text-muted" style="font-size: 0.75rem;">{{ tn.moTa }}</div>
                      </div>
                    </div>
                  </div>
                </div>
                <div v-else class="text-muted small fst-italic">
                  Đầy đủ tiện nghi tiêu chuẩn: Điều hòa, Smart TV, Wi-Fi tốc độ cao, Nước nóng lạnh, Bàn làm việc, Tủ lạnh minibar.
                </div>
              </div>

              <!-- Khung giá & tính toán theo khoảng ngày -->
              <div class="p-3 bg-teal-subtle-light border border-teal rounded-3">
                <div class="row align-items-center">
                  <div class="col-sm-7">
                    <div class="small text-muted">Khoảng ngày kiểm tra:</div>
                    <div class="fw-bold text-navy small">
                      {{ formatDateDisplay(searchForm.ngayNhanPhong) }} ➔ {{ formatDateDisplay(searchForm.ngayTraPhong) }} ({{ totalNights }} đêm)
                    </div>
                    <div class="small text-muted mt-1">
                      Giá niêm yết: <strong class="text-navy">{{ formatCurrency(selectedRoomDetail.giaTieuChuan) }}</strong> / đêm
                    </div>
                  </div>
                  <div class="col-sm-5 text-sm-end mt-2 mt-sm-0">
                    <div class="small text-muted">Tổng tạm tính:</div>
                    <div class="fs-4 fw-bold text-teal">
                      {{ formatCurrency(selectedRoomDetail.giaTieuChuan * totalNights) }}
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>

          <!-- Modal Footer -->
          <div class="modal-footer bg-light px-4 py-3 border-0">
            <button type="button" class="btn btn-outline-secondary rounded-3 px-3" data-bs-dismiss="modal">
              Đóng
            </button>
            <button
              type="button"
              class="btn btn-teal text-white rounded-3 px-4 fw-semibold shadow-sm"
              @click="goToBookingFromModal"
              :disabled="!selectedRoomDetail?.khaDung"
            >
              <i class="bi bi-calendar2-check-fill me-1"></i>
              {{ selectedRoomDetail?.khaDung ? 'Tiến hành đặt phòng' : 'Phòng không khả dụng' }}
            </button>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, reactive, computed, onMounted } from 'vue'
import { useRouter, useRoute } from 'vue-router'
import axios from 'axios'
import * as bootstrap from 'bootstrap'

const router = useRouter()
const route = useRoute()

// 1. Trạng thái tải & dữ liệu
const isLoading = ref(false)
const isLoadingDetail = ref(false)
const apiErrorMessage = ref('')
const roomList = ref([])
const roomTypeList = ref([])
const showAdvancedFilters = ref(false)
const failedImages = reactive({})
const selectedRoomDetail = ref(null)
const detailModalRef = ref(null)
let modalInstance = null

// 2. Định dạng ngày chuẩn YYYY-MM-DD
const formatDateToISO = (d) => {
  const pad = (n) => String(n).padStart(2, '0')
  return `${d.getFullYear()}-${pad(d.getMonth() + 1)}-${pad(d.getDate())}`
}

const today = new Date()
const tomorrow = new Date(today)
tomorrow.setDate(today.getDate() + 1)
const dayAfterTomorrow = new Date(today)
dayAfterTomorrow.setDate(today.getDate() + 2)

const todayDateStr = formatDateToISO(today)

// 3. Biểu mẫu tìm kiếm phản ứng (searchForm)
const searchForm = reactive({
  ngayNhanPhong: formatDateToISO(tomorrow),
  ngayTraPhong: formatDateToISO(dayAfterTomorrow),
  soLuongKhach: 2,
  maLoaiPhong: '',
  tang: '',
  giaTu: '',
  giaDen: '',
  keyword: '',
})

// Validation errors
const validationErrors = reactive({
  ngayNhanPhong: '',
  ngayTraPhong: '',
  soLuongKhach: '',
  giaDen: '',
})

// 4. Phân trang
const pagination = reactive({
  total: 0,
  perPage: 12,
  currentPage: 1,
  lastPage: 1,
})

// 5. Computed Properties
const minCheckoutDateStr = computed(() => {
  if (!searchForm.ngayNhanPhong) return todayDateStr
  const checkin = new Date(searchForm.ngayNhanPhong)
  if (isNaN(checkin.getTime())) return todayDateStr
  const nextDay = new Date(checkin)
  nextDay.setDate(checkin.getDate() + 1)
  return formatDateToISO(nextDay)
})

const totalNights = computed(() => {
  if (!searchForm.ngayNhanPhong || !searchForm.ngayTraPhong) return 1
  const start = new Date(searchForm.ngayNhanPhong)
  const end = new Date(searchForm.ngayTraPhong)
  if (isNaN(start.getTime()) || isNaN(end.getTime()) || end <= start) return 1
  const diffTime = Math.abs(end - start)
  return Math.ceil(diffTime / (1000 * 60 * 60 * 24))
})

const hasAdvancedFilters = computed(() => {
  return !!(searchForm.tang || searchForm.giaTu || searchForm.giaDen || searchForm.keyword)
})

const paginationPages = computed(() => {
  const pages = []
  const maxButtons = 5
  let start = Math.max(1, pagination.currentPage - 2)
  let end = Math.min(pagination.lastPage, start + maxButtons - 1)
  if (end - start < maxButtons - 1) {
    start = Math.max(1, end - maxButtons + 1)
  }
  for (let i = start; i <= end; i++) {
    pages.push(i)
  }
  return pages
})

// 6. Xử lý validation client-side
const validateForm = () => {
  let isValid = true
  validationErrors.ngayNhanPhong = ''
  validationErrors.ngayTraPhong = ''
  validationErrors.soLuongKhach = ''
  validationErrors.giaDen = ''

  if (!searchForm.ngayNhanPhong) {
    validationErrors.ngayNhanPhong = 'Vui lòng chọn ngày nhận phòng.'
    isValid = false
  }

  if (!searchForm.ngayTraPhong) {
    validationErrors.ngayTraPhong = 'Vui lòng chọn ngày trả phòng.'
    isValid = false
  } else if (searchForm.ngayNhanPhong && searchForm.ngayTraPhong <= searchForm.ngayNhanPhong) {
    validationErrors.ngayTraPhong = 'Ngày trả phòng phải sau ngày nhận phòng ít nhất 1 đêm.'
    isValid = false
  }

  if (!searchForm.soLuongKhach || searchForm.soLuongKhach < 1) {
    validationErrors.soLuongKhach = 'Số lượng khách phải từ 1 người trở lên.'
    isValid = false
  }

  if (searchForm.giaTu && searchForm.giaDen && Number(searchForm.giaDen) < Number(searchForm.giaTu)) {
    validationErrors.giaDen = 'Giá đến phải lớn hơn hoặc bằng Giá từ.'
    isValid = false
  }

  return isValid
}

const handleDateChange = () => {
  if (searchForm.ngayNhanPhong && searchForm.ngayTraPhong) {
    if (searchForm.ngayTraPhong <= searchForm.ngayNhanPhong) {
      const start = new Date(searchForm.ngayNhanPhong)
      const nextDay = new Date(start)
      nextDay.setDate(start.getDate() + 1)
      searchForm.ngayTraPhong = formatDateToISO(nextDay)
    }
  }
  validateForm()
}

const adjustGuests = (delta) => {
  const current = Number(searchForm.soLuongKhach) || 1
  const updated = current + delta
  if (updated >= 1 && updated <= 20) {
    searchForm.soLuongKhach = updated
    validateForm()
  }
}

// 7. Chọn ngày nhanh (Quick Presets)
const setQuickDates = (preset) => {
  const base = new Date()
  if (preset === 'tonight') {
    searchForm.ngayNhanPhong = formatDateToISO(base)
    const nextDay = new Date(base)
    nextDay.setDate(base.getDate() + 1)
    searchForm.ngayTraPhong = formatDateToISO(nextDay)
  } else if (preset === 'tomorrow') {
    const start = new Date(base)
    start.setDate(base.getDate() + 1)
    const end = new Date(base)
    end.setDate(base.getDate() + 2)
    searchForm.ngayNhanPhong = formatDateToISO(start)
    searchForm.ngayTraPhong = formatDateToISO(end)
  } else if (preset === 'weekend') {
    // Tìm thứ Bảy gần nhất
    const dayOfWeek = base.getDay() // 0: CN, 6: T7
    const daysUntilSaturday = (6 - dayOfWeek + 7) % 7 || 7
    const sat = new Date(base)
    sat.setDate(base.getDate() + daysUntilSaturday)
    const mon = new Date(sat)
    mon.setDate(sat.getDate() + 2)
    searchForm.ngayNhanPhong = formatDateToISO(sat)
    searchForm.ngayTraPhong = formatDateToISO(mon)
  } else if (preset === 'nextWeek') {
    const start = new Date(base)
    start.setDate(base.getDate() + 7)
    const end = new Date(start)
    end.setDate(start.getDate() + 3)
    searchForm.ngayNhanPhong = formatDateToISO(start)
    searchForm.ngayTraPhong = formatDateToISO(end)
  }
  validateForm()
  handleSearch(1)
}

// 8. Tải danh sách loại phòng công khai (Public Room Types)
const fetchRoomTypes = async () => {
  try {
    const res = await axios.get('/api/v1/room-types/public')
    if (res.data?.success && Array.isArray(res.data.data)) {
      roomTypeList.value = res.data.data
    }
  } catch (err) {
    console.error('Không thể tải danh sách loại phòng public:', err)
  }
}

// 9. Gọi API Tra cứu phòng khả dụng (UC03 - Public Search)
const handleSearch = async (page = 1) => {
  if (!validateForm()) return

  isLoading.value = true
  apiErrorMessage.value = ''

  try {
    const params = {
      ngayNhanPhong: searchForm.ngayNhanPhong,
      ngayTraPhong: searchForm.ngayTraPhong,
      soLuongKhach: searchForm.soLuongKhach,
      page: page,
      per_page: pagination.perPage,
    }

    if (searchForm.maLoaiPhong) params.maLoaiPhong = searchForm.maLoaiPhong
    if (searchForm.tang) params.tang = searchForm.tang
    if (searchForm.giaTu) params.giaTu = searchForm.giaTu
    if (searchForm.giaDen) params.giaDen = searchForm.giaDen
    if (searchForm.keyword) params.keyword = searchForm.keyword

    const res = await axios.get('/api/v1/rooms/search', { params })

    if (res.data?.success) {
      roomList.value = res.data.data || []
      if (res.data.meta?.pagination) {
        pagination.total = res.data.meta.pagination.total
        pagination.perPage = res.data.meta.pagination.per_page
        pagination.currentPage = res.data.meta.pagination.current_page
        pagination.lastPage = res.data.meta.pagination.last_page
      } else {
        pagination.total = roomList.value.length
        pagination.currentPage = 1
        pagination.lastPage = 1
      }
    } else {
      apiErrorMessage.value = res.data?.message || 'Không thể tra cứu phòng.'
    }
  } catch (err) {
    console.error('Lỗi tra cứu phòng:', err)
    if (err.response?.status === 422) {
      const errors = err.response.data?.errors
      if (errors) {
        apiErrorMessage.value = Object.values(errors).flat().join(' ')
      } else {
        apiErrorMessage.value = err.response.data?.message || 'Dữ liệu tìm kiếm không hợp lệ.'
      }
    } else {
      apiErrorMessage.value = 'Đã xảy ra lỗi khi kết nối với máy chủ. Vui lòng thử lại.'
    }
  } finally {
    isLoading.value = false
  }
}

// 10. Mở Modal Xem Chi Tiết Phòng (UC03 Public Room Detail)
const openRoomDetailModal = async (roomId) => {
  isLoadingDetail.value = true
  selectedRoomDetail.value = null

  if (!modalInstance && detailModalRef.value) {
    modalInstance = new bootstrap.Modal(detailModalRef.value)
  }
  modalInstance?.show()

  try {
    const params = {
      ngayNhanPhong: searchForm.ngayNhanPhong,
      ngayTraPhong: searchForm.ngayTraPhong,
    }
    const res = await axios.get(`/api/v1/rooms/${roomId}/public`, { params })
    if (res.data?.success) {
      selectedRoomDetail.value = res.data.data
    }
  } catch (err) {
    console.error('Lỗi khi tải chi tiết phòng:', err)
  } finally {
    isLoadingDetail.value = false
  }
}

// 11. Chuyển tiếp sang màn hình đặt phòng (UC04)
const goToBooking = (room) => {
  router.push({
    path: '/booking',
    query: {
      maPhong: room.id,
      ngayNhanPhong: searchForm.ngayNhanPhong ? `${searchForm.ngayNhanPhong}T14:00` : '',
      ngayTraPhong: searchForm.ngayTraPhong ? `${searchForm.ngayTraPhong}T12:00` : '',
      soLuongKhach: searchForm.soLuongKhach || 1,
    },
  })
}

const goToBookingFromModal = () => {
  if (!selectedRoomDetail.value) return
  if (modalInstance) {
    modalInstance.hide()
  }
  goToBooking(selectedRoomDetail.value)
}

// 12. Xóa bộ lọc
const resetAdvancedFilters = () => {
  searchForm.tang = ''
  searchForm.giaTu = ''
  searchForm.giaDen = ''
  searchForm.keyword = ''
  handleSearch(1)
}

const handleResetAllFilters = () => {
  searchForm.maLoaiPhong = ''
  searchForm.tang = ''
  searchForm.giaTu = ''
  searchForm.giaDen = ''
  searchForm.keyword = ''
  setQuickDates('tomorrow')
}

// 13. Formatters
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

// 14. Khởi tạo khi nạp component
onMounted(async () => {
  // Đọc query parameters nếu được điều hướng từ trang chủ
  if (route.query.ngayNhanPhong) searchForm.ngayNhanPhong = String(route.query.ngayNhanPhong).substring(0, 10)
  if (route.query.ngayTraPhong) searchForm.ngayTraPhong = String(route.query.ngayTraPhong).substring(0, 10)
  if (route.query.soLuongKhach) searchForm.soLuongKhach = Number(route.query.soLuongKhach) || 2
  if (route.query.maLoaiPhong) searchForm.maLoaiPhong = Number(route.query.maLoaiPhong) || ''

  await fetchRoomTypes()
  await handleSearch(1)
})
</script>

<style scoped>
.room-search-page {
  background-color: #f8fafc;
  min-height: calc(100vh - 120px);
  font-family: 'Inter', sans-serif;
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

.bg-teal-subtle-light {
  background-color: #f0fdfa !important;
}

.border-teal {
  border-color: #0f766e !important;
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

.header-icon-box {
  width: 54px;
  height: 54px;
}

.search-card {
  border-left: 4px solid #0f766e !important;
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

.room-actual-img {
  width: 100%;
  height: 100%;
  object-fit: cover;
  transition: transform 0.35s ease;
}

.room-card:hover .room-actual-img {
  transform: scale(1.05);
}

.room-illustration-svg {
  width: 100%;
  height: 100%;
  object-fit: cover;
}

.bg-gradient-dark {
  background: linear-gradient(180deg, rgba(0, 0, 0, 0) 0%, rgba(0, 0, 0, 0.8) 100%);
}

.text-shadow {
  text-shadow: 0 2px 4px rgba(0, 0, 0, 0.5);
}

.line-clamp-2 {
  display: -webkit-box;
  -webkit-line-clamp: 2;
  -webkit-box-orient: vertical;
  overflow: hidden;
}

.pagination .page-item.active .page-link {
  background-color: #0f766e;
  border-color: #0f766e;
  color: #ffffff;
}

.pagination .page-link {
  color: #1e3a5f;
}

.pagination .page-link:hover {
  background-color: #ccfbf1;
  color: #0f766e;
}
</style>

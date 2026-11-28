<template>
  <div class="review-management-page py-4">
    <div class="container-xl">
      <!-- 1. Breadcrumb -->
      <nav aria-label="breadcrumb" class="mb-3">
        <ol class="breadcrumb small">
          <li class="breadcrumb-item">
            <router-link to="/" class="text-decoration-none text-teal">Trang chủ</router-link>
          </li>
          <li class="breadcrumb-item">
            <router-link to="/admin/dashboard" class="text-decoration-none text-muted">Quản trị</router-link>
          </li>
          <li class="breadcrumb-item active" aria-current="page">
            Quản lý đánh giá & phản hồi
          </li>
        </ol>
      </nav>

      <!-- 2. Page Header -->
      <div class="row align-items-center mb-4 g-3">
        <div class="col-lg-8">
          <div class="d-flex align-items-center gap-3">
            <div class="header-icon-box bg-teal-subtle text-teal rounded-3 d-flex align-items-center justify-content-center">
              <i class="bi bi-star-fill fs-3"></i>
            </div>
            <div>
              <h2 class="fw-bold text-navy mb-1">Quản Lý Đánh Giá & Phản Hồi</h2>
              <p class="text-muted mb-0 small">
                Theo dõi, tìm kiếm, lọc đánh giá từ khách hàng lưu trú và gửi phản hồi chăm sóc khách hàng (UC25).
              </p>
            </div>
          </div>
        </div>

        <div class="col-lg-4 text-lg-end">
          <div class="d-inline-flex flex-column align-items-lg-end gap-1">
            <div class="d-flex align-items-center gap-2">
              <span class="badge rounded-pill px-3 py-2 fw-semibold bg-primary-subtle text-primary border border-primary-subtle">
                <i class="bi bi-shield-lock-fill me-1"></i>
                {{ currentUser.vaiTro || 'Quản lý' }}
              </span>
              <span class="small fw-semibold text-navy">
                {{ currentUser.hoTen || currentUser.tenDangNhap || 'Quản lý' }}
              </span>
            </div>
            <span class="text-muted small" style="font-size: 0.75rem;">
              Chế độ quản trị viên (Toàn quyền UC25)
            </span>
          </div>
        </div>
      </div>

      <!-- 3. Quick-Test Toolbar (Kiểm thử phân quyền RBAC) -->
      <div class="card border-0 shadow-sm rounded-4 mb-4 bg-white">
        <div class="card-body p-3">
          <div class="d-flex flex-wrap align-items-center justify-content-between gap-2">
            <div class="d-flex align-items-center gap-2 flex-wrap">
              <span class="badge bg-navy text-white px-2 py-1">
                <i class="bi bi-lightning-charge-fill me-1 text-warning"></i> Quick-Test
              </span>
              <span class="small text-muted">Chuyển tài khoản kiểm thử quyền hạn:</span>
              <button
                type="button"
                class="btn btn-sm btn-outline-secondary rounded-3"
                :class="{ 'btn-secondary text-white': currentUser.tenDangNhap === 'admin' }"
                :disabled="isLoading || isSubmitting"
                @click="quickSwitchUser('admin', 'Password123@', 'Quản lý')"
              >
                <i class="bi bi-shield-check me-1"></i> Quản lý (admin)
              </button>
              <button
                type="button"
                class="btn btn-sm btn-outline-secondary rounded-3"
                :class="{ 'btn-secondary text-white': currentUser.tenDangNhap === 'letan01' }"
                :disabled="isLoading || isSubmitting"
                @click="quickSwitchUser('letan01', 'Password123@', 'Lễ tân')"
              >
                <i class="bi bi-person-badge me-1"></i> Lễ tân (letan01)
              </button>
              <button
                type="button"
                class="btn btn-sm btn-outline-secondary rounded-3"
                :class="{ 'btn-secondary text-white': currentUser.tenDangNhap === 'buongphong01' }"
                :disabled="isLoading || isSubmitting"
                @click="quickSwitchUser('buongphong01', 'Password123@', 'Buồng phòng')"
              >
                <i class="bi bi-house-door me-1"></i> Buồng phòng (buongphong01)
              </button>
              <button
                type="button"
                class="btn btn-sm btn-outline-secondary rounded-3"
                :class="{ 'btn-secondary text-white': currentUser.tenDangNhap === 'khachhang01' }"
                :disabled="isLoading || isSubmitting"
                @click="quickSwitchUser('khachhang01', 'Password123@', 'Khách hàng')"
              >
                <i class="bi bi-person me-1"></i> Khách hàng (khachhang01)
              </button>
              <button
                type="button"
                class="btn btn-sm btn-outline-danger rounded-3"
                :disabled="isLoading || isSubmitting"
                @click="handleLogout"
              >
                <i class="bi bi-box-arrow-right me-1"></i> Đăng xuất (401)
              </button>
            </div>
            <div>
              <button
                type="button"
                class="btn btn-sm btn-outline-teal rounded-3"
                :disabled="isLoading"
                @click="fetchReviews(pagination.currentPage)"
              >
                <i class="bi bi-arrow-clockwise me-1" :class="{ 'spin-icon': isLoading }"></i> Làm mới
              </button>
            </div>
          </div>
        </div>
      </div>

      <!-- 4. Alert Notification -->
      <div
        v-if="alertMessage.text"
        class="alert alert-dismissible fade show rounded-3 shadow-sm mb-4 d-flex align-items-center"
        :class="alertMessage.type === 'success' ? 'alert-success border-success' : 'alert-danger border-danger'"
        role="alert"
      >
        <i
          class="fs-5 me-2"
          :class="alertMessage.type === 'success' ? 'bi bi-check-circle-fill text-success' : 'bi bi-exclamation-triangle-fill text-danger'"
        ></i>
        <div class="flex-grow-1">{{ alertMessage.text }}</div>
        <button type="button" class="btn-close" aria-label="Close" @click="clearAlert"></button>
      </div>

      <!-- 5. Metrics Cards Summary -->
      <div class="row g-3 mb-4">
        <!-- Tổng đánh giá -->
        <div class="col-12 col-sm-6 col-xl-3">
          <div class="card border-0 shadow-sm rounded-4 h-100 metric-card bg-white">
            <div class="card-body p-3 d-flex align-items-center gap-3">
              <div class="metric-icon-box bg-primary-subtle text-primary rounded-3 d-flex align-items-center justify-content-center">
                <i class="bi bi-chat-square-text-fill fs-4"></i>
              </div>
              <div>
                <div class="text-muted small fw-semibold text-uppercase" style="font-size: 0.72rem; letter-spacing: 0.5px;">
                  Tổng số đánh giá
                </div>
                <div class="fs-4 fw-bold text-navy">
                  {{ pagination.total }}
                </div>
              </div>
            </div>
          </div>
        </div>

        <!-- Đánh giá tích cực (4-5 sao) -->
        <div class="col-12 col-sm-6 col-xl-3">
          <div class="card border-0 shadow-sm rounded-4 h-100 metric-card bg-white">
            <div class="card-body p-3 d-flex align-items-center gap-3">
              <div class="metric-icon-box bg-success-subtle text-success rounded-3 d-flex align-items-center justify-content-center">
                <i class="bi bi-star-fill fs-4"></i>
              </div>
              <div>
                <div class="text-muted small fw-semibold text-uppercase" style="font-size: 0.72rem; letter-spacing: 0.5px;">
                  Đánh giá tốt (4-5 ★)
                </div>
                <div class="fs-4 fw-bold text-success">
                  {{ summaryMetrics.positiveCount }}
                  <small class="fs-6 text-muted fw-normal">({{ summaryMetrics.positiveRate }}%)</small>
                </div>
              </div>
            </div>
          </div>
        </div>

        <!-- Đã phản hồi -->
        <div class="col-12 col-sm-6 col-xl-3">
          <div class="card border-0 shadow-sm rounded-4 h-100 metric-card bg-white">
            <div class="card-body p-3 d-flex align-items-center gap-3">
              <div class="metric-icon-box bg-teal-subtle text-teal rounded-3 d-flex align-items-center justify-content-center">
                <i class="bi bi-reply-fill fs-4"></i>
              </div>
              <div>
                <div class="text-muted small fw-semibold text-uppercase" style="font-size: 0.72rem; letter-spacing: 0.5px;">
                  Đã gửi phản hồi
                </div>
                <div class="fs-4 fw-bold text-teal">
                  {{ summaryMetrics.respondedCount }}
                </div>
              </div>
            </div>
          </div>
        </div>

        <!-- Chưa phản hồi (Cần xử lý) -->
        <div class="col-12 col-sm-6 col-xl-3">
          <div class="card border-0 shadow-sm rounded-4 h-100 metric-card bg-white">
            <div class="card-body p-3 d-flex align-items-center gap-3">
              <div class="metric-icon-box bg-warning-subtle text-warning-emphasis rounded-3 d-flex align-items-center justify-content-center">
                <i class="bi bi-hourglass-split fs-4"></i>
              </div>
              <div>
                <div class="text-muted small fw-semibold text-uppercase" style="font-size: 0.72rem; letter-spacing: 0.5px;">
                  Chưa phản hồi
                </div>
                <div class="fs-4 fw-bold text-warning-emphasis">
                  {{ summaryMetrics.pendingCount }}
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>

      <!-- 6. Filter & Search Bar -->
      <div class="card border-0 shadow-sm rounded-4 mb-4 bg-white">
        <div class="card-body p-3 p-md-4">
          <div class="row g-3 align-items-end">
            <!-- Keyword search -->
            <div class="col-12 col-md-4">
              <label class="form-label small fw-bold text-navy mb-1">
                <i class="bi bi-search me-1 text-muted"></i> Tìm kiếm từ khóa
              </label>
              <div class="input-group">
                <input
                  v-model="filters.keyword"
                  type="text"
                  class="form-control rounded-3"
                  placeholder="Nội dung, họ tên khách, tên phòng..."
                  @keyup.enter="handleSearch"
                />
              </div>
            </div>

            <!-- Filter by Rating -->
            <div class="col-6 col-md-2">
              <label class="form-label small fw-bold text-navy mb-1">
                <i class="bi bi-star me-1 text-muted"></i> Điểm đánh giá
              </label>
              <select v-model="filters.diemDanhGia" class="form-select rounded-3" @change="handleSearch">
                <option value="">Tất cả điểm</option>
                <option value="5">5 sao (Xuất sắc)</option>
                <option value="4">4 sao (Tốt)</option>
                <option value="3">3 sao (Bình thường)</option>
                <option value="2">2 sao (Kém)</option>
                <option value="1">1 sao (Rất tệ)</option>
              </select>
            </div>

            <!-- Filter by Response Status -->
            <div class="col-6 col-md-2">
              <label class="form-label small fw-bold text-navy mb-1">
                <i class="bi bi-chat-dots me-1 text-muted"></i> Trạng thái
              </label>
              <select v-model="filters.daPhanHoi" class="form-select rounded-3" @change="handleSearch">
                <option value="">Tất cả</option>
                <option value="1">Đã phản hồi</option>
                <option value="0">Chưa phản hồi</option>
              </select>
            </div>

            <!-- Filter by Dates -->
            <div class="col-6 col-md-2">
              <label class="form-label small fw-bold text-navy mb-1">
                <i class="bi bi-calendar3 me-1 text-muted"></i> Từ ngày
              </label>
              <input
                v-model="filters.tuNgay"
                type="date"
                class="form-control rounded-3"
                @change="handleSearch"
              />
            </div>

            <div class="col-6 col-md-2">
              <label class="form-label small fw-bold text-navy mb-1">
                <i class="bi bi-calendar3 me-1 text-muted"></i> Đến ngày
              </label>
              <input
                v-model="filters.denNgay"
                type="date"
                class="form-control rounded-3"
                @change="handleSearch"
              />
            </div>

            <!-- Actions buttons -->
            <div class="col-12 d-flex justify-content-end gap-2 mt-3 pt-2 border-top">
              <button
                type="button"
                class="btn btn-sm btn-outline-secondary rounded-3 px-3"
                :disabled="isLoading"
                @click="resetFilters"
              >
                <i class="bi bi-arrow-counterclockwise me-1"></i> Đặt lại
              </button>
              <button
                type="button"
                class="btn btn-sm btn-teal text-white rounded-3 px-4 fw-semibold"
                :disabled="isLoading"
                @click="handleSearch"
              >
                <i class="bi bi-funnel me-1"></i> Áp dụng bộ lọc
              </button>
            </div>
          </div>
        </div>
      </div>

      <!-- 7. Main Table Card -->
      <div class="card border-0 shadow-sm rounded-4 bg-white overflow-hidden">
        <div class="card-header bg-white border-0 py-3 px-4 d-flex align-items-center justify-content-between">
          <div class="d-flex align-items-center gap-2">
            <h5 class="fw-bold text-navy mb-0">Danh Sách Đánh Giá Khách Hàng</h5>
            <span class="badge bg-light text-navy border rounded-pill px-2.5 py-1 small">
              {{ pagination.total }} kết quả
            </span>
          </div>
        </div>

        <div class="table-responsive">
          <table class="table table-hover align-middle mb-0 custom-table">
            <thead class="table-light">
              <tr class="text-navy small fw-bold text-uppercase" style="letter-spacing: 0.3px;">
                <th scope="col" class="ps-4" style="width: 70px;">ID</th>
                <th scope="col" style="width: 200px;">Khách hàng</th>
                <th scope="col" style="width: 200px;">Phòng & Lưu trú</th>
                <th scope="col" style="width: 130px;">Điểm số</th>
                <th scope="col">Nội dung nhận xét</th>
                <th scope="col" style="width: 160px;">Ngày đánh giá</th>
                <th scope="col" style="width: 150px;" class="text-center">Trạng thái</th>
                <th scope="col" style="width: 140px;" class="text-end pe-4">Thao tác</th>
              </tr>
            </thead>
            <tbody>
              <!-- Loading Skeleton -->
              <tr v-if="isLoading">
                <td colspan="8" class="text-center py-5">
                  <div class="spinner-border text-teal mb-2" role="status">
                    <span class="visually-hidden">Đang tải...</span>
                  </div>
                  <div class="text-muted small">Đang nạp dữ liệu đánh giá của khách hàng...</div>
                </td>
              </tr>

              <!-- Error State -->
              <tr v-else-if="tableError">
                <td colspan="8" class="text-center py-5">
                  <div class="text-danger mb-2">
                    <i class="bi bi-exclamation-triangle-fill fs-2"></i>
                  </div>
                  <h6 class="fw-bold text-navy mb-1">{{ tableError }}</h6>
                  <p class="text-muted small mb-3">Vui lòng kiểm tra quyền đăng nhập hoặc kết nối máy chủ.</p>
                  <button
                    type="button"
                    class="btn btn-sm btn-teal text-white rounded-3 px-3"
                    @click="fetchReviews(pagination.currentPage)"
                  >
                    <i class="bi bi-arrow-clockwise me-1"></i> Thử lại
                  </button>
                </td>
              </tr>

              <!-- Empty State -->
              <tr v-else-if="reviews.length === 0">
                <td colspan="8" class="text-center py-5">
                  <div class="text-muted mb-2">
                    <i class="bi bi-inbox fs-1"></i>
                  </div>
                  <h6 class="fw-bold text-navy mb-1">Không tìm thấy đánh giá nào</h6>
                  <p class="text-muted small mb-3">
                    Thử điều chỉnh từ khóa tìm kiếm hoặc làm mới bộ lọc để xem các đánh giá khác.
                  </p>
                  <button
                    type="button"
                    class="btn btn-sm btn-outline-teal rounded-3 px-3"
                    @click="resetFilters"
                  >
                    <i class="bi bi-arrow-counterclockwise me-1"></i> Đặt lại bộ lọc
                  </button>
                </td>
              </tr>

              <!-- Data Rows -->
              <tr
                v-for="item in reviews"
                v-else
                :key="item.id"
                class="review-row"
              >
                <!-- ID -->
                <td class="ps-4 fw-bold text-navy small">
                  #{{ item.id }}
                </td>

                <!-- Khách hàng (Bảo mật theo BR08.9: chỉ họ tên, không CCCD/SĐT) -->
                <td>
                  <div class="d-flex align-items-center gap-2">
                    <div class="avatar-circle bg-teal-subtle text-teal rounded-circle d-flex align-items-center justify-content-center fw-bold small">
                      {{ getCustomerInitials(item.khachHang?.hoTen) }}
                    </div>
                    <div>
                      <div class="fw-bold text-navy small">
                        {{ item.khachHang?.hoTen || 'Khách vãng lai' }}
                      </div>
                      <small class="text-muted" style="font-size: 0.75rem;">
                        Mã KH: #{{ item.maKhachHang }}
                      </small>
                    </div>
                  </div>
                </td>

                <!-- Phòng & Lưu trú -->
                <td>
                  <div class="fw-semibold text-navy small">
                    <i class="bi bi-door-open-fill text-teal me-1"></i>
                    {{ item.phong?.tenPhong || 'Phòng không xác định' }}
                  </div>
                  <div class="text-muted small" style="font-size: 0.75rem;">
                    {{ item.phong?.tenLoaiPhong || 'Loại phòng chuẩn' }}
                  </div>
                  <small class="text-muted d-block" style="font-size: 0.7rem;">
                    Lưu trú #{{ item.maLuuTru }}
                  </small>
                </td>

                <!-- Điểm số -->
                <td>
                  <div class="d-flex align-items-center gap-1">
                    <span
                      class="badge px-2 py-1 rounded-pill fw-bold"
                      :class="getRatingBadgeClass(item.diemDanhGia)"
                    >
                      <i class="bi bi-star-fill me-1"></i>{{ item.diemDanhGia }} / 5
                    </span>
                  </div>
                  <div class="stars-display mt-1">
                    <i
                      v-for="star in 5"
                      :key="star"
                      class="bi bi-star-fill text-warning me-0.5"
                      :class="{ 'text-muted-subtle opacity-25': star > item.diemDanhGia }"
                      style="font-size: 0.75rem;"
                    ></i>
                  </div>
                </td>

                <!-- Nội dung nhận xét -->
                <td>
                  <div class="review-comment text-navy small text-truncate-2" :title="item.noiDung">
                    "{{ item.noiDung }}"
                  </div>
                </td>

                <!-- Ngày đánh giá -->
                <td class="small text-muted">
                  <div class="d-flex align-items-center gap-1">
                    <i class="bi bi-calendar-event text-secondary" style="font-size: 0.75rem;"></i>
                    <span>{{ formatDate(item.ngayDanhGia) }}</span>
                  </div>
                </td>

                <!-- Trạng thái phản hồi -->
                <td class="text-center">
                  <span
                    v-if="item.daPhanHoi"
                    class="badge bg-teal-subtle text-teal border border-teal-subtle px-2.5 py-1 rounded-pill small fw-semibold"
                  >
                    <i class="bi bi-check-all me-1"></i> Đã phản hồi ({{ item.soLuongPhanHoi || item.phanHoi?.length || 1 }})
                  </span>
                  <span
                    v-else
                    class="badge bg-warning-subtle text-warning-emphasis border border-warning-subtle px-2.5 py-1 rounded-pill small fw-semibold"
                  >
                    <i class="bi bi-clock-history me-1"></i> Chưa phản hồi
                  </span>
                </td>

                <!-- Thao tác -->
                <td class="text-end pe-4">
                  <button
                    type="button"
                    class="btn btn-sm btn-outline-teal rounded-3 px-2.5 py-1 fw-semibold d-inline-flex align-items-center gap-1"
                    @click="openDetailModal(item)"
                  >
                    <i class="bi bi-chat-dots-fill"></i>
                    <span>Xem & Phản hồi</span>
                  </button>
                </td>
              </tr>
            </tbody>
          </table>
        </div>

        <!-- 8. Pagination -->
        <div
          v-if="pagination.total > 0"
          class="card-footer bg-white border-0 py-3 px-4 d-flex flex-wrap align-items-center justify-content-between gap-2"
        >
          <div class="small text-muted">
            Hiển thị trang <span class="fw-bold text-navy">{{ pagination.currentPage }}</span> /
            <span class="fw-bold text-navy">{{ pagination.lastPage }}</span>
            (Tổng cộng <span class="fw-bold text-navy">{{ pagination.total }}</span> đánh giá)
          </div>

          <nav v-if="pagination.lastPage > 1" aria-label="Page navigation">
            <ul class="pagination pagination-sm mb-0">
              <li class="page-item" :class="{ disabled: pagination.currentPage <= 1 }">
                <button
                  type="button"
                  class="page-link rounded-start-3"
                  @click="fetchReviews(pagination.currentPage - 1)"
                >
                  <i class="bi bi-chevron-left"></i>
                </button>
              </li>

              <li
                v-for="p in visiblePages"
                :key="p"
                class="page-item"
                :class="{ active: p === pagination.currentPage }"
              >
                <button
                  type="button"
                  class="page-link"
                  @click="fetchReviews(p)"
                >
                  {{ p }}
                </button>
              </li>

              <li class="page-item" :class="{ disabled: pagination.currentPage >= pagination.lastPage }">
                <button
                  type="button"
                  class="page-link rounded-end-3"
                  @click="fetchReviews(pagination.currentPage + 1)"
                >
                  <i class="bi bi-chevron-right"></i>
                </button>
              </li>
            </ul>
          </nav>
        </div>
      </div>
    </div>

    <!-- 9. Detail & Response Modal -->
    <div
      v-if="showModal && selectedReview"
      class="modal fade show d-block"
      tabindex="-1"
      role="dialog"
      aria-modal="true"
    >
      <div class="modal-dialog modal-dialog-centered modal-lg modal-dialog-scrollable">
        <div class="modal-content rounded-4 border-0 shadow-lg">
          <!-- Modal Header -->
          <div class="modal-header bg-navy text-white px-4 py-3 rounded-top-4">
            <div class="d-flex align-items-center gap-2">
              <div class="header-icon-box bg-white bg-opacity-25 text-white rounded-3 d-flex align-items-center justify-content-center p-2">
                <i class="bi bi-chat-quote-fill fs-5"></i>
              </div>
              <div>
                <h5 class="modal-title fw-bold mb-0">
                  Chi Tiết Đánh Giá #{{ selectedReview.id }}
                </h5>
                <small class="text-white-50">
                  Ngày gửi: {{ formatDate(selectedReview.ngayDanhGia) }}
                </small>
              </div>
            </div>
            <button
              type="button"
              class="btn-close btn-close-white"
              aria-label="Close"
              @click="closeDetailModal"
            ></button>
          </div>

          <!-- Modal Body -->
          <div class="modal-body p-4">
            <!-- Modal Internal Alert -->
            <div
              v-if="modalAlert.text"
              class="alert alert-dismissible fade show rounded-3 small mb-3 d-flex align-items-center"
              :class="modalAlert.type === 'success' ? 'alert-success border-success' : 'alert-danger border-danger'"
            >
              <i
                class="me-2"
                :class="modalAlert.type === 'success' ? 'bi bi-check-circle-fill' : 'bi bi-exclamation-triangle-fill'"
              ></i>
              <div class="flex-grow-1">{{ modalAlert.text }}</div>
              <button type="button" class="btn-close" @click="modalAlert.text = ''"></button>
            </div>

            <!-- Block 1: Thông tin lưu trú & khách hàng -->
            <div class="card border border-light-subtle rounded-3 bg-light-subtle mb-4">
              <div class="card-body p-3">
                <div class="row g-3">
                  <!-- Khách hàng -->
                  <div class="col-sm-6 col-md-3">
                    <span class="text-muted small d-block mb-1">Khách hàng</span>
                    <div class="fw-bold text-navy small">
                      <i class="bi bi-person-fill text-teal me-1"></i>
                      {{ selectedReview.khachHang?.hoTen || 'Khách vãng lai' }}
                    </div>
                    <small class="text-muted" style="font-size: 0.7rem;">Mã KH: #{{ selectedReview.maKhachHang }}</small>
                  </div>

                  <!-- Phòng -->
                  <div class="col-sm-6 col-md-3">
                    <span class="text-muted small d-block mb-1">Phòng & Loại phòng</span>
                    <div class="fw-bold text-navy small">
                      <i class="bi bi-door-open-fill text-teal me-1"></i>
                      {{ selectedReview.phong?.tenPhong || 'Phòng' }}
                    </div>
                    <small class="text-muted" style="font-size: 0.7rem;">{{ selectedReview.phong?.tenLoaiPhong || 'Chuẩn' }}</small>
                  </div>

                  <!-- Thời gian lưu trú -->
                  <div class="col-sm-6 col-md-3">
                    <span class="text-muted small d-block mb-1">Đợt lưu trú</span>
                    <div class="fw-semibold text-navy small">
                      Mã: #{{ selectedReview.maLuuTru }}
                    </div>
                    <small class="text-muted d-block" style="font-size: 0.7rem;">
                      {{ selectedReview.luuTru?.trangThai || 'Đã hoàn tất' }}
                    </small>
                  </div>

                  <!-- Đơn đặt phòng -->
                  <div class="col-sm-6 col-md-3">
                    <span class="text-muted small d-block mb-1">Ngày nhận - trả</span>
                    <div class="small fw-semibold text-navy" style="font-size: 0.75rem;">
                      {{ formatDateOnly(selectedReview.datPhong?.ngayNhanPhong) }}
                      <i class="bi bi-arrow-right mx-1 text-muted"></i>
                      {{ formatDateOnly(selectedReview.datPhong?.ngayTraPhong) }}
                    </div>
                  </div>
                </div>
              </div>
            </div>

            <!-- Block 2: Nội dung đánh giá của khách hàng -->
            <div class="mb-4">
              <div class="d-flex align-items-center justify-content-between mb-2">
                <h6 class="fw-bold text-navy mb-0">
                  <i class="bi bi-star-fill text-warning me-1"></i> Đánh Giá Của Khách Hàng
                </h6>
                <div class="d-flex align-items-center gap-1">
                  <span
                    class="badge px-2.5 py-1 rounded-pill fw-bold"
                    :class="getRatingBadgeClass(selectedReview.diemDanhGia)"
                  >
                    {{ selectedReview.diemDanhGia }} / 5 sao
                  </span>
                </div>
              </div>

              <!-- Sao trực quan -->
              <div class="mb-2">
                <i
                  v-for="s in 5"
                  :key="s"
                  class="bi bi-star-fill text-warning me-1"
                  :class="{ 'text-muted-subtle opacity-25': s > selectedReview.diemDanhGia }"
                  style="font-size: 1.1rem;"
                ></i>
              </div>

              <!-- Trích dẫn nội dung đánh giá -->
              <div class="p-3 rounded-3 bg-white border border-light-subtle shadow-sm quote-box">
                <p class="mb-0 text-navy fw-normal fst-italic">
                  "{{ selectedReview.noiDung }}"
                </p>
              </div>
            </div>

            <!-- Block 3: Lịch sử phản hồi của khách sạn (Append-only) -->
            <div class="mb-4">
              <div class="d-flex align-items-center justify-content-between mb-2">
                <h6 class="fw-bold text-navy mb-0">
                  <i class="bi bi-clock-history text-teal me-1"></i> Lịch Sử Phản Hồi
                </h6>
                <span class="badge bg-teal text-white rounded-pill px-2.5 py-1 small">
                  {{ selectedReview.phanHoi ? selectedReview.phanHoi.length : 0 }} phản hồi
                </span>
              </div>

              <!-- Danh sách phản hồi -->
              <div
                v-if="selectedReview.phanHoi && selectedReview.phanHoi.length > 0"
                class="timeline-responses d-flex flex-column gap-2.5"
              >
                <div
                  v-for="(resp, index) in selectedReview.phanHoi"
                  :key="resp.id || index"
                  class="card border-0 shadow-sm rounded-3 bg-teal-subtle bg-opacity-25 response-card"
                >
                  <div class="card-body p-3">
                    <div class="d-flex align-items-center justify-content-between mb-1.5">
                      <div class="d-flex align-items-center gap-2">
                        <div class="manager-avatar bg-teal text-white rounded-circle d-flex align-items-center justify-content-center fw-bold" style="width: 28px; height: 28px; font-size: 0.75rem;">
                          <i class="bi bi-person-fill"></i>
                        </div>
                        <div>
                          <span class="fw-bold text-navy small">
                            {{ resp.nhanVien?.hoTen || 'Quản lý khách sạn' }}
                          </span>
                          <span class="badge bg-navy text-white rounded-pill ms-1.5 px-2 py-0.5" style="font-size: 0.65rem;">
                            {{ resp.nhanVien?.chucVu || 'Quản lý' }}
                          </span>
                        </div>
                      </div>
                      <small class="text-muted" style="font-size: 0.72rem;">
                        <i class="bi bi-clock me-1"></i>
                        {{ formatDate(resp.ngayPhanHoi) }}
                      </small>
                    </div>
                    <p class="card-text text-navy small mb-0 ps-4 ms-1">
                      {{ resp.noiDung }}
                    </p>
                  </div>
                </div>
              </div>

              <!-- Khi chưa có phản hồi nào -->
              <div v-else class="text-center py-4 bg-light-subtle rounded-3 border border-dashed">
                <div class="text-muted mb-1">
                  <i class="bi bi-chat-left-dots fs-3"></i>
                </div>
                <div class="small fw-semibold text-navy">Chưa có phản hồi nào cho đánh giá này</div>
                <small class="text-muted">
                  Gửi phản hồi bên dưới để chăm sóc và giải đáp thắc mắc của khách hàng.
                </small>
              </div>
            </div>

            <!-- Block 4: Form gửi phản hồi mới (Append-only BR07.12) -->
            <div class="card border border-teal-subtle rounded-3 bg-white shadow-sm">
              <div class="card-header bg-teal-subtle bg-opacity-50 border-0 py-2.5 px-3">
                <div class="d-flex align-items-center justify-content-between">
                  <h6 class="fw-bold text-teal mb-0 small">
                    <i class="bi bi-send-fill me-1"></i> Gửi Phản Hồi Mới Của Quản Lý
                  </h6>
                  <small class="text-muted" style="font-size: 0.72rem;">
                    (Bảo toàn lịch sử theo BR07.12 & BR07.14)
                  </small>
                </div>
              </div>
              <div class="card-body p-3">
                <div class="mb-2">
                  <textarea
                    v-model="responseForm.noiDung"
                    class="form-control rounded-3"
                    :class="{ 'is-invalid': responseFormErrors.noiDung }"
                    rows="3"
                    maxlength="255"
                    placeholder="Nhập nội dung phản hồi gửi đến khách hàng (tối đa 255 ký tự)..."
                    :disabled="isSubmitting"
                  ></textarea>
                  <div v-if="responseFormErrors.noiDung" class="invalid-feedback">
                    {{ responseFormErrors.noiDung }}
                  </div>
                </div>

                <div class="d-flex align-items-center justify-content-between">
                  <small class="text-muted" style="font-size: 0.75rem;">
                    Ký tự:
                    <span :class="{ 'text-danger fw-bold': responseForm.noiDung.length >= 255 }">
                      {{ responseForm.noiDung.length }}
                    </span> / 255
                  </small>
                  <button
                    type="button"
                    class="btn btn-sm btn-teal text-white rounded-3 px-3 fw-semibold d-inline-flex align-items-center gap-1.5"
                    :disabled="isSubmitting || !responseForm.noiDung.trim()"
                    @click="submitResponse"
                  >
                    <span v-if="isSubmitting" class="spinner-border spinner-border-sm" role="status"></span>
                    <i v-else class="bi bi-send-fill"></i>
                    <span>Gửi phản hồi</span>
                  </button>
                </div>
              </div>
            </div>
          </div>

          <!-- Modal Footer -->
          <div class="modal-footer bg-light border-0 px-4 py-2.5 rounded-bottom-4">
            <button
              type="button"
              class="btn btn-sm btn-secondary rounded-3 px-3"
              @click="closeDetailModal"
            >
              Đóng
            </button>
          </div>
        </div>
      </div>
    </div>
    <!-- Modal Backdrop -->
    <div v-if="showModal" class="modal-backdrop fade show"></div>
  </div>
</template>

<script setup>
import { ref, reactive, computed, onMounted } from 'vue'
import axios from 'axios'
import { useRouter } from 'vue-router'

const router = useRouter()

// 1. Quản lý trạng thái và dữ liệu chính
const reviews = ref([])
const isLoading = ref(false)
const isSubmitting = ref(false)
const tableError = ref('')
const currentUser = ref({})

// Phân trang
const pagination = reactive({
  currentPage: 1,
  lastPage: 1,
  perPage: 10,
  total: 0,
})

// Bộ lọc & Tìm kiếm
const filters = reactive({
  keyword: '',
  diemDanhGia: '',
  daPhanHoi: '',
  tuNgay: '',
  denNgay: '',
})

// Thông báo hệ thống ngoài trang
const alertMessage = reactive({
  type: 'success', // 'success' | 'danger'
  text: '',
})

const setAlert = (type, text) => {
  alertMessage.type = type
  alertMessage.text = text
  if (type === 'success') {
    setTimeout(() => {
      if (alertMessage.text === text) {
        alertMessage.text = ''
      }
    }, 6000)
  }
}

const clearAlert = () => {
  alertMessage.text = ''
}

// 2. Metrics tổng quan (computed)
const summaryMetrics = computed(() => {
  const total = pagination.total || reviews.value.length
  let positiveCount = 0
  let respondedCount = 0
  let pendingCount = 0

  reviews.value.forEach((item) => {
    if (item.diemDanhGia >= 4) {
      positiveCount++
    }
    if (item.daPhanHoi) {
      respondedCount++
    } else {
      pendingCount++
    }
  })

  const positiveRate = total > 0 ? Math.round((positiveCount / reviews.value.length) * 100) : 100

  return {
    total,
    positiveCount,
    positiveRate,
    respondedCount,
    pendingCount,
  }
})

// 3. Quản lý Modal Chi Tiết & Gửi Phản Hồi
const showModal = ref(false)
const selectedReview = ref(null)

const responseForm = reactive({
  noiDung: '',
})

const responseFormErrors = reactive({
  noiDung: '',
})

const modalAlert = reactive({
  type: 'success',
  text: '',
})

const openDetailModal = async (review) => {
  selectedReview.value = { ...review }
  responseForm.noiDung = ''
  responseFormErrors.noiDung = ''
  modalAlert.text = ''
  showModal.value = true

  // Gọi API lấy chi tiết mới nhất của đánh giá kèm lịch sử phản hồi đầy đủ
  try {
    const res = await axios.get(`/api/v1/reviews/${review.id}`, {
      headers: getAuthHeaders(),
    })
    if (res.data && res.data.success && res.data.data) {
      selectedReview.value = res.data.data
    }
  } catch (err) {
    console.error('Không thể tải chi tiết đánh giá:', err)
  }
}

const closeDetailModal = () => {
  showModal.value = false
  selectedReview.value = null
  responseForm.noiDung = ''
  responseFormErrors.noiDung = ''
  modalAlert.text = ''
}

// 4. Định dạng và Tiện ích hiển thị
const formatDate = (dateStr) => {
  if (!dateStr) return '-'
  try {
    const d = new Date(dateStr)
    if (isNaN(d.getTime())) return dateStr
    return d.toLocaleString('vi-VN', {
      day: '2-digit',
      month: '2-digit',
      year: 'numeric',
      hour: '2-digit',
      minute: '2-digit',
    })
  } catch {
    return dateStr
  }
}

const formatDateOnly = (dateStr) => {
  if (!dateStr) return '-'
  try {
    const d = new Date(dateStr)
    if (isNaN(d.getTime())) return dateStr
    return d.toLocaleDateString('vi-VN', {
      day: '2-digit',
      month: '2-digit',
      year: 'numeric',
    })
  } catch {
    return dateStr
  }
}

const getCustomerInitials = (name) => {
  if (!name) return 'KH'
  const parts = name.trim().split(/\s+/)
  if (parts.length === 1) return parts[0].substring(0, 2).toUpperCase()
  return (parts[0][0] + parts[parts.length - 1][0]).toUpperCase()
}

const getRatingBadgeClass = (score) => {
  if (score >= 4) return 'bg-success text-white'
  if (score === 3) return 'bg-primary text-white'
  return 'bg-danger text-white'
}

// Phân trang hiển thị
const visiblePages = computed(() => {
  const pages = []
  const maxPages = 5
  let start = Math.max(1, pagination.currentPage - Math.floor(maxPages / 2))
  let end = Math.min(pagination.lastPage, start + maxPages - 1)

  if (end - start + 1 < maxPages) {
    start = Math.max(1, end - maxPages + 1)
  }

  for (let i = start; i <= end; i++) {
    pages.push(i)
  }
  return pages
})

// Header Token Authorization
const getAuthHeaders = () => {
  const token = localStorage.getItem('access_token')
  return token ? { Authorization: `Bearer ${token}` } : {}
}

const loadCurrentUser = () => {
  try {
    const userStr = localStorage.getItem('user')
    if (userStr) {
      currentUser.value = JSON.parse(userStr)
    }
  } catch (e) {
    console.error('Lỗi khi nạp thông tin user:', e)
  }
}

// Xử lý lỗi API tập trung
const handleApiError = (err, defaultMsg) => {
  const status = err.response?.status
  const resMsg = err.response?.data?.message

  if (status === 401) {
    setAlert('danger', 'Phiên làm việc đã hết hạn hoặc chưa đăng nhập. Vui lòng đăng nhập lại.')
    localStorage.removeItem('access_token')
    localStorage.removeItem('user')
    currentUser.value = {}
  } else if (status === 403) {
    setAlert('danger', resMsg || 'Truy cập bị từ chối (403): Chức năng này chỉ dành cho tài khoản Quản lý.')
  } else if (status === 404) {
    setAlert('danger', resMsg || 'Không tìm thấy đánh giá được yêu cầu (404).')
  } else if (status === 422) {
    setAlert('danger', resMsg || 'Dữ liệu đầu vào hoặc bộ lọc không hợp lệ (422).')
  } else {
    setAlert('danger', resMsg || defaultMsg || 'Đã có lỗi xảy ra từ máy chủ. Vui lòng thử lại sau.')
  }
}

// 5. API: Lấy danh sách đánh giá
const fetchReviews = async (page = 1) => {
  isLoading.value = true
  tableError.value = ''
  clearAlert()

  try {
    const params = {
      page,
      per_page: pagination.perPage,
    }

    if (filters.keyword.trim()) {
      params.keyword = filters.keyword.trim()
    }
    if (filters.diemDanhGia) {
      params.diemDanhGia = filters.diemDanhGia
    }
    if (filters.daPhanHoi !== '') {
      params.daPhanHoi = filters.daPhanHoi
    }
    if (filters.tuNgay) {
      params.tuNgay = filters.tuNgay
    }
    if (filters.denNgay) {
      params.denNgay = filters.denNgay
    }

    const response = await axios.get('/api/v1/reviews', {
      params,
      headers: getAuthHeaders(),
    })

    if (response.data && response.data.success) {
      reviews.value = response.data.data || []

      if (response.data.pagination) {
        pagination.currentPage = response.data.pagination.current_page
        pagination.lastPage = response.data.pagination.last_page
        pagination.perPage = response.data.pagination.per_page
        pagination.total = response.data.pagination.total
      } else {
        pagination.total = reviews.value.length
      }
    }
  } catch (err) {
    const status = err.response?.status
    const msg = err.response?.data?.message
    if (status === 403) {
      tableError.value = msg || 'Bạn không có quyền Quản lý để xem danh sách đánh giá này (403).'
    } else if (status === 401) {
      tableError.value = 'Chưa đăng nhập hoặc phiên đã hết hạn (401).'
    } else {
      tableError.value = msg || 'Không thể tải danh sách đánh giá. Vui lòng kiểm tra lại kết nối.'
    }
    handleApiError(err, 'Lỗi khi tải danh sách đánh giá')
  } finally {
    isLoading.value = false
  }
}

const handleSearch = () => {
  pagination.currentPage = 1
  fetchReviews(1)
}

const resetFilters = () => {
  filters.keyword = ''
  filters.diemDanhGia = ''
  filters.daPhanHoi = ''
  filters.tuNgay = ''
  filters.denNgay = ''
  pagination.currentPage = 1
  fetchReviews(1)
}

// 6. API: Gửi phản hồi mới cho đánh giá (UC25 - Append-only)
const submitResponse = async () => {
  responseFormErrors.noiDung = ''
  modalAlert.text = ''

  const content = responseForm.noiDung.trim()
  if (!content) {
    responseFormErrors.noiDung = 'Vui lòng nhập nội dung phản hồi.'
    return
  }

  if (content.length > 255) {
    responseFormErrors.noiDung = 'Nội dung phản hồi không được vượt quá 255 ký tự.'
    return
  }

  if (!selectedReview.value || !selectedReview.value.id) {
    modalAlert.type = 'danger'
    modalAlert.text = 'Đánh giá không hợp lệ.'
    return
  }

  isSubmitting.value = true

  try {
    const response = await axios.post(
      `/api/v1/reviews/${selectedReview.value.id}/responses`,
      { noiDung: content },
      { headers: getAuthHeaders() }
    )

    if (response.data && response.data.success && response.data.data) {
      const newResponse = response.data.data

      // Append vào lịch sử phản hồi trong modal
      if (!selectedReview.value.phanHoi) {
        selectedReview.value.phanHoi = []
      }
      selectedReview.value.phanHoi.push(newResponse)
      selectedReview.value.daPhanHoi = true
      selectedReview.value.soLuongPhanHoi = selectedReview.value.phanHoi.length

      // Cập nhật trạng thái của đánh giá trong danh sách bên ngoài
      const targetIndex = reviews.value.findIndex((r) => r.id === selectedReview.value.id)
      if (targetIndex !== -1) {
        reviews.value[targetIndex].daPhanHoi = true
        reviews.value[targetIndex].soLuongPhanHoi = selectedReview.value.phanHoi.length
        if (!reviews.value[targetIndex].phanHoi) {
          reviews.value[targetIndex].phanHoi = []
        }
        reviews.value[targetIndex].phanHoi.push(newResponse)
      }

      // Xóa form nội dung sau khi gửi thành công
      responseForm.noiDung = ''

      modalAlert.type = 'success'
      modalAlert.text = 'Gửi phản hồi cho khách hàng thành công!'

      setAlert('success', `Đã gửi phản hồi thành công cho đánh giá #${selectedReview.value.id}.`)
    }
  } catch (err) {
    const status = err.response?.status
    const msg = err.response?.data?.message

    if (status === 422) {
      const errors = err.response?.data?.errors
      if (errors && errors.noiDung) {
        responseFormErrors.noiDung = Array.isArray(errors.noiDung) ? errors.noiDung[0] : errors.noiDung
      } else {
        responseFormErrors.noiDung = msg || 'Dữ liệu không hợp lệ.'
      }
      modalAlert.type = 'danger'
      modalAlert.text = responseFormErrors.noiDung
    } else if (status === 403) {
      modalAlert.type = 'danger'
      modalAlert.text = msg || 'Bạn không có quyền Quản lý để gửi phản hồi này.'
    } else if (status === 404) {
      modalAlert.type = 'danger'
      modalAlert.text = msg || 'Đánh giá không tồn tại hoặc đã bị gỡ.'
    } else {
      modalAlert.type = 'danger'
      modalAlert.text = msg || 'Đã có lỗi xảy ra khi lưu phản hồi. Vui lòng thử lại.'
    }
  } finally {
    isSubmitting.value = false
  }
}

// 7. Quick Switch User (Phục vụ kiểm thử phân quyền RBAC)
const quickSwitchUser = async (username, password, role) => {
  isLoading.value = true
  clearAlert()

  try {
    const res = await axios.post('/api/v1/auth/login', {
      tenDangNhap: username,
      matKhau: password,
    })

    if (res.data && res.data.success && res.data.data) {
      const { access_token, user } = res.data.data
      localStorage.setItem('access_token', access_token)
      localStorage.setItem('user', JSON.stringify(user))
      currentUser.value = user

      setAlert('success', `Đã chuyển đổi sang tài khoản: ${username} (${role}).`)
      fetchReviews(1)
    }
  } catch (err) {
    handleApiError(err, 'Không thể chuyển đổi tài khoản')
  } finally {
    isLoading.value = false
  }
}

const handleLogout = () => {
  localStorage.removeItem('access_token')
  localStorage.removeItem('user')
  currentUser.value = {}
  setAlert('danger', 'Đã đăng xuất. Mọi yêu cầu API tiếp theo sẽ bị từ chối 401.')
  reviews.value = []
  tableError.value = 'Chưa xác thực (401). Vui lòng đăng nhập bằng tài khoản Quản lý.'
}

onMounted(() => {
  loadCurrentUser()
  fetchReviews(1)
})
</script>

<style scoped>
/* Design Tokens */
.text-navy {
  color: #1E3A5F !important;
}

.bg-navy {
  background-color: #1E3A5F !important;
}

.text-teal {
  color: #0F766E !important;
}

.bg-teal {
  background-color: #0F766E !important;
}

.btn-teal {
  background-color: #0F766E;
  border-color: #0F766E;
}

.btn-teal:hover {
  background-color: #0c625c;
  border-color: #0c625c;
}

.btn-outline-teal {
  color: #0F766E;
  border-color: #0F766E;
}

.btn-outline-teal:hover {
  background-color: #0F766E;
  color: #ffffff;
}

.bg-teal-subtle {
  background-color: rgba(15, 118, 110, 0.12) !important;
}

.border-teal-subtle {
  border-color: rgba(15, 118, 110, 0.25) !important;
}

.header-icon-box {
  width: 52px;
  height: 52px;
}

.metric-icon-box {
  width: 48px;
  height: 48px;
}

.metric-card {
  transition: transform 0.2s ease, box-shadow 0.2s ease;
}

.metric-card:hover {
  transform: translateY(-2px);
  box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.08) !important;
}

.custom-table th {
  border-bottom: 2px solid #e2e8f0;
}

.custom-table td {
  padding-top: 1rem;
  padding-bottom: 1rem;
}

.avatar-circle {
  width: 36px;
  height: 36px;
  flex-shrink: 0;
}

.text-truncate-2 {
  display: -webkit-box;
  -webkit-line-clamp: 2;
  -webkit-box-orient: vertical;
  overflow: hidden;
}

.quote-box {
  background-color: #f8fafc;
  border-left: 4px solid #0F766E !important;
}

.timeline-responses {
  max-height: 240px;
  overflow-y: auto;
}

.response-card {
  border-left: 3px solid #0F766E !important;
}

.spin-icon {
  animation: spin 1s linear infinite;
}

@keyframes spin {
  100% {
    transform: rotate(360deg);
  }
}
</style>

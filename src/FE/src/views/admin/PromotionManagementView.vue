<template>
  <div class="promotion-management-page py-4">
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
            Quản lý khuyến mãi
          </li>
        </ol>
      </nav>

      <!-- 2. Page Header -->
      <div class="row align-items-center mb-4 g-3">
        <div class="col-lg-8">
          <div class="d-flex align-items-center gap-3">
            <div class="header-icon-box bg-teal-subtle text-teal rounded-3 d-flex align-items-center justify-content-center">
              <i class="bi bi-percent fs-3"></i>
            </div>
            <div>
              <h2 class="fw-bold text-navy mb-1">Quản Lý Chương Trình Khuyến Mãi</h2>
              <p class="text-muted mb-0 small">
                Tra cứu, thiết lập ưu đãi giảm giá, thời hạn hiệu lực, điều kiện áp dụng và bảo toàn lịch sử đơn đặt phòng (UC23).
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
              Chế độ quản trị viên (Toàn quyền UC23)
            </span>
          </div>
        </div>
      </div>

      <!-- 3. Quick-Test Toolbar -->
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
                title="Xóa token để kiểm tra lỗi 401 Unauthorized"
                @click="quickSimulateUnauthenticated"
              >
                <i class="bi bi-door-closed me-1"></i> Xóa Token (401)
              </button>
            </div>

            <div class="d-flex align-items-center gap-2">
              <button
                type="button"
                class="btn btn-sm btn-outline-navy rounded-3 d-flex align-items-center gap-1"
                :disabled="isLoading"
                @click="refreshData"
              >
                <i class="bi bi-arrow-clockwise" :class="{ 'spin-icon': isLoading }"></i>
                Làm mới
              </button>
            </div>
          </div>
        </div>
      </div>

      <!-- 4. Global Alert / Notification Toast -->
      <div v-if="alertMessage.text" class="mb-4">
        <div
          class="alert alert-dismissible fade show rounded-4 border-0 shadow-sm d-flex align-items-center gap-3 p-3"
          :class="alertMessage.type === 'success' ? 'alert-success text-success-emphasis' : 'alert-danger text-danger-emphasis'"
          role="alert"
        >
          <i
            class="fs-4"
            :class="alertMessage.type === 'success' ? 'bi bi-check-circle-fill text-success' : 'bi bi-exclamation-triangle-fill text-danger'"
          ></i>
          <div class="flex-grow-1">
            <strong v-if="alertMessage.type === 'success'">Thành công! </strong>
            <strong v-else>Đã xảy ra lỗi! </strong>
            <span>{{ alertMessage.text }}</span>
          </div>
          <button
            type="button"
            class="btn-close"
            aria-label="Close"
            @click="clearAlert"
          ></button>
        </div>
      </div>

      <!-- 5. Summary Metrics Cards -->
      <div class="row g-3 mb-4">
        <div class="col-sm-6 col-xl-3">
          <div class="card border-0 shadow-sm rounded-4 h-100 bg-white">
            <div class="card-body p-3 d-flex align-items-center gap-3">
              <div class="stat-icon-wrapper rounded-3 bg-primary-subtle text-navy">
                <i class="bi bi-tags-fill"></i>
              </div>
              <div>
                <div class="text-muted small">Tổng chương trình</div>
                <h4 class="fw-bold text-navy mb-0">{{ summaryMetrics.total }}</h4>
              </div>
            </div>
          </div>
        </div>

        <div class="col-sm-6 col-xl-3">
          <div class="card border-0 shadow-sm rounded-4 h-100 bg-white">
            <div class="card-body p-3 d-flex align-items-center gap-3">
              <div class="stat-icon-wrapper rounded-3 bg-success-subtle text-teal">
                <i class="bi bi-check-circle-fill"></i>
              </div>
              <div>
                <div class="text-muted small">Đang áp dụng</div>
                <h4 class="fw-bold text-teal mb-0">{{ summaryMetrics.active }}</h4>
              </div>
            </div>
          </div>
        </div>

        <div class="col-sm-6 col-xl-3">
          <div class="card border-0 shadow-sm rounded-4 h-100 bg-white">
            <div class="card-body p-3 d-flex align-items-center gap-3">
              <div class="stat-icon-wrapper rounded-3 bg-warning-subtle text-warning">
                <i class="bi bi-clock-history"></i>
              </div>
              <div>
                <div class="text-muted small">Chưa áp dụng</div>
                <h4 class="fw-bold text-navy mb-0">{{ summaryMetrics.pending }}</h4>
              </div>
            </div>
          </div>
        </div>

        <div class="col-sm-6 col-xl-3">
          <div class="card border-0 shadow-sm rounded-4 h-100 bg-white">
            <div class="card-body p-3 d-flex align-items-center gap-3">
              <div class="stat-icon-wrapper rounded-3 bg-secondary-subtle text-secondary">
                <i class="bi bi-slash-circle-fill"></i>
              </div>
              <div>
                <div class="text-muted small">Ngừng áp dụng</div>
                <h4 class="fw-bold text-muted mb-0">{{ summaryMetrics.inactive }}</h4>
              </div>
            </div>
          </div>
        </div>
      </div>

      <!-- 6. Search, Filter and Actions Toolbar -->
      <div class="card border-0 shadow-sm rounded-4 mb-4 bg-white">
        <div class="card-body p-3">
          <div class="row g-2 align-items-center">
            <!-- Search Keyword -->
            <div class="col-lg-3 col-md-6">
              <div class="input-group input-group-sm">
                <span class="input-group-text bg-light border-end-0">
                  <i class="bi bi-search text-muted"></i>
                </span>
                <input
                  v-model="filters.keyword"
                  type="text"
                  class="form-control border-start-0 bg-light"
                  placeholder="Tìm theo tên hoặc mã ID..."
                  @keyup.enter="handleSearch"
                />
              </div>
            </div>

            <!-- Filter Status -->
            <div class="col-lg-2 col-md-3 col-sm-6">
              <select
                v-model="filters.trangThai"
                class="form-select form-select-sm bg-light"
                @change="handleSearch"
              >
                <option value="">Tất cả trạng thái</option>
                <option value="Đang áp dụng">Đang áp dụng</option>
                <option value="Chưa áp dụng">Chưa áp dụng</option>
                <option value="Ngừng áp dụng">Ngừng áp dụng</option>
              </select>
            </div>

            <!-- Filter Type -->
            <div class="col-lg-2 col-md-3 col-sm-6">
              <select
                v-model="filters.loaiKhuyenMai"
                class="form-select form-select-sm bg-light"
                @change="handleSearch"
              >
                <option value="">Tất cả loại giảm</option>
                <option value="Phần trăm">Phần trăm (%)</option>
                <option value="Tiền mặt">Tiền mặt (VNĐ)</option>
              </select>
            </div>

            <!-- Filter Validity -->
            <div class="col-lg-2 col-md-4 col-sm-6">
              <select
                v-model="filters.hieuLuc"
                class="form-select form-select-sm bg-light"
                @change="handleSearch"
              >
                <option value="">Tất cả hiệu lực</option>
                <option value="con_han">Còn thời hạn hiệu lực</option>
              </select>
            </div>

            <!-- Action Buttons -->
            <div class="col-lg-3 col-md-8 col-sm-6 d-flex gap-2 justify-content-lg-end">
              <button
                type="button"
                class="btn btn-sm btn-outline-secondary rounded-3"
                title="Xóa bộ lọc"
                :disabled="isLoading"
                @click="resetFilters"
              >
                <i class="bi bi-x-circle me-1"></i> Đặt lại
              </button>
              <button
                type="button"
                class="btn btn-sm btn-teal text-white rounded-3 fw-semibold d-flex align-items-center gap-1 shadow-sm px-3"
                @click="openCreateModal"
              >
                <i class="bi bi-plus-lg"></i>
                <span>Tạo khuyến mãi</span>
              </button>
            </div>
          </div>
        </div>
      </div>

      <!-- 7. Promotions List Table Card -->
      <div class="card border-0 shadow-sm rounded-4 overflow-hidden bg-white mb-4">
        <div class="table-responsive">
          <table class="table table-hover align-middle mb-0">
            <thead class="table-light text-navy text-nowrap">
              <tr>
                <th scope="col" class="py-3 ps-3" style="width: 70px;">Mã</th>
                <th scope="col" class="py-3">Tên chương trình</th>
                <th scope="col" class="py-3" style="width: 150px;">Mức giảm</th>
                <th scope="col" class="py-3" style="width: 220px;">Thời hạn hiệu lực</th>
                <th scope="col" class="py-3">Điều kiện áp dụng</th>
                <th scope="col" class="py-3 text-center" style="width: 140px;">Trạng thái</th>
                <th scope="col" class="py-3 text-end pe-3" style="width: 140px;">Thao tác</th>
              </tr>
            </thead>
            <tbody>
              <!-- Loading Skeleton -->
              <tr v-if="isLoading">
                <td colspan="7" class="text-center py-5">
                  <div class="spinner-border text-teal mb-2" role="status">
                    <span class="visually-hidden">Đang tải...</span>
                  </div>
                  <div class="text-muted small">Đang nạp dữ liệu chương trình khuyến mãi...</div>
                </td>
              </tr>

              <!-- Error State -->
              <tr v-else-if="tableError">
                <td colspan="7" class="text-center py-5">
                  <div class="text-danger mb-2">
                    <i class="bi bi-exclamation-triangle-fill fs-2"></i>
                  </div>
                  <h6 class="fw-bold text-navy mb-1">{{ tableError }}</h6>
                  <p class="text-muted small mb-3">Vui lòng kiểm tra lại quyền đăng nhập hoặc kết nối máy chủ.</p>
                  <button
                    type="button"
                    class="btn btn-sm btn-teal text-white rounded-3 px-3"
                    @click="fetchPromotions(pagination.currentPage)"
                  >
                    <i class="bi bi-arrow-clockwise me-1"></i> Thử lại
                  </button>
                </td>
              </tr>

              <!-- Empty State -->
              <tr v-else-if="promotions.length === 0">
                <td colspan="7" class="text-center py-5">
                  <div class="text-muted mb-2">
                    <i class="bi bi-inbox fs-1"></i>
                  </div>
                  <h6 class="fw-bold text-navy mb-1">Không tìm thấy chương trình khuyến mãi nào</h6>
                  <p class="text-muted small mb-3">
                    Thử điều chỉnh từ khóa tìm kiếm hoặc tạo chương trình ưu đãi mới cho khách sạn.
                  </p>
                  <button
                    type="button"
                    class="btn btn-sm btn-teal text-white rounded-3 px-3"
                    @click="openCreateModal"
                  >
                    <i class="bi bi-plus-lg me-1"></i> Tạo khuyến mãi mới
                  </button>
                </td>
              </tr>

              <!-- Data Rows -->
              <tr
                v-for="item in promotions"
                v-else
                :key="item.id"
                class="promo-row"
              >
                <!-- ID -->
                <td class="ps-3 fw-bold text-navy small">
                  #{{ item.id }}
                </td>

                <!-- Tên chương trình -->
                <td>
                  <div class="fw-bold text-navy">{{ item.tenKhuyenMai }}</div>
                  <div class="text-muted small d-flex align-items-center gap-1">
                    <i class="bi bi-clock text-secondary" style="font-size: 0.75rem;"></i>
                    <span style="font-size: 0.75rem;">Tạo lúc {{ formatDate(item.created_at) }}</span>
                  </div>
                </td>

                <!-- Loại & Mức giảm -->
                <td>
                  <div v-if="item.loaiKhuyenMai === 'Phần trăm'" class="d-flex align-items-center gap-1.5">
                    <span class="badge bg-teal text-white fw-bold px-2.5 py-1.5 rounded-3">
                      Giảm {{ item.giaTriGiam }}%
                    </span>
                  </div>
                  <div v-else class="d-flex align-items-center gap-1.5">
                    <span class="badge bg-primary-subtle text-primary border border-primary-subtle fw-bold px-2.5 py-1.5 rounded-3">
                      -{{ formatCurrency(item.giaTriGiam) }}
                    </span>
                  </div>
                  <small class="text-muted d-block mt-0.5" style="font-size: 0.72rem;">
                    {{ item.loaiKhuyenMai }}
                  </small>
                </td>

                <!-- Thời hạn hiệu lực -->
                <td>
                  <div class="small fw-semibold text-navy">
                    <i class="bi bi-calendar-event me-1 text-teal"></i>
                    {{ formatDate(item.ngayBatDau) }}
                  </div>
                  <div class="small text-muted">
                    <i class="bi bi-arrow-down-right me-1 text-danger"></i>
                    {{ formatDate(item.ngayKetThuc) }}
                  </div>
                  <div class="mt-1">
                    <span
                      class="badge"
                      :class="checkValidity(item.ngayBatDau, item.ngayKetThuc, item.trangThai).badgeClass"
                      style="font-size: 0.68rem;"
                    >
                      <i :class="checkValidity(item.ngayBatDau, item.ngayKetThuc, item.trangThai).icon"></i>
                      {{ checkValidity(item.ngayBatDau, item.ngayKetThuc, item.trangThai).text }}
                    </span>
                  </div>
                </td>

                <!-- Điều kiện áp dụng -->
                <td>
                  <div class="text-navy small text-truncate" style="max-width: 280px;" :title="item.dieuKienApDung">
                    {{ item.dieuKienApDung || '-' }}
                  </div>
                </td>

                <!-- Trạng thái -->
                <td class="text-center">
                  <span
                    class="badge rounded-pill px-3 py-1.5 fw-semibold"
                    :class="getStatusBadgeClass(item.trangThai)"
                  >
                    {{ item.trangThai }}
                  </span>
                </td>

                <!-- Thao tác -->
                <td class="text-end pe-3 text-nowrap">
                  <div class="btn-group btn-group-sm">
                    <!-- Xem chi tiết -->
                    <button
                      type="button"
                      class="btn btn-outline-secondary"
                      title="Xem chi tiết"
                      @click="openDetailModal(item)"
                    >
                      <i class="bi bi-eye"></i>
                    </button>

                    <!-- Chỉnh sửa -->
                    <button
                      type="button"
                      class="btn btn-outline-teal"
                      title="Chỉnh sửa khuyến mãi"
                      @click="openEditModal(item)"
                    >
                      <i class="bi bi-pencil-square"></i>
                    </button>

                    <!-- Ngừng áp dụng / Kích hoạt lại (Không xóa cứng - BR02.8) -->
                    <button
                      v-if="item.trangThai !== 'Ngừng áp dụng'"
                      type="button"
                      class="btn btn-outline-danger"
                      title="Ngừng áp dụng chương trình này"
                      @click="openToggleStatusModal(item, 'Ngừng áp dụng')"
                    >
                      <i class="bi bi-slash-circle"></i>
                    </button>
                    <button
                      v-else
                      type="button"
                      class="btn btn-outline-success"
                      title="Kích hoạt áp dụng lại"
                      @click="openToggleStatusModal(item, 'Đang áp dụng')"
                    >
                      <i class="bi bi-arrow-repeat"></i>
                    </button>
                  </div>
                </td>
              </tr>
            </tbody>
          </table>
        </div>

        <!-- 8. Pagination Footer -->
        <div v-if="!isLoading && pagination.total > 0" class="card-footer bg-white border-top p-3 d-flex flex-wrap justify-content-between align-items-center gap-2">
          <div class="small text-muted">
            Hiển thị <strong>{{ promotions.length }}</strong> / <strong>{{ pagination.total }}</strong> chương trình
            (Trang {{ pagination.currentPage }} / {{ pagination.lastPage }})
          </div>

          <div class="d-flex align-items-center gap-2">
            <button
              class="btn btn-sm btn-outline-secondary rounded-3"
              :disabled="pagination.currentPage <= 1 || isLoading"
              @click="changePage(pagination.currentPage - 1)"
            >
              <i class="bi bi-chevron-left me-1"></i> Trước
            </button>

            <span class="small fw-semibold text-navy px-2">
              {{ pagination.currentPage }} / {{ pagination.lastPage }}
            </span>

            <button
              class="btn btn-sm btn-outline-secondary rounded-3"
              :disabled="pagination.currentPage >= pagination.lastPage || isLoading"
              @click="changePage(pagination.currentPage + 1)"
            >
              Sau <i class="bi bi-chevron-right ms-1"></i>
            </button>
          </div>
        </div>
      </div>
    </div>

    <!-- ======================================================== -->
    <!-- MODAL 1: TẠO MỚI CHƯƠNG TRÌNH KHUYẾN MÃI                 -->
    <!-- ======================================================== -->
    <div
      v-if="showCreateModal"
      class="modal-backdrop fade show"
      style="z-index: 1040;"
    ></div>
    <div
      v-if="showCreateModal"
      class="modal fade show d-block"
      tabindex="-1"
      style="z-index: 1050;"
    >
      <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content border-0 shadow-lg rounded-4 overflow-hidden">
          <div class="modal-header bg-navy text-white px-4 py-3">
            <div class="d-flex align-items-center gap-2">
              <i class="bi bi-plus-circle-fill text-warning fs-5"></i>
              <h5 class="modal-title fw-bold mb-0">Tạo Chương Trình Khuyến Mãi Mới</h5>
            </div>
            <button
              type="button"
              class="btn-close btn-close-white"
              aria-label="Close"
              @click="closeCreateModal"
            ></button>
          </div>

          <div class="modal-body px-4 py-3">
            <!-- Quick-Fill Preset Buttons -->
            <div class="p-3 bg-light rounded-3 mb-3 border">
              <div class="d-flex align-items-center gap-2 mb-2">
                <i class="bi bi-magic text-teal"></i>
                <span class="small fw-bold text-navy">Mẫu điền nhanh (Quick-Fill):</span>
              </div>
              <div class="d-flex flex-wrap gap-2">
                <button
                  type="button"
                  class="btn btn-xs btn-outline-secondary rounded-2 bg-white"
                  @click="fillCreatePreset(1)"
                >
                  <i class="bi bi-sun text-warning me-1"></i> Ưu đãi cuối tuần 15%
                </button>
                <button
                  type="button"
                  class="btn btn-xs btn-outline-secondary rounded-2 bg-white"
                  @click="fillCreatePreset(2)"
                >
                  <i class="bi bi-cash-coin text-success me-1"></i> Chào hè giảm 200.000đ
                </button>
                <button
                  type="button"
                  class="btn btn-xs btn-outline-secondary rounded-2 bg-white"
                  @click="fillCreatePreset(3)"
                >
                  <i class="bi bi-gem text-primary me-1"></i> Tri ân khách hàng 10%
                </button>
              </div>
            </div>

            <!-- Error Banner -->
            <div v-if="formGeneralError" class="alert alert-danger rounded-3 py-2 px-3 small mb-3">
              <i class="bi bi-exclamation-circle-fill me-1"></i>
              {{ formGeneralError }}
            </div>

            <form @submit.prevent="submitCreatePromotion">
              <div class="row g-3">
                <!-- Tên chương trình -->
                <div class="col-12">
                  <label class="form-label small fw-bold text-navy">
                    Tên chương trình khuyến mãi <span class="text-danger">*</span>
                  </label>
                  <input
                    v-model="createForm.tenKhuyenMai"
                    type="text"
                    maxlength="100"
                    class="form-control rounded-3"
                    :class="{ 'is-invalid': formErrors.tenKhuyenMai }"
                    placeholder="Ví dụ: Ưu đãi cuối tuần 15%"
                  />
                  <div v-if="formErrors.tenKhuyenMai" class="invalid-feedback">
                    {{ formErrors.tenKhuyenMai[0] }}
                  </div>
                  <div class="form-text small text-muted">
                    Tên không được trùng lặp trong hệ thống và tối đa 100 ký tự.
                  </div>
                </div>

                <!-- Loại khuyến mãi -->
                <div class="col-md-6">
                  <label class="form-label small fw-bold text-navy">
                    Loại giảm giá <span class="text-danger">*</span>
                  </label>
                  <select
                    v-model="createForm.loaiKhuyenMai"
                    class="form-select rounded-3"
                    :class="{ 'is-invalid': formErrors.loaiKhuyenMai }"
                  >
                    <option value="Phần trăm">Phần trăm (%)</option>
                    <option value="Tiền mặt">Tiền mặt (VNĐ)</option>
                  </select>
                  <div v-if="formErrors.loaiKhuyenMai" class="invalid-feedback">
                    {{ formErrors.loaiKhuyenMai[0] }}
                  </div>
                </div>

                <!-- Giá trị giảm -->
                <div class="col-md-6">
                  <label class="form-label small fw-bold text-navy">
                    Mức giảm giá
                    <span v-if="createForm.loaiKhuyenMai === 'Phần trăm'">(1 - 100%)</span>
                    <span v-else>(VNĐ)</span>
                    <span class="text-danger">*</span>
                  </label>
                  <div class="input-group">
                    <input
                      v-model.number="createForm.giaTriGiam"
                      type="number"
                      class="form-control rounded-start-3"
                      :class="{ 'is-invalid': formErrors.giaTriGiam }"
                      :min="1"
                      :max="createForm.loaiKhuyenMai === 'Phần trăm' ? 100 : 100000000"
                      placeholder="Nhập mức giảm"
                    />
                    <span class="input-group-text rounded-end-3 bg-light">
                      {{ createForm.loaiKhuyenMai === 'Phần trăm' ? '%' : 'VNĐ' }}
                    </span>
                  </div>
                  <div v-if="formErrors.giaTriGiam" class="text-danger small mt-1">
                    {{ formErrors.giaTriGiam[0] }}
                  </div>
                  <div class="form-text small text-muted">
                    {{ createForm.loaiKhuyenMai === 'Phần trăm' ? 'Mức giảm phần trăm từ 1% đến 100%.' : 'Mức giảm tiền mặt phải lớn hơn 0 VNĐ.' }}
                  </div>
                </div>

                <!-- Ngày bắt đầu -->
                <div class="col-md-6">
                  <label class="form-label small fw-bold text-navy">
                    Thời điểm bắt đầu <span class="text-danger">*</span>
                  </label>
                  <input
                    v-model="createForm.ngayBatDau"
                    type="datetime-local"
                    class="form-control rounded-3"
                    :class="{ 'is-invalid': formErrors.ngayBatDau }"
                  />
                  <div v-if="formErrors.ngayBatDau" class="invalid-feedback">
                    {{ formErrors.ngayBatDau[0] }}
                  </div>
                </div>

                <!-- Ngày kết thúc -->
                <div class="col-md-6">
                  <label class="form-label small fw-bold text-navy">
                    Thời điểm kết thúc <span class="text-danger">*</span>
                  </label>
                  <input
                    v-model="createForm.ngayKetThuc"
                    type="datetime-local"
                    class="form-control rounded-3"
                    :class="{ 'is-invalid': formErrors.ngayKetThuc }"
                  />
                  <div v-if="formErrors.ngayKetThuc" class="invalid-feedback">
                    {{ formErrors.ngayKetThuc[0] }}
                  </div>
                  <div class="form-text small text-muted">
                    Ngày kết thúc phải diễn ra sau hoặc cùng ngày với ngày bắt đầu.
                  </div>
                </div>

                <!-- Điều kiện áp dụng có cấu trúc (BR02.7) -->
                <div class="col-md-8">
                  <label class="form-label small fw-bold text-navy">
                    Điều kiện áp dụng <span class="text-danger">*</span>
                  </label>
                  <div class="row g-2 mb-2">
                    <div class="col-sm-7">
                      <select
                        v-model="createCondition.type"
                        class="form-select rounded-3"
                        @change="applyStructuredCondition(createForm, createCondition)"
                      >
                        <option value="all">Tất cả đơn đặt phòng</option>
                        <option value="min_nights">Đặt tối thiểu N đêm</option>
                        <option value="first_booking">Chỉ áp dụng đặt phòng lần đầu</option>
                        <option value="room_type">Áp dụng theo hạng phòng</option>
                        <option value="weekend">Kỳ nghỉ cuối tuần (Thứ 6 – Chủ nhật)</option>
                        <option value="custom">Tùy chỉnh văn bản</option>
                      </select>
                    </div>
                    <div v-if="createCondition.type === 'min_nights'" class="col-sm-5">
                      <div class="input-group">
                        <input
                          v-model.number="createCondition.minNights"
                          type="number"
                          min="1"
                          max="30"
                          class="form-control rounded-start-3"
                          @input="applyStructuredCondition(createForm, createCondition)"
                        />
                        <span class="input-group-text">đêm</span>
                      </div>
                    </div>
                    <div v-if="createCondition.type === 'room_type'" class="col-sm-5">
                      <select
                        v-model="createCondition.roomTypeName"
                        class="form-select rounded-3"
                        @change="applyStructuredCondition(createForm, createCondition)"
                      >
                        <option value="" disabled>-- Chọn hạng phòng --</option>
                        <option v-for="rt in roomTypesCatalog" :key="rt.id" :value="rt.tenLoai">
                          {{ rt.tenLoai }}
                        </option>
                      </select>
                    </div>
                  </div>
                  <input
                    v-model="createForm.dieuKienApDung"
                    type="text"
                    maxlength="100"
                    class="form-control rounded-3"
                    :class="{ 'is-invalid': formErrors.dieuKienApDung }"
                    :readonly="createCondition.type !== 'custom'"
                    placeholder="Ví dụ: Áp dụng khi đặt phòng từ 2 đêm trở lên"
                  />
                  <div v-if="formErrors.dieuKienApDung" class="invalid-feedback">
                    {{ formErrors.dieuKienApDung[0] }}
                  </div>
                  <div class="form-text small text-muted">
                    Chọn mẫu điều kiện để hệ thống tự động kiểm tra ở bước đặt phòng (tối đa 100 ký tự).
                  </div>
                </div>

                <!-- Trạng thái -->
                <div class="col-md-4">
                  <label class="form-label small fw-bold text-navy">
                    Trạng thái khởi tạo <span class="text-danger">*</span>
                  </label>
                  <select
                    v-model="createForm.trangThai"
                    class="form-select rounded-3"
                    :class="{ 'is-invalid': formErrors.trangThai }"
                  >
                    <option value="Đang áp dụng">Đang áp dụng</option>
                    <option value="Chưa áp dụng">Chưa áp dụng</option>
                    <option value="Ngừng áp dụng">Ngừng áp dụng</option>
                  </select>
                  <div v-if="formErrors.trangThai" class="invalid-feedback">
                    {{ formErrors.trangThai[0] }}
                  </div>
                </div>
              </div>
            </form>
          </div>

          <div class="modal-footer bg-light px-4 py-3">
            <button
              type="button"
              class="btn btn-outline-secondary rounded-3"
              :disabled="isSubmitting"
              @click="closeCreateModal"
            >
              Hủy bỏ
            </button>
            <button
              type="button"
              class="btn btn-teal text-white rounded-3 fw-semibold px-4 d-flex align-items-center gap-2"
              :disabled="isSubmitting"
              @click="submitCreatePromotion"
            >
              <span
                v-if="isSubmitting"
                class="spinner-border spinner-border-sm"
                role="status"
                aria-hidden="true"
              ></span>
              <i v-else class="bi bi-check2-circle"></i>
              <span>Lưu chương trình</span>
            </button>
          </div>
        </div>
      </div>
    </div>

    <!-- ======================================================== -->
    <!-- MODAL 2: CHỈNH SỬA CHƯƠNG TRÌNH KHUYẾN MÃI               -->
    <!-- ======================================================== -->
    <div
      v-if="showEditModal"
      class="modal-backdrop fade show"
      style="z-index: 1040;"
    ></div>
    <div
      v-if="showEditModal"
      class="modal fade show d-block"
      tabindex="-1"
      style="z-index: 1050;"
    >
      <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content border-0 shadow-lg rounded-4 overflow-hidden">
          <div class="modal-header bg-navy text-white px-4 py-3">
            <div class="d-flex align-items-center gap-2">
              <i class="bi bi-pencil-square text-teal fs-5"></i>
              <h5 class="modal-title fw-bold mb-0">
                Chỉnh Sửa Khuyến Mãi #{{ selectedPromotion?.id }}
              </h5>
            </div>
            <button
              type="button"
              class="btn-close btn-close-white"
              aria-label="Close"
              @click="closeEditModal"
            ></button>
          </div>

          <div class="modal-body px-4 py-3">
            <!-- Cảnh báo bảo toàn lịch sử BR02.8 -->
            <div class="alert alert-info border-0 rounded-3 d-flex align-items-start gap-2 mb-3 py-2.5 px-3">
              <i class="bi bi-info-circle-fill fs-5 text-teal mt-0.5"></i>
              <div class="small">
                <strong>Quy tắc bảo toàn lịch sử (BR02.8):</strong>
                Việc cập nhật thông tin chương trình khuyến mãi sẽ chỉ áp dụng cho các lượt đặt phòng mới và
                <strong>không làm thay đổi</strong> giá trị ưu đãi đã ghi nhận của các đơn đặt phòng cũ.
              </div>
            </div>

            <!-- Error Banner -->
            <div v-if="formGeneralError" class="alert alert-danger rounded-3 py-2 px-3 small mb-3">
              <i class="bi bi-exclamation-circle-fill me-1"></i>
              {{ formGeneralError }}
            </div>

            <form @submit.prevent="submitEditPromotion">
              <div class="row g-3">
                <!-- Tên chương trình -->
                <div class="col-12">
                  <label class="form-label small fw-bold text-navy">
                    Tên chương trình khuyến mãi <span class="text-danger">*</span>
                  </label>
                  <input
                    v-model="editForm.tenKhuyenMai"
                    type="text"
                    maxlength="100"
                    class="form-control rounded-3"
                    :class="{ 'is-invalid': formErrors.tenKhuyenMai }"
                  />
                  <div v-if="formErrors.tenKhuyenMai" class="invalid-feedback">
                    {{ formErrors.tenKhuyenMai[0] }}
                  </div>
                </div>

                <!-- Loại khuyến mãi -->
                <div class="col-md-6">
                  <label class="form-label small fw-bold text-navy">
                    Loại giảm giá <span class="text-danger">*</span>
                  </label>
                  <select
                    v-model="editForm.loaiKhuyenMai"
                    class="form-select rounded-3"
                    :class="{ 'is-invalid': formErrors.loaiKhuyenMai }"
                  >
                    <option value="Phần trăm">Phần trăm (%)</option>
                    <option value="Tiền mặt">Tiền mặt (VNĐ)</option>
                  </select>
                  <div v-if="formErrors.loaiKhuyenMai" class="invalid-feedback">
                    {{ formErrors.loaiKhuyenMai[0] }}
                  </div>
                </div>

                <!-- Giá trị giảm -->
                <div class="col-md-6">
                  <label class="form-label small fw-bold text-navy">
                    Mức giảm giá
                    <span v-if="editForm.loaiKhuyenMai === 'Phần trăm'">(1 - 100%)</span>
                    <span v-else>(VNĐ)</span>
                    <span class="text-danger">*</span>
                  </label>
                  <div class="input-group">
                    <input
                      v-model.number="editForm.giaTriGiam"
                      type="number"
                      class="form-control rounded-start-3"
                      :class="{ 'is-invalid': formErrors.giaTriGiam }"
                      :min="1"
                      :max="editForm.loaiKhuyenMai === 'Phần trăm' ? 100 : 100000000"
                    />
                    <span class="input-group-text rounded-end-3 bg-light">
                      {{ editForm.loaiKhuyenMai === 'Phần trăm' ? '%' : 'VNĐ' }}
                    </span>
                  </div>
                  <div v-if="formErrors.giaTriGiam" class="text-danger small mt-1">
                    {{ formErrors.giaTriGiam[0] }}
                  </div>
                </div>

                <!-- Ngày bắt đầu -->
                <div class="col-md-6">
                  <label class="form-label small fw-bold text-navy">
                    Thời điểm bắt đầu <span class="text-danger">*</span>
                  </label>
                  <input
                    v-model="editForm.ngayBatDau"
                    type="datetime-local"
                    class="form-control rounded-3"
                    :class="{ 'is-invalid': formErrors.ngayBatDau }"
                  />
                  <div v-if="formErrors.ngayBatDau" class="invalid-feedback">
                    {{ formErrors.ngayBatDau[0] }}
                  </div>
                </div>

                <!-- Ngày kết thúc -->
                <div class="col-md-6">
                  <label class="form-label small fw-bold text-navy">
                    Thời điểm kết thúc <span class="text-danger">*</span>
                  </label>
                  <input
                    v-model="editForm.ngayKetThuc"
                    type="datetime-local"
                    class="form-control rounded-3"
                    :class="{ 'is-invalid': formErrors.ngayKetThuc }"
                  />
                  <div v-if="formErrors.ngayKetThuc" class="invalid-feedback">
                    {{ formErrors.ngayKetThuc[0] }}
                  </div>
                </div>

                <!-- Điều kiện áp dụng có cấu trúc (BR02.7) -->
                <div class="col-md-8">
                  <label class="form-label small fw-bold text-navy">
                    Điều kiện áp dụng <span class="text-danger">*</span>
                  </label>
                  <div class="row g-2 mb-2">
                    <div class="col-sm-7">
                      <select
                        v-model="editCondition.type"
                        class="form-select rounded-3"
                        @change="applyStructuredCondition(editForm, editCondition)"
                      >
                        <option value="all">Tất cả đơn đặt phòng</option>
                        <option value="min_nights">Đặt tối thiểu N đêm</option>
                        <option value="first_booking">Chỉ áp dụng đặt phòng lần đầu</option>
                        <option value="room_type">Áp dụng theo hạng phòng</option>
                        <option value="weekend">Kỳ nghỉ cuối tuần (Thứ 6 – Chủ nhật)</option>
                        <option value="custom">Tùy chỉnh văn bản</option>
                      </select>
                    </div>
                    <div v-if="editCondition.type === 'min_nights'" class="col-sm-5">
                      <div class="input-group">
                        <input
                          v-model.number="editCondition.minNights"
                          type="number"
                          min="1"
                          max="30"
                          class="form-control rounded-start-3"
                          @input="applyStructuredCondition(editForm, editCondition)"
                        />
                        <span class="input-group-text">đêm</span>
                      </div>
                    </div>
                    <div v-if="editCondition.type === 'room_type'" class="col-sm-5">
                      <select
                        v-model="editCondition.roomTypeName"
                        class="form-select rounded-3"
                        @change="applyStructuredCondition(editForm, editCondition)"
                      >
                        <option value="" disabled>-- Chọn hạng phòng --</option>
                        <option v-for="rt in roomTypesCatalog" :key="rt.id" :value="rt.tenLoai">
                          {{ rt.tenLoai }}
                        </option>
                      </select>
                    </div>
                  </div>
                  <input
                    v-model="editForm.dieuKienApDung"
                    type="text"
                    maxlength="100"
                    class="form-control rounded-3"
                    :class="{ 'is-invalid': formErrors.dieuKienApDung }"
                    :readonly="editCondition.type !== 'custom'"
                  />
                  <div v-if="formErrors.dieuKienApDung" class="invalid-feedback">
                    {{ formErrors.dieuKienApDung[0] }}
                  </div>
                </div>

                <!-- Trạng thái -->
                <div class="col-md-4">
                  <label class="form-label small fw-bold text-navy">
                    Trạng thái <span class="text-danger">*</span>
                  </label>
                  <select
                    v-model="editForm.trangThai"
                    class="form-select rounded-3"
                    :class="{ 'is-invalid': formErrors.trangThai }"
                  >
                    <option value="Đang áp dụng">Đang áp dụng</option>
                    <option value="Chưa áp dụng">Chưa áp dụng</option>
                    <option value="Ngừng áp dụng">Ngừng áp dụng</option>
                  </select>
                  <div v-if="formErrors.trangThai" class="invalid-feedback">
                    {{ formErrors.trangThai[0] }}
                  </div>
                </div>
              </div>
            </form>
          </div>

          <div class="modal-footer bg-light px-4 py-3">
            <button
              type="button"
              class="btn btn-outline-secondary rounded-3"
              :disabled="isSubmitting"
              @click="closeEditModal"
            >
              Hủy bỏ
            </button>
            <button
              type="button"
              class="btn btn-teal text-white rounded-3 fw-semibold px-4 d-flex align-items-center gap-2"
              :disabled="isSubmitting"
              @click="submitEditPromotion"
            >
              <span
                v-if="isSubmitting"
                class="spinner-border spinner-border-sm"
                role="status"
                aria-hidden="true"
              ></span>
              <i v-else class="bi bi-save"></i>
              <span>Cập nhật khuyến mãi</span>
            </button>
          </div>
        </div>
      </div>
    </div>

    <!-- ======================================================== -->
    <!-- MODAL 3: XEM CHI TIẾT CHƯƠNG TRÌNH KHUYẾN MÃI           -->
    <!-- ======================================================== -->
    <div
      v-if="showDetailModal"
      class="modal-backdrop fade show"
      style="z-index: 1040;"
    ></div>
    <div
      v-if="showDetailModal && selectedPromotion"
      class="modal fade show d-block"
      tabindex="-1"
      style="z-index: 1050;"
    >
      <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content border-0 shadow-lg rounded-4 overflow-hidden">
          <div class="modal-header bg-navy text-white px-4 py-3">
            <div class="d-flex align-items-center gap-2">
              <i class="bi bi-ticket-detailed-fill text-warning fs-5"></i>
              <h5 class="modal-title fw-bold mb-0">
                Chi Tiết Chương Trình Khuyến Mãi #{{ selectedPromotion.id }}
              </h5>
            </div>
            <button
              type="button"
              class="btn-close btn-close-white"
              aria-label="Close"
              @click="closeDetailModal"
            ></button>
          </div>

          <div class="modal-body px-4 py-4">
            <!-- Tên & Trạng thái -->
            <div class="d-flex align-items-center justify-content-between mb-3 border-bottom pb-3">
              <div>
                <h4 class="fw-bold text-navy mb-1">{{ selectedPromotion.tenKhuyenMai }}</h4>
                <div class="text-muted small">Mã định danh hệ thống: #{{ selectedPromotion.id }}</div>
              </div>
              <span
                class="badge rounded-pill px-3 py-2 fw-semibold fs-6"
                :class="getStatusBadgeClass(selectedPromotion.trangThai)"
              >
                {{ selectedPromotion.trangThai }}
              </span>
            </div>

            <!-- Khối thông tin chính -->
            <div class="row g-3 mb-4">
              <div class="col-md-6">
                <div class="p-3 border rounded-3 bg-light">
                  <div class="text-muted small mb-1">Loại & Mức giảm giá</div>
                  <h5 class="fw-bold text-teal mb-0">
                    <span v-if="selectedPromotion.loaiKhuyenMai === 'Phần trăm'">
                      Giảm {{ selectedPromotion.giaTriGiam }}%
                    </span>
                    <span v-else>
                      Giảm {{ formatCurrency(selectedPromotion.giaTriGiam) }}
                    </span>
                  </h5>
                  <small class="text-muted">Phương thức tính: {{ selectedPromotion.loaiKhuyenMai }}</small>
                </div>
              </div>

              <div class="col-md-6">
                <div class="p-3 border rounded-3 bg-light">
                  <div class="text-muted small mb-1">Thời hạn hiệu lực</div>
                  <div class="fw-bold text-navy small mb-0.5">
                    <i class="bi bi-play-circle text-success me-1"></i> Bắt đầu: {{ formatDate(selectedPromotion.ngayBatDau) }}
                  </div>
                  <div class="fw-bold text-danger small">
                    <i class="bi bi-stop-circle text-danger me-1"></i> Kết thúc: {{ formatDate(selectedPromotion.ngayKetThuc) }}
                  </div>
                  <div class="mt-1">
                    <span
                      class="badge"
                      :class="checkValidity(selectedPromotion.ngayBatDau, selectedPromotion.ngayKetThuc, selectedPromotion.trangThai).badgeClass"
                      style="font-size: 0.7rem;"
                    >
                      {{ checkValidity(selectedPromotion.ngayBatDau, selectedPromotion.ngayKetThuc, selectedPromotion.trangThai).text }}
                    </span>
                  </div>
                </div>
              </div>

              <div class="col-12">
                <div class="p-3 border rounded-3 bg-light">
                  <div class="text-muted small mb-1">Điều kiện áp dụng</div>
                  <div class="fw-semibold text-navy">
                    {{ selectedPromotion.dieuKienApDung || 'Không có điều kiện đặc biệt' }}
                  </div>
                </div>
              </div>
            </div>

            <!-- Thông tin tạo & cập nhật -->
            <div class="p-2.5 rounded-3 bg-light text-muted small d-flex justify-content-between flex-wrap gap-2">
              <span><strong>Mã hệ thống:</strong> #{{ selectedPromotion.id }}</span>
              <span v-if="selectedPromotion.created_at">
                <strong>Ngày tạo:</strong> {{ formatDate(selectedPromotion.created_at) }}
              </span>
              <span v-if="selectedPromotion.updated_at">
                <strong>Cập nhật lần cuối:</strong> {{ formatDate(selectedPromotion.updated_at) }}
              </span>
            </div>
          </div>

          <div class="modal-footer bg-light px-4 py-3">
            <button
              type="button"
              class="btn btn-outline-secondary rounded-3"
              @click="closeDetailModal"
            >
              Đóng
            </button>
            <button
              type="button"
              class="btn btn-teal text-white rounded-3 fw-semibold px-3 d-flex align-items-center gap-1"
              @click="switchToEditModal"
            >
              <i class="bi bi-pencil-square"></i>
              <span>Chỉnh sửa chương trình</span>
            </button>
          </div>
        </div>
      </div>
    </div>

    <!-- ======================================================== -->
    <!-- MODAL 4: XÁC NHẬN ĐỔI TRẠNG THÁI (NGỪNG/ÁP DỤNG - BR02.8) -->
    <!-- ======================================================== -->
    <div
      v-if="showStatusModal"
      class="modal-backdrop fade show"
      style="z-index: 1040;"
    ></div>
    <div
      v-if="showStatusModal && selectedPromotion"
      class="modal fade show d-block"
      tabindex="-1"
      style="z-index: 1050;"
    >
      <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg rounded-4 overflow-hidden">
          <div
            class="modal-header px-4 py-3 text-white"
            :class="targetStatus === 'Ngừng áp dụng' ? 'bg-danger' : 'bg-teal'"
          >
            <div class="d-flex align-items-center gap-2">
              <i
                class="fs-5"
                :class="targetStatus === 'Ngừng áp dụng' ? 'bi bi-slash-circle-fill' : 'bi bi-check-circle-fill'"
              ></i>
              <h5 class="modal-title fw-bold mb-0">
                {{ targetStatus === 'Ngừng áp dụng' ? 'Ngừng Áp Dụng Khuyến Mãi' : 'Kích Hoạt Khuyến Mãi' }}
              </h5>
            </div>
            <button
              type="button"
              class="btn-close btn-close-white"
              aria-label="Close"
              @click="closeStatusModal"
            ></button>
          </div>

          <div class="modal-body px-4 py-3">
            <div v-if="targetStatus === 'Ngừng áp dụng'">
              <p class="text-navy mb-2">
                Bạn có chắc chắn muốn chuyển chương trình khuyến mãi
                <strong>"{{ selectedPromotion.tenKhuyenMai }}"</strong> sang trạng thái
                <span class="badge bg-secondary">Ngừng áp dụng</span>?
              </p>
              <div class="alert alert-warning border-0 rounded-3 small mb-0 py-2.5 px-3">
                <i class="bi bi-shield-check me-1"></i>
                <strong>Quy định hệ thống (BR02.8):</strong>
                Chương trình khuyến mãi sẽ không bị xóa cứng khỏi cơ sở dữ liệu nhằm bảo toàn lịch sử các đơn đặt phòng đã từng áp dụng. Khách hàng sẽ không thể sử dụng chương trình này cho các lượt đặt phòng tiếp theo.
              </div>
            </div>
            <div v-else>
              <p class="text-navy mb-0">
                Bạn có chắc chắn muốn kích hoạt lại chương trình khuyến mãi
                <strong>"{{ selectedPromotion.tenKhuyenMai }}"</strong> sang trạng thái
                <span class="badge bg-teal text-white">Đang áp dụng</span>?
              </p>
            </div>

            <!-- Error in status modal -->
            <div v-if="statusModalError" class="alert alert-danger rounded-3 py-2 px-3 small mt-3 mb-0">
              <i class="bi bi-exclamation-circle-fill me-1"></i>
              {{ statusModalError }}
            </div>
          </div>

          <div class="modal-footer bg-light px-4 py-3">
            <button
              type="button"
              class="btn btn-outline-secondary rounded-3"
              :disabled="isSubmitting"
              @click="closeStatusModal"
            >
              Hủy bỏ
            </button>
            <button
              type="button"
              class="btn rounded-3 fw-semibold px-4 d-flex align-items-center gap-2"
              :class="targetStatus === 'Ngừng áp dụng' ? 'btn-danger' : 'btn-teal text-white'"
              :disabled="isSubmitting"
              @click="confirmChangeStatus"
            >
              <span
                v-if="isSubmitting"
                class="spinner-border spinner-border-sm"
                role="status"
                aria-hidden="true"
              ></span>
              <span v-else>
                {{ targetStatus === 'Ngừng áp dụng' ? 'Xác nhận ngừng áp dụng' : 'Xác nhận kích hoạt' }}
              </span>
            </button>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, reactive, computed, onMounted } from 'vue'
import axios from 'axios'
import { useRouter } from 'vue-router'

const router = useRouter()

// 1. Quản lý trạng thái và dữ liệu chính
const promotions = ref([])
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
  trangThai: '',
  loaiKhuyenMai: '',
  hieuLuc: '',
})

// Thông báo hệ thống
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

// 2. Metrics tổng quan
const summaryMetrics = computed(() => {
  const total = pagination.total || promotions.value.length
  let active = 0
  let pending = 0
  let inactive = 0

  promotions.value.forEach((item) => {
    if (item.trangThai === 'Đang áp dụng') {
      active++
    } else if (item.trangThai === 'Chưa áp dụng') {
      pending++
    } else {
      inactive++
    }
  })

  return {
    total,
    active,
    pending,
    inactive,
  }
})

// 3. Modals state
const showCreateModal = ref(false)
const showEditModal = ref(false)
const showDetailModal = ref(false)
const showStatusModal = ref(false)

const selectedPromotion = ref(null)
const targetStatus = ref('Ngừng áp dụng')
const statusModalError = ref('')

// Helpers cho form datetime
const toDatetimeLocal = (dateStr) => {
  if (!dateStr) return ''
  const d = new Date(dateStr)
  if (isNaN(d.getTime())) return ''
  const pad = (n) => String(n).padStart(2, '0')
  return `${d.getFullYear()}-${pad(d.getMonth() + 1)}-${pad(d.getDate())}T${pad(d.getHours())}:${pad(d.getMinutes())}`
}

const formatForBackend = (dtLocal) => {
  if (!dtLocal) return ''
  // If it has 'T', replace with ' ' and add seconds if needed
  let cleaned = dtLocal.replace('T', ' ')
  if (cleaned.length === 16) {
    cleaned += ':00'
  }
  return cleaned
}

// Forms
const createForm = reactive({
  tenKhuyenMai: '',
  loaiKhuyenMai: 'Phần trăm',
  giaTriGiam: 10,
  ngayBatDau: '',
  ngayKetThuc: '',
  dieuKienApDung: '',
  trangThai: 'Đang áp dụng',
})

const editForm = reactive({
  tenKhuyenMai: '',
  loaiKhuyenMai: 'Phần trăm',
  giaTriGiam: 0,
  ngayBatDau: '',
  ngayKetThuc: '',
  dieuKienApDung: '',
  trangThai: 'Đang áp dụng',
})

const roomTypesCatalog = ref([])

const createCondition = reactive({
  type: 'min_nights',
  minNights: 2,
  roomTypeName: '',
})

const editCondition = reactive({
  type: 'custom',
  minNights: 2,
  roomTypeName: '',
})

const applyStructuredCondition = (targetForm, condState) => {
  if (condState.type === 'all') {
    targetForm.dieuKienApDung = 'Áp dụng cho tất cả đơn đặt phòng'
  } else if (condState.type === 'min_nights') {
    const nights = Math.max(1, Number(condState.minNights || 1))
    condState.minNights = nights
    targetForm.dieuKienApDung = `Áp dụng khi đặt phòng từ ${nights} đêm trở lên`
  } else if (condState.type === 'first_booking') {
    targetForm.dieuKienApDung = 'Áp dụng cho tất cả đơn đặt phòng lần đầu'
  } else if (condState.type === 'room_type') {
    if (!condState.roomTypeName && roomTypesCatalog.value.length > 0) {
      condState.roomTypeName = roomTypesCatalog.value[0].tenLoai
    }
    targetForm.dieuKienApDung = condState.roomTypeName
      ? `Áp dụng cho hạng phòng ${condState.roomTypeName}`
      : 'Áp dụng cho hạng phòng'
  } else if (condState.type === 'weekend') {
    targetForm.dieuKienApDung = 'Áp dụng cho kỳ nghỉ cuối tuần (Thứ 6 - Chủ nhật)'
  }
}

const detectStructuredCondition = (conditionStr, condState) => {
  const raw = String(conditionStr || '').trim()
  const lower = raw.toLowerCase()

  const nightsMatch = lower.match(/(?:từ|tối thiểu)\s+(\d+)\s+đêm/)
  if (nightsMatch) {
    condState.type = 'min_nights'
    condState.minNights = Math.max(1, Number(nightsMatch[1]))
    return
  }

  if (lower.includes('lần đầu')) {
    condState.type = 'first_booking'
    return
  }

  if (lower.includes('cuối tuần') || /thứ\s*6.*thứ\s*7/.test(lower)) {
    condState.type = 'weekend'
    return
  }

  const typeMatch = raw.match(/hạng phòng\s+(.+)$/i)
  if (typeMatch) {
    condState.type = 'room_type'
    condState.roomTypeName = typeMatch[1].trim()
    return
  }

  if (lower === 'áp dụng cho tất cả đơn đặt phòng') {
    condState.type = 'all'
    return
  }

  condState.type = 'custom'
}

const fetchRoomTypesCatalog = async () => {
  try {
    const res = await axios.get('/api/v1/room-types/public', {
      headers: { Accept: 'application/json' },
    })
    if (res.data?.success && Array.isArray(res.data.data)) {
      roomTypesCatalog.value = res.data.data
    }
  } catch (e) {
    console.error('Không thể tải danh mục loại phòng:', e)
  }
}

const formErrors = ref({})
const formGeneralError = ref('')

// 4. Formatters & Helpers
const formatCurrency = (val) => {
  if (val === null || val === undefined || isNaN(val)) return '0 ₫'
  return new Intl.NumberFormat('vi-VN', {
    style: 'currency',
    currency: 'VND',
    maximumFractionDigits: 0,
  }).format(val)
}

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

const getStatusBadgeClass = (status) => {
  switch (status) {
    case 'Đang áp dụng':
      return 'bg-teal text-white'
    case 'Chưa áp dụng':
      return 'bg-warning-subtle text-dark border border-warning'
    case 'Ngừng áp dụng':
      return 'bg-secondary text-white'
    default:
      return 'bg-light text-dark'
  }
}

const checkValidity = (startStr, endStr, status) => {
  if (status === 'Ngừng áp dụng') {
    return {
      text: 'Đã ngừng áp dụng',
      badgeClass: 'bg-secondary-subtle text-secondary border border-secondary-subtle',
      icon: 'bi bi-slash-circle me-1',
    }
  }

  const now = new Date()
  const start = new Date(startStr)
  const end = new Date(endStr)

  if (now < start) {
    return {
      text: 'Chưa tới hạn',
      badgeClass: 'bg-info-subtle text-info-emphasis border border-info-subtle',
      icon: 'bi bi-clock me-1',
    }
  }

  if (now > end) {
    return {
      text: 'Đã hết hạn',
      badgeClass: 'bg-danger-subtle text-danger border border-danger-subtle',
      icon: 'bi bi-exclamation-octagon me-1',
    }
  }

  return {
    text: 'Đang trong thời hạn',
    badgeClass: 'bg-success-subtle text-teal border border-success-subtle',
    icon: 'bi bi-check2-circle me-1',
  }
}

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
    console.error('Không thể nạp thông tin user:', e)
  }
}

const handleApiError = (err, defaultMsg) => {
  const status = err.response?.status
  const resMsg = err.response?.data?.message

  if (status === 401) {
    setAlert('danger', 'Phiên làm việc đã hết hạn hoặc chưa đăng nhập. Vui lòng đăng nhập lại.')
  } else if (status === 403) {
    setAlert('danger', 'Truy cập bị từ chối (403): Bạn không có quyền Quản lý để thao tác chức năng này.')
  } else if (status === 404) {
    setAlert('danger', resMsg || 'Không tìm thấy tài nguyên yêu cầu (404).')
  } else if (status === 409) {
    setAlert('danger', resMsg || 'Xung đột dữ liệu (409): Tên khuyến mãi đã tồn tại.')
  } else if (status === 422) {
    setAlert('danger', resMsg || 'Dữ liệu không hợp lệ. Vui lòng kiểm tra lại các trường nhập.')
  } else {
    setAlert('danger', resMsg || defaultMsg || 'Lỗi hệ thống. Vui lòng thử lại sau.')
  }
}

// 5. API Calls
const fetchPromotions = async (page = 1) => {
  isLoading.value = true
  tableError.value = ''
  clearAlert()

  try {
    const params = {
      page,
      per_page: pagination.perPage,
    }

    if (filters.keyword.trim()) {
      params.search = filters.keyword.trim()
    }
    if (filters.trangThai) {
      params.trangThai = filters.trangThai
    }
    if (filters.loaiKhuyenMai) {
      params.loaiKhuyenMai = filters.loaiKhuyenMai
    }
    if (filters.hieuLuc) {
      params.hieuLuc = filters.hieuLuc
    }

    const response = await axios.get('/api/v1/promotions', {
      params,
      headers: getAuthHeaders(),
    })

    if (response.data && response.data.success) {
      promotions.value = response.data.data || []

      if (response.data.meta && response.data.meta.pagination) {
        pagination.currentPage = response.data.meta.pagination.current_page
        pagination.lastPage = response.data.meta.pagination.last_page
        pagination.total = response.data.meta.pagination.total
      } else {
        pagination.currentPage = 1
        pagination.lastPage = 1
        pagination.total = promotions.value.length
      }
    }
  } catch (err) {
    const status = err.response?.status
    if (status === 401) {
      tableError.value = 'Chưa đăng nhập hoặc phiên xác thực đã hết hạn (401 Unauthorized).'
    } else if (status === 403) {
      tableError.value = 'Bạn không có quyền thực hiện chức năng này. Chỉ Quản lý mới được truy cập (403 Forbidden).'
    } else {
      tableError.value = err.response?.data?.message || 'Không thể nạp danh sách chương trình khuyến mãi.'
    }
  } finally {
    isLoading.value = false
  }
}

const handleSearch = () => {
  fetchPromotions(1)
}

const resetFilters = () => {
  filters.keyword = ''
  filters.trangThai = ''
  filters.loaiKhuyenMai = ''
  filters.hieuLuc = ''
  fetchPromotions(1)
}

const refreshData = () => {
  fetchPromotions(pagination.currentPage)
}

const changePage = (newPage) => {
  if (newPage < 1 || newPage > pagination.lastPage) return
  fetchPromotions(newPage)
}

// 6. Modal Tạo Mới
const openCreateModal = () => {
  const now = new Date()
  const end = new Date()
  end.setDate(end.getDate() + 30)

  createForm.tenKhuyenMai = ''
  createForm.loaiKhuyenMai = 'Phần trăm'
  createForm.giaTriGiam = 15
  createForm.ngayBatDau = toDatetimeLocal(now)
  createForm.ngayKetThuc = toDatetimeLocal(end)
  createForm.dieuKienApDung = 'Đặt phòng tối thiểu 2 đêm'
  createForm.trangThai = 'Đang áp dụng'

  formErrors.value = {}
  formGeneralError.value = ''
  showCreateModal.value = true
}

const closeCreateModal = () => {
  showCreateModal.value = false
  formErrors.value = {}
  formGeneralError.value = ''
}

const fillCreatePreset = (type) => {
  const now = new Date()
  const end = new Date()

  if (type === 1) {
    end.setDate(end.getDate() + 14)
    createForm.tenKhuyenMai = 'Ưu đãi cuối tuần ' + Math.floor(Math.random() * 900 + 100)
    createForm.loaiKhuyenMai = 'Phần trăm'
    createForm.giaTriGiam = 15
    createForm.ngayBatDau = toDatetimeLocal(now)
    createForm.ngayKetThuc = toDatetimeLocal(end)
    createForm.dieuKienApDung = 'Áp dụng đặt phòng Thứ 6 - Chủ Nhật'
    createForm.trangThai = 'Đang áp dụng'
  } else if (type === 2) {
    end.setDate(end.getDate() + 45)
    createForm.tenKhuyenMai = 'Chào hè rực rỡ ' + Math.floor(Math.random() * 900 + 100)
    createForm.loaiKhuyenMai = 'Tiền mặt'
    createForm.giaTriGiam = 200000
    createForm.ngayBatDau = toDatetimeLocal(now)
    createForm.ngayKetThuc = toDatetimeLocal(end)
    createForm.dieuKienApDung = 'Đặt phòng tối thiểu 3 đêm'
    createForm.trangThai = 'Đang áp dụng'
  } else if (type === 3) {
    end.setDate(end.getDate() + 90)
    createForm.tenKhuyenMai = 'Tri ân khách hàng thân thiết ' + Math.floor(Math.random() * 900 + 100)
    createForm.loaiKhuyenMai = 'Phần trăm'
    createForm.giaTriGiam = 10
    createForm.ngayBatDau = toDatetimeLocal(now)
    createForm.ngayKetThuc = toDatetimeLocal(end)
    createForm.dieuKienApDung = 'Áp dụng cho thành viên có từ 2 lần lưu trú'
    createForm.trangThai = 'Đang áp dụng'
  }
}

const validatePromotionForm = (form) => {
  const errors = {}

  if (!form.tenKhuyenMai || !form.tenKhuyenMai.trim()) {
    errors.tenKhuyenMai = ['Tên chương trình khuyến mãi không được để trống.']
  } else if (form.tenKhuyenMai.trim().length > 100) {
    errors.tenKhuyenMai = ['Tên chương trình khuyến mãi không được vượt quá 100 ký tự.']
  }

  if (!form.loaiKhuyenMai) {
    errors.loaiKhuyenMai = ['Vui lòng chọn loại khuyến mãi.']
  } else if (!['Phần trăm', 'Tiền mặt'].includes(form.loaiKhuyenMai)) {
    errors.loaiKhuyenMai = ['Loại khuyến mãi phải là "Phần trăm" hoặc "Tiền mặt".']
  }

  if (form.giaTriGiam === undefined || form.giaTriGiam === null || form.giaTriGiam === '') {
    errors.giaTriGiam = ['Mức giảm giá không được để trống.']
  } else if (Number(form.giaTriGiam) <= 0) {
    errors.giaTriGiam = ['Mức giảm giá phải lớn hơn 0.']
  } else if (form.loaiKhuyenMai === 'Phần trăm' && Number(form.giaTriGiam) > 100) {
    errors.giaTriGiam = ['Khuyến mãi phần trăm không được vượt quá 100%.']
  }

  if (!form.ngayBatDau) {
    errors.ngayBatDau = ['Ngày bắt đầu không được để trống.']
  }

  if (!form.ngayKetThuc) {
    errors.ngayKetThuc = ['Ngày kết thúc không được để trống.']
  } else if (form.ngayBatDau && new Date(form.ngayKetThuc) < new Date(form.ngayBatDau)) {
    errors.ngayKetThuc = ['Thời điểm kết thúc phải diễn ra sau hoặc cùng thời điểm bắt đầu.']
  }

  if (!form.dieuKienApDung || !form.dieuKienApDung.trim()) {
    errors.dieuKienApDung = ['Điều kiện áp dụng không được để trống.']
  } else if (form.dieuKienApDung.trim().length > 100) {
    errors.dieuKienApDung = ['Điều kiện áp dụng không được vượt quá 100 ký tự.']
  }

  if (!form.trangThai) {
    errors.trangThai = ['Vui lòng chọn trạng thái khuyến mãi.']
  }

  return errors
}

const submitCreatePromotion = async () => {
  formErrors.value = {}
  formGeneralError.value = ''

  const clientErrors = validatePromotionForm(createForm)
  if (Object.keys(clientErrors).length > 0) {
    formErrors.value = clientErrors
    return
  }

  isSubmitting.value = true

  try {
    const payload = {
      tenKhuyenMai: createForm.tenKhuyenMai.trim(),
      loaiKhuyenMai: createForm.loaiKhuyenMai,
      giaTriGiam: Number(createForm.giaTriGiam),
      ngayBatDau: formatForBackend(createForm.ngayBatDau),
      ngayKetThuc: formatForBackend(createForm.ngayKetThuc),
      dieuKienApDung: createForm.dieuKienApDung.trim(),
      trangThai: createForm.trangThai,
    }

    const response = await axios.post('/api/v1/promotions', payload, {
      headers: getAuthHeaders(),
    })

    if (response.data && response.data.success) {
      setAlert('success', `Đã tạo thành công chương trình khuyến mãi "${payload.tenKhuyenMai}".`)
      closeCreateModal()
      fetchPromotions(1)
    }
  } catch (err) {
    if (err.response?.status === 422) {
      formErrors.value = err.response?.data?.errors || {}
      formGeneralError.value = err.response?.data?.message || 'Dữ liệu không hợp lệ.'
    } else if (err.response?.status === 409) {
      formGeneralError.value = err.response?.data?.message || 'Tên chương trình khuyến mãi đã tồn tại trong hệ thống.'
      formErrors.value = { tenKhuyenMai: [formGeneralError.value] }
    } else {
      handleApiError(err, 'Không thể tạo chương trình khuyến mãi.')
    }
  } finally {
    isSubmitting.value = false
  }
}

// 7. Modal Chỉnh Sửa
const openEditModal = (item) => {
  selectedPromotion.value = item
  editForm.tenKhuyenMai = item.tenKhuyenMai || ''
  editForm.loaiKhuyenMai = item.loaiKhuyenMai || 'Phần trăm'
  editForm.giaTriGiam = item.giaTriGiam || 0
  editForm.ngayBatDau = toDatetimeLocal(item.ngayBatDau)
  editForm.ngayKetThuc = toDatetimeLocal(item.ngayKetThuc)
  editForm.dieuKienApDung = item.dieuKienApDung || ''
  editForm.trangThai = item.trangThai || 'Đang áp dụng'
  detectStructuredCondition(editForm.dieuKienApDung, editCondition)

  formErrors.value = {}
  formGeneralError.value = ''
  showEditModal.value = true
}

const closeEditModal = () => {
  showEditModal.value = false
  selectedPromotion.value = null
  formErrors.value = {}
  formGeneralError.value = ''
}

const submitEditPromotion = async () => {
  if (!selectedPromotion.value) return

  formErrors.value = {}
  formGeneralError.value = ''

  const clientErrors = validatePromotionForm(editForm)
  if (Object.keys(clientErrors).length > 0) {
    formErrors.value = clientErrors
    return
  }

  isSubmitting.value = true

  try {
    const payload = {
      tenKhuyenMai: editForm.tenKhuyenMai.trim(),
      loaiKhuyenMai: editForm.loaiKhuyenMai,
      giaTriGiam: Number(editForm.giaTriGiam),
      ngayBatDau: formatForBackend(editForm.ngayBatDau),
      ngayKetThuc: formatForBackend(editForm.ngayKetThuc),
      dieuKienApDung: editForm.dieuKienApDung.trim(),
      trangThai: editForm.trangThai,
    }

    const response = await axios.put(`/api/v1/promotions/${selectedPromotion.value.id}`, payload, {
      headers: getAuthHeaders(),
    })

    if (response.data && response.data.success) {
      setAlert('success', `Đã cập nhật thành công khuyến mãi "${payload.tenKhuyenMai}".`)
      closeEditModal()
      fetchPromotions(pagination.currentPage)
    }
  } catch (err) {
    if (err.response?.status === 422) {
      formErrors.value = err.response?.data?.errors || {}
      formGeneralError.value = err.response?.data?.message || 'Dữ liệu không hợp lệ.'
    } else if (err.response?.status === 409) {
      formGeneralError.value = err.response?.data?.message || 'Tên chương trình khuyến mãi đã tồn tại trong hệ thống.'
      formErrors.value = { tenKhuyenMai: [formGeneralError.value] }
    } else {
      handleApiError(err, 'Không thể cập nhật chương trình khuyến mãi.')
    }
  } finally {
    isSubmitting.value = false
  }
}

// 8. Modal Chi Tiết
const openDetailModal = (item) => {
  selectedPromotion.value = item
  showDetailModal.value = true
}

const closeDetailModal = () => {
  showDetailModal.value = false
  selectedPromotion.value = null
}

const switchToEditModal = () => {
  const item = selectedPromotion.value
  closeDetailModal()
  if (item) {
    openEditModal(item)
  }
}

// 9. Modal Thay Đổi Trạng Thái (Ngừng áp dụng / Kích hoạt lại)
const openToggleStatusModal = (item, target) => {
  selectedPromotion.value = item
  targetStatus.value = target
  statusModalError.value = ''
  showStatusModal.value = true
}

const closeStatusModal = () => {
  showStatusModal.value = false
  selectedPromotion.value = null
  statusModalError.value = ''
}

const confirmChangeStatus = async () => {
  if (!selectedPromotion.value) return

  isSubmitting.value = true
  statusModalError.value = ''

  try {
    const payload = {
      trangThai: targetStatus.value,
    }

    const response = await axios.put(`/api/v1/promotions/${selectedPromotion.value.id}/status`, payload, {
      headers: getAuthHeaders(),
    })

    if (response.data && response.data.success) {
      setAlert(
        'success',
        `Đã chuyển trạng thái khuyến mãi "${selectedPromotion.value.tenKhuyenMai}" sang "${targetStatus.value}".`
      )
      closeStatusModal()
      fetchPromotions(pagination.currentPage)
    }
  } catch (err) {
    statusModalError.value = err.response?.data?.message || 'Không thể thay đổi trạng thái khuyến mãi.'
  } finally {
    isSubmitting.value = false
  }
}

// 10. Quick-Test Chuyển Người Dùng Kiểm Thử Quyền Hạn
const quickSwitchUser = async (username, password, roleLabel) => {
  isLoading.value = true
  clearAlert()

  try {
    const response = await axios.post('/api/v1/auth/login', {
      tenDangNhap: username,
      password: password,
    })

    if (response.data && response.data.success) {
      const { access_token, user } = response.data.data
      localStorage.setItem('access_token', access_token)
      localStorage.setItem('user', JSON.stringify(user))
      currentUser.value = user

      setAlert('success', `Đã chuyển sang tài khoản ${username} (Vai trò: ${roleLabel}).`)
      refreshData()
    }
  } catch (err) {
    setAlert('danger', `Không thể chuyển sang tài khoản ${username}: ` + (err.response?.data?.message || err.message))
  } finally {
    isLoading.value = false
  }
}

const quickSimulateUnauthenticated = () => {
  localStorage.removeItem('access_token')
  currentUser.value = {}
  setAlert('danger', 'Đã xóa Bearer Token khỏi localStorage. Bấm "Làm mới" hoặc thao tác để kiểm tra mã 401 Unauthorized.')
}

// 11. Lifecycle Hook
onMounted(() => {
  loadCurrentUser()
  fetchPromotions(1)
  fetchRoomTypesCatalog()
})
</script>

<style scoped>
/* Design Tokens */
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

/* Header & Card Elements */
.header-icon-box {
  width: 54px;
  height: 54px;
  flex-shrink: 0;
}

.stat-icon-wrapper {
  width: 48px;
  height: 48px;
  display: flex;
  align-items: center;
  justify-content: center;
  font-size: 1.35rem;
  flex-shrink: 0;
}

.spin-icon {
  display: inline-block;
  animation: spin 0.8s linear infinite;
}

@keyframes spin {
  from {
    transform: rotate(0deg);
  }
  to {
    transform: rotate(360deg);
  }
}

.btn-xs {
  font-size: 0.72rem;
  padding: 0.18rem 0.5rem;
}

.promo-row:hover {
  background-color: rgba(15, 118, 110, 0.03);
}
</style>

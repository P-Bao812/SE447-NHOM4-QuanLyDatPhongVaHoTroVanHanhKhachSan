<template>
  <div class="room-type-management-page py-4">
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
            Quản lý loại phòng
          </li>
        </ol>
      </nav>

      <!-- 2. Page Header -->
      <div class="row align-items-center mb-4 g-3">
        <div class="col-lg-8">
          <div class="d-flex align-items-center gap-3">
            <div class="header-icon-box bg-teal-subtle text-teal rounded-3 d-flex align-items-center justify-content-center">
              <i class="bi bi-door-open-fill fs-3"></i>
            </div>
            <div>
              <h2 class="fw-bold text-navy mb-1">Quản Lý Danh Mục Loại Phòng (UC13)</h2>
              <p class="text-muted mb-0 small">
                Cấu hình thông tin loại phòng, giá tiêu chuẩn/đêm, sức chứa tối đa, tiện nghi liên kết và kiểm soát trạng thái kinh doanh theo chuẩn BR01.8 & BR01.9.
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
                {{ currentUser.hoTen || currentUser.tenDangNhap || 'Admin' }}
              </span>
            </div>
            <span class="text-muted small" style="font-size: 0.75rem;">
              Chế độ quản trị viên (Toàn quyền)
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
              <span class="small text-muted">Chuyển tài khoản kiểm thử quyền hạn (401/403):</span>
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
                title="Xóa token để thử mã lỗi 401 Unauthorized"
                @click="quickSimulateUnauthenticated"
              >
                <i class="bi bi-box-arrow-right me-1"></i> Giả lập chưa đăng nhập (401)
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
                <i class="bi bi-grid-3x3-gap-fill"></i>
              </div>
              <div>
                <div class="text-muted small">Tổng loại phòng</div>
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
                <div class="text-muted small">Đang kinh doanh</div>
                <h4 class="fw-bold text-teal mb-0">{{ summaryMetrics.active }}</h4>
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
                <div class="text-muted small">Ngừng kinh doanh</div>
                <h4 class="fw-bold text-secondary mb-0">{{ summaryMetrics.inactive }}</h4>
              </div>
            </div>
          </div>
        </div>

        <div class="col-sm-6 col-xl-3">
          <div class="card border-0 shadow-sm rounded-4 h-100 bg-white">
            <div class="card-body p-3 d-flex align-items-center gap-3">
              <div class="stat-icon-wrapper rounded-3 bg-info-subtle text-info-emphasis">
                <i class="bi bi-door-closed-fill"></i>
              </div>
              <div>
                <div class="text-muted small">Tổng phòng vật lý</div>
                <h4 class="fw-bold text-navy mb-0">
                  {{ summaryMetrics.totalRooms }} <small class="text-muted fs-6">phòng</small>
                </h4>
              </div>
            </div>
          </div>
        </div>
      </div>

      <!-- 6. Search & Filter Bar -->
      <div class="card border-0 shadow-sm rounded-4 mb-4 bg-white">
        <div class="card-body p-3">
          <div class="row g-2 align-items-center">
            <!-- Ô tìm kiếm từ khóa -->
            <div class="col-12 col-md-5 col-lg-4">
              <div class="input-group input-group-sm">
                <span class="input-group-text bg-light border-end-0">
                  <i class="bi bi-search text-muted"></i>
                </span>
                <input
                  v-model="filters.keyword"
                  type="text"
                  class="form-control border-start-0 ps-0"
                  placeholder="Tìm theo tên loại phòng, mô tả..."
                  @keyup.enter="handleSearch"
                />
                <button class="btn btn-teal text-white" type="button" @click="handleSearch">
                  Tìm
                </button>
              </div>
            </div>

            <!-- Lọc theo Trạng thái kinh doanh -->
            <div class="col-6 col-md-3 col-lg-3">
              <select v-model="filters.trangThai" class="form-select form-select-sm" @change="handleSearch">
                <option value="">-- Tất cả trạng thái --</option>
                <option value="Kinh doanh">Đang kinh doanh</option>
                <option value="Ngừng kinh doanh">Ngừng kinh doanh</option>
              </select>
            </div>

            <!-- Lọc theo Sức chứa tối thiểu -->
            <div class="col-6 col-md-2 col-lg-2">
              <select v-model="filters.sucChua" class="form-select form-select-sm" @change="handleSearch">
                <option value="">-- Sức chứa --</option>
                <option value="1">1 người trở lên</option>
                <option value="2">2 người trở lên</option>
                <option value="3">3 người trở lên</option>
                <option value="4">4 người trở lên</option>
              </select>
            </div>

            <!-- Nút Thêm mới & Xóa lọc -->
            <div class="col-12 col-md-2 col-lg-3 text-md-end d-flex gap-2 justify-content-md-end">
              <button
                v-if="filters.keyword || filters.trangThai || filters.sucChua"
                type="button"
                class="btn btn-sm btn-outline-secondary rounded-3"
                title="Xóa bộ lọc"
                @click="resetFilters"
              >
                <i class="bi bi-x-circle me-1"></i> Xóa lọc
              </button>
              <button
                type="button"
                class="btn btn-sm btn-teal text-white rounded-3 fw-semibold d-flex align-items-center gap-1 shadow-sm"
                @click="openCreateModal"
              >
                <i class="bi bi-plus-circle-fill"></i>
                <span>Thêm loại phòng</span>
              </button>
            </div>
          </div>
        </div>
      </div>

      <!-- 7. Main Data Table -->
      <div class="card border-0 shadow-sm rounded-4 bg-white overflow-hidden mb-4">
        <!-- Loading State -->
        <div v-if="isLoading" class="p-5 text-center">
          <div class="spinner-border text-teal mb-3" role="status">
            <span class="visually-hidden">Đang tải...</span>
          </div>
          <div class="text-muted fw-semibold">Đang nạp danh sách loại phòng từ máy chủ...</div>
        </div>

        <!-- Empty State -->
        <div v-else-if="roomTypes.length === 0" class="p-5 text-center">
          <div class="empty-state-icon mb-3 text-muted">
            <i class="bi bi-inbox fs-1"></i>
          </div>
          <h5 class="fw-bold text-navy mb-1">Không tìm thấy loại phòng nào</h5>
          <p class="text-muted small mb-3">
            {{ filters.keyword || filters.trangThai || filters.sucChua
                ? 'Không có kết quả nào phù hợp với bộ lọc tìm kiếm hiện tại.'
                : 'Hệ thống chưa có dữ liệu loại phòng. Bấm nút Thêm loại phòng để tạo mới.' }}
          </p>
          <div class="d-flex justify-content-center gap-2">
            <button
              v-if="filters.keyword || filters.trangThai || filters.sucChua"
              type="button"
              class="btn btn-sm btn-outline-secondary rounded-3"
              @click="resetFilters"
            >
              <i class="bi bi-arrow-repeat me-1"></i> Xóa bộ lọc
            </button>
            <button
              type="button"
              class="btn btn-sm btn-teal text-white rounded-3"
              @click="openCreateModal"
            >
              <i class="bi bi-plus-circle me-1"></i> Thêm loại phòng mới
            </button>
          </div>
        </div>

        <!-- Data Table -->
        <div v-else class="table-responsive">
          <table class="table table-hover align-middle mb-0">
            <thead class="bg-light border-bottom">
              <tr class="text-secondary small fw-semibold">
                <th style="width: 70px;" class="ps-3">Mã #</th>
                <th style="min-width: 200px;">Tên & Mô tả loại phòng</th>
                <th style="min-width: 140px;">Giá tiêu chuẩn / đêm</th>
                <th style="min-width: 110px;">Sức chứa</th>
                <th style="min-width: 220px;">Tiện nghi đi kèm</th>
                <th style="min-width: 100px;" class="text-center">Số phòng</th>
                <th style="min-width: 140px;" class="text-center">Trạng thái</th>
                <th style="min-width: 150px;" class="text-end pe-3">Hành động</th>
              </tr>
            </thead>
            <tbody>
              <tr v-for="item in roomTypes" :key="item.id">
                <!-- Mã # -->
                <td class="ps-3 fw-bold text-navy">
                  #{{ item.id }}
                </td>

                <!-- Tên & Mô tả -->
                <td>
                  <div class="fw-bold text-navy mb-0.5 d-flex align-items-center gap-2">
                    <span>{{ item.tenLoai }}</span>
                    <span v-if="item.soLuongPhong > 0" class="badge bg-light text-navy border small" style="font-size: 0.7rem;">
                      {{ item.soLuongPhong }} phòng vật lý
                    </span>
                  </div>
                  <div class="text-muted small text-truncate" style="max-width: 280px;" :title="item.moTa">
                    {{ item.moTa || 'Chưa có mô tả' }}
                  </div>
                </td>

                <!-- Giá tiêu chuẩn -->
                <td>
                  <div class="fw-bold text-navy fs-6">
                    {{ formatCurrency(item.giaTieuChuan) }}
                  </div>
                  <small class="text-muted" style="font-size: 0.72rem;">/ đêm</small>
                </td>

                <!-- Sức chứa -->
                <td>
                  <span class="badge bg-light text-navy border px-2 py-1">
                    <i class="bi bi-people-fill me-1 text-teal"></i>
                    {{ item.sucChuaToiDa }} người
                  </span>
                </td>

                <!-- Tiện nghi -->
                <td>
                  <div class="d-flex flex-wrap gap-1" style="max-width: 320px;">
                    <span
                      v-for="tn in (item.tienNghi || []).slice(0, 3)"
                      :key="tn.id"
                      class="badge bg-teal-subtle text-teal rounded-pill px-2 py-1 small"
                      style="font-size: 0.72rem;"
                    >
                      <i class="bi bi-check2 me-1"></i>{{ tn.tenTienNghi }}
                    </span>
                    <span
                      v-if="(item.tienNghi || []).length > 3"
                      class="badge bg-light text-muted border rounded-pill px-2 py-1 small"
                      style="font-size: 0.72rem;"
                      :title="(item.tienNghi || []).slice(3).map(t => t.tenTienNghi).join(', ')"
                    >
                      +{{ (item.tienNghi || []).length - 3 }} khác
                    </span>
                    <span v-if="!item.tienNghi || item.tienNghi.length === 0" class="text-muted small fst-italic">
                      Không có tiện nghi
                    </span>
                  </div>
                </td>

                <!-- Số phòng vật lý -->
                <td class="text-center">
                  <span class="badge bg-light text-navy border px-2 py-1 fw-bold">
                    {{ item.soLuongPhong || 0 }}
                  </span>
                </td>

                <!-- Trạng thái kinh doanh -->
                <td class="text-center">
                  <span
                    class="badge rounded-pill px-3 py-1.5 fw-semibold"
                    :class="item.trangThai === 'Kinh doanh' ? 'bg-success-subtle text-success border border-success-subtle' : 'bg-secondary-subtle text-secondary border border-secondary-subtle'"
                  >
                    <i
                      class="bi me-1"
                      :class="item.trangThai === 'Kinh doanh' ? 'bi-check-circle-fill' : 'bi-dash-circle-fill'"
                    ></i>
                    {{ item.trangThai }}
                  </span>
                </td>

                <!-- Thao tác -->
                <td class="text-end pe-3">
                  <div class="btn-group btn-group-sm">
                    <!-- Nút Xem chi tiết -->
                    <button
                      type="button"
                      class="btn btn-outline-secondary"
                      title="Xem chi tiết loại phòng"
                      @click="openDetailModal(item)"
                    >
                      <i class="bi bi-eye"></i>
                    </button>

                    <!-- Nút Chỉnh sửa -->
                    <button
                      type="button"
                      class="btn btn-outline-teal"
                      title="Chỉnh sửa thông tin & giá tiêu chuẩn"
                      @click="openEditModal(item)"
                    >
                      <i class="bi bi-pencil-square"></i>
                    </button>

                    <!-- Nút Ngừng kinh doanh / Mở lại -->
                    <button
                      v-if="item.trangThai === 'Kinh doanh'"
                      type="button"
                      class="btn btn-outline-danger"
                      title="Ngừng kinh doanh loại phòng này"
                      @click="openToggleStatusModal(item, 'Ngừng kinh doanh')"
                    >
                      <i class="bi bi-slash-circle"></i>
                    </button>
                    <button
                      v-else
                      type="button"
                      class="btn btn-outline-success"
                      title="Mở lại kinh doanh loại phòng này"
                      @click="openToggleStatusModal(item, 'Kinh doanh')"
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
            Hiển thị <strong>{{ roomTypes.length }}</strong> / <strong>{{ pagination.total }}</strong> loại phòng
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
    <!-- MODAL 1: TẠO MỚI LOẠI PHÒNG                              -->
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
              <i class="bi bi-plus-circle-fill fs-5 text-warning"></i>
              <h5 class="modal-title fw-bold mb-0">Thêm Loại Phòng Mới (UC13)</h5>
            </div>
            <button
              type="button"
              class="btn-close btn-close-white"
              :disabled="isSubmitting"
              @click="closeCreateModal"
            ></button>
          </div>

          <form @submit.prevent="submitCreateRoomType">
            <div class="modal-body p-4">
              <!-- Mẫu test nhanh -->
              <div class="d-flex align-items-center justify-content-between p-2 mb-3 rounded-3 bg-light border">
                <span class="small text-muted">
                  <i class="bi bi-magic me-1 text-teal"></i> Điền nhanh dữ liệu mẫu:
                </span>
                <div class="d-flex gap-2 flex-wrap">
                  <button
                    type="button"
                    class="btn btn-xs btn-outline-teal rounded-pill px-2 py-0.5 text-nowrap"
                    style="font-size: 0.75rem;"
                    @click="quickFillCreateForm('standard')"
                  >
                    + Standard (600k)
                  </button>
                  <button
                    type="button"
                    class="btn btn-xs btn-outline-navy rounded-pill px-2 py-0.5 text-nowrap"
                    style="font-size: 0.75rem;"
                    @click="quickFillCreateForm('deluxe')"
                  >
                    + Deluxe (1.2tr)
                  </button>
                  <button
                    type="button"
                    class="btn btn-xs btn-outline-secondary rounded-pill px-2 py-0.5 text-nowrap"
                    style="font-size: 0.75rem;"
                    @click="quickFillCreateForm('suite')"
                  >
                    + Suite (2.5tr)
                  </button>
                </div>
              </div>

              <!-- Lỗi tổng quát nếu có -->
              <div v-if="formGeneralError" class="alert alert-danger py-2 px-3 small rounded-3 mb-3">
                <i class="bi bi-exclamation-triangle-fill me-1"></i>
                {{ formGeneralError }}
              </div>

              <!-- Tên loại phòng & Sức chứa -->
              <div class="row g-3 mb-3">
                <div class="col-md-7">
                  <div class="d-flex justify-content-between align-items-center mb-1">
                    <label class="form-label small fw-semibold mb-0">
                      Tên loại phòng <span class="text-danger">*</span>
                    </label>
                    <span class="small text-muted" style="font-size: 0.75rem;">
                      {{ createForm.tenLoai.length }}/50 ký tự
                    </span>
                  </div>
                  <input
                    v-model="createForm.tenLoai"
                    type="text"
                    maxlength="50"
                    class="form-control"
                    :class="{ 'is-invalid': formErrors.tenLoai }"
                    placeholder="VD: Deluxe Hướng Biển, Standard Single..."
                  />
                  <div v-if="formErrors.tenLoai" class="invalid-feedback">
                    {{ formErrors.tenLoai[0] }}
                  </div>
                </div>

                <div class="col-md-5">
                  <label class="form-label small fw-semibold mb-1">
                    Sức chứa tối đa <span class="text-danger">*</span>
                  </label>
                  <div class="input-group">
                    <input
                      v-model.number="createForm.sucChuaToiDa"
                      type="number"
                      min="1"
                      max="20"
                      class="form-control"
                      :class="{ 'is-invalid': formErrors.sucChuaToiDa }"
                      placeholder="VD: 2"
                    />
                    <span class="input-group-text bg-light text-muted small">người</span>
                    <div v-if="formErrors.sucChuaToiDa" class="invalid-feedback">
                      {{ formErrors.sucChuaToiDa[0] }}
                    </div>
                  </div>
                </div>
              </div>

              <!-- Giá tiêu chuẩn / đêm & Trạng thái -->
              <div class="row g-3 mb-3">
                <div class="col-md-7">
                  <div class="d-flex justify-content-between align-items-center mb-1">
                    <label class="form-label small fw-semibold mb-0">
                      Giá tiêu chuẩn mỗi đêm <span class="text-danger">*</span>
                    </label>
                    <span class="small fw-bold text-teal" style="font-size: 0.8rem;">
                      {{ formatCurrency(createForm.giaTieuChuan || 0) }}
                    </span>
                  </div>
                  <div class="input-group">
                    <input
                      v-model.number="createForm.giaTieuChuan"
                      type="number"
                      min="0"
                      step="10000"
                      class="form-control"
                      :class="{ 'is-invalid': formErrors.giaTieuChuan }"
                      placeholder="VD: 1200000"
                    />
                    <span class="input-group-text bg-light text-muted small">VNĐ / đêm</span>
                    <div v-if="formErrors.giaTieuChuan" class="invalid-feedback">
                      {{ formErrors.giaTieuChuan[0] }}
                    </div>
                  </div>
                  <small class="text-muted d-block mt-1" style="font-size: 0.72rem;">
                    Giá tiêu chuẩn làm căn cứ tính tiền phòng khi khách hoặc lễ tân đặt phòng.
                  </small>
                </div>

                <div class="col-md-5">
                  <label class="form-label small fw-semibold mb-1">
                    Trạng thái kinh doanh <span class="text-danger">*</span>
                  </label>
                  <select v-model="createForm.trangThai" class="form-select">
                    <option value="Kinh doanh">Kinh doanh</option>
                    <option value="Ngừng kinh doanh">Ngừng kinh doanh</option>
                  </select>
                </div>
              </div>

              <!-- Mô tả loại phòng -->
              <div class="mb-3">
                <div class="d-flex justify-content-between align-items-center mb-1">
                  <label class="form-label small fw-semibold mb-0">
                    Mô tả loại phòng <span class="text-danger">*</span>
                  </label>
                  <span class="small text-muted" style="font-size: 0.75rem;">
                    {{ createForm.moTa.length }}/100 ký tự
                  </span>
                </div>
                <textarea
                  v-model="createForm.moTa"
                  rows="2"
                  maxlength="100"
                  class="form-control"
                  :class="{ 'is-invalid': formErrors.moTa }"
                  placeholder="Mô tả tóm tắt diện tích, tiện ích nổi bật hoặc hướng nhìn của phòng..."
                ></textarea>
                <div v-if="formErrors.moTa" class="invalid-feedback">
                  {{ formErrors.moTa[0] }}
                </div>
              </div>

              <!-- Tiện nghi liên kết -->
              <div class="mb-2">
                <div class="d-flex justify-content-between align-items-center mb-2">
                  <label class="form-label small fw-semibold mb-0">
                    <i class="bi bi-stars text-warning me-1"></i> Tiện nghi phòng đi kèm:
                  </label>
                  <div class="d-flex gap-2">
                    <button
                      type="button"
                      class="btn btn-link btn-sm p-0 text-decoration-none text-teal small"
                      style="font-size: 0.75rem;"
                      @click="selectAllAmenities('create')"
                    >
                      Chọn tất cả
                    </button>
                    <span class="text-muted small">|</span>
                    <button
                      type="button"
                      class="btn btn-link btn-sm p-0 text-decoration-none text-muted small"
                      style="font-size: 0.75rem;"
                      @click="deselectAllAmenities('create')"
                    >
                      Bỏ chọn
                    </button>
                  </div>
                </div>

                <div class="amenities-selection-box p-3 rounded-3 bg-light border">
                  <div v-if="availableAmenities.length === 0" class="text-muted small fst-italic">
                    Đang nạp danh mục tiện nghi...
                  </div>
                  <div v-else class="row g-2">
                    <div
                      v-for="amenity in availableAmenities"
                      :key="amenity.id"
                      class="col-sm-6 col-md-4"
                    >
                      <div class="form-check">
                        <input
                          :id="`amenity-create-${amenity.id}`"
                          v-model="createForm.maTienNghi"
                          class="form-check-input"
                          type="checkbox"
                          :value="amenity.id"
                        />
                        <label
                          :for="`amenity-create-${amenity.id}`"
                          class="form-check-label small"
                          :title="amenity.moTa"
                        >
                          {{ amenity.tenTienNghi }}
                        </label>
                      </div>
                    </div>
                  </div>
                </div>
                <div v-if="formErrors.maTienNghi" class="text-danger small mt-1">
                  {{ formErrors.maTienNghi[0] }}
                </div>
              </div>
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
                type="submit"
                class="btn btn-teal text-white rounded-3 fw-semibold px-4 d-flex align-items-center gap-2"
                :disabled="isSubmitting"
              >
                <span
                  v-if="isSubmitting"
                  class="spinner-border spinner-border-sm"
                  role="status"
                  aria-hidden="true"
                ></span>
                <i v-else class="bi bi-check2-circle"></i>
                <span>Tạo loại phòng</span>
              </button>
            </div>
          </form>
        </div>
      </div>
    </div>

    <!-- ======================================================== -->
    <!-- MODAL 2: CHỈNH SỬA LOẠI PHÒNG                            -->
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
              <i class="bi bi-pencil-square fs-5 text-warning"></i>
              <h5 class="modal-title fw-bold mb-0">
                Chỉnh Sửa Loại Phòng: {{ selectedRoomType?.tenLoai }} (#{{ selectedRoomType?.id }})
              </h5>
            </div>
            <button
              type="button"
              class="btn-close btn-close-white"
              :disabled="isSubmitting"
              @click="closeEditModal"
            ></button>
          </div>

          <form @submit.prevent="submitEditRoomType">
            <div class="modal-body p-4">
              <!-- Cảnh báo quy tắc bảo toàn giá BR01.8 -->
              <div class="alert alert-info py-2 px-3 small rounded-3 mb-3 d-flex align-items-center gap-2">
                <i class="bi bi-info-circle-fill fs-5 text-teal"></i>
                <div>
                  <strong>Quy tắc bảo toàn giá (BR01.8):</strong> Thay đổi giá tiêu chuẩn chỉ áp dụng cho các đơn đặt phòng mới phát sinh trong tương lai; các đơn đặt phòng và hóa đơn cũ được giữ nguyên đơn giá snapshot.
                </div>
              </div>

              <!-- Lỗi tổng quát nếu có -->
              <div v-if="formGeneralError" class="alert alert-danger py-2 px-3 small rounded-3 mb-3">
                <i class="bi bi-exclamation-triangle-fill me-1"></i>
                {{ formGeneralError }}
              </div>

              <!-- Tên loại phòng & Sức chứa -->
              <div class="row g-3 mb-3">
                <div class="col-md-7">
                  <div class="d-flex justify-content-between align-items-center mb-1">
                    <label class="form-label small fw-semibold mb-0">
                      Tên loại phòng <span class="text-danger">*</span>
                    </label>
                    <span class="small text-muted" style="font-size: 0.75rem;">
                      {{ editForm.tenLoai.length }}/50 ký tự
                    </span>
                  </div>
                  <input
                    v-model="editForm.tenLoai"
                    type="text"
                    maxlength="50"
                    class="form-control"
                    :class="{ 'is-invalid': formErrors.tenLoai }"
                  />
                  <div v-if="formErrors.tenLoai" class="invalid-feedback">
                    {{ formErrors.tenLoai[0] }}
                  </div>
                </div>

                <div class="col-md-5">
                  <label class="form-label small fw-semibold mb-1">
                    Sức chứa tối đa <span class="text-danger">*</span>
                  </label>
                  <div class="input-group">
                    <input
                      v-model.number="editForm.sucChuaToiDa"
                      type="number"
                      min="1"
                      max="20"
                      class="form-control"
                      :class="{ 'is-invalid': formErrors.sucChuaToiDa }"
                    />
                    <span class="input-group-text bg-light text-muted small">người</span>
                    <div v-if="formErrors.sucChuaToiDa" class="invalid-feedback">
                      {{ formErrors.sucChuaToiDa[0] }}
                    </div>
                  </div>
                </div>
              </div>

              <!-- Giá tiêu chuẩn / đêm & Trạng thái -->
              <div class="row g-3 mb-3">
                <div class="col-md-7">
                  <div class="d-flex justify-content-between align-items-center mb-1">
                    <label class="form-label small fw-semibold mb-0">
                      Giá tiêu chuẩn mỗi đêm <span class="text-danger">*</span>
                    </label>
                    <span class="small fw-bold text-teal" style="font-size: 0.8rem;">
                      {{ formatCurrency(editForm.giaTieuChuan || 0) }}
                    </span>
                  </div>
                  <div class="input-group">
                    <input
                      v-model.number="editForm.giaTieuChuan"
                      type="number"
                      min="0"
                      step="10000"
                      class="form-control"
                      :class="{ 'is-invalid': formErrors.giaTieuChuan }"
                    />
                    <span class="input-group-text bg-light text-muted small">VNĐ / đêm</span>
                    <div v-if="formErrors.giaTieuChuan" class="invalid-feedback">
                      {{ formErrors.giaTieuChuan[0] }}
                    </div>
                  </div>
                </div>

                <div class="col-md-5">
                  <label class="form-label small fw-semibold mb-1">
                    Trạng thái kinh doanh <span class="text-danger">*</span>
                  </label>
                  <select v-model="editForm.trangThai" class="form-select">
                    <option value="Kinh doanh">Kinh doanh</option>
                    <option value="Ngừng kinh doanh">Ngừng kinh doanh</option>
                  </select>
                </div>
              </div>

              <!-- Mô tả loại phòng -->
              <div class="mb-3">
                <div class="d-flex justify-content-between align-items-center mb-1">
                  <label class="form-label small fw-semibold mb-0">
                    Mô tả loại phòng <span class="text-danger">*</span>
                  </label>
                  <span class="small text-muted" style="font-size: 0.75rem;">
                    {{ editForm.moTa.length }}/100 ký tự
                  </span>
                </div>
                <textarea
                  v-model="editForm.moTa"
                  rows="2"
                  maxlength="100"
                  class="form-control"
                  :class="{ 'is-invalid': formErrors.moTa }"
                ></textarea>
                <div v-if="formErrors.moTa" class="invalid-feedback">
                  {{ formErrors.moTa[0] }}
                </div>
              </div>

              <!-- Tiện nghi liên kết -->
              <div class="mb-2">
                <div class="d-flex justify-content-between align-items-center mb-2">
                  <label class="form-label small fw-semibold mb-0">
                    <i class="bi bi-stars text-warning me-1"></i> Tiện nghi phòng đi kèm:
                  </label>
                  <div class="d-flex gap-2">
                    <button
                      type="button"
                      class="btn btn-link btn-sm p-0 text-decoration-none text-teal small"
                      style="font-size: 0.75rem;"
                      @click="selectAllAmenities('edit')"
                    >
                      Chọn tất cả
                    </button>
                    <span class="text-muted small">|</span>
                    <button
                      type="button"
                      class="btn btn-link btn-sm p-0 text-decoration-none text-muted small"
                      style="font-size: 0.75rem;"
                      @click="deselectAllAmenities('edit')"
                    >
                      Bỏ chọn
                    </button>
                  </div>
                </div>

                <div class="amenities-selection-box p-3 rounded-3 bg-light border">
                  <div class="row g-2">
                    <div
                      v-for="amenity in availableAmenities"
                      :key="amenity.id"
                      class="col-sm-6 col-md-4"
                    >
                      <div class="form-check">
                        <input
                          :id="`amenity-edit-${amenity.id}`"
                          v-model="editForm.maTienNghi"
                          class="form-check-input"
                          type="checkbox"
                          :value="amenity.id"
                        />
                        <label
                          :for="`amenity-edit-${amenity.id}`"
                          class="form-check-label small"
                          :title="amenity.moTa"
                        >
                          {{ amenity.tenTienNghi }}
                        </label>
                      </div>
                    </div>
                  </div>
                </div>
                <div v-if="formErrors.maTienNghi" class="text-danger small mt-1">
                  {{ formErrors.maTienNghi[0] }}
                </div>
              </div>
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
                type="submit"
                class="btn btn-teal text-white rounded-3 fw-semibold px-4 d-flex align-items-center gap-2"
                :disabled="isSubmitting"
              >
                <span
                  v-if="isSubmitting"
                  class="spinner-border spinner-border-sm"
                  role="status"
                  aria-hidden="true"
                ></span>
                <i v-else class="bi bi-save"></i>
                <span>Lưu thay đổi</span>
              </button>
            </div>
          </form>
        </div>
      </div>
    </div>

    <!-- ======================================================== -->
    <!-- MODAL 3: XEM CHI TIẾT LOẠI PHÒNG                         -->
    <!-- ======================================================== -->
    <div
      v-if="showDetailModal"
      class="modal-backdrop fade show"
      style="z-index: 1040;"
    ></div>
    <div
      v-if="showDetailModal"
      class="modal fade show d-block"
      tabindex="-1"
      style="z-index: 1050;"
    >
      <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content border-0 shadow-lg rounded-4 overflow-hidden">
          <div class="modal-header bg-navy text-white px-4 py-3">
            <div class="d-flex align-items-center gap-2">
              <i class="bi bi-info-circle-fill fs-5 text-teal"></i>
              <h5 class="modal-title fw-bold mb-0">
                Chi Tiết Loại Phòng #{{ selectedRoomType?.id }}
              </h5>
            </div>
            <button
              type="button"
              class="btn-close btn-close-white"
              @click="closeDetailModal"
            ></button>
          </div>

          <div class="modal-body p-4" v-if="selectedRoomType">
            <!-- Header tóm tắt -->
            <div class="d-flex align-items-start justify-content-between p-3 rounded-3 bg-light border mb-4">
              <div>
                <h4 class="fw-bold text-navy mb-1">{{ selectedRoomType.tenLoai }}</h4>
                <p class="text-muted mb-0 small">{{ selectedRoomType.moTa || 'Chưa có mô tả' }}</p>
              </div>
              <span
                class="badge rounded-pill px-3 py-1.5 fw-semibold"
                :class="selectedRoomType.trangThai === 'Kinh doanh' ? 'bg-success text-white' : 'bg-secondary text-white'"
              >
                {{ selectedRoomType.trangThai }}
              </span>
            </div>

            <!-- Thông số chính -->
            <div class="row g-3 mb-4">
              <div class="col-md-4">
                <div class="p-3 border rounded-3 bg-white text-center">
                  <div class="text-muted small mb-1">Giá tiêu chuẩn / đêm</div>
                  <h5 class="fw-bold text-teal mb-0">
                    {{ formatCurrency(selectedRoomType.giaTieuChuan) }}
                  </h5>
                </div>
              </div>
              <div class="col-md-4">
                <div class="p-3 border rounded-3 bg-white text-center">
                  <div class="text-muted small mb-1">Sức chứa tối đa</div>
                  <h5 class="fw-bold text-navy mb-0">
                    <i class="bi bi-people-fill text-teal me-1"></i>
                    {{ selectedRoomType.sucChuaToiDa }} khách
                  </h5>
                </div>
              </div>
              <div class="col-md-4">
                <div class="p-3 border rounded-3 bg-white text-center">
                  <div class="text-muted small mb-1">Số phòng vật lý</div>
                  <h5 class="fw-bold text-navy mb-0">
                    <i class="bi bi-door-closed text-teal me-1"></i>
                    {{ selectedRoomType.soLuongPhong || 0 }} phòng
                  </h5>
                </div>
              </div>
            </div>

            <!-- Danh sách tiện nghi chi tiết -->
            <h6 class="fw-bold text-navy mb-2">
              <i class="bi bi-stars text-warning me-1"></i> Danh sách tiện nghi đi kèm ({{ (selectedRoomType.tienNghi || []).length }}):
            </h6>
            <div v-if="!selectedRoomType.tienNghi || selectedRoomType.tienNghi.length === 0" class="text-muted small fst-italic mb-4">
              Loại phòng này hiện chưa được gán tiện nghi nào.
            </div>
            <div v-else class="row g-2 mb-4">
              <div
                v-for="tn in selectedRoomType.tienNghi"
                :key="tn.id"
                class="col-sm-6"
              >
                <div class="p-2 border rounded-3 bg-light d-flex align-items-center gap-2">
                  <i class="bi bi-check-circle-fill text-teal"></i>
                  <div>
                    <div class="fw-semibold small text-navy">{{ tn.tenTienNghi }}</div>
                    <small v-if="tn.moTa" class="text-muted" style="font-size: 0.72rem;">{{ tn.moTa }}</small>
                  </div>
                </div>
              </div>
            </div>

            <!-- Thông tin tạo & cập nhật -->
            <div class="p-2.5 rounded-3 bg-light text-muted small d-flex justify-content-between flex-wrap gap-2">
              <span><strong>Mã hệ thống:</strong> #{{ selectedRoomType.id }}</span>
              <span v-if="selectedRoomType.created_at">
                <strong>Ngày tạo:</strong> {{ formatDate(selectedRoomType.created_at) }}
              </span>
              <span v-if="selectedRoomType.updated_at">
                <strong>Cập nhật lần cuối:</strong> {{ formatDate(selectedRoomType.updated_at) }}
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
              <span>Chỉnh sửa loại này</span>
            </button>
          </div>
        </div>
      </div>
    </div>

    <!-- ======================================================== -->
    <!-- MODAL 4: XÁC NHẬN CHUYỂN TRẠNG THÁI KINH DOANH (BR01.9) -->
    <!-- ======================================================== -->
    <div
      v-if="showStatusModal"
      class="modal-backdrop fade show"
      style="z-index: 1040;"
    ></div>
    <div
      v-if="showStatusModal"
      class="modal fade show d-block"
      tabindex="-1"
      style="z-index: 1050;"
    >
      <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg rounded-4 overflow-hidden">
          <div
            class="modal-header px-4 py-3 text-white"
            :class="targetStatus === 'Ngừng kinh doanh' ? 'bg-danger' : 'bg-teal'"
          >
            <div class="d-flex align-items-center gap-2">
              <i
                class="fs-5"
                :class="targetStatus === 'Ngừng kinh doanh' ? 'bi bi-slash-circle-fill' : 'bi bi-arrow-repeat'"
              ></i>
              <h5 class="modal-title fw-bold mb-0">
                {{ targetStatus === 'Ngừng kinh doanh' ? 'Xác Nhận Ngừng Kinh Doanh' : 'Xác Nhận Mở Lại Kinh Doanh' }}
              </h5>
            </div>
            <button
              type="button"
              class="btn-close btn-close-white"
              :disabled="isSubmitting"
              @click="closeStatusModal"
            ></button>
          </div>

          <div class="modal-body p-4">
            <div v-if="statusModalError" class="alert alert-danger py-2 px-3 small rounded-3 mb-3">
              <i class="bi bi-exclamation-octagon-fill me-1"></i>
              <strong>Không thể thực hiện:</strong> {{ statusModalError }}
            </div>

            <div v-if="targetStatus === 'Ngừng kinh doanh'">
              <p class="mb-2">
                Bạn có chắc chắn muốn chuyển trạng thái loại phòng
                <strong class="text-navy">"{{ selectedRoomType?.tenLoai }}"</strong> sang
                <strong class="text-danger">"Ngừng kinh doanh"</strong> không?
              </p>
              <div class="alert alert-warning py-2.5 px-3 small rounded-3 mb-0">
                <i class="bi bi-shield-exclamation me-1"></i>
                <strong>Quy tắc hệ thống (BR01.9):</strong>
                Loại phòng ngừng kinh doanh sẽ không còn khả dụng để đặt phòng mới. Hệ thống sẽ kiểm tra và từ chối thao tác nếu vẫn còn phòng đang có khách lưu trú hoặc có đơn đặt phòng chưa hoàn tất.
              </div>
            </div>

            <div v-else>
              <p class="mb-2">
                Xác nhận mở lại trạng thái <strong class="text-teal">"Kinh doanh"</strong> cho loại phòng
                <strong class="text-navy">"{{ selectedRoomType?.tenLoai }}"</strong>?
              </p>
              <p class="text-muted small mb-0">
                Loại phòng này sẽ xuất hiện trở lại trong danh mục đặt phòng để khách hàng và lễ tân tra cứu, đặt phòng mới.
              </p>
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
              :class="targetStatus === 'Ngừng kinh doanh' ? 'btn-danger' : 'btn-teal text-white'"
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
                {{ targetStatus === 'Ngừng kinh doanh' ? 'Xác nhận ngừng KD' : 'Xác nhận mở lại' }}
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
const roomTypes = ref([])
const availableAmenities = ref([])
const isLoading = ref(false)
const isSubmitting = ref(false)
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
  sucChua: '',
})

// Thông báo hệ thống
const alertMessage = reactive({
  type: 'success', // 'success' | 'danger'
  text: '',
})

const setAlert = (type, text) => {
  alertMessage.type = type
  alertMessage.text = text
  // Tự ẩn sau 6 giây nếu là thông báo thành công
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
  const total = pagination.total || roomTypes.value.length
  let active = 0
  let inactive = 0
  let totalRooms = 0

  roomTypes.value.forEach((item) => {
    if (item.trangThai === 'Kinh doanh') {
      active++
    } else {
      inactive++
    }
    totalRooms += item.soLuongPhong || 0
  })

  return {
    total,
    active,
    inactive,
    totalRooms,
  }
})

// 3. Quản lý Form Tạo Mới & Chỉnh Sửa
const showCreateModal = ref(false)
const showEditModal = ref(false)
const showDetailModal = ref(false)
const showStatusModal = ref(false)

const selectedRoomType = ref(null)
const targetStatus = ref('Ngừng kinh doanh')
const statusModalError = ref('')

const createForm = reactive({
  tenLoai: '',
  moTa: '',
  giaTieuChuan: 1200000,
  sucChuaToiDa: 2,
  trangThai: 'Kinh doanh',
  maTienNghi: [],
})

const editForm = reactive({
  tenLoai: '',
  moTa: '',
  giaTieuChuan: 0,
  sucChuaToiDa: 1,
  trangThai: 'Kinh doanh',
  maTienNghi: [],
})

const formErrors = ref({})
const formGeneralError = ref('')

// Format tiền tệ VNĐ
const formatCurrency = (val) => {
  if (val === null || val === undefined || isNaN(val)) return '0 ₫'
  return new Intl.NumberFormat('vi-VN', {
    style: 'currency',
    currency: 'VND',
    maximumFractionDigits: 0,
  }).format(val)
}

// Format ngày giờ
const formatDate = (dateStr) => {
  if (!dateStr) return '-'
  try {
    const d = new Date(dateStr)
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

// Lấy Token xác thực từ localStorage
const getAuthHeaders = () => {
  const token = localStorage.getItem('access_token')
  return token ? { Authorization: `Bearer ${token}` } : {}
}

// Đọc thông tin user hiện tại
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

// 4. API Calls
// Lấy danh sách tiện nghi
const fetchAmenities = async () => {
  try {
    const response = await axios.get('/api/v1/amenities', {
      headers: getAuthHeaders(),
    })
    if (response.data && response.data.success) {
      availableAmenities.value = response.data.data || []
    }
  } catch (err) {
    console.error('Lỗi khi nạp tiện nghi:', err)
  }
}

// Lấy danh sách loại phòng kèm tìm kiếm & lọc
const fetchRoomTypes = async (page = 1) => {
  isLoading.value = true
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
    if (filters.sucChua) {
      params.sucChua = filters.sucChua
    }

    const response = await axios.get('/api/v1/room-types', {
      params,
      headers: getAuthHeaders(),
    })

    if (response.data && response.data.success) {
      roomTypes.value = response.data.data || []

      if (response.data.meta && response.data.meta.pagination) {
        const pag = response.data.meta.pagination
        pagination.currentPage = pag.current_page
        pagination.lastPage = pag.last_page
        pagination.total = pag.total
        pagination.perPage = pag.per_page
      } else {
        pagination.currentPage = 1
        pagination.lastPage = 1
        pagination.total = roomTypes.value.length
      }
    }
  } catch (err) {
    handleApiError(err, 'Không thể tải danh sách loại phòng.')
  } finally {
    isLoading.value = false
  }
}

// Xử lý lỗi API thống nhất
const handleApiError = (err, defaultMessage = 'Đã có lỗi xảy ra.') => {
  const status = err.response?.status
  const resData = err.response?.data

  if (status === 401) {
    setAlert('danger', 'Phiên làm việc đã hết hạn hoặc chưa đăng nhập. Vui lòng đăng nhập lại.')
    setTimeout(() => {
      router.push('/login')
    }, 2000)
  } else if (status === 403) {
    setAlert('danger', 'Bạn không có quyền truy cập chức năng này (Yêu cầu vai trò Quản lý).')
  } else if (status === 409) {
    setAlert('danger', resData?.message || 'Xung đột dữ liệu hoặc nghiệp vụ.')
  } else if (status === 422) {
    formErrors.value = resData?.errors || {}
    formGeneralError.value = resData?.message || 'Dữ liệu không hợp lệ. Vui lòng kiểm tra lại.'
    setAlert('danger', formGeneralError.value)
  } else {
    setAlert('danger', resData?.message || defaultMessage)
  }
}

// Tìm kiếm
const handleSearch = () => {
  fetchRoomTypes(1)
}

// Xóa bộ lọc
const resetFilters = () => {
  filters.keyword = ''
  filters.trangThai = ''
  filters.sucChua = ''
  fetchRoomTypes(1)
}

// Chuyển trang
const changePage = (page) => {
  if (page >= 1 && page <= pagination.lastPage) {
    fetchRoomTypes(page)
  }
}

// Làm mới dữ liệu
const refreshData = () => {
  fetchAmenities()
  fetchRoomTypes(pagination.currentPage)
}

// 5. Thao tác Tiện nghi Chọn tất cả / Bỏ chọn
const selectAllAmenities = (formType) => {
  const allIds = availableAmenities.value.map((a) => a.id)
  if (formType === 'create') {
    createForm.maTienNghi = [...allIds]
  } else {
    editForm.maTienNghi = [...allIds]
  }
}

const deselectAllAmenities = (formType) => {
  if (formType === 'create') {
    createForm.maTienNghi = []
  } else {
    editForm.maTienNghi = []
  }
}

// 6. Modal Tạo mới
const openCreateModal = () => {
  createForm.tenLoai = ''
  createForm.moTa = ''
  createForm.giaTieuChuan = 1200000
  createForm.sucChuaToiDa = 2
  createForm.trangThai = 'Kinh doanh'
  createForm.maTienNghi = availableAmenities.value.slice(0, 3).map((a) => a.id)

  formErrors.value = {}
  formGeneralError.value = ''
  showCreateModal.value = true
}

const closeCreateModal = () => {
  showCreateModal.value = false
  formErrors.value = {}
  formGeneralError.value = ''
}

// Quick-fill mẫu tạo mới
const quickFillCreateForm = (preset) => {
  formErrors.value = {}
  formGeneralError.value = ''

  if (preset === 'standard') {
    createForm.tenLoai = 'Phòng Tiêu Chuẩn ' + Math.floor(Math.random() * 900 + 100)
    createForm.moTa = 'Phòng đơn tiêu chuẩn, đầy đủ tiện nghi cơ bản, view sân trong thoáng đãng.'
    createForm.giaTieuChuan = 600000
    createForm.sucChuaToiDa = 1
    createForm.trangThai = 'Kinh doanh'
    createForm.maTienNghi = availableAmenities.value.slice(0, 2).map((a) => a.id)
  } else if (preset === 'deluxe') {
    createForm.tenLoai = 'Phòng Deluxe Hướng Phố ' + Math.floor(Math.random() * 900 + 100)
    createForm.moTa = 'Phòng đôi cao cấp hướng thành phố, ban công riêng, giường King êm ái.'
    createForm.giaTieuChuan = 1200000
    createForm.sucChuaToiDa = 2
    createForm.trangThai = 'Kinh doanh'
    createForm.maTienNghi = availableAmenities.value.slice(0, 4).map((a) => a.id)
  } else if (preset === 'suite') {
    createForm.tenLoai = 'Phòng Suite Hoàng Gia ' + Math.floor(Math.random() * 900 + 100)
    createForm.moTa = 'Căn hộ Suite sang trọng hướng biển, phòng khách riêng, bồn sục Jacuzzi.'
    createForm.giaTieuChuan = 2500000
    createForm.sucChuaToiDa = 4
    createForm.trangThai = 'Kinh doanh'
    createForm.maTienNghi = availableAmenities.value.map((a) => a.id)
  }
}

// Gửi Form Tạo Mới
const submitCreateRoomType = async () => {
  formErrors.value = {}
  formGeneralError.value = ''

  // Validate phía client sơ bộ
  if (!createForm.tenLoai.trim()) {
    formErrors.value.tenLoai = ['Tên loại phòng không được để trống.']
    return
  }
  if (!createForm.moTa.trim()) {
    formErrors.value.moTa = ['Mô tả không được để trống.']
    return
  }
  if (createForm.giaTieuChuan === null || createForm.giaTieuChuan < 0) {
    formErrors.value.giaTieuChuan = ['Giá tiêu chuẩn phải là số không âm.']
    return
  }
  if (!createForm.sucChuaToiDa || createForm.sucChuaToiDa < 1) {
    formErrors.value.sucChuaToiDa = ['Sức chứa tối đa phải lớn hơn 0.']
    return
  }

  isSubmitting.value = true

  try {
    const payload = {
      tenLoai: createForm.tenLoai.trim(),
      moTa: createForm.moTa.trim(),
      giaTieuChuan: Number(createForm.giaTieuChuan),
      sucChuaToiDa: Number(createForm.sucChuaToiDa),
      trangThai: createForm.trangThai,
      maTienNghi: createForm.maTienNghi || [],
    }

    const response = await axios.post('/api/v1/room-types', payload, {
      headers: getAuthHeaders(),
    })

    if (response.data && response.data.success) {
      setAlert('success', `Đã tạo thành công loại phòng "${payload.tenLoai}".`)
      closeCreateModal()
      fetchRoomTypes(1)
    }
  } catch (err) {
    if (err.response?.status === 422) {
      formErrors.value = err.response?.data?.errors || {}
      formGeneralError.value = err.response?.data?.message || 'Dữ liệu không hợp lệ.'
    } else if (err.response?.status === 409) {
      formGeneralError.value = err.response?.data?.message || 'Tên loại phòng đã tồn tại trong hệ thống.'
      formErrors.value = { tenLoai: [formGeneralError.value] }
    } else {
      handleApiError(err, 'Không thể tạo loại phòng mới.')
    }
  } finally {
    isSubmitting.value = false
  }
}

// 7. Modal Chỉnh Sửa
const openEditModal = (item) => {
  selectedRoomType.value = item
  editForm.tenLoai = item.tenLoai || ''
  editForm.moTa = item.moTa || ''
  editForm.giaTieuChuan = item.giaTieuChuan || 0
  editForm.sucChuaToiDa = item.sucChuaToiDa || 1
  editForm.trangThai = item.trangThai || 'Kinh doanh'
  editForm.maTienNghi = (item.tienNghi || []).map((tn) => tn.id)

  formErrors.value = {}
  formGeneralError.value = ''
  showEditModal.value = true
}

const closeEditModal = () => {
  showEditModal.value = false
  selectedRoomType.value = null
  formErrors.value = {}
  formGeneralError.value = ''
}

// Gửi Form Chỉnh Sửa
const submitEditRoomType = async () => {
  if (!selectedRoomType.value) return

  formErrors.value = {}
  formGeneralError.value = ''

  if (!editForm.tenLoai.trim()) {
    formErrors.value.tenLoai = ['Tên loại phòng không được để trống.']
    return
  }
  if (!editForm.moTa.trim()) {
    formErrors.value.moTa = ['Mô tả không được để trống.']
    return
  }
  if (editForm.giaTieuChuan === null || editForm.giaTieuChuan < 0) {
    formErrors.value.giaTieuChuan = ['Giá tiêu chuẩn phải là số không âm.']
    return
  }
  if (!editForm.sucChuaToiDa || editForm.sucChuaToiDa < 1) {
    formErrors.value.sucChuaToiDa = ['Sức chứa tối đa phải lớn hơn 0.']
    return
  }

  isSubmitting.value = true

  try {
    const payload = {
      tenLoai: editForm.tenLoai.trim(),
      moTa: editForm.moTa.trim(),
      giaTieuChuan: Number(editForm.giaTieuChuan),
      sucChuaToiDa: Number(editForm.sucChuaToiDa),
      trangThai: editForm.trangThai,
      maTienNghi: editForm.maTienNghi || [],
    }

    const response = await axios.put(`/api/v1/room-types/${selectedRoomType.value.id}`, payload, {
      headers: getAuthHeaders(),
    })

    if (response.data && response.data.success) {
      setAlert('success', `Cập nhật loại phòng "${payload.tenLoai}" thành công.`)
      closeEditModal()
      fetchRoomTypes(pagination.currentPage)
    }
  } catch (err) {
    if (err.response?.status === 422) {
      formErrors.value = err.response?.data?.errors || {}
      formGeneralError.value = err.response?.data?.message || 'Dữ liệu không hợp lệ.'
    } else if (err.response?.status === 409) {
      formGeneralError.value = err.response?.data?.message || 'Xung đột dữ liệu: ' + (err.response?.data?.message || '')
      formErrors.value = { tenLoai: [formGeneralError.value] }
    } else {
      handleApiError(err, 'Không thể cập nhật loại phòng.')
    }
  } finally {
    isSubmitting.value = false
  }
}

// 8. Modal Chi Tiết
const openDetailModal = (item) => {
  selectedRoomType.value = item
  showDetailModal.value = true
}

const closeDetailModal = () => {
  showDetailModal.value = false
  selectedRoomType.value = null
}

const switchToEditModal = () => {
  const item = selectedRoomType.value
  closeDetailModal()
  if (item) {
    openEditModal(item)
  }
}

// 9. Modal Chuyển Trạng Thái Kinh Doanh (BR01.9)
const openToggleStatusModal = (item, newStatus) => {
  selectedRoomType.value = item
  targetStatus.value = newStatus
  statusModalError.value = ''
  showStatusModal.value = true
}

const closeStatusModal = () => {
  showStatusModal.value = false
  selectedRoomType.value = null
  statusModalError.value = ''
}

const confirmChangeStatus = async () => {
  if (!selectedRoomType.value) return

  isSubmitting.value = true
  statusModalError.value = ''

  try {
    const payload = {
      trangThai: targetStatus.value,
    }

    const response = await axios.put(`/api/v1/room-types/${selectedRoomType.value.id}`, payload, {
      headers: getAuthHeaders(),
    })

    if (response.data && response.data.success) {
      setAlert(
        'success',
        `Đã chuyển trạng thái loại phòng "${selectedRoomType.value.tenLoai}" sang "${targetStatus.value}".`
      )
      closeStatusModal()
      fetchRoomTypes(pagination.currentPage)
    }
  } catch (err) {
    if (err.response?.status === 409) {
      // Bị từ chối do BR01.9 (vẫn còn khách lưu trú hoặc đơn đặt phòng chưa hoàn tất)
      statusModalError.value = err.response?.data?.message || 'Không thể ngừng kinh doanh loại phòng do vẫn còn khách lưu trú hoặc đơn đặt phòng chưa hoàn tất.'
    } else {
      handleApiError(err, 'Không thể thay đổi trạng thái loại phòng.')
    }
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
  setAlert('danger', 'Đã xóa Bearer Token. Bấm "Làm mới" hoặc thao tác để kiểm tra mã phản hồi 401 Unauthorized.')
}

// 11. Lifecycle Hook
onMounted(() => {
  loadCurrentUser()
  fetchAmenities()
  fetchRoomTypes(1)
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

.amenities-selection-box {
  max-height: 200px;
  overflow-y: auto;
}

.btn-xs {
  font-size: 0.72rem;
  padding: 0.15rem 0.45rem;
}
</style>

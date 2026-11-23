<template>
  <div class="employee-management-page py-4">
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
            Quản lý nhân viên
          </li>
        </ol>
      </nav>

      <!-- 2. Page Header -->
      <div class="row align-items-center mb-4 g-3">
        <div class="col-lg-8">
          <div class="d-flex align-items-center gap-3">
            <div class="header-icon-box bg-teal-subtle text-teal rounded-3 d-flex align-items-center justify-content-center">
              <i class="bi bi-people-fill fs-3"></i>
            </div>
            <div>
              <h2 class="fw-bold text-navy mb-1">Quản Lý Nhân Viên Khách Sạn</h2>
              <p class="text-muted mb-0 small">
                Tra cứu, thêm mới hồ sơ nhân viên gắn tài khoản, cập nhật chức vụ/trạng thái làm việc và bảo toàn lịch sử nhân sự (UC21).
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
            </div>

            <div class="d-flex align-items-center gap-2">
              <router-link
                to="/admin/accounts"
                class="btn btn-sm btn-outline-secondary rounded-3 d-flex align-items-center gap-1"
              >
                <i class="bi bi-person-gear"></i>
                Tài khoản (UC11)
              </router-link>
              <router-link
                to="/admin/roles-permissions"
                class="btn btn-sm btn-outline-secondary rounded-3 d-flex align-items-center gap-1"
              >
                <i class="bi bi-shield-lock"></i>
                Phân quyền (RBAC)
              </router-link>
              <button
                type="button"
                class="btn btn-sm btn-outline-navy rounded-3 d-flex align-items-center gap-1"
                :disabled="isLoading"
                @click="fetchEmployees"
              >
                <i class="bi bi-arrow-clockwise" :class="{ 'spin-icon': isLoading }"></i>
                Làm mới
              </button>
            </div>
          </div>
        </div>
      </div>

      <!-- 4. Summary Metrics Cards -->
      <div class="row g-3 mb-4">
        <div class="col-sm-6 col-xl-3">
          <div class="card border-0 shadow-sm rounded-4 h-100 bg-white">
            <div class="card-body p-3 d-flex align-items-center gap-3">
              <div class="stat-icon-wrapper rounded-3 bg-primary-subtle text-navy">
                <i class="bi bi-people-fill"></i>
              </div>
              <div>
                <div class="text-muted small">Tổng nhân viên</div>
                <h4 class="fw-bold text-navy mb-0">{{ summaryMetrics.total }}</h4>
              </div>
            </div>
          </div>
        </div>

        <div class="col-sm-6 col-xl-3">
          <div class="card border-0 shadow-sm rounded-4 h-100 bg-white">
            <div class="card-body p-3 d-flex align-items-center gap-3">
              <div class="stat-icon-wrapper rounded-3 bg-success-subtle text-teal">
                <i class="bi bi-person-check-fill"></i>
              </div>
              <div>
                <div class="text-muted small">Đang làm việc</div>
                <h4 class="fw-bold text-teal mb-0">{{ summaryMetrics.active }}</h4>
              </div>
            </div>
          </div>
        </div>

        <div class="col-sm-6 col-xl-3">
          <div class="card border-0 shadow-sm rounded-4 h-100 bg-white">
            <div class="card-body p-3 d-flex align-items-center gap-3">
              <div class="stat-icon-wrapper rounded-3 bg-warning-subtle text-warning-emphasis">
                <i class="bi bi-person-fill-gear"></i>
              </div>
              <div>
                <div class="text-muted small">Thử việc</div>
                <h4 class="fw-bold text-warning-emphasis mb-0">{{ summaryMetrics.probation }}</h4>
              </div>
            </div>
          </div>
        </div>

        <div class="col-sm-6 col-xl-3">
          <div class="card border-0 shadow-sm rounded-4 h-100 bg-white">
            <div class="card-body p-3 d-flex align-items-center gap-3">
              <div class="stat-icon-wrapper rounded-3 bg-danger-subtle text-danger">
                <i class="bi bi-person-x-fill"></i>
              </div>
              <div>
                <div class="text-muted small">Đã nghỉ việc</div>
                <h4 class="fw-bold text-danger mb-0">{{ summaryMetrics.resigned }}</h4>
              </div>
            </div>
          </div>
        </div>
      </div>

      <!-- 5. Search & Filter Bar -->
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
                  placeholder="Tìm họ tên, CCCD, SĐT, tên đăng nhập..."
                  @keyup.enter="handleSearch"
                />
                <button class="btn btn-teal text-white" type="button" @click="handleSearch">
                  Tìm
                </button>
              </div>
            </div>

            <!-- Lọc theo Chức vụ -->
            <div class="col-6 col-md-3 col-lg-2">
              <select v-model="filters.chucVu" class="form-select form-select-sm" @change="handleSearch">
                <option value="">-- Tất cả chức vụ --</option>
                <option value="Quản lý">Quản lý</option>
                <option value="Lễ tân">Lễ tân</option>
                <option value="Buồng phòng">Buồng phòng</option>
              </select>
            </div>

            <!-- Lọc theo Trạng thái làm việc -->
            <div class="col-6 col-md-3 col-lg-2">
              <select v-model="filters.trangThai" class="form-select form-select-sm" @change="handleSearch">
                <option value="">-- Tất cả trạng thái --</option>
                <option value="Đang làm">Đang làm</option>
                <option value="Thử việc">Thử việc</option>
                <option value="Đã nghỉ việc">Đã nghỉ việc</option>
              </select>
            </div>

            <!-- Nút Đặt lại & Nút Thêm mới -->
            <div class="col-12 col-lg-4 text-end d-flex align-items-center justify-content-end gap-2">
              <button
                type="button"
                class="btn btn-sm btn-outline-secondary rounded-3"
                @click="resetFilters"
              >
                <i class="bi bi-arrow-counterclockwise me-1"></i> Đặt lại
              </button>
              <button
                type="button"
                class="btn btn-sm btn-teal text-white rounded-3 shadow-sm d-flex align-items-center gap-1"
                @click="openCreateModal"
              >
                <i class="bi bi-person-plus-fill"></i>
                Thêm nhân viên
              </button>
            </div>
          </div>
        </div>
      </div>

      <!-- 6. Employees Data Table Card -->
      <div class="card border-0 shadow-sm rounded-4 overflow-hidden bg-white mb-4">
        <!-- Loading State -->
        <div v-if="isLoading" class="text-center py-5">
          <div class="spinner-border text-teal mb-3" role="status" style="width: 2.5rem; height: 2.5rem;">
            <span class="visually-hidden">Đang tải...</span>
          </div>
          <div class="text-muted fw-semibold">Đang nạp danh sách nhân viên từ máy chủ...</div>
        </div>

        <!-- Error State -->
        <div v-else-if="errorMessage" class="text-center py-5 px-3">
          <div class="alert alert-danger d-inline-block px-4 py-3 rounded-4 shadow-sm mb-3">
            <i class="bi bi-exclamation-triangle-fill fs-4 me-2 align-middle"></i>
            <span>{{ errorMessage }}</span>
          </div>
          <div>
            <button class="btn btn-sm btn-outline-navy rounded-3" @click="fetchEmployees">
              <i class="bi bi-arrow-clockwise me-1"></i> Thử lại
            </button>
          </div>
        </div>

        <!-- Empty State -->
        <div v-else-if="employees.length === 0" class="text-center py-5">
          <div class="empty-icon-box mx-auto mb-3 text-muted">
            <i class="bi bi-person-x fs-1"></i>
          </div>
          <h5 class="fw-bold text-navy mb-1">Không tìm thấy hồ sơ nhân viên nào</h5>
          <p class="text-muted small mb-3">Thử thay đổi điều kiện tìm kiếm hoặc thêm hồ sơ nhân viên mới.</p>
          <button class="btn btn-sm btn-teal text-white rounded-3" @click="openCreateModal">
            <i class="bi bi-person-plus-fill me-1"></i> Thêm nhân viên mới
          </button>
        </div>

        <!-- Data Table -->
        <div v-else class="table-responsive">
          <table class="table table-hover align-middle mb-0">
            <thead class="table-light border-bottom">
              <tr>
                <th class="ps-4 text-secondary text-uppercase small py-3" style="width: 70px;">Mã NV</th>
                <th class="text-secondary text-uppercase small py-3">Họ và tên</th>
                <th class="text-secondary text-uppercase small py-3">CCCD</th>
                <th class="text-secondary text-uppercase small py-3">Số điện thoại</th>
                <th class="text-secondary text-uppercase small py-3">Chức vụ</th>
                <th class="text-secondary text-uppercase small py-3">Tài khoản</th>
                <th class="text-secondary text-uppercase small py-3">Trạng thái</th>
                <th class="pe-4 text-end text-secondary text-uppercase small py-3" style="width: 150px;">Thao tác</th>
              </tr>
            </thead>
            <tbody>
              <tr v-for="emp in employees" :key="emp.id" class="employee-row">
                <!-- Mã NV -->
                <td class="ps-4 fw-bold text-muted font-monospace small">
                  #{{ emp.id }}
                </td>

                <!-- Họ tên + Avatar ký tự đầu -->
                <td>
                  <div class="d-flex align-items-center gap-2.5">
                    <div
                      class="avatar-circle rounded-circle d-flex align-items-center justify-content-center text-white fw-bold shadow-sm"
                      :class="getRoleColorClass(emp.chucVu)"
                      style="width: 38px; height: 38px; font-size: 0.85rem;"
                    >
                      {{ getInitials(emp.hoTen) }}
                    </div>
                    <div>
                      <div class="fw-bold text-navy mb-0">
                        {{ emp.hoTen }}
                      </div>
                      <small class="text-muted" style="font-size: 0.72rem;">
                        <i class="bi bi-calendar3 me-1"></i>{{ emp.ngaySinh || 'Chưa có ngày sinh' }}
                      </small>
                    </div>
                  </div>
                </td>

                <!-- CCCD -->
                <td class="font-monospace small text-navy">
                  {{ emp.cccd }}
                </td>

                <!-- SĐT -->
                <td class="font-monospace small text-navy">
                  {{ emp.soDienThoai }}
                </td>

                <!-- Chức vụ -->
                <td>
                  <span class="badge rounded-pill px-2.5 py-1 fw-semibold" :class="getRoleBadgeClass(emp.chucVu)">
                    {{ emp.chucVu }}
                  </span>
                </td>

                <!-- Tài khoản liên kết -->
                <td>
                  <div v-if="emp.tai_khoan" class="d-flex align-items-center gap-1.5">
                    <span class="font-monospace fw-semibold text-navy small">
                      {{ emp.tai_khoan.tenDangNhap }}
                    </span>
                    <span
                      class="badge rounded-pill"
                      :class="emp.tai_khoan.trangThai === 'Hoạt động' ? 'bg-success-subtle text-teal' : 'bg-danger-subtle text-danger'"
                      style="font-size: 0.65rem;"
                    >
                      {{ emp.tai_khoan.trangThai }}
                    </span>
                  </div>
                  <span v-else class="text-muted small fst-italic">
                    Chưa gắn tài khoản
                  </span>
                </td>

                <!-- Trạng thái làm việc -->
                <td>
                  <span class="badge rounded-pill px-2.5 py-1 fw-semibold" :class="getStatusBadgeClass(emp.trangThai)">
                    {{ emp.trangThai }}
                  </span>
                </td>

                <!-- Thao tác -->
                <td class="pe-4 text-end">
                  <div class="btn-group btn-group-sm">
                    <!-- Nút Xem chi tiết -->
                    <button
                      type="button"
                      class="btn btn-outline-secondary"
                      title="Xem chi tiết"
                      @click="openDetailModal(emp)"
                    >
                      <i class="bi bi-eye"></i>
                    </button>

                    <!-- Nút Sửa hồ sơ -->
                    <button
                      type="button"
                      class="btn btn-outline-secondary"
                      title="Chỉnh sửa hồ sơ"
                      @click="openEditModal(emp)"
                    >
                      <i class="bi bi-pencil"></i>
                    </button>

                    <!-- Nút Đổi trạng thái / Nghỉ việc -->
                    <button
                      type="button"
                      class="btn btn-outline-danger"
                      :title="emp.trangThai === 'Đã nghỉ việc' ? 'Đổi trạng thái' : 'Chuyển sang Đã nghỉ việc'"
                      :disabled="isSelf(emp)"
                      @click="openStatusModal(emp)"
                    >
                      <i class="bi bi-person-x"></i>
                    </button>
                  </div>
                </td>
              </tr>
            </tbody>
          </table>
        </div>

        <!-- 7. Pagination Footer -->
        <div v-if="pagination.total > 0" class="card-footer bg-white border-top py-3 px-4">
          <div class="d-flex flex-wrap align-items-center justify-content-between gap-2">
            <div class="text-muted small">
              Hiển thị từ <span class="fw-semibold text-navy">{{ (pagination.currentPage - 1) * pagination.perPage + 1 }}</span>
              đến <span class="fw-semibold text-navy">{{ Math.min(pagination.currentPage * pagination.perPage, pagination.total) }}</span>
              trong tổng số <span class="fw-semibold text-navy">{{ pagination.total }}</span> nhân viên
            </div>

            <nav aria-label="Page navigation">
              <ul class="pagination pagination-sm mb-0">
                <li class="page-item" :class="{ disabled: pagination.currentPage <= 1 }">
                  <button class="page-link" @click="changePage(pagination.currentPage - 1)">
                    <i class="bi bi-chevron-left"></i>
                  </button>
                </li>
                <li
                  v-for="page in pagination.lastPage"
                  :key="page"
                  class="page-item"
                  :class="{ active: pagination.currentPage === page }"
                >
                  <button class="page-link" @click="changePage(page)">
                    {{ page }}
                  </button>
                </li>
                <li class="page-item" :class="{ disabled: pagination.currentPage >= pagination.lastPage }">
                  <button class="page-link" @click="changePage(pagination.currentPage + 1)">
                    <i class="bi bi-chevron-right"></i>
                  </button>
                </li>
              </ul>
            </nav>
          </div>
        </div>
      </div>
    </div>

    <!-- ======================================================== -->
    <!-- MODAL 1: THÊM NHÂN VIÊN MỚI (TẠO TÀI KHOẢN + HỒ SƠ)     -->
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
              <i class="bi bi-person-plus-fill fs-5 text-teal"></i>
              <h5 class="modal-title fw-bold mb-0">Thêm Hồ Sơ Nhân Viên Mới (UC21)</h5>
            </div>
            <button
              type="button"
              class="btn-close btn-close-white"
              :disabled="isSubmitting"
              @click="closeCreateModal"
            ></button>
          </div>

          <form @submit.prevent="submitCreateEmployee">
            <div class="modal-body p-4">
              <!-- Cụm Quick-fill mẫu -->
              <div class="alert alert-light border d-flex align-items-center justify-content-between p-2.5 mb-4 rounded-3">
                <span class="small text-muted">
                  <i class="bi bi-magic text-teal me-1"></i> Điền nhanh dữ liệu mẫu:
                </span>
                <div class="d-flex gap-1.5">
                  <button
                    type="button"
                    class="btn btn-sm btn-outline-teal py-0 px-2 small rounded-2"
                    @click="quickFillCreateForm('letan')"
                  >
                    Mẫu Lễ tân
                  </button>
                  <button
                    type="button"
                    class="btn btn-sm btn-outline-teal py-0 px-2 small rounded-2"
                    @click="quickFillCreateForm('buongphong')"
                  >
                    Mẫu Buồng phòng
                  </button>
                  <button
                    type="button"
                    class="btn btn-sm btn-outline-teal py-0 px-2 small rounded-2"
                    @click="quickFillCreateForm('quanly')"
                  >
                    Mẫu Quản lý
                  </button>
                </div>
              </div>

              <!-- Nhóm 1: Thông tin tài khoản đăng nhập -->
              <h6 class="fw-bold text-navy mb-3 pb-2 border-bottom d-flex align-items-center gap-2">
                <i class="bi bi-shield-lock-fill text-teal"></i>
                1. Tài Khoản Đăng Nhập Hệ Thống
              </h6>

              <div class="row g-3 mb-4">
                <div class="col-md-6">
                  <label class="form-label small fw-semibold">
                    Tên đăng nhập <span class="text-danger">*</span>
                  </label>
                  <input
                    v-model="createForm.tenDangNhap"
                    type="text"
                    class="form-control"
                    :class="{ 'is-invalid': createErrors.tenDangNhap }"
                    placeholder="ví dụ: letan_nguyenan"
                    required
                  />
                  <div class="invalid-feedback">{{ createErrors.tenDangNhap?.[0] }}</div>
                </div>

                <div class="col-md-6">
                  <label class="form-label small fw-semibold">
                    Mật khẩu khởi tạo <span class="text-danger">*</span>
                  </label>
                  <div class="input-group">
                    <input
                      v-model="createForm.password"
                      :type="showPassword ? 'text' : 'password'"
                      class="form-control"
                      :class="{ 'is-invalid': createErrors.password }"
                      placeholder="Ít nhất 6 ký tự"
                      required
                    />
                    <button
                      type="button"
                      class="btn btn-outline-secondary"
                      @click="showPassword = !showPassword"
                    >
                      <i :class="showPassword ? 'bi bi-eye-slash' : 'bi bi-eye'"></i>
                    </button>
                    <div class="invalid-feedback">{{ createErrors.password?.[0] }}</div>
                  </div>
                </div>
              </div>

              <!-- Nhóm 2: Thông tin hồ sơ cá nhân & chức vụ -->
              <h6 class="fw-bold text-navy mb-3 pb-2 border-bottom d-flex align-items-center gap-2">
                <i class="bi bi-person-vcard-fill text-teal"></i>
                2. Hồ Sơ Nhân Viên
              </h6>

              <div class="row g-3">
                <div class="col-md-6">
                  <label class="form-label small fw-semibold">
                    Họ và tên nhân viên <span class="text-danger">*</span>
                  </label>
                  <input
                    v-model="createForm.hoTen"
                    type="text"
                    class="form-control"
                    :class="{ 'is-invalid': createErrors.hoTen }"
                    placeholder="Nguyễn Văn A"
                    required
                  />
                  <div class="invalid-feedback">{{ createErrors.hoTen?.[0] }}</div>
                </div>

                <div class="col-md-6">
                  <label class="form-label small fw-semibold">
                    Ngày sinh (YYYY-MM-DD) <span class="text-danger">*</span>
                  </label>
                  <input
                    v-model="createForm.ngaySinh"
                    type="date"
                    class="form-control"
                    :class="{ 'is-invalid': createErrors.ngaySinh }"
                    required
                  />
                  <div class="invalid-feedback">{{ createErrors.ngaySinh?.[0] }}</div>
                </div>

                <div class="col-md-6">
                  <label class="form-label small fw-semibold">
                    Số CCCD / CMND <span class="text-danger">*</span>
                  </label>
                  <input
                    v-model="createForm.cccd"
                    type="text"
                    class="form-control font-monospace"
                    :class="{ 'is-invalid': createErrors.cccd }"
                    placeholder="001195001234"
                    maxlength="20"
                    required
                  />
                  <div class="invalid-feedback">{{ createErrors.cccd?.[0] }}</div>
                </div>

                <div class="col-md-6">
                  <label class="form-label small fw-semibold">
                    Số điện thoại liên hệ <span class="text-danger">*</span>
                  </label>
                  <input
                    v-model="createForm.soDienThoai"
                    type="text"
                    class="form-control font-monospace"
                    :class="{ 'is-invalid': createErrors.soDienThoai }"
                    placeholder="0912345678"
                    maxlength="15"
                    required
                  />
                  <div class="invalid-feedback">{{ createErrors.soDienThoai?.[0] }}</div>
                </div>

                <div class="col-md-6">
                  <label class="form-label small fw-semibold">
                    Chức vụ nhân viên <span class="text-danger">*</span>
                  </label>
                  <select
                    v-model="createForm.chucVu"
                    class="form-select"
                    :class="{ 'is-invalid': createErrors.chucVu }"
                    required
                  >
                    <option value="Lễ tân">Lễ tân</option>
                    <option value="Buồng phòng">Buồng phòng</option>
                    <option value="Quản lý">Quản lý</option>
                  </select>
                  <div class="invalid-feedback">{{ createErrors.chucVu?.[0] }}</div>
                </div>

                <div class="col-md-6">
                  <label class="form-label small fw-semibold">
                    Trạng thái làm việc ban đầu
                  </label>
                  <select
                    v-model="createForm.trangThai"
                    class="form-select"
                    :class="{ 'is-invalid': createErrors.trangThai }"
                  >
                    <option value="Đang làm">Đang làm</option>
                    <option value="Thử việc">Thử việc</option>
                    <option value="Đã nghỉ việc">Đã nghỉ việc</option>
                  </select>
                  <div class="invalid-feedback">{{ createErrors.trangThai?.[0] }}</div>
                </div>
              </div>
            </div>

            <div class="modal-footer bg-light px-4 py-3 border-top">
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
                class="btn btn-teal text-white rounded-3 fw-semibold d-flex align-items-center gap-1 shadow-sm"
                :disabled="isSubmitting"
              >
                <span v-if="isSubmitting" class="spinner-border spinner-border-sm me-1"></span>
                <i v-else class="bi bi-check-lg me-1"></i>
                Lưu hồ sơ nhân viên
              </button>
            </div>
          </form>
        </div>
      </div>
    </div>

    <!-- ======================================================== -->
    <!-- MODAL 2: CHỈNH SỬA HỒ SƠ NHÂN VIÊN                      -->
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
                Chỉnh Sửa Hồ Sơ: {{ selectedEmployee?.hoTen }} (#{{ selectedEmployee?.id }})
              </h5>
            </div>
            <button
              type="button"
              class="btn-close btn-close-white"
              :disabled="isSubmitting"
              @click="closeEditModal"
            ></button>
          </div>

          <form @submit.prevent="submitEditEmployee">
            <div class="modal-body p-4">
              <!-- Cảnh báo nếu đang sửa tài khoản của chính mình -->
              <div v-if="isSelf(selectedEmployee)" class="alert alert-warning d-flex align-items-center gap-2 p-2.5 mb-4 rounded-3">
                <i class="bi bi-shield-exclamation fs-5 text-warning-emphasis"></i>
                <div class="small">
                  <strong>Lưu ý:</strong> Bạn đang chỉnh sửa hồ sơ của chính tài khoản đăng nhập hiện tại. Để đảm bảo an toàn hệ thống, bạn không thể tự hạ quyền Quản lý hoặc tự chuyển sang trạng thái "Đã nghỉ việc".
                </div>
              </div>

              <!-- Hàng 1: Tài khoản liên kết (Chỉ đọc) & Đổi mật khẩu mới -->
              <div class="row g-3 mb-4">
                <div class="col-md-6">
                  <label class="form-label small fw-semibold text-muted">Tài khoản liên kết</label>
                  <input
                    type="text"
                    class="form-control bg-light font-monospace"
                    :value="selectedEmployee?.tai_khoan?.tenDangNhap || 'Không có tài khoản'"
                    disabled
                  />
                  <small class="text-muted" style="font-size: 0.72rem;">Tên đăng nhập không thể thay đổi tại đây.</small>
                </div>

                <div class="col-md-6">
                  <label class="form-label small fw-semibold">
                    Đổi mật khẩu mới <span class="text-muted font-monospace">(tùy chọn)</span>
                  </label>
                  <input
                    v-model="editForm.password"
                    type="password"
                    class="form-control"
                    :class="{ 'is-invalid': editErrors.password }"
                    placeholder="Để trống nếu không đổi mật khẩu"
                  />
                  <div class="invalid-feedback">{{ editErrors.password?.[0] }}</div>
                </div>
              </div>

              <!-- Hàng 2: Họ tên & Ngày sinh -->
              <div class="row g-3 mb-3">
                <div class="col-md-6">
                  <label class="form-label small fw-semibold">
                    Họ và tên nhân viên <span class="text-danger">*</span>
                  </label>
                  <input
                    v-model="editForm.hoTen"
                    type="text"
                    class="form-control"
                    :class="{ 'is-invalid': editErrors.hoTen }"
                    required
                  />
                  <div class="invalid-feedback">{{ editErrors.hoTen?.[0] }}</div>
                </div>

                <div class="col-md-6">
                  <label class="form-label small fw-semibold">
                    Ngày sinh (YYYY-MM-DD) <span class="text-danger">*</span>
                  </label>
                  <input
                    v-model="editForm.ngaySinh"
                    type="date"
                    class="form-control"
                    :class="{ 'is-invalid': editErrors.ngaySinh }"
                    required
                  />
                  <div class="invalid-feedback">{{ editErrors.ngaySinh?.[0] }}</div>
                </div>
              </div>

              <!-- Hàng 3: CCCD & SĐT -->
              <div class="row g-3 mb-3">
                <div class="col-md-6">
                  <label class="form-label small fw-semibold">
                    Số CCCD / CMND <span class="text-danger">*</span>
                  </label>
                  <input
                    v-model="editForm.cccd"
                    type="text"
                    class="form-control font-monospace"
                    :class="{ 'is-invalid': editErrors.cccd }"
                    maxlength="20"
                    required
                  />
                  <div class="invalid-feedback">{{ editErrors.cccd?.[0] }}</div>
                </div>

                <div class="col-md-6">
                  <label class="form-label small fw-semibold">
                    Số điện thoại liên hệ <span class="text-danger">*</span>
                  </label>
                  <input
                    v-model="editForm.soDienThoai"
                    type="text"
                    class="form-control font-monospace"
                    :class="{ 'is-invalid': editErrors.soDienThoai }"
                    maxlength="15"
                    required
                  />
                  <div class="invalid-feedback">{{ editErrors.soDienThoai?.[0] }}</div>
                </div>
              </div>

              <!-- Hàng 4: Chức vụ & Trạng thái làm việc -->
              <div class="row g-3">
                <div class="col-md-6">
                  <label class="form-label small fw-semibold">
                    Chức vụ nhân viên <span class="text-danger">*</span>
                  </label>
                  <select
                    v-model="editForm.chucVu"
                    class="form-select"
                    :class="{ 'is-invalid': editErrors.chucVu }"
                    :disabled="isSelf(selectedEmployee)"
                    required
                  >
                    <option value="Quản lý">Quản lý</option>
                    <option value="Lễ tân">Lễ tân</option>
                    <option value="Buồng phòng">Buồng phòng</option>
                  </select>
                  <div class="invalid-feedback">{{ editErrors.chucVu?.[0] }}</div>
                  <small class="text-muted d-block mt-1" style="font-size: 0.72rem;">
                    <i class="bi bi-info-circle me-1"></i>Thay đổi chức vụ sẽ tự động thu hồi phiên đăng nhập hiện tại theo BR08.15.
                  </small>
                </div>

                <div class="col-md-6">
                  <label class="form-label small fw-semibold">
                    Trạng thái làm việc <span class="text-danger">*</span>
                  </label>
                  <select
                    v-model="editForm.trangThai"
                    class="form-select"
                    :class="{ 'is-invalid': editErrors.trangThai }"
                    :disabled="isSelf(selectedEmployee)"
                    required
                  >
                    <option value="Đang làm">Đang làm</option>
                    <option value="Thử việc">Thử việc</option>
                    <option value="Đã nghỉ việc">Đã nghỉ việc</option>
                  </select>
                  <div class="invalid-feedback">{{ editErrors.trangThai?.[0] }}</div>
                  <small
                    v-if="editForm.trangThai === 'Đã nghỉ việc'"
                    class="text-danger d-block mt-1 fw-semibold"
                    style="font-size: 0.72rem;"
                  >
                    <i class="bi bi-exclamation-triangle-fill me-1"></i>Khi chuyển sang "Đã nghỉ việc", tài khoản sẽ bị KHÓA và các phiên đăng nhập bị thu hồi lập tức theo BR08.17.
                  </small>
                </div>
              </div>
            </div>

            <div class="modal-footer bg-light px-4 py-3 border-top">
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
                class="btn btn-teal text-white rounded-3 fw-semibold d-flex align-items-center gap-1 shadow-sm"
                :disabled="isSubmitting"
              >
                <span v-if="isSubmitting" class="spinner-border spinner-border-sm me-1"></span>
                <i v-else class="bi bi-check-lg me-1"></i>
                Lưu thay đổi
              </button>
            </div>
          </form>
        </div>
      </div>
    </div>

    <!-- ======================================================== -->
    <!-- MODAL 3: XÁC NHẬN CHUYỂN TRẠNG THÁI / NGHỈ VIỆC         -->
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
          <div class="modal-header bg-navy text-white px-4 py-3">
            <div class="d-flex align-items-center gap-2">
              <i class="bi bi-person-exclamation fs-5 text-warning"></i>
              <h5 class="modal-title fw-bold mb-0">Cập Nhật Trạng Thái Làm Việc</h5>
            </div>
            <button
              type="button"
              class="btn-close btn-close-white"
              :disabled="isSubmitting"
              @click="closeStatusModal"
            ></button>
          </div>

          <div class="modal-body p-4">
            <p class="mb-3">
              Bạn đang thay đổi trạng thái làm việc cho nhân viên:
              <strong class="text-navy">{{ selectedEmployee?.hoTen }}</strong>
              (Chức vụ: <span class="badge bg-secondary">{{ selectedEmployee?.chucVu }}</span>)
            </p>

            <div class="mb-3">
              <label class="form-label small fw-semibold">Chọn trạng thái mới:</label>
              <select v-model="targetStatus" class="form-select">
                <option value="Đang làm">Đang làm</option>
                <option value="Thử việc">Thử việc</option>
                <option value="Đã nghỉ việc">Đã nghỉ việc</option>
              </select>
            </div>

            <!-- Cảnh báo khi chọn Đã nghỉ việc -->
            <div v-if="targetStatus === 'Đã nghỉ việc'" class="alert alert-danger d-flex align-items-start gap-2 p-3 rounded-3 mb-0">
              <i class="bi bi-shield-slash-fill fs-5 mt-0.5"></i>
              <div class="small">
                <strong>Cảnh báo nghiệp vụ (BR08.17):</strong>
                <ul class="mb-0 ps-3 mt-1">
                  <li>Hồ sơ nhân viên vẫn được <strong>giữ lại</strong> trong hệ thống (không xóa cứng).</li>
                  <li>Tài khoản đăng nhập liên kết sẽ tự động chuyển sang trạng thái <strong>Khóa</strong>.</li>
                  <li>Mọi phiên đăng nhập hiện tại của nhân viên sẽ bị <strong>thu hồi ngay lập tức</strong>.</li>
                </ul>
              </div>
            </div>

            <!-- Cảnh báo khi kích hoạt lại từ Đã nghỉ việc -->
            <div v-else-if="selectedEmployee?.trangThai === 'Đã nghỉ việc'" class="alert alert-info d-flex align-items-center gap-2 p-3 rounded-3 mb-0 small">
              <i class="bi bi-info-circle-fill fs-5"></i>
              <div>
                <strong>Lưu ý:</strong> Khi chuyển nhân viên trở lại làm việc, nếu tài khoản trước đó bị khóa, Quản lý có thể cần mở khóa tài khoản tại màn hình Quản lý tài khoản (UC11).
              </div>
            </div>
          </div>

          <div class="modal-footer bg-light px-4 py-3 border-top">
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
              class="btn rounded-3 fw-semibold d-flex align-items-center gap-1 shadow-sm"
              :class="targetStatus === 'Đã nghỉ việc' ? 'btn-danger' : 'btn-teal text-white'"
              :disabled="isSubmitting"
              @click="confirmStatusChange"
            >
              <span v-if="isSubmitting" class="spinner-border spinner-border-sm me-1"></span>
              <i v-else class="bi bi-check-lg me-1"></i>
              Xác nhận thay đổi
            </button>
          </div>
        </div>
      </div>
    </div>

    <!-- ======================================================== -->
    <!-- MODAL 4: XEM CHI TIẾT HỒ SƠ NHÂN VIÊN                    -->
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
      <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg rounded-4 overflow-hidden">
          <div class="modal-header bg-navy text-white px-4 py-3">
            <div class="d-flex align-items-center gap-2">
              <i class="bi bi-person-vcard fs-5 text-warning"></i>
              <h5 class="modal-title fw-bold mb-0">Hồ Sơ Nhân Viên #{{ selectedEmployee?.id }}</h5>
            </div>
            <button
              type="button"
              class="btn-close btn-close-white"
              @click="closeDetailModal"
            ></button>
          </div>

          <div class="modal-body p-4">
            <div class="d-flex align-items-center gap-3 mb-4 pb-3 border-bottom">
              <div
                class="avatar-lg rounded-circle d-flex align-items-center justify-content-center text-white fw-bold fs-4 shadow-sm"
                :class="getRoleColorClass(selectedEmployee?.chucVu)"
                style="width: 58px; height: 58px;"
              >
                {{ getInitials(selectedEmployee?.hoTen) }}
              </div>
              <div>
                <h5 class="fw-bold text-navy mb-1">{{ selectedEmployee?.hoTen }}</h5>
                <div class="d-flex align-items-center gap-2">
                  <span class="badge rounded-pill px-2.5 py-1 fw-semibold" :class="getRoleBadgeClass(selectedEmployee?.chucVu)">
                    {{ selectedEmployee?.chucVu }}
                  </span>
                  <span class="badge rounded-pill px-2.5 py-1 fw-semibold" :class="getStatusBadgeClass(selectedEmployee?.trangThai)">
                    {{ selectedEmployee?.trangThai }}
                  </span>
                </div>
              </div>
            </div>

            <div class="row g-2 small">
              <div class="col-5 text-muted">Mã nhân viên:</div>
              <div class="col-7 fw-bold text-navy">#{{ selectedEmployee?.id }}</div>

              <div class="col-5 text-muted">Họ và tên:</div>
              <div class="col-7 fw-bold text-navy">{{ selectedEmployee?.hoTen }}</div>

              <div class="col-5 text-muted">Ngày sinh:</div>
              <div class="col-7 text-navy">{{ selectedEmployee?.ngaySinh || 'Chưa cập nhật' }}</div>

              <div class="col-5 text-muted">Số CCCD / CMND:</div>
              <div class="col-7 font-monospace text-navy">{{ selectedEmployee?.cccd }}</div>

              <div class="col-5 text-muted">Số điện thoại:</div>
              <div class="col-7 font-monospace text-navy">{{ selectedEmployee?.soDienThoai }}</div>

              <div class="col-5 text-muted">Tài khoản đăng nhập:</div>
              <div class="col-7 font-monospace fw-semibold text-navy">
                {{ selectedEmployee?.tai_khoan?.tenDangNhap || 'Không có' }}
                <span
                  v-if="selectedEmployee?.tai_khoan"
                  class="badge ms-1"
                  :class="selectedEmployee?.tai_khoan.trangThai === 'Hoạt động' ? 'bg-success-subtle text-teal' : 'bg-danger-subtle text-danger'"
                >
                  {{ selectedEmployee?.tai_khoan.trangThai }}
                </span>
              </div>

              <div class="col-5 text-muted">Ngày tạo hồ sơ:</div>
              <div class="col-7 text-navy">{{ formatDate(selectedEmployee?.created_at) }}</div>

              <div class="col-5 text-muted">Cập nhật lần cuối:</div>
              <div class="col-7 text-navy">{{ formatDate(selectedEmployee?.updated_at) }}</div>
            </div>
          </div>

          <div class="modal-footer bg-light px-4 py-3 border-top">
            <button
              type="button"
              class="btn btn-secondary rounded-3"
              @click="closeDetailModal"
            >
              Đóng
            </button>
          </div>
        </div>
      </div>
    </div>

    <!-- ======================================================== -->
    <!-- TOAST NOTIFICATION CONTAINER                            -->
    <!-- ======================================================== -->
    <div class="toast-container position-fixed top-0 end-0 p-3" style="z-index: 1090;">
      <div
        v-if="toast.show"
        class="toast show align-items-center text-white border-0 shadow-lg rounded-3"
        :class="toast.type === 'success' ? 'bg-teal' : (toast.type === 'warning' ? 'bg-warning text-dark' : 'bg-danger')"
        role="alert"
        aria-live="assertive"
        aria-atomic="true"
      >
        <div class="d-flex">
          <div class="toast-body d-flex align-items-center gap-2">
            <i :class="toast.type === 'success' ? 'bi bi-check-circle-fill' : 'bi bi-exclamation-circle-fill'" class="fs-5"></i>
            <div>{{ toast.message }}</div>
          </div>
          <button
            type="button"
            class="btn-close btn-close-white me-2 m-auto"
            @click="toast.show = false"
          ></button>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, reactive, computed, onMounted } from 'vue'
import axios from 'axios'

// 1. Quản lý trạng thái và dữ liệu
const employees = ref([])
const isLoading = ref(false)
const isSubmitting = ref(false)
const errorMessage = ref('')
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
  chucVu: '',
  trangThai: '',
})

// Toast
const toast = reactive({
  show: false,
  message: '',
  type: 'success',
})

// Modals State
const showCreateModal = ref(false)
const showEditModal = ref(false)
const showStatusModal = ref(false)
const showDetailModal = ref(false)
const selectedEmployee = ref(null)
const targetStatus = ref('Đang làm')
const showPassword = ref(false)

// Form Tạo nhân viên
const createForm = reactive({
  tenDangNhap: '',
  password: '',
  chucVu: 'Lễ tân',
  hoTen: '',
  ngaySinh: '',
  cccd: '',
  soDienThoai: '',
  trangThai: 'Đang làm',
})
const createErrors = ref({})

// Form Chỉnh sửa nhân viên
const editForm = reactive({
  hoTen: '',
  ngaySinh: '',
  cccd: '',
  soDienThoai: '',
  chucVu: '',
  trangThai: '',
  password: '',
})
const editErrors = ref({})

// Helper hiển thị thông báo Toast
const showToast = (message, type = 'success') => {
  toast.message = message
  toast.type = type
  toast.show = true
  setTimeout(() => {
    toast.show = false
  }, 4000)
}

// 2. Thống kê số lượng nhân viên
const summaryMetrics = computed(() => {
  const total = pagination.total || employees.value.length
  let active = 0
  let probation = 0
  let resigned = 0

  employees.value.forEach((emp) => {
    if (emp.trangThai === 'Đang làm') active++
    else if (emp.trangThai === 'Thử việc') probation++
    else if (emp.trangThai === 'Đã nghỉ việc') resigned++
  })

  return {
    total,
    active,
    probation,
    resigned,
  }
})

// Kiểm tra xem hồ sơ có phải là của người dùng đang đăng nhập không
const isSelf = (emp) => {
  if (!emp || !currentUser.value) return false
  const currentUserId = currentUser.value.id
  return (emp.maTaiKhoan && Number(emp.maTaiKhoan) === Number(currentUserId)) ||
         (emp.tai_khoan && Number(emp.tai_khoan.id) === Number(currentUserId))
}

// Helper lấy ký tự viết tắt họ tên
const getInitials = (name) => {
  if (!name) return 'NV'
  const words = name.trim().split(/\s+/)
  if (words.length === 1) return words[0].substring(0, 2).toUpperCase()
  return (words[words.length - 2][0] + words[words.length - 1][0]).toUpperCase()
}

// Helper màu đại diện vai trò
const getRoleColorClass = (role) => {
  switch (role) {
    case 'Quản lý':
      return 'bg-navy'
    case 'Lễ tân':
      return 'bg-teal'
    case 'Buồng phòng':
      return 'bg-warning text-dark'
    default:
      return 'bg-secondary'
  }
}

// Helper Badge vai trò
const getRoleBadgeClass = (role) => {
  switch (role) {
    case 'Quản lý':
      return 'bg-primary-subtle text-primary border border-primary-subtle'
    case 'Lễ tân':
      return 'bg-success-subtle text-teal border border-teal-subtle'
    case 'Buồng phòng':
      return 'bg-warning-subtle text-warning-emphasis border border-warning-subtle'
    default:
      return 'bg-secondary-subtle text-secondary'
  }
}

// Helper Badge trạng thái
const getStatusBadgeClass = (status) => {
  switch (status) {
    case 'Đang làm':
      return 'bg-success-subtle text-teal'
    case 'Thử việc':
      return 'bg-info-subtle text-info-emphasis'
    case 'Đã nghỉ việc':
      return 'bg-danger-subtle text-danger'
    default:
      return 'bg-secondary-subtle text-secondary'
  }
}

// Format ngày tháng
const formatDate = (dateStr) => {
  if (!dateStr) return '—'
  const d = new Date(dateStr)
  if (isNaN(d.getTime())) return dateStr
  return d.toLocaleString('vi-VN', {
    day: '2-digit',
    month: '2-digit',
    year: 'numeric',
    hour: '2-digit',
    minute: '2-digit',
  })
}

// 3. API: Tải danh sách nhân viên
const fetchEmployees = async (page = 1) => {
  isLoading.value = true
  errorMessage.value = ''

  try {
    const token = localStorage.getItem('access_token')
    const params = {
      page,
      per_page: pagination.perPage,
    }

    if (filters.keyword.trim()) params.search = filters.keyword.trim()
    if (filters.chucVu) params.chucVu = filters.chucVu
    if (filters.trangThai) params.trangThai = filters.trangThai

    const response = await axios.get('/api/v1/employees', {
      params,
      headers: {
        Authorization: `Bearer ${token}`,
      },
    })

    if (response.data && response.data.success) {
      employees.value = response.data.data || []
      if (response.data.meta) {
        pagination.currentPage = response.data.meta.current_page
        pagination.lastPage = response.data.meta.last_page
        pagination.total = response.data.meta.total
      }
    }
  } catch (err) {
    if (err.response?.status === 401) {
      localStorage.removeItem('access_token')
      localStorage.removeItem('user')
      showToast('Phiên làm việc đã hết hạn. Vui lòng đăng nhập lại.', 'danger')
      setTimeout(() => {
        window.location.href = '/dang-nhap'
      }, 1500)
    } else if (err.response?.status === 403) {
      errorMessage.value = 'Bạn không có quyền truy cập quản lý nhân viên (Chỉ Quản lý mới được phép).'
      showToast(errorMessage.value, 'danger')
    } else {
      errorMessage.value = err.response?.data?.message || 'Không thể tải danh sách nhân viên từ máy chủ.'
      showToast(errorMessage.value, 'danger')
    }
  } finally {
    isLoading.value = false
  }
}

// Tìm kiếm & Thay đổi trang
const handleSearch = () => {
  pagination.currentPage = 1
  fetchEmployees(1)
}

const resetFilters = () => {
  filters.keyword = ''
  filters.chucVu = ''
  filters.trangThai = ''
  handleSearch()
}

const changePage = (newPage) => {
  if (newPage >= 1 && newPage <= pagination.lastPage) {
    fetchEmployees(newPage)
  }
}

// 4. Modal Tạo nhân viên
const openCreateModal = () => {
  Object.assign(createForm, {
    tenDangNhap: '',
    password: '',
    chucVu: 'Lễ tân',
    hoTen: '',
    ngaySinh: '1995-01-15',
    cccd: '',
    soDienThoai: '',
    trangThai: 'Đang làm',
  })
  createErrors.value = {}
  showCreateModal.value = true
}

const closeCreateModal = () => {
  showCreateModal.value = false
  createErrors.value = {}
}

const quickFillCreateForm = (role) => {
  const randNum = Math.floor(1000 + Math.random() * 9000)
  if (role === 'letan') {
    createForm.tenDangNhap = `letan_${randNum}`
    createForm.password = 'Password123@'
    createForm.chucVu = 'Lễ tân'
    createForm.hoTen = `Nguyễn Thị Lễ Tân ${randNum}`
    createForm.ngaySinh = '1996-05-12'
    createForm.cccd = `00119600${randNum}`
    createForm.soDienThoai = `091${randNum}567`
    createForm.trangThai = 'Đang làm'
  } else if (role === 'buongphong') {
    createForm.tenDangNhap = `buongphong_${randNum}`
    createForm.password = 'Password123@'
    createForm.chucVu = 'Buồng phòng'
    createForm.hoTen = `Lê Văn Dọn Phòng ${randNum}`
    createForm.ngaySinh = '1993-08-22'
    createForm.cccd = `00119300${randNum}`
    createForm.soDienThoai = `093${randNum}890`
    createForm.trangThai = 'Đang làm'
  } else {
    createForm.tenDangNhap = `quanly_${randNum}`
    createForm.password = 'Password123@'
    createForm.chucVu = 'Quản lý'
    createForm.hoTen = `Trần Giám Sát ${randNum}`
    createForm.ngaySinh = '1989-11-03'
    createForm.cccd = `00118900${randNum}`
    createForm.soDienThoai = `098${randNum}123`
    createForm.trangThai = 'Đang làm'
  }
}

const submitCreateEmployee = async () => {
  isSubmitting.value = true
  createErrors.value = {}

  try {
    const token = localStorage.getItem('access_token')
    const payload = {
      tenDangNhap: createForm.tenDangNhap.trim(),
      password: createForm.password,
      chucVu: createForm.chucVu,
      hoTen: createForm.hoTen.trim(),
      ngaySinh: createForm.ngaySinh,
      cccd: createForm.cccd.trim(),
      soDienThoai: createForm.soDienThoai.trim(),
      trangThai: createForm.trangThai,
    }

    const res = await axios.post('/api/v1/employees', payload, {
      headers: {
        Authorization: `Bearer ${token}`,
      },
    })

    if (res.data && res.data.success) {
      showToast('Tạo hồ sơ nhân viên thành công!', 'success')
      closeCreateModal()
      fetchEmployees(1)
    }
  } catch (err) {
    if (err.response?.status === 422) {
      createErrors.value = err.response.data.errors || {}
      showToast(err.response.data.message || 'Dữ liệu không hợp lệ. Vui lòng kiểm tra lại.', 'danger')
    } else if (err.response?.status === 409) {
      showToast(err.response.data.message || 'Xung đột dữ liệu nhân viên.', 'danger')
    } else {
      showToast(err.response?.data?.message || 'Có lỗi xảy ra khi tạo nhân viên.', 'danger')
    }
  } finally {
    isSubmitting.value = false
  }
}

// 5. Modal Chỉnh sửa nhân viên
const openEditModal = (emp) => {
  selectedEmployee.value = emp
  Object.assign(editForm, {
    hoTen: emp.hoTen || '',
    ngaySinh: emp.ngaySinh || '',
    cccd: emp.cccd || '',
    soDienThoai: emp.soDienThoai || '',
    chucVu: emp.chucVu || 'Lễ tân',
    trangThai: emp.trangThai || 'Đang làm',
    password: '',
  })
  editErrors.value = {}
  showEditModal.value = true
}

const closeEditModal = () => {
  showEditModal.value = false
  selectedEmployee.value = null
  editErrors.value = {}
}

const submitEditEmployee = async () => {
  if (!selectedEmployee.value) return

  isSubmitting.value = true
  editErrors.value = {}

  try {
    const token = localStorage.getItem('access_token')
    const payload = {
      hoTen: editForm.hoTen.trim(),
      ngaySinh: editForm.ngaySinh,
      cccd: editForm.cccd.trim(),
      soDienThoai: editForm.soDienThoai.trim(),
      chucVu: editForm.chucVu,
      trangThai: editForm.trangThai,
    }

    if (editForm.password.trim()) {
      payload.password = editForm.password.trim()
    }

    const res = await axios.put(`/api/v1/employees/${selectedEmployee.value.id}`, payload, {
      headers: {
        Authorization: `Bearer ${token}`,
      },
    })

    if (res.data && res.data.success) {
      showToast('Cập nhật hồ sơ nhân viên thành công!', 'success')
      closeEditModal()
      fetchEmployees(pagination.currentPage)
    }
  } catch (err) {
    if (err.response?.status === 422) {
      editErrors.value = err.response.data.errors || {}
      showToast(err.response.data.message || 'Dữ liệu không hợp lệ. Vui lòng kiểm tra lại.', 'danger')
    } else if (err.response?.status === 409) {
      showToast(err.response.data.message || 'Thao tác bị từ chối do xung đột dữ liệu bảo vệ.', 'danger')
    } else {
      showToast(err.response?.data?.message || 'Có lỗi xảy ra khi cập nhật hồ sơ nhân viên.', 'danger')
    }
  } finally {
    isSubmitting.value = false
  }
}

// 6. Modal Cập nhật trạng thái / Nghỉ việc
const openStatusModal = (emp) => {
  selectedEmployee.value = emp
  targetStatus.value = emp.trangThai === 'Đang làm' ? 'Đã nghỉ việc' : 'Đang làm'
  showStatusModal.value = true
}

const closeStatusModal = () => {
  showStatusModal.value = false
  selectedEmployee.value = null
}

const confirmStatusChange = async () => {
  if (!selectedEmployee.value) return

  isSubmitting.value = true

  try {
    const token = localStorage.getItem('access_token')
    const res = await axios.put(`/api/v1/employees/${selectedEmployee.value.id}/status`, {
      trangThai: targetStatus.value,
    }, {
      headers: {
        Authorization: `Bearer ${token}`,
      },
    })

    if (res.data && res.data.success) {
      showToast(res.data.message || 'Cập nhật trạng thái nhân viên thành công!', 'success')
      closeStatusModal()
      fetchEmployees(pagination.currentPage)
    }
  } catch (err) {
    if (err.response?.status === 409) {
      showToast(err.response.data.message || 'Không thể tự chuyển bản thân sang nghỉ việc.', 'danger')
    } else {
      showToast(err.response?.data?.message || 'Cập nhật trạng thái thất bại.', 'danger')
    }
  } finally {
    isSubmitting.value = false
  }
}

// 7. Modal Chi tiết nhân viên
const openDetailModal = (emp) => {
  selectedEmployee.value = emp
  showDetailModal.value = true
}

const closeDetailModal = () => {
  showDetailModal.value = false
  selectedEmployee.value = null
}

// 8. Chức năng Quick-Test chuyển đổi người dùng
const quickSwitchUser = async (tenDangNhap, password, vaiTro) => {
  isLoading.value = true
  try {
    const response = await axios.post('/api/v1/auth/login', {
      tenDangNhap,
      password,
    })

    if (response.data && response.data.success) {
      const data = response.data.data
      localStorage.setItem('access_token', data.access_token)
      localStorage.setItem('user', JSON.stringify({
        id: data.user?.id || 1,
        tenDangNhap: data.user?.tenDangNhap || tenDangNhap,
        vaiTro: data.user?.vaiTro || vaiTro,
        hoTen: data.user?.hoTen || tenDangNhap,
      }))
      currentUser.value = {
        id: data.user?.id || 1,
        tenDangNhap: data.user?.tenDangNhap || tenDangNhap,
        vaiTro: data.user?.vaiTro || vaiTro,
        hoTen: data.user?.hoTen || tenDangNhap,
      }

      showToast(`Đã chuyển sang tài khoản ${tenDangNhap} (${vaiTro})`, 'success')

      // Nếu không phải Quản lý, kiểm tra hành vi chặn quyền 403
      if (vaiTro !== 'Quản lý') {
        showToast(`Tài khoản vai trò ${vaiTro} không có quyền truy cập UC21 (Sẽ nhận lỗi 403).`, 'warning')
      }

      fetchEmployees(1)
    }
  } catch (err) {
    showToast(err.response?.data?.message || 'Không thể đổi người dùng kiểm thử.', 'danger')
  } finally {
    isLoading.value = false
  }
}

// 9. Khởi chạy khi component mount
onMounted(() => {
  try {
    const userStr = localStorage.getItem('user')
    if (userStr) {
      currentUser.value = JSON.parse(userStr)
    }
  } catch {
    currentUser.value = { vaiTro: 'Quản lý', tenDangNhap: 'admin' }
  }

  fetchEmployees()
})
</script>

<style scoped>
.employee-management-page {
  background-color: #f8fafc;
  min-height: 100vh;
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
  background-color: rgba(15, 118, 110, 0.1) !important;
}

.border-teal-subtle {
  border-color: rgba(15, 118, 110, 0.3) !important;
}

.btn-teal {
  background-color: #0f766e;
  border-color: #0f766e;
}

.btn-teal:hover {
  background-color: #0d655e;
  border-color: #0d655e;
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

.header-icon-box {
  width: 52px;
  height: 52px;
}

.stat-icon-wrapper {
  width: 48px;
  height: 48px;
  display: flex;
  align-items: center;
  justify-content: center;
  font-size: 1.4rem;
}

.employee-row {
  transition: background-color 0.15s ease-in-out;
}

.employee-row:hover {
  background-color: rgba(15, 118, 110, 0.03);
}

.spin-icon {
  animation: spin 1s linear infinite;
}

@keyframes spin {
  from {
    transform: rotate(0deg);
  }
  to {
    transform: rotate(360deg);
  }
}

.modal-backdrop.show {
  opacity: 0.5;
}
</style>

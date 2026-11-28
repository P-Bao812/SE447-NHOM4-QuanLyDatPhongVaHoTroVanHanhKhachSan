<template>
  <div class="user-management-page py-4">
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
            Quản lý tài khoản
          </li>
        </ol>
      </nav>

      <!-- 2. Page Header -->
      <div class="row align-items-center mb-4 g-3">
        <div class="col-lg-8">
          <div class="d-flex align-items-center gap-3">
            <div class="header-icon-box bg-teal-subtle text-teal rounded-3 d-flex align-items-center justify-content-center">
              <i class="bi bi-person-gear fs-3"></i>
            </div>
            <div>
              <h2 class="fw-bold text-navy mb-1">Quản Lý Tài Khoản Hệ Thống</h2>
              <p class="text-muted mb-0 small">
                Tra cứu, tạo mới tài khoản gắn vai trò, cập nhật thông tin nhân viên / khách hàng và kiểm soát trạng thái khóa/mở khóa tài khoản (UC11).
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
              <span class="small text-muted">Chuyển tài khoản kiểm thử quyền hạn:</span>
              <button
                type="button"
                class="btn btn-sm btn-outline-secondary rounded-3"
                :class="{ 'btn-secondary text-white': currentUser.tenDangNhap === 'admin' }"
                :disabled="isLoading"
                @click="quickSwitchUser('admin', 'Password123@', 'Quản lý')"
              >
                <i class="bi bi-shield-check me-1"></i> Quản lý (admin)
              </button>
              <button
                type="button"
                class="btn btn-sm btn-outline-secondary rounded-3"
                :class="{ 'btn-secondary text-white': currentUser.tenDangNhap === 'letan01' }"
                :disabled="isLoading"
                @click="quickSwitchUser('letan01', 'Password123@', 'Lễ tân')"
              >
                <i class="bi bi-person-badge me-1"></i> Lễ tân (letan01)
              </button>
              <button
                type="button"
                class="btn btn-sm btn-outline-secondary rounded-3"
                :class="{ 'btn-secondary text-white': currentUser.tenDangNhap === 'khachhang01' }"
                :disabled="isLoading"
                @click="quickSwitchUser('khachhang01', 'Password123@', 'Khách hàng')"
              >
                <i class="bi bi-person me-1"></i> Khách hàng (khachhang01)
              </button>
            </div>

            <div class="d-flex align-items-center gap-2">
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
                @click="fetchAccounts"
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
                <div class="text-muted small">Tổng tài khoản</div>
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
                <div class="text-muted small">Đang hoạt động</div>
                <h4 class="fw-bold text-teal mb-0">{{ summaryMetrics.active }}</h4>
              </div>
            </div>
          </div>
        </div>

        <div class="col-sm-6 col-xl-3">
          <div class="card border-0 shadow-sm rounded-4 h-100 bg-white">
            <div class="card-body p-3 d-flex align-items-center gap-3">
              <div class="stat-icon-wrapper rounded-3 bg-danger-subtle text-danger">
                <i class="bi bi-lock-fill"></i>
              </div>
              <div>
                <div class="text-muted small">Đã bị khóa</div>
                <h4 class="fw-bold text-danger mb-0">{{ summaryMetrics.locked }}</h4>
              </div>
            </div>
          </div>
        </div>

        <div class="col-sm-6 col-xl-3">
          <div class="card border-0 shadow-sm rounded-4 h-100 bg-white">
            <div class="card-body p-3 d-flex align-items-center gap-3">
              <div class="stat-icon-wrapper rounded-3 bg-info-subtle text-info-emphasis">
                <i class="bi bi-person-vcard-fill"></i>
              </div>
              <div>
                <div class="text-muted small">Nhân viên / Khách</div>
                <h4 class="fw-bold text-navy mb-0">
                  {{ summaryMetrics.staff }} <small class="text-muted fs-6">/ {{ summaryMetrics.customer }}</small>
                </h4>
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
                  placeholder="Tìm tên đăng nhập, họ tên, SĐT, CCCD..."
                  @keyup.enter="handleSearch"
                />
                <button class="btn btn-teal text-white" type="button" @click="handleSearch">
                  Tìm
                </button>
              </div>
            </div>

            <!-- Lọc theo Vai trò -->
            <div class="col-6 col-md-3 col-lg-3">
              <select v-model="filters.vaiTro" class="form-select form-select-sm" @change="handleSearch">
                <option value="">-- Tất cả vai trò --</option>
                <option value="Quản lý">Quản lý</option>
                <option value="Lễ tân">Lễ tân</option>
                <option value="Buồng phòng">Buồng phòng</option>
                <option value="Khách hàng">Khách hàng</option>
              </select>
            </div>

            <!-- Lọc theo Trạng thái -->
            <div class="col-6 col-md-2 col-lg-2">
              <select v-model="filters.trangThai" class="form-select form-select-sm" @change="handleSearch">
                <option value="">-- Trạng thái --</option>
                <option value="Hoạt động">Hoạt động</option>
                <option value="Khóa">Đã khóa</option>
              </select>
            </div>

            <!-- Nút Tạo tài khoản & Reset -->
            <div class="col-12 col-md-2 col-lg-3 text-md-end d-flex gap-2 justify-content-md-end">
              <button
                v-if="filters.keyword || filters.vaiTro || filters.trangThai"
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
                <i class="bi bi-person-plus-fill"></i>
                <span>Tạo tài khoản</span>
              </button>
            </div>
          </div>
        </div>
      </div>

      <!-- 6. Main Data Table -->
      <div class="card border-0 shadow-sm rounded-4 bg-white overflow-hidden mb-4">
        <!-- Loading State -->
        <div v-if="isLoading" class="p-5 text-center">
          <div class="spinner-border text-teal mb-3" role="status">
            <span class="visually-hidden">Đang tải...</span>
          </div>
          <div class="text-muted fw-semibold">Đang tải danh sách tài khoản...</div>
        </div>

        <!-- Empty State -->
        <div v-else-if="accounts.length === 0" class="p-5 text-center">
          <div class="header-icon-box bg-light rounded-circle text-muted mx-auto mb-3 d-flex align-items-center justify-content-center">
            <i class="bi bi-person-x fs-2"></i>
          </div>
          <h5 class="fw-bold text-navy mb-1">Không tìm thấy tài khoản nào</h5>
          <p class="text-muted small mb-3">
            {{
              filters.keyword || filters.vaiTro || filters.trangThai
                ? 'Không có kết quả khớp với điều kiện tìm kiếm và bộ lọc hiện tại.'
                : 'Hệ thống chưa có tài khoản nào được ghi nhận.'
            }}
          </p>
          <button
            v-if="filters.keyword || filters.vaiTro || filters.trangThai"
            type="button"
            class="btn btn-sm btn-outline-teal rounded-3"
            @click="resetFilters"
          >
            <i class="bi bi-arrow-counterclockwise me-1"></i> Đặt lại bộ lọc
          </button>
        </div>

        <!-- Table View -->
        <div v-else class="table-responsive">
          <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
              <tr class="small text-muted text-uppercase" style="letter-spacing: 0.5px; font-size: 0.75rem;">
                <th class="ps-3" style="width: 60px;">Mã</th>
                <th>Tài khoản</th>
                <th>Họ và tên</th>
                <th>Vai trò</th>
                <th>Thông tin liên hệ</th>
                <th class="text-center">Trạng thái</th>
                <th>Ngày tạo</th>
                <th class="text-end pe-3">Thao tác</th>
              </tr>
            </thead>
            <tbody>
              <tr v-for="item in accounts" :key="item.id" class="transition-all">
                <!-- Mã TK -->
                <td class="ps-3 fw-bold text-muted small">
                  #{{ item.id }}
                </td>

                <!-- Tên đăng nhập -->
                <td>
                  <div class="d-flex align-items-center gap-2">
                    <div class="avatar-sm rounded-circle d-flex align-items-center justify-content-center text-white fw-bold shadow-sm" :class="getAvatarColorClass(item.vaiTro)">
                      {{ (item.tenDangNhap || 'U').charAt(0).toUpperCase() }}
                    </div>
                    <div>
                      <div class="fw-bold text-navy text-truncate" style="max-width: 150px;">
                        {{ item.tenDangNhap }}
                      </div>
                      <span v-if="item.id === currentUser.id" class="badge bg-primary-subtle text-primary border border-primary-subtle" style="font-size: 0.65rem;">
                        Tài khoản của bạn
                      </span>
                    </div>
                  </div>
                </td>

                <!-- Họ và tên -->
                <td>
                  <div class="fw-semibold text-navy">
                    {{ item.hoTen || 'Chưa cập nhật' }}
                  </div>
                  <small v-if="item.nhanVien?.chucVu" class="text-muted" style="font-size: 0.72rem;">
                    Chức vụ: {{ item.nhanVien.chucVu }}
                  </small>
                </td>

                <!-- Vai trò -->
                <td>
                  <span class="badge rounded-pill px-2.5 py-1.5 fw-semibold" :class="getRoleBadgeClass(item.vaiTro)">
                    <i :class="getRoleIconClass(item.vaiTro)" class="me-1"></i>
                    {{ item.vaiTro || 'Khách hàng' }}
                  </span>
                </td>

                <!-- Liên hệ -->
                <td class="small">
                  <div v-if="item.nhanVien?.soDienThoai || item.khachHang?.soDienThoai" class="d-flex align-items-center gap-1 text-navy">
                    <i class="bi bi-telephone text-muted" style="font-size: 0.75rem;"></i>
                    <span>{{ item.nhanVien?.soDienThoai || item.khachHang?.soDienThoai }}</span>
                  </div>
                  <div v-if="item.khachHang?.email" class="text-muted text-truncate" style="max-width: 180px; font-size: 0.75rem;">
                    <i class="bi bi-envelope me-1"></i>{{ item.khachHang.email }}
                  </div>
                  <div v-if="item.nhanVien?.cccd || item.khachHang?.cccd" class="text-muted" style="font-size: 0.72rem;">
                    CCCD: {{ item.nhanVien?.cccd || item.khachHang?.cccd }}
                  </div>
                </td>

                <!-- Trạng thái -->
                <td class="text-center">
                  <span
                    class="badge rounded-pill px-2.5 py-1.5 fw-semibold"
                    :class="item.trangThai === 'Hoạt động' ? 'bg-success-subtle text-teal border border-success-subtle' : 'bg-danger-subtle text-danger border border-danger-subtle'"
                  >
                    <i :class="item.trangThai === 'Hoạt động' ? 'bi bi-check-circle-fill me-1' : 'bi bi-lock-fill me-1'"></i>
                    {{ item.trangThai }}
                  </span>
                </td>

                <!-- Ngày tạo -->
                <td class="small text-muted">
                  {{ formatDate(item.created_at) }}
                </td>

                <!-- Thao tác -->
                <td class="text-end pe-3">
                  <div class="btn-group btn-group-sm">
                    <!-- Nút xem chi tiết -->
                    <button
                      type="button"
                      class="btn btn-outline-secondary"
                      title="Xem chi tiết"
                      @click="openDetailModal(item)"
                    >
                      <i class="bi bi-eye"></i>
                    </button>

                    <!-- Nút chỉnh sửa -->
                    <button
                      type="button"
                      class="btn btn-outline-secondary"
                      title="Chỉnh sửa thông tin"
                      @click="openEditModal(item)"
                    >
                      <i class="bi bi-pencil-square"></i>
                    </button>

                    <!-- Nút Khóa / Mở khóa -->
                    <button
                      type="button"
                      class="btn"
                      :class="item.trangThai === 'Hoạt động' ? 'btn-outline-danger' : 'btn-outline-success'"
                      :title="item.id === currentUser.id ? 'Không thể tự khóa chính tài khoản của bạn' : (item.trangThai === 'Hoạt động' ? 'Khóa tài khoản' : 'Mở khóa tài khoản')"
                      :disabled="item.id === currentUser.id"
                      @click="openStatusModal(item)"
                    >
                      <i :class="item.trangThai === 'Hoạt động' ? 'bi bi-lock-fill' : 'bi bi-unlock-fill'"></i>
                    </button>
                  </div>
                </td>
              </tr>
            </tbody>
          </table>
        </div>

        <!-- 7. Pagination Footer -->
        <div v-if="!isLoading && pagination.total > 0" class="card-footer bg-white border-top p-3 d-flex flex-wrap justify-content-between align-items-center gap-2">
          <div class="small text-muted">
            Hiển thị <strong>{{ accounts.length }}</strong> / <strong>{{ pagination.total }}</strong> tài khoản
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
    <!-- MODAL 1: TẠO TÀI KHOẢN MỚI                              -->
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
              <i class="bi bi-person-plus-fill fs-5 text-warning"></i>
              <h5 class="modal-title fw-bold mb-0">Tạo Tài Khoản Người Dùng Mới</h5>
            </div>
            <button
              type="button"
              class="btn-close btn-close-white"
              :disabled="isSubmitting"
              @click="closeCreateModal"
            ></button>
          </div>

          <form @submit.prevent="submitCreateAccount">
            <div class="modal-body p-4">
              <!-- Mẫu test nhanh -->
              <div class="d-flex align-items-center justify-content-between p-2 mb-3 rounded-3 bg-light border">
                <span class="small text-muted">
                  <i class="bi bi-magic me-1 text-teal"></i> Điền nhanh dữ liệu mẫu:
                </span>
                <div class="d-flex gap-2">
                  <button
                    type="button"
                    class="btn btn-xs btn-outline-teal rounded-pill px-2 py-0.5 text-nowrap"
                    style="font-size: 0.75rem;"
                    @click="quickFillCreateForm('khach_hang')"
                  >
                    + Mẫu Khách hàng
                  </button>
                  <button
                    type="button"
                    class="btn btn-xs btn-outline-navy rounded-pill px-2 py-0.5 text-nowrap"
                    style="font-size: 0.75rem;"
                    @click="quickFillCreateForm('nhan_vien')"
                  >
                    + Mẫu Lễ tân
                  </button>
                </div>
              </div>

              <!-- Thông tin đăng nhập -->
              <h6 class="fw-bold text-navy mb-3 pb-2 border-bottom">
                <i class="bi bi-key-fill me-1 text-teal"></i> 1. Thông tin đăng nhập & Vai trò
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
                    placeholder="VD: letan02, khach01..."
                    required
                  />
                  <div class="invalid-feedback">{{ createErrors.tenDangNhap?.[0] }}</div>
                </div>

                <div class="col-md-6">
                  <label class="form-label small fw-semibold">
                    Mật khẩu ban đầu <span class="text-danger">*</span>
                  </label>
                  <div class="input-group">
                    <input
                      v-model="createForm.password"
                      :type="showPassword ? 'text' : 'password'"
                      class="form-control"
                      :class="{ 'is-invalid': createErrors.password }"
                      placeholder="Tối thiểu 6 ký tự..."
                      required
                    />
                    <button
                      type="button"
                      class="btn btn-outline-secondary"
                      tabindex="-1"
                      @click="showPassword = !showPassword"
                    >
                      <i :class="showPassword ? 'bi bi-eye-slash' : 'bi bi-eye'"></i>
                    </button>
                    <div class="invalid-feedback">{{ createErrors.password?.[0] }}</div>
                  </div>
                  <small class="text-muted" style="font-size: 0.72rem;">Mật khẩu sẽ được băm Bcrypt an toàn trước khi lưu CSDL (BR08.11).</small>
                </div>

                <div class="col-md-6">
                  <label class="form-label small fw-semibold">
                    Vai trò người dùng <span class="text-danger">*</span>
                  </label>
                  <select
                    v-model="createForm.vaiTro"
                    class="form-select"
                    :class="{ 'is-invalid': createErrors.vaiTro }"
                    required
                  >
                    <option value="Khách hàng">Khách hàng</option>
                    <option value="Lễ tân">Lễ tân</option>
                    <option value="Buồng phòng">Buồng phòng</option>
                    <option value="Quản lý">Quản lý</option>
                  </select>
                  <div class="invalid-feedback">{{ createErrors.vaiTro?.[0] }}</div>
                </div>

                <div class="col-md-6">
                  <label class="form-label small fw-semibold">
                    Trạng thái khởi tạo
                  </label>
                  <select v-model="createForm.trangThai" class="form-select">
                    <option value="Hoạt động">Hoạt động</option>
                    <option value="Khóa">Khóa</option>
                  </select>
                </div>
              </div>

              <!-- Thông tin hồ sơ liên kết -->
              <h6 class="fw-bold text-navy mb-3 pb-2 border-bottom">
                <i class="bi bi-person-lines-fill me-1 text-teal"></i>
                2. Thông tin hồ sơ
                <span class="badge bg-light text-navy border ms-1" style="font-size: 0.7rem;">
                  {{ createForm.vaiTro === 'Khách hàng' ? 'Bảng khach_hang' : 'Bảng nhan_vien' }}
                </span>
              </h6>

              <div class="row g-3">
                <div class="col-md-6">
                  <label class="form-label small fw-semibold">
                    Họ và tên <span class="text-danger">*</span>
                  </label>
                  <input
                    v-model="createForm.hoTen"
                    type="text"
                    class="form-control"
                    :class="{ 'is-invalid': createErrors.hoTen }"
                    placeholder="VD: Nguyễn Văn An"
                    required
                  />
                  <div class="invalid-feedback">{{ createErrors.hoTen?.[0] }}</div>
                </div>

                <div class="col-md-6">
                  <label class="form-label small fw-semibold">
                    Số điện thoại <span class="text-danger">*</span>
                  </label>
                  <input
                    v-model="createForm.soDienThoai"
                    type="text"
                    class="form-control"
                    :class="{ 'is-invalid': createErrors.soDienThoai }"
                    placeholder="VD: 0988777666"
                    required
                  />
                  <div class="invalid-feedback">{{ createErrors.soDienThoai?.[0] }}</div>
                </div>

                <div class="col-md-6">
                  <label class="form-label small fw-semibold">
                    Số CCCD / CMND
                  </label>
                  <input
                    v-model="createForm.cccd"
                    type="text"
                    class="form-control"
                    :class="{ 'is-invalid': createErrors.cccd }"
                    placeholder="VD: 001200001234"
                  />
                  <div class="invalid-feedback">{{ createErrors.cccd?.[0] }}</div>
                </div>

                <!-- Trường dành riêng cho Khách hàng -->
                <template v-if="createForm.vaiTro === 'Khách hàng'">
                  <div class="col-md-6">
                    <label class="form-label small fw-semibold">
                      Email liên hệ <span class="text-danger">*</span>
                    </label>
                    <input
                      v-model="createForm.email"
                      type="email"
                      class="form-control"
                      :class="{ 'is-invalid': createErrors.email }"
                      placeholder="VD: an.nguyen@example.com"
                      required
                    />
                    <div class="invalid-feedback">{{ createErrors.email?.[0] }}</div>
                  </div>

                  <div class="col-12">
                    <label class="form-label small fw-semibold">Địa chỉ liên hệ</label>
                    <input
                      v-model="createForm.diaChi"
                      type="text"
                      class="form-control"
                      placeholder="VD: 123 Lê Lợi, Quận 1, TP.HCM"
                    />
                  </div>
                </template>

                <!-- Trường dành riêng cho Nhân viên -->
                <template v-else>
                  <div class="col-md-6">
                    <label class="form-label small fw-semibold">Ngày sinh</label>
                    <input
                      v-model="createForm.ngaySinh"
                      type="date"
                      class="form-control"
                    />
                  </div>
                </template>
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
                Lưu tài khoản
              </button>
            </div>
          </form>
        </div>
      </div>
    </div>

    <!-- ======================================================== -->
    <!-- MODAL 2: CHỈNH SỬA TÀI KHOẢN                           -->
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
                Chỉnh Sửa Tài Khoản: {{ selectedAccount?.tenDangNhap }}
              </h5>
            </div>
            <button
              type="button"
              class="btn-close btn-close-white"
              :disabled="isSubmitting"
              @click="closeEditModal"
            ></button>
          </div>

          <form @submit.prevent="submitEditAccount">
            <div class="modal-body p-4">
              <div class="row g-3 mb-4">
                <div class="col-md-6">
                  <label class="form-label small fw-semibold text-muted">Tên đăng nhập</label>
                  <input
                    type="text"
                    class="form-control bg-light"
                    :value="selectedAccount?.tenDangNhap"
                    disabled
                  />
                  <small class="text-muted" style="font-size: 0.72rem;">Tên đăng nhập không thể thay đổi.</small>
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
                    placeholder="Để trống nếu giữ nguyên mật khẩu cũ"
                  />
                  <div class="invalid-feedback">{{ editErrors.password?.[0] }}</div>
                </div>

                <div class="col-md-6">
                  <label class="form-label small fw-semibold">Vai trò</label>
                  <select
                    v-model="editForm.vaiTro"
                    class="form-select"
                    :class="{ 'is-invalid': editErrors.vaiTro }"
                  >
                    <option value="Khách hàng">Khách hàng</option>
                    <option value="Lễ tân">Lễ tân</option>
                    <option value="Buồng phòng">Buồng phòng</option>
                    <option value="Quản lý">Quản lý</option>
                  </select>
                  <div class="invalid-feedback">{{ editErrors.vaiTro?.[0] }}</div>
                </div>

                <div class="col-md-6">
                  <label class="form-label small fw-semibold">Họ và tên</label>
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
                  <label class="form-label small fw-semibold">Số điện thoại</label>
                  <input
                    v-model="editForm.soDienThoai"
                    type="text"
                    class="form-control"
                    :class="{ 'is-invalid': editErrors.soDienThoai }"
                    required
                  />
                  <div class="invalid-feedback">{{ editErrors.soDienThoai?.[0] }}</div>
                </div>

                <div class="col-md-6">
                  <label class="form-label small fw-semibold">Số CCCD</label>
                  <input
                    v-model="editForm.cccd"
                    type="text"
                    class="form-control"
                    :class="{ 'is-invalid': editErrors.cccd }"
                  />
                  <div class="invalid-feedback">{{ editErrors.cccd?.[0] }}</div>
                </div>

                <div v-if="selectedAccount?.khachHang" class="col-md-6">
                  <label class="form-label small fw-semibold">Email</label>
                  <input
                    v-model="editForm.email"
                    type="email"
                    class="form-control"
                    :class="{ 'is-invalid': editErrors.email }"
                  />
                  <div class="invalid-feedback">{{ editErrors.email?.[0] }}</div>
                </div>

                <div v-if="selectedAccount?.khachHang" class="col-md-6">
                  <label class="form-label small fw-semibold">Địa chỉ</label>
                  <input
                    v-model="editForm.diaChi"
                    type="text"
                    class="form-control"
                  />
                </div>

                <div v-if="selectedAccount?.nhanVien" class="col-md-6">
                  <label class="form-label small fw-semibold">Ngày sinh</label>
                  <input
                    v-model="editForm.ngaySinh"
                    type="date"
                    class="form-control"
                  />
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
                <i v-else class="bi bi-save me-1"></i>
                Lưu thay đổi
              </button>
            </div>
          </form>
        </div>
      </div>
    </div>

    <!-- ======================================================== -->
    <!-- MODAL 3: XÁC NHẬN KHÓA / MỞ KHÓA TÀI KHOẢN              -->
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
            class="modal-header text-white px-4 py-3"
            :class="statusTargetValue === 'Khóa' ? 'bg-danger' : 'bg-teal'"
          >
            <div class="d-flex align-items-center gap-2">
              <i :class="statusTargetValue === 'Khóa' ? 'bi bi-lock-fill' : 'bi bi-unlock-fill'" class="fs-5"></i>
              <h5 class="modal-title fw-bold mb-0">
                {{ statusTargetValue === 'Khóa' ? 'Xác Nhận Khóa Tài Khoản' : 'Xác Nhận Mở Khóa Tài Khoản' }}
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
            <div class="text-center mb-3">
              <div
                class="avatar-sm rounded-circle d-flex align-items-center justify-content-center text-white fw-bold mx-auto mb-2 fs-5 shadow-sm"
                :class="statusTargetValue === 'Khóa' ? 'bg-danger' : 'bg-teal'"
                style="width: 56px; height: 56px;"
              >
                <i :class="statusTargetValue === 'Khóa' ? 'bi bi-person-fill-lock' : 'bi bi-person-check-fill'"></i>
              </div>
              <h5 class="fw-bold text-navy mb-1">{{ selectedAccount?.tenDangNhap }}</h5>
              <div class="text-muted small">
                {{ selectedAccount?.hoTen }} — <span class="fw-semibold">{{ selectedAccount?.vaiTro }}</span>
              </div>
            </div>

            <!-- Cảnh báo khi Khóa -->
            <div v-if="statusTargetValue === 'Khóa'" class="alert alert-danger rounded-3 small mb-0">
              <div class="fw-bold mb-1">
                <i class="bi bi-exclamation-triangle-fill me-1"></i> Cảnh báo an toàn hệ thống (BR08.12):
              </div>
              Khi khóa tài khoản, toàn bộ phiên đăng nhập (Access Tokens) của người dùng này sẽ lập tức bị thu hồi. Người dùng sẽ bị đăng xuất khỏi hệ thống và không thể tiếp tục thực hiện API.
            </div>

            <!-- Thông báo khi Mở khóa -->
            <div v-else class="alert alert-success rounded-3 small mb-0">
              <div class="fw-bold mb-1">
                <i class="bi bi-info-circle-fill me-1"></i> Kích hoạt trở lại:
              </div>
              Tài khoản sẽ được chuyển sang trạng thái <strong>Hoạt động</strong>. Người dùng có thể đăng nhập bình thường với mật khẩu hiện hành.
            </div>

            <!-- Chặn tự khóa chính mình -->
            <div v-if="selectedAccount?.id === currentUser.id && statusTargetValue === 'Khóa'" class="alert alert-warning rounded-3 small mt-3 mb-0">
              <i class="bi bi-shield-slash-fill me-1"></i>
              <strong>Quy tắc hệ thống:</strong> Bạn không thể tự khóa chính tài khoản của mình.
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
              class="btn rounded-3 fw-semibold text-white d-flex align-items-center gap-1 shadow-sm"
              :class="statusTargetValue === 'Khóa' ? 'btn-danger' : 'btn-teal'"
              :disabled="isSubmitting || (selectedAccount?.id === currentUser.id && statusTargetValue === 'Khóa')"
              @click="submitUpdateStatus"
            >
              <span v-if="isSubmitting" class="spinner-border spinner-border-sm me-1"></span>
              <i v-else :class="statusTargetValue === 'Khóa' ? 'bi bi-lock-fill' : 'bi bi-unlock-fill'" class="me-1"></i>
              {{ statusTargetValue === 'Khóa' ? 'Xác nhận khóa' : 'Xác nhận mở khóa' }}
            </button>
          </div>
        </div>
      </div>
    </div>

    <!-- ======================================================== -->
    <!-- MODAL 4: XEM CHI TIẾT TÀI KHOẢN                        -->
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
              <h5 class="modal-title fw-bold mb-0">Chi Tiết Tài Khoản #{{ selectedAccount?.id }}</h5>
            </div>
            <button
              type="button"
              class="btn-close btn-close-white"
              @click="closeDetailModal"
            ></button>
          </div>

          <div class="modal-body p-4">
            <div class="d-flex align-items-center gap-3 mb-4 pb-3 border-bottom">
              <div class="avatar-sm rounded-circle d-flex align-items-center justify-content-center text-white fw-bold fs-4 shadow-sm" :class="getAvatarColorClass(selectedAccount?.vaiTro)" style="width: 56px; height: 56px;">
                {{ (selectedAccount?.tenDangNhap || 'U').charAt(0).toUpperCase() }}
              </div>
              <div>
                <h5 class="fw-bold text-navy mb-1">{{ selectedAccount?.hoTen || 'Chưa cập nhật họ tên' }}</h5>
                <div class="d-flex align-items-center gap-2">
                  <span class="badge rounded-pill px-2.5 py-1 fw-semibold" :class="getRoleBadgeClass(selectedAccount?.vaiTro)">
                    {{ selectedAccount?.vaiTro }}
                  </span>
                  <span
                    class="badge rounded-pill px-2.5 py-1 fw-semibold"
                    :class="selectedAccount?.trangThai === 'Hoạt động' ? 'bg-success-subtle text-teal' : 'bg-danger-subtle text-danger'"
                  >
                    {{ selectedAccount?.trangThai }}
                  </span>
                </div>
              </div>
            </div>

            <div class="row g-2 small">
              <div class="col-5 text-muted">Mã tài khoản:</div>
              <div class="col-7 fw-bold text-navy">#{{ selectedAccount?.id }}</div>

              <div class="col-5 text-muted">Tên đăng nhập:</div>
              <div class="col-7 fw-bold text-navy">{{ selectedAccount?.tenDangNhap }}</div>

              <div class="col-5 text-muted">Số điện thoại:</div>
              <div class="col-7 text-navy">{{ selectedAccount?.nhanVien?.soDienThoai || selectedAccount?.khachHang?.soDienThoai || 'Chưa cập nhật' }}</div>

              <div class="col-5 text-muted">Số CCCD / CMND:</div>
              <div class="col-7 text-navy">{{ selectedAccount?.nhanVien?.cccd || selectedAccount?.khachHang?.cccd || 'Chưa cập nhật' }}</div>

              <div v-if="selectedAccount?.khachHang?.email" class="col-5 text-muted">Email liên hệ:</div>
              <div v-if="selectedAccount?.khachHang?.email" class="col-7 text-navy">{{ selectedAccount?.khachHang.email }}</div>

              <div v-if="selectedAccount?.khachHang?.diaChi" class="col-5 text-muted">Địa chỉ:</div>
              <div v-if="selectedAccount?.khachHang?.diaChi" class="col-7 text-navy">{{ selectedAccount?.khachHang.diaChi }}</div>

              <div v-if="selectedAccount?.nhanVien?.ngaySinh" class="col-5 text-muted">Ngày sinh:</div>
              <div v-if="selectedAccount?.nhanVien?.ngaySinh" class="col-7 text-navy">{{ selectedAccount?.nhanVien.ngaySinh }}</div>

              <div class="col-5 text-muted">Ngày tạo:</div>
              <div class="col-7 text-navy">{{ formatDate(selectedAccount?.created_at) }}</div>

              <div class="col-5 text-muted">Cập nhật lần cuối:</div>
              <div class="col-7 text-navy">{{ formatDate(selectedAccount?.updated_at) }}</div>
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
const accounts = ref([])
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
  vaiTro: '',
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
const selectedAccount = ref(null)
const statusTargetValue = ref('Khóa')
const showPassword = ref(false)

// Form Tạo tài khoản
const createForm = reactive({
  tenDangNhap: '',
  password: '',
  vaiTro: 'Khách hàng',
  hoTen: '',
  soDienThoai: '',
  cccd: '',
  email: '',
  diaChi: '',
  ngaySinh: '',
  trangThai: 'Hoạt động',
})
const createErrors = ref({})

// Form Chỉnh sửa
const editForm = reactive({
  password: '',
  vaiTro: '',
  hoTen: '',
  soDienThoai: '',
  cccd: '',
  email: '',
  diaChi: '',
  ngaySinh: '',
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

// 2. Thống kê nhanh (Summary Metrics)
const summaryMetrics = computed(() => {
  const total = pagination.total || accounts.value.length
  let active = 0
  let locked = 0
  let staff = 0
  let customer = 0

  accounts.value.forEach((acc) => {
    if (acc.trangThai === 'Hoạt động') active++
    if (acc.trangThai === 'Khóa') locked++
    if (['Quản lý', 'Lễ tân', 'Buồng phòng'].includes(acc.vaiTro)) staff++
    if (acc.vaiTro === 'Khách hàng') customer++
  })

  return { total, active, locked, staff, customer }
})

// 3. API: Lấy danh sách tài khoản
const fetchAccounts = async (page = 1) => {
  isLoading.value = true
  try {
    const token = localStorage.getItem('access_token')
    const params = {
      page,
      per_page: pagination.perPage,
    }
    if (filters.keyword.trim()) params.keyword = filters.keyword.trim()
    if (filters.vaiTro) params.vaiTro = filters.vaiTro
    if (filters.trangThai) params.trangThai = filters.trangThai

    const response = await axios.get('/api/v1/accounts', {
      params,
      headers: {
        Authorization: `Bearer ${token}`,
      },
    })

    if (response.data && response.data.success) {
      accounts.value = response.data.data || []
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
      showToast('Bạn không có quyền quản trị tài khoản (Yêu cầu vai trò Quản lý).', 'danger')
    } else {
      showToast(err.response?.data?.message || 'Không thể tải danh sách tài khoản.', 'danger')
    }
  } finally {
    isLoading.value = false
  }
}

// Tìm kiếm & Thay đổi trang
const handleSearch = () => {
  pagination.currentPage = 1
  fetchAccounts(1)
}

const resetFilters = () => {
  filters.keyword = ''
  filters.vaiTro = ''
  filters.trangThai = ''
  handleSearch()
}

const changePage = (newPage) => {
  if (newPage >= 1 && newPage <= pagination.lastPage) {
    fetchAccounts(newPage)
  }
}

// 4. Modal Tạo tài khoản
const openCreateModal = () => {
  Object.assign(createForm, {
    tenDangNhap: '',
    password: '',
    vaiTro: 'Khách hàng',
    hoTen: '',
    soDienThoai: '',
    cccd: '',
    email: '',
    diaChi: '',
    ngaySinh: '',
    trangThai: 'Hoạt động',
  })
  createErrors.value = {}
  showCreateModal.value = true
}

const closeCreateModal = () => {
  showCreateModal.value = false
  createErrors.value = {}
}

const quickFillCreateForm = (type) => {
  const randNum = Math.floor(1000 + Math.random() * 9000)
  if (type === 'khach_hang') {
    createForm.tenDangNhap = `khach_${randNum}`
    createForm.password = 'Password123@'
    createForm.vaiTro = 'Khách hàng'
    createForm.hoTen = `Khách Hàng Mẫu ${randNum}`
    createForm.soDienThoai = `090${randNum}567`
    createForm.cccd = `0012026${randNum}`
    createForm.email = `khach_${randNum}@example.com`
    createForm.diaChi = '123 Đường Số 1, TP.HCM'
  } else {
    createForm.tenDangNhap = `letan_${randNum}`
    createForm.password = 'Password123@'
    createForm.vaiTro = 'Lễ tân'
    createForm.hoTen = `Nguyễn Lễ Tân ${randNum}`
    createForm.soDienThoai = `091${randNum}12`
    createForm.cccd = `001198${randNum}`
    createForm.ngaySinh = '1998-05-20'
  }
}

const submitCreateAccount = async () => {
  isSubmitting.value = true
  createErrors.value = {}

  try {
    const token = localStorage.getItem('access_token')
    const payload = { ...createForm }

    const response = await axios.post('/api/v1/accounts', payload, {
      headers: {
        Authorization: `Bearer ${token}`,
      },
    })

    if (response.data && response.data.success) {
      showToast('Tạo tài khoản người dùng thành công!', 'success')
      closeCreateModal()
      await fetchAccounts(1)
    }
  } catch (err) {
    if (err.response?.status === 422) {
      createErrors.value = err.response.data.errors || {}
      showToast('Dữ liệu không hợp lệ. Vui lòng kiểm tra lại các trường báo đỏ.', 'warning')
    } else {
      showToast(err.response?.data?.message || 'Tạo tài khoản thất bại.', 'danger')
    }
  } finally {
    isSubmitting.value = false
  }
}

// 5. Modal Chỉnh sửa tài khoản
const openEditModal = (account) => {
  selectedAccount.value = account
  editForm.password = ''
  editForm.vaiTro = account.vaiTro || 'Khách hàng'
  editForm.hoTen = account.hoTen || ''
  editForm.soDienThoai = account.nhanVien?.soDienThoai || account.khachHang?.soDienThoai || ''
  editForm.cccd = account.nhanVien?.cccd || account.khachHang?.cccd || ''
  editForm.email = account.khachHang?.email || ''
  editForm.diaChi = account.khachHang?.diaChi || ''
  editForm.ngaySinh = account.nhanVien?.ngaySinh || ''
  editErrors.value = {}
  showEditModal.value = true
}

const closeEditModal = () => {
  showEditModal.value = false
  editErrors.value = {}
}

const submitEditAccount = async () => {
  isSubmitting.value = true
  editErrors.value = {}

  try {
    const token = localStorage.getItem('access_token')
    const payload = {}
    if (editForm.password) payload.password = editForm.password
    if (editForm.vaiTro) payload.vaiTro = editForm.vaiTro
    if (editForm.hoTen) payload.hoTen = editForm.hoTen
    if (editForm.soDienThoai) payload.soDienThoai = editForm.soDienThoai
    if (editForm.cccd) payload.cccd = editForm.cccd
    if (selectedAccount.value?.khachHang) {
      if (editForm.email) payload.email = editForm.email
      if (editForm.diaChi) payload.diaChi = editForm.diaChi
    }
    if (selectedAccount.value?.nhanVien) {
      if (editForm.ngaySinh) payload.ngaySinh = editForm.ngaySinh
    }

    const response = await axios.put(`/api/v1/accounts/${selectedAccount.value.id}`, payload, {
      headers: {
        Authorization: `Bearer ${token}`,
      },
    })

    if (response.data && response.data.success) {
      showToast('Cập nhật tài khoản thành công!', 'success')
      closeEditModal()
      await fetchAccounts(pagination.currentPage)
    }
  } catch (err) {
    if (err.response?.status === 422) {
      editErrors.value = err.response.data.errors || {}
      showToast('Dữ liệu không hợp lệ. Vui lòng kiểm tra lại.', 'warning')
    } else {
      showToast(err.response?.data?.message || 'Cập nhật thất bại.', 'danger')
    }
  } finally {
    isSubmitting.value = false
  }
}

// 6. Modal Khóa / Mở khóa
const openStatusModal = (account) => {
  selectedAccount.value = account
  statusTargetValue.value = account.trangThai === 'Hoạt động' ? 'Khóa' : 'Hoạt động'
  showStatusModal.value = true
}

const closeStatusModal = () => {
  showStatusModal.value = false
}

const submitUpdateStatus = async () => {
  isSubmitting.value = true

  try {
    const token = localStorage.getItem('access_token')
    const response = await axios.put(
      `/api/v1/accounts/${selectedAccount.value.id}/status`,
      {
        trangThai: statusTargetValue.value,
      },
      {
        headers: {
          Authorization: `Bearer ${token}`,
        },
      }
    )

    if (response.data && response.data.success) {
      const msg = statusTargetValue.value === 'Khóa'
        ? `Đã khóa tài khoản ${selectedAccount.value.tenDangNhap}. Toàn bộ phiên đăng nhập đã bị thu hồi!`
        : `Đã mở khóa tài khoản ${selectedAccount.value.tenDangNhap} thành công!`
      showToast(msg, 'success')
      closeStatusModal()
      await fetchAccounts(pagination.currentPage)
    }
  } catch (err) {
    if (err.response?.status === 409) {
      showToast('Bạn không thể tự khóa chính tài khoản của mình.', 'danger')
    } else {
      showToast(err.response?.data?.message || 'Thao tác trạng thái thất bại.', 'danger')
    }
  } finally {
    isSubmitting.value = false
  }
}

// 7. Modal Chi tiết
const openDetailModal = (account) => {
  selectedAccount.value = account
  showDetailModal.value = true
}

const closeDetailModal = () => {
  showDetailModal.value = false
}

// 8. Chuyển đổi tài khoản kiểm thử nhanh (Quick-Test)
const quickSwitchUser = async (username, password, expectedRole) => {
  isLoading.value = true
  try {
    const response = await axios.post('/api/v1/auth/login', {
      tenDangNhap: username,
      password: password,
    })

    if (response.data && response.data.success) {
      const data = response.data.data
      localStorage.setItem('access_token', data.access_token)
      localStorage.setItem('user', JSON.stringify(data.user))
      localStorage.setItem('vaiTro', data.user.vaiTro || expectedRole)

      currentUser.value = data.user
      showToast(`Đã chuyển sang tài khoản ${data.user.hoTen || username} (${data.user.vaiTro || expectedRole})`, 'success')

      // Nếu chuyển sang vai trò không phải Quản lý, trang này sẽ báo 403 khi gọi API
      await fetchAccounts(1)
    }
  } catch (err) {
    showToast(err.response?.data?.message || 'Không thể chuyển đổi tài khoản.', 'danger')
  } finally {
    isLoading.value = false
  }
}

// Helpers giao diện
const getAvatarColorClass = (vaiTro) => {
  switch (vaiTro) {
    case 'Quản lý':
      return 'bg-navy'
    case 'Lễ tân':
      return 'bg-teal'
    case 'Buồng phòng':
      return 'bg-warning text-dark'
    default:
      return 'bg-primary'
  }
}

const getRoleBadgeClass = (vaiTro) => {
  switch (vaiTro) {
    case 'Quản lý':
      return 'bg-navy text-white'
    case 'Lễ tân':
      return 'bg-teal text-white'
    case 'Buồng phòng':
      return 'bg-warning-subtle text-warning-emphasis border border-warning-subtle'
    default:
      return 'bg-info-subtle text-info-emphasis border border-info-subtle'
  }
}

const getRoleIconClass = (vaiTro) => {
  switch (vaiTro) {
    case 'Quản lý':
      return 'bi bi-shield-check'
    case 'Lễ tân':
      return 'bi bi-person-badge-fill'
    case 'Buồng phòng':
      return 'bi bi-house-door-fill'
    default:
      return 'bi bi-person-fill'
  }
}

const formatDate = (dateStr) => {
  if (!dateStr) return '-'
  try {
    const d = new Date(dateStr)
    return d.toLocaleDateString('vi-VN', {
      year: 'numeric',
      month: '2-digit',
      day: '2-digit',
      hour: '2-digit',
      minute: '2-digit',
    })
  } catch {
    return dateStr
  }
}

// Lifecycle
onMounted(() => {
  try {
    currentUser.value = JSON.parse(localStorage.getItem('user') || '{}')
  } catch {
    currentUser.value = {}
  }
  fetchAccounts(1)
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

/* Icons & Elements */
.header-icon-box {
  width: 54px;
  height: 54px;
}

.stat-icon-wrapper {
  width: 44px;
  height: 44px;
  display: flex;
  align-items: center;
  justify-content: center;
  font-size: 1.25rem;
}

.avatar-sm {
  width: 36px;
  height: 36px;
  font-size: 0.85rem;
}

.spin-icon {
  animation: spin 1s linear infinite;
}

@keyframes spin {
  100% {
    transform: rotate(360deg);
  }
}

.transition-all {
  transition: all 0.2s ease-in-out;
}
</style>

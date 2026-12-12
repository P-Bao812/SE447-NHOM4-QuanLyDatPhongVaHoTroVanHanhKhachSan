<template>
  <div class="service-request-management-page py-4">
    <div class="container-xl">
      <!-- 1. Breadcrumb -->
      <nav aria-label="breadcrumb" class="mb-3">
        <ol class="breadcrumb small">
          <li class="breadcrumb-item">
            <router-link to="/" class="text-decoration-none text-teal">Trang chủ</router-link>
          </li>
          <li class="breadcrumb-item">
            <router-link to="/receptionist/front-desk" class="text-decoration-none text-muted">Vận hành</router-link>
          </li>
          <li class="breadcrumb-item active" aria-current="page">
            Quản lý yêu cầu dịch vụ (UC22)
          </li>
        </ol>
      </nav>

      <!-- 2. Page Header -->
      <div class="row align-items-center mb-4 g-3">
        <div class="col-lg-8">
          <div class="d-flex align-items-center gap-3">
            <div class="header-icon-box bg-teal-subtle text-teal rounded-3 d-flex align-items-center justify-content-center">
              <i class="bi bi-bell-fill fs-3"></i>
            </div>
            <div>
              <h2 class="fw-bold text-navy mb-1">Điều Phối & Quản Lý Yêu Cầu Dịch Vụ</h2>
              <p class="text-muted mb-0 small">
                Tra cứu, lọc, xác nhận tiếp nhận, điều phối thực hiện và hoàn thành cộng hóa đơn lưu trú tự động (UC22 / BR04.8).
              </p>
            </div>
          </div>
        </div>

        <div class="col-lg-4 text-lg-end">
          <div class="d-inline-flex flex-column align-items-lg-end gap-1">
            <div class="d-flex align-items-center gap-2">
              <span
                class="badge rounded-pill px-3 py-2 fw-semibold"
                :class="isAuthorizedStaff ? 'bg-primary-subtle text-primary border border-primary-subtle' : 'bg-danger-subtle text-danger border border-danger-subtle'"
              >
                <i class="bi bi-shield-lock-fill me-1"></i>
                {{ currentUser.vaiTro || 'Chưa đăng nhập' }}
              </span>
              <span class="small fw-semibold text-navy">
                {{ currentUser.hoTen || currentUser.tenDangNhap || 'Nhân viên lễ tân' }}
              </span>
            </div>
            <span class="text-muted small" style="font-size: 0.75rem;">
              {{ isAuthorizedStaff ? 'Chế độ nhân viên: Lễ tân / Quản lý' : 'Tài khoản không đủ quyền (Chỉ xem)' }}
            </span>
          </div>
        </div>
      </div>

      <!-- 3. Quick-Test Toolbar (Kiểm thử nhanh phân quyền & kịch bản) -->
      <div class="card border-0 shadow-sm rounded-4 mb-4 bg-white">
        <div class="card-body p-3">
          <div class="d-flex flex-wrap align-items-center justify-content-between gap-2">
            <div class="d-flex align-items-center gap-2 flex-wrap">
              <span class="badge bg-navy text-white px-2 py-1">
                <i class="bi bi-lightning-charge-fill me-1 text-warning"></i> Quick-Test UC22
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
                title="Kiểm thử lỗi 403 Forbidden khi vai trò Buồng phòng thao tác"
              >
                <i class="bi bi-house-door me-1"></i> Buồng phòng (buongphong01)
              </button>
              <button
                type="button"
                class="btn btn-sm btn-outline-secondary rounded-3"
                :class="{ 'btn-secondary text-white': currentUser.tenDangNhap === 'khachhang01' }"
                :disabled="isLoading || isSubmitting"
                @click="quickSwitchUser('khachhang01', 'Password123@', 'Khách hàng')"
                title="Kiểm thử lỗi 403 Forbidden khi vai trò Khách hàng thao tác"
              >
                <i class="bi bi-person me-1"></i> Khách hàng (khachhang01)
              </button>
            </div>

            <div class="d-flex align-items-center gap-2 flex-wrap">
              <button
                type="button"
                class="btn btn-sm btn-navy text-white rounded-3 d-flex align-items-center gap-1 fw-semibold"
                @click="openWalkInModal"
                :disabled="isLoading || isSubmitting || !isAuthorizedStaff"
                title="Chọn phòng trực quan và tạo yêu cầu dịch vụ cho khách Walk-in / tại quầy"
              >
                <i class="bi bi-plus-circle-fill"></i>
                <span>Tạo yêu cầu (Walk-in / Tại quầy)</span>
              </button>
              <router-link to="/service-order" class="btn btn-sm btn-outline-teal rounded-3" target="_blank">
                <i class="bi bi-cart-plus me-1"></i> Mở trang Đặt DV (UC14)
              </router-link>
              <button
                type="button"
                class="btn btn-sm btn-teal text-white rounded-3 d-flex align-items-center gap-1"
                @click="fetchServiceRequests"
                :disabled="isLoading || isSubmitting"
                title="Làm mới dữ liệu từ máy chủ"
              >
                <i class="bi bi-arrow-clockwise" :class="{ 'spin-animation': isLoading }"></i>
                <span>Làm mới</span>
              </button>
            </div>
          </div>
        </div>
      </div>

      <!-- 4. Global Alerts / Toast Notification -->
      <div v-if="globalSuccessMessage" class="alert alert-success alert-dismissible fade show rounded-3 shadow-sm border-0 d-flex align-items-center mb-4" role="alert">
        <i class="bi bi-check-circle-fill fs-5 me-2 text-success"></i>
        <div class="flex-grow-1">{{ globalSuccessMessage }}</div>
        <button type="button" class="btn-close" aria-label="Close" @click="globalSuccessMessage = ''"></button>
      </div>

      <div v-if="globalErrorMessage" class="alert alert-danger alert-dismissible fade show rounded-3 shadow-sm border-0 d-flex align-items-center mb-4" role="alert">
        <i class="bi bi-exclamation-triangle-fill fs-5 me-2 text-danger"></i>
        <div class="flex-grow-1">{{ globalErrorMessage }}</div>
        <button type="button" class="btn-close" aria-label="Close" @click="globalErrorMessage = ''"></button>
      </div>

      <div v-if="conflictWarningMessage" class="alert alert-warning alert-dismissible fade show rounded-3 shadow-sm border-0 d-flex align-items-center mb-4" role="alert">
        <i class="bi bi-shield-exclamation fs-5 me-2 text-warning"></i>
        <div class="flex-grow-1">
          <strong>Thông báo xung đột (409 Conflict):</strong> {{ conflictWarningMessage }}
        </div>
        <button type="button" class="btn-close" aria-label="Close" @click="conflictWarningMessage = ''"></button>
      </div>

      <!-- 5. Statistics Cards (5 thẻ trạng thái canonical UC22) -->
      <div class="row g-3 mb-4">
        <!-- Tổng yêu cầu -->
        <div class="col-6 col-md-4 col-xl-2">
          <div
            class="card stat-card border-0 shadow-sm rounded-4 h-100 cursor-pointer transition-all"
            :class="{ 'stat-active': filters.trangThai === '' }"
            @click="setQuickStatusFilter('')"
          >
            <div class="card-body p-3">
              <div class="d-flex justify-content-between align-items-center mb-2">
                <span class="small text-muted fw-semibold">Tất cả yêu cầu</span>
                <span class="stat-icon-badge bg-light text-navy rounded-circle">
                  <i class="bi bi-collection-fill"></i>
                </span>
              </div>
              <h3 class="fw-bold text-navy mb-0">{{ stats.total }}</h3>
              <small class="text-muted" style="font-size: 0.72rem;">Toàn bộ lượt yêu cầu</small>
            </div>
          </div>
        </div>

        <!-- Chờ xử lý -->
        <div class="col-6 col-md-4 col-xl-2">
          <div
            class="card stat-card border-0 shadow-sm rounded-4 h-100 cursor-pointer transition-all"
            :class="{ 'stat-active border-warning': filters.trangThai === 'Chờ xử lý' }"
            @click="setQuickStatusFilter('Chờ xử lý')"
          >
            <div class="card-body p-3">
              <div class="d-flex justify-content-between align-items-center mb-2">
                <span class="small text-muted fw-semibold">Chờ xử lý</span>
                <span class="stat-icon-badge bg-warning-subtle text-warning-emphasis rounded-circle">
                  <i class="bi bi-clock-history"></i>
                </span>
              </div>
              <h3 class="fw-bold text-warning-emphasis mb-0">{{ stats.choXuLy }}</h3>
              <small class="text-muted" style="font-size: 0.72rem;">Cần xác nhận ngay</small>
            </div>
          </div>
        </div>

        <!-- Đã xác nhận -->
        <div class="col-6 col-md-4 col-xl-2">
          <div
            class="card stat-card border-0 shadow-sm rounded-4 h-100 cursor-pointer transition-all"
            :class="{ 'stat-active border-info': filters.trangThai === 'Đã xác nhận' }"
            @click="setQuickStatusFilter('Đã xác nhận')"
          >
            <div class="card-body p-3">
              <div class="d-flex justify-content-between align-items-center mb-2">
                <span class="small text-muted fw-semibold">Đã xác nhận</span>
                <span class="stat-icon-badge bg-info-subtle text-info-emphasis rounded-circle">
                  <i class="bi bi-check2-circle"></i>
                </span>
              </div>
              <h3 class="fw-bold text-info-emphasis mb-0">{{ stats.daXacNhan }}</h3>
              <small class="text-muted" style="font-size: 0.72rem;">Sẵn sàng điều phối</small>
            </div>
          </div>
        </div>

        <!-- Đang xử lý -->
        <div class="col-6 col-md-4 col-xl-2">
          <div
            class="card stat-card border-0 shadow-sm rounded-4 h-100 cursor-pointer transition-all"
            :class="{ 'stat-active border-primary': filters.trangThai === 'Đang xử lý' }"
            @click="setQuickStatusFilter('Đang xử lý')"
          >
            <div class="card-body p-3">
              <div class="d-flex justify-content-between align-items-center mb-2">
                <span class="small text-muted fw-semibold">Đang xử lý</span>
                <span class="stat-icon-badge bg-primary-subtle text-primary rounded-circle">
                  <i class="bi bi-gear-wide-connected"></i>
                </span>
              </div>
              <h3 class="fw-bold text-primary mb-0">{{ stats.dangXuLy }}</h3>
              <small class="text-muted" style="font-size: 0.72rem;">Đang phục vụ phòng</small>
            </div>
          </div>
        </div>

        <!-- Đã hoàn thành -->
        <div class="col-6 col-md-4 col-xl-2">
          <div
            class="card stat-card border-0 shadow-sm rounded-4 h-100 cursor-pointer transition-all"
            :class="{ 'stat-active border-teal': filters.trangThai === 'Đã hoàn thành' }"
            @click="setQuickStatusFilter('Đã hoàn thành')"
          >
            <div class="card-body p-3">
              <div class="d-flex justify-content-between align-items-center mb-2">
                <span class="small text-muted fw-semibold">Đã hoàn thành</span>
                <span class="stat-icon-badge bg-teal-subtle text-teal rounded-circle">
                  <i class="bi bi-check-all"></i>
                </span>
              </div>
              <h3 class="fw-bold text-teal mb-0">{{ stats.daHoanThanh }}</h3>
              <small class="text-muted" style="font-size: 0.72rem;">Đã cộng hóa đơn</small>
            </div>
          </div>
        </div>

        <!-- Từ chối / Đã hủy -->
        <div class="col-6 col-md-4 col-xl-2">
          <div
            class="card stat-card border-0 shadow-sm rounded-4 h-100 cursor-pointer transition-all"
            :class="{ 'stat-active border-secondary': filters.trangThai === 'TuChoiHuy' }"
            @click="setQuickStatusFilter('TuChoiHuy')"
          >
            <div class="card-body p-3">
              <div class="d-flex justify-content-between align-items-center mb-2">
                <span class="small text-muted fw-semibold">Từ chối / Hủy</span>
                <span class="stat-icon-badge bg-secondary-subtle text-secondary rounded-circle">
                  <i class="bi bi-x-circle-fill"></i>
                </span>
              </div>
              <h3 class="fw-bold text-secondary mb-0">{{ stats.tuChoiHuy }}</h3>
              <small class="text-muted" style="font-size: 0.72rem;">Không tính phí</small>
            </div>
          </div>
        </div>
      </div>

      <!-- 6. Filter & Search Panel -->
      <div class="card border-0 shadow-sm rounded-4 mb-4 bg-white">
        <div class="card-body p-3 p-md-4">
          <div class="row g-3 align-items-end">
            <!-- Tìm kiếm từ khóa -->
            <div class="col-12 col-md-4">
              <label class="form-label small fw-semibold text-navy mb-1">
                <i class="bi bi-search me-1 text-teal"></i> Từ khóa tìm kiếm
              </label>
              <div class="input-group">
                <input
                  v-model.trim="filters.tuKhoa"
                  type="text"
                  class="form-control rounded-start-3"
                  placeholder="Tên dịch vụ, số phòng, tên khách..."
                  @keyup.enter="handleSearch"
                />
                <button class="btn btn-teal text-white rounded-end-3 px-3" type="button" @click="handleSearch">
                  Tìm
                </button>
              </div>
            </div>

            <!-- Lọc trạng thái -->
            <div class="col-6 col-md-2">
              <label class="form-label small fw-semibold text-navy mb-1">
                <i class="bi bi-funnel me-1 text-teal"></i> Trạng thái
              </label>
              <select v-model="filters.trangThai" class="form-select rounded-3" @change="handleSearch">
                <option value="">Tất cả trạng thái</option>
                <option value="Chờ xử lý">Chờ xử lý</option>
                <option value="Đã xác nhận">Đã xác nhận</option>
                <option value="Đang xử lý">Đang xử lý</option>
                <option value="Đã hoàn thành">Đã hoàn thành</option>
                <option value="Từ chối">Từ chối</option>
                <option value="Đã hủy">Đã hủy</option>
              </select>
            </div>

            <!-- Lọc dịch vụ -->
            <div class="col-6 col-md-2">
              <label class="form-label small fw-semibold text-navy mb-1">
                <i class="bi bi-tag me-1 text-teal"></i> Dịch vụ
              </label>
              <select v-model="filters.maDichVu" class="form-select rounded-3" @change="handleSearch">
                <option value="">Tất cả dịch vụ</option>
                <option v-for="s in serviceCatalog" :key="s.id" :value="s.id">
                  {{ s.tenDichVu }}
                </option>
              </select>
            </div>

            <!-- Từ ngày -->
            <div class="col-6 col-md-2">
              <label class="form-label small fw-semibold text-navy mb-1">
                <i class="bi bi-calendar-event me-1 text-teal"></i> Từ ngày
              </label>
              <input
                v-model="filters.tuNgay"
                type="date"
                class="form-control rounded-3"
                @change="handleSearch"
              />
            </div>

            <!-- Đến ngày -->
            <div class="col-6 col-md-2">
              <label class="form-label small fw-semibold text-navy mb-1">
                <i class="bi bi-calendar-check me-1 text-teal"></i> Đến ngày
              </label>
              <input
                v-model="filters.denNgay"
                type="date"
                class="form-control rounded-3"
                @change="handleSearch"
              />
            </div>
          </div>

          <!-- Active Filter Tags & Reset -->
          <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mt-3 pt-3 border-top">
            <div class="d-flex align-items-center gap-2 flex-wrap">
              <span class="small text-muted">Bộ lọc hiện hành:</span>
              <span v-if="filters.trangThai" class="badge bg-light text-navy border rounded-pill px-2.5 py-1">
                Trạng thái: {{ filters.trangThai }}
                <i class="bi bi-x ms-1 cursor-pointer" @click="filters.trangThai = ''; handleSearch()"></i>
              </span>
              <span v-if="filters.tuKhoa" class="badge bg-light text-navy border rounded-pill px-2.5 py-1">
                Từ khóa: "{{ filters.tuKhoa }}"
                <i class="bi bi-x ms-1 cursor-pointer" @click="filters.tuKhoa = ''; handleSearch()"></i>
              </span>
              <span v-if="filters.maDichVu" class="badge bg-light text-navy border rounded-pill px-2.5 py-1">
                Dịch vụ: {{ getServiceNameById(filters.maDichVu) }}
                <i class="bi bi-x ms-1 cursor-pointer" @click="filters.maDichVu = ''; handleSearch()"></i>
              </span>
              <span v-if="filters.tuNgay || filters.denNgay" class="badge bg-light text-navy border rounded-pill px-2.5 py-1">
                Khoảng ngày: {{ filters.tuNgay || '...' }} đến {{ filters.denNgay || '...' }}
                <i class="bi bi-x ms-1 cursor-pointer" @click="filters.tuNgay = ''; filters.denNgay = ''; handleSearch()"></i>
              </span>
              <span v-if="!filters.trangThai && !filters.tuKhoa && !filters.maDichVu && !filters.tuNgay && !filters.denNgay" class="small text-muted fst-italic">
                Đang hiển thị toàn bộ
              </span>
            </div>

            <div class="d-flex align-items-center gap-2">
              <button
                type="button"
                class="btn btn-sm btn-link text-muted text-decoration-none p-0"
                @click="resetFilters"
              >
                <i class="bi bi-arrow-counterclockwise me-1"></i> Xóa tất cả bộ lọc
              </button>
            </div>
          </div>
        </div>
      </div>

      <!-- 7. Data Table Section -->
      <div class="card border-0 shadow-sm rounded-4 bg-white overflow-hidden mb-4">
        <!-- Table Header Toolbar -->
        <div class="p-3 border-bottom d-flex flex-wrap justify-content-between align-items-center gap-2">
          <div class="d-flex align-items-center gap-2">
            <h6 class="fw-bold text-navy mb-0">
              <i class="bi bi-list-task text-teal me-1"></i> Danh Sách Yêu Cầu Dịch Vụ
            </h6>
            <span class="badge bg-light text-navy border">
              {{ pagination.total }} yêu cầu
            </span>
          </div>

          <div class="d-flex align-items-center gap-2">
            <label class="small text-muted mb-0">Hiển thị:</label>
            <select v-model.number="pagination.perPage" class="form-select form-select-sm" style="width: auto;" @change="handlePerPageChange">
              <option :value="10">10 / trang</option>
              <option :value="20">20 / trang</option>
              <option :value="50">50 / trang</option>
            </select>
          </div>
        </div>

        <!-- Loading State -->
        <div v-if="isLoading" class="text-center py-5">
          <div class="spinner-border text-teal mb-3" role="status"></div>
          <h5 class="text-navy fw-bold mb-1">Đang tải dữ liệu yêu cầu dịch vụ...</h5>
          <p class="text-muted small">Vui lòng đợi giây lát trong khi hệ thống đồng bộ.</p>
        </div>

        <!-- Empty State -->
        <div v-else-if="serviceRequests.length === 0" class="text-center py-5 px-3">
          <div class="icon-circle bg-light text-muted mx-auto mb-3">
            <i class="bi bi-inbox fs-2"></i>
          </div>
          <h5 class="fw-bold text-navy mb-2">Không tìm thấy yêu cầu dịch vụ nào</h5>
          <p class="text-muted small max-w-500 mx-auto mb-3">
            {{ hasActiveFilters ? 'Không có yêu cầu dịch vụ nào phù hợp với điều kiện tìm kiếm và bộ lọc hiện tại.' : 'Hiện tại chưa có yêu cầu dịch vụ nào được khởi tạo trong hệ thống.' }}
          </p>
          <button v-if="hasActiveFilters" type="button" class="btn btn-sm btn-outline-teal rounded-3" @click="resetFilters">
            <i class="bi bi-arrow-counterclockwise me-1"></i> Xóa bộ lọc và tải lại
          </button>
        </div>

        <!-- Table View -->
        <div v-else class="table-responsive">
          <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
              <tr class="small text-navy text-uppercase">
                <th scope="col" class="py-3 ps-3">Mã YC</th>
                <th scope="col" class="py-3">Thời Gian Gửi</th>
                <th scope="col" class="py-3">Phòng & Khách Hàng</th>
                <th scope="col" class="py-3">Dịch Vụ</th>
                <th scope="col" class="py-3 text-center">SL</th>
                <th scope="col" class="py-3 text-end">Đơn Giá Snapshot</th>
                <th scope="col" class="py-3 text-end">Thành Tiền</th>
                <th scope="col" class="py-3">Ghi Chú Khách</th>
                <th scope="col" class="py-3 text-center">Trạng Thái</th>
                <th scope="col" class="py-3 pe-3 text-center" style="min-width: 220px;">Thao Tác</th>
              </tr>
            </thead>
            <tbody>
              <tr v-for="item in serviceRequests" :key="item.id" :class="{ 'table-active': activeUpdatingId === item.id }">
                <!-- Mã YC -->
                <td class="ps-3 fw-bold text-navy font-monospace">
                  #{{ item.id }}
                </td>

                <!-- Thời gian gửi -->
                <td class="small text-muted">
                  <div>{{ formatDateTime(item.ngayYeuCau || item.created_at) }}</div>
                  <small class="text-muted" style="font-size: 0.7rem;">Mã lưu trú: #{{ item.maLuuTru }}</small>
                </td>

                <!-- Phòng & Khách hàng -->
                <td>
                  <div class="d-flex align-items-center gap-1.5">
                    <span class="badge bg-light text-navy border fw-semibold">
                      <i class="bi bi-door-closed me-1 text-teal"></i>
                      {{ getRoomDisplay(item) }}
                    </span>
                  </div>
                  <div class="small text-navy fw-semibold mt-1">
                    <i class="bi bi-person me-1 text-muted"></i>
                    {{ getCustomerName(item) }}
                  </div>
                  <div v-if="getCustomerPhone(item)" class="small text-muted font-monospace" style="font-size: 0.72rem;">
                    {{ getCustomerPhone(item) }}
                  </div>
                </td>

                <!-- Dịch vụ -->
                <td>
                  <div class="fw-semibold text-navy">
                    {{ item.dichVu?.tenDichVu || `Dịch vụ #${item.maDichVu}` }}
                  </div>
                  <span v-if="item.dichVu?.moTa" class="small text-muted text-truncate d-inline-block" style="max-width: 170px;">
                    {{ item.dichVu.moTa }}
                  </span>
                </td>

                <!-- Số lượng -->
                <td class="text-center fw-bold text-navy">
                  {{ item.soLuong }}
                </td>

                <!-- Đơn giá snapshot -->
                <td class="text-end small font-monospace text-muted">
                  {{ formatCurrency(item.donGiaApDung) }}
                </td>

                <!-- Thành tiền -->
                <td class="text-end fw-bold text-teal font-monospace">
                  {{ formatCurrency(calculateAmount(item)) }}
                </td>

                <!-- Ghi chú khách -->
                <td>
                  <span v-if="item.ghiChu" class="small text-muted" :title="item.ghiChu">
                    {{ item.ghiChu }}
                  </span>
                  <span v-else class="small text-muted fst-italic">Không có</span>
                </td>

                <!-- Trạng thái -->
                <td class="text-center">
                  <span class="badge rounded-pill px-3 py-2 fw-semibold" :class="getStatusBadgeClass(item.trangThai)">
                    <i :class="getStatusIcon(item.trangThai)" class="me-1"></i>
                    {{ item.trangThai }}
                  </span>
                  <div v-if="item.trangThai === 'Đã hoàn thành'" class="small text-success mt-1" style="font-size: 0.7rem;">
                    <i class="bi bi-receipt-cutoff me-1"></i> Đã tính vào HĐ
                  </div>
                </td>

                <!-- Thao tác hành động theo State Machine -->
                <td class="pe-3 text-center">
                  <div class="d-inline-flex align-items-center gap-1 flex-wrap justify-content-center">
                    <!-- Nút xem chi tiết -->
                    <button
                      type="button"
                      class="btn btn-sm btn-outline-navy rounded-3 px-2 py-1"
                      @click="openDetailModal(item)"
                      title="Xem toàn bộ thông tin chi tiết"
                    >
                      <i class="bi bi-eye"></i>
                    </button>

                    <!-- Luồng 1: Nếu 'Chờ xử lý' -> Nút 'Xác nhận' -->
                    <button
                      v-if="item.trangThai === 'Chờ xử lý'"
                      type="button"
                      class="btn btn-sm btn-teal text-white rounded-3 px-2 py-1"
                      :disabled="activeUpdatingId === item.id || !isAuthorizedStaff"
                      @click="handleDirectStatusUpdate(item, 'Đã xác nhận')"
                      title="Tiếp nhận và xác nhận yêu cầu"
                    >
                      <i class="bi bi-check-circle me-1"></i> Xác nhận
                    </button>

                    <!-- Luồng 2: Nếu 'Đã xác nhận' -> Nút 'Bắt đầu xử lý' -->
                    <button
                      v-if="item.trangThai === 'Đã xác nhận'"
                      type="button"
                      class="btn btn-sm btn-info text-white rounded-3 px-2 py-1"
                      :disabled="activeUpdatingId === item.id || !isAuthorizedStaff"
                      @click="handleDirectStatusUpdate(item, 'Đang xử lý')"
                      title="Chuyển sang trạng thái nhân viên đang thực hiện"
                    >
                      <i class="bi bi-play-circle me-1"></i> Bắt đầu xử lý
                    </button>

                    <!-- Luồng 3: Nếu 'Đang xử lý' -> Nút 'Hoàn thành' -->
                    <button
                      v-if="item.trangThai === 'Đang xử lý'"
                      type="button"
                      class="btn btn-sm btn-success text-white rounded-3 px-2 py-1"
                      :disabled="activeUpdatingId === item.id || !isAuthorizedStaff"
                      @click="openCompleteModal(item)"
                      title="Hoàn thành dịch vụ và cộng vào hóa đơn lưu trú (BR04.8)"
                    >
                      <i class="bi bi-check-all me-1"></i> Hoàn thành
                    </button>

                    <!-- Luồng 4: Nút Từ chối (Cho phép khi Chờ xử lý / Đã xác nhận / Đang xử lý) -->
                    <button
                      v-if="canCancelOrReject(item.trangThai)"
                      type="button"
                      class="btn btn-sm btn-outline-danger rounded-3 px-2 py-1"
                      :disabled="activeUpdatingId === item.id || !isAuthorizedStaff"
                      @click="openRejectOrCancelModal(item, 'Từ chối')"
                      title="Từ chối yêu cầu phục vụ"
                    >
                      <i class="bi bi-slash-circle"></i>
                    </button>

                    <!-- Luồng 5: Nút Hủy (Cho phép khi Chờ xử lý / Đã xác nhận / Đang xử lý) -->
                    <button
                      v-if="canCancelOrReject(item.trangThai)"
                      type="button"
                      class="btn btn-sm btn-outline-secondary rounded-3 px-2 py-1"
                      :disabled="activeUpdatingId === item.id || !isAuthorizedStaff"
                      @click="openRejectOrCancelModal(item, 'Đã hủy')"
                      title="Hủy yêu cầu"
                    >
                      <i class="bi bi-x-circle"></i>
                    </button>

                    <!-- Trạng thái kết thúc: Terminal State -->
                    <span
                      v-if="item.trangThai === 'Đã hoàn thành' || item.trangThai === 'Từ chối' || item.trangThai === 'Đã hủy'"
                      class="badge bg-light text-muted border px-2 py-1"
                      style="font-size: 0.72rem;"
                    >
                      Kết thúc
                    </span>
                  </div>
                </td>
              </tr>
            </tbody>
          </table>
        </div>

        <!-- Table Footer / Pagination -->
        <div v-if="serviceRequests.length > 0" class="p-3 border-top d-flex flex-wrap justify-content-between align-items-center gap-2">
          <div class="small text-muted">
            Hiển thị <strong>{{ paginationFrom }}</strong> - <strong>{{ paginationTo }}</strong> trên tổng <strong>{{ pagination.total }}</strong> yêu cầu
          </div>

          <nav v-if="pagination.lastPage > 1" aria-label="Page navigation">
            <ul class="pagination pagination-sm mb-0">
              <li class="page-item" :class="{ disabled: pagination.currentPage <= 1 }">
                <button class="page-link" type="button" @click="goToPage(pagination.currentPage - 1)">
                  <i class="bi bi-chevron-left"></i>
                </button>
              </li>

              <li
                v-for="p in paginationPages"
                :key="p"
                class="page-item"
                :class="{ active: pagination.currentPage === p, disabled: p === '...' }"
              >
                <button v-if="p !== '...'" class="page-link" type="button" @click="goToPage(p)">
                  {{ p }}
                </button>
                <span v-else class="page-link">...</span>
              </li>

              <li class="page-item" :class="{ disabled: pagination.currentPage >= pagination.lastPage }">
                <button class="page-link" type="button" @click="goToPage(pagination.currentPage + 1)">
                  <i class="bi bi-chevron-right"></i>
                </button>
              </li>
            </ul>
          </nav>
        </div>
      </div>

      <!-- 8. Architecture & Business Rules Note Card -->
      <div class="card border-0 bg-light rounded-4 p-3 shadow-none">
        <div class="d-flex align-items-start gap-2 small text-muted">
          <i class="bi bi-shield-check text-teal fs-5 mt-1 flex-shrink-0"></i>
          <div>
            <strong>Quy chuẩn nghiệp vụ UC22 & Thiết kế CSDL CDIO4:</strong>
            Đơn giá được bảo toàn theo snapshot <code>donGiaApDung</code> (BR04.5) tại thời điểm khách tạo yêu cầu, không đọc lại đơn giá danh mục khi hoàn thành.
            Chỉ khi yêu cầu chuyển sang trạng thái <strong>Đã hoàn thành</strong>, hệ thống mới tạo nguyên tử một dòng <code>chi_tiet_hoa_don</code> và cộng dồn vào hóa đơn lưu trú tương ứng (BR04.8).
            Các trạng thái kết thúc (<em>Đã hoàn thành</em>, <em>Từ chối</em>, <em>Đã hủy</em>) không thể hoàn tác; mọi xung đột đồng thời sẽ trả mã <code>409 Conflict</code> để bảo toàn dữ liệu tài chính.
          </div>
        </div>
      </div>
    </div>

    <!-- ================= MODAL 1: CHI TIẾT YÊU CẦU DỊCH VỤ ================= -->
    <div
      v-if="detailModalVisible"
      class="modal fade show d-block"
      tabindex="-1"
      style="background: rgba(0, 0, 0, 0.65); z-index: 1050;"
      role="dialog"
      aria-modal="true"
    >
      <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content border-0 shadow-lg rounded-4 overflow-hidden">
          <!-- Modal Header -->
          <div class="modal-header bg-navy text-white py-3 px-4 border-0">
            <div class="d-flex align-items-center gap-2">
              <i class="bi bi-card-checklist text-teal fs-4"></i>
              <h5 class="modal-title fw-bold mb-0">Chi Tiết Yêu Cầu Dịch Vụ #{{ selectedItem?.id }}</h5>
            </div>
            <button
              type="button"
              class="btn-close btn-close-white"
              aria-label="Close"
              @click="closeDetailModal"
            ></button>
          </div>

          <!-- Modal Body -->
          <div class="modal-body p-4" v-if="selectedItem">
            <!-- Trạng thái nổi bật -->
            <div class="d-flex justify-content-between align-items-center p-3 rounded-4 bg-light border mb-4">
              <div>
                <span class="small text-muted d-block">Trạng thái xử lý hiện tại:</span>
                <span class="badge rounded-pill px-3 py-2 fw-semibold fs-6 mt-1" :class="getStatusBadgeClass(selectedItem.trangThai)">
                  <i :class="getStatusIcon(selectedItem.trangThai)" class="me-1"></i>
                  {{ selectedItem.trangThai }}
                </span>
              </div>
              <div class="text-end">
                <span class="small text-muted d-block">Tổng tiền tạm tính:</span>
                <span class="fs-4 fw-bold text-teal font-monospace">
                  {{ formatCurrency(calculateAmount(selectedItem)) }}
                </span>
              </div>
            </div>

            <!-- Khối 2 cột: Đợt lưu trú & Dịch vụ -->
            <div class="row g-3 mb-4">
              <!-- Cột 1: Thông tin phòng & Lưu trú -->
              <div class="col-md-6">
                <div class="p-3 border rounded-4 h-100 bg-white">
                  <h6 class="fw-bold text-navy border-bottom pb-2 mb-3">
                    <i class="bi bi-door-closed text-teal me-1"></i> Thông Tin Phòng & Lưu Trú
                  </h6>
                  <ul class="list-unstyled small mb-0 d-flex flex-column gap-2">
                    <li class="d-flex justify-content-between">
                      <span class="text-muted">Phòng:</span>
                      <strong class="text-navy">{{ getRoomDisplay(selectedItem) }}</strong>
                    </li>
                    <li class="d-flex justify-content-between">
                      <span class="text-muted">Loại phòng:</span>
                      <span>{{ selectedItem.luuTru?.chiTietDatPhong?.phong?.loaiPhong?.tenLoai || 'Tiêu chuẩn' }}</span>
                    </li>
                    <li class="d-flex justify-content-between">
                      <span class="text-muted">Khách hàng:</span>
                      <strong class="text-navy">{{ getCustomerName(selectedItem) }}</strong>
                    </li>
                    <li class="d-flex justify-content-between" v-if="getCustomerPhone(selectedItem)">
                      <span class="text-muted">Số điện thoại:</span>
                      <span class="font-monospace">{{ getCustomerPhone(selectedItem) }}</span>
                    </li>
                    <li class="d-flex justify-content-between">
                      <span class="text-muted">Mã đợt lưu trú:</span>
                      <span class="badge bg-light text-navy border">#{{ selectedItem.maLuuTru }}</span>
                    </li>
                    <li class="d-flex justify-content-between" v-if="selectedItem.luuTru?.thoiGianNhan">
                      <span class="text-muted">Thời gian nhận:</span>
                      <span>{{ formatDateTime(selectedItem.luuTru.thoiGianNhan) }}</span>
                    </li>
                    <li class="d-flex justify-content-between">
                      <span class="text-muted">Trạng thái lưu trú:</span>
                      <span class="badge bg-success-subtle text-success border border-success-subtle">
                        {{ selectedItem.luuTru?.trangThai || 'Đang ở' }}
                      </span>
                    </li>
                  </ul>
                </div>
              </div>

              <!-- Cột 2: Thông tin dịch vụ & Đơn giá -->
              <div class="col-md-6">
                <div class="p-3 border rounded-4 h-100 bg-white">
                  <h6 class="fw-bold text-navy border-bottom pb-2 mb-3">
                    <i class="bi bi-bell text-teal me-1"></i> Chi Tiết Dịch Vụ
                  </h6>
                  <ul class="list-unstyled small mb-0 d-flex flex-column gap-2">
                    <li class="d-flex justify-content-between">
                      <span class="text-muted">Tên dịch vụ:</span>
                      <strong class="text-navy">{{ selectedItem.dichVu?.tenDichVu || `Dịch vụ #${selectedItem.maDichVu}` }}</strong>
                    </li>
                    <li class="d-flex justify-content-between">
                      <span class="text-muted">Thời điểm gửi:</span>
                      <span>{{ formatDateTime(selectedItem.ngayYeuCau || selectedItem.created_at) }}</span>
                    </li>
                    <li class="d-flex justify-content-between">
                      <span class="text-muted">Số lượng đặt:</span>
                      <strong class="text-navy fs-6">{{ selectedItem.soLuong }}</strong>
                    </li>
                    <li class="d-flex justify-content-between">
                      <span class="text-muted">Đơn giá snapshot:</span>
                      <span class="font-monospace text-muted">{{ formatCurrency(selectedItem.donGiaApDung) }}</span>
                    </li>
                    <li class="d-flex justify-content-between">
                      <span class="text-muted">Thành tiền:</span>
                      <strong class="text-teal font-monospace fs-6">{{ formatCurrency(calculateAmount(selectedItem)) }}</strong>
                    </li>
                    <li class="d-flex justify-content-between">
                      <span class="text-muted">Ghi chú của khách:</span>
                      <span class="text-navy fst-italic">{{ selectedItem.ghiChu || 'Không có ghi chú' }}</span>
                    </li>
                    <li class="d-flex justify-content-between" v-if="selectedItem.luuTru?.hoaDon">
                      <span class="text-muted">Hóa đơn lưu trú:</span>
                      <span class="badge bg-primary-subtle text-primary border border-primary-subtle">
                        HĐ #{{ selectedItem.luuTru.hoaDon.id }} ({{ selectedItem.luuTru.hoaDon.trangThai }})
                      </span>
                    </li>
                  </ul>
                </div>
              </div>
            </div>

            <!-- Hành động chuyển trạng thái nhanh ngay trong Modal -->
            <div class="p-3 border rounded-4 bg-light">
              <span class="small fw-semibold text-navy d-block mb-2">Thao tác chuyển trạng thái cho yêu cầu này:</span>
              <div class="d-flex flex-wrap gap-2">
                <!-- Xác nhận -->
                <button
                  v-if="selectedItem.trangThai === 'Chờ xử lý'"
                  type="button"
                  class="btn btn-teal text-white rounded-3 btn-sm"
                  :disabled="isSubmitting || !isAuthorizedStaff"
                  @click="handleDirectStatusUpdate(selectedItem, 'Đã xác nhận', true)"
                >
                  <i class="bi bi-check-circle me-1"></i> Xác nhận yêu cầu
                </button>

                <!-- Bắt đầu xử lý -->
                <button
                  v-if="selectedItem.trangThai === 'Đã xác nhận'"
                  type="button"
                  class="btn btn-info text-white rounded-3 btn-sm"
                  :disabled="isSubmitting || !isAuthorizedStaff"
                  @click="handleDirectStatusUpdate(selectedItem, 'Đang xử lý', true)"
                >
                  <i class="bi bi-play-circle me-1"></i> Bắt đầu xử lý
                </button>

                <!-- Hoàn thành -->
                <button
                  v-if="selectedItem.trangThai === 'Đang xử lý'"
                  type="button"
                  class="btn btn-success text-white rounded-3 btn-sm"
                  :disabled="isSubmitting || !isAuthorizedStaff"
                  @click="closeDetailModal(); openCompleteModal(selectedItem)"
                >
                  <i class="bi bi-check-all me-1"></i> Hoàn thành & Cộng hóa đơn
                </button>

                <!-- Từ chối -->
                <button
                  v-if="canCancelOrReject(selectedItem.trangThai)"
                  type="button"
                  class="btn btn-outline-danger rounded-3 btn-sm"
                  :disabled="isSubmitting || !isAuthorizedStaff"
                  @click="closeDetailModal(); openRejectOrCancelModal(selectedItem, 'Từ chối')"
                >
                  <i class="bi bi-slash-circle me-1"></i> Từ chối
                </button>

                <!-- Hủy -->
                <button
                  v-if="canCancelOrReject(selectedItem.trangThai)"
                  type="button"
                  class="btn btn-outline-secondary rounded-3 btn-sm"
                  :disabled="isSubmitting || !isAuthorizedStaff"
                  @click="closeDetailModal(); openRejectOrCancelModal(selectedItem, 'Đã hủy')"
                >
                  <i class="bi bi-x-circle me-1"></i> Hủy yêu cầu
                </button>

                <span
                  v-if="selectedItem.trangThai === 'Đã hoàn thành' || selectedItem.trangThai === 'Từ chối' || selectedItem.trangThai === 'Đã hủy'"
                  class="text-muted small fst-italic"
                >
                  Yêu cầu đang ở trạng thái kết thúc ({{ selectedItem.trangThai }}). Không thể thay đổi trạng thái theo quy tắc State Machine.
                </span>
              </div>
            </div>
          </div>

          <!-- Modal Footer -->
          <div class="modal-footer bg-light py-2 px-4 border-0">
            <button type="button" class="btn btn-secondary rounded-3 btn-sm px-4" @click="closeDetailModal">
              Đóng
            </button>
          </div>
        </div>
      </div>
    </div>

    <!-- ================= MODAL 2: XÁC NHẬN HOÀN THÀNH & CỘNG HÓA ĐƠN ================= -->
    <div
      v-if="completeModalVisible"
      class="modal fade show d-block"
      tabindex="-1"
      style="background: rgba(0, 0, 0, 0.65); z-index: 1060;"
      role="dialog"
      aria-modal="true"
    >
      <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg rounded-4 overflow-hidden">
          <div class="modal-header bg-success text-white py-3 px-4 border-0">
            <div class="d-flex align-items-center gap-2">
              <i class="bi bi-check2-all fs-4"></i>
              <h5 class="modal-title fw-bold mb-0">Xác Nhận Hoàn Thành Dịch Vụ</h5>
            </div>
            <button
              type="button"
              class="btn-close btn-close-white"
              aria-label="Close"
              @click="closeCompleteModal"
              :disabled="isSubmitting"
            ></button>
          </div>

          <div class="modal-body p-4" v-if="targetActionItem">
            <div class="alert alert-warning border-0 rounded-3 small mb-3">
              <i class="bi bi-exclamation-triangle-fill me-1 text-warning"></i>
              <strong>Cảnh báo tài chính (BR04.8):</strong>
              Thao tác này sẽ chuyển trạng thái yêu cầu sang <strong>Đã hoàn thành</strong> và tự động tạo một dòng chi tiết hóa đơn (mã dịch vụ: {{ targetActionItem.maDichVu }}) vào hóa đơn lưu trú.
            </div>

            <div class="bg-light p-3 rounded-3 border mb-3 small">
              <div class="d-flex justify-content-between mb-1">
                <span class="text-muted">Mã yêu cầu:</span>
                <strong>#{{ targetActionItem.id }}</strong>
              </div>
              <div class="d-flex justify-content-between mb-1">
                <span class="text-muted">Phòng phục vụ:</span>
                <strong>{{ getRoomDisplay(targetActionItem) }}</strong>
              </div>
              <div class="d-flex justify-content-between mb-1">
                <span class="text-muted">Dịch vụ:</span>
                <strong>{{ targetActionItem.dichVu?.tenDichVu || `Dịch vụ #${targetActionItem.maDichVu}` }}</strong>
              </div>
              <div class="d-flex justify-content-between mb-1">
                <span class="text-muted">Số lượng & Đơn giá:</span>
                <span>{{ targetActionItem.soLuong }} x {{ formatCurrency(targetActionItem.donGiaApDung) }}</span>
              </div>
              <div class="d-flex justify-content-between pt-2 border-top">
                <span class="fw-bold text-navy">Số tiền sẽ cộng vào hóa đơn:</span>
                <span class="fw-bold text-success font-monospace fs-6">
                  +{{ formatCurrency(calculateAmount(targetActionItem)) }}
                </span>
              </div>
            </div>

            <p class="small text-muted mb-0">
              Bạn có chắc chắn nhân viên đã hoàn tất việc phục vụ khách hàng và muốn ghi nhận doanh thu vào hóa đơn phòng?
            </p>
          </div>

          <div class="modal-footer bg-light py-2 px-4 border-0">
            <button
              type="button"
              class="btn btn-secondary rounded-3 btn-sm"
              @click="closeCompleteModal"
              :disabled="isSubmitting"
            >
              Hủy bỏ
            </button>
            <button
              type="button"
              class="btn btn-success text-white rounded-3 btn-sm px-3 fw-semibold"
              :disabled="isSubmitting"
              @click="submitCompleteAction"
            >
              <span v-if="isSubmitting" class="spinner-border spinner-border-sm me-1" role="status"></span>
              <i v-else class="bi bi-check-lg me-1"></i>
              Xác nhận Hoàn thành
            </button>
          </div>
        </div>
      </div>
    </div>

    <!-- ================= MODAL 3: XÁC NHẬN TỪ CHỐI / HỦY YÊU CẦU ================= -->
    <div
      v-if="rejectOrCancelModalVisible"
      class="modal fade show d-block"
      tabindex="-1"
      style="background: rgba(0, 0, 0, 0.65); z-index: 1060;"
      role="dialog"
      aria-modal="true"
    >
      <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg rounded-4 overflow-hidden">
          <div
            class="modal-header py-3 px-4 border-0 text-white"
            :class="targetActionType === 'Từ chối' ? 'bg-danger' : 'bg-secondary'"
          >
            <div class="d-flex align-items-center gap-2">
              <i :class="targetActionType === 'Từ chối' ? 'bi bi-slash-circle fs-4' : 'bi bi-x-circle fs-4'"></i>
              <h5 class="modal-title fw-bold mb-0">
                {{ targetActionType === 'Từ chối' ? 'Từ Chối Yêu Cầu Dịch Vụ' : 'Hủy Yêu Cầu Dịch Vụ' }}
              </h5>
            </div>
            <button
              type="button"
              class="btn-close btn-close-white"
              aria-label="Close"
              @click="closeRejectOrCancelModal"
              :disabled="isSubmitting"
            ></button>
          </div>

          <div class="modal-body p-4" v-if="targetActionItem">
            <p class="small text-muted mb-3">
              Yêu cầu <strong>#{{ targetActionItem.id }}</strong> ({{ targetActionItem.dichVu?.tenDichVu }}) của phòng <strong>{{ getRoomDisplay(targetActionItem) }}</strong> sẽ chuyển sang trạng thái <strong>{{ targetActionType }}</strong>. Hệ thống <strong>không</strong> phát sinh chi phí vào hóa đơn lưu trú.
            </p>

            <div class="mb-3">
              <label class="form-label small fw-semibold text-navy mb-1">
                Lý do / Ghi chú xử lý:
              </label>
              <textarea
                v-model.trim="rejectOrCancelReason"
                class="form-control rounded-3"
                rows="3"
                maxlength="255"
                placeholder="Nhập lý do khách hủy hoặc khách sạn từ chối phục vụ (tối đa 255 ký tự)..."
                :disabled="isSubmitting"
              ></textarea>
              <div class="text-end small text-muted mt-1" style="font-size: 0.72rem;">
                {{ rejectOrCancelReason.length }}/255 ký tự
              </div>
            </div>
          </div>

          <div class="modal-footer bg-light py-2 px-4 border-0">
            <button
              type="button"
              class="btn btn-secondary rounded-3 btn-sm"
              @click="closeRejectOrCancelModal"
              :disabled="isSubmitting"
            >
              Quay lại
            </button>
            <button
              type="button"
              class="btn rounded-3 btn-sm px-3 text-white fw-semibold"
              :class="targetActionType === 'Từ chối' ? 'btn-danger' : 'btn-secondary'"
              :disabled="isSubmitting"
              @click="submitRejectOrCancelAction"
            >
              <span v-if="isSubmitting" class="spinner-border spinner-border-sm me-1" role="status"></span>
              <i v-else class="bi bi-check-lg me-1"></i>
              Xác nhận {{ targetActionType }}
            </button>
          </div>
        </div>
      </div>
    </div>

    <!-- ================= MODAL 4: TẠO YÊU CẦU DỊCH VỤ TRỰC QUAN (WALK-IN / TẠI QUẦY) ================= -->
    <div
      v-if="walkInModalVisible"
      class="modal fade show d-block"
      tabindex="-1"
      style="background: rgba(0, 0, 0, 0.65); z-index: 1060;"
      role="dialog"
      aria-modal="true"
    >
      <div class="modal-dialog modal-dialog-centered modal-xl modal-dialog-scrollable">
        <div class="modal-content border-0 shadow-lg rounded-4 overflow-hidden">
          <div class="modal-header bg-navy text-white py-3 px-4 border-0">
            <div class="d-flex align-items-center gap-2">
              <i class="bi bi-grid-3x3-gap-fill text-teal fs-4"></i>
              <div>
                <h5 class="modal-title fw-bold mb-0">Tạo Yêu Cầu Dịch Vụ Tại Quầy (Khách Walk-in / Đang Lưu Trú)</h5>
                <small class="text-white-50">Chọn phòng trực quan trên sơ đồ và ghi nhận nhanh dịch vụ cho khách không cần tài khoản đặt phòng</small>
              </div>
            </div>
            <button
              type="button"
              class="btn-close btn-close-white"
              aria-label="Close"
              @click="closeWalkInModal"
              :disabled="isSubmittingWalkIn"
            ></button>
          </div>

          <div class="modal-body p-4 bg-light">
            <div v-if="walkInErrorMessage" class="alert alert-danger rounded-3 border-0 shadow-sm small mb-3 d-flex align-items-center">
              <i class="bi bi-exclamation-triangle-fill me-2"></i>
              <span>{{ walkInErrorMessage }}</span>
            </div>

            <div class="row g-4">
              <!-- CỘT TRÁI: SƠ ĐỒ PHÒNG ĐANG Ở TRỰC QUAN -->
              <div class="col-lg-6">
                <div class="card border-0 shadow-sm rounded-4 h-100">
                  <div class="card-header bg-white border-bottom py-3 px-3">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                      <h6 class="fw-bold text-navy mb-0">
                        <i class="bi bi-door-open-fill text-teal me-1"></i>
                        1. Chọn Phòng Đang Lưu Trú ({{ filteredActiveStays.length }})
                      </h6>
                      <button
                        type="button"
                        class="btn btn-sm btn-outline-secondary rounded-3"
                        @click="fetchActiveStaysForWalkIn"
                        :disabled="isLoadingActiveStays"
                        title="Tải lại danh sách phòng đang ở"
                      >
                        <i class="bi bi-arrow-clockwise" :class="{ 'spin-animation': isLoadingActiveStays }"></i>
                      </button>
                    </div>

                    <!-- Tìm kiếm & Lọc tầng -->
                    <div class="row g-2">
                      <div class="col-7">
                        <input
                          v-model.trim="walkInRoomSearch"
                          type="text"
                          class="form-control form-control-sm rounded-3"
                          placeholder="Tìm số phòng, tên khách, SĐT..."
                        />
                      </div>
                      <div class="col-5">
                        <select v-model="walkInFloorFilter" class="form-select form-select-sm rounded-3">
                          <option value="">Tất cả các tầng</option>
                          <option v-for="floor in availableFloors" :key="floor" :value="floor">
                            Tầng {{ floor }}
                          </option>
                        </select>
                      </div>
                    </div>
                  </div>

                  <div class="card-body p-3" style="max-height: 430px; overflow-y: auto;">
                    <div v-if="isLoadingActiveStays" class="text-center py-5 text-muted">
                      <div class="spinner-border spinner-border-sm text-teal mb-2" role="status"></div>
                      <p class="small mb-0">Đang tải danh sách phòng đang lưu trú...</p>
                    </div>

                    <div v-else-if="filteredActiveStays.length === 0" class="text-center py-5 text-muted">
                      <i class="bi bi-building-slash fs-2 d-block mb-2 opacity-50"></i>
                      <p class="small mb-0">Không có phòng nào đang ở khớp bộ lọc.</p>
                    </div>

                    <div v-else class="row g-2">
                      <div
                        v-for="stay in filteredActiveStays"
                        :key="stay.id"
                        class="col-6 col-sm-4"
                      >
                        <div
                          class="card h-100 rounded-3 cursor-pointer transition-all room-grid-card"
                          :class="selectedWalkInStay?.id === stay.id ? 'border-2 border-teal bg-teal-subtle shadow-sm' : 'border bg-white'"
                          @click="selectedWalkInStay = stay"
                        >
                          <div class="card-body p-2">
                            <div class="d-flex justify-content-between align-items-start mb-1">
                              <span class="fw-bold text-navy small">
                                <i class="bi bi-door-closed-fill text-teal me-1"></i>
                                {{ stay.phong?.tenPhong || stay.phong?.soPhong || `Phòng #${stay.id}` }}
                              </span>
                              <span v-if="stay.phong?.tang" class="badge bg-light text-muted border" style="font-size: 0.65rem;">
                                T{{ stay.phong.tang }}
                              </span>
                            </div>
                            <div class="text-truncate small fw-semibold text-dark" style="font-size: 0.78rem;" :title="stay.khachHang?.hoTen">
                              {{ stay.khachHang?.hoTen || 'Khách Walk-in' }}
                            </div>
                            <div class="text-muted font-monospace" style="font-size: 0.7rem;">
                              {{ stay.khachHang?.soDienThoai || `Lưu trú #${stay.id}` }}
                            </div>
                            <div class="mt-1 d-flex justify-content-between align-items-center">
                              <span class="badge bg-success-subtle text-success" style="font-size: 0.65rem;">
                                {{ stay.trangThai }}
                              </span>
                              <i v-if="selectedWalkInStay?.id === stay.id" class="bi bi-check-circle-fill text-teal"></i>
                            </div>
                          </div>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
              </div>

              <!-- CỘT PHẢI: CHỌN DỊCH VỤ & GỬI YÊU CẦU -->
              <div class="col-lg-6">
                <div class="card border-0 shadow-sm rounded-4 h-100">
                  <div class="card-header bg-white border-bottom py-3 px-3">
                    <h6 class="fw-bold text-navy mb-2">
                      <i class="bi bi-bell-fill text-teal me-1"></i>
                      2. Chọn Dịch Vụ & Số Lượng
                    </h6>
                    <input
                      v-model.trim="walkInServiceSearch"
                      type="text"
                      class="form-control form-control-sm rounded-3"
                      placeholder="Tìm nhanh tên dịch vụ..."
                    />
                  </div>

                  <div class="card-body p-3 d-flex flex-column gap-3">
                    <!-- Thông tin phòng đang chọn -->
                    <div
                      class="p-2 px-3 rounded-3 border d-flex justify-content-between align-items-center"
                      :class="selectedWalkInStay ? 'bg-teal-subtle border-teal' : 'bg-light'"
                    >
                      <div v-if="selectedWalkInStay" class="small">
                        <span class="text-muted">Đang chọn: </span>
                        <strong class="text-navy">
                          {{ selectedWalkInStay.phong?.tenPhong || selectedWalkInStay.phong?.soPhong }}
                        </strong>
                        <span class="text-muted"> — {{ selectedWalkInStay.khachHang?.hoTen || 'Khách Walk-in' }}</span>
                        <span class="badge bg-white text-navy border ms-1">#{{ selectedWalkInStay.id }}</span>
                      </div>
                      <div v-else class="small text-muted fst-italic">
                        <i class="bi bi-arrow-left me-1"></i> Vui lòng chọn một phòng ở sơ đồ bên trái
                      </div>
                    </div>

                    <!-- Danh sách dịch vụ -->
                    <div style="max-height: 230px; overflow-y: auto;" class="border rounded-3 p-2 bg-white">
                      <div v-if="filteredActiveServices.length === 0" class="text-center py-4 text-muted small">
                        Không có dịch vụ khả dụng.
                      </div>
                      <div
                        v-for="sv in filteredActiveServices"
                        :key="sv.id"
                        class="d-flex justify-content-between align-items-center py-2 px-2 border-bottom last-no-border"
                      >
                        <div class="me-2">
                          <div class="fw-semibold text-navy small">{{ sv.tenDichVu }}</div>
                          <div class="text-teal font-monospace fw-semibold" style="font-size: 0.78rem;">
                            {{ formatCurrency(sv.donGia) }}
                          </div>
                        </div>

                        <div class="d-flex align-items-center gap-1">
                          <button
                            type="button"
                            class="btn btn-sm btn-outline-secondary rounded-3 px-2 py-0"
                            :disabled="(walkInQuantities[sv.id] || 0) <= 0 || isSubmittingWalkIn"
                            @click="decrementWalkInQty(sv.id)"
                          >
                            -
                          </button>
                          <span class="fw-bold text-navy px-2 small" style="min-width: 24px; text-align: center;">
                            {{ walkInQuantities[sv.id] || 0 }}
                          </span>
                          <button
                            type="button"
                            class="btn btn-sm btn-outline-teal rounded-3 px-2 py-0"
                            :disabled="isSubmittingWalkIn"
                            @click="incrementWalkInQty(sv.id)"
                          >
                            +
                          </button>
                        </div>
                      </div>
                    </div>

                    <!-- Ghi chú tối đa 20 ký tự theo quy định CSDL -->
                    <div>
                      <label class="form-label small fw-semibold text-navy mb-1">
                        Ghi chú cho bộ phận phục vụ (tối đa 20 ký tự):
                      </label>
                      <input
                        v-model.trim="walkInNote"
                        type="text"
                        class="form-control form-control-sm rounded-3"
                        maxlength="20"
                        placeholder="VD: Mang lên phòng"
                        :disabled="isSubmittingWalkIn"
                      />
                      <div class="text-end text-muted mt-1" style="font-size: 0.7rem;">
                        {{ walkInNote.length }}/20 ký tự
                      </div>
                    </div>

                    <!-- Tổng tạm tính -->
                    <div class="p-2 px-3 rounded-3 bg-light border d-flex justify-content-between align-items-center">
                      <span class="small text-muted">
                        Đã chọn <strong>{{ walkInSelectedSummary.count }}</strong> dịch vụ:
                      </span>
                      <span class="fw-bold text-teal font-monospace fs-6">
                        {{ formatCurrency(walkInSelectedSummary.totalAmount) }}
                      </span>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>

          <div class="modal-footer bg-white py-2 px-4 border-top">
            <button
              type="button"
              class="btn btn-secondary rounded-3 btn-sm"
              @click="closeWalkInModal"
              :disabled="isSubmittingWalkIn"
            >
              Đóng
            </button>
            <button
              type="button"
              class="btn btn-teal text-white rounded-3 btn-sm px-4 fw-semibold"
              :disabled="!selectedWalkInStay || walkInSelectedSummary.count === 0 || isSubmittingWalkIn"
              @click="submitWalkInServiceRequests"
            >
              <span v-if="isSubmittingWalkIn" class="spinner-border spinner-border-sm me-1" role="status"></span>
              <i v-else class="bi bi-send-check-fill me-1"></i>
              Gửi Yêu Cầu Dịch Vụ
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

const router = useRouter()

// ================= 1. State Quản lý Tài khoản & Quyền hạn =================
const currentUser = ref({})
const token = ref(localStorage.getItem('access_token') || '')

const loadCurrentUser = () => {
  try {
    const raw = localStorage.getItem('user')
    if (raw) {
      currentUser.value = JSON.parse(raw)
    }
  } catch (e) {
    currentUser.value = {}
  }
}

// Kiểm tra quyền hạn Lễ tân / Quản lý
const isAuthorizedStaff = computed(() => {
  const role = (currentUser.value?.vaiTro || '').toLowerCase().trim()
  return role === 'lễ tân' || role === 'quản lý' || role === 'admin'
})

// Header Token Authorization cho Axios
const getAuthHeaders = () => {
  const currentToken = localStorage.getItem('access_token') || token.value
  return currentToken ? { Authorization: `Bearer ${currentToken}` } : {}
}

// ================= 2. State & Biến Dữ liệu Chính =================
const isLoading = ref(false)
const isSubmitting = ref(false)
const activeUpdatingId = ref(null)

const serviceRequests = ref([])
const serviceCatalog = ref([])

// Thông báo hệ thống
const globalSuccessMessage = ref('')
const globalErrorMessage = ref('')
const conflictWarningMessage = ref('')

// Thống kê nhanh
const stats = reactive({
  total: 0,
  choXuLy: 0,
  daXacNhan: 0,
  dangXuLy: 0,
  daHoanThanh: 0,
  tuChoiHuy: 0,
})

// Bộ lọc tìm kiếm
const filters = reactive({
  trangThai: '',
  tuKhoa: '',
  maDichVu: '',
  tuNgay: '',
  denNgay: '',
})

// Phân trang
const pagination = reactive({
  currentPage: 1,
  lastPage: 1,
  perPage: 10,
  total: 0,
})

// Modals
const detailModalVisible = ref(false)
const completeModalVisible = ref(false)
const rejectOrCancelModalVisible = ref(false)
const walkInModalVisible = ref(false)

const selectedItem = ref(null)
const targetActionItem = ref(null)
const targetActionType = ref('')
const rejectOrCancelReason = ref('')

// Walk-in / Tại quầy State
const activeStays = ref([])
const isLoadingActiveStays = ref(false)
const isSubmittingWalkIn = ref(false)
const walkInErrorMessage = ref('')
const walkInRoomSearch = ref('')
const walkInFloorFilter = ref('')
const walkInServiceSearch = ref('')
const selectedWalkInStay = ref(null)
const walkInQuantities = reactive({})
const walkInNote = ref('')

// ================= 3. Computed Properties =================
const hasActiveFilters = computed(() => {
  return Boolean(
    filters.trangThai ||
    filters.tuKhoa ||
    filters.maDichVu ||
    filters.tuNgay ||
    filters.denNgay
  )
})

const paginationFrom = computed(() => {
  if (pagination.total === 0) return 0
  return (pagination.currentPage - 1) * pagination.perPage + 1
})

const paginationTo = computed(() => {
  const calculated = pagination.currentPage * pagination.perPage
  return calculated > pagination.total ? pagination.total : calculated
})

const paginationPages = computed(() => {
  const current = pagination.currentPage
  const total = pagination.lastPage
  if (total <= 7) {
    return Array.from({ length: total }, (_, i) => i + 1)
  }
  if (current <= 4) {
    return [1, 2, 3, 4, 5, '...', total]
  }
  if (current >= total - 3) {
    return [1, '...', total - 4, total - 3, total - 2, total - 1, total]
  }
  return [1, '...', current - 1, current, current + 1, '...', total]
})

// ================= 4. API Calls: Tải Dữ liệu =================
// Tải danh mục dịch vụ phục vụ dropdown lọc
const fetchServiceCatalog = async () => {
  try {
    const res = await axios.get('/api/v1/services', {
      headers: getAuthHeaders(),
    })
    if (res.data && res.data.success) {
      serviceCatalog.value = res.data.data || []
    }
  } catch (err) {
    console.warn('Không thể tải danh mục dịch vụ:', err)
  }
}

// Tải danh sách yêu cầu dịch vụ có lọc và phân trang
const fetchServiceRequests = async () => {
  isLoading.value = true
  globalErrorMessage.value = ''
  conflictWarningMessage.value = ''

  try {
    const params = {
      page: pagination.currentPage,
      per_page: pagination.perPage,
    }

    if (filters.trangThai) {
      if (filters.trangThai === 'TuChoiHuy') {
        // Lọc đặc biệt từ thẻ stat card
        // Backend lọc một trạng thái, hoặc để trống lọc phía client
      } else {
        params.trangThai = filters.trangThai
      }
    }
    if (filters.tuKhoa) params.tuKhoa = filters.tuKhoa
    if (filters.maDichVu) params.maDichVu = filters.maDichVu
    if (filters.tuNgay) params.tuNgay = filters.tuNgay
    if (filters.denNgay) params.denNgay = filters.denNgay

    const res = await axios.get('/api/v1/service-requests', {
      headers: getAuthHeaders(),
      params,
    })

    if (res.data && res.data.success) {
      const responseData = res.data.data

      // Xử lý dữ liệu phân trang từ Laravel LengthAwarePaginator
      if (responseData && typeof responseData === 'object' && 'data' in responseData) {
        let items = responseData.data || []

        if (filters.trangThai === 'TuChoiHuy') {
          items = items.filter(i => i.trangThai === 'Từ chối' || i.trangThai === 'Đã hủy')
        }

        serviceRequests.value = items
        pagination.currentPage = responseData.current_page || 1
        pagination.lastPage = responseData.last_page || 1
        pagination.total = responseData.total || items.length
      } else if (Array.isArray(responseData)) {
        let items = responseData
        if (filters.trangThai === 'TuChoiHuy') {
          items = items.filter(i => i.trangThai === 'Từ chối' || i.trangThai === 'Đã hủy')
        }
        serviceRequests.value = items
        pagination.total = items.length
        pagination.lastPage = 1
      }

      // Cập nhật thẻ thống kê
      await updateStatistics()
    }
  } catch (err) {
    console.error('Lỗi khi tải danh sách yêu cầu dịch vụ:', err)
    handleApiError(err, 'Không thể tải danh sách yêu cầu dịch vụ từ máy chủ.')
  } finally {
    isLoading.value = false
  }
}

// Cập nhật thống kê nhanh bằng cách đọc toàn bộ danh sách
const updateStatistics = async () => {
  try {
    const res = await axios.get('/api/v1/service-requests', {
      headers: getAuthHeaders(),
    })
    if (res.data && res.data.success) {
      const allItems = Array.isArray(res.data.data)
        ? res.data.data
        : (res.data.data?.data || [])

      stats.total = allItems.length
      stats.choXuLy = allItems.filter(i => i.trangThai === 'Chờ xử lý').length
      stats.daXacNhan = allItems.filter(i => i.trangThai === 'Đã xác nhận').length
      stats.dangXuLy = allItems.filter(i => i.trangThai === 'Đang xử lý').length
      stats.daHoanThanh = allItems.filter(i => i.trangThai === 'Đã hoàn thành').length
      stats.tuChoiHuy = allItems.filter(i => i.trangThai === 'Từ chối' || i.trangThai === 'Đã hủy').length
    }
  } catch (e) {
    // Không chặn luồng chính nếu thống kê lỗi
  }
}

// ================= 5. Hành động Cập nhật Trạng thái (UC22 State Machine) =================
// 5.1 Cập nhật trực tiếp: 'Chờ xử lý' -> 'Đã xác nhận' HOẶC 'Đã xác nhận' -> 'Đang xử lý'
const handleDirectStatusUpdate = async (item, newStatus, isFromDetailModal = false) => {
  if (!isAuthorizedStaff.value) {
    globalErrorMessage.value = 'Chỉ Lễ tân hoặc Quản lý mới có quyền cập nhật trạng thái yêu cầu dịch vụ.'
    return
  }

  activeUpdatingId.value = item.id
  isSubmitting.value = true
  globalSuccessMessage.value = ''
  globalErrorMessage.value = ''
  conflictWarningMessage.value = ''

  try {
    const res = await axios.put(
      `/api/v1/service-requests/${item.id}/status`,
      { trangThai: newStatus },
      { headers: getAuthHeaders() }
    )

    if (res.status === 200 && res.data && res.data.success) {
      globalSuccessMessage.value = `Cập nhật trạng thái yêu cầu #${item.id} thành "${newStatus}" thành công.`

      // Cập nhật tại chỗ
      item.trangThai = newStatus
      if (isFromDetailModal && selectedItem.value) {
        selectedItem.value.trangThai = newStatus
      }

      await updateStatistics()
    }
  } catch (err) {
    console.error('Lỗi khi cập nhật trạng thái yêu cầu dịch vụ:', err)
    handleApiError(err, `Không thể chuyển trạng thái yêu cầu #${item.id} sang "${newStatus}".`)
    // Làm mới lại dữ liệu khi xung đột trạng thái
    await fetchServiceRequests()
  } finally {
    activeUpdatingId.value = null
    isSubmitting.value = false
  }
}

// 5.2 Mở modal xác nhận hoàn thành (Đang xử lý -> Đã hoàn thành)
const openCompleteModal = (item) => {
  targetActionItem.value = item
  completeModalVisible.value = true
}

const closeCompleteModal = () => {
  completeModalVisible.value = false
  targetActionItem.value = null
}

const submitCompleteAction = async () => {
  if (!targetActionItem.value) return

  const item = targetActionItem.value
  isSubmitting.value = true
  globalSuccessMessage.value = ''
  globalErrorMessage.value = ''
  conflictWarningMessage.value = ''

  try {
    const res = await axios.put(
      `/api/v1/service-requests/${item.id}/status`,
      { trangThai: 'Đã hoàn thành' },
      { headers: getAuthHeaders() }
    )

    if (res.status === 200 && res.data && res.data.success) {
      const thanhTien = res.data.data?.thanhTien || calculateAmount(item)
      globalSuccessMessage.value = `Hoàn thành yêu cầu #${item.id} thành công! Đã ghi nhận ${formatCurrency(thanhTien)} vào hóa đơn lưu trú (BR04.8).`
      closeCompleteModal()
      await fetchServiceRequests()
    }
  } catch (err) {
    console.error('Lỗi khi hoàn thành yêu cầu dịch vụ:', err)
    handleApiError(err, `Không thể hoàn thành yêu cầu #${item.id}.`)
    await fetchServiceRequests()
  } finally {
    isSubmitting.value = false
  }
}

// 5.3 Mở modal Từ chối hoặc Hủy yêu cầu
const openRejectOrCancelModal = (item, actionType) => {
  targetActionItem.value = item
  targetActionType.value = actionType
  rejectOrCancelReason.value = ''
  rejectOrCancelModalVisible.value = true
}

const closeRejectOrCancelModal = () => {
  rejectOrCancelModalVisible.value = false
  targetActionItem.value = null
  targetActionType.value = ''
  rejectOrCancelReason.value = ''
}

const submitRejectOrCancelAction = async () => {
  if (!targetActionItem.value) return

  const item = targetActionItem.value
  const newStatus = targetActionType.value
  isSubmitting.value = true
  globalSuccessMessage.value = ''
  globalErrorMessage.value = ''
  conflictWarningMessage.value = ''

  try {
    const payload = {
      trangThai: newStatus,
      ghiChuXuLy: rejectOrCancelReason.value || undefined,
      lyDo: rejectOrCancelReason.value || undefined,
    }

    const res = await axios.put(
      `/api/v1/service-requests/${item.id}/status`,
      payload,
      { headers: getAuthHeaders() }
    )

    if (res.status === 200 && res.data && res.data.success) {
      globalSuccessMessage.value = `Đã chuyển trạng thái yêu cầu #${item.id} sang "${newStatus}".`
      closeRejectOrCancelModal()
      await fetchServiceRequests()
    }
  } catch (err) {
    console.error(`Lỗi khi ${newStatus} yêu cầu dịch vụ:`, err)
    handleApiError(err, `Không thể ${newStatus} yêu cầu #${item.id}.`)
    await fetchServiceRequests()
  } finally {
    isSubmitting.value = false
  }
}

// ================= 6. Xem Chi Tiết Yêu Cầu =================
const openDetailModal = async (item) => {
  selectedItem.value = item
  detailModalVisible.value = true

  // Eager load thông tin chi tiết đầy đủ qua GET /api/v1/service-requests/{id}
  try {
    const res = await axios.get(`/api/v1/service-requests/${item.id}`, {
      headers: getAuthHeaders(),
    })
    if (res.data && res.data.success) {
      selectedItem.value = res.data.data
    }
  } catch (err) {
    console.warn('Không thể nạp chi tiết thời gian thực, hiển thị dữ liệu bảng:', err)
  }
}

const closeDetailModal = () => {
  detailModalVisible.value = false
  selectedItem.value = null
}

// ================= 7. Xử lý Lỗi API Đồng Nhất =================
const handleApiError = (err, defaultMsg) => {
  const status = err.response?.status
  const data = err.response?.data

  if (status === 401) {
    globalErrorMessage.value = 'Phiên đăng nhập đã hết hạn. Vui lòng đăng nhập lại.'
    localStorage.removeItem('access_token')
    router.push({ path: '/dang-nhap', query: { redirect: '/receptionist/service-requests' } })
  } else if (status === 403) {
    globalErrorMessage.value = data?.message || 'Bạn không có quyền thực hiện thao tác này (Chỉ Lễ tân hoặc Quản lý).'
  } else if (status === 404) {
    globalErrorMessage.value = data?.message || 'Không tìm thấy thông tin yêu cầu dịch vụ hoặc đợt lưu trú liên quan.'
  } else if (status === 409) {
    // Xung đột trạng thái / Idempotency
    conflictWarningMessage.value = data?.message || 'Dữ liệu đã bị thay đổi bởi người khác hoặc trạng thái không còn hợp lệ. Hệ thống đã làm mới thông tin mới nhất.'
  } else if (status === 422) {
    const errors = data?.errors
    let errMsg = data?.message || 'Dữ liệu không hợp lệ.'
    if (errors && typeof errors === 'object') {
      const details = Object.values(errors).flat().join(', ')
      if (details) errMsg += ` (${details})`
    }
    globalErrorMessage.value = errMsg
  } else {
    globalErrorMessage.value = data?.message || defaultMsg || 'Đã xảy ra lỗi hệ thống (500). Vui lòng thử lại sau.'
  }
}

// ================= 8. Quick-Test User Switcher =================
const quickSwitchUser = async (username, password, expectedRole) => {
  isLoading.value = true
  globalSuccessMessage.value = ''
  globalErrorMessage.value = ''
  conflictWarningMessage.value = ''

  try {
    const res = await axios.post('/api/v1/auth/login', {
      tenDangNhap: username,
      matKhau: password,
    })

    if (res.status === 200 && res.data?.data) {
      const { access_token, user } = res.data.data
      localStorage.setItem('access_token', access_token)
      localStorage.setItem('user', JSON.stringify(user))
      token.value = access_token
      currentUser.value = user

      globalSuccessMessage.value = `Chuyển sang tài khoản "${username}" (${expectedRole}) thành công!`

      // Tải lại dữ liệu theo quyền của tài khoản mới
      await fetchServiceCatalog()
      await fetchServiceRequests()
    }
  } catch (err) {
    console.error('Lỗi khi chuyển đổi người dùng kiểm thử:', err)
    globalErrorMessage.value = `Không thể chuyển sang tài khoản ${username}: ${err.response?.data?.message || err.message}`
  } finally {
    isLoading.value = false
  }
}

// ================= 9. Tiện ích & Định dạng (Helpers) =================
const setQuickStatusFilter = (st) => {
  filters.trangThai = st
  pagination.currentPage = 1
  fetchServiceRequests()
}

const handleSearch = () => {
  pagination.currentPage = 1
  fetchServiceRequests()
}

const handlePerPageChange = () => {
  pagination.currentPage = 1
  fetchServiceRequests()
}

const goToPage = (page) => {
  if (page < 1 || page > pagination.lastPage || page === pagination.currentPage) return
  pagination.currentPage = page
  fetchServiceRequests()
}

const resetFilters = () => {
  filters.trangThai = ''
  filters.tuKhoa = ''
  filters.maDichVu = ''
  filters.tuNgay = ''
  filters.denNgay = ''
  pagination.currentPage = 1
  fetchServiceRequests()
}

const canCancelOrReject = (status) => {
  return status === 'Chờ xử lý' || status === 'Đã xác nhận' || status === 'Đang xử lý'
}

const calculateAmount = (item) => {
  if (!item) return 0
  const qty = Number(item.soLuong) || 0
  const price = Number(item.donGiaApDung) || 0
  return qty * price
}

const getRoomDisplay = (item) => {
  const phong = item.luuTru?.chiTietDatPhong?.phong
  if (phong) {
    return phong.tenPhong || phong.soPhong || `Phòng ${phong.id}`
  }
  return `Lưu trú #${item.maLuuTru}`
}

const getCustomerName = (item) => {
  const kh = item.luuTru?.chiTietDatPhong?.datPhong?.khachHang
  return kh?.hoTen || 'Khách lưu trú'
}

const getCustomerPhone = (item) => {
  const kh = item.luuTru?.chiTietDatPhong?.datPhong?.khachHang
  return kh?.soDienThoai || ''
}

const getServiceNameById = (id) => {
  const s = serviceCatalog.value.find(item => item.id === Number(id))
  return s ? s.tenDichVu : `#${id}`
}

const formatCurrency = (val) => {
  const n = Number(val) || 0
  return new Intl.NumberFormat('vi-VN', { style: 'currency', currency: 'VND' }).format(n)
}

const formatDateTime = (val) => {
  if (!val) return '—'
  try {
    const d = new Date(val)
    if (isNaN(d.getTime())) return val
    return d.toLocaleString('vi-VN', {
      hour: '2-digit',
      minute: '2-digit',
      day: '2-digit',
      month: '2-digit',
      year: 'numeric',
    })
  } catch (e) {
    return val
  }
}

const getStatusBadgeClass = (status) => {
  switch (status) {
    case 'Chờ xử lý':
      return 'bg-warning-subtle text-warning-emphasis border border-warning-subtle'
    case 'Đã xác nhận':
      return 'bg-info-subtle text-info-emphasis border border-info-subtle'
    case 'Đang xử lý':
      return 'bg-primary-subtle text-primary border border-primary-subtle'
    case 'Đã hoàn thành':
      return 'bg-success-subtle text-success border border-success-subtle'
    case 'Từ chối':
      return 'bg-danger-subtle text-danger border border-danger-subtle'
    case 'Đã hủy':
      return 'bg-secondary-subtle text-secondary border border-secondary-subtle'
    default:
      return 'bg-light text-dark border'
  }
}

const getStatusIcon = (status) => {
  switch (status) {
    case 'Chờ xử lý':
      return 'bi-clock-history'
    case 'Đã xác nhận':
      return 'bi-check2-circle'
    case 'Đang xử lý':
      return 'bi-gear-wide-connected'
    case 'Đã hoàn thành':
      return 'bi-check-all'
    case 'Từ chối':
      return 'bi-slash-circle'
    case 'Đã hủy':
      return 'bi-x-circle'
    default:
      return 'bi-dot'
  }
}

// ================= 10. Walk-in / Tại Quầy Trực Quan =================
const INACTIVE_SERVICE_STATUSES = ['Ngừng cung cấp', 'Ngừng hoạt động', 'Ngừng kinh doanh', 'Tạm ngừng']

const availableFloors = computed(() => {
  const floors = new Set()
  activeStays.value.forEach((s) => {
    if (s.phong?.tang !== null && s.phong?.tang !== undefined && s.phong?.tang !== '') {
      floors.add(s.phong.tang)
    }
  })
  return Array.from(floors).sort((a, b) => Number(a) - Number(b))
})

const filteredActiveStays = computed(() => {
  const kw = walkInRoomSearch.value.toLowerCase()
  return activeStays.value.filter((s) => {
    if (walkInFloorFilter.value !== '' && String(s.phong?.tang) !== String(walkInFloorFilter.value)) {
      return false
    }
    if (!kw) return true
    const roomName = (s.phong?.tenPhong || s.phong?.soPhong || '').toLowerCase()
    const guestName = (s.khachHang?.hoTen || '').toLowerCase()
    const phone = (s.khachHang?.soDienThoai || '').toLowerCase()
    return roomName.includes(kw) || guestName.includes(kw) || phone.includes(kw)
  })
})

const filteredActiveServices = computed(() => {
  const kw = walkInServiceSearch.value.toLowerCase()
  return serviceCatalog.value.filter((sv) => {
    if (INACTIVE_SERVICE_STATUSES.includes(sv.trangThai)) return false
    if (!kw) return true
    return (sv.tenDichVu || '').toLowerCase().includes(kw)
  })
})

const walkInSelectedSummary = computed(() => {
  let count = 0
  let totalAmount = 0
  serviceCatalog.value.forEach((sv) => {
    const qty = Number(walkInQuantities[sv.id] || 0)
    if (qty > 0) {
      count += 1
      totalAmount += qty * (Number(sv.donGia) || 0)
    }
  })
  return { count, totalAmount }
})

const fetchActiveStaysForWalkIn = async () => {
  isLoadingActiveStays.value = true
  walkInErrorMessage.value = ''
  try {
    const res = await axios.get('/api/v1/service-requests/active-stays', {
      headers: getAuthHeaders(),
    })
    if (res.data && res.data.success) {
      activeStays.value = res.data.data || []
    }
  } catch (err) {
    walkInErrorMessage.value = err.response?.data?.message || 'Không thể tải danh sách phòng đang lưu trú.'
  } finally {
    isLoadingActiveStays.value = false
  }
}

const resetWalkInForm = () => {
  walkInErrorMessage.value = ''
  walkInRoomSearch.value = ''
  walkInFloorFilter.value = ''
  walkInServiceSearch.value = ''
  selectedWalkInStay.value = null
  walkInNote.value = ''
  Object.keys(walkInQuantities).forEach((k) => {
    delete walkInQuantities[k]
  })
}

const openWalkInModal = () => {
  if (!isAuthorizedStaff.value) {
    globalErrorMessage.value = 'Chỉ Lễ tân hoặc Quản lý mới có quyền tạo yêu cầu dịch vụ tại quầy.'
    return
  }
  resetWalkInForm()
  walkInModalVisible.value = true
  fetchActiveStaysForWalkIn()
}

const closeWalkInModal = () => {
  walkInModalVisible.value = false
}

const incrementWalkInQty = (serviceId) => {
  walkInQuantities[serviceId] = (walkInQuantities[serviceId] || 0) + 1
}

const decrementWalkInQty = (serviceId) => {
  if ((walkInQuantities[serviceId] || 0) > 0) {
    walkInQuantities[serviceId] -= 1
  }
}

const submitWalkInServiceRequests = async () => {
  if (!selectedWalkInStay.value || walkInSelectedSummary.value.count === 0) return

  isSubmittingWalkIn.value = true
  walkInErrorMessage.value = ''
  globalSuccessMessage.value = ''
  globalErrorMessage.value = ''

  const selectedItems = serviceCatalog.value
    .filter((sv) => Number(walkInQuantities[sv.id] || 0) > 0)
    .map((sv) => ({
      maDichVu: sv.id,
      soLuong: Number(walkInQuantities[sv.id]),
    }))

  try {
    for (const item of selectedItems) {
      await axios.post(
        '/api/v1/service-requests',
        {
          maLuuTru: selectedWalkInStay.value.id,
          maDichVu: item.maDichVu,
          soLuong: item.soLuong,
          ghiChu: walkInNote.value || undefined,
        },
        { headers: getAuthHeaders() }
      )
    }

    const roomLabel = selectedWalkInStay.value.phong?.tenPhong || selectedWalkInStay.value.phong?.soPhong || `#${selectedWalkInStay.value.id}`
    globalSuccessMessage.value = `Đã tạo ${selectedItems.length} yêu cầu dịch vụ cho ${roomLabel} thành công.`
    closeWalkInModal()
    await fetchServiceRequests()
  } catch (err) {
    const data = err.response?.data
    if (err.response?.status === 422 && data?.errors) {
      walkInErrorMessage.value = Object.values(data.errors).flat().join(', ')
    } else {
      walkInErrorMessage.value = data?.message || 'Không thể tạo yêu cầu dịch vụ. Vui lòng thử lại.'
    }
  } finally {
    isSubmittingWalkIn.value = false
  }
}

// ================= 11. Lifecycle Hook =================
onMounted(() => {
  loadCurrentUser()
  fetchServiceCatalog()
  fetchServiceRequests()
})
</script>

<style scoped>
.service-request-management-page {
  background-color: #f8fafc;
  min-height: calc(100vh - 120px);
  font-family: 'Inter', sans-serif;
}

.room-grid-card:hover {
  border-color: #0f766e !important;
  transform: translateY(-2px);
}

/* Design Tokens */
.text-navy {
  color: #1e3a5f !important;
}

.bg-navy {
  background-color: #1e3a5f !important;
}

.btn-navy {
  background-color: #1e3a5f;
  color: #ffffff;
  border-color: #1e3a5f;
}

.btn-navy:hover {
  background-color: #152b47;
  color: #ffffff;
}

.btn-outline-navy {
  color: #1e3a5f;
  border-color: #1e3a5f;
  background-color: transparent;
}

.btn-outline-navy:hover {
  background-color: #1e3a5f;
  color: #ffffff;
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

.border-teal {
  border-color: #0f766e !important;
}

.btn-teal {
  background-color: #0f766e;
  color: #ffffff;
  border-color: #0f766e;
}

.btn-teal:hover {
  background-color: #0d655e;
  color: #ffffff;
}

.btn-outline-teal {
  color: #0f766e;
  border-color: #0f766e;
  background-color: transparent;
}

.btn-outline-teal:hover {
  background-color: #0f766e;
  color: #ffffff;
}

/* Header Icon Box */
.header-icon-box {
  width: 54px;
  height: 54px;
}

/* Stat Cards */
.stat-card {
  transition: all 0.2s ease-in-out;
  border: 2px solid transparent !important;
}

.stat-card:hover {
  transform: translateY(-2px);
  box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.08) !important;
}

.stat-card.stat-active {
  background-color: #f0fdfa !important;
  border-color: #0f766e !important;
}

.stat-icon-badge {
  width: 32px;
  height: 32px;
  display: inline-flex;
  align-items: center;
  justify-content: center;
  font-size: 0.95rem;
}

/* Spin Animation */
.spin-animation {
  animation: spin 1s linear infinite;
  display: inline-block;
}

@keyframes spin {
  0% { transform: rotate(0deg); }
  100% { transform: rotate(360deg); }
}

/* Icon Circle */
.icon-circle {
  width: 64px;
  height: 64px;
  border-radius: 50%;
  display: flex;
  align-items: center;
  justify-content: center;
}

.max-w-500 {
  max-width: 500px;
}

.cursor-pointer {
  cursor: pointer;
}
</style>

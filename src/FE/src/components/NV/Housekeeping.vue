<template>
  <div class="housekeeping-page py-4">
    <div class="container-xl">
      <!-- 1. Breadcrumb -->
      <nav aria-label="breadcrumb" class="mb-3">
        <ol class="breadcrumb small">
          <li class="breadcrumb-item">
            <router-link to="/" class="text-decoration-none text-teal">Trang chủ</router-link>
          </li>
          <li class="breadcrumb-item">
            <router-link to="/admin/dashboard" class="text-decoration-none text-muted">Vận hành</router-link>
          </li>
          <li class="breadcrumb-item active" aria-current="page">
            Quản lý hoạt động buồng phòng
          </li>
        </ol>
      </nav>

      <!-- 2. Page Header -->
      <div class="row align-items-center mb-4 g-3">
        <div class="col-lg-8">
          <div class="d-flex align-items-center gap-3">
            <div class="header-icon-box bg-teal-subtle text-teal rounded-3 d-flex align-items-center justify-content-center">
              <i class="bi bi-house-gear-fill fs-3"></i>
            </div>
            <div>
              <h2 class="fw-bold text-navy mb-1">Quản Lý Hoạt Động Buồng Phòng</h2>
              <p class="text-muted mb-0 small">
                {{
                  isHousekeeper
                    ? 'Bàn làm việc nhân viên Buồng phòng: Tiếp nhận phòng, cập nhật tiến độ dọn dẹp, kiểm tra trang thiết bị và báo cáo sự cố bảo trì.'
                    : 'Bảng theo dõi tiến độ Buồng phòng (Lễ tân / Quản lý): Tra cứu danh sách công việc, lọc theo tầng/phòng/nhân viên và giám sát tình trạng vệ sinh.'
                }}
              </p>
            </div>
          </div>
        </div>

        <div class="col-lg-4 text-lg-end">
          <div class="d-inline-flex flex-column align-items-lg-end gap-1">
            <div class="d-flex align-items-center gap-2">
              <span
                class="badge rounded-pill px-3 py-2 fw-semibold"
                :class="isHousekeeper ? 'bg-warning-subtle text-warning-emphasis border border-warning-subtle' : 'bg-primary-subtle text-primary border border-primary-subtle'"
              >
                <i :class="isHousekeeper ? 'bi bi-person-workspace me-1' : 'bi bi-person-badge-fill me-1'"></i>
                {{ currentUser.vaiTro || 'Buồng phòng' }}
              </span>
              <span class="small fw-semibold text-navy">
                {{ currentUser.hoTen || currentUser.tenDangNhap || 'Nhân viên' }}
              </span>
            </div>
            <span class="text-muted small" style="font-size: 0.75rem;">
              {{ isHousekeeper ? 'Chế độ thao tác công việc' : 'Chế độ tra cứu chỉ đọc (Lễ tân/Quản lý)' }}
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
              <span class="small text-muted">Chuyển tài khoản kiểm thử nhanh:</span>
              <button
                type="button"
                class="btn btn-sm btn-outline-secondary rounded-3"
                :class="{ 'btn-secondary text-white': currentUser.tenDangNhap === 'buongphong01' }"
                :disabled="isLoading || isSaving"
                @click="quickSwitchUser('buongphong01', 'Password@123', 'Buồng phòng')"
              >
                <i class="bi bi-person-workspace me-1"></i> Buồng phòng 1 (buongphong01)
              </button>
              <button
                type="button"
                class="btn btn-sm btn-outline-secondary rounded-3"
                :class="{ 'btn-secondary text-white': currentUser.tenDangNhap === 'buongphong02' }"
                :disabled="isLoading || isSaving"
                @click="quickSwitchUser('buongphong02', 'Password@123', 'Buồng phòng')"
              >
                <i class="bi bi-person-workspace me-1"></i> Buồng phòng 2 (buongphong02)
              </button>
              <button
                type="button"
                class="btn btn-sm btn-outline-secondary rounded-3"
                :class="{ 'btn-secondary text-white': currentUser.tenDangNhap === 'letan01' }"
                :disabled="isLoading || isSaving"
                @click="quickSwitchUser('letan01', '123456', 'Lễ tân')"
              >
                <i class="bi bi-person-badge me-1"></i> Lễ tân (letan01)
              </button>
              <button
                type="button"
                class="btn btn-sm btn-outline-secondary rounded-3"
                :class="{ 'btn-secondary text-white': currentUser.tenDangNhap === 'admin' }"
                :disabled="isLoading || isSaving"
                @click="quickSwitchUser('admin', '123456', 'Quản lý')"
              >
                <i class="bi bi-shield-lock me-1"></i> Quản lý (admin)
              </button>
            </div>

            <div class="d-flex align-items-center gap-2">
              <router-link
                to="/minibar-assets"
                class="btn btn-sm btn-outline-teal rounded-3 px-3"
              >
                <i class="bi bi-box-seam me-1"></i> Minibar & Tài sản (UC24)
              </router-link>
              <button
                type="button"
                class="btn btn-sm btn-outline-navy rounded-3 px-3"
                :disabled="isLoading || isSaving"
                @click="fetchTickets"
              >
                <i class="bi bi-arrow-clockwise me-1" :class="{ 'spin-icon': isLoading }"></i>
                Làm mới
              </button>
            </div>
          </div>
        </div>
      </div>

      <!-- 4. Global Alerts / Notifications -->
      <div v-if="alertMessage" class="alert alert-dismissible fade show rounded-3 mb-4 shadow-sm" :class="'alert-' + alertType" role="alert">
        <div class="d-flex align-items-center gap-2">
          <i
            class="bi fs-5"
            :class="{
              'bi-check-circle-fill text-success': alertType === 'success',
              'bi-exclamation-triangle-fill text-warning': alertType === 'warning',
              'bi-x-circle-fill text-danger': alertType === 'danger',
              'bi-info-circle-fill text-info': alertType === 'info'
            }"
          ></i>
          <div>{{ alertMessage }}</div>
        </div>
        <button type="button" class="btn-close" @click="alertMessage = ''" aria-label="Close"></button>
      </div>

      <!-- 5. Statistics Cards -->
      <div class="row g-3 mb-4">
        <div class="col-6 col-md-3">
          <div class="card border-0 shadow-sm rounded-4 h-100 stat-card">
            <div class="card-body p-3">
              <div class="d-flex align-items-center justify-content-between mb-2">
                <span class="text-muted small fw-semibold">Tổng số phiếu</span>
                <div class="stat-icon-wrapper bg-primary-subtle text-primary rounded-3">
                  <i class="bi bi-clipboard2-data"></i>
                </div>
              </div>
              <h3 class="fw-bold text-navy mb-0">{{ statTotal }}</h3>
              <small class="text-muted">Phiếu trong ca trực</small>
            </div>
          </div>
        </div>

        <div class="col-6 col-md-3">
          <div class="card border-0 shadow-sm rounded-4 h-100 stat-card">
            <div class="card-body p-3">
              <div class="d-flex align-items-center justify-content-between mb-2">
                <span class="text-muted small fw-semibold">Đang dọn dẹp</span>
                <div class="stat-icon-wrapper bg-warning-subtle text-warning-emphasis rounded-3">
                  <i class="bi bi-arrow-repeat"></i>
                </div>
              </div>
              <h3 class="fw-bold text-warning-emphasis mb-0">{{ statInProgress }}</h3>
              <small class="text-muted">Đang làm / Cần dọn</small>
            </div>
          </div>
        </div>

        <div class="col-6 col-md-3">
          <div class="card border-0 shadow-sm rounded-4 h-100 stat-card">
            <div class="card-body p-3">
              <div class="d-flex align-items-center justify-content-between mb-2">
                <span class="text-muted small fw-semibold">Đã hoàn thành</span>
                <div class="stat-icon-wrapper bg-success-subtle text-success rounded-3">
                  <i class="bi bi-check2-circle"></i>
                </div>
              </div>
              <h3 class="fw-bold text-success mb-0">{{ statCompleted }}</h3>
              <small class="text-muted">Phòng sẵn sàng đón khách</small>
            </div>
          </div>
        </div>

        <div class="col-6 col-md-3">
          <div class="card border-0 shadow-sm rounded-4 h-100 stat-card">
            <div class="card-body p-3">
              <div class="d-flex align-items-center justify-content-between mb-2">
                <span class="text-muted small fw-semibold">Báo hỏng / Sự cố</span>
                <div class="stat-icon-wrapper bg-danger-subtle text-danger rounded-3">
                  <i class="bi bi-exclamation-octagon"></i>
                </div>
              </div>
              <h3 class="fw-bold text-danger mb-0">{{ statIncident }}</h3>
              <small class="text-muted">Cần kỹ thuật bảo trì</small>
            </div>
          </div>
        </div>
      </div>

      <!-- 6. Filter & Search Toolbar -->
      <div class="card border-0 shadow-sm rounded-4 mb-4 bg-white">
        <div class="card-body p-3">
          <div class="row g-2 align-items-center">
            <!-- Tìm kiếm từ khóa -->
            <div class="col-12 col-md-4">
              <div class="input-group input-group-sm">
                <span class="input-group-text bg-light border-end-0">
                  <i class="bi bi-search text-muted"></i>
                </span>
                <input
                  v-model="searchQuery"
                  type="text"
                  class="form-control bg-light border-start-0"
                  placeholder="Tìm theo phòng, nhân viên, ghi chú..."
                />
                <button
                  v-if="searchQuery"
                  type="button"
                  class="btn btn-light border"
                  @click="searchQuery = ''"
                >
                  <i class="bi bi-x"></i>
                </button>
              </div>
            </div>

            <!-- Lọc theo Trạng thái -->
            <div class="col-6 col-md-3">
              <select v-model="filterStatus" class="form-select form-select-sm" @change="fetchTickets">
                <option value="">Tất cả trạng thái phiếu</option>
                <option value="Đang làm">Đang làm / Đang dọn dẹp</option>
                <option value="Hoàn thành">Đã hoàn thành</option>
                <option value="Báo hỏng">Báo hỏng / Cần bảo trì</option>
              </select>
            </div>

            <!-- Bộ lọc mở rộng cho Lễ tân & Quản lý -->
            <template v-if="!isHousekeeper">
              <!-- Lọc theo Tầng -->
              <div class="col-6 col-md-2">
                <select v-model="filterFloor" class="form-select form-select-sm" @change="fetchTickets">
                  <option value="">Tất cả các tầng</option>
                  <option :value="1">Tầng 1</option>
                  <option :value="2">Tầng 2</option>
                  <option :value="3">Tầng 3</option>
                  <option :value="4">Tầng 4</option>
                </select>
              </div>

              <!-- Lọc theo Mã phòng -->
              <div class="col-6 col-md-2">
                <input
                  v-model="filterRoom"
                  type="text"
                  class="form-control form-control-sm"
                  placeholder="Mã phòng..."
                  @keyup.enter="fetchTickets"
                />
              </div>
            </template>

            <!-- Nút điều khiển hiển thị & Reset -->
            <div class="col-12" :class="isHousekeeper ? 'col-md-5' : 'col-md-1'">
              <div class="d-flex align-items-center justify-content-end gap-2">
                <button
                  type="button"
                  class="btn btn-sm btn-outline-secondary rounded-3"
                  title="Đặt lại bộ lọc"
                  @click="resetFilters"
                >
                  <i class="bi bi-funnel-fill me-1"></i> Xóa lọc
                </button>
                <div class="btn-group btn-group-sm" role="group">
                  <button
                    type="button"
                    class="btn btn-outline-secondary"
                    :class="{ active: viewMode === 'card' }"
                    @click="viewMode = 'card'"
                    title="Chế độ thẻ"
                  >
                    <i class="bi bi-grid-fill"></i>
                  </button>
                  <button
                    type="button"
                    class="btn btn-outline-secondary"
                    :class="{ active: viewMode === 'table' }"
                    @click="viewMode = 'table'"
                    title="Chế độ bảng"
                  >
                    <i class="bi bi-table"></i>
                  </button>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>

      <!-- 7. Loading State -->
      <div v-if="isLoading" class="text-center py-5">
        <div class="spinner-border text-teal mb-3" style="width: 3rem; height: 3rem;" role="status">
          <span class="visually-hidden">Đang tải...</span>
        </div>
        <h5 class="text-navy fw-semibold">Đang tải danh sách công việc buồng phòng...</h5>
        <p class="text-muted small">Vui lòng chờ trong giây lát.</p>
      </div>

      <!-- 8. Empty State -->
      <div v-else-if="filteredTickets.length === 0" class="card border-0 shadow-sm rounded-4 p-5 text-center bg-white my-3">
        <div class="empty-state-icon text-muted mb-3">
          <i class="bi bi-clipboard2-check fs-1 text-teal"></i>
        </div>
        <h5 class="fw-bold text-navy mb-2">Hiện tại không có phòng nào cần vệ sinh</h5>
        <p class="text-muted mb-4 mx-auto" style="max-width: 460px;">
          {{
            isHousekeeper
              ? 'Tất cả các phòng được giao cho bạn đã hoàn thành sạch sẽ hoặc chưa có phiếu mới được phân công.'
              : 'Hiện không có phiếu buồng phòng nào phù hợp với điều kiện tìm kiếm hoặc bộ lọc hiện tại.'
          }}
        </p>
        <div>
          <button type="button" class="btn btn-sm btn-outline-navy rounded-3 px-3 py-2" @click="resetFilters">
            <i class="bi bi-arrow-clockwise me-1"></i> Làm mới danh sách
          </button>
        </div>
      </div>

      <!-- 9. Main Content: Card View -->
      <div v-else-if="viewMode === 'card'" class="row g-3 mb-4">
        <div v-for="ticket in filteredTickets" :key="ticket.id" class="col-12 col-md-6 col-lg-4">
          <div class="card border-0 shadow-sm rounded-4 h-100 room-ticket-card transition-all">
            <!-- Card Header: Phòng & Trạng thái phiếu -->
            <div class="card-header bg-white border-0 pt-3 px-3 pb-0 d-flex justify-content-between align-items-center">
              <div class="d-flex align-items-center gap-2">
                <span class="badge bg-navy text-white px-2 py-1 fs-6 fw-bold">
                  {{ ticket.tenPhong || ('Phòng #' + ticket.maPhong) }}
                </span>
                <span class="badge bg-light text-muted border">
                  Tầng {{ ticket.tang || '—' }}
                </span>
              </div>
              <span class="badge rounded-pill px-2.5 py-1.5" :class="getTicketBadgeClass(ticket.trangThai)">
                <i :class="getTicketIconClass(ticket.trangThai)" class="me-1"></i>
                {{ ticket.trangThai }}
              </span>
            </div>

            <!-- Card Body -->
            <div class="card-body px-3 py-2">
              <!-- Đồng bộ trạng thái phòng -->
              <div class="d-flex align-items-center justify-content-between my-2 p-2 rounded-3 bg-light">
                <span class="small text-muted">Trạng thái phòng thực tế:</span>
                <span class="badge rounded-pill" :class="getRoomBadgeClass(ticket.trangThaiPhong)">
                  {{ ticket.trangThaiPhong || 'Chưa cập nhật' }}
                </span>
              </div>

              <!-- Nhân viên phụ trách -->
              <div class="small mb-2 text-muted d-flex align-items-center gap-1.5">
                <i class="bi bi-person-fill text-teal"></i>
                <span>Phụ trách: <strong>{{ ticket.tenNhanVien || ('Nhân viên #' + ticket.maNhanVien) }}</strong></span>
              </div>

              <!-- Tiến độ hạng mục con (Chi tiết công việc) -->
              <div v-if="ticket.chiTiet && ticket.chiTiet.length > 0" class="mb-3">
                <div class="d-flex justify-content-between align-items-center small mb-1">
                  <span class="text-muted fw-semibold">Hạng mục công việc:</span>
                  <span class="fw-semibold text-teal">
                    {{ getCompletedSubtaskCount(ticket.chiTiet) }}/{{ ticket.chiTiet.length }} hoàn tất
                  </span>
                </div>
                <div class="progress" style="height: 6px;">
                  <div
                    class="progress-bar bg-teal"
                    role="progressbar"
                    :style="{ width: getSubtaskPercentage(ticket.chiTiet) + '%' }"
                    :aria-valuenow="getSubtaskPercentage(ticket.chiTiet)"
                    aria-valuemin="0"
                    aria-valuemax="100"
                  ></div>
                </div>

                <!-- Danh sách công việc vắn tắt -->
                <ul class="list-unstyled small mt-2 mb-0 ps-1">
                  <li
                    v-for="ct in ticket.chiTiet.slice(0, 3)"
                    :key="ct.id"
                    class="d-flex align-items-center gap-2 mb-1 text-truncate"
                  >
                    <i
                      class="bi"
                      :class="ct.trangThai === 'Hoàn thành' ? 'bi-check-circle-fill text-success' : 'bi-circle text-muted'"
                    ></i>
                    <span :class="{ 'text-decoration-line-through text-muted': ct.trangThai === 'Hoàn thành' }">
                      {{ ct.noiDungCongViec }}
                    </span>
                  </li>
                  <li v-if="ticket.chiTiet.length > 3" class="text-muted small ps-4">
                    + {{ ticket.chiTiet.length - 3 }} công việc khác...
                  </li>
                </ul>
              </div>

              <!-- Ghi chú / Báo cáo sự cố -->
              <div v-if="ticket.ghiChu" class="p-2 rounded-3 small mb-2" :class="ticket.trangThai === 'Báo hỏng' ? 'bg-danger-subtle text-danger-emphasis' : 'bg-light text-muted'">
                <div class="fw-semibold mb-0.5 d-flex align-items-center gap-1">
                  <i :class="ticket.trangThai === 'Báo hỏng' ? 'bi-exclamation-triangle-fill text-danger' : 'bi-chat-left-text text-muted'"></i>
                  {{ ticket.trangThai === 'Báo hỏng' ? 'Báo cáo sự cố:' : 'Ghi chú:' }}
                </div>
                <div class="text-break">{{ ticket.ghiChu }}</div>
              </div>

              <!-- Thời gian cập nhật -->
              <div class="text-muted small d-flex align-items-center justify-content-between pt-2 border-top" style="font-size: 0.75rem;">
                <span>Phiếu #{{ ticket.id }}</span>
                <span>Cập nhật: {{ formatDate(ticket.updated_at || ticket.created_at) }}</span>
              </div>
            </div>

            <!-- Card Footer: Nút hành động -->
            <div class="card-footer bg-white border-0 px-3 pb-3 pt-0">
              <div class="d-flex gap-2">
                <!-- Nút thao tác dành cho nhân viên buồng phòng -->
                <template v-if="isHousekeeper">
                  <button
                    type="button"
                    class="btn btn-sm btn-teal text-white flex-fill rounded-3 fw-semibold py-1.5"
                    @click="openUpdateModal(ticket)"
                  >
                    <i class="bi bi-pencil-square me-1"></i> Cập nhật tiến độ
                  </button>
                  <button
                    type="button"
                    class="btn btn-sm btn-outline-secondary rounded-3 px-2.5"
                    title="Xem chi tiết"
                    @click="openDetailModal(ticket)"
                  >
                    <i class="bi bi-eye"></i>
                  </button>
                </template>

                <!-- Nút chỉ đọc dành cho Lễ tân / Quản lý -->
                <template v-else>
                  <button
                    type="button"
                    class="btn btn-sm btn-outline-navy flex-fill rounded-3 fw-semibold py-1.5"
                    @click="openDetailModal(ticket)"
                  >
                    <i class="bi bi-eye me-1"></i> Xem chi tiết
                  </button>
                </template>
              </div>
            </div>
          </div>
        </div>
      </div>

      <!-- 10. Main Content: Table View -->
      <div v-else-if="viewMode === 'table'" class="card border-0 shadow-sm rounded-4 mb-4 bg-white overflow-hidden">
        <div class="table-responsive">
          <table class="table table-hover align-middle mb-0">
            <thead class="table-light text-navy small">
              <tr>
                <th scope="col" class="ps-3">Mã phiếu</th>
                <th scope="col">Phòng & Tầng</th>
                <th scope="col">Nhân viên phụ trách</th>
                <th scope="col">Trạng thái phiếu</th>
                <th scope="col">Đồng bộ phòng</th>
                <th scope="col">Tiến độ chi tiết</th>
                <th scope="col">Ghi chú / Báo cáo</th>
                <th scope="col">Cập nhật lúc</th>
                <th scope="col" class="text-end pe-3">Thao tác</th>
              </tr>
            </thead>
            <tbody class="small">
              <tr v-for="ticket in filteredTickets" :key="ticket.id">
                <td class="ps-3 fw-semibold text-navy">#{{ ticket.id }}</td>
                <td>
                  <span class="badge bg-navy text-white px-2 py-1 me-1">
                    {{ ticket.tenPhong || ('#' + ticket.maPhong) }}
                  </span>
                  <span class="text-muted">Tầng {{ ticket.tang || '—' }}</span>
                </td>
                <td>
                  <div class="fw-semibold text-navy">{{ ticket.tenNhanVien || '—' }}</div>
                  <small class="text-muted">ID: {{ ticket.maNhanVien }}</small>
                </td>
                <td>
                  <span class="badge rounded-pill px-2.5 py-1" :class="getTicketBadgeClass(ticket.trangThai)">
                    <i :class="getTicketIconClass(ticket.trangThai)" class="me-1"></i>
                    {{ ticket.trangThai }}
                  </span>
                </td>
                <td>
                  <span class="badge rounded-pill" :class="getRoomBadgeClass(ticket.trangThaiPhong)">
                    {{ ticket.trangThaiPhong || '—' }}
                  </span>
                </td>
                <td>
                  <div v-if="ticket.chiTiet && ticket.chiTiet.length > 0">
                    <span class="text-teal fw-semibold">
                      {{ getCompletedSubtaskCount(ticket.chiTiet) }}/{{ ticket.chiTiet.length }}
                    </span>
                    <div class="progress mt-1" style="height: 4px; width: 80px;">
                      <div
                        class="progress-bar bg-teal"
                        :style="{ width: getSubtaskPercentage(ticket.chiTiet) + '%' }"
                      ></div>
                    </div>
                  </div>
                  <span v-else class="text-muted">—</span>
                </td>
                <td>
                  <div class="text-truncate" style="max-width: 180px;" :title="ticket.ghiChu">
                    <span v-if="ticket.trangThai === 'Báo hỏng'" class="text-danger fw-semibold">
                      <i class="bi bi-exclamation-triangle-fill me-1"></i>
                    </span>
                    {{ ticket.ghiChu || '—' }}
                  </div>
                </td>
                <td class="text-muted">
                  {{ formatDate(ticket.updated_at || ticket.created_at) }}
                </td>
                <td class="text-end pe-3">
                  <div class="d-inline-flex gap-1">
                    <button
                      v-if="isHousekeeper"
                      type="button"
                      class="btn btn-sm btn-teal text-white rounded-3 px-2 py-1"
                      title="Cập nhật tiến độ"
                      @click="openUpdateModal(ticket)"
                    >
                      <i class="bi bi-pencil-square"></i>
                    </button>
                    <button
                      type="button"
                      class="btn btn-sm btn-outline-secondary rounded-3 px-2 py-1"
                      title="Xem chi tiết"
                      @click="openDetailModal(ticket)"
                    >
                      <i class="bi bi-eye"></i>
                    </button>
                  </div>
                </td>
              </tr>
            </tbody>
          </table>
        </div>
      </div>

      <!-- 11. Modal: Cập Nhật Tiến Độ Buồng Phòng (Housekeeper Only) -->
      <div
        v-if="showUpdateModal"
        class="modal fade show d-block"
        tabindex="-1"
        style="background-color: rgba(0, 0, 0, 0.5);"
        role="dialog"
        aria-modal="true"
      >
        <div class="modal-dialog modal-dialog-centered modal-lg">
          <div class="modal-content border-0 shadow-lg rounded-4 overflow-hidden">
            <!-- Modal Header -->
            <div class="modal-header bg-navy text-white px-4 py-3">
              <div class="d-flex align-items-center gap-2">
                <i class="bi bi-pencil-square fs-5 text-teal-light"></i>
                <div>
                  <h5 class="modal-title fw-bold mb-0">
                    Cập Nhật Tiến Độ — {{ currentTicket?.tenPhong || ('Phòng #' + currentTicket?.maPhong) }}
                  </h5>
                  <small class="text-white-50">Phiếu buồng phòng #{{ currentTicket?.id }} | Tầng {{ currentTicket?.tang || '—' }}</small>
                </div>
              </div>
              <button
                type="button"
                class="btn-close btn-close-white"
                :disabled="isSaving"
                @click="closeUpdateModal"
                aria-label="Close"
              ></button>
            </div>

            <!-- Modal Body -->
            <div class="modal-body p-4">
              <!-- Cảnh báo lỗi Validation hoặc Conflict -->
              <div v-if="modalError" class="alert alert-danger rounded-3 mb-3 d-flex align-items-center gap-2" role="alert">
                <i class="bi bi-exclamation-octagon-fill fs-5"></i>
                <div class="small">{{ modalError }}</div>
              </div>

              <!-- Form cập nhật -->
              <form @submit.prevent="submitUpdate">
                <!-- Chọn trạng thái công việc mới -->
                <div class="mb-3">
                  <label class="form-label fw-bold text-navy small mb-2">
                    Trạng thái công việc <span class="text-danger">*</span>
                  </label>
                  <div class="row g-2">
                    <!-- Trạng thái 1: Đang làm -->
                    <div class="col-12 col-md-4">
                      <div
                        class="status-select-card p-3 rounded-3 border text-center cursor-pointer transition-all"
                        :class="{ 'selected-status border-primary bg-primary-subtle text-primary': updateForm.trangThai === 'Đang làm' }"
                        @click="setNewStatus('Đang làm')"
                      >
                        <i class="bi bi-arrow-repeat fs-4 d-block mb-1"></i>
                        <span class="fw-semibold d-block">Đang làm</span>
                        <small class="text-muted" style="font-size: 0.72rem;">Đang dọn phòng</small>
                      </div>
                    </div>

                    <!-- Trạng thái 2: Hoàn thành -->
                    <div class="col-12 col-md-4">
                      <div
                        class="status-select-card p-3 rounded-3 border text-center cursor-pointer transition-all"
                        :class="{ 'selected-status border-success bg-success-subtle text-success': updateForm.trangThai === 'Hoàn thành' }"
                        @click="setNewStatus('Hoàn thành')"
                      >
                        <i class="bi bi-check2-circle fs-4 d-block mb-1"></i>
                        <span class="fw-semibold d-block">Hoàn thành</span>
                        <small class="text-muted" style="font-size: 0.72rem;">Phòng sạch sẵn sàng</small>
                      </div>
                    </div>

                    <!-- Trạng thái 3: Báo hỏng / Cần bảo trì -->
                    <div class="col-12 col-md-4">
                      <div
                        class="status-select-card p-3 rounded-3 border text-center cursor-pointer transition-all"
                        :class="{ 'selected-status border-danger bg-danger-subtle text-danger': updateForm.trangThai === 'Báo hỏng' }"
                        @click="setNewStatus('Báo hỏng')"
                      >
                        <i class="bi bi-exclamation-octagon fs-4 d-block mb-1"></i>
                        <span class="fw-semibold d-block">Báo hỏng</span>
                        <small class="text-muted" style="font-size: 0.72rem;">Cần bảo trì sự cố</small>
                      </div>
                    </div>
                  </div>

                  <!-- Thông báo đồng bộ trạng thái phòng tương ứng -->
                  <div class="mt-2 p-2 rounded-3 bg-light d-flex align-items-center justify-content-between small">
                    <span class="text-muted">Trạng thái phòng sau khi lưu:</span>
                    <span class="badge" :class="getRoomBadgeClass(mappedRoomStatus)">
                      {{ mappedRoomStatus }}
                    </span>
                  </div>
                </div>

                <!-- Danh sách hạng mục công việc chi tiết (Checklist) -->
                <div v-if="updateForm.chiTiet && updateForm.chiTiet.length > 0" class="mb-3">
                  <div class="d-flex justify-content-between align-items-center mb-2">
                    <label class="form-label fw-bold text-navy small mb-0">
                      Hạng mục kiểm tra & công việc con:
                    </label>
                    <button
                      type="button"
                      class="btn btn-link btn-sm text-teal text-decoration-none p-0 small"
                      @click="markAllSubtasksComplete"
                    >
                      <i class="bi bi-check-all me-1"></i> Hoàn thành tất cả
                    </button>
                  </div>
                  <div class="subtasks-container border rounded-3 p-2 bg-light">
                    <div
                      v-for="(item, idx) in updateForm.chiTiet"
                      :key="item.id"
                      class="d-flex align-items-center justify-content-between p-2 mb-1 bg-white rounded-2 border-bottom"
                    >
                      <div class="form-check mb-0">
                        <input
                          :id="'subtask-' + item.id"
                          class="form-check-input"
                          type="checkbox"
                          :checked="item.trangThai === 'Hoàn thành'"
                          @change="toggleSubtask(idx)"
                        />
                        <label
                          :for="'subtask-' + item.id"
                          class="form-check-label small"
                          :class="{ 'text-decoration-line-through text-muted': item.trangThai === 'Hoàn thành' }"
                        >
                          {{ item.noiDungCongViec }}
                        </label>
                      </div>
                      <span
                        class="badge rounded-pill"
                        :class="item.trangThai === 'Hoàn thành' ? 'bg-success-subtle text-success' : 'bg-secondary-subtle text-secondary'"
                        style="font-size: 0.7rem;"
                      >
                        {{ item.trangThai || 'Chưa làm' }}
                      </span>
                    </div>
                  </div>
                </div>

                <!-- Ghi chú / Báo cáo sự cố -->
                <div class="mb-3">
                  <div class="d-flex justify-content-between align-items-center mb-1">
                    <label class="form-label fw-bold text-navy small mb-0">
                      {{ updateForm.trangThai === 'Báo hỏng' ? 'Mô tả sự cố hư hỏng (Bắt buộc)' : 'Báo cáo tình trạng / Ghi chú' }}
                      <span v-if="updateForm.trangThai === 'Báo hỏng'" class="text-danger">*</span>
                    </label>
                    <span
                      class="small"
                      :class="updateForm.ghiChu.length > 100 ? 'text-danger fw-bold' : 'text-muted'"
                    >
                      {{ updateForm.ghiChu.length }}/100 ký tự
                    </span>
                  </div>

                  <!-- Cảnh báo nếu chọn Báo hỏng mà chưa nhập mô tả -->
                  <div v-if="updateForm.trangThai === 'Báo hỏng'" class="alert alert-warning py-1.5 px-2.5 rounded-3 mb-2 small">
                    <i class="bi bi-info-circle-fill me-1"></i>
                    Khi chọn trạng thái <strong>Báo hỏng</strong>, bạn bắt buộc phải nhập mô tả chi tiết sự cố để chuyển giao cho bộ phận bảo trì (tối đa 100 ký tự).
                  </div>

                  <textarea
                    v-model="updateForm.ghiChu"
                    rows="3"
                    class="form-control form-control-sm"
                    :class="{ 'is-invalid': (updateForm.trangThai === 'Báo hỏng' && !updateForm.ghiChu.trim()) || updateForm.ghiChu.length > 100 }"
                    placeholder="Nhập ghi chú hoặc mô tả sự cố phát hiện trong phòng..."
                    maxlength="150"
                  ></textarea>
                  <div v-if="updateForm.ghiChu.length > 100" class="invalid-feedback">
                    Ghi chú không được vượt quá 100 ký tự.
                  </div>
                  <div v-else-if="updateForm.trangThai === 'Báo hỏng' && !updateForm.ghiChu.trim()" class="invalid-feedback">
                    Vui lòng nhập mô tả sự cố hoặc lý do cần bảo trì phòng.
                  </div>
                </div>

                <!-- Hộp xác nhận thao tác -->
                <div class="form-check mb-3 p-2 bg-light rounded-3 ms-0 ps-4">
                  <input
                    id="confirmCheck"
                    v-model="isConfirmed"
                    type="checkbox"
                    class="form-check-input"
                  />
                  <label for="confirmCheck" class="form-check-label small text-navy fw-semibold cursor-pointer">
                    Tôi xác nhận đã hoàn tất kiểm tra thực tế tại phòng trước khi cập nhật dữ liệu.
                  </label>
                </div>

                <!-- Footer buttons -->
                <div class="d-flex justify-content-end gap-2 pt-2 border-top">
                  <button
                    type="button"
                    class="btn btn-sm btn-outline-secondary rounded-3 px-3 py-2"
                    :disabled="isSaving"
                    @click="closeUpdateModal"
                  >
                    Hủy bỏ
                  </button>
                  <button
                    type="submit"
                    class="btn btn-sm btn-teal text-white rounded-3 px-4 py-2 fw-semibold"
                    :disabled="isSaving || !isFormValid"
                  >
                    <span v-if="isSaving" class="spinner-border spinner-border-sm me-1" role="status" aria-hidden="true"></span>
                    <i v-else class="bi bi-check-lg me-1"></i>
                    {{ isSaving ? 'Đang lưu cập nhật...' : 'Lưu Thay Đổi' }}
                  </button>
                </div>
              </form>
            </div>
          </div>
        </div>
      </div>

      <!-- 12. Modal: Xem Chi Tiết Phiếu Buồng Phòng (Read-only Detail Modal) -->
      <div
        v-if="showDetailModal"
        class="modal fade show d-block"
        tabindex="-1"
        style="background-color: rgba(0, 0, 0, 0.5);"
        role="dialog"
        aria-modal="true"
      >
        <div class="modal-dialog modal-dialog-centered modal-lg">
          <div class="modal-content border-0 shadow-lg rounded-4 overflow-hidden">
            <!-- Modal Header -->
            <div class="modal-header bg-navy text-white px-4 py-3">
              <div class="d-flex align-items-center gap-2">
                <i class="bi bi-file-earmark-text fs-5 text-teal-light"></i>
                <div>
                  <h5 class="modal-title fw-bold mb-0">
                    Chi Tiết Phiếu Buồng Phòng #{{ currentTicket?.id }}
                  </h5>
                  <small class="text-white-50">Phòng {{ currentTicket?.tenPhong || ('#' + currentTicket?.maPhong) }} | Tầng {{ currentTicket?.tang || '—' }}</small>
                </div>
              </div>
              <button
                type="button"
                class="btn-close btn-close-white"
                @click="closeDetailModal"
                aria-label="Close"
              ></button>
            </div>

            <!-- Modal Body -->
            <div class="modal-body p-4">
              <!-- Grid thông tin tổng hợp -->
              <div class="row g-3 mb-4">
                <div class="col-6 col-md-3">
                  <div class="p-2 rounded-3 bg-light">
                    <span class="text-muted small d-block">Tên phòng:</span>
                    <span class="fw-bold text-navy fs-6">{{ currentTicket?.tenPhong || '—' }}</span>
                  </div>
                </div>
                <div class="col-6 col-md-3">
                  <div class="p-2 rounded-3 bg-light">
                    <span class="text-muted small d-block">Tầng lầu:</span>
                    <span class="fw-bold text-navy fs-6">Tầng {{ currentTicket?.tang || '—' }}</span>
                  </div>
                </div>
                <div class="col-6 col-md-3">
                  <div class="p-2 rounded-3 bg-light">
                    <span class="text-muted small d-block">Trạng thái phiếu:</span>
                    <span class="badge rounded-pill" :class="getTicketBadgeClass(currentTicket?.trangThai)">
                      {{ currentTicket?.trangThai || '—' }}
                    </span>
                  </div>
                </div>
                <div class="col-6 col-md-3">
                  <div class="p-2 rounded-3 bg-light">
                    <span class="text-muted small d-block">Trạng thái phòng:</span>
                    <span class="badge rounded-pill" :class="getRoomBadgeClass(currentTicket?.trangThaiPhong)">
                      {{ currentTicket?.trangThaiPhong || '—' }}
                    </span>
                  </div>
                </div>
              </div>

              <!-- Nhân viên phụ trách & ngày tạo -->
              <div class="card border rounded-3 p-3 mb-3 bg-white">
                <div class="row g-2">
                  <div class="col-12 col-md-6">
                    <div class="d-flex align-items-center gap-2">
                      <div class="avatar-sm bg-teal-subtle text-teal rounded-circle d-flex align-items-center justify-content-center">
                        <i class="bi bi-person-fill"></i>
                      </div>
                      <div>
                        <div class="small text-muted">Nhân viên phụ trách:</div>
                        <div class="fw-bold text-navy">{{ currentTicket?.tenNhanVien || 'Chưa phân công' }}</div>
                        <small class="text-muted">Mã nhân viên: {{ currentTicket?.maNhanVien }}</small>
                      </div>
                    </div>
                  </div>
                  <div class="col-12 col-md-6">
                    <div class="small text-muted">Thời điểm khởi tạo:</div>
                    <div class="fw-semibold text-navy">{{ formatDate(currentTicket?.ngayTao || currentTicket?.created_at) }}</div>
                    <div class="small text-muted mt-1">Cập nhật gần nhất:</div>
                    <div class="fw-semibold text-navy">{{ formatDate(currentTicket?.updated_at) }}</div>
                  </div>
                </div>
              </div>

              <!-- Danh sách hạng mục công việc con -->
              <div class="mb-3">
                <h6 class="fw-bold text-navy mb-2 d-flex align-items-center justify-content-between">
                  <span>Hạng mục công việc chi tiết</span>
                  <span class="badge bg-light text-teal border">
                    {{ currentTicket?.chiTiet?.length || 0 }} hạng mục
                  </span>
                </h6>
                <div v-if="currentTicket?.chiTiet && currentTicket.chiTiet.length > 0" class="border rounded-3 p-2 bg-light">
                  <div
                    v-for="item in currentTicket.chiTiet"
                    :key="item.id"
                    class="d-flex align-items-center justify-content-between p-2 mb-1 bg-white rounded-2 border-bottom small"
                  >
                    <div class="d-flex align-items-center gap-2">
                      <i
                        class="bi"
                        :class="item.trangThai === 'Hoàn thành' ? 'bi-check-circle-fill text-success' : 'bi-circle text-muted'"
                      ></i>
                      <span :class="{ 'text-decoration-line-through text-muted': item.trangThai === 'Hoàn thành' }">
                        {{ item.noiDungCongViec }}
                      </span>
                    </div>
                    <span
                      class="badge rounded-pill"
                      :class="item.trangThai === 'Hoàn thành' ? 'bg-success-subtle text-success' : 'bg-secondary-subtle text-secondary'"
                    >
                      {{ item.trangThai || 'Chưa làm' }}
                    </span>
                  </div>
                </div>
                <div v-else class="text-muted small p-3 bg-light rounded-3 text-center">
                  Không có hạng mục công việc con nào được định nghĩa trong phiếu này.
                </div>
              </div>

              <!-- Ghi chú / Báo cáo sự cố -->
              <div class="mb-2">
                <h6 class="fw-bold text-navy mb-2">Ghi chú & Báo cáo tình trạng</h6>
                <div class="p-3 rounded-3 small" :class="currentTicket?.trangThai === 'Báo hỏng' ? 'bg-danger-subtle text-danger-emphasis border border-danger-subtle' : 'bg-light text-navy'">
                  <div v-if="currentTicket?.trangThai === 'Báo hỏng'" class="fw-bold mb-1 d-flex align-items-center gap-1 text-danger">
                    <i class="bi bi-exclamation-triangle-fill"></i>
                    BÁO CÁO SỰ CỐ / CẦN BẢO TRÌ PHÒNG:
                  </div>
                  <div class="text-break">{{ currentTicket?.ghiChu || 'Không có ghi chú nào.' }}</div>
                </div>
              </div>
            </div>

            <!-- Modal Footer -->
            <div class="modal-footer bg-light px-4 py-2.5">
              <button type="button" class="btn btn-sm btn-outline-secondary rounded-3 px-3" @click="closeDetailModal">
                Đóng
              </button>
              <button
                v-if="isHousekeeper"
                type="button"
                class="btn btn-sm btn-teal text-white rounded-3 px-3 fw-semibold"
                @click="switchToUpdateModal"
              >
                <i class="bi bi-pencil-square me-1"></i> Cập nhật phiếu này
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

// 1. Trạng thái cơ bản & Người dùng hiện tại
const isLoading = ref(false)
const isSaving = ref(false)
const tickets = ref([])
const currentUser = ref({})
const alertMessage = ref('')
const alertType = ref('success')
const viewMode = ref('card') // 'card' hoặc 'table'

// 2. Bộ lọc & Tìm kiếm
const searchQuery = ref('')
const filterStatus = ref('')
const filterFloor = ref('')
const filterRoom = ref('')
const filterStaff = ref('')

// 3. Modals & Forms
const showUpdateModal = ref(false)
const showDetailModal = ref(false)
const currentTicket = ref(null)
const isConfirmed = ref(false)
const modalError = ref('')

const updateForm = reactive({
  trangThai: 'Đang làm',
  ghiChu: '',
  trangThaiHienTai: '',
  chiTiet: [],
})

// 4. Phân quyền người dùng hiện tại
const isHousekeeper = computed(() => {
  const role = (currentUser.value?.vaiTro || '').toLowerCase().trim()
  return role === 'buồng phòng' || role === 'housekeeping'
})

// 5. Thống kê số liệu phiếu
const statTotal = computed(() => tickets.value.length)
const statInProgress = computed(() => tickets.value.filter((t) => t.trangThai === 'Đang làm').length)
const statCompleted = computed(() => tickets.value.filter((t) => t.trangThai === 'Hoàn thành').length)
const statIncident = computed(() => tickets.value.filter((t) => t.trangThai === 'Báo hỏng').length)

// 6. Ánh xạ trạng thái phòng theo nghiệp vụ BR01.7 / BR07.2
const mappedRoomStatus = computed(() => {
  if (updateForm.trangThai === 'Đang làm') return 'Đang dọn dẹp'
  if (updateForm.trangThai === 'Hoàn thành') return 'Sẵn sàng'
  if (updateForm.trangThai === 'Báo hỏng') return 'Bảo trì'
  return 'Đang dọn dẹp'
})

// 7. Kiểm tra tính hợp lệ của Form cập nhật
const isFormValid = computed(() => {
  if (!updateForm.trangThai) return false
  if (updateForm.ghiChu.length > 100) return false
  if (updateForm.trangThai === 'Báo hỏng' && !updateForm.ghiChu.trim()) return false
  if (!isConfirmed.value) return false
  return true
})

// 8. Danh sách lọc dữ liệu cục bộ phía Client
const filteredTickets = computed(() => {
  return tickets.value.filter((t) => {
    // Lọc theo từ khóa tìm kiếm
    if (searchQuery.value) {
      const q = searchQuery.value.toLowerCase().trim()
      const roomMatch = (t.tenPhong || '').toLowerCase().includes(q)
      const staffMatch = (t.tenNhanVien || '').toLowerCase().includes(q)
      const noteMatch = (t.ghiChu || '').toLowerCase().includes(q)
      const idMatch = String(t.id).includes(q)
      if (!roomMatch && !staffMatch && !noteMatch && !idMatch) return false
    }

    // Lọc theo Trạng thái
    if (filterStatus.value && t.trangThai !== filterStatus.value) {
      return false
    }

    // Lọc theo Tầng
    if (filterFloor.value && Number(t.tang) !== Number(filterFloor.value)) {
      return false
    }

    // Lọc theo Phòng
    if (filterRoom.value) {
      const r = filterRoom.value.toLowerCase().trim()
      const roomMatch = (t.tenPhong || '').toLowerCase().includes(r) || String(t.maPhong) === r
      if (!roomMatch) return false
    }

    // Lọc theo Nhân viên
    if (filterStaff.value && Number(t.maNhanVien) !== Number(filterStaff.value)) {
      return false
    }

    return true
  })
})

// 9. Lấy Token từ localStorage
const getAuthHeaders = () => {
  const token = localStorage.getItem('access_token')
  return {
    headers: {
      Authorization: `Bearer ${token}`,
      Accept: 'application/json',
      'Content-Type': 'application/json',
    },
  }
}

// 10. Tải danh sách phiếu buồng phòng từ Backend API
const fetchTickets = async () => {
  isLoading.value = true
  alertMessage.value = ''

  try {
    const params = {}
    if (filterStatus.value) params.trangThai = filterStatus.value
    if (!isHousekeeper.value) {
      if (filterFloor.value) params.tang = filterFloor.value
      if (filterRoom.value) params.maPhong = filterRoom.value
      if (filterStaff.value) params.maNhanVien = filterStaff.value
    }

    const response = await axios.get('/api/v1/housekeeping-tickets', {
      ...getAuthHeaders(),
      params,
    })

    if (response.data && response.data.success) {
      tickets.value = response.data.data || []
    } else {
      tickets.value = []
    }
  } catch (error) {
    handleApiError(error, 'Không thể tải danh sách phiếu buồng phòng.')
  } finally {
    isLoading.value = false
  }
}

// 11. Xử lý mở Modal Cập nhật
const openUpdateModal = (ticket) => {
  currentTicket.value = ticket
  modalError.value = ''
  isConfirmed.value = false

  updateForm.trangThai = ticket.trangThai || 'Đang làm'
  updateForm.ghiChu = ticket.ghiChu || ''
  updateForm.trangThaiHienTai = ticket.trangThai || 'Đang làm'
  updateForm.chiTiet = ticket.chiTiet
    ? ticket.chiTiet.map((ct) => ({
        id: ct.id,
        noiDungCongViec: ct.noiDungCongViec,
        trangThai: ct.trangThai || 'Chưa làm',
        ghiChu: ct.ghiChu || '',
      }))
    : []

  showUpdateModal.value = true
}

const closeUpdateModal = () => {
  if (isSaving.value) return
  showUpdateModal.value = false
  currentTicket.value = null
  modalError.value = ''
  isConfirmed.value = false
}

// 12. Xử lý mở Modal Xem chi tiết
const openDetailModal = (ticket) => {
  currentTicket.value = ticket
  showDetailModal.value = true
}

const closeDetailModal = () => {
  showDetailModal.value = false
  currentTicket.value = null
}

const switchToUpdateModal = () => {
  const ticket = currentTicket.value
  closeDetailModal()
  if (ticket) openUpdateModal(ticket)
}

// 13. Thao tác Form cập nhật
const setNewStatus = (status) => {
  updateForm.trangThai = status
  // Nếu chuyển sang Hoàn thành, tự động đánh dấu các việc con nếu chưa làm
  if (status === 'Hoàn thành' && updateForm.chiTiet) {
    updateForm.chiTiet.forEach((ct) => {
      ct.trangThai = 'Hoàn thành'
    })
  }
}

const toggleSubtask = (index) => {
  const item = updateForm.chiTiet[index]
  if (item) {
    item.trangThai = item.trangThai === 'Hoàn thành' ? 'Chưa làm' : 'Hoàn thành'
  }
}

const markAllSubtasksComplete = () => {
  if (updateForm.chiTiet) {
    updateForm.chiTiet.forEach((ct) => {
      ct.trangThai = 'Hoàn thành'
    })
  }
}

// 14. Gửi dữ liệu cập nhật tới Backend API (PUT /api/v1/housekeeping-tickets/{id})
const submitUpdate = async () => {
  if (!currentTicket.value) return
  if (!isFormValid.value) return

  isSaving.value = true
  modalError.value = ''

  try {
    const payload = {
      trangThai: updateForm.trangThai,
      ghiChu: updateForm.ghiChu.trim(),
      trangThaiHienTai: updateForm.trangThaiHienTai,
      chiTiet: updateForm.chiTiet.map((ct) => ({
        id: ct.id,
        trangThai: ct.trangThai,
        ghiChu: ct.ghiChu,
      })),
    }

    const response = await axios.put(
      `/api/v1/housekeeping-tickets/${currentTicket.value.id}`,
      payload,
      getAuthHeaders()
    )

    if (response.data && response.data.success) {
      showToast(response.data.message || 'Cập nhật tiến độ buồng phòng thành công.', 'success')
      closeUpdateModal()
      // Tải lại danh sách mới nhất để đồng bộ trạng thái phòng
      await fetchTickets()
    }
  } catch (error) {
    if (error.response) {
      const status = error.response.status
      const data = error.response.data

      // Xử lý xung đột dữ liệu 409 Conflict
      if (status === 409) {
        modalError.value =
          data.message ||
          'Xung đột dữ liệu: Trạng thái công việc buồng phòng đã bị thay đổi bởi người khác hoặc đã hoàn thành. Hệ thống đang tải lại trạng thái mới nhất!'
        showToast(modalError.value, 'warning')
        // Tự động làm mới danh sách
        setTimeout(async () => {
          closeUpdateModal()
          await fetchTickets()
        }, 1500)
        return
      }

      // Xử lý lỗi validation 422
      if (status === 422) {
        if (data.errors) {
          const firstErrKey = Object.keys(data.errors)[0]
          modalError.value = data.errors[firstErrKey][0] || data.message
        } else {
          modalError.value = data.message || 'Dữ liệu gửi lên không hợp lệ.'
        }
        return
      }

      // Xử lý quyền hạn 403
      if (status === 403) {
        modalError.value = data.message || 'Bạn không có quyền cập nhật tiến độ công việc này.'
        return
      }

      // Xử lý không tìm thấy 404
      if (status === 404) {
        modalError.value = data.message || 'Không tìm thấy phiếu buồng phòng.'
        return
      }
    }

    modalError.value = 'Lỗi hệ thống khi cập nhật tiến độ buồng phòng. Vui lòng thử lại.'
  } finally {
    isSaving.value = false
  }
}

// 15. Tiện ích Helper
const getCompletedSubtaskCount = (items) => {
  if (!items || !items.length) return 0
  return items.filter((i) => i.trangThai === 'Hoàn thành').length
}

const getSubtaskPercentage = (items) => {
  if (!items || !items.length) return 0
  const count = getCompletedSubtaskCount(items)
  return Math.round((count / items.length) * 100)
}

const getTicketBadgeClass = (status) => {
  switch (status) {
    case 'Đang làm':
    case 'Đang dọn phòng':
    case 'Đang dọn dẹp':
      return 'bg-warning-subtle text-warning-emphasis border border-warning-subtle'
    case 'Hoàn thành':
    case 'Đã hoàn thành':
      return 'bg-success-subtle text-success border border-success-subtle'
    case 'Báo hỏng':
    case 'Cần bảo trì':
    case 'Bảo trì':
      return 'bg-danger-subtle text-danger border border-danger-subtle'
    default:
      return 'bg-secondary-subtle text-secondary'
  }
}

const getTicketIconClass = (status) => {
  switch (status) {
    case 'Đang làm':
      return 'bi-arrow-repeat'
    case 'Hoàn thành':
      return 'bi-check-circle-fill'
    case 'Báo hỏng':
      return 'bi-exclamation-octagon-fill'
    default:
      return 'bi-info-circle'
  }
}

const getRoomBadgeClass = (status) => {
  switch (status) {
    case 'Sẵn sàng':
      return 'bg-success text-white'
    case 'Đang dọn dẹp':
      return 'bg-warning text-dark'
    case 'Bảo trì':
      return 'bg-danger text-white'
    case 'Có khách':
      return 'bg-info text-dark'
    default:
      return 'bg-secondary text-white'
  }
}

const formatDate = (dateStr) => {
  if (!dateStr) return '—'
  try {
    const d = new Date(dateStr)
    if (isNaN(d.getTime())) return dateStr
    return d.toLocaleString('vi-VN', {
      hour: '2-digit',
      minute: '2-digit',
      day: '2-digit',
      month: '2-digit',
      year: 'numeric',
    })
  } catch {
    return dateStr
  }
}

const resetFilters = () => {
  searchQuery.value = ''
  filterStatus.value = ''
  filterFloor.value = ''
  filterRoom.value = ''
  filterStaff.value = ''
  fetchTickets()
}

const showToast = (msg, type = 'success') => {
  alertMessage.value = msg
  alertType.value = type
  window.scrollTo({ top: 0, behavior: 'smooth' })
  setTimeout(() => {
    if (alertMessage.value === msg) {
      alertMessage.value = ''
    }
  }, 4000)
}

const handleApiError = (error, defaultMsg) => {
  if (error.response) {
    const status = error.response.status
    if (status === 401) {
      showToast('Phiên làm việc đã hết hạn. Vui lòng đăng nhập lại.', 'warning')
      setTimeout(() => router.push('/dang-nhap'), 1500)
      return
    }
    if (status === 403) {
      showToast('Bạn không có quyền truy cập dữ liệu buồng phòng.', 'danger')
      return
    }
    showToast(error.response.data?.message || defaultMsg, 'danger')
  } else {
    showToast('Lỗi kết nối máy chủ. Vui lòng kiểm tra lại mạng.', 'danger')
  }
}

// 16. Chuyển đổi tài khoản nhanh phục vụ kiểm thử (Quick-Test Role Switcher)
const quickSwitchUser = async (username, password, expectedRole) => {
  isLoading.value = true
  alertMessage.value = ''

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

      // Tải lại danh sách tương ứng với tài khoản mới
      await fetchTickets()
    }
  } catch (err) {
    showToast(err.response?.data?.message || 'Không thể chuyển đổi tài khoản.', 'danger')
  } finally {
    isLoading.value = false
  }
}

// Khởi chạy khi component được mount
onMounted(() => {
  try {
    currentUser.value = JSON.parse(localStorage.getItem('user') || '{}')
  } catch {
    currentUser.value = {}
  }
  fetchTickets()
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

.text-teal-light {
  color: #2dd4bf !important;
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

.btn-outline-navy {
  color: #1e3a5f;
  border-color: #1e3a5f;
}

.btn-outline-navy:hover {
  background-color: #1e3a5f;
  color: #ffffff;
}

/* Icons & Wrappers */
.header-icon-box {
  width: 54px;
  height: 54px;
}

.stat-icon-wrapper {
  width: 36px;
  height: 36px;
  display: flex;
  align-items: center;
  justify-content: center;
  font-size: 1.15rem;
}

.avatar-sm {
  width: 40px;
  height: 40px;
}

.spin-icon {
  animation: spin 1s linear infinite;
}

@keyframes spin {
  100% {
    transform: rotate(360deg);
  }
}

.cursor-pointer {
  cursor: pointer;
}

.transition-all {
  transition: all 0.2s ease-in-out;
}

.room-ticket-card:hover {
  transform: translateY(-2px);
  box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.08) !important;
}

.status-select-card {
  border-width: 2px !important;
}

.status-select-card:hover {
  border-color: #0f766e !important;
  background-color: #f0fdfa;
}

.subtasks-container {
  max-height: 220px;
  overflow-y: auto;
}
</style>

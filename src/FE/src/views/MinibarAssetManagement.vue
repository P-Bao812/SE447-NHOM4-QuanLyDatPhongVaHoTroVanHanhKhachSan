<template>
  <div class="minibar-asset-page py-4">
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
            Quản lý Minibar & Tài sản phòng (UC24)
          </li>
        </ol>
      </nav>

      <!-- 2. Page Header -->
      <div class="row align-items-center mb-4 g-3">
        <div class="col-lg-8">
          <div class="d-flex align-items-center gap-3">
            <div class="header-icon-box bg-teal-subtle text-teal rounded-3 d-flex align-items-center justify-content-center">
              <i class="bi bi-box-seam-fill fs-3"></i>
            </div>
            <div>
              <h2 class="fw-bold text-navy mb-1">Quản Lý Minibar & Sự Cố Tài Sản</h2>
              <p class="text-muted mb-0 small">
                Ghi nhận số lượng minibar tiêu thụ, hư hỏng/mất mát tài sản phòng lưu trú, bảo toàn đơn giá và đồng bộ hóa đơn nguyên tử (UC24).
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
                <i :class="isAuthorizedStaff ? 'bi bi-shield-check me-1' : 'bi bi-shield-x me-1'"></i>
                {{ currentUser.vaiTro || 'Chưa đăng nhập' }}
              </span>
              <span class="small fw-semibold text-navy">
                {{ currentUser.hoTen || currentUser.tenDangNhap || 'Khách' }}
              </span>
            </div>
            <span class="text-muted small" style="font-size: 0.75rem;">
              {{ isAuthorizedStaff ? 'Chế độ nhân viên: Buồng phòng / Lễ tân / Quản lý' : 'Tài khoản không đủ quyền ghi nhận (403)' }}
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
                <i class="bi bi-lightning-charge-fill me-1 text-warning"></i> Quick-Test UC24
              </span>
              <span class="small text-muted">Chuyển vai trò kiểm thử:</span>
              <button
                type="button"
                class="btn btn-sm btn-outline-secondary rounded-3"
                :class="{ 'btn-secondary text-white': currentUser.tenDangNhap === 'buongphong01' }"
                :disabled="isLoading || isSavingMinibar || isSavingAsset"
                @click="quickSwitchUser('buongphong01', 'Password@123', 'Buồng phòng')"
              >
                <i class="bi bi-person-workspace me-1"></i> Buồng phòng (buongphong01)
              </button>
              <button
                type="button"
                class="btn btn-sm btn-outline-secondary rounded-3"
                :class="{ 'btn-secondary text-white': currentUser.tenDangNhap === 'letan01' }"
                :disabled="isLoading || isSavingMinibar || isSavingAsset"
                @click="quickSwitchUser('letan01', '123456', 'Lễ tân')"
              >
                <i class="bi bi-person-badge me-1"></i> Lễ tân (letan01)
              </button>
              <button
                type="button"
                class="btn btn-sm btn-outline-secondary rounded-3"
                :class="{ 'btn-secondary text-white': currentUser.tenDangNhap === 'admin' }"
                :disabled="isLoading || isSavingMinibar || isSavingAsset"
                @click="quickSwitchUser('admin', '123456', 'Quản lý')"
              >
                <i class="bi bi-shield-lock me-1"></i> Quản lý (admin)
              </button>
              <button
                type="button"
                class="btn btn-sm btn-outline-danger rounded-3"
                :class="{ 'btn-danger text-white': currentUser.tenDangNhap === 'khachhang01' }"
                :disabled="isLoading || isSavingMinibar || isSavingAsset"
                @click="quickSwitchUser('khachhang01', '123456', 'Khách hàng')"
                title="Kiểm thử lỗi 403 Forbidden khi Khách hàng ghi nhận"
              >
                <i class="bi bi-person-x me-1"></i> Khách hàng (Thử 403)
              </button>
              <button
                type="button"
                class="btn btn-sm btn-outline-warning rounded-3"
                :disabled="isLoading || isSavingMinibar || isSavingAsset"
                @click="simulateUnauthenticated"
                title="Xóa token để kiểm thử phản hồi 401 Unauthorized"
              >
                <i class="bi bi-key me-1"></i> Xóa Token (Thử 401)
              </button>
            </div>

            <div class="d-flex align-items-center gap-2">
              <router-link
                v-if="isManagerOrAdmin"
                to="/admin/minibar-assets"
                class="btn btn-sm btn-teal text-white rounded-3 d-flex align-items-center gap-1 fw-semibold"
              >
                <i class="bi bi-sliders"></i> Quản trị Danh mục
              </router-link>
              <button
                type="button"
                class="btn btn-sm btn-outline-navy rounded-3 d-flex align-items-center gap-1"
                @click="refreshAllData"
                :disabled="isLoading || isSavingMinibar || isSavingAsset"
              >
                <i class="bi bi-arrow-clockwise" :class="{ 'spin-icon': isLoading }"></i> Làm mới dữ liệu
              </button>
            </div>
          </div>
        </div>
      </div>

      <!-- 4. Thông báo Toast / Alert Banner -->
      <div v-if="successMessage" class="alert alert-success alert-dismissible fade show rounded-4 shadow-sm border-0 d-flex align-items-center gap-2 mb-4" role="alert">
        <i class="bi bi-check-circle-fill fs-5 text-success"></i>
        <div class="flex-grow-1">
          <strong>Thành công!</strong> {{ successMessage }}
        </div>
        <button type="button" class="btn-close" @click="successMessage = ''" aria-label="Close"></button>
      </div>

      <div v-if="errorMessage" class="alert alert-danger alert-dismissible fade show rounded-4 shadow-sm border-0 d-flex align-items-start gap-2 mb-4" role="alert">
        <i class="bi bi-exclamation-triangle-fill fs-5 text-danger mt-1"></i>
        <div class="flex-grow-1">
          <div class="fw-bold">Đã có lỗi xảy ra!</div>
          <div>{{ errorMessage }}</div>
          <ul v-if="validationErrorList.length > 0" class="mb-0 mt-2 ps-3 small">
            <li v-for="(err, idx) in validationErrorList" :key="idx">{{ err }}</li>
          </ul>
        </div>
        <button type="button" class="btn-close" @click="errorMessage = ''; validationErrorList = []" aria-label="Close"></button>
      </div>

      <div v-if="conflictWarning" class="alert alert-warning alert-dismissible fade show rounded-4 shadow-sm border-0 d-flex align-items-center gap-2 mb-4" role="alert">
        <i class="bi bi-exclamation-diamond-fill fs-5 text-warning"></i>
        <div class="flex-grow-1">
          <strong>Lưu ý nghiệp vụ (409 Conflict):</strong> {{ conflictWarning }}
        </div>
        <button type="button" class="btn-close" @click="conflictWarning = ''" aria-label="Close"></button>
      </div>

      <!-- 5. Thống kê tổng quan (Metrics Cards) -->
      <div class="row g-3 mb-4">
        <div class="col-6 col-md-3">
          <div class="card border-0 shadow-sm rounded-4 h-100 metric-card bg-white">
            <div class="card-body p-3 d-flex align-items-center justify-content-between">
              <div>
                <small class="text-muted fw-semibold d-block">Phòng Đang Lưu Trú</small>
                <h3 class="fw-bold text-navy mb-0 mt-1">{{ activeStays.length }}</h3>
              </div>
              <div class="metric-icon bg-primary-subtle text-primary rounded-3 d-flex align-items-center justify-content-center">
                <i class="bi bi-door-open-fill fs-4"></i>
              </div>
            </div>
          </div>
        </div>

        <div class="col-6 col-md-3">
          <div class="card border-0 shadow-sm rounded-4 h-100 metric-card bg-white">
            <div class="card-body p-3 d-flex align-items-center justify-content-between">
              <div>
                <small class="text-muted fw-semibold d-block">Danh Mục Minibar</small>
                <h3 class="fw-bold text-teal mb-0 mt-1">{{ minibarProducts.length }}</h3>
              </div>
              <div class="metric-icon bg-teal-subtle text-teal rounded-3 d-flex align-items-center justify-content-center">
                <i class="bi bi-cup-straw fs-4"></i>
              </div>
            </div>
          </div>
        </div>

        <div class="col-6 col-md-3">
          <div class="card border-0 shadow-sm rounded-4 h-100 metric-card bg-white">
            <div class="card-body p-3 d-flex align-items-center justify-content-between">
              <div>
                <small class="text-muted fw-semibold d-block">Phát Sinh Minibar</small>
                <h3 class="fw-bold text-warning-emphasis mb-0 mt-1">{{ minibarHistoryTotal }}</h3>
              </div>
              <div class="metric-icon bg-warning-subtle text-warning-emphasis rounded-3 d-flex align-items-center justify-content-center">
                <i class="bi bi-receipt-cutoff fs-4"></i>
              </div>
            </div>
          </div>
        </div>

        <div class="col-6 col-md-3">
          <div class="card border-0 shadow-sm rounded-4 h-100 metric-card bg-white">
            <div class="card-body p-3 d-flex align-items-center justify-content-between">
              <div>
                <small class="text-muted fw-semibold d-block">Sự Cố Tài Sản</small>
                <h3 class="fw-bold text-danger mb-0 mt-1">{{ assetIncidentsHistoryTotal }}</h3>
              </div>
              <div class="metric-icon bg-danger-subtle text-danger rounded-3 d-flex align-items-center justify-content-center">
                <i class="bi bi-tools fs-4"></i>
              </div>
            </div>
          </div>
        </div>
      </div>

      <!-- 6. Main Navigation Tabs -->
      <ul class="nav nav-pills custom-nav-pills mb-4 p-1.5 bg-white rounded-4 shadow-sm border">
        <li class="nav-item">
          <button
            class="nav-link rounded-3 fw-semibold d-flex align-items-center gap-2"
            :class="{ active: currentMainTab === 'recording' }"
            @click="currentMainTab = 'recording'"
          >
            <i class="bi bi-pencil-square"></i> Ghi Nhận Phát Sinh Theo Phòng
            <span class="badge bg-secondary-subtle text-secondary rounded-pill" v-if="activeStays.length > 0">
              {{ activeStays.length }} phòng
            </span>
          </button>
        </li>
        <li class="nav-item">
          <button
            class="nav-link rounded-3 fw-semibold d-flex align-items-center gap-2"
            :class="{ active: currentMainTab === 'history' }"
            @click="currentMainTab = 'history'; fetchHistoryData()"
          >
            <i class="bi bi-clock-history"></i> Lịch Sử Phát Sinh & Tra Cứu
          </button>
        </li>
      </ul>

      <!-- ====================== TAB 1: GHI NHẬN THEO PHÒNG ====================== -->
      <div v-if="currentMainTab === 'recording'">
        <div class="row g-4">
          <!-- Cột bên trái: Danh sách phòng đang lưu trú -->
          <div class="col-lg-4 col-xl-4">
            <div class="card border-0 shadow-sm rounded-4 h-100 bg-white">
              <div class="card-header bg-white border-0 pt-3 pb-2 px-3">
                <div class="d-flex align-items-center justify-content-between mb-2">
                  <h6 class="fw-bold text-navy mb-0 d-flex align-items-center gap-2">
                    <i class="bi bi-door-open text-teal"></i> Phòng Đang Hoạt Động
                  </h6>
                  <span class="badge bg-light text-muted border">
                    {{ filteredActiveStays.length }} / {{ activeStays.length }}
                  </span>
                </div>
                <!-- Thanh tìm kiếm phòng -->
                <div class="input-group input-group-sm">
                  <span class="input-group-text bg-light border-end-0">
                    <i class="bi bi-search text-muted"></i>
                  </span>
                  <input
                    type="text"
                    class="form-control bg-light border-start-0"
                    placeholder="Tìm số phòng, tên khách, SĐT..."
                    v-model="roomSearchQuery"
                  />
                  <button
                    v-if="roomSearchQuery"
                    class="btn btn-outline-secondary border-start-0"
                    type="button"
                    @click="roomSearchQuery = ''"
                  >
                    <i class="bi bi-x"></i>
                  </button>
                </div>
              </div>

              <div class="card-body p-2 stay-list-container">
                <!-- Loading state -->
                <div v-if="isLoading" class="text-center py-5">
                  <div class="spinner-border text-teal spinner-border-sm mb-2" role="status"></div>
                  <div class="small text-muted">Đang tải danh sách phòng lưu trú...</div>
                </div>

                <!-- Empty state -->
                <div v-else-if="filteredActiveStays.length === 0" class="text-center py-5 px-3">
                  <div class="empty-icon-box mx-auto mb-3 text-muted">
                    <i class="bi bi-door-closed fs-1"></i>
                  </div>
                  <h6 class="text-navy fw-semibold">Không có phòng lưu trú</h6>
                  <p class="text-muted small mb-0">
                    {{ roomSearchQuery ? 'Không tìm thấy phòng khớp với từ khóa tìm kiếm.' : 'Hiện tại chưa có đợt lưu trú nào đang hoạt động trong khách sạn.' }}
                  </p>
                </div>

                <!-- Danh sách card phòng -->
                <div v-else class="d-flex flex-column gap-2">
                  <div
                    v-for="stay in filteredActiveStays"
                    :key="stay.id"
                    class="p-3 rounded-3 border stay-item transition-all cursor-pointer"
                    :class="{
                      'active-stay-card border-teal bg-teal-subtle': selectedStay?.id === stay.id,
                      'hover-bg-light bg-white': selectedStay?.id !== stay.id
                    }"
                    @click="selectStay(stay)"
                  >
                    <div class="d-flex align-items-center justify-content-between mb-1">
                      <div class="d-flex align-items-center gap-2">
                        <span class="badge bg-navy text-white fw-bold px-2 py-1">
                          {{ stay.phong?.tenPhong || ('Phòng #' + (stay.phong?.id || stay.id)) }}
                        </span>
                        <span class="badge bg-light text-muted border small" v-if="stay.phong?.tang">
                          Tầng {{ stay.phong.tang }}
                        </span>
                      </div>
                      <span class="badge bg-success-subtle text-success border border-success-subtle small">
                        {{ stay.trangThai }}
                      </span>
                    </div>

                    <div class="small text-navy fw-semibold text-truncate mb-1">
                      <i class="bi bi-person me-1 text-muted"></i>
                      {{ stay.khachHang?.hoTen || 'Khách vãng lai' }}
                      <span class="text-muted fw-normal" v-if="stay.khachHang?.soDienThoai">
                        ({{ stay.khachHang.soDienThoai }})
                      </span>
                    </div>

                    <div class="d-flex align-items-center justify-content-between small text-muted mt-2 pt-2 border-top">
                      <span>Mã HĐ: #{{ stay.hoaDon?.id || '---' }}</span>
                      <span class="fw-bold text-teal">
                        {{ formatCurrency(stay.hoaDon?.tongTien || 0) }}
                      </span>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>

          <!-- Cột bên phải: Workspace phòng được chọn -->
          <div class="col-lg-8 col-xl-8">
            <!-- Nếu chưa chọn phòng -->
            <div v-if="!selectedStay" class="card border-0 shadow-sm rounded-4 p-5 text-center bg-white h-100 d-flex align-items-center justify-content-center">
              <div class="empty-icon-box text-teal bg-teal-subtle rounded-circle p-4 mb-3">
                <i class="bi bi-arrow-left-circle fs-1"></i>
              </div>
              <h5 class="fw-bold text-navy">Chọn một phòng để thao tác</h5>
              <p class="text-muted small max-w-400 mb-0">
                Vui lòng chọn một phòng đang lưu trú từ danh sách bên trái để ghi nhận sử dụng sản phẩm minibar hoặc báo cáo sự cố hư hỏng/mất mát tài sản.
              </p>
            </div>

            <!-- Khi đã chọn phòng -->
            <div v-else class="card border-0 shadow-sm rounded-4 bg-white overflow-hidden">
              <!-- Header thông tin phòng đã chọn -->
              <div class="card-header bg-navy text-white p-3 border-0">
                <div class="d-flex flex-wrap align-items-center justify-content-between gap-3">
                  <div>
                    <div class="d-flex align-items-center gap-2 mb-1">
                      <h4 class="fw-bold mb-0 text-white">
                        {{ selectedStay.phong?.tenPhong || ('Phòng #' + selectedStay.phong?.id) }}
                      </h4>
                      <span class="badge bg-teal text-white">
                        {{ selectedStay.phong?.loaiPhong?.tenLoai || 'Phòng tiêu chuẩn' }}
                      </span>
                      <span class="badge bg-info-subtle text-info-emphasis border border-info-subtle">
                        Mã lưu trú: #{{ selectedStay.id }}
                      </span>
                    </div>
                    <div class="small text-light opacity-75">
                      <span class="me-3"><i class="bi bi-person me-1"></i>Khách: <strong>{{ selectedStay.khachHang?.hoTen || 'Khách vãng lai' }}</strong></span>
                      <span v-if="selectedStay.khachHang?.soDienThoai" class="me-3"><i class="bi bi-telephone me-1"></i>{{ selectedStay.khachHang.soDienThoai }}</span>
                      <span><i class="bi bi-clock me-1"></i>Nhận: {{ formatDateTime(selectedStay.thoiGianNhan) }}</span>
                    </div>
                  </div>

                  <div class="text-lg-end bg-white bg-opacity-10 rounded-3 p-2 px-3">
                    <small class="text-white-50 d-block">Hóa đơn hiện tại (#{{ selectedStay.hoaDon?.id || '---' }})</small>
                    <span class="fs-5 fw-bold text-warning">
                      {{ formatCurrency(selectedStay.hoaDon?.tongTien || 0) }}
                    </span>
                    <span class="badge ms-2" :class="selectedStay.hoaDon?.trangThai === 'Đã thanh toán' ? 'bg-danger' : 'bg-success'">
                      {{ selectedStay.hoaDon?.trangThai || 'Chưa thanh toán' }}
                    </span>
                  </div>
                </div>
              </div>

              <!-- Cảnh báo nếu hóa đơn đã thanh toán -->
              <div v-if="selectedStay.hoaDon?.trangThai === 'Đã thanh toán'" class="alert alert-danger m-3 mb-0 rounded-3 d-flex align-items-center gap-2">
                <i class="bi bi-slash-circle fs-5"></i>
                <div class="small">
                  <strong>Khóa ghi nhận:</strong> Hóa đơn của đợt lưu trú này đã ở trạng thái <em>Đã thanh toán</em>. Hệ thống không cho phép cộng thêm bất kỳ chi phí minibar hay bồi thường tài sản nào theo quy tắc toàn vẹn hóa đơn (BR07.4).
                </div>
              </div>

              <!-- Tabs chức năng của phòng đã chọn -->
              <div class="p-3 border-bottom bg-light">
                <ul class="nav nav-tabs border-0 gap-2">
                  <li class="nav-item">
                    <button
                      class="nav-link rounded-3 fw-semibold px-3 py-2 border-0"
                      :class="{ 'active bg-white text-navy shadow-sm': roomWorkTab === 'minibar', 'text-muted': roomWorkTab !== 'minibar' }"
                      @click="roomWorkTab = 'minibar'"
                    >
                      <i class="bi bi-cup-straw text-teal me-1"></i> 1. Tiêu Thụ Minibar
                      <span class="badge bg-teal text-white rounded-pill ms-1" v-if="minibarSummary.totalItems > 0">
                        {{ minibarSummary.totalItems }}
                      </span>
                    </button>
                  </li>
                  <li class="nav-item">
                    <button
                      class="nav-link rounded-3 fw-semibold px-3 py-2 border-0"
                      :class="{ 'active bg-white text-navy shadow-sm': roomWorkTab === 'asset', 'text-muted': roomWorkTab !== 'asset' }"
                      @click="roomWorkTab = 'asset'"
                    >
                      <i class="bi bi-tools text-danger me-1"></i> 2. Sự Cố Hư Hỏng / Mất Mát
                      <span class="badge bg-light text-muted border rounded-pill ms-1">
                        {{ currentRoomAssets.length }} tài sản
                      </span>
                    </button>
                  </li>
                  <li class="nav-item">
                    <button
                      class="nav-link rounded-3 fw-semibold px-3 py-2 border-0"
                      :class="{ 'active bg-white text-navy shadow-sm': roomWorkTab === 'room_history', 'text-muted': roomWorkTab !== 'room_history' }"
                      @click="roomWorkTab = 'room_history'; fetchStayIncidents(selectedStay.id)"
                    >
                      <i class="bi bi-clock-history text-primary me-1"></i> 3. Lịch Sử Phát Sinh Phòng Này
                      <span class="badge bg-secondary-subtle text-secondary rounded-pill ms-1">
                        {{ currentStayHistory.minibars.length + currentStayHistory.assets.length }}
                      </span>
                    </button>
                  </li>
                </ul>
              </div>

              <!-- Nội dung của từng Tab -->
              <div class="card-body p-4">
                <!-- ========== SUB-TAB 1: TIÊU THỤ MINIBAR ========== -->
                <div v-if="roomWorkTab === 'minibar'">
                  <div class="d-flex align-items-center justify-content-between mb-3">
                    <div>
                      <h6 class="fw-bold text-navy mb-0">Danh Mục Sản Phẩm Minibar</h6>
                      <small class="text-muted">Nhập số lượng thực tế khách đã tiêu thụ. Đơn giá sẽ được chụp lại (snapshot) tại thời điểm ghi nhận.</small>
                    </div>
                    <div class="d-flex align-items-center gap-2">
                      <button
                        type="button"
                        class="btn btn-sm btn-outline-secondary rounded-3"
                        @click="resetMinibarQuantities"
                        :disabled="minibarSummary.totalItems === 0 || isSavingMinibar"
                      >
                        <i class="bi bi-arrow-counterclockwise me-1"></i> Đặt lại
                      </button>
                      <button
                        type="button"
                        class="btn btn-sm btn-outline-teal rounded-3"
                        @click="confirmZeroMinibarUsage"
                        :disabled="isSavingMinibar || selectedStay.hoaDon?.trangThai === 'Đã thanh toán'"
                        title="Xác nhận kiểm tra không có phát sinh sản phẩm minibar"
                      >
                        <i class="bi bi-check2-circle me-1"></i> Xác nhận không phát sinh
                      </button>
                    </div>
                  </div>

                  <!-- Bảng danh sách sản phẩm minibar -->
                  <div class="table-responsive border rounded-3 mb-4">
                    <table class="table table-hover align-middle mb-0">
                      <thead class="table-light text-navy small text-uppercase">
                        <tr>
                          <th scope="col" style="width: 50px;" class="text-center">#</th>
                          <th scope="col">Tên Sản Phẩm</th>
                          <th scope="col" class="text-center" style="width: 120px;">Đơn Vị</th>
                          <th scope="col" class="text-end" style="width: 150px;">Đơn Giá Hiện Hành</th>
                          <th scope="col" class="text-center" style="width: 180px;">Số Lượng Đã Dùng</th>
                          <th scope="col" class="text-end" style="width: 160px;">Thành Tiền</th>
                        </tr>
                      </thead>
                      <tbody>
                        <tr v-if="minibarProducts.length === 0">
                          <td colspan="6" class="text-center py-4 text-muted small">
                            Không có sản phẩm minibar nào khả dụng.
                          </td>
                        </tr>
                        <tr
                          v-for="(product, idx) in minibarProducts"
                          :key="product.id"
                          :class="{ 'table-active fw-semibold': (minibarQuantities[product.id] || 0) > 0 }"
                        >
                          <td class="text-center text-muted small">{{ idx + 1 }}</td>
                          <td>
                            <div class="fw-semibold text-navy">{{ product.tenSanPham }}</div>
                            <small class="badge bg-light text-muted border" v-if="product.trangThai">
                              {{ product.trangThai }}
                            </small>
                          </td>
                          <td class="text-center text-muted small">{{ product.donViTinh || 'Cái' }}</td>
                          <td class="text-end text-navy fw-semibold">
                            {{ formatCurrency(product.donGia) }}
                          </td>
                          <td class="text-center">
                            <!-- Bộ đếm số lượng -->
                            <div class="input-group input-group-sm justify-content-center" style="max-width: 140px; margin: 0 auto;">
                              <button
                                class="btn btn-outline-secondary"
                                type="button"
                                @click="decreaseMinibar(product.id)"
                                :disabled="(minibarQuantities[product.id] || 0) <= 0 || isSavingMinibar || selectedStay.hoaDon?.trangThai === 'Đã thanh toán'"
                              >
                                <i class="bi bi-dash"></i>
                              </button>
                              <input
                                type="number"
                                min="0"
                                class="form-control text-center fw-bold"
                                v-model.number="minibarQuantities[product.id]"
                                :disabled="isSavingMinibar || selectedStay.hoaDon?.trangThai === 'Đã thanh toán'"
                                @change="validateQuantity(product.id)"
                              />
                              <button
                                class="btn btn-outline-secondary"
                                type="button"
                                @click="increaseMinibar(product.id)"
                                :disabled="isSavingMinibar || selectedStay.hoaDon?.trangThai === 'Đã thanh toán'"
                              >
                                <i class="bi bi-plus"></i>
                              </button>
                            </div>
                          </td>
                          <td class="text-end fw-bold" :class="(minibarQuantities[product.id] || 0) > 0 ? 'text-teal' : 'text-muted'">
                            {{ formatCurrency((minibarQuantities[product.id] || 0) * product.donGia) }}
                          </td>
                        </tr>
                      </tbody>
                    </table>
                  </div>

                  <!-- Tóm tắt chi phí phát sinh minibar -->
                  <div class="card border-0 bg-light rounded-4 p-3 mb-3">
                    <div class="row align-items-center">
                      <div class="col-md-7">
                        <div class="small text-muted mb-1">Tóm tắt ghi nhận:</div>
                        <div class="fw-semibold text-navy" v-if="minibarSummary.totalItems > 0">
                          Đã chọn <span class="badge bg-teal text-white">{{ minibarSummary.totalItems }}</span> món minibar từ
                          <span class="badge bg-secondary">{{ minibarSummary.items.length }}</span> loại sản phẩm.
                        </div>
                        <div class="text-muted small" v-else>
                          Chưa chọn sản phẩm minibar nào phát sinh.
                        </div>
                      </div>
                      <div class="col-md-5 text-md-end mt-2 mt-md-0">
                        <small class="text-muted d-block">Tổng tiền minibar dự kiến:</small>
                        <h4 class="fw-bold text-teal mb-0">{{ formatCurrency(minibarSummary.totalAmount) }}</h4>
                      </div>
                    </div>
                  </div>

                  <!-- Nút hành động ghi nhận minibar -->
                  <div class="d-flex justify-content-end gap-2 pt-2">
                    <button
                      type="button"
                      class="btn btn-outline-secondary rounded-3 px-4"
                      @click="resetMinibarQuantities"
                      :disabled="isSavingMinibar"
                    >
                      Hủy bỏ
                    </button>
                    <button
                      type="button"
                      class="btn btn-teal text-white rounded-3 px-4 fw-semibold d-flex align-items-center gap-2"
                      :disabled="minibarSummary.totalItems === 0 || isSavingMinibar || selectedStay.hoaDon?.trangThai === 'Đã thanh toán' || !isAuthorizedStaff"
                      @click="openMinibarConfirmModal"
                    >
                      <span v-if="isSavingMinibar" class="spinner-border spinner-border-sm" role="status"></span>
                      <i v-else class="bi bi-check-lg"></i>
                      Lưu & Cộng Vào Hóa Đơn
                    </button>
                  </div>
                </div>

                <!-- ========== SUB-TAB 2: SỰ CỐ TÀI SẢN ========== -->
                <div v-if="roomWorkTab === 'asset'">
                  <div class="d-flex align-items-center justify-content-between mb-3">
                    <div>
                      <h6 class="fw-bold text-navy mb-0">Ghi Nhận Sự Cố Tài Sản Phòng</h6>
                      <small class="text-muted">Báo cáo tài sản bị hư hỏng hoặc mất mát trong thời gian khách lưu trú và xác định mức bồi thường.</small>
                    </div>
                    <div>
                      <button
                        type="button"
                        class="btn btn-sm btn-outline-teal rounded-3"
                        @click="confirmAssetPristine"
                        :disabled="isSavingAsset || selectedStay.hoaDon?.trangThai === 'Đã thanh toán'"
                        title="Xác nhận kiểm tra tài sản phòng còn nguyên vẹn, không hư hỏng"
                      >
                        <i class="bi bi-shield-check me-1"></i> Xác nhận tài sản nguyên vẹn
                      </button>
                    </div>
                  </div>

                  <div class="row g-4">
                    <!-- Danh sách tài sản trong phòng -->
                    <div class="col-md-5">
                      <div class="card border rounded-3 p-3 h-100 bg-white">
                        <h6 class="fw-bold text-navy small text-uppercase mb-2 d-flex align-items-center justify-content-between">
                          <span>Tài sản trong phòng ({{ currentRoomAssets.length }})</span>
                          <span class="badge bg-light text-muted border">Chọn để ghi nhận</span>
                        </h6>
                        <div class="asset-list-box overflow-auto" style="max-height: 380px;">
                          <div v-if="currentRoomAssets.length === 0" class="text-center py-4 text-muted small">
                            Không có tài sản nào gắn với phòng này.
                          </div>
                          <div
                            v-for="asset in currentRoomAssets"
                            :key="asset.id"
                            class="p-2.5 rounded-3 border mb-2 cursor-pointer transition-all asset-picker-item"
                            :class="{
                              'border-danger bg-danger-subtle': assetForm.maTaiSan === asset.id,
                              'bg-light hover-bg-light': assetForm.maTaiSan !== asset.id
                            }"
                            @click="selectAssetForIncident(asset)"
                          >
                            <div class="d-flex align-items-center justify-content-between mb-1">
                              <span class="fw-semibold text-navy small">{{ asset.tenTaiSan }}</span>
                              <span class="badge" :class="getAssetStatusBadge(asset.tinhTrang)">
                                {{ asset.tinhTrang || 'Tốt' }}
                              </span>
                            </div>
                            <div class="d-flex align-items-center justify-content-between text-muted small">
                              <span>Mã: #{{ asset.id }}</span>
                              <span>Giá trị: <strong>{{ formatCurrency(asset.giaTri || 0) }}</strong></span>
                            </div>
                          </div>
                        </div>
                      </div>
                    </div>

                    <!-- Form khai báo sự cố tài sản -->
                    <div class="col-md-7">
                      <form @submit.prevent="openAssetConfirmModal" class="card border rounded-3 p-3 bg-white">
                        <h6 class="fw-bold text-navy small text-uppercase mb-3">Thông Tin Sự Cố & Bồi Thường</h6>

                        <!-- Tài sản đã chọn -->
                        <div class="mb-3">
                          <label class="form-label small fw-semibold text-navy">Tài sản phát sinh sự cố <span class="text-danger">*</span></label>
                          <select
                            class="form-select form-select-sm"
                            v-model.number="assetForm.maTaiSan"
                            required
                            :disabled="isSavingAsset || selectedStay.hoaDon?.trangThai === 'Đã thanh toán'"
                          >
                            <option :value="null" disabled>-- Chọn tài sản từ danh mục phòng --</option>
                            <option
                              v-for="asset in currentRoomAssets"
                              :key="asset.id"
                              :value="asset.id"
                            >
                              {{ asset.tenTaiSan }} (Mã #{{ asset.id }} - Tình trạng: {{ asset.tinhTrang || 'Tốt' }} - Trị giá: {{ formatCurrency(asset.giaTri) }})
                            </option>
                          </select>
                        </div>

                        <!-- Loại phát sinh -->
                        <div class="mb-3">
                          <label class="form-label small fw-semibold text-navy">Loại sự cố / Phát sinh <span class="text-danger">*</span></label>
                          <div class="d-flex gap-3">
                            <div class="form-check">
                              <input
                                class="form-check-input"
                                type="radio"
                                name="loaiPhatSinh"
                                id="typeHuHong"
                                value="Hư hỏng"
                                v-model="assetForm.loaiPhatSinh"
                                :disabled="isSavingAsset || selectedStay.hoaDon?.trangThai === 'Đã thanh toán'"
                              />
                              <label class="form-check-label small fw-semibold text-navy" for="typeHuHong">
                                <i class="bi bi-wrench me-1 text-warning"></i> Hư hỏng
                              </label>
                            </div>
                            <div class="form-check">
                              <input
                                class="form-check-input"
                                type="radio"
                                name="loaiPhatSinh"
                                id="typeMatMat"
                                value="Mất mát"
                                v-model="assetForm.loaiPhatSinh"
                                :disabled="isSavingAsset || selectedStay.hoaDon?.trangThai === 'Đã thanh toán'"
                              />
                              <label class="form-check-label small fw-semibold text-navy" for="typeMatMat">
                                <i class="bi bi-trash3 me-1 text-danger"></i> Mất mát
                              </label>
                            </div>
                          </div>
                        </div>

                        <!-- Số tiền bồi thường -->
                        <div class="mb-3">
                          <div class="d-flex align-items-center justify-content-between">
                            <label class="form-label small fw-semibold text-navy mb-1">
                              Số tiền bồi thường (VNĐ) <span class="text-danger">*</span>
                            </label>
                            <button
                              type="button"
                              class="btn btn-link btn-sm p-0 text-decoration-none text-teal small"
                              v-if="selectedAssetForForm?.giaTri"
                              @click="assetForm.soTienBoiThuong = selectedAssetForForm.giaTri"
                            >
                              Lấy giá trị ước tính ({{ formatCurrency(selectedAssetForForm.giaTri) }})
                            </button>
                          </div>
                          <div class="input-group input-group-sm">
                            <input
                              type="number"
                              min="0"
                              class="form-control"
                              v-model.number="assetForm.soTienBoiThuong"
                              required
                              placeholder="Nhập số tiền bồi thường (>= 0)"
                              :disabled="isSavingAsset || selectedStay.hoaDon?.trangThai === 'Đã thanh toán'"
                            />
                            <span class="input-group-text">VNĐ</span>
                          </div>
                          <small class="text-muted" style="font-size: 0.75rem;">
                            Nhập 0 nếu tài sản được miễn đền bù hoặc xử lý nội bộ. Nếu > 0 sẽ được cộng vào hóa đơn đợt lưu trú.
                          </small>
                        </div>

                        <!-- Ghi chú / Lý do sự cố -->
                        <div class="mb-3">
                          <div class="d-flex align-items-center justify-content-between mb-1">
                            <label class="form-label small fw-semibold text-navy mb-0">Mô tả chi tiết / Ghi chú</label>
                            <span class="small" :class="assetForm.ghiChu.length > 255 ? 'text-danger fw-bold' : 'text-muted'">
                              {{ assetForm.ghiChu.length }} / 255 ký tự
                            </span>
                          </div>
                          <textarea
                            class="form-control form-control-sm"
                            rows="3"
                            maxlength="255"
                            placeholder="Mô tả nguyên nhân hư hỏng, tình trạng hiện tại, phụ kiện mất mát..."
                            v-model="assetForm.ghiChu"
                            :disabled="isSavingAsset || selectedStay.hoaDon?.trangThai === 'Đã thanh toán'"
                          ></textarea>
                        </div>

                        <!-- Buttons -->
                        <div class="d-flex justify-content-end gap-2 pt-2 border-top">
                          <button
                            type="button"
                            class="btn btn-sm btn-outline-secondary rounded-3 px-3"
                            @click="resetAssetForm"
                            :disabled="isSavingAsset"
                          >
                            Xóa trắng form
                          </button>
                          <button
                            type="submit"
                            class="btn btn-sm btn-danger text-white rounded-3 px-4 fw-semibold d-flex align-items-center gap-2"
                            :disabled="!assetForm.maTaiSan || isSavingAsset || selectedStay.hoaDon?.trangThai === 'Đã thanh toán' || !isAuthorizedStaff"
                          >
                            <span v-if="isSavingAsset" class="spinner-border spinner-border-sm" role="status"></span>
                            <i v-else class="bi bi-shield-exclamation"></i>
                            Ghi Nhận & Bồi Thường
                          </button>
                        </div>
                      </form>
                    </div>
                  </div>
                </div>

                <!-- ========== SUB-TAB 3: LỊCH SỬ PHÁT SINH CỦA PHÒNG NÀY ========== -->
                <div v-if="roomWorkTab === 'room_history'">
                  <div class="d-flex align-items-center justify-content-between mb-3">
                    <h6 class="fw-bold text-navy mb-0">
                      Lịch Sử Phát Sinh Đợt Lưu Trú #{{ selectedStay.id }}
                    </h6>
                    <button
                      type="button"
                      class="btn btn-sm btn-outline-navy rounded-3"
                      @click="fetchStayIncidents(selectedStay.id)"
                      :disabled="isLoadingStayHistory"
                    >
                      <i class="bi bi-arrow-clockwise" :class="{ 'spin-icon': isLoadingStayHistory }"></i> Tải lại
                    </button>
                  </div>

                  <div v-if="isLoadingStayHistory" class="text-center py-4">
                    <div class="spinner-border text-teal spinner-border-sm mb-2" role="status"></div>
                    <div class="small text-muted">Đang tải lịch sử phát sinh phòng...</div>
                  </div>

                  <div v-else>
                    <!-- Bảng phát sinh Minibar của phòng -->
                    <div class="mb-4">
                      <div class="fw-bold text-navy small mb-2 d-flex align-items-center gap-2">
                        <i class="bi bi-cup-straw text-teal"></i> Sản phẩm minibar đã dùng ({{ currentStayHistory.minibars.length }})
                      </div>
                      <div class="table-responsive border rounded-3">
                        <table class="table table-sm table-hover align-middle mb-0">
                          <thead class="table-light small">
                            <tr>
                              <th>Mã</th>
                              <th>Sản Phẩm</th>
                              <th class="text-center">Số Lượng</th>
                              <th class="text-end">Đơn Giá Snapshot</th>
                              <th class="text-end">Thành Tiền</th>
                              <th class="text-end">Thời Gian</th>
                            </tr>
                          </thead>
                          <tbody>
                            <tr v-if="currentStayHistory.minibars.length === 0">
                              <td colspan="6" class="text-center py-3 text-muted small">
                                Chưa có phát sinh minibar nào cho đợt lưu trú này.
                              </td>
                            </tr>
                            <tr v-for="item in currentStayHistory.minibars" :key="'mb-' + item.id">
                              <td class="text-muted small">#{{ item.id }}</td>
                              <td class="fw-semibold text-navy">{{ item.san_pham?.tenSanPham || ('Sản phẩm #' + item.maSanPham) }}</td>
                              <td class="text-center fw-bold">{{ item.soLuong }}</td>
                              <td class="text-end">{{ formatCurrency(item.donGiaApDung) }}</td>
                              <td class="text-end fw-bold text-teal">{{ formatCurrency(item.soLuong * item.donGiaApDung) }}</td>
                              <td class="text-end text-muted small">{{ formatDateTime(item.thoiGian) }}</td>
                            </tr>
                          </tbody>
                        </table>
                      </div>
                    </div>

                    <!-- Bảng sự cố tài sản của phòng -->
                    <div>
                      <div class="fw-bold text-navy small mb-2 d-flex align-items-center gap-2">
                        <i class="bi bi-tools text-danger"></i> Sự cố tài sản phát sinh ({{ currentStayHistory.assets.length }})
                      </div>
                      <div class="table-responsive border rounded-3">
                        <table class="table table-sm table-hover align-middle mb-0">
                          <thead class="table-light small">
                            <tr>
                              <th>Mã</th>
                              <th>Tài Sản</th>
                              <th>Loại Sự Cố</th>
                              <th class="text-end">Số Tiền Bồi Thường</th>
                              <th>Ghi Chú</th>
                              <th class="text-end">Thời Gian</th>
                            </tr>
                          </thead>
                          <tbody>
                            <tr v-if="currentStayHistory.assets.length === 0">
                              <td colspan="6" class="text-center py-3 text-muted small">
                                Không có sự cố tài sản nào ghi nhận trong đợt lưu trú này.
                              </td>
                            </tr>
                            <tr v-for="item in currentStayHistory.assets" :key="'as-' + item.id">
                              <td class="text-muted small">#{{ item.id }}</td>
                              <td class="fw-semibold text-navy">{{ item.tai_san?.tenTaiSan || ('Tài sản #' + item.maTaiSan) }}</td>
                              <td>
                                <span class="badge" :class="item.loaiPhatSinh === 'Mất mát' ? 'bg-danger' : 'bg-warning text-dark'">
                                  {{ item.loaiPhatSinh }}
                                </span>
                              </td>
                              <td class="text-end fw-bold text-danger">{{ formatCurrency(item.soTienBoiThuong) }}</td>
                              <td class="small text-muted text-truncate" style="max-width: 200px;">{{ item.ghiChu || '---' }}</td>
                              <td class="text-end text-muted small">{{ formatDateTime(item.thoiGian) }}</td>
                            </tr>
                          </tbody>
                        </table>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>

      <!-- ====================== TAB 2: LỊCH SỬ & TRA CỨU TOÀN DIỆN ====================== -->
      <div v-if="currentMainTab === 'history'">
        <div class="card border-0 shadow-sm rounded-4 bg-white p-4">
          <!-- Thanh lọc & tìm kiếm -->
          <div class="row g-3 align-items-end mb-4 pb-3 border-bottom">
            <div class="col-md-3">
              <label class="form-label small fw-semibold text-navy">Phân loại phát sinh</label>
              <select class="form-select form-select-sm" v-model="historyFilter.type" @change="fetchHistoryData">
                <option value="minibar">Tiêu thụ Minibar</option>
                <option value="asset">Sự cố Tài sản phòng</option>
              </select>
            </div>
            <div class="col-md-2">
              <label class="form-label small fw-semibold text-navy">Mã đợt lưu trú</label>
              <input
                type="number"
                class="form-control form-control-sm"
                placeholder="VD: 48"
                v-model.number="historyFilter.maLuuTru"
                @keyup.enter="fetchHistoryData"
              />
            </div>
            <div class="col-md-2">
              <label class="form-label small fw-semibold text-navy">Từ ngày</label>
              <input type="date" class="form-control form-control-sm" v-model="historyFilter.tuNgay" @change="fetchHistoryData" />
            </div>
            <div class="col-md-2">
              <label class="form-label small fw-semibold text-navy">Đến ngày</label>
              <input type="date" class="form-control form-control-sm" v-model="historyFilter.denNgay" @change="fetchHistoryData" />
            </div>
            <div class="col-md-3 d-flex gap-2">
              <button
                type="button"
                class="btn btn-sm btn-teal text-white w-100 fw-semibold d-flex align-items-center justify-content-center gap-1"
                @click="fetchHistoryData"
                :disabled="isLoadingHistory"
              >
                <i class="bi bi-search"></i> Tra cứu
              </button>
              <button
                type="button"
                class="btn btn-sm btn-outline-secondary"
                @click="resetHistoryFilters"
                :disabled="isLoadingHistory"
                title="Xóa bộ lọc"
              >
                <i class="bi bi-x-circle"></i>
              </button>
            </div>
          </div>

          <!-- Loading state -->
          <div v-if="isLoadingHistory" class="text-center py-5">
            <div class="spinner-border text-teal spinner-border-sm mb-2" role="status"></div>
            <div class="small text-muted">Đang nạp dữ liệu lịch sử...</div>
          </div>

          <!-- Bảng lịch sử Minibar -->
          <div v-else-if="historyFilter.type === 'minibar'">
            <div class="d-flex align-items-center justify-content-between mb-3">
              <h6 class="fw-bold text-navy mb-0">
                Lịch Sử Tiêu Thụ Minibar (Tổng {{ historyMinibarPagination.total }} bản ghi)
              </h6>
            </div>

            <div class="table-responsive border rounded-3 mb-3">
              <table class="table table-hover align-middle mb-0">
                <thead class="table-light small text-uppercase text-navy">
                  <tr>
                    <th scope="col" style="width: 70px;">Mã</th>
                    <th scope="col">Phòng / Lưu Trú</th>
                    <th scope="col">Khách Hàng</th>
                    <th scope="col">Sản Phẩm Minibar</th>
                    <th scope="col" class="text-center" style="width: 90px;">SL</th>
                    <th scope="col" class="text-end" style="width: 140px;">Đơn Giá Áp Dụng</th>
                    <th scope="col" class="text-end" style="width: 150px;">Thành Tiền</th>
                    <th scope="col" class="text-end" style="width: 160px;">Thời Gian</th>
                  </tr>
                </thead>
                <tbody>
                  <tr v-if="historyMinibarList.length === 0">
                    <td colspan="8" class="text-center py-5 text-muted">
                      <i class="bi bi-inbox fs-2 d-block mb-2"></i>
                      Không tìm thấy bản ghi phát sinh minibar nào khớp với điều kiện lọc.
                    </td>
                  </tr>
                  <tr v-for="item in historyMinibarList" :key="item.id">
                    <td class="text-muted small">#{{ item.id }}</td>
                    <td>
                      <span class="badge bg-navy text-white fw-bold me-1">
                        {{ item.luu_tru?.chi_tiet_dat_phong?.phong?.tenPhong || ('Phòng #' + item.luu_tru?.chi_tiet_dat_phong?.maPhong) }}
                      </span>
                      <small class="text-muted d-block mt-0.5">Lưu trú #{{ item.maLuuTru }}</small>
                    </td>
                    <td>
                      <div class="fw-semibold text-navy small">
                        {{ item.luu_tru?.chi_tiet_dat_phong?.dat_phong?.khach_hang?.hoTen || 'Khách vãng lai' }}
                      </div>
                      <small class="text-muted">
                        {{ item.luu_tru?.chi_tiet_dat_phong?.dat_phong?.khach_hang?.soDienThoai || '---' }}
                      </small>
                    </td>
                    <td>
                      <div class="fw-semibold text-navy">{{ item.san_pham?.tenSanPham || ('Sản phẩm #' + item.maSanPham) }}</div>
                      <small class="text-muted">{{ item.san_pham?.donViTinh || 'Cái' }}</small>
                    </td>
                    <td class="text-center fw-bold text-navy">{{ item.soLuong }}</td>
                    <td class="text-end">{{ formatCurrency(item.donGiaApDung) }}</td>
                    <td class="text-end fw-bold text-teal">{{ formatCurrency(item.soLuong * item.donGiaApDung) }}</td>
                    <td class="text-end text-muted small">{{ formatDateTime(item.thoiGian) }}</td>
                  </tr>
                </tbody>
              </table>
            </div>

            <!-- Phân trang Minibar -->
            <div class="d-flex align-items-center justify-content-between pt-2" v-if="historyMinibarPagination.lastPage > 1">
              <small class="text-muted">
                Trang {{ historyMinibarPagination.currentPage }} / {{ historyMinibarPagination.lastPage }} (Tổng {{ historyMinibarPagination.total }} bản ghi)
              </small>
              <div class="btn-group btn-group-sm">
                <button
                  class="btn btn-outline-secondary"
                  :disabled="historyMinibarPagination.currentPage <= 1"
                  @click="changeHistoryPage(historyMinibarPagination.currentPage - 1)"
                >
                  <i class="bi bi-chevron-left"></i> Trước
                </button>
                <button
                  class="btn btn-outline-secondary"
                  :disabled="historyMinibarPagination.currentPage >= historyMinibarPagination.lastPage"
                  @click="changeHistoryPage(historyMinibarPagination.currentPage + 1)"
                >
                  Sau <i class="bi bi-chevron-right"></i>
                </button>
              </div>
            </div>
          </div>

          <!-- Bảng lịch sử Sự cố Tài sản -->
          <div v-else-if="historyFilter.type === 'asset'">
            <div class="d-flex align-items-center justify-content-between mb-3">
              <h6 class="fw-bold text-navy mb-0">
                Lịch Sử Sự Cố Tài Sản Phòng (Tổng {{ historyAssetPagination.total }} bản ghi)
              </h6>
            </div>

            <div class="table-responsive border rounded-3 mb-3">
              <table class="table table-hover align-middle mb-0">
                <thead class="table-light small text-uppercase text-navy">
                  <tr>
                    <th scope="col" style="width: 70px;">Mã</th>
                    <th scope="col">Phòng / Lưu Trú</th>
                    <th scope="col">Khách Hàng</th>
                    <th scope="col">Tài Sản</th>
                    <th scope="col" class="text-center" style="width: 120px;">Loại Sự Cố</th>
                    <th scope="col" class="text-end" style="width: 160px;">Tiền Bồi Thường</th>
                    <th scope="col">Ghi Chú</th>
                    <th scope="col" class="text-end" style="width: 160px;">Thời Gian</th>
                  </tr>
                </thead>
                <tbody>
                  <tr v-if="historyAssetList.length === 0">
                    <td colspan="8" class="text-center py-5 text-muted">
                      <i class="bi bi-inbox fs-2 d-block mb-2"></i>
                      Không tìm thấy bản ghi sự cố tài sản nào khớp với điều kiện lọc.
                    </td>
                  </tr>
                  <tr v-for="item in historyAssetList" :key="item.id">
                    <td class="text-muted small">#{{ item.id }}</td>
                    <td>
                      <span class="badge bg-navy text-white fw-bold me-1">
                        {{ item.tai_san?.phong?.tenPhong || ('Phòng #' + (item.tai_san?.maPhong || '---')) }}
                      </span>
                      <small class="text-muted d-block mt-0.5">Lưu trú #{{ item.maLuuTru }}</small>
                    </td>
                    <td>
                      <div class="fw-semibold text-navy small">
                        {{ item.luu_tru?.chi_tiet_dat_phong?.dat_phong?.khach_hang?.hoTen || 'Khách vãng lai' }}
                      </div>
                      <small class="text-muted">
                        {{ item.luu_tru?.chi_tiet_dat_phong?.dat_phong?.khach_hang?.soDienThoai || '---' }}
                      </small>
                    </td>
                    <td>
                      <div class="fw-semibold text-navy">{{ item.tai_san?.tenTaiSan || ('Tài sản #' + item.maTaiSan) }}</div>
                      <small class="text-muted">Mã tài sản: #{{ item.maTaiSan }}</small>
                    </td>
                    <td class="text-center">
                      <span class="badge" :class="item.loaiPhatSinh === 'Mất mát' ? 'bg-danger' : 'bg-warning text-dark'">
                        {{ item.loaiPhatSinh }}
                      </span>
                    </td>
                    <td class="text-end fw-bold text-danger">
                      {{ formatCurrency(item.soTienBoiThuong) }}
                    </td>
                    <td class="small text-muted" style="max-width: 250px;">
                      {{ item.ghiChu || '---' }}
                    </td>
                    <td class="text-end text-muted small">{{ formatDateTime(item.thoiGian) }}</td>
                  </tr>
                </tbody>
              </table>
            </div>

            <!-- Phân trang Sự cố Tài sản -->
            <div class="d-flex align-items-center justify-content-between pt-2" v-if="historyAssetPagination.lastPage > 1">
              <small class="text-muted">
                Trang {{ historyAssetPagination.currentPage }} / {{ historyAssetPagination.lastPage }} (Tổng {{ historyAssetPagination.total }} bản ghi)
              </small>
              <div class="btn-group btn-group-sm">
                <button
                  class="btn btn-outline-secondary"
                  :disabled="historyAssetPagination.currentPage <= 1"
                  @click="changeHistoryPage(historyAssetPagination.currentPage - 1)"
                >
                  <i class="bi bi-chevron-left"></i> Trước
                </button>
                <button
                  class="btn btn-outline-secondary"
                  :disabled="historyAssetPagination.currentPage >= historyAssetPagination.lastPage"
                  @click="changeHistoryPage(historyAssetPagination.currentPage + 1)"
                >
                  Sau <i class="bi bi-chevron-right"></i>
                </button>
              </div>
            </div>
          </div>
        </div>
      </div>

      <!-- ====================== MODAL 1: XÁC NHẬN GHI NHẬN MINIBAR ====================== -->
      <div v-if="showMinibarConfirmModal" class="modal-backdrop fade show"></div>
      <div
        v-if="showMinibarConfirmModal"
        class="modal fade show d-block"
        tabindex="-1"
        role="dialog"
      >
        <div class="modal-dialog modal-dialog-centered">
          <div class="modal-content border-0 shadow-lg rounded-4 overflow-hidden">
            <div class="modal-header bg-navy text-white p-3 border-0">
              <h5 class="modal-title fw-bold fs-6 d-flex align-items-center gap-2">
                <i class="bi bi-receipt text-warning"></i> Xác Nhận Ghi Nhận Minibar
              </h5>
              <button type="button" class="btn-close btn-close-white" @click="showMinibarConfirmModal = false" :disabled="isSavingMinibar"></button>
            </div>
            <div class="modal-body p-4">
              <p class="small text-muted mb-3">
                Bạn đang xác nhận ghi nhận các sản phẩm minibar đã tiêu thụ cho phòng
                <strong>{{ selectedStay?.phong?.tenPhong }}</strong> (Lưu trú #{{ selectedStay?.id }}). Chi phí sẽ được tự động cộng vào hóa đơn <strong>#{{ selectedStay?.hoaDon?.id }}</strong>.
              </p>

              <div class="table-responsive border rounded-3 mb-3">
                <table class="table table-sm align-middle mb-0">
                  <thead class="table-light small">
                    <tr>
                      <th>Sản Phẩm</th>
                      <th class="text-center">Số Lượng</th>
                      <th class="text-end">Đơn Giá</th>
                      <th class="text-end">Thành Tiền</th>
                    </tr>
                  </thead>
                  <tbody>
                    <tr v-for="item in minibarSummary.items" :key="item.product.id">
                      <td class="small fw-semibold text-navy">{{ item.product.tenSanPham }}</td>
                      <td class="small text-center fw-bold">{{ item.quantity }}</td>
                      <td class="small text-end">{{ formatCurrency(item.product.donGia) }}</td>
                      <td class="small text-end fw-bold text-teal">{{ formatCurrency(item.subtotal) }}</td>
                    </tr>
                  </tbody>
                  <tfoot class="table-light">
                    <tr>
                      <th colspan="3" class="text-end small">Tổng cộng phát sinh:</th>
                      <th class="text-end text-teal fw-bold">{{ formatCurrency(minibarSummary.totalAmount) }}</th>
                    </tr>
                  </tfoot>
                </table>
              </div>

              <div class="alert alert-warning py-2 px-3 small rounded-3 mb-0 d-flex align-items-center gap-2">
                <i class="bi bi-shield-lock-fill text-warning fs-5"></i>
                <div>Đơn giá sẽ được khóa cố định theo snapshot ngay sau khi xác nhận (BR01.8/BR04.5).</div>
              </div>
            </div>
            <div class="modal-footer bg-light border-0 p-3">
              <button type="button" class="btn btn-sm btn-outline-secondary rounded-3 px-3" @click="showMinibarConfirmModal = false" :disabled="isSavingMinibar">
                Hủy bỏ
              </button>
              <button
                type="button"
                class="btn btn-sm btn-teal text-white rounded-3 px-4 fw-semibold d-flex align-items-center gap-2"
                :disabled="isSavingMinibar"
                @click="submitMinibarUsage"
              >
                <span v-if="isSavingMinibar" class="spinner-border spinner-border-sm" role="status"></span>
                <i v-else class="bi bi-check-circle"></i> Đồng Ý & Lưu
              </button>
            </div>
          </div>
        </div>
      </div>

      <!-- ====================== MODAL 2: XÁC NHẬN SỰ CỐ TÀI SẢN ====================== -->
      <div v-if="showAssetConfirmModal" class="modal-backdrop fade show"></div>
      <div
        v-if="showAssetConfirmModal"
        class="modal fade show d-block"
        tabindex="-1"
        role="dialog"
      >
        <div class="modal-dialog modal-dialog-centered">
          <div class="modal-content border-0 shadow-lg rounded-4 overflow-hidden">
            <div class="modal-header bg-danger text-white p-3 border-0">
              <h5 class="modal-title fw-bold fs-6 d-flex align-items-center gap-2">
                <i class="bi bi-exclamation-triangle"></i> Xác Nhận Bồi Thường Tài Sản
              </h5>
              <button type="button" class="btn-close btn-close-white" @click="showAssetConfirmModal = false" :disabled="isSavingAsset"></button>
            </div>
            <div class="modal-body p-4">
              <p class="small text-muted mb-3">
                Bạn đang ghi nhận sự cố tài sản tại phòng <strong>{{ selectedStay?.phong?.tenPhong }}</strong> (Lưu trú #{{ selectedStay?.id }}). Vui lòng kiểm tra kỹ số tiền bồi thường:
              </p>

              <div class="card bg-light border rounded-3 p-3 mb-3">
                <div class="d-flex justify-content-between mb-1.5 small">
                  <span class="text-muted">Tài sản phát sinh:</span>
                  <strong class="text-navy">{{ selectedAssetForForm?.tenTaiSan }}</strong>
                </div>
                <div class="d-flex justify-content-between mb-1.5 small">
                  <span class="text-muted">Loại sự cố:</span>
                  <span class="badge" :class="assetForm.loaiPhatSinh === 'Mất mát' ? 'bg-danger' : 'bg-warning text-dark'">
                    {{ assetForm.loaiPhatSinh }}
                  </span>
                </div>
                <div class="d-flex justify-content-between mb-1.5 small">
                  <span class="text-muted">Ghi chú sự cố:</span>
                  <span class="text-navy text-truncate" style="max-width: 250px;">{{ assetForm.ghiChu || 'Không có ghi chú' }}</span>
                </div>
                <div class="d-flex justify-content-between pt-2 border-top">
                  <span class="fw-semibold text-navy">Số tiền bồi thường:</span>
                  <h5 class="fw-bold text-danger mb-0">{{ formatCurrency(assetForm.soTienBoiThuong) }}</h5>
                </div>
              </div>

              <div class="small text-muted" v-if="assetForm.soTienBoiThuong > 0">
                Khoản tiền bồi thường này sẽ được cộng trực tiếp vào hóa đơn <strong>#{{ selectedStay?.hoaDon?.id }}</strong>.
              </div>
            </div>
            <div class="modal-footer bg-light border-0 p-3">
              <button type="button" class="btn btn-sm btn-outline-secondary rounded-3 px-3" @click="showAssetConfirmModal = false" :disabled="isSavingAsset">
                Hủy bỏ
              </button>
              <button
                type="button"
                class="btn btn-sm btn-danger text-white rounded-3 px-4 fw-semibold d-flex align-items-center gap-2"
                :disabled="isSavingAsset"
                @click="submitAssetIncident"
              >
                <span v-if="isSavingAsset" class="spinner-border spinner-border-sm" role="status"></span>
                <i v-else class="bi bi-check-circle"></i> Đồng Ý Ghi Nhận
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
import axios from 'axios'

// ================= 1. Authentication & Role State =================
const currentUser = reactive({
  id: null,
  tenDangNhap: '',
  vaiTro: '',
  hoTen: '',
})

const isAuthorizedStaff = computed(() => {
  const role = (currentUser.vaiTro || '').toLowerCase().trim()
  return ['buồng phòng', 'lễ tân', 'quản lý', 'admin'].includes(role)
})

const isManagerOrAdmin = computed(() => {
  const role = (currentUser.vaiTro || localStorage.getItem('vaiTro') || '').toLowerCase().trim()
  return ['quản lý', 'quan ly', 'admin'].includes(role)
})

const getAuthHeaders = () => {
  const token = localStorage.getItem('access_token')
  return {
    Authorization: token ? `Bearer ${token}` : '',
    Accept: 'application/json',
  }
}

const syncUserFromStorage = () => {
  try {
    const rawUser = localStorage.getItem('user')
    if (rawUser) {
      const parsed = JSON.parse(rawUser)
      currentUser.id = parsed.id || null
      currentUser.tenDangNhap = parsed.tenDangNhap || ''
      currentUser.vaiTro = parsed.vaiTro || ''
      currentUser.hoTen = parsed.hoTen || parsed.name || ''
    } else {
      currentUser.id = null
      currentUser.tenDangNhap = ''
      currentUser.vaiTro = ''
      currentUser.hoTen = ''
    }
  } catch {
    currentUser.id = null
    currentUser.tenDangNhap = ''
    currentUser.vaiTro = ''
    currentUser.hoTen = ''
  }
}

// ================= 2. Page & Navigation State =================
const currentMainTab = ref('recording') // 'recording' | 'history'
const roomWorkTab = ref('minibar') // 'minibar' | 'asset' | 'room_history'

// Alerts & Feedback
const successMessage = ref('')
const errorMessage = ref('')
const validationErrorList = ref([])
const conflictWarning = ref('')

const clearAlerts = () => {
  successMessage.value = ''
  errorMessage.value = ''
  validationErrorList.value = []
  conflictWarning.value = ''
}

// ================= 3. Data Collections =================
const isLoading = ref(false)
const activeStays = ref([])
const selectedStay = ref(null)
const roomSearchQuery = ref('')

// Minibar Products
const minibarProducts = ref([])
const minibarQuantities = reactive({})
const isSavingMinibar = ref(false)
const showMinibarConfirmModal = ref(false)

// Assets
const isSavingAsset = ref(false)
const showAssetConfirmModal = ref(false)
const assetForm = reactive({
  maTaiSan: null,
  loaiPhatSinh: 'Hư hỏng',
  soTienBoiThuong: 0,
  ghiChu: '',
})

// Current Stay History
const isLoadingStayHistory = ref(false)
const currentStayHistory = reactive({
  minibars: [],
  assets: [],
})

// Tab 2: System-wide History
const isLoadingHistory = ref(false)
const historyFilter = reactive({
  type: 'minibar',
  maLuuTru: null,
  tuNgay: '',
  denNgay: '',
})
const historyMinibarList = ref([])
const historyMinibarPagination = reactive({
  currentPage: 1,
  lastPage: 1,
  perPage: 15,
  total: 0,
})
const historyAssetList = ref([])
const historyAssetPagination = reactive({
  currentPage: 1,
  lastPage: 1,
  perPage: 15,
  total: 0,
})

// Metrics Totals
const minibarHistoryTotal = ref(0)
const assetIncidentsHistoryTotal = ref(0)

// ================= 4. Computed Properties =================
const filteredActiveStays = computed(() => {
  const query = roomSearchQuery.value.trim().toLowerCase()
  if (!query) return activeStays.value

  return activeStays.value.filter((stay) => {
    const roomName = (stay.phong?.tenPhong || '').toLowerCase()
    const roomId = String(stay.phong?.id || '')
    const guestName = (stay.khachHang?.hoTen || '').toLowerCase()
    const phone = String(stay.khachHang?.soDienThoai || '')
    return (
      roomName.includes(query) ||
      roomId.includes(query) ||
      guestName.includes(query) ||
      phone.includes(query)
    )
  })
})

const currentRoomAssets = computed(() => {
  if (!selectedStay.value?.phong?.taiSans) return []
  return selectedStay.value.phong.taiSans
})

const selectedAssetForForm = computed(() => {
  if (!assetForm.maTaiSan) return null
  return currentRoomAssets.value.find((a) => a.id === assetForm.maTaiSan) || null
})

const minibarSummary = computed(() => {
  const items = []
  let totalAmount = 0
  let totalItems = 0

  for (const product of minibarProducts.value) {
    const qty = Number(minibarQuantities[product.id]) || 0
    if (qty > 0) {
      const subtotal = qty * Number(product.donGia || 0)
      items.push({
        product,
        quantity: qty,
        subtotal,
      })
      totalAmount += subtotal
      totalItems += qty
    }
  }

  return { items, totalAmount, totalItems }
})

// ================= 5. Data Fetching APIs =================
const fetchActiveStays = async () => {
  isLoading.value = true
  clearAlerts()
  try {
    const res = await axios.get('/api/v1/minibar-usages/active-stays', {
      headers: getAuthHeaders(),
    })
    if (res.data?.success) {
      activeStays.value = res.data.data || []
      // Nếu phòng đã chọn vẫn tồn tại trong danh sách mới, cập nhật lại dữ liệu
      if (selectedStay.value) {
        const found = activeStays.value.find((s) => s.id === selectedStay.value.id)
        if (found) {
          selectedStay.value = found
        }
      }
    }
  } catch (err) {
    handleApiError(err, 'Lỗi khi tải danh sách phòng đang lưu trú.')
  } finally {
    isLoading.value = false
  }
}

const fetchMinibarProducts = async () => {
  try {
    const res = await axios.get('/api/v1/minibar-products', {
      headers: getAuthHeaders(),
      params: { all: 1 },
    })
    if (res.data?.success) {
      minibarProducts.value = res.data.data || []
    }
  } catch (err) {
    handleApiError(err, 'Lỗi khi tải danh mục sản phẩm minibar.')
  }
}

const fetchStayIncidents = async (stayId) => {
  if (!stayId) return
  isLoadingStayHistory.value = true
  try {
    const [minibarRes, assetRes] = await Promise.all([
      axios.get('/api/v1/minibar-usages', {
        headers: getAuthHeaders(),
        params: { maLuuTru: stayId, per_page: 50 },
      }),
      axios.get('/api/v1/asset-incidents', {
        headers: getAuthHeaders(),
        params: { maLuuTru: stayId, per_page: 50 },
      }),
    ])

    if (minibarRes.data?.success) {
      currentStayHistory.minibars = minibarRes.data.data || []
    }
    if (assetRes.data?.success) {
      currentStayHistory.assets = assetRes.data.data || []
    }
  } catch (err) {
    handleApiError(err, 'Lỗi khi tải lịch sử phát sinh của phòng.')
  } finally {
    isLoadingStayHistory.value = false
  }
}

const fetchHistoryData = async (page = 1) => {
  isLoadingHistory.value = true
  clearAlerts()
  try {
    if (historyFilter.type === 'minibar') {
      const params = {
        page,
        per_page: historyMinibarPagination.perPage,
      }
      if (historyFilter.maLuuTru) params.maLuuTru = historyFilter.maLuuTru
      if (historyFilter.tuNgay) params.tuNgay = historyFilter.tuNgay
      if (historyFilter.denNgay) params.denNgay = historyFilter.denNgay

      const res = await axios.get('/api/v1/minibar-usages', {
        headers: getAuthHeaders(),
        params,
      })

      if (res.data?.success) {
        historyMinibarList.value = res.data.data || []
        if (res.data.meta) {
          historyMinibarPagination.currentPage = res.data.meta.current_page
          historyMinibarPagination.lastPage = res.data.meta.last_page
          historyMinibarPagination.total = res.data.meta.total
          minibarHistoryTotal.value = res.data.meta.total
        }
      }
    } else {
      const params = {
        page,
        per_page: historyAssetPagination.perPage,
      }
      if (historyFilter.maLuuTru) params.maLuuTru = historyFilter.maLuuTru
      if (historyFilter.tuNgay) params.tuNgay = historyFilter.tuNgay
      if (historyFilter.denNgay) params.denNgay = historyFilter.denNgay

      const res = await axios.get('/api/v1/asset-incidents', {
        headers: getAuthHeaders(),
        params,
      })

      if (res.data?.success) {
        historyAssetList.value = res.data.data || []
        if (res.data.meta) {
          historyAssetPagination.currentPage = res.data.meta.current_page
          historyAssetPagination.lastPage = res.data.meta.last_page
          historyAssetPagination.total = res.data.meta.total
          assetIncidentsHistoryTotal.value = res.data.meta.total
        }
      }
    }
  } catch (err) {
    handleApiError(err, 'Lỗi khi tra cứu lịch sử phát sinh.')
  } finally {
    isLoadingHistory.value = false
  }
}

const changeHistoryPage = (newPage) => {
  if (newPage < 1) return
  if (historyFilter.type === 'minibar' && newPage > historyMinibarPagination.lastPage) return
  if (historyFilter.type === 'asset' && newPage > historyAssetPagination.lastPage) return
  fetchHistoryData(newPage)
}

const resetHistoryFilters = () => {
  historyFilter.maLuuTru = null
  historyFilter.tuNgay = ''
  historyFilter.denNgay = ''
  fetchHistoryData(1)
}

const refreshAllData = async () => {
  await Promise.all([
    fetchActiveStays(),
    fetchMinibarProducts(),
    fetchHistoryData(1),
  ])
  if (selectedStay.value) {
    await fetchStayIncidents(selectedStay.value.id)
  }
}

// ================= 6. User Actions: Minibar =================
const selectStay = (stay) => {
  selectedStay.value = stay
  resetMinibarQuantities()
  resetAssetForm()
  roomWorkTab.value = 'minibar'
  fetchStayIncidents(stay.id)
}

const increaseMinibar = (productId) => {
  const current = minibarQuantities[productId] || 0
  minibarQuantities[productId] = current + 1
}

const decreaseMinibar = (productId) => {
  const current = minibarQuantities[productId] || 0
  if (current > 0) {
    minibarQuantities[productId] = current - 1
  }
}

const validateQuantity = (productId) => {
  let val = parseInt(minibarQuantities[productId], 10)
  if (isNaN(val) || val < 0) {
    val = 0
  }
  minibarQuantities[productId] = val
}

const resetMinibarQuantities = () => {
  for (const product of minibarProducts.value) {
    minibarQuantities[product.id] = 0
  }
}

const confirmZeroMinibarUsage = () => {
  clearAlerts()
  successMessage.value = `Đã xác nhận: Phòng ${selectedStay.value?.phong?.tenPhong} không có phát sinh sản phẩm minibar (không phát sinh chi phí).`
}

const openMinibarConfirmModal = () => {
  clearAlerts()
  if (minibarSummary.value.totalItems === 0) {
    errorMessage.value = 'Vui lòng chọn ít nhất 1 sản phẩm minibar có số lượng lớn hơn 0.'
    return
  }
  showMinibarConfirmModal.value = true
}

const submitMinibarUsage = async () => {
  if (!selectedStay.value) return
  isSavingMinibar.value = true
  clearAlerts()

  const danhSachSanPham = minibarSummary.value.items.map((item) => ({
    maSanPham: item.product.id,
    soLuong: item.quantity,
  }))

  const payload = {
    maLuuTru: selectedStay.value.id,
    danhSachSanPham,
  }

  try {
    const res = await axios.post('/api/v1/minibar-usages', payload, {
      headers: getAuthHeaders(),
    })

    if (res.status === 200 && res.data?.success) {
      showMinibarConfirmModal.value = false
      const tongPhatSinh = res.data.data?.tongPhatSinh || minibarSummary.value.totalAmount
      const tongTienMoi = res.data.data?.tongTienHoaDon

      successMessage.value = `Ghi nhận thành công ${danhSachSanPham.length} sản phẩm minibar (+${formatCurrency(tongPhatSinh)}). Hóa đơn mới: ${formatCurrency(tongTienMoi)}.`
      resetMinibarQuantities()

      // Làm mới dữ liệu phòng và lịch sử
      await fetchActiveStays()
      await fetchStayIncidents(selectedStay.value.id)
      fetchHistoryData(1)
    }
  } catch (err) {
    handleApiError(err, 'Ghi nhận minibar thất bại.')
    showMinibarConfirmModal.value = false
  } finally {
    isSavingMinibar.value = false
  }
}

// ================= 7. User Actions: Asset Incidents =================
const selectAssetForIncident = (asset) => {
  assetForm.maTaiSan = asset.id
  if (asset.giaTri) {
    assetForm.soTienBoiThuong = asset.giaTri
  }
}

const resetAssetForm = () => {
  assetForm.maTaiSan = null
  assetForm.loaiPhatSinh = 'Hư hỏng'
  assetForm.soTienBoiThuong = 0
  assetForm.ghiChu = ''
}

const confirmAssetPristine = () => {
  clearAlerts()
  successMessage.value = `Đã kiểm tra và xác nhận: Toàn bộ tài sản phòng ${selectedStay.value?.phong?.tenPhong} đều nguyên vẹn (không có phát sinh bồi thường).`
}

const openAssetConfirmModal = () => {
  clearAlerts()
  if (!assetForm.maTaiSan) {
    errorMessage.value = 'Vui lòng chọn tài sản phòng phát sinh sự cố.'
    return
  }
  if (assetForm.soTienBoiThuong < 0) {
    errorMessage.value = 'Số tiền bồi thường không được âm.'
    return
  }
  if (assetForm.ghiChu && assetForm.ghiChu.length > 255) {
    errorMessage.value = 'Ghi chú không được vượt quá 255 ký tự.'
    return
  }
  showAssetConfirmModal.value = true
}

const submitAssetIncident = async () => {
  if (!selectedStay.value || !assetForm.maTaiSan) return
  isSavingAsset.value = true
  clearAlerts()

  const payload = {
    maLuuTru: selectedStay.value.id,
    maTaiSan: assetForm.maTaiSan,
    loaiPhatSinh: assetForm.loaiPhatSinh,
    soTienBoiThuong: Number(assetForm.soTienBoiThuong) || 0,
    ghiChu: assetForm.ghiChu ? assetForm.ghiChu.trim() : '',
  }

  try {
    const res = await axios.post('/api/v1/asset-incidents', payload, {
      headers: getAuthHeaders(),
    })

    if ((res.status === 200 || res.status === 201) && res.data?.success) {
      showAssetConfirmModal.value = false
      const assetName = selectedAssetForForm.value?.tenTaiSan || 'Tài sản'
      const boiThuong = res.data.data?.soTienBoiThuong || payload.soTienBoiThuong

      successMessage.value = `Ghi nhận sự cố "${assetName}" (${payload.loaiPhatSinh}) thành công. Số tiền bồi thường: ${formatCurrency(boiThuong)}.`
      resetAssetForm()

      // Làm mới dữ liệu phòng và lịch sử
      await fetchActiveStays()
      await fetchStayIncidents(selectedStay.value.id)
      fetchHistoryData(1)
    }
  } catch (err) {
    handleApiError(err, 'Ghi nhận sự cố tài sản thất bại.')
    showAssetConfirmModal.value = false
  } finally {
    isSavingAsset.value = false
  }
}

// ================= 8. Quick-Test Toolbar Handlers =================
const quickSwitchUser = async (username, password, expectedRole) => {
  isLoading.value = true
  clearAlerts()

  try {
    const res = await axios.post('/api/v1/auth/login', {
      tenDangNhap: username,
      password: password,
    })

    if (res.status === 200 && res.data?.data) {
      const { access_token, user } = res.data.data
      localStorage.setItem('access_token', access_token)
      localStorage.setItem('user', JSON.stringify(user))
      syncUserFromStorage()

      successMessage.value = `Đã chuyển sang tài khoản ${user.tenDangNhap} (Vai trò: ${user.vaiTro || expectedRole}).`
      await refreshAllData()
    }
  } catch (err) {
    handleApiError(err, `Không thể đăng nhập bằng tài khoản ${username}.`)
  } finally {
    isLoading.value = false
  }
}

const simulateUnauthenticated = () => {
  localStorage.removeItem('access_token')
  localStorage.removeItem('user')
  syncUserFromStorage()
  clearAlerts()
  errorMessage.value = 'Đã xóa Access Token. Mọi API bảo mật sẽ nhận mã lỗi 401 Unauthorized.'
}

// ================= 9. Error Handling =================
const handleApiError = (err, fallbackMessage) => {
  clearAlerts()
  const status = err.response?.status
  const data = err.response?.data

  if (status === 401) {
    errorMessage.value = 'Phiên đăng nhập đã hết hạn hoặc chưa đăng nhập (401 Unauthorized). Vui lòng đăng nhập lại.'
  } else if (status === 403) {
    errorMessage.value = data?.message || 'Bạn không có quyền thực hiện chức năng này (403 Forbidden). Chỉ Buồng phòng, Lễ tân và Quản lý mới được ghi nhận.'
  } else if (status === 404) {
    errorMessage.value = data?.message || 'Không tìm thấy dữ liệu yêu cầu (404 Not Found).'
  } else if (status === 409) {
    conflictWarning.value = data?.message || 'Xung đột trạng thái: Đợt lưu trú đã kết thúc, hóa đơn đã thanh toán hoặc tài sản không khớp phòng (409 Conflict).'
  } else if (status === 422) {
    errorMessage.value = data?.message || 'Dữ liệu không hợp lệ (422 Unprocessable Entity).'
    if (data?.errors) {
      const allErrors = []
      for (const key in data.errors) {
        if (Array.isArray(data.errors[key])) {
          allErrors.push(...data.errors[key])
        }
      }
      validationErrorList.value = allErrors
    }
  } else if (status === 500) {
    errorMessage.value = 'Lỗi hệ thống máy chủ (500 Internal Server Error). Vui lòng thử lại sau.'
  } else {
    errorMessage.value = data?.message || fallbackMessage || 'Đã có lỗi xảy ra.'
  }
}

// ================= 10. Formatters & Helpers =================
const formatCurrency = (val) => {
  if (val === null || val === undefined) return '0 ₫'
  return Number(val).toLocaleString('vi-VN') + ' ₫'
}

const formatDateTime = (dateStr) => {
  if (!dateStr) return '---'
  try {
    const d = new Date(dateStr)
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

const getAssetStatusBadge = (status) => {
  const s = (status || '').toLowerCase()
  if (s.includes('hư hỏng') || s.includes('hỏng')) return 'bg-warning text-dark'
  if (s.includes('mất mát') || s.includes('mất')) return 'bg-danger text-white'
  return 'bg-success-subtle text-success border border-success-subtle'
}

// ================= 11. Lifecycle Hooks =================
onMounted(async () => {
  syncUserFromStorage()
  await refreshAllData()
})
</script>

<style scoped>
/* Design Tokens */
.text-navy {
  color: #1e3a5f !important;
}
.bg-navy {
  background-color: #1e3a5f !important;
}
.border-navy {
  border-color: #1e3a5f !important;
}
.text-teal {
  color: #0f766e !important;
}
.bg-teal {
  background-color: #0f766e !important;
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
.bg-teal-subtle {
  background-color: #ccfbf1 !important;
}

.minibar-asset-page {
  font-family: 'Inter', sans-serif;
  min-height: 80vh;
}

.header-icon-box {
  width: 52px;
  height: 52px;
}

.metric-card {
  transition: transform 0.2s ease, box-shadow 0.2s ease;
}
.metric-card:hover {
  transform: translateY(-2px);
  box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.08) !important;
}
.metric-icon {
  width: 46px;
  height: 46px;
}

.custom-nav-pills .nav-link {
  color: #64748b;
  border: 1px solid transparent;
  padding: 8px 18px;
}
.custom-nav-pills .nav-link.active {
  background-color: #1e3a5f;
  color: #ffffff;
}

.stay-list-container {
  max-height: 580px;
  overflow-y: auto;
}

.stay-item {
  transition: all 0.2s ease;
}
.cursor-pointer {
  cursor: pointer;
}
.hover-bg-light:hover {
  background-color: #f1f5f9 !important;
}
.active-stay-card {
  box-shadow: 0 0 0 2px #0f766e inset;
}

.spin-icon {
  animation: spin 1s linear infinite;
}
@keyframes spin {
  100% {
    transform: rotate(360deg);
  }
}

.max-w-400 {
  max-width: 400px;
}
.asset-picker-item:hover {
  border-color: #0f766e;
}
</style>

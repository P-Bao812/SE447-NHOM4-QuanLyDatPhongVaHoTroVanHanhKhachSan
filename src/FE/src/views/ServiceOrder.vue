<template>
  <div class="service-order-page py-4">
    <div class="container-xl">
      <!-- 1. Breadcrumb -->
      <nav aria-label="breadcrumb" class="mb-3">
        <ol class="breadcrumb small">
          <li class="breadcrumb-item">
            <router-link to="/" class="text-decoration-none text-teal">Trang chủ</router-link>
          </li>
          <li class="breadcrumb-item active" aria-current="page">Dịch vụ phòng (UC14)</li>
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
              <h2 class="fw-bold text-navy mb-1">Đăng Ký Sử Dụng Dịch Vụ Phòng (UC14)</h2>
              <p class="text-muted mb-0 small">
                Thưởng thức ẩm thực tại phòng, giặt là cao cấp, thư giãn spa và tiện ích phục vụ tận phòng dành riêng cho khách hàng đang lưu trú.
              </p>
            </div>
          </div>
        </div>

        <div class="col-lg-4 text-lg-end">
          <div class="d-inline-flex flex-column align-items-lg-end gap-1">
            <div class="d-flex align-items-center gap-2">
              <span
                class="badge rounded-pill px-3 py-2 fw-semibold"
                :class="isStaff ? 'bg-primary-subtle text-primary border border-primary-subtle' : 'bg-success-subtle text-success border border-success-subtle'"
              >
                <i :class="isStaff ? 'bi bi-person-badge-fill me-1' : 'bi bi-person-check-fill me-1'"></i>
                Vai trò: {{ currentUser.vaiTro || (isLoggedIn ? 'Khách hàng' : 'Khách vãng lai') }}
              </span>
              <span v-if="currentUser.hoTen" class="small fw-semibold text-navy">
                {{ currentUser.hoTen }}
              </span>
            </div>
            <span class="text-muted small" style="font-size: 0.75rem;">
              {{ isStaff ? 'Chế độ nhân viên: Tạo yêu cầu thay khách' : 'Chế độ khách hàng lưu trú' }}
            </span>
          </div>
        </div>
      </div>

      <!-- 3. Quick-Test Toolbar (Hỗ trợ kiểm thử nhanh các kịch bản) -->
      <div class="card border-0 shadow-sm rounded-4 mb-4 bg-white">
        <div class="card-body p-3">
          <div class="d-flex flex-wrap align-items-center justify-content-between gap-2">
            <div class="d-flex align-items-center gap-2">
              <span class="badge bg-navy text-white px-2 py-1">
                <i class="bi bi-lightning-charge-fill me-1 text-warning"></i> Quick-Test UC14
              </span>
              <span class="small text-muted">Kịch bản kiểm thử nhanh:</span>
            </div>
            <div class="d-flex flex-wrap gap-2">
              <button
                type="button"
                class="btn btn-sm btn-outline-secondary rounded-3"
                @click="quickFillOrder(1, 2, 'Giao gấp trước 19h')"
                :disabled="isSubmitting || (!selectedStayId && !isStaff)"
                title="Chọn dịch vụ 1, số lượng 2, ghi chú hợp lệ"
              >
                <i class="bi bi-check2-circle text-success me-1"></i> Mẫu 1 (Hợp lệ, 2 phần)
              </button>
              <button
                type="button"
                class="btn btn-sm btn-outline-secondary rounded-3"
                @click="quickFillOrder(2, 1, '')"
                :disabled="isSubmitting || (!selectedStayId && !isStaff)"
                title="Chọn dịch vụ 2, số lượng 1, không ghi chú (chuẩn hóa '')"
              >
                <i class="bi bi-dash-circle text-teal me-1"></i> Mẫu 2 (Ghi chú rỗng)
              </button>
              <button
                type="button"
                class="btn btn-sm btn-outline-danger rounded-3"
                @click="quickFillOrder(1, 1, 'Ghi chú này vượt quá 20 ký tự theo quy định')"
                :disabled="isSubmitting"
                title="Kiểm thử lỗi validation 422 khi ghi chú > 20 ký tự"
              >
                <i class="bi bi-exclamation-triangle text-danger me-1"></i> Test lỗi 422 (>20 ký tự)
              </button>
              <button
                type="button"
                class="btn btn-sm btn-outline-danger rounded-3"
                @click="quickFillOrder(1, 0, 'Số lượng 0')"
                :disabled="isSubmitting"
                title="Kiểm thử lỗi validation 422 khi số lượng bằng 0 hoặc âm"
              >
                <i class="bi bi-x-circle text-danger me-1"></i> Test lỗi 422 (SL = 0)
              </button>
              <button
                type="button"
                class="btn btn-sm btn-outline-teal rounded-3"
                @click="refreshAllData"
                :disabled="isLoadingServices || isLoadingStays || isLoadingRequests"
                title="Tải lại toàn bộ dữ liệu từ API"
              >
                <i class="bi bi-arrow-clockwise me-1" :class="{ 'spin-animation': isLoadingServices || isLoadingStays }"></i> Làm mới
              </button>
            </div>
          </div>
        </div>
      </div>

      <!-- 4. Global Alert / Error Notification -->
      <div v-if="globalErrorMessage" class="alert alert-danger alert-dismissible fade show rounded-4 mb-4 shadow-sm" role="alert">
        <div class="d-flex align-items-center gap-2">
          <i class="bi bi-exclamation-octagon-fill fs-5 flex-shrink-0"></i>
          <div>
            <strong>Thông báo lỗi:</strong> {{ globalErrorMessage }}
          </div>
        </div>
        <button type="button" class="btn-close" @click="globalErrorMessage = ''" aria-label="Close"></button>
      </div>

      <div v-if="globalSuccessMessage" class="alert alert-success alert-dismissible fade show rounded-4 mb-4 shadow-sm" role="alert">
        <div class="d-flex align-items-center gap-2">
          <i class="bi bi-check-circle-fill fs-5 flex-shrink-0 text-success"></i>
          <div>
            {{ globalSuccessMessage }}
          </div>
        </div>
        <button type="button" class="btn-close" @click="globalSuccessMessage = ''" aria-label="Close"></button>
      </div>

      <!-- 5. Active Stay Status & Selector Card (Điều kiện tiên quyết UC14) -->
      <div class="card border-0 shadow-sm rounded-4 mb-4 bg-white overflow-hidden">
        <div class="card-header bg-navy text-white p-3 px-4 d-flex justify-content-between align-items-center flex-wrap gap-2">
          <div class="d-flex align-items-center gap-2">
            <i class="bi bi-door-closed-fill text-teal fs-5"></i>
            <h5 class="fw-bold mb-0">Thông Tin Phòng Lưu Trú Đang Phục Vụ</h5>
          </div>
          <span v-if="isLoadingStays" class="spinner-border spinner-border-sm text-teal" role="status"></span>
          <span v-else-if="activeStays.length > 0" class="badge bg-success-subtle text-success border border-success-subtle px-3 py-1">
            <i class="bi bi-check2 me-1"></i> Có {{ activeStays.length }} phòng đang lưu trú
          </span>
          <span v-else class="badge bg-warning-subtle text-warning border border-warning-subtle px-3 py-1">
            <i class="bi bi-info-circle me-1"></i> Chưa có phòng đang lưu trú
          </span>
        </div>

        <div class="card-body p-4">
          <!-- Trường hợp 1: Chưa đăng nhập -->
          <div v-if="!isLoggedIn" class="text-center py-4">
            <div class="icon-circle bg-warning-subtle text-warning mx-auto mb-3">
              <i class="bi bi-shield-lock-fill fs-2"></i>
            </div>
            <h5 class="fw-bold text-navy mb-2">Yêu Cầu Đăng Nhập Tài Khoản</h5>
            <p class="text-muted small max-w-500 mx-auto mb-3">
              Chức năng đăng ký dịch vụ phòng yêu cầu quý khách đăng nhập tài khoản và có ít nhất một đợt lưu trú đang hoạt động tại khách sạn.
            </p>
            <div class="d-flex justify-content-center gap-2">
              <router-link :to="{ path: '/dang-nhap', query: { redirect: '/services' } }" class="btn btn-navy rounded-3 px-4">
                <i class="bi bi-box-arrow-in-right me-1"></i> Đăng nhập ngay
              </router-link>
              <router-link to="/dang-ky" class="btn btn-outline-secondary rounded-3 px-4">
                <i class="bi bi-person-plus me-1"></i> Đăng ký tài khoản
              </router-link>
            </div>
          </div>

          <!-- Trường hợp 2: Đang tải dữ liệu lưu trú -->
          <div v-else-if="isLoadingStays" class="text-center py-4">
            <div class="spinner-border text-teal mb-2" role="status"></div>
            <p class="text-muted small mb-0">Đang kiểm tra thông tin đợt lưu trú của quý khách...</p>
          </div>

          <!-- Trường hợp 3: Đã đăng nhập nhưng không có đợt lưu trú nào đang hoạt động -->
          <div v-else-if="activeStays.length === 0" class="alert alert-warning-custom rounded-4 p-4 mb-0">
            <div class="d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-3">
              <div class="d-flex align-items-start gap-3">
                <div class="icon-circle-sm bg-warning text-dark flex-shrink-0">
                  <i class="bi bi-exclamation-triangle-fill fs-4"></i>
                </div>
                <div>
                  <h6 class="fw-bold text-navy mb-1">
                    {{ isStaff ? 'Không có đợt lưu trú nào đang hoạt động trong hệ thống' : 'Quý khách chưa có phòng lưu trú đang hoạt động' }}
                  </h6>
                  <p class="text-muted small mb-0">
                    Theo quy định khách sạn (UC14), chức năng đăng ký dịch vụ phòng chỉ áp dụng cho khách hàng đã hoàn tất thủ tục nhận phòng (Check-in) và đang ở tại khách sạn. Quý khách vẫn có thể tham khảo danh mục dịch vụ bên dưới.
                  </p>
                </div>
              </div>
              <div class="d-flex flex-shrink-0 gap-2">
                <router-link to="/booking" class="btn btn-teal text-white rounded-3 px-3 btn-sm">
                  <i class="bi bi-calendar-plus me-1"></i> Đặt phòng ngay
                </router-link>
                <router-link to="/my-bookings" class="btn btn-outline-navy rounded-3 px-3 btn-sm">
                  <i class="bi bi-journal-text me-1"></i> Xem lịch sử đặt phòng
                </router-link>
              </div>
            </div>
          </div>

          <!-- Trường hợp 4: Có đợt lưu trú đang hoạt động -->
          <div v-else>
            <!-- Nếu có nhiều hơn 1 phòng lưu trú, hiển thị selector -->
            <div v-if="activeStays.length > 1" class="mb-3">
              <label class="form-label fw-bold text-navy small mb-2">
                <i class="bi bi-check2-square text-teal me-1"></i>
                {{ isStaff ? 'Chọn đợt lưu trú / phòng của khách cần đặt dịch vụ:' : 'Quý khách có nhiều phòng đang lưu trú. Vui lòng chọn phòng cần phục vụ:' }}
              </label>
              <div class="row g-2">
                <div v-for="stay in activeStays" :key="stay.id" class="col-md-6 col-lg-4">
                  <div
                    class="stay-card p-3 rounded-3 border transition-all cursor-pointer h-100"
                    :class="{ 'border-teal bg-teal-subtle-light shadow-sm active': selectedStayId === stay.id }"
                    @click="selectedStayId = stay.id"
                  >
                    <div class="d-flex justify-content-between align-items-center mb-1">
                      <strong class="text-navy fs-6">
                        <i class="bi bi-door-closed me-1 text-teal"></i>
                        {{ stay.phong?.tenPhong || `Phòng ${stay.phong?.id || stay.id}` }}
                      </strong>
                      <span class="badge bg-success small">{{ stay.trangThai }}</span>
                    </div>
                    <div class="small text-teal fw-semibold">
                      {{ stay.phong?.loaiPhong?.tenLoai || 'Phòng tiêu chuẩn' }}
                    </div>
                    <div class="small text-muted mt-2">
                      <div><i class="bi bi-box-arrow-in-right me-1"></i> Nhận: {{ formatDateTime(stay.thoiGianNhan) }}</div>
                      <div v-if="stay.khachHang && isStaff" class="text-truncate">
                        <i class="bi bi-person me-1"></i> Khách: <strong>{{ stay.khachHang.hoTen }}</strong>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>

            <!-- Tóm tắt phòng đang được chọn -->
            <div v-if="currentSelectedStay" class="current-stay-banner bg-light border rounded-3 p-3 mt-2">
              <div class="row align-items-center g-2">
                <div class="col-md-7">
                  <div class="d-flex align-items-center gap-2">
                    <span class="badge bg-teal text-white px-2 py-1">Phòng đang chọn</span>
                    <h5 class="fw-bold text-navy mb-0">
                      {{ currentSelectedStay.phong?.tenPhong || `Phòng ${currentSelectedStay.phong?.id}` }}
                      <span class="text-teal small fs-6 ms-1">({{ currentSelectedStay.phong?.loaiPhong?.tenLoai || 'Tiêu chuẩn' }})</span>
                    </h5>
                  </div>
                  <div class="small text-muted mt-1">
                    <span>Mã lưu trú: <strong>#{{ currentSelectedStay.id }}</strong></span>
                    <span class="mx-2">•</span>
                    <span>Thời gian nhận: <strong>{{ formatDateTime(currentSelectedStay.thoiGianNhan) }}</strong></span>
                    <span v-if="currentSelectedStay.thoiGianTra" class="mx-2">•</span>
                    <span v-if="currentSelectedStay.thoiGianTra">Dự kiến trả: <strong>{{ formatDateTime(currentSelectedStay.thoiGianTra) }}</strong></span>
                  </div>
                </div>
                <div class="col-md-5 text-md-end">
                  <div v-if="currentSelectedStay.khachHang" class="small text-muted">
                    Khách hàng: <strong class="text-navy">{{ currentSelectedStay.khachHang.hoTen }}</strong>
                    <span v-if="currentSelectedStay.khachHang.soDienThoai"> ({{ currentSelectedStay.khachHang.soDienThoai }})</span>
                  </div>
                  <span class="badge bg-success-subtle text-success border border-success-subtle mt-1">
                    <i class="bi bi-check-circle me-1"></i> Trạng thái: {{ currentSelectedStay.trangThai }}
                  </span>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>

      <!-- 6. Main Navigation Tabs: Danh mục Dịch vụ vs Lịch sử Yêu cầu -->
      <ul class="nav nav-pills nav-fill mb-4 bg-white p-2 rounded-4 shadow-sm border">
        <li class="nav-item">
          <button
            class="nav-link rounded-3 fw-bold py-2 d-flex align-items-center justify-content-center gap-2"
            :class="{ active: currentTab === 'catalog' }"
            @click="currentTab = 'catalog'"
          >
            <i class="bi bi-grid-fill"></i>
            <span>Danh Mục Dịch Vụ Khách Sạn</span>
            <span class="badge rounded-pill bg-light text-navy ms-1">{{ filteredServices.length }}</span>
          </button>
        </li>
        <li class="nav-item">
          <button
            class="nav-link rounded-3 fw-bold py-2 d-flex align-items-center justify-content-center gap-2"
            :class="{ active: currentTab === 'history' }"
            @click="currentTab = 'history'"
          >
            <i class="bi bi-clock-history"></i>
            <span>Lịch Sử Yêu Cầu Dịch Vụ Của Bạn</span>
            <span v-if="pendingRequestsCount > 0" class="badge rounded-pill bg-warning text-dark ms-1">
              {{ pendingRequestsCount }} chờ xử lý
            </span>
            <span v-else class="badge rounded-pill bg-light text-navy ms-1">{{ serviceRequests.length }}</span>
          </button>
        </li>
      </ul>

      <!-- ================= TAB 1: DANH MỤC DỊCH VỤ ================= -->
      <div v-show="currentTab === 'catalog'">
        <!-- Bộ lọc & Tìm kiếm dịch vụ -->
        <div class="card border-0 shadow-sm rounded-4 mb-4 bg-white">
          <div class="card-body p-3">
            <div class="row g-3 align-items-center">
              <!-- Ô tìm kiếm -->
              <div class="col-md-5">
                <div class="input-group">
                  <span class="input-group-text bg-light border-end-0 text-muted">
                    <i class="bi bi-search"></i>
                  </span>
                  <input
                    type="text"
                    v-model="searchKeyword"
                    class="form-control border-start-0 bg-light"
                    placeholder="Tìm tên dịch vụ, món ăn, đồ uống, giặt ủi..."
                  />
                  <button v-if="searchKeyword" class="btn btn-light border" type="button" @click="searchKeyword = ''">
                    <i class="bi bi-x"></i>
                  </button>
                </div>
              </div>

              <!-- Lọc danh mục con -->
              <div class="col-md-4">
                <select v-model="selectedCategory" class="form-select bg-light">
                  <option value="all">Tất cả phân loại dịch vụ</option>
                  <option value="food">Ẩm thực & Đồ uống tại phòng</option>
                  <option value="laundry">Giặt là & Chăm sóc trang phục</option>
                  <option value="wellness">Thư giãn, Massage & Spa</option>
                  <option value="room">Tiện ích phòng & Hỗ trợ</option>
                </select>
              </div>

              <!-- Lọc trạng thái -->
              <div class="col-md-3">
                <select v-model="filterStatus" class="form-select bg-light">
                  <option value="all">Tất cả trạng thái</option>
                  <option value="active">Đang hoạt động</option>
                  <option value="inactive">Tạm ngừng cung cấp</option>
                </select>
              </div>
            </div>
          </div>
        </div>

        <!-- Trạng thái đang tải danh mục -->
        <div v-if="isLoadingServices" class="text-center py-5">
          <div class="spinner-border text-teal mb-3" style="width: 3rem; height: 3rem;" role="status"></div>
          <h5 class="text-navy fw-bold">Đang tải danh mục dịch vụ...</h5>
          <p class="text-muted small">Hệ thống đang đồng bộ dữ liệu dịch vụ hiện hành từ máy chủ.</p>
        </div>

        <!-- Trạng thái không có dịch vụ nào khớp bộ lọc -->
        <div v-else-if="filteredServices.length === 0" class="card border-0 shadow-sm rounded-4 p-5 text-center bg-white">
          <div class="icon-circle bg-light text-muted mx-auto mb-3">
            <i class="bi bi-search fs-2"></i>
          </div>
          <h5 class="fw-bold text-navy mb-2">Không tìm thấy dịch vụ phù hợp</h5>
          <p class="text-muted small max-w-500 mx-auto mb-3">
            Không có dịch vụ nào khớp với từ khóa "{{ searchKeyword }}" hoặc bộ lọc đã chọn. Quý khách vui lòng thử tìm kiếm với từ khóa khác.
          </p>
          <div>
            <button class="btn btn-outline-teal rounded-3 btn-sm" @click="resetFilters">
              <i class="bi bi-arrow-counterclockwise me-1"></i> Xóa bộ lọc tìm kiếm
            </button>
          </div>
        </div>

        <!-- Lưới danh sách dịch vụ -->
        <div v-else class="row g-4 mb-4">
          <div v-for="service in filteredServices" :key="service.id" class="col-md-6 col-lg-4">
            <div
              class="card service-card h-100 rounded-4 border-0 shadow-sm transition-all overflow-hidden bg-white"
              :class="{ 'opacity-75 bg-light': isServiceInactive(service) }"
            >
              <!-- Card Top Image / Icon Header -->
              <div class="service-card-top p-3 d-flex align-items-center justify-content-between" :class="getServiceHeaderClass(service)">
                <div class="d-flex align-items-center gap-2">
                  <div class="service-icon-box rounded-circle bg-white text-teal d-flex align-items-center justify-content-center shadow-sm">
                    <i :class="getServiceIcon(service)"></i>
                  </div>
                  <div>
                    <span class="badge bg-white text-navy small fw-semibold shadow-xs">#{{ service.id }}</span>
                  </div>
                </div>
                <span
                  class="badge rounded-pill px-3 py-1 fw-semibold"
                  :class="isServiceInactive(service) ? 'bg-secondary text-white' : 'bg-success text-white'"
                >
                  <i :class="isServiceInactive(service) ? 'bi bi-slash-circle me-1' : 'bi bi-check2-circle me-1'"></i>
                  {{ service.trangThai || 'Đang hoạt động' }}
                </span>
              </div>

              <!-- Card Body -->
              <div class="card-body p-4 d-flex flex-column justify-content-between">
                <div>
                  <h5 class="fw-bold text-navy mb-2 text-truncate-2" :title="service.tenDichVu">
                    {{ service.tenDichVu }}
                  </h5>
                  <p class="text-muted small mb-3 text-truncate-3" style="min-height: 48px;">
                    {{ service.moTa || 'Dịch vụ cao cấp phục vụ tận phòng của RoomBook Hotel & Resort.' }}
                  </p>
                </div>

                <div class="pt-3 border-top mt-auto">
                  <div class="d-flex justify-content-between align-items-baseline mb-3">
                    <span class="small text-muted">Đơn giá niêm yết:</span>
                    <div class="text-end">
                      <span class="fs-5 fw-bold text-teal">{{ formatCurrency(service.donGia) }}</span>
                      <span class="small text-muted ms-1">/lượt</span>
                    </div>
                  </div>

                  <!-- Nút đặt dịch vụ -->
                  <div>
                    <button
                      v-if="isServiceInactive(service)"
                      type="button"
                      class="btn btn-secondary w-100 rounded-3 py-2 fw-semibold"
                      disabled
                    >
                      <i class="bi bi-x-circle me-1"></i> Tạm ngừng cung cấp
                    </button>

                    <button
                      v-else-if="!isLoggedIn"
                      type="button"
                      class="btn btn-outline-navy w-100 rounded-3 py-2 fw-semibold"
                      @click="promptLogin"
                    >
                      <i class="bi bi-box-arrow-in-right me-1"></i> Đăng nhập để đặt
                    </button>

                    <button
                      v-else-if="activeStays.length === 0 && !isStaff"
                      type="button"
                      class="btn btn-outline-secondary w-100 rounded-3 py-2 fw-semibold"
                      disabled
                      title="Chức năng chỉ áp dụng khi có phòng lưu trú đang hoạt động"
                    >
                      <i class="bi bi-door-closed me-1"></i> Cần phòng đang ở
                    </button>

                    <button
                      v-else
                      type="button"
                      class="btn btn-teal w-100 rounded-3 py-2 fw-bold text-white shadow-sm d-flex align-items-center justify-content-center gap-2"
                      @click="openOrderModal(service)"
                      :disabled="isSubmitting"
                    >
                      <i class="bi bi-cart-plus-fill"></i>
                      <span>Đặt Dịch Vụ Này</span>
                    </button>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>

        <!-- Quy tắc nghiệp vụ BR04.5 & BR07.3 Footer Note -->
        <div class="card border-0 bg-light rounded-4 p-3 shadow-none">
          <div class="d-flex align-items-start gap-2 small text-muted">
            <i class="bi bi-shield-check text-teal fs-5 mt-1 flex-shrink-0"></i>
            <div>
              <strong>Quy chuẩn nghiệp vụ CDIO4:</strong>
              Đơn giá dịch vụ được máy chủ tự động chụp lại (snapshot) tại thời điểm gửi yêu cầu theo <strong>BR04.5</strong>, đảm bảo bảo toàn giá lịch sử khi khách sạn cập nhật bảng giá. Yêu cầu khởi tạo ở trạng thái <strong>Chờ xử lý</strong>; chi phí chỉ được tự động cộng vào hóa đơn thanh toán khi dịch vụ đã hoàn thành theo <strong>BR04.8</strong> và <strong>BR07.3</strong>.
            </div>
          </div>
        </div>
      </div>

      <!-- ================= TAB 2: LỊCH SỬ YÊU CẦU DỊCH VỤ ================= -->
      <div v-show="currentTab === 'history'">
        <!-- Filter Bar cho Lịch sử -->
        <div class="card border-0 shadow-sm rounded-4 mb-4 bg-white">
          <div class="card-body p-3">
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">
              <div class="d-flex align-items-center gap-2">
                <h6 class="fw-bold text-navy mb-0">
                  <i class="bi bi-list-check text-teal me-1"></i> Danh sách yêu cầu dịch vụ
                </h6>
                <span class="badge bg-light text-navy border">Tổng: {{ serviceRequests.length }}</span>
              </div>
              <div class="d-flex align-items-center gap-2 flex-wrap">
                <label class="small text-muted mb-0">Lọc theo trạng thái:</label>
                <select v-model="requestFilterStatus" class="form-select form-select-sm bg-light" style="width: auto;">
                  <option value="all">Tất cả trạng thái</option>
                  <option value="Chờ xử lý">Chờ xử lý</option>
                  <option value="Đã xác nhận">Đã xác nhận</option>
                  <option value="Đang xử lý">Đang xử lý</option>
                  <option value="Đang thực hiện">Đang thực hiện (Cũ)</option>
                  <option value="Đã hoàn thành">Đã hoàn thành</option>
                  <option value="Hoàn thành">Hoàn thành (Cũ)</option>
                  <option value="Từ chối">Từ chối</option>
                  <option value="Đã hủy">Đã hủy</option>
                </select>
                <button
                  type="button"
                  class="btn btn-sm btn-outline-teal rounded-3"
                  @click="fetchServiceRequests"
                  :disabled="isLoadingRequests"
                  title="Tải lại danh sách yêu cầu"
                >
                  <i class="bi bi-arrow-clockwise" :class="{ 'spin-animation': isLoadingRequests }"></i>
                </button>
              </div>
            </div>
          </div>
        </div>

        <!-- Trạng thái tải lịch sử -->
        <div v-if="isLoadingRequests" class="text-center py-5">
          <div class="spinner-border text-teal mb-3" role="status"></div>
          <h5 class="text-navy fw-bold">Đang tải lịch sử yêu cầu...</h5>
        </div>

        <!-- Chưa có yêu cầu nào -->
        <div v-else-if="filteredRequests.length === 0" class="card border-0 shadow-sm rounded-4 p-5 text-center bg-white">
          <div class="icon-circle bg-light text-muted mx-auto mb-3">
            <i class="bi bi-inbox fs-2"></i>
          </div>
          <h5 class="fw-bold text-navy mb-2">Chưa có yêu cầu dịch vụ nào</h5>
          <p class="text-muted small max-w-500 mx-auto mb-3">
            {{ requestFilterStatus !== 'all' ? `Không có yêu cầu nào ở trạng thái "${requestFilterStatus}".` : 'Quý khách chưa gửi yêu cầu dịch vụ phòng nào trong đợt lưu trú hiện tại.' }}
          </p>
          <div>
            <button class="btn btn-teal text-white rounded-3 px-4 btn-sm" @click="currentTab = 'catalog'">
              <i class="bi bi-plus-circle me-1"></i> Khám phá danh mục và đặt dịch vụ ngay
            </button>
          </div>
        </div>

        <!-- Bảng danh sách yêu cầu -->
        <div v-else class="card border-0 shadow-sm rounded-4 bg-white overflow-hidden">
          <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
              <thead class="table-light">
                <tr class="small text-navy text-uppercase">
                  <th scope="col" class="py-3 ps-4">Mã YC</th>
                  <th scope="col" class="py-3">Thời Gian Gửi</th>
                  <th scope="col" class="py-3">Dịch Vụ</th>
                  <th scope="col" class="py-3">Phòng</th>
                  <th scope="col" class="py-3 text-center">SL</th>
                  <th scope="col" class="py-3 text-end">Đơn Giá Snapshot</th>
                  <th scope="col" class="py-3 text-end">Thành Tiền</th>
                  <th scope="col" class="py-3">Ghi Chú</th>
                  <th scope="col" class="py-3 text-center">Trạng Thái</th>
                  <th scope="col" class="py-3 pe-4 text-center">Thao Tác</th>
                </tr>
              </thead>
              <tbody>
                <tr v-for="req in filteredRequests" :key="req.id">
                  <td class="ps-4 fw-bold text-navy font-monospace">
                    #{{ req.id }}
                  </td>
                  <td class="small text-muted">
                    {{ formatDateTime(req.ngayYeuCau || req.created_at) }}
                  </td>
                  <td>
                    <div class="fw-semibold text-navy">{{ req.dichVu?.tenDichVu || `Dịch vụ #${req.maDichVu}` }}</div>
                    <span v-if="req.dichVu?.moTa" class="small text-muted text-truncate d-inline-block" style="max-width: 180px;">
                      {{ req.dichVu.moTa }}
                    </span>
                  </td>
                  <td>
                    <span class="badge bg-light text-navy border fw-semibold">
                      <i class="bi bi-door-closed me-1 text-teal"></i>
                      {{ req.luuTru?.chiTietDatPhong?.phong?.tenPhong || `Phòng ${req.luuTru?.chiTietDatPhong?.phong?.id || req.maLuuTru}` }}
                    </span>
                  </td>
                  <td class="text-center fw-bold text-navy">
                    {{ req.soLuong }}
                  </td>
                  <td class="text-end small font-monospace text-muted">
                    {{ formatCurrency(req.donGiaApDung) }}
                  </td>
                  <td class="text-end fw-bold text-teal font-monospace">
                    {{ formatCurrency(req.donGiaApDung * req.soLuong) }}
                  </td>
                  <td>
                    <span v-if="req.ghiChu" class="small text-muted" :title="req.ghiChu">
                      {{ req.ghiChu }}
                    </span>
                    <span v-else class="small text-muted fst-italic">Không có</span>
                  </td>
                  <td class="text-center">
                    <span class="badge rounded-pill px-3 py-2 fw-semibold" :class="getStatusBadgeClass(req.trangThai)">
                      <i :class="getStatusIcon(req.trangThai)" class="me-1"></i>
                      {{ req.trangThai }}
                    </span>
                  </td>
                  <td class="pe-4 text-center">
                    <button
                      type="button"
                      class="btn btn-sm btn-outline-navy rounded-3 px-2 py-1"
                      @click="openDetailModal(req)"
                      title="Xem chi tiết yêu cầu"
                    >
                      <i class="bi bi-eye me-1"></i> Chi tiết
                    </button>
                  </td>
                </tr>
              </tbody>
            </table>
          </div>
        </div>
      </div>
    </div>

    <!-- ================= MODAL 1: ĐẶT DỊCH VỤ (FORM MODAL) ================= -->
    <div
      v-if="orderModalVisible"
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
              <i class="bi bi-cart-check-fill text-teal fs-4"></i>
              <h5 class="modal-title fw-bold mb-0">Xác Nhận Đăng Ký Dịch Vụ Phòng</h5>
            </div>
            <button
              type="button"
              class="btn-close btn-close-white"
              aria-label="Close"
              @click="closeOrderModal"
              :disabled="isSubmitting"
            ></button>
          </div>

          <!-- Modal Body -->
          <div class="modal-body p-4">
            <!-- Thông tin dịch vụ được chọn -->
            <div class="p-3 bg-light rounded-4 border mb-4">
              <div class="row align-items-center">
                <div class="col-sm-8">
                  <span class="badge bg-teal-subtle text-teal fw-semibold mb-1">Dịch vụ đã chọn</span>
                  <h4 class="fw-bold text-navy mb-1">{{ selectedService?.tenDichVu }}</h4>
                  <p class="text-muted small mb-0">{{ selectedService?.moTa || 'Dịch vụ phòng khách sạn RoomBook.' }}</p>
                </div>
                <div class="col-sm-4 text-sm-end mt-3 mt-sm-0">
                  <div class="small text-muted">Đơn giá niêm yết:</div>
                  <strong class="fs-4 text-teal">{{ formatCurrency(selectedService?.donGia || 0) }}</strong>
                  <div class="small text-muted" style="font-size: 0.75rem;">(Chụp snapshot khi gửi BR04.5)</div>
                </div>
              </div>
            </div>

            <!-- Form Fields -->
            <form @submit.prevent="submitServiceRequest">
              <!-- Chọn đợt lưu trú / Phòng -->
              <div class="mb-3">
                <label class="form-label fw-bold text-navy small">
                  Phòng lưu trú phục vụ: <span class="text-danger">*</span>
                </label>
                <div v-if="activeStays.length === 1">
                  <div class="p-3 rounded-3 bg-white border d-flex justify-content-between align-items-center">
                    <div>
                      <strong class="text-navy fs-6">
                        <i class="bi bi-door-closed text-teal me-1"></i>
                        {{ activeStays[0].phong?.tenPhong || `Phòng ${activeStays[0].id}` }}
                      </strong>
                      <span class="text-muted small ms-2">({{ activeStays[0].phong?.loaiPhong?.tenLoai || 'Tiêu chuẩn' }})</span>
                    </div>
                    <span class="badge bg-success">Đang lưu trú</span>
                  </div>
                </div>
                <div v-else-if="activeStays.length > 1">
                  <select
                    v-model.number="selectedStayId"
                    class="form-select bg-light"
                    :class="{ 'is-invalid': fieldErrors.maLuuTru }"
                    :disabled="isSubmitting"
                  >
                    <option v-for="stay in activeStays" :key="stay.id" :value="stay.id">
                      {{ stay.phong?.tenPhong || `Phòng ${stay.id}` }} - {{ stay.phong?.loaiPhong?.tenLoai || 'Tiêu chuẩn' }} (Mã lưu trú #{{ stay.id }})
                      {{ stay.khachHang ? ` - Khách: ${stay.khachHang.hoTen}` : '' }}
                    </option>
                  </select>
                  <div v-if="fieldErrors.maLuuTru" class="invalid-feedback">
                    {{ fieldErrors.maLuuTru[0] || fieldErrors.maLuuTru }}
                  </div>
                </div>
                <div v-else class="text-danger small">
                  <i class="bi bi-exclamation-circle me-1"></i> Không có đợt lưu trú khả dụng để gửi yêu cầu.
                </div>
              </div>

              <!-- Số lượng -->
              <div class="mb-3">
                <label class="form-label fw-bold text-navy small">
                  Số lượng sử dụng: <span class="text-danger">*</span>
                </label>
                <div class="d-flex align-items-center gap-3">
                  <div class="input-group" style="width: 160px;">
                    <button
                      class="btn btn-outline-secondary"
                      type="button"
                      @click="decreaseQuantity"
                      :disabled="form.soLuong <= 1 || isSubmitting"
                    >
                      <i class="bi bi-dash-lg"></i>
                    </button>
                    <input
                      type="number"
                      v-model.number="form.soLuong"
                      class="form-control text-center fw-bold fs-6"
                      :class="{ 'is-invalid': fieldErrors.soLuong }"
                      min="1"
                      step="1"
                      :disabled="isSubmitting"
                    />
                    <button
                      class="btn btn-outline-secondary"
                      type="button"
                      @click="increaseQuantity"
                      :disabled="isSubmitting"
                    >
                      <i class="bi bi-plus-lg"></i>
                    </button>
                  </div>
                  <span class="small text-muted">Đơn vị: phần / lượt</span>
                </div>
                <div v-if="fieldErrors.soLuong" class="text-danger small mt-1">
                  {{ fieldErrors.soLuong[0] || fieldErrors.soLuong }}
                </div>
              </div>

              <!-- Ghi chú (varchar(20) NOT NULL theo cdio4.sql) -->
              <div class="mb-3">
                <div class="d-flex justify-content-between align-items-center mb-1">
                  <label class="form-label fw-bold text-navy small mb-0">
                    Ghi chú yêu cầu (Tối đa 20 ký tự theo CSDL):
                  </label>
                  <span class="small font-monospace" :class="form.ghiChu.length > 20 ? 'text-danger fw-bold' : 'text-muted'">
                    {{ form.ghiChu.length }}/20 ký tự
                  </span>
                </div>
                <input
                  type="text"
                  v-model="form.ghiChu"
                  class="form-control"
                  :class="{ 'is-invalid': fieldErrors.ghiChu || form.ghiChu.length > 20 }"
                  placeholder="Ví dụ: Giao gấp, Ít đường..."
                  maxlength="25"
                  :disabled="isSubmitting"
                />
                <div v-if="fieldErrors.ghiChu" class="invalid-feedback">
                  {{ fieldErrors.ghiChu[0] || fieldErrors.ghiChu }}
                </div>
                <div v-else-if="form.ghiChu.length > 20" class="text-danger small mt-1">
                  <i class="bi bi-exclamation-circle me-1"></i> Ghi chú không được vượt quá 20 ký tự theo quy định schema cơ sở dữ liệu.
                </div>
                <small class="text-muted d-block mt-1">
                  Không bắt buộc. Nếu để trống, hệ thống sẽ tự chuẩn hóa lưu chuỗi hợp lệ (không gửi NULL).
                </small>
              </div>

              <!-- Tạm tính chi phí -->
              <div class="p-3 bg-teal-subtle-light border border-teal-subtle rounded-3 mb-4">
                <div class="d-flex justify-content-between align-items-center">
                  <div>
                    <div class="fw-bold text-navy">Tạm tính chi phí dịch vụ:</div>
                    <small class="text-muted">
                      {{ form.soLuong }} x {{ formatCurrency(selectedService?.donGia || 0) }}
                    </small>
                  </div>
                  <div class="text-end">
                    <strong class="fs-4 text-teal">{{ formatCurrency((selectedService?.donGia || 0) * (form.soLuong || 1)) }}</strong>
                  </div>
                </div>
              </div>

              <!-- Cảnh báo quy trình thanh toán (BR04.8 / BR07.3) -->
              <div class="alert alert-info py-2 px-3 rounded-3 small d-flex align-items-start gap-2 mb-0">
                <i class="bi bi-info-circle-fill text-info flex-shrink-0 mt-1"></i>
                <div>
                  <strong>Lưu ý tiếp nhận:</strong> Sau khi gửi, yêu cầu sẽ được thông báo tức thời tới bộ phận Lễ tân (BR06.2) với trạng thái ban đầu là <strong>Chờ xử lý</strong>. Chi phí chỉ được tự động cộng vào hóa đơn thanh toán của phòng khi dịch vụ đã được hoàn thành (BR04.8 / BR07.3).
                </div>
              </div>
            </form>
          </div>

          <!-- Modal Footer -->
          <div class="modal-footer bg-light px-4 py-3 border-0 d-flex justify-content-between">
            <button
              type="button"
              class="btn btn-outline-secondary rounded-3 px-3"
              @click="closeOrderModal"
              :disabled="isSubmitting"
            >
              Hủy bỏ
            </button>
            <button
              type="button"
              class="btn btn-teal text-white rounded-3 px-4 fw-semibold d-flex align-items-center gap-2"
              @click="submitServiceRequest"
              :disabled="isSubmitting || !selectedStayId || form.soLuong < 1 || form.ghiChu.length > 20"
            >
              <span v-if="isSubmitting" class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>
              <i v-else class="bi bi-send-fill"></i>
              <span>{{ isSubmitting ? 'Đang gửi yêu cầu...' : 'Xác Nhận & Gửi Yêu Cầu' }}</span>
            </button>
          </div>
        </div>
      </div>
    </div>

    <!-- ================= MODAL 2: THÔNG BÁO THÀNH CÔNG (201 CREATED) ================= -->
    <div
      v-if="successModalVisible && createdRequestResult"
      class="modal fade show d-block"
      tabindex="-1"
      style="background: rgba(0, 0, 0, 0.65); z-index: 1060;"
      role="dialog"
      aria-modal="true"
    >
      <div class="modal-dialog modal-dialog-centered modal-md">
        <div class="modal-content border-0 shadow-lg rounded-4 overflow-hidden">
          <div class="modal-header bg-navy text-white py-3 px-4 border-0">
            <div class="d-flex align-items-center gap-2">
              <i class="bi bi-check-circle-fill text-teal fs-4"></i>
              <h5 class="modal-title fw-bold mb-0">Yêu Cầu Đã Gửi Thành Công!</h5>
            </div>
            <button
              type="button"
              class="btn-close btn-close-white"
              aria-label="Close"
              @click="closeSuccessModal"
            ></button>
          </div>

          <div class="modal-body p-4 text-center">
            <div class="success-icon-wrap mx-auto mb-3 d-flex align-items-center justify-content-center">
              <i class="bi bi-bell-fill fs-1 text-teal"></i>
            </div>
            <h4 class="fw-bold text-navy mb-1">Mã Yêu Cầu: #{{ createdRequestResult.id }}</h4>
            <div class="mt-2">
              <span class="badge bg-warning text-dark px-3 py-2 fs-6 rounded-pill">
                <i class="bi bi-clock-history me-1"></i> Trạng thái: {{ createdRequestResult.trangThai || 'Chờ xử lý' }}
              </span>
            </div>
            <p class="text-muted small mt-2 mb-3">
              Yêu cầu dịch vụ phòng của quý khách đã được lưu trên hệ thống và chuyển tức thời đến bộ phận Lễ tân (BR06.2).
            </p>

            <!-- Tóm tắt chi tiết bản ghi đã tạo -->
            <div class="bg-light p-3 rounded-4 border text-start mb-3 small">
              <div class="d-flex justify-content-between py-1 border-bottom">
                <span class="text-muted">Dịch vụ:</span>
                <strong class="text-navy">{{ createdRequestResult.dichVu?.tenDichVu || selectedService?.tenDichVu }}</strong>
              </div>
              <div class="d-flex justify-content-between py-1 border-bottom">
                <span class="text-muted">Phòng phục vụ:</span>
                <strong class="text-navy">
                  {{ createdRequestResult.luuTru?.chiTietDatPhong?.phong?.tenPhong || currentSelectedStay?.phong?.tenPhong || `Mã lưu trú #${createdRequestResult.maLuuTru}` }}
                </strong>
              </div>
              <div class="d-flex justify-content-between py-1 border-bottom">
                <span class="text-muted">Số lượng:</span>
                <strong class="text-navy">{{ createdRequestResult.soLuong }}</strong>
              </div>
              <div class="d-flex justify-content-between py-1 border-bottom">
                <span class="text-muted">Đơn giá chụp lại (BR04.5):</span>
                <strong class="text-navy font-monospace">{{ formatCurrency(createdRequestResult.donGiaApDung) }}</strong>
              </div>
              <div class="d-flex justify-content-between py-1 border-bottom">
                <span class="text-muted">Tổng thành tiền:</span>
                <strong class="text-teal fs-6 font-monospace">{{ formatCurrency(createdRequestResult.donGiaApDung * createdRequestResult.soLuong) }}</strong>
              </div>
              <div class="d-flex justify-content-between py-1 border-bottom">
                <span class="text-muted">Thời điểm ghi nhận:</span>
                <strong class="text-navy">{{ formatDateTime(createdRequestResult.ngayYeuCau || createdRequestResult.created_at) }}</strong>
              </div>
              <div class="d-flex justify-content-between py-1">
                <span class="text-muted">Ghi chú:</span>
                <strong class="text-navy">{{ createdRequestResult.ghiChu || '(Không có)' }}</strong>
              </div>
            </div>

            <div class="alert alert-warning py-2 px-3 rounded-3 small text-start mb-0">
              <i class="bi bi-shield-exclamation text-warning me-1"></i>
              Nhân viên Lễ tân sẽ tiếp nhận và điều phối bộ phận phục vụ phòng tới quý khách trong thời gian sớm nhất.
            </div>
          </div>

          <div class="modal-footer bg-light px-4 py-3 border-0 d-flex justify-content-between">
            <button
              type="button"
              class="btn btn-outline-secondary rounded-3 px-3"
              @click="closeSuccessModal"
            >
              <i class="bi bi-plus-circle me-1"></i> Đặt thêm dịch vụ
            </button>
            <button
              type="button"
              class="btn btn-teal text-white rounded-3 px-4 fw-semibold"
              @click="viewHistoryAfterSuccess"
            >
              <i class="bi bi-clock-history me-1"></i> Xem lịch sử yêu cầu
            </button>
          </div>
        </div>
      </div>
    </div>

    <!-- ================= MODAL 3: XEM CHI TIẾT YÊU CẦU ================= -->
    <div
      v-if="detailModalVisible && selectedDetailRequest"
      class="modal fade show d-block"
      tabindex="-1"
      style="background: rgba(0, 0, 0, 0.65); z-index: 1050;"
      role="dialog"
      aria-modal="true"
    >
      <div class="modal-dialog modal-dialog-centered modal-md">
        <div class="modal-content border-0 shadow-lg rounded-4 overflow-hidden">
          <div class="modal-header bg-navy text-white py-3 px-4 border-0">
            <div class="d-flex align-items-center gap-2">
              <i class="bi bi-info-circle-fill text-teal fs-4"></i>
              <h5 class="modal-title fw-bold mb-0">Chi Tiết Yêu Cầu Dịch Vụ #{{ selectedDetailRequest.id }}</h5>
            </div>
            <button
              type="button"
              class="btn-close btn-close-white"
              aria-label="Close"
              @click="detailModalVisible = false"
            ></button>
          </div>

          <div class="modal-body p-4">
            <div class="text-center mb-3">
              <span class="badge rounded-pill px-3 py-2 fs-6 fw-semibold" :class="getStatusBadgeClass(selectedDetailRequest.trangThai)">
                <i :class="getStatusIcon(selectedDetailRequest.trangThai)" class="me-1"></i>
                Trạng thái: {{ selectedDetailRequest.trangThai }}
              </span>
            </div>

            <div class="bg-light p-3 rounded-4 border small">
              <div class="d-flex justify-content-between py-2 border-bottom">
                <span class="text-muted">Mã yêu cầu:</span>
                <strong class="text-navy font-monospace">#{{ selectedDetailRequest.id }}</strong>
              </div>
              <div class="d-flex justify-content-between py-2 border-bottom">
                <span class="text-muted">Tên dịch vụ:</span>
                <strong class="text-navy">{{ selectedDetailRequest.dichVu?.tenDichVu || `Dịch vụ #${selectedDetailRequest.maDichVu}` }}</strong>
              </div>
              <div class="d-flex justify-content-between py-2 border-bottom">
                <span class="text-muted">Phòng phục vụ:</span>
                <strong class="text-navy">
                  {{ selectedDetailRequest.luuTru?.chiTietDatPhong?.phong?.tenPhong || `Phòng ${selectedDetailRequest.maLuuTru}` }}
                  <span v-if="selectedDetailRequest.luuTru?.chiTietDatPhong?.phong?.loaiPhong?.tenLoai" class="text-teal small">
                    ({{ selectedDetailRequest.luuTru.chiTietDatPhong.phong.loaiPhong.tenLoai }})
                  </span>
                </strong>
              </div>
              <div class="d-flex justify-content-between py-2 border-bottom">
                <span class="text-muted">Số lượng đặt:</span>
                <strong class="text-navy">{{ selectedDetailRequest.soLuong }}</strong>
              </div>
              <div class="d-flex justify-content-between py-2 border-bottom">
                <span class="text-muted">Đơn giá snapshot (BR04.5):</span>
                <strong class="text-navy font-monospace">{{ formatCurrency(selectedDetailRequest.donGiaApDung) }}</strong>
              </div>
              <div class="d-flex justify-content-between py-2 border-bottom">
                <span class="text-muted">Tổng chi phí:</span>
                <strong class="text-teal fs-6 font-monospace">{{ formatCurrency(selectedDetailRequest.donGiaApDung * selectedDetailRequest.soLuong) }}</strong>
              </div>
              <div class="d-flex justify-content-between py-2 border-bottom">
                <span class="text-muted">Thời điểm gửi yêu cầu:</span>
                <strong class="text-navy">{{ formatDateTime(selectedDetailRequest.ngayYeuCau || selectedDetailRequest.created_at) }}</strong>
              </div>
              <div class="d-flex justify-content-between py-2">
                <span class="text-muted">Ghi chú kèm theo:</span>
                <strong class="text-navy">{{ selectedDetailRequest.ghiChu || '(Không có ghi chú)' }}</strong>
              </div>
            </div>

            <!-- Ghi chú thanh toán -->
            <div class="mt-3 p-3 bg-light rounded-3 border small text-muted">
              <i class="bi bi-receipt me-1 text-teal"></i>
              <strong>Tình trạng hóa đơn:</strong>
              {{ selectedDetailRequest.trangThai === 'Hoàn thành' ? 'Đã được tính vào hóa đơn lưu trú khi trả phòng (BR04.8).' : 'Chưa tính vào hóa đơn (chỉ cộng khi dịch vụ hoàn thành).' }}
            </div>
          </div>

          <div class="modal-footer bg-light px-4 py-3 border-0">
            <button
              type="button"
              class="btn btn-navy rounded-3 px-4 ms-auto"
              @click="detailModalVisible = false"
            >
              Đóng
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

const router = useRouter()
const route = useRoute()

// 1. Phân quyền và người dùng hiện tại
const token = ref(localStorage.getItem('access_token') || '')
const currentUser = ref({})
try {
  const userStr = localStorage.getItem('user')
  if (userStr) {
    currentUser.value = JSON.parse(userStr)
  }
} catch {
  currentUser.value = {}
}

const isLoggedIn = computed(() => Boolean(token.value))
const isStaff = computed(() => {
  const role = (currentUser.value?.vaiTro || '').toLowerCase().trim()
  return role === 'lễ tân' || role === 'quản lý' || role === 'admin'
})

// 2. Trạng thái giao diện & nạp dữ liệu
const currentTab = ref('catalog') // 'catalog' | 'history'
const isLoadingStays = ref(false)
const isLoadingServices = ref(false)
const isLoadingRequests = ref(false)
const isSubmitting = ref(false)

// Thông báo hệ thống
const globalErrorMessage = ref('')
const globalSuccessMessage = ref('')
const fieldErrors = ref({})

// Dữ liệu danh mục và đợt lưu trú
const services = ref([])
const activeStays = ref([])
const selectedStayId = ref(null)
const serviceRequests = ref([])

// Bộ lọc danh mục
const searchKeyword = ref('')
const selectedCategory = ref('all')
const filterStatus = ref('all')

// Bộ lọc lịch sử
const requestFilterStatus = ref('all')

// Trạng thái Modals
const orderModalVisible = ref(false)
const detailModalVisible = ref(false)
const successModalVisible = ref(false)
const selectedService = ref(null)
const selectedDetailRequest = ref(null)
const createdRequestResult = ref(null)

// Biểu mẫu gửi yêu cầu dịch vụ (Form Model)
const form = reactive({
  soLuong: 1,
  ghiChu: '',
})

// Helper format tiền tệ VND
const formatCurrency = (val) => {
  if (val === null || val === undefined) return '0 ₫'
  return new Intl.NumberFormat('vi-VN', { style: 'currency', currency: 'VND' }).format(Number(val))
}

// Helper format ngày giờ
const formatDateTime = (val) => {
  if (!val) return '—'
  try {
    const d = new Date(val)
    if (isNaN(d.getTime())) return val
    return new Intl.DateTimeFormat('vi-VN', {
      day: '2-digit',
      month: '2-digit',
      year: 'numeric',
      hour: '2-digit',
      minute: '2-digit',
    }).format(d)
  } catch {
    return val
  }
}

// Lấy thông tin đợt lưu trú đang được chọn
const currentSelectedStay = computed(() => {
  if (!selectedStayId.value) return activeStays.value[0] || null
  return activeStays.value.find((s) => s.id === selectedStayId.value) || null
})

// Số lượng yêu cầu đang chờ xử lý
const pendingRequestsCount = computed(() => {
  return serviceRequests.value.filter((r) => r.trangThai === 'Chờ xử lý').length
})

// Lọc danh mục dịch vụ theo từ khóa, nhóm và trạng thái
const filteredServices = computed(() => {
  return services.value.filter((s) => {
    // 1. Lọc theo từ khóa
    if (searchKeyword.value) {
      const kw = searchKeyword.value.toLowerCase().trim()
      const matchName = (s.tenDichVu || '').toLowerCase().includes(kw)
      const matchDesc = (s.moTa || '').toLowerCase().includes(kw)
      if (!matchName && !matchDesc) return false
    }

    // 2. Lọc theo trạng thái
    if (filterStatus.value === 'active' && isServiceInactive(s)) return false
    if (filterStatus.value === 'inactive' && !isServiceInactive(s)) return false

    // 3. Lọc theo phân loại
    if (selectedCategory.value !== 'all') {
      const name = (s.tenDichVu || '').toLowerCase()
      const desc = (s.moTa || '').toLowerCase()
      const text = `${name} ${desc}`

      if (selectedCategory.value === 'food') {
        const isFood = text.includes('ăn') || text.includes('uống') || text.includes('bữa') || text.includes('nước') || text.includes('rượu') || text.includes('hoa quả') || text.includes('trà') || text.includes('cà phê')
        if (!isFood) return false
      } else if (selectedCategory.value === 'laundry') {
        const isLaundry = text.includes('giặt') || text.includes('ủi') || text.includes('là') || text.includes('hấp')
        if (!isLaundry) return false
      } else if (selectedCategory.value === 'wellness') {
        const isWellness = text.includes('spa') || text.includes('massage') || text.includes('xông') || text.includes('thư giãn') || text.includes('trị liệu')
        if (!isWellness) return false
      } else if (selectedCategory.value === 'room') {
        const isRoom = text.includes('phòng') || text.includes('giường') || text.includes('dọn') || text.includes('xe') || text.includes('đưa đón')
        if (!isRoom) return false
      }
    }

    return true
  })
})

// Lọc lịch sử yêu cầu
const filteredRequests = computed(() => {
  if (requestFilterStatus.value === 'all') return serviceRequests.value
  return serviceRequests.value.filter((r) => r.trangThai === requestFilterStatus.value)
})

// Kiểm tra dịch vụ có ngừng hoạt động hay không
const isServiceInactive = (s) => {
  const st = (s?.trangThai || '').toLowerCase().trim()
  return st === 'ngừng cung cấp' || st === 'ngừng hoạt động' || st === 'ngừng kinh doanh' || st === 'tạm ngừng'
}

// Icon tương ứng cho dịch vụ
const getServiceIcon = (s) => {
  const text = `${s.tenDichVu || ''} ${s.moTa || ''}`.toLowerCase()
  if (text.includes('giặt') || text.includes('ủi') || text.includes('là')) return 'bi-droplet-half'
  if (text.includes('ăn') || text.includes('bữa sáng') || text.includes('tối')) return 'bi-egg-fried'
  if (text.includes('uống') || text.includes('nước') || text.includes('rượu') || text.includes('cà phê')) return 'bi-cup-straw'
  if (text.includes('hoa quả') || text.includes('trái cây')) return 'bi-basket2-fill'
  if (text.includes('spa') || text.includes('massage') || text.includes('xông')) return 'bi-flower1'
  if (text.includes('xe') || text.includes('đưa đón')) return 'bi-car-front-fill'
  return 'bi-bell-fill'
}

const getServiceHeaderClass = (s) => {
  if (isServiceInactive(s)) return 'bg-light border-bottom'
  const text = `${s.tenDichVu || ''}`.toLowerCase()
  if (text.includes('giặt')) return 'bg-primary-subtle'
  if (text.includes('ăn') || text.includes('bữa')) return 'bg-warning-subtle'
  if (text.includes('spa')) return 'bg-danger-subtle'
  return 'bg-teal-subtle'
}

const getStatusBadgeClass = (status) => {
  switch (status) {
    case 'Chờ xử lý':
      return 'bg-warning text-dark'
    case 'Đã xác nhận':
      return 'bg-info text-dark'
    case 'Đang xử lý':
    case 'Đang thực hiện':
      return 'bg-primary text-white'
    case 'Đã hoàn thành':
    case 'Hoàn thành':
      return 'bg-success text-white'
    case 'Từ chối':
      return 'bg-danger text-white'
    case 'Đã hủy':
      return 'bg-secondary text-white'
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
    case 'Đang thực hiện':
      return 'bi-gear-wide-connected'
    case 'Đã hoàn thành':
    case 'Hoàn thành':
      return 'bi-check-circle-fill'
    case 'Từ chối':
      return 'bi-slash-circle'
    case 'Đã hủy':
      return 'bi-x-circle-fill'
    default:
      return 'bi-dot'
  }
}

// 3. API Calls (Trực tiếp bằng Axios - Không tạo services/ theo Coding Conventions)
const getAuthHeaders = () => {
  const currentToken = localStorage.getItem('access_token') || token.value
  return currentToken ? { Authorization: `Bearer ${currentToken}` } : {}
}

// Nạp danh mục dịch vụ từ Backend
const fetchServices = async () => {
  isLoadingServices.value = true
  try {
    const res = await axios.get('/api/v1/services', {
      headers: getAuthHeaders(),
    })
    if (res.data && res.data.success) {
      services.value = res.data.data || []
    }
  } catch (err) {
    console.error('Lỗi khi tải danh mục dịch vụ:', err)
    if (err.response?.status === 401) {
      token.value = ''
    } else {
      globalErrorMessage.value = err.response?.data?.message || 'Không thể tải danh mục dịch vụ từ máy chủ.'
    }
  } finally {
    isLoadingServices.value = false
  }
}

// Nạp các đợt lưu trú đang hoạt động của khách hàng / khách sạn (UC14)
const fetchActiveStays = async () => {
  if (!isLoggedIn.value) return
  isLoadingStays.value = true
  try {
    const res = await axios.get('/api/v1/service-requests/active-stays', {
      headers: getAuthHeaders(),
    })
    if (res.data && res.data.success) {
      activeStays.value = res.data.data || []
      // Nếu có lưu trú và chưa chọn, tự động chọn lưu trú đầu tiên
      if (activeStays.value.length > 0 && !selectedStayId.value) {
        selectedStayId.value = activeStays.value[0].id
      }
    }
  } catch (err) {
    console.error('Lỗi khi tải danh sách đợt lưu trú:', err)
    if (err.response?.status === 401) {
      token.value = ''
      localStorage.removeItem('access_token')
    } else if (err.response?.status === 403) {
      globalErrorMessage.value = err.response?.data?.message || 'Bạn không có quyền truy cập đợt lưu trú.'
    }
  } finally {
    isLoadingStays.value = false
  }
}

// Nạp lịch sử yêu cầu dịch vụ
const fetchServiceRequests = async () => {
  if (!isLoggedIn.value) return
  isLoadingRequests.value = true
  try {
    const res = await axios.get('/api/v1/service-requests', {
      headers: getAuthHeaders(),
    })
    if (res.data && res.data.success) {
      serviceRequests.value = res.data.data || []
    }
  } catch (err) {
    console.error('Lỗi khi tải danh sách yêu cầu dịch vụ:', err)
  } finally {
    isLoadingRequests.value = false
  }
}

// Làm mới toàn bộ dữ liệu
const refreshAllData = async () => {
  globalErrorMessage.value = ''
  globalSuccessMessage.value = ''
  await Promise.all([fetchServices(), fetchActiveStays(), fetchServiceRequests()])
  globalSuccessMessage.value = 'Đã cập nhật dữ liệu mới nhất từ máy chủ.'
  setTimeout(() => {
    if (globalSuccessMessage.value === 'Đã cập nhật dữ liệu mới nhất từ máy chủ.') {
      globalSuccessMessage.value = ''
    }
  }, 3000)
}

// 4. Các hành động biểu mẫu & Modal
const openOrderModal = (service) => {
  if (isServiceInactive(service)) return
  if (!isLoggedIn.value) {
    promptLogin()
    return
  }
  if (activeStays.value.length === 0 && !isStaff.value) {
    globalErrorMessage.value = 'Quý khách cần có ít nhất một phòng lưu trú đang hoạt động (Đang ở) để gửi yêu cầu dịch vụ.'
    return
  }

  selectedService.value = service
  form.soLuong = 1
  form.ghiChu = ''
  fieldErrors.value = {}
  globalErrorMessage.value = ''

  if (!selectedStayId.value && activeStays.value.length > 0) {
    selectedStayId.value = activeStays.value[0].id
  }

  orderModalVisible.value = true
}

const closeOrderModal = () => {
  orderModalVisible.value = false
  fieldErrors.value = {}
}

const increaseQuantity = () => {
  form.soLuong = (Number(form.soLuong) || 0) + 1
}

const decreaseQuantity = () => {
  if (form.soLuong > 1) {
    form.soLuong = Number(form.soLuong) - 1
  }
}

const promptLogin = () => {
  router.push({
    path: '/dang-nhap',
    query: { redirect: route.fullPath },
  })
}

const resetFilters = () => {
  searchKeyword.value = ''
  selectedCategory.value = 'all'
  filterStatus.value = 'all'
}

// 5. Gửi yêu cầu dịch vụ phòng (POST /api/v1/service-requests)
const submitServiceRequest = async () => {
  if (!selectedService.value || !selectedStayId.value) {
    globalErrorMessage.value = 'Vui lòng chọn dịch vụ và phòng lưu trú cần phục vụ.'
    return
  }

  // Client-side Validation
  fieldErrors.value = {}
  if (!form.soLuong || Number(form.soLuong) < 1) {
    fieldErrors.value.soLuong = 'Số lượng sử dụng phải là số nguyên lớn hơn hoặc bằng 1.'
    return
  }
  if (form.ghiChu && form.ghiChu.length > 20) {
    fieldErrors.value.ghiChu = 'Ghi chú không được vượt quá 20 ký tự theo quy định hệ thống.'
    return
  }

  isSubmitting.value = true
  globalErrorMessage.value = ''

  // Payload chuẩn hóa: Client KHÔNG gửi donGiaApDung, ngayYeuCau, trangThai (Backend tự tính toán)
  const payload = {
    maLuuTru: Number(selectedStayId.value),
    maDichVu: Number(selectedService.value.id),
    soLuong: Number(form.soLuong),
    ghiChu: form.ghiChu ? form.ghiChu.trim() : '',
  }

  try {
    const res = await axios.post('/api/v1/service-requests', payload, {
      headers: getAuthHeaders(),
    })

    if (res.status === 201 && res.data && res.data.success) {
      createdRequestResult.value = res.data.data
      closeOrderModal()
      successModalVisible.value = true

      // Tải lại danh sách yêu cầu dịch vụ
      await fetchServiceRequests()
    }
  } catch (err) {
    console.error('Lỗi khi gửi yêu cầu dịch vụ:', err)
    const status = err.response?.status
    const data = err.response?.data

    if (status === 401) {
      token.value = ''
      promptLogin()
    } else if (status === 403) {
      globalErrorMessage.value = data?.message || 'Bạn không có quyền gửi yêu cầu dịch vụ cho phòng lưu trú này.'
    } else if (status === 404) {
      globalErrorMessage.value = data?.message || 'Không tìm thấy dịch vụ hoặc đợt lưu trú yêu cầu.'
      await refreshAllData()
    } else if (status === 409) {
      // Dịch vụ ngừng cung cấp HOẶC đợt lưu trú đã checkout
      globalErrorMessage.value = data?.message || 'Xung đột trạng thái: Dịch vụ ngừng cung cấp hoặc phòng đã trả phòng.'
      closeOrderModal()
      await refreshAllData()
    } else if (status === 422) {
      fieldErrors.value = data?.errors || {}
      globalErrorMessage.value = data?.message || 'Dữ liệu yêu cầu chưa hợp lệ. Vui lòng kiểm tra lại.'
    } else {
      globalErrorMessage.value = data?.message || 'Không thể tạo yêu cầu dịch vụ do lỗi hệ thống (500). Vui lòng thử lại sau.'
    }
  } finally {
    isSubmitting.value = false
  }
}

// Đóng modal thông báo thành công
const closeSuccessModal = () => {
  successModalVisible.value = false
  createdRequestResult.value = null
}

const viewHistoryAfterSuccess = () => {
  closeSuccessModal()
  currentTab.value = 'history'
}

// Xem chi tiết yêu cầu dịch vụ
const openDetailModal = async (req) => {
  selectedDetailRequest.value = req
  detailModalVisible.value = true

  // Gọi API lấy thông tin chi tiết mới nhất (GET /api/v1/service-requests/{id})
  try {
    const res = await axios.get(`/api/v1/service-requests/${req.id}`, {
      headers: getAuthHeaders(),
    })
    if (res.data && res.data.success) {
      selectedDetailRequest.value = res.data.data
    }
  } catch (err) {
    console.warn('Không thể tải chi tiết yêu cầu thời gian thực, dùng dữ liệu có sẵn:', err)
  }
}

// Quick-Test Helper: Tự động điền dữ liệu mẫu
const quickFillOrder = (serviceIndexOrId, quantity, note) => {
  globalErrorMessage.value = ''
  let targetService = null

  if (typeof serviceIndexOrId === 'number') {
    targetService = services.value.find((s) => s.id === serviceIndexOrId) || services.value[0]
  }

  if (!targetService) {
    globalErrorMessage.value = 'Chưa có dịch vụ nào trong danh mục để điền mẫu.'
    return
  }

  selectedService.value = targetService
  form.soLuong = quantity
  form.ghiChu = note
  fieldErrors.value = {}

  if (activeStays.value.length > 0 && !selectedStayId.value) {
    selectedStayId.value = activeStays.value[0].id
  }

  orderModalVisible.value = true
}

// Khởi tạo vòng đời component
onMounted(() => {
  fetchServices()
  if (isLoggedIn.value) {
    fetchActiveStays()
    fetchServiceRequests()
  }
})
</script>

<style scoped>
.service-order-page {
  background-color: #f8fafc;
  min-height: calc(100vh - 150px);
}

/* Colors & Tokens */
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

.btn-navy:hover,
.btn-navy:focus {
  background-color: #152943;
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

.btn-teal {
  background-color: #0f766e;
  border-color: #0f766e;
}

.btn-teal:hover,
.btn-teal:focus {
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

.border-teal {
  border-color: #0f766e !important;
}

.border-teal-subtle {
  border-color: #99f6e4 !important;
}

/* Icon & Circle Boxes */
.header-icon-box {
  width: 54px;
  height: 54px;
}

.icon-circle {
  width: 64px;
  height: 64px;
  border-radius: 50%;
  display: flex;
  align-items: center;
  justify-content: center;
}

.icon-circle-sm {
  width: 44px;
  height: 44px;
  border-radius: 12px;
  display: flex;
  align-items: center;
  justify-content: center;
}

.service-icon-box {
  width: 40px;
  height: 40px;
  font-size: 1.25rem;
}

.success-icon-wrap {
  width: 72px;
  height: 72px;
  border-radius: 50%;
  background-color: #ccfbf1;
}

/* Service Card */
.service-card {
  transition: transform 0.2s ease, box-shadow 0.2s ease;
  border: 1px solid rgba(0, 0, 0, 0.05) !important;
}

.service-card:hover {
  transform: translateY(-4px);
  box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.08) !important;
}

.text-truncate-2 {
  display: -webkit-box;
  -webkit-line-clamp: 2;
  -webkit-box-orient: vertical;
  overflow: hidden;
}

.text-truncate-3 {
  display: -webkit-box;
  -webkit-line-clamp: 3;
  -webkit-box-orient: vertical;
  overflow: hidden;
}

/* Stay Card Selection */
.stay-card {
  background-color: #ffffff;
  transition: all 0.2s ease;
}

.stay-card:hover {
  border-color: #0f766e !important;
}

.stay-card.active {
  border-width: 2px !important;
}

.cursor-pointer {
  cursor: pointer;
}

.max-w-500 {
  max-width: 500px;
}

.alert-warning-custom {
  background-color: #fffbeb;
  border: 1px solid #fef3c7;
}

/* Nav Pills */
.nav-pills .nav-link {
  color: #1e3a5f;
  background-color: transparent;
  transition: all 0.2s ease;
}

.nav-pills .nav-link.active {
  background-color: #1e3a5f;
  color: #ffffff;
}

.nav-pills .nav-link.active .badge {
  background-color: #0f766e !important;
  color: #ffffff !important;
}

/* Animations */
.spin-animation {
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

.shadow-xs {
  box-shadow: 0 1px 2px 0 rgba(0, 0, 0, 0.05);
}
</style>

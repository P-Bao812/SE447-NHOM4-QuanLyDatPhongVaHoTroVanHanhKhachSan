<template>
  <div class="minibar-catalog-page py-4">
    <div class="container-xl">
      <!-- 1. Breadcrumb -->
      <nav aria-label="breadcrumb" class="mb-3">
        <ol class="breadcrumb small">
          <li class="breadcrumb-item">
            <router-link to="/admin/dashboard" class="text-decoration-none text-teal">Quản trị</router-link>
          </li>
          <li class="breadcrumb-item active" aria-current="page">
            Danh mục Minibar & Tài sản phòng (UC24)
          </li>
        </ol>
      </nav>

      <!-- 2. Header -->
      <div class="row align-items-center mb-4 g-3">
        <div class="col-lg-8">
          <div class="d-flex align-items-center gap-3">
            <div class="header-icon-box bg-navy text-white rounded-3 d-flex align-items-center justify-content-center shadow-sm">
              <i class="bi bi-cup-straw fs-3"></i>
            </div>
            <div>
              <h2 class="fw-bold text-navy mb-1">Quản Lý Danh Mục Minibar & Tài Sản Phòng</h2>
              <p class="text-muted mb-0 small">
                Thêm mới, chỉnh sửa đơn giá, cập nhật trạng thái và quản lý trang thiết bị tài sản gắn với từng phòng vật lý (Phân quyền Quản lý).
              </p>
            </div>
          </div>
        </div>

        <div class="col-lg-4 text-lg-end">
          <div class="d-flex flex-wrap justify-content-lg-end gap-2">
            <router-link
              to="/minibar-assets"
              class="btn btn-sm btn-outline-teal rounded-3 d-inline-flex align-items-center gap-1 fw-semibold"
            >
              <i class="bi bi-pencil-square"></i> Ghi nhận phát sinh
            </router-link>
            <button
              type="button"
              class="btn btn-sm btn-outline-navy rounded-3 d-inline-flex align-items-center gap-1 fw-semibold"
              :disabled="isLoading"
              @click="refreshAllData"
            >
              <i class="bi bi-arrow-clockwise" :class="{ 'spin-icon': isLoading }"></i> Làm mới
            </button>
          </div>
        </div>
      </div>

      <!-- 3. Cảnh báo phân quyền nếu không phải Quản lý -->
      <div
        v-if="!isManagerOrAdmin"
        class="alert alert-warning rounded-4 border-0 shadow-sm d-flex align-items-center gap-2 mb-4"
        role="alert"
      >
        <i class="bi bi-shield-exclamation fs-5 text-warning"></i>
        <div class="small">
          Tài khoản hiện tại có vai trò <strong>{{ currentUser.vaiTro || 'Khách' }}</strong>. Chỉ vai trò
          <strong>Quản lý</strong> mới có quyền thêm, sửa, đổi trạng thái hoặc xóa danh mục Minibar & Tài sản phòng.
        </div>
      </div>

      <!-- 4. Banner Thông báo Thành công / Lỗi / Xung đột 409 -->
      <div
        v-if="successMessage"
        class="alert alert-success alert-dismissible fade show rounded-4 shadow-sm border-0 d-flex align-items-center gap-2 mb-4"
        role="alert"
      >
        <i class="bi bi-check-circle-fill fs-5 text-success"></i>
        <div class="flex-grow-1 small">
          <strong>Thành công!</strong> {{ successMessage }}
        </div>
        <button type="button" class="btn-close" aria-label="Đóng" @click="successMessage = ''"></button>
      </div>

      <div
        v-if="conflictMessage"
        class="alert alert-warning alert-dismissible fade show rounded-4 shadow-sm border-0 d-flex align-items-center gap-2 mb-4"
        role="alert"
      >
        <i class="bi bi-exclamation-diamond-fill fs-5 text-warning"></i>
        <div class="flex-grow-1 small">
          <strong>Không thể thực hiện (409 Conflict):</strong> {{ conflictMessage }}
        </div>
        <button type="button" class="btn-close" aria-label="Đóng" @click="conflictMessage = ''"></button>
      </div>

      <div
        v-if="errorMessage"
        class="alert alert-danger alert-dismissible fade show rounded-4 shadow-sm border-0 d-flex align-items-start gap-2 mb-4"
        role="alert"
      >
        <i class="bi bi-exclamation-triangle-fill fs-5 text-danger mt-1"></i>
        <div class="flex-grow-1 small">
          <div class="fw-bold">Đã có lỗi xảy ra!</div>
          <div>{{ errorMessage }}</div>
        </div>
        <button type="button" class="btn-close" aria-label="Đóng" @click="errorMessage = ''"></button>
      </div>

      <!-- 5. Thẻ thống kê tổng quan (4 KPI Cards) -->
      <div class="row g-3 mb-4">
        <div class="col-6 col-md-3">
          <div class="card border-0 shadow-sm rounded-4 h-100 metric-card bg-white">
            <div class="card-body p-3 d-flex align-items-center justify-content-between">
              <div>
                <small class="text-muted fw-semibold d-block">Sản Phẩm Minibar</small>
                <h3 class="fw-bold text-navy mb-0 mt-1">{{ stats.totalMinibar }}</h3>
                <small class="text-teal" style="font-size: 0.72rem;">
                  Đang kinh doanh: {{ stats.activeMinibar }}
                </small>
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
                <small class="text-muted fw-semibold d-block">Minibar Tạm Ngừng</small>
                <h3 class="fw-bold text-secondary mb-0 mt-1">{{ stats.inactiveMinibar }}</h3>
                <small class="text-muted" style="font-size: 0.72rem;">Ngừng bán / Hết hàng</small>
              </div>
              <div class="metric-icon bg-secondary-subtle text-secondary rounded-3 d-flex align-items-center justify-content-center">
                <i class="bi bi-pause-circle fs-4"></i>
              </div>
            </div>
          </div>
        </div>

        <div class="col-6 col-md-3">
          <div class="card border-0 shadow-sm rounded-4 h-100 metric-card bg-white">
            <div class="card-body p-3 d-flex align-items-center justify-content-between">
              <div>
                <small class="text-muted fw-semibold d-block">Tài Sản Phòng</small>
                <h3 class="fw-bold text-navy mb-0 mt-1">{{ stats.totalAssets }}</h3>
                <small class="text-success" style="font-size: 0.72rem;">
                  Tốt / Mới: {{ stats.goodAssets }}
                </small>
              </div>
              <div class="metric-icon bg-primary-subtle text-primary rounded-3 d-flex align-items-center justify-content-center">
                <i class="bi bi-tv fs-4"></i>
              </div>
            </div>
          </div>
        </div>

        <div class="col-6 col-md-3">
          <div class="card border-0 shadow-sm rounded-4 h-100 metric-card bg-white">
            <div class="card-body p-3 d-flex align-items-center justify-content-between">
              <div>
                <small class="text-muted fw-semibold d-block">Cần Bảo Trì / Sự Cố</small>
                <h3 class="fw-bold text-danger mb-0 mt-1">{{ stats.issueAssets }}</h3>
                <small class="text-muted" style="font-size: 0.72rem;">Hư hỏng / Mất mát / Bảo trì</small>
              </div>
              <div class="metric-icon bg-danger-subtle text-danger rounded-3 d-flex align-items-center justify-content-center">
                <i class="bi bi-tools fs-4"></i>
              </div>
            </div>
          </div>
        </div>
      </div>

      <!-- 6. Thanh chuyển Tab -->
      <div class="d-flex flex-wrap align-items-center justify-content-between gap-3 mb-4">
        <ul class="nav nav-pills custom-nav-pills p-1.5 bg-white rounded-4 shadow-sm border">
          <li class="nav-item">
            <button
              type="button"
              class="nav-link rounded-3 fw-semibold d-flex align-items-center gap-2"
              :class="{ active: activeTab === 'minibar' }"
              @click="switchTab('minibar')"
            >
              <i class="bi bi-cup-straw"></i> Danh Mục Sản Phẩm Minibar
              <span class="badge rounded-pill" :class="activeTab === 'minibar' ? 'bg-white text-navy' : 'bg-light text-secondary border'">
                {{ minibarPagination.total }}
              </span>
            </button>
          </li>
          <li class="nav-item">
            <button
              type="button"
              class="nav-link rounded-3 fw-semibold d-flex align-items-center gap-2"
              :class="{ active: activeTab === 'assets' }"
              @click="switchTab('assets')"
            >
              <i class="bi bi-box-seam"></i> Danh Mục Tài Sản Phòng
              <span class="badge rounded-pill" :class="activeTab === 'assets' ? 'bg-white text-navy' : 'bg-light text-secondary border'">
                {{ assetPagination.total }}
              </span>
            </button>
          </li>
        </ul>

        <div>
          <button
            v-if="activeTab === 'minibar' && isManagerOrAdmin"
            type="button"
            class="btn btn-teal text-white rounded-3 fw-semibold shadow-sm d-inline-flex align-items-center gap-2 px-3"
            @click="openMinibarModal()"
          >
            <i class="bi bi-plus-circle"></i> Thêm Sản Phẩm Minibar
          </button>
          <button
            v-if="activeTab === 'assets' && isManagerOrAdmin"
            type="button"
            class="btn btn-navy text-white rounded-3 fw-semibold shadow-sm d-inline-flex align-items-center gap-2 px-3"
            @click="openAssetModal()"
          >
            <i class="bi bi-plus-circle"></i> Thêm Tài Sản Phòng
          </button>
        </div>
      </div>

      <!-- ====================== TAB 1: DANH MỤC SẢN PHẨM MINIBAR ====================== -->
      <div v-if="activeTab === 'minibar'" class="card border-0 shadow-sm rounded-4 bg-white overflow-hidden">
        <!-- Bộ lọc -->
        <div class="card-header bg-white border-bottom p-3">
          <div class="row g-2 align-items-center">
            <div class="col-md-5">
              <div class="input-group input-group-sm">
                <span class="input-group-text bg-light border-end-0 text-muted">
                  <i class="bi bi-search"></i>
                </span>
                <input
                  v-model="minibarFilter.search"
                  type="text"
                  class="form-control border-start-0"
                  placeholder="Tìm kiếm theo tên sản phẩm hoặc đơn vị tính..."
                  @keyup.enter="fetchMinibarProducts(1)"
                />
              </div>
            </div>
            <div class="col-md-3">
              <select
                v-model="minibarFilter.trangThai"
                class="form-select form-select-sm"
                @change="fetchMinibarProducts(1)"
              >
                <option value="">Tất cả trạng thái</option>
                <option v-for="st in MINIBAR_STATUS_OPTIONS" :key="st" :value="st">{{ st }}</option>
              </select>
            </div>
            <div class="col-md-4 d-flex gap-2 justify-content-md-end">
              <button
                type="button"
                class="btn btn-sm btn-navy text-white rounded-3 px-3"
                :disabled="isLoadingMinibar"
                @click="fetchMinibarProducts(1)"
              >
                <i class="bi bi-funnel me-1"></i> Lọc
              </button>
              <button
                type="button"
                class="btn btn-sm btn-outline-secondary rounded-3"
                :disabled="isLoadingMinibar"
                @click="resetMinibarFilter"
              >
                Đặt lại
              </button>
            </div>
          </div>
        </div>

        <!-- Trạng thái Loading -->
        <div v-if="isLoadingMinibar" class="text-center py-5">
          <div class="spinner-border text-teal" role="status"></div>
          <p class="text-muted small mt-2 mb-0">Đang tải danh mục sản phẩm minibar...</p>
        </div>

        <!-- Trạng thái Trống -->
        <div v-else-if="minibarList.length === 0" class="text-center py-5 px-3">
          <i class="bi bi-cup-straw fs-1 text-muted opacity-50"></i>
          <h6 class="fw-bold text-navy mt-3 mb-1">Chưa tìm thấy sản phẩm minibar nào</h6>
          <p class="text-muted small mb-3">Thử thay đổi bộ lọc tìm kiếm hoặc thêm mới sản phẩm vào danh mục.</p>
          <button
            v-if="isManagerOrAdmin"
            type="button"
            class="btn btn-sm btn-teal text-white rounded-3 px-3"
            @click="openMinibarModal()"
          >
            <i class="bi bi-plus-circle me-1"></i> Thêm Sản Phẩm Đầu Tiên
          </button>
        </div>

        <!-- Bảng dữ liệu Minibar -->
        <div v-else class="table-responsive">
          <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
              <tr class="small text-uppercase text-muted">
                <th class="ps-3" style="width: 90px;">Mã SP</th>
                <th>Tên Sản Phẩm</th>
                <th style="width: 120px;">Đơn Vị Tính</th>
                <th class="text-end" style="width: 150px;">Đơn Giá</th>
                <th class="text-center" style="width: 130px;">Lượt Phát Sinh</th>
                <th class="text-center" style="width: 170px;">Trạng Thái</th>
                <th v-if="isManagerOrAdmin" class="text-end pe-3" style="width: 185px;">Thao Tác</th>
              </tr>
            </thead>
            <tbody>
              <tr v-for="item in minibarList" :key="item.id">
                <td class="ps-3 fw-semibold text-muted small">#MB-{{ item.id }}</td>
                <td>
                  <div class="fw-semibold text-navy">{{ item.tenSanPham }}</div>
                </td>
                <td>
                  <span class="badge bg-light text-dark border fw-normal">{{ item.donViTinh }}</span>
                </td>
                <td class="text-end fw-bold text-teal">{{ formatCurrency(item.donGia) }}</td>
                <td class="text-center">
                  <span
                    class="badge rounded-pill"
                    :class="(item.phat_sinh_minibars_count || 0) > 0 ? 'bg-info-subtle text-info-emphasis border border-info-subtle' : 'bg-light text-muted border'"
                  >
                    {{ item.phat_sinh_minibars_count || 0 }} lượt
                  </span>
                </td>
                <td class="text-center">
                  <span class="badge rounded-pill px-2.5 py-1.5" :class="getMinibarStatusBadge(item.trangThai)">
                    {{ item.trangThai }}
                  </span>
                </td>
                <td v-if="isManagerOrAdmin" class="text-end pe-3">
                  <div class="btn-group btn-group-sm">
                    <button
                      type="button"
                      class="btn btn-outline-primary"
                      title="Chỉnh sửa thông tin & giá"
                      @click="openMinibarModal(item)"
                    >
                      <i class="bi bi-pencil-square"></i>
                    </button>
                    <button
                      type="button"
                      class="btn btn-outline-warning"
                      title="Đổi nhanh trạng thái kinh doanh"
                      @click="openMinibarStatusModal(item)"
                    >
                      <i class="bi bi-arrow-repeat"></i>
                    </button>
                    <button
                      type="button"
                      class="btn btn-outline-danger"
                      :title="(item.phat_sinh_minibars_count || 0) > 0 ? 'Đã có lịch sử sử dụng (sẽ chặn xóa cứng 409)' : 'Xóa sản phẩm'"
                      @click="openMinibarDeleteModal(item)"
                    >
                      <i class="bi bi-trash"></i>
                    </button>
                  </div>
                </td>
              </tr>
            </tbody>
          </table>
        </div>

        <!-- Phân trang Minibar -->
        <div
          v-if="minibarPagination.total > 0"
          class="card-footer bg-white border-top py-2.5 px-3 d-flex flex-wrap justify-content-between align-items-center gap-2"
        >
          <small class="text-muted">
            Hiển thị <strong>{{ minibarList.length }}</strong> / <strong>{{ minibarPagination.total }}</strong> sản phẩm
            (Trang {{ minibarPagination.currentPage }} / {{ minibarPagination.lastPage }})
          </small>
          <div class="btn-group btn-group-sm">
            <button
              type="button"
              class="btn btn-outline-secondary"
              :disabled="minibarPagination.currentPage <= 1 || isLoadingMinibar"
              @click="fetchMinibarProducts(minibarPagination.currentPage - 1)"
            >
              <i class="bi bi-chevron-left"></i> Trước
            </button>
            <button
              type="button"
              class="btn btn-outline-secondary"
              :disabled="minibarPagination.currentPage >= minibarPagination.lastPage || isLoadingMinibar"
              @click="fetchMinibarProducts(minibarPagination.currentPage + 1)"
            >
              Sau <i class="bi bi-chevron-right"></i>
            </button>
          </div>
        </div>
      </div>

      <!-- ====================== TAB 2: DANH MỤC TÀI SẢN PHÒNG ====================== -->
      <div v-if="activeTab === 'assets'" class="card border-0 shadow-sm rounded-4 bg-white overflow-hidden">
        <!-- Bộ lọc -->
        <div class="card-header bg-white border-bottom p-3">
          <div class="row g-2 align-items-center">
            <div class="col-md-4">
              <div class="input-group input-group-sm">
                <span class="input-group-text bg-light border-end-0 text-muted">
                  <i class="bi bi-search"></i>
                </span>
                <input
                  v-model="assetFilter.search"
                  type="text"
                  class="form-control border-start-0"
                  placeholder="Tìm theo tên tài sản hoặc tên phòng..."
                  @keyup.enter="fetchAssets(1)"
                />
              </div>
            </div>
            <div class="col-md-3">
              <select
                v-model="assetFilter.maPhong"
                class="form-select form-select-sm"
                @change="fetchAssets(1)"
              >
                <option value="">Tất cả phòng vật lý</option>
                <option v-for="room in roomsList" :key="room.id" :value="room.id">
                  {{ formatRoomOption(room) }}
                </option>
              </select>
            </div>
            <div class="col-md-2">
              <select
                v-model="assetFilter.tinhTrang"
                class="form-select form-select-sm"
                @change="fetchAssets(1)"
              >
                <option value="">Mọi tình trạng</option>
                <option v-for="cond in ASSET_CONDITION_OPTIONS" :key="cond" :value="cond">{{ cond }}</option>
              </select>
            </div>
            <div class="col-md-3 d-flex gap-2 justify-content-md-end">
              <button
                type="button"
                class="btn btn-sm btn-navy text-white rounded-3 px-3"
                :disabled="isLoadingAssets"
                @click="fetchAssets(1)"
              >
                <i class="bi bi-funnel me-1"></i> Lọc
              </button>
              <button
                type="button"
                class="btn btn-sm btn-outline-secondary rounded-3"
                :disabled="isLoadingAssets"
                @click="resetAssetFilter"
              >
                Đặt lại
              </button>
            </div>
          </div>
        </div>

        <!-- Trạng thái Loading -->
        <div v-if="isLoadingAssets" class="text-center py-5">
          <div class="spinner-border text-navy" role="status"></div>
          <p class="text-muted small mt-2 mb-0">Đang tải danh mục tài sản phòng...</p>
        </div>

        <!-- Trạng thái Trống -->
        <div v-else-if="assetList.length === 0" class="text-center py-5 px-3">
          <i class="bi bi-box-seam fs-1 text-muted opacity-50"></i>
          <h6 class="fw-bold text-navy mt-3 mb-1">Chưa tìm thấy tài sản phòng nào</h6>
          <p class="text-muted small mb-3">Thử điều chỉnh bộ lọc hoặc thêm mới trang thiết bị cho phòng vật lý.</p>
          <button
            v-if="isManagerOrAdmin"
            type="button"
            class="btn btn-sm btn-navy text-white rounded-3 px-3"
            @click="openAssetModal()"
          >
            <i class="bi bi-plus-circle me-1"></i> Thêm Tài Sản Đầu Tiên
          </button>
        </div>

        <!-- Bảng dữ liệu Tài sản -->
        <div v-else class="table-responsive">
          <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
              <tr class="small text-uppercase text-muted">
                <th class="ps-3" style="width: 90px;">Mã TS</th>
                <th style="width: 170px;">Phòng Trang Bị</th>
                <th>Tên Tài Sản</th>
                <th class="text-end" style="width: 160px;">Giá Trị / Đền Bù</th>
                <th class="text-center" style="width: 120px;">Sự Cố</th>
                <th class="text-center" style="width: 150px;">Tình Trạng</th>
                <th v-if="isManagerOrAdmin" class="text-end pe-3" style="width: 185px;">Thao Tác</th>
              </tr>
            </thead>
            <tbody>
              <tr v-for="asset in assetList" :key="asset.id">
                <td class="ps-3 fw-semibold text-muted small">#TS-{{ asset.id }}</td>
                <td>
                  <span class="badge bg-primary-subtle text-primary border border-primary-subtle fw-semibold">
                    <i class="bi bi-door-open me-1"></i>
                    {{ asset.phong?.tenPhong || `Phòng #${asset.maPhong}` }}
                  </span>
                  <small v-if="asset.phong?.tang" class="text-muted d-block mt-0.5" style="font-size: 0.72rem;">
                    Tầng {{ asset.phong.tang }}
                  </small>
                </td>
                <td>
                  <div class="fw-semibold text-navy">{{ asset.tenTaiSan }}</div>
                </td>
                <td class="text-end fw-bold text-navy">{{ formatCurrency(asset.giaTri) }}</td>
                <td class="text-center">
                  <span
                    class="badge rounded-pill"
                    :class="(asset.ghi_nhan_tai_sans_count || 0) > 0 ? 'bg-warning-subtle text-warning-emphasis border border-warning-subtle' : 'bg-light text-muted border'"
                  >
                    {{ asset.ghi_nhan_tai_sans_count || 0 }} lần
                  </span>
                </td>
                <td class="text-center">
                  <span class="badge rounded-pill px-2.5 py-1.5" :class="getAssetConditionBadge(asset.tinhTrang)">
                    {{ asset.tinhTrang }}
                  </span>
                </td>
                <td v-if="isManagerOrAdmin" class="text-end pe-3">
                  <div class="btn-group btn-group-sm">
                    <button
                      type="button"
                      class="btn btn-outline-primary"
                      title="Chỉnh sửa thông tin tài sản"
                      @click="openAssetModal(asset)"
                    >
                      <i class="bi bi-pencil-square"></i>
                    </button>
                    <button
                      type="button"
                      class="btn btn-outline-warning"
                      title="Cập nhật nhanh tình trạng tài sản"
                      @click="openAssetStatusModal(asset)"
                    >
                      <i class="bi bi-arrow-repeat"></i>
                    </button>
                    <button
                      type="button"
                      class="btn btn-outline-danger"
                      :title="(asset.ghi_nhan_tai_sans_count || 0) > 0 ? 'Đã có lịch sử sự cố (sẽ chặn xóa cứng 409)' : 'Xóa tài sản'"
                      @click="openAssetDeleteModal(asset)"
                    >
                      <i class="bi bi-trash"></i>
                    </button>
                  </div>
                </td>
              </tr>
            </tbody>
          </table>
        </div>

        <!-- Phân trang Tài sản -->
        <div
          v-if="assetPagination.total > 0"
          class="card-footer bg-white border-top py-2.5 px-3 d-flex flex-wrap justify-content-between align-items-center gap-2"
        >
          <small class="text-muted">
            Hiển thị <strong>{{ assetList.length }}</strong> / <strong>{{ assetPagination.total }}</strong> tài sản
            (Trang {{ assetPagination.currentPage }} / {{ assetPagination.lastPage }})
          </small>
          <div class="btn-group btn-group-sm">
            <button
              type="button"
              class="btn btn-outline-secondary"
              :disabled="assetPagination.currentPage <= 1 || isLoadingAssets"
              @click="fetchAssets(assetPagination.currentPage - 1)"
            >
              <i class="bi bi-chevron-left"></i> Trước
            </button>
            <button
              type="button"
              class="btn btn-outline-secondary"
              :disabled="assetPagination.currentPage >= assetPagination.lastPage || isLoadingAssets"
              @click="fetchAssets(assetPagination.currentPage + 1)"
            >
              Sau <i class="bi bi-chevron-right"></i>
            </button>
          </div>
        </div>
      </div>

      <!-- ====================== MODAL 1: THÊM / SỬA SẢN PHẨM MINIBAR ====================== -->
      <div v-if="showMinibarModal" class="modal-backdrop fade show"></div>
      <div v-if="showMinibarModal" class="modal fade show d-block" tabindex="-1" role="dialog">
        <div class="modal-dialog modal-dialog-centered">
          <div class="modal-content border-0 shadow-lg rounded-4 overflow-hidden">
            <div class="modal-header bg-teal text-white border-0 p-3">
              <div>
                <h5 class="modal-title fw-bold fs-6 mb-0">
                  <i :class="isEditingMinibar ? 'bi bi-pencil-square me-1' : 'bi bi-plus-circle me-1'"></i>
                  {{ isEditingMinibar ? 'Chỉnh Sửa Sản Phẩm Minibar' : 'Thêm Sản Phẩm Minibar Mới' }}
                </h5>
                <small class="opacity-75">
                  {{ isEditingMinibar ? `#MB-${editingMinibarId}` : 'Nhập thông tin đồ uống / thức ăn nhẹ bố trí trong phòng' }}
                </small>
              </div>
              <button
                type="button"
                class="btn-close btn-close-white"
                :disabled="isSubmitting"
                @click="closeMinibarModal"
              ></button>
            </div>

            <form @submit.prevent="submitMinibarForm">
              <div class="modal-body p-4">
                <div class="mb-3">
                  <label class="form-label small fw-semibold text-navy">
                    Tên sản phẩm <span class="text-danger">*</span>
                  </label>
                  <input
                    v-model="minibarForm.tenSanPham"
                    type="text"
                    maxlength="255"
                    class="form-control"
                    :class="{ 'is-invalid': formErrors.tenSanPham }"
                    placeholder="VD: Nước khoáng Lavie 500ml, Bia Heineken..."
                    required
                  />
                  <div v-if="formErrors.tenSanPham" class="invalid-feedback">{{ formErrors.tenSanPham }}</div>
                </div>

                <div class="row g-3 mb-3">
                  <div class="col-md-6">
                    <label class="form-label small fw-semibold text-navy">
                      Đơn giá (VNĐ) <span class="text-danger">*</span>
                    </label>
                    <input
                      v-model.number="minibarForm.donGia"
                      type="number"
                      min="0"
                      step="1000"
                      class="form-control"
                      :class="{ 'is-invalid': formErrors.donGia }"
                      placeholder="VD: 20000"
                      required
                    />
                    <div v-if="formErrors.donGia" class="invalid-feedback">{{ formErrors.donGia }}</div>
                  </div>
                  <div class="col-md-6">
                    <label class="form-label small fw-semibold text-navy">
                      Đơn vị tính <span class="text-danger">*</span>
                    </label>
                    <input
                      v-model="minibarForm.donViTinh"
                      type="text"
                      maxlength="20"
                      list="minibar-units-datalist"
                      class="form-control"
                      :class="{ 'is-invalid': formErrors.donViTinh }"
                      placeholder="VD: Chai, Lon, Gói..."
                      required
                    />
                    <datalist id="minibar-units-datalist">
                      <option value="Chai"></option>
                      <option value="Lon"></option>
                      <option value="Gói"></option>
                      <option value="Hộp"></option>
                      <option value="Thanh"></option>
                      <option value="Ly"></option>
                    </datalist>
                    <div v-if="formErrors.donViTinh" class="invalid-feedback">{{ formErrors.donViTinh }}</div>
                  </div>
                </div>

                <div class="mb-3">
                  <label class="form-label small fw-semibold text-navy">
                    Trạng thái kinh doanh <span class="text-danger">*</span>
                  </label>
                  <select
                    v-model="minibarForm.trangThai"
                    class="form-select"
                    :class="{ 'is-invalid': formErrors.trangThai }"
                  >
                    <option v-for="st in MINIBAR_STATUS_OPTIONS" :key="st" :value="st">{{ st }}</option>
                  </select>
                  <div v-if="formErrors.trangThai" class="invalid-feedback">{{ formErrors.trangThai }}</div>
                </div>

                <div v-if="isEditingMinibar" class="alert alert-info py-2 px-3 small rounded-3 mb-0 d-flex align-items-center gap-2">
                  <i class="bi bi-info-circle-fill text-info"></i>
                  <span>Thay đổi đơn giá chỉ áp dụng cho các lượt phát sinh mới, không ảnh hưởng hóa đơn lịch sử (BR01.8 / BR04.5).</span>
                </div>
              </div>

              <div class="modal-footer bg-light border-0 p-3">
                <button
                  type="button"
                  class="btn btn-sm btn-outline-secondary rounded-3 px-3"
                  :disabled="isSubmitting"
                  @click="closeMinibarModal"
                >
                  Hủy bỏ
                </button>
                <button
                  type="submit"
                  class="btn btn-sm btn-teal text-white rounded-3 px-4 fw-semibold d-inline-flex align-items-center gap-2"
                  :disabled="isSubmitting"
                >
                  <span v-if="isSubmitting" class="spinner-border spinner-border-sm" role="status"></span>
                  <i v-else class="bi bi-check-circle"></i>
                  {{ isEditingMinibar ? 'Lưu Thay Đổi' : 'Tạo Sản Phẩm' }}
                </button>
              </div>
            </form>
          </div>
        </div>
      </div>

      <!-- ====================== MODAL 2: ĐỔI TRẠNG THÁI MINIBAR ====================== -->
      <div v-if="showMinibarStatusModal" class="modal-backdrop fade show"></div>
      <div v-if="showMinibarStatusModal" class="modal fade show d-block" tabindex="-1" role="dialog">
        <div class="modal-dialog modal-dialog-centered modal-sm">
          <div class="modal-content border-0 shadow-lg rounded-4 overflow-hidden">
            <div class="modal-header bg-navy text-white border-0 p-3">
              <h6 class="modal-title fw-bold mb-0">
                <i class="bi bi-arrow-repeat me-1"></i> Cập Nhật Trạng Thái
              </h6>
              <button
                type="button"
                class="btn-close btn-close-white"
                :disabled="isUpdatingStatus"
                @click="showMinibarStatusModal = false"
              ></button>
            </div>
            <div class="modal-body p-3">
              <p class="small text-muted mb-2">
                Sản phẩm: <strong class="text-navy">{{ statusTargetMinibar?.tenSanPham }}</strong>
              </p>
              <label class="form-label small fw-semibold text-navy">Trạng thái mới</label>
              <select v-model="selectedNewMinibarStatus" class="form-select form-select-sm">
                <option v-for="st in MINIBAR_STATUS_OPTIONS" :key="st" :value="st">{{ st }}</option>
              </select>
            </div>
            <div class="modal-footer bg-light border-0 p-2.5">
              <button
                type="button"
                class="btn btn-sm btn-outline-secondary rounded-3"
                :disabled="isUpdatingStatus"
                @click="showMinibarStatusModal = false"
              >
                Hủy
              </button>
              <button
                type="button"
                class="btn btn-sm btn-teal text-white rounded-3 px-3 fw-semibold d-inline-flex align-items-center gap-1"
                :disabled="isUpdatingStatus"
                @click="submitMinibarStatus"
              >
                <span v-if="isUpdatingStatus" class="spinner-border spinner-border-sm"></span>
                Cập nhật
              </button>
            </div>
          </div>
        </div>
      </div>

      <!-- ====================== MODAL 3: XÁC NHẬN XÓA MINIBAR ====================== -->
      <div v-if="showMinibarDeleteModal" class="modal-backdrop fade show"></div>
      <div v-if="showMinibarDeleteModal" class="modal fade show d-block" tabindex="-1" role="dialog">
        <div class="modal-dialog modal-dialog-centered">
          <div class="modal-content border-0 shadow-lg rounded-4 overflow-hidden">
            <div class="modal-header bg-danger text-white border-0 p-3">
              <h6 class="modal-title fw-bold mb-0">
                <i class="bi bi-trash me-1"></i> Xác Nhận Xóa Sản Phẩm Minibar
              </h6>
              <button
                type="button"
                class="btn-close btn-close-white"
                :disabled="isDeleting"
                @click="showMinibarDeleteModal = false"
              ></button>
            </div>
            <div class="modal-body p-4">
              <p class="small mb-2">
                Bạn có chắc chắn muốn xóa sản phẩm <strong>{{ deleteTargetMinibar?.tenSanPham }}</strong> (#MB-{{ deleteTargetMinibar?.id }})?
              </p>
              <div
                v-if="(deleteTargetMinibar?.phat_sinh_minibars_count || 0) > 0"
                class="alert alert-warning py-2 px-3 small rounded-3 mb-0"
              >
                <i class="bi bi-exclamation-triangle-fill me-1"></i>
                Sản phẩm này đã có <strong>{{ deleteTargetMinibar.phat_sinh_minibars_count }}</strong> lượt phát sinh lịch sử.
                Hệ thống sẽ chặn xóa cứng (409) để bảo toàn dữ liệu kế toán — bạn nên chuyển trạng thái sang <strong>"Ngừng kinh doanh"</strong>.
              </div>
            </div>
            <div class="modal-footer bg-light border-0 p-3">
              <button
                type="button"
                class="btn btn-sm btn-outline-secondary rounded-3 px-3"
                :disabled="isDeleting"
                @click="showMinibarDeleteModal = false"
              >
                Hủy bỏ
              </button>
              <button
                type="button"
                class="btn btn-sm btn-danger text-white rounded-3 px-4 fw-semibold d-inline-flex align-items-center gap-2"
                :disabled="isDeleting"
                @click="confirmDeleteMinibar"
              >
                <span v-if="isDeleting" class="spinner-border spinner-border-sm"></span>
                <i v-else class="bi bi-trash"></i> Xác Nhận Xóa
              </button>
            </div>
          </div>
        </div>
      </div>

      <!-- ====================== MODAL 4: THÊM / SỬA TÀI SẢN PHÒNG ====================== -->
      <div v-if="showAssetModal" class="modal-backdrop fade show"></div>
      <div v-if="showAssetModal" class="modal fade show d-block" tabindex="-1" role="dialog">
        <div class="modal-dialog modal-dialog-centered">
          <div class="modal-content border-0 shadow-lg rounded-4 overflow-hidden">
            <div class="modal-header bg-navy text-white border-0 p-3">
              <div>
                <h5 class="modal-title fw-bold fs-6 mb-0">
                  <i :class="isEditingAsset ? 'bi bi-pencil-square me-1' : 'bi bi-plus-circle me-1'"></i>
                  {{ isEditingAsset ? 'Chỉnh Sửa Tài Sản Phòng' : 'Thêm Tài Sản Phòng Mới' }}
                </h5>
                <small class="opacity-75">
                  {{ isEditingAsset ? `#TS-${editingAssetId}` : 'Gắn trang thiết bị & giá trị bồi thường vào phòng vật lý' }}
                </small>
              </div>
              <button
                type="button"
                class="btn-close btn-close-white"
                :disabled="isSubmitting"
                @click="closeAssetModal"
              ></button>
            </div>

            <form @submit.prevent="submitAssetForm">
              <div class="modal-body p-4">
                <div class="mb-3">
                  <label class="form-label small fw-semibold text-navy">
                    Phòng trang bị <span class="text-danger">*</span>
                  </label>
                  <select
                    v-model.number="assetForm.maPhong"
                    class="form-select"
                    :class="{ 'is-invalid': formErrors.maPhong }"
                    required
                  >
                    <option value="">-- Chọn phòng vật lý --</option>
                    <option v-for="room in roomsList" :key="room.id" :value="room.id">
                      {{ formatRoomOption(room) }}
                    </option>
                  </select>
                  <div v-if="formErrors.maPhong" class="invalid-feedback">{{ formErrors.maPhong }}</div>
                </div>

                <div class="mb-3">
                  <label class="form-label small fw-semibold text-navy">
                    Tên tài sản <span class="text-danger">*</span>
                  </label>
                  <input
                    v-model="assetForm.tenTaiSan"
                    type="text"
                    maxlength="100"
                    class="form-control"
                    :class="{ 'is-invalid': formErrors.tenTaiSan }"
                    placeholder="VD: Smart TV Sony 55 inch, Điều hòa Daikin..."
                    required
                  />
                  <div v-if="formErrors.tenTaiSan" class="invalid-feedback">{{ formErrors.tenTaiSan }}</div>
                  <small class="text-muted" style="font-size: 0.72rem;">
                    Tối đa 100 ký tự, không trùng tên với tài sản khác trong cùng một phòng.
                  </small>
                </div>

                <div class="row g-3">
                  <div class="col-md-6">
                    <label class="form-label small fw-semibold text-navy">
                      Tình trạng <span class="text-danger">*</span>
                    </label>
                    <select
                      v-model="assetForm.tinhTrang"
                      class="form-select"
                      :class="{ 'is-invalid': formErrors.tinhTrang }"
                      required
                    >
                      <option v-for="cond in ASSET_CONDITION_OPTIONS" :key="cond" :value="cond">{{ cond }}</option>
                    </select>
                    <div v-if="formErrors.tinhTrang" class="invalid-feedback">{{ formErrors.tinhTrang }}</div>
                  </div>

                  <div class="col-md-6">
                    <label class="form-label small fw-semibold text-navy">
                      Giá trị / Đền bù (VNĐ) <span class="text-danger">*</span>
                    </label>
                    <input
                      v-model.number="assetForm.giaTri"
                      type="number"
                      min="0"
                      step="10000"
                      class="form-control"
                      :class="{ 'is-invalid': formErrors.giaTri }"
                      placeholder="VD: 5000000"
                      required
                    />
                    <div v-if="formErrors.giaTri" class="invalid-feedback">{{ formErrors.giaTri }}</div>
                  </div>
                </div>
              </div>

              <div class="modal-footer bg-light border-0 p-3">
                <button
                  type="button"
                  class="btn btn-sm btn-outline-secondary rounded-3 px-3"
                  :disabled="isSubmitting"
                  @click="closeAssetModal"
                >
                  Hủy bỏ
                </button>
                <button
                  type="submit"
                  class="btn btn-sm btn-navy text-white rounded-3 px-4 fw-semibold d-inline-flex align-items-center gap-2"
                  :disabled="isSubmitting"
                >
                  <span v-if="isSubmitting" class="spinner-border spinner-border-sm" role="status"></span>
                  <i v-else class="bi bi-check-circle"></i>
                  {{ isEditingAsset ? 'Lưu Thay Đổi' : 'Tạo Tài Sản' }}
                </button>
              </div>
            </form>
          </div>
        </div>
      </div>

      <!-- ====================== MODAL 5: ĐỔI TÌNH TRẠNG TÀI SẢN ====================== -->
      <div v-if="showAssetStatusModal" class="modal-backdrop fade show"></div>
      <div v-if="showAssetStatusModal" class="modal fade show d-block" tabindex="-1" role="dialog">
        <div class="modal-dialog modal-dialog-centered modal-sm">
          <div class="modal-content border-0 shadow-lg rounded-4 overflow-hidden">
            <div class="modal-header bg-navy text-white border-0 p-3">
              <h6 class="modal-title fw-bold mb-0">
                <i class="bi bi-arrow-repeat me-1"></i> Cập Nhật Tình Trạng
              </h6>
              <button
                type="button"
                class="btn-close btn-close-white"
                :disabled="isUpdatingStatus"
                @click="showAssetStatusModal = false"
              ></button>
            </div>
            <div class="modal-body p-3">
              <p class="small text-muted mb-2">
                Tài sản: <strong class="text-navy">{{ statusTargetAsset?.tenTaiSan }}</strong>
              </p>
              <label class="form-label small fw-semibold text-navy">Tình trạng mới</label>
              <select v-model="selectedNewAssetCondition" class="form-select form-select-sm">
                <option v-for="cond in ASSET_CONDITION_OPTIONS" :key="cond" :value="cond">{{ cond }}</option>
              </select>
            </div>
            <div class="modal-footer bg-light border-0 p-2.5">
              <button
                type="button"
                class="btn btn-sm btn-outline-secondary rounded-3"
                :disabled="isUpdatingStatus"
                @click="showAssetStatusModal = false"
              >
                Hủy
              </button>
              <button
                type="button"
                class="btn btn-sm btn-navy text-white rounded-3 px-3 fw-semibold d-inline-flex align-items-center gap-1"
                :disabled="isUpdatingStatus"
                @click="submitAssetStatus"
              >
                <span v-if="isUpdatingStatus" class="spinner-border spinner-border-sm"></span>
                Cập nhật
              </button>
            </div>
          </div>
        </div>
      </div>

      <!-- ====================== MODAL 6: XÁC NHẬN XÓA TÀI SẢN ====================== -->
      <div v-if="showAssetDeleteModal" class="modal-backdrop fade show"></div>
      <div v-if="showAssetDeleteModal" class="modal fade show d-block" tabindex="-1" role="dialog">
        <div class="modal-dialog modal-dialog-centered">
          <div class="modal-content border-0 shadow-lg rounded-4 overflow-hidden">
            <div class="modal-header bg-danger text-white border-0 p-3">
              <h6 class="modal-title fw-bold mb-0">
                <i class="bi bi-trash me-1"></i> Xác Nhận Xóa Tài Sản Phòng
              </h6>
              <button
                type="button"
                class="btn-close btn-close-white"
                :disabled="isDeleting"
                @click="showAssetDeleteModal = false"
              ></button>
            </div>
            <div class="modal-body p-4">
              <p class="small mb-2">
                Bạn có chắc chắn muốn xóa tài sản <strong>{{ deleteTargetAsset?.tenTaiSan }}</strong>
                tại <strong>{{ deleteTargetAsset?.phong?.tenPhong || `Phòng #${deleteTargetAsset?.maPhong}` }}</strong>?
              </p>
              <div
                v-if="(deleteTargetAsset?.ghi_nhan_tai_sans_count || 0) > 0"
                class="alert alert-warning py-2 px-3 small rounded-3 mb-0"
              >
                <i class="bi bi-exclamation-triangle-fill me-1"></i>
                Tài sản này đã có <strong>{{ deleteTargetAsset.ghi_nhan_tai_sans_count }}</strong> bản ghi sự cố/bồi thường.
                Hệ thống sẽ chặn xóa cứng (409) — bạn nên đổi tình trạng sang <strong>"Ngừng sử dụng"</strong> hoặc <strong>"Mất mát"</strong>.
              </div>
            </div>
            <div class="modal-footer bg-light border-0 p-3">
              <button
                type="button"
                class="btn btn-sm btn-outline-secondary rounded-3 px-3"
                :disabled="isDeleting"
                @click="showAssetDeleteModal = false"
              >
                Hủy bỏ
              </button>
              <button
                type="button"
                class="btn btn-sm btn-danger text-white rounded-3 px-4 fw-semibold d-inline-flex align-items-center gap-2"
                :disabled="isDeleting"
                @click="confirmDeleteAsset"
              >
                <span v-if="isDeleting" class="spinner-border spinner-border-sm"></span>
                <i v-else class="bi bi-trash"></i> Xác Nhận Xóa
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
import { useRouter, useRoute } from 'vue-router'
import axios from 'axios'

const router = useRouter()
const route = useRoute()

// ================= 1. Hằng số chuẩn khớp Backend =================
const MINIBAR_STATUS_OPTIONS = [
  'Kinh doanh',
  'Đang kinh doanh',
  'Còn hàng',
  'Ngừng kinh doanh',
  'Ngừng cung cấp',
  'Hết hàng',
  'Tạm ngừng',
]

const ASSET_CONDITION_OPTIONS = [
  'Tốt',
  'Mới',
  'Cũ',
  'Đang bảo trì',
  'Hư hỏng',
  'Hư hỏng nhẹ',
  'Mất mát',
  'Ngừng sử dụng',
]

const INACTIVE_MINIBAR_STATUSES = ['Ngừng kinh doanh', 'Ngừng cung cấp', 'Hết hàng', 'Tạm ngừng']

// ================= 2. Xác thực & Phân quyền =================
const currentUser = reactive({
  id: null,
  tenDangNhap: '',
  vaiTro: '',
  hoTen: '',
})

const isManagerOrAdmin = computed(() => {
  const role = (currentUser.vaiTro || localStorage.getItem('vaiTro') || '').toLowerCase().trim()
  return role === 'quản lý' || role === 'quan ly' || role === 'admin'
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
    }
  } catch {
    currentUser.vaiTro = localStorage.getItem('vaiTro') || ''
  }
}

// ================= 3. Trạng thái UI & Thông báo =================
const activeTab = ref('minibar') // 'minibar' | 'assets'
const isLoading = ref(false)
const isLoadingMinibar = ref(false)
const isLoadingAssets = ref(false)
const isSubmitting = ref(false)
const isUpdatingStatus = ref(false)
const isDeleting = ref(false)

const successMessage = ref('')
const errorMessage = ref('')
const conflictMessage = ref('')
const formErrors = reactive({})

const clearAlerts = () => {
  successMessage.value = ''
  errorMessage.value = ''
  conflictMessage.value = ''
}

const clearFormErrors = () => {
  for (const key of Object.keys(formErrors)) {
    delete formErrors[key]
  }
}

// ================= 4. Dữ liệu Danh sách & Thống kê =================
const allMinibarForStats = ref([])
const allAssetsForStats = ref([])
const roomsList = ref([])

const minibarList = ref([])
const minibarFilter = reactive({
  search: '',
  trangThai: '',
})
const minibarPagination = reactive({
  currentPage: 1,
  lastPage: 1,
  perPage: 15,
  total: 0,
})

const assetList = ref([])
const assetFilter = reactive({
  search: '',
  maPhong: '',
  tinhTrang: '',
})
const assetPagination = reactive({
  currentPage: 1,
  lastPage: 1,
  perPage: 15,
  total: 0,
})

const stats = computed(() => {
  const totalMinibar = allMinibarForStats.value.length
  const inactiveMinibar = allMinibarForStats.value.filter((item) =>
    INACTIVE_MINIBAR_STATUSES.includes(item.trangThai)
  ).length
  const activeMinibar = totalMinibar - inactiveMinibar

  const totalAssets = allAssetsForStats.value.length
  const goodAssets = allAssetsForStats.value.filter((a) => ['Tốt', 'Mới'].includes(a.tinhTrang)).length
  const issueAssets = allAssetsForStats.value.filter((a) =>
    ['Đang bảo trì', 'Hư hỏng', 'Hư hỏng nhẹ', 'Mất mát'].includes(a.tinhTrang)
  ).length

  return {
    totalMinibar,
    activeMinibar,
    inactiveMinibar,
    totalAssets,
    goodAssets,
    issueAssets,
  }
})

// ================= 5. State Modal CRUD Minibar =================
const showMinibarModal = ref(false)
const isEditingMinibar = ref(false)
const editingMinibarId = ref(null)
const minibarForm = reactive({
  tenSanPham: '',
  donGia: 0,
  donViTinh: 'Chai',
  trangThai: 'Kinh doanh',
})

const showMinibarStatusModal = ref(false)
const statusTargetMinibar = ref(null)
const selectedNewMinibarStatus = ref('Kinh doanh')

const showMinibarDeleteModal = ref(false)
const deleteTargetMinibar = ref(null)

// ================= 6. State Modal CRUD Tài Sản =================
const showAssetModal = ref(false)
const isEditingAsset = ref(false)
const editingAssetId = ref(null)
const assetForm = reactive({
  maPhong: '',
  tenTaiSan: '',
  tinhTrang: 'Tốt',
  giaTri: 0,
})

const showAssetStatusModal = ref(false)
const statusTargetAsset = ref(null)
const selectedNewAssetCondition = ref('Tốt')

const showAssetDeleteModal = ref(false)
const deleteTargetAsset = ref(null)

// ================= 7. Gọi API trực tiếp bằng Axios =================
const fetchRooms = async () => {
  try {
    const res = await axios.get('/api/v1/rooms', {
      headers: getAuthHeaders(),
    })
    if (res.data?.success) {
      roomsList.value = res.data.data || []
    }
  } catch (err) {
    handleApiError(err, 'Không thể tải danh sách phòng vật lý.')
  }
}

const fetchSummaryStats = async () => {
  try {
    const [minibarRes, assetRes] = await Promise.all([
      axios.get('/api/v1/minibar-products', {
        headers: getAuthHeaders(),
        params: { all: 1 },
      }),
      axios.get('/api/v1/assets', {
        headers: getAuthHeaders(),
        params: { all: 1 },
      }),
    ])
    if (minibarRes.data?.success) {
      allMinibarForStats.value = minibarRes.data.data || []
    }
    if (assetRes.data?.success) {
      allAssetsForStats.value = assetRes.data.data || []
    }
  } catch {
    // Đã xử lý lỗi ở các hàm fetch chính
  }
}

const fetchMinibarProducts = async (page = 1) => {
  isLoadingMinibar.value = true
  try {
    const params = {
      page,
      per_page: minibarPagination.perPage,
    }
    if (minibarFilter.search.trim()) params.search = minibarFilter.search.trim()
    if (minibarFilter.trangThai) params.trangThai = minibarFilter.trangThai

    const res = await axios.get('/api/v1/minibar-products', {
      headers: getAuthHeaders(),
      params,
    })

    if (res.data?.success) {
      minibarList.value = res.data.data || []
      if (res.data.meta) {
        minibarPagination.currentPage = res.data.meta.current_page
        minibarPagination.lastPage = res.data.meta.last_page
        minibarPagination.total = res.data.meta.total
      }
    }
  } catch (err) {
    handleApiError(err, 'Không thể tải danh mục sản phẩm minibar.')
  } finally {
    isLoadingMinibar.value = false
  }
}

const fetchAssets = async (page = 1) => {
  isLoadingAssets.value = true
  try {
    const params = {
      page,
      per_page: assetPagination.perPage,
    }
    if (assetFilter.search.trim()) params.search = assetFilter.search.trim()
    if (assetFilter.maPhong) params.maPhong = assetFilter.maPhong
    if (assetFilter.tinhTrang) params.tinhTrang = assetFilter.tinhTrang

    const res = await axios.get('/api/v1/assets', {
      headers: getAuthHeaders(),
      params,
    })

    if (res.data?.success) {
      assetList.value = res.data.data || []
      if (res.data.meta) {
        assetPagination.currentPage = res.data.meta.current_page
        assetPagination.lastPage = res.data.meta.last_page
        assetPagination.total = res.data.meta.total
      }
    }
  } catch (err) {
    handleApiError(err, 'Không thể tải danh mục tài sản phòng.')
  } finally {
    isLoadingAssets.value = false
  }
}

const refreshAllData = async () => {
  isLoading.value = true
  clearAlerts()
  try {
    await Promise.all([
      fetchRooms(),
      fetchSummaryStats(),
      fetchMinibarProducts(minibarPagination.currentPage),
      fetchAssets(assetPagination.currentPage),
    ])
  } finally {
    isLoading.value = false
  }
}

const switchTab = (tab) => {
  activeTab.value = tab
  clearAlerts()
}

const resetMinibarFilter = () => {
  minibarFilter.search = ''
  minibarFilter.trangThai = ''
  fetchMinibarProducts(1)
}

const resetAssetFilter = () => {
  assetFilter.search = ''
  assetFilter.maPhong = ''
  assetFilter.tinhTrang = ''
  fetchAssets(1)
}

// ================= 8. CRUD Sản Phẩm Minibar =================
const openMinibarModal = (item = null) => {
  clearAlerts()
  clearFormErrors()
  if (item) {
    isEditingMinibar.value = true
    editingMinibarId.value = item.id
    minibarForm.tenSanPham = item.tenSanPham || ''
    minibarForm.donGia = Number(item.donGia || 0)
    minibarForm.donViTinh = item.donViTinh || 'Chai'
    minibarForm.trangThai = item.trangThai || 'Kinh doanh'
  } else {
    isEditingMinibar.value = false
    editingMinibarId.value = null
    minibarForm.tenSanPham = ''
    minibarForm.donGia = 0
    minibarForm.donViTinh = 'Chai'
    minibarForm.trangThai = 'Kinh doanh'
  }
  showMinibarModal.value = true
}

const closeMinibarModal = () => {
  showMinibarModal.value = false
  clearFormErrors()
}

const submitMinibarForm = async () => {
  clearAlerts()
  clearFormErrors()

  if (!minibarForm.tenSanPham.trim()) {
    formErrors.tenSanPham = 'Tên sản phẩm minibar không được để trống.'
    return
  }
  if (minibarForm.donGia === '' || Number(minibarForm.donGia) < 0) {
    formErrors.donGia = 'Đơn giá sản phẩm phải lớn hơn hoặc bằng 0.'
    return
  }
  if (!minibarForm.donViTinh.trim()) {
    formErrors.donViTinh = 'Đơn vị tính không được để trống.'
    return
  }

  isSubmitting.value = true
  try {
    const payload = {
      tenSanPham: minibarForm.tenSanPham.trim(),
      donGia: parseInt(minibarForm.donGia, 10),
      donViTinh: minibarForm.donViTinh.trim(),
      trangThai: minibarForm.trangThai,
    }

    const res = isEditingMinibar.value
      ? await axios.put(`/api/v1/minibar-products/${editingMinibarId.value}`, payload, {
          headers: getAuthHeaders(),
        })
      : await axios.post('/api/v1/minibar-products', payload, {
          headers: getAuthHeaders(),
        })

    if (res.data?.success) {
      closeMinibarModal()
      successMessage.value =
        res.data.message ||
        (isEditingMinibar.value
          ? 'Cập nhật sản phẩm minibar thành công.'
          : 'Tạo sản phẩm minibar mới thành công.')
      await Promise.all([fetchMinibarProducts(minibarPagination.currentPage), fetchSummaryStats()])
    }
  } catch (err) {
    handleApiError(err, 'Không thể lưu thông tin sản phẩm minibar.', true)
  } finally {
    isSubmitting.value = false
  }
}

const openMinibarStatusModal = (item) => {
  clearAlerts()
  statusTargetMinibar.value = item
  selectedNewMinibarStatus.value = item.trangThai || 'Kinh doanh'
  showMinibarStatusModal.value = true
}

const submitMinibarStatus = async () => {
  if (!statusTargetMinibar.value) return
  clearAlerts()
  isUpdatingStatus.value = true
  try {
    const res = await axios.put(
      `/api/v1/minibar-products/${statusTargetMinibar.value.id}/status`,
      { trangThai: selectedNewMinibarStatus.value },
      { headers: getAuthHeaders() }
    )
    if (res.data?.success) {
      showMinibarStatusModal.value = false
      successMessage.value =
        res.data.message ||
        `Đã chuyển trạng thái "${statusTargetMinibar.value.tenSanPham}" sang "${selectedNewMinibarStatus.value}".`
      await Promise.all([fetchMinibarProducts(minibarPagination.currentPage), fetchSummaryStats()])
    }
  } catch (err) {
    showMinibarStatusModal.value = false
    handleApiError(err, 'Không thể cập nhật trạng thái sản phẩm minibar.')
  } finally {
    isUpdatingStatus.value = false
  }
}

const openMinibarDeleteModal = (item) => {
  clearAlerts()
  deleteTargetMinibar.value = item
  showMinibarDeleteModal.value = true
}

const confirmDeleteMinibar = async () => {
  if (!deleteTargetMinibar.value) return
  clearAlerts()
  isDeleting.value = true
  try {
    const res = await axios.delete(`/api/v1/minibar-products/${deleteTargetMinibar.value.id}`, {
      headers: getAuthHeaders(),
    })
    if (res.data?.success) {
      showMinibarDeleteModal.value = false
      successMessage.value = res.data.message || 'Xóa sản phẩm minibar thành công.'
      await Promise.all([fetchMinibarProducts(1), fetchSummaryStats()])
    }
  } catch (err) {
    showMinibarDeleteModal.value = false
    handleApiError(err, 'Không thể xóa sản phẩm minibar.')
  } finally {
    isDeleting.value = false
  }
}

// ================= 9. CRUD Tài Sản Phòng =================
const openAssetModal = (asset = null) => {
  clearAlerts()
  clearFormErrors()
  if (asset) {
    isEditingAsset.value = true
    editingAssetId.value = asset.id
    assetForm.maPhong = asset.maPhong || ''
    assetForm.tenTaiSan = asset.tenTaiSan || ''
    assetForm.tinhTrang = asset.tinhTrang || 'Tốt'
    assetForm.giaTri = Number(asset.giaTri || 0)
  } else {
    isEditingAsset.value = false
    editingAssetId.value = null
    assetForm.maPhong = assetFilter.maPhong ? Number(assetFilter.maPhong) : ''
    assetForm.tenTaiSan = ''
    assetForm.tinhTrang = 'Tốt'
    assetForm.giaTri = 0
  }
  showAssetModal.value = true
}

const closeAssetModal = () => {
  showAssetModal.value = false
  clearFormErrors()
}

const submitAssetForm = async () => {
  clearAlerts()
  clearFormErrors()

  if (!assetForm.maPhong) {
    formErrors.maPhong = 'Vui lòng chọn phòng trang bị tài sản.'
    return
  }
  if (!assetForm.tenTaiSan.trim()) {
    formErrors.tenTaiSan = 'Tên tài sản không được để trống.'
    return
  }
  if (assetForm.giaTri === '' || Number(assetForm.giaTri) < 0) {
    formErrors.giaTri = 'Giá trị tài sản phải lớn hơn hoặc bằng 0.'
    return
  }

  isSubmitting.value = true
  try {
    const payload = {
      maPhong: parseInt(assetForm.maPhong, 10),
      tenTaiSan: assetForm.tenTaiSan.trim(),
      tinhTrang: assetForm.tinhTrang,
      giaTri: parseInt(assetForm.giaTri, 10),
    }

    const res = isEditingAsset.value
      ? await axios.put(`/api/v1/assets/${editingAssetId.value}`, payload, {
          headers: getAuthHeaders(),
        })
      : await axios.post('/api/v1/assets', payload, {
          headers: getAuthHeaders(),
        })

    if (res.data?.success) {
      closeAssetModal()
      successMessage.value =
        res.data.message ||
        (isEditingAsset.value ? 'Cập nhật tài sản thành công.' : 'Tạo tài sản mới thành công.')
      await Promise.all([fetchAssets(assetPagination.currentPage), fetchSummaryStats()])
    }
  } catch (err) {
    handleApiError(err, 'Không thể lưu thông tin tài sản phòng.', true)
  } finally {
    isSubmitting.value = false
  }
}

const openAssetStatusModal = (asset) => {
  clearAlerts()
  statusTargetAsset.value = asset
  selectedNewAssetCondition.value = asset.tinhTrang || 'Tốt'
  showAssetStatusModal.value = true
}

const submitAssetStatus = async () => {
  if (!statusTargetAsset.value) return
  clearAlerts()
  isUpdatingStatus.value = true
  try {
    const res = await axios.put(
      `/api/v1/assets/${statusTargetAsset.value.id}/status`,
      { tinhTrang: selectedNewAssetCondition.value },
      { headers: getAuthHeaders() }
    )
    if (res.data?.success) {
      showAssetStatusModal.value = false
      successMessage.value =
        res.data.message ||
        `Đã cập nhật tình trạng "${statusTargetAsset.value.tenTaiSan}" sang "${selectedNewAssetCondition.value}".`
      await Promise.all([fetchAssets(assetPagination.currentPage), fetchSummaryStats()])
    }
  } catch (err) {
    showAssetStatusModal.value = false
    handleApiError(err, 'Không thể cập nhật tình trạng tài sản.')
  } finally {
    isUpdatingStatus.value = false
  }
}

const openAssetDeleteModal = (asset) => {
  clearAlerts()
  deleteTargetAsset.value = asset
  showAssetDeleteModal.value = true
}

const confirmDeleteAsset = async () => {
  if (!deleteTargetAsset.value) return
  clearAlerts()
  isDeleting.value = true
  try {
    const res = await axios.delete(`/api/v1/assets/${deleteTargetAsset.value.id}`, {
      headers: getAuthHeaders(),
    })
    if (res.data?.success) {
      showAssetDeleteModal.value = false
      successMessage.value = res.data.message || 'Xóa tài sản phòng thành công.'
      await Promise.all([fetchAssets(1), fetchSummaryStats()])
    }
  } catch (err) {
    showAssetDeleteModal.value = false
    handleApiError(err, 'Không thể xóa tài sản phòng.')
  } finally {
    isDeleting.value = false
  }
}

// ================= 10. Xử lý Lỗi Chuẩn Hóa =================
const handleApiError = (err, fallbackMessage, mapFieldErrors = false) => {
  const status = err.response?.status
  const data = err.response?.data

  if (status === 401) {
    localStorage.removeItem('access_token')
    localStorage.removeItem('user')
    localStorage.removeItem('vaiTro')
    errorMessage.value = 'Phiên đăng nhập đã hết hạn. Vui lòng đăng nhập lại.'
    router.push({ path: '/dang-nhap', query: { redirect: route.fullPath } })
    return
  }

  if (status === 403) {
    errorMessage.value = data?.message || 'Bạn không có quyền thực hiện thao tác này (403 Forbidden).'
    return
  }

  if (status === 404) {
    errorMessage.value = data?.message || 'Không tìm thấy bản ghi yêu cầu (404 Not Found).'
    return
  }

  if (status === 409) {
    conflictMessage.value = data?.message || 'Xung đột toàn vẹn dữ liệu, không thể thực hiện thao tác này.'
    return
  }

  if (status === 422) {
    if (mapFieldErrors && data?.errors) {
      for (const [field, messages] of Object.entries(data.errors)) {
        formErrors[field] = Array.isArray(messages) ? messages[0] : String(messages)
      }
    } else {
      errorMessage.value = data?.message || 'Dữ liệu gửi lên không hợp lệ (422).'
    }
    return
  }

  if (status === 500) {
    errorMessage.value = data?.message || 'Lỗi hệ thống máy chủ (500). Vui lòng thử lại sau.'
    return
  }

  errorMessage.value = data?.message || fallbackMessage || 'Đã xảy ra lỗi không xác định.'
}

// ================= 11. Formatters & Badges =================
const formatCurrency = (val) => {
  if (val === null || val === undefined) return '0 ₫'
  return Number(val).toLocaleString('vi-VN') + ' ₫'
}

const formatRoomOption = (room) => {
  const name = room.tenPhong || `Phòng #${room.id}`
  const floor = room.tang ? ` - Tầng ${room.tang}` : ''
  const type = room.loaiPhong?.tenLoai ? ` (${room.loaiPhong.tenLoai})` : ''
  return `${name}${floor}${type}`
}

const getMinibarStatusBadge = (status) => {
  if (INACTIVE_MINIBAR_STATUSES.includes(status)) {
    return 'bg-secondary-subtle text-secondary border border-secondary-subtle'
  }
  return 'bg-success-subtle text-success border border-success-subtle'
}

const getAssetConditionBadge = (condition) => {
  if (['Tốt', 'Mới'].includes(condition)) {
    return 'bg-success-subtle text-success border border-success-subtle'
  }
  if (['Cũ', 'Đang bảo trì', 'Hư hỏng nhẹ'].includes(condition)) {
    return 'bg-warning-subtle text-warning-emphasis border border-warning-subtle'
  }
  if (['Hư hỏng', 'Mất mát'].includes(condition)) {
    return 'bg-danger-subtle text-danger border border-danger-subtle'
  }
  return 'bg-secondary-subtle text-secondary border border-secondary-subtle'
}

// ================= 12. Lifecycle =================
onMounted(async () => {
  syncUserFromStorage()
  if (route.query.tab === 'assets') {
    activeTab.value = 'assets'
  }
  await refreshAllData()
})
</script>

<style scoped>
.minibar-catalog-page {
  font-family: 'Inter', sans-serif;
  background-color: #f8fafc;
  min-height: 85vh;
}

.text-navy {
  color: #1e3a5f !important;
}
.bg-navy {
  background-color: #1e3a5f !important;
}
.btn-navy {
  background-color: #1e3a5f;
  border-color: #1e3a5f;
}
.btn-navy:hover {
  background-color: #162d4a;
  border-color: #162d4a;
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
  padding: 8px 16px;
}
.custom-nav-pills .nav-link.active {
  background-color: #1e3a5f;
  color: #ffffff;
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

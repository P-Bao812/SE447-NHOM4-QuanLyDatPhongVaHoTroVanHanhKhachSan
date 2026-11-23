<template>
  <div class="role-permission-page py-4">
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
            Phân quyền người dùng (RBAC)
          </li>
        </ol>
      </nav>

      <!-- 2. Page Header -->
      <div class="row align-items-center mb-4 g-3">
        <div class="col-lg-8">
          <div class="d-flex align-items-center gap-3">
            <div class="header-icon-box bg-teal-subtle text-teal rounded-3 d-flex align-items-center justify-content-center">
              <i class="bi bi-shield-lock fs-3"></i>
            </div>
            <div>
              <h2 class="fw-bold text-navy mb-1">Phân Quyền & Quản Lý Vai Trò (RBAC)</h2>
              <p class="text-muted mb-0 small">
                Cấu hình tập quyền chức năng gán cho từng vai trò (UC12), tra cứu người dùng và gán vai trò có hiệu lực tức thời (UC11).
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
              Chế độ quản trị hệ thống (Toàn quyền)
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
                :disabled="isLoading || isSaving"
                @click="quickSwitchUser('admin', 'Password123@', 'Quản lý')"
              >
                <i class="bi bi-shield-check me-1"></i> Quản lý (admin)
              </button>
              <button
                type="button"
                class="btn btn-sm btn-outline-secondary rounded-3"
                :class="{ 'btn-secondary text-white': currentUser.tenDangNhap === 'letan01' }"
                :disabled="isLoading || isSaving"
                @click="quickSwitchUser('letan01', 'Password123@', 'Lễ tân')"
              >
                <i class="bi bi-person-badge me-1"></i> Lễ tân (letan01)
              </button>
              <button
                type="button"
                class="btn btn-sm btn-outline-secondary rounded-3"
                :class="{ 'btn-secondary text-white': currentUser.tenDangNhap === 'khachhang01' }"
                :disabled="isLoading || isSaving"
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
                Quản lý tài khoản
              </router-link>
              <button
                type="button"
                class="btn btn-sm btn-outline-navy rounded-3 d-flex align-items-center gap-1"
                :disabled="isLoading || isSaving"
                @click="refreshAllData"
              >
                <i class="bi bi-arrow-clockwise" :class="{ 'spin-icon': isLoading }"></i>
                Làm mới
              </button>
            </div>
          </div>
        </div>
      </div>

      <!-- Cảnh báo khi người dùng không phải Quản lý -->
      <div v-if="currentUser.vaiTro && currentUser.vaiTro !== 'Quản lý' && currentUser.vaiTro !== 'Admin'" class="alert alert-warning border-0 shadow-sm rounded-4 d-flex align-items-center gap-3 mb-4">
        <i class="bi bi-exclamation-triangle-fill fs-3 text-warning"></i>
        <div>
          <div class="fw-bold">Cảnh báo Phân quyền (403 Forbidden):</div>
          <div class="small">
            Tài khoản hiện tại có vai trò <strong>{{ currentUser.vaiTro }}</strong>. Chức năng cấu hình phân quyền chỉ dành cho vai trò <strong>Quản lý</strong>. Mọi thao tác cập nhật sẽ bị máy chủ từ chối.
          </div>
        </div>
      </div>

      <!-- 4. Summary Metrics Cards -->
      <div class="row g-3 mb-4">
        <div class="col-sm-6 col-xl-3">
          <div class="card border-0 shadow-sm rounded-4 h-100 bg-white">
            <div class="card-body p-3 d-flex align-items-center gap-3">
              <div class="stat-icon-wrapper rounded-3 bg-primary-subtle text-navy">
                <i class="bi bi-diagram-3-fill"></i>
              </div>
              <div>
                <div class="text-muted small">Vai trò hệ thống</div>
                <h4 class="fw-bold text-navy mb-0">{{ roles.length }}</h4>
              </div>
            </div>
          </div>
        </div>

        <div class="col-sm-6 col-xl-3">
          <div class="card border-0 shadow-sm rounded-4 h-100 bg-white">
            <div class="card-body p-3 d-flex align-items-center gap-3">
              <div class="stat-icon-wrapper rounded-3 bg-success-subtle text-teal">
                <i class="bi bi-key-fill"></i>
              </div>
              <div>
                <div class="text-muted small">Danh mục quyền</div>
                <h4 class="fw-bold text-teal mb-0">{{ permissions.length }}</h4>
              </div>
            </div>
          </div>
        </div>

        <div class="col-sm-6 col-xl-3">
          <div class="card border-0 shadow-sm rounded-4 h-100 bg-white">
            <div class="card-body p-3 d-flex align-items-center gap-3">
              <div class="stat-icon-wrapper rounded-3 bg-info-subtle text-info-emphasis">
                <i class="bi bi-shield-check"></i>
              </div>
              <div>
                <div class="text-muted small">Liên kết quyền đã cấp</div>
                <h4 class="fw-bold text-navy mb-0">{{ totalRolePermissionCount }}</h4>
              </div>
            </div>
          </div>
        </div>

        <div class="col-sm-6 col-xl-3">
          <div class="card border-0 shadow-sm rounded-4 h-100 bg-white">
            <div class="card-body p-3 d-flex align-items-center gap-3">
              <div class="stat-icon-wrapper rounded-3 bg-warning-subtle text-dark">
                <i class="bi bi-people-fill"></i>
              </div>
              <div>
                <div class="text-muted small">Tổng người dùng (UC11)</div>
                <h4 class="fw-bold text-dark mb-0">{{ accountsPagination.total || accounts.length }}</h4>
              </div>
            </div>
          </div>
        </div>
      </div>

      <!-- 5. Main Navigation Tabs -->
      <ul class="nav nav-pills custom-nav-pills mb-4 p-1 bg-white rounded-4 shadow-sm border" role="tablist">
        <li class="nav-item flex-fill" role="presentation">
          <button
            class="nav-link w-100 py-2.5 rounded-3 fw-semibold text-center d-flex align-items-center justify-content-center gap-2"
            :class="{ active: activeTab === 'matrix' }"
            type="button"
            @click="activeTab = 'matrix'"
          >
            <i class="bi bi-grid-3x3-gap-fill"></i>
            <span>Cấu Hình Phân Quyền Theo Vai Trò (UC12)</span>
          </button>
        </li>
        <li class="nav-item flex-fill" role="presentation">
          <button
            class="nav-link w-100 py-2.5 rounded-3 fw-semibold text-center d-flex align-items-center justify-content-center gap-2"
            :class="{ active: activeTab === 'users' }"
            type="button"
            @click="activeTab = 'users'"
          >
            <i class="bi bi-person-lines-fill"></i>
            <span>Người Dùng & Gán Vai Trò (UC11 / UC12)</span>
          </button>
        </li>
      </ul>

      <!-- ======================================================== -->
      <!-- TAB 1: MA TRẬN & CẤU HÌNH PHÂN QUYỀN THEO VAI TRÒ        -->
      <!-- ======================================================== -->
      <div v-show="activeTab === 'matrix'">
        <!-- Role Selection Bar & Action Controls -->
        <div class="card border-0 shadow-sm rounded-4 mb-4 bg-white">
          <div class="card-body p-3 p-md-4">
            <div class="row align-items-center g-3">
              <div class="col-lg-6">
                <label class="form-label small fw-bold text-muted mb-2 text-uppercase">
                  <i class="bi bi-person-badge me-1"></i> Chọn vai trò cấu hình:
                </label>
                <div class="d-flex flex-wrap gap-2">
                  <button
                    v-for="role in roles"
                    :key="role.id"
                    type="button"
                    class="btn rounded-3 d-flex align-items-center gap-2 px-3 py-2 text-start position-relative"
                    :class="selectedRoleId === role.id ? 'btn-navy text-white shadow-sm' : 'btn-outline-secondary'"
                    @click="selectRole(role.id)"
                  >
                    <i :class="getRoleIcon(role.tenVaiTro)"></i>
                    <div>
                      <div class="fw-bold lh-1">{{ role.tenVaiTro }}</div>
                      <small class="opacity-75" style="font-size: 0.72rem;">
                        {{ getRoleCurrentPermsCount(role.id) }} / {{ permissions.length }} quyền
                      </small>
                    </div>
                    <span
                      v-if="hasUnsavedChangesForRole(role.id)"
                      class="position-absolute top-0 start-100 translate-middle p-1.5 bg-warning border border-light rounded-circle"
                      title="Có thay đổi chưa lưu"
                    ></span>
                  </button>
                  <button
                    type="button"
                    class="btn rounded-3 d-flex align-items-center gap-1 px-3 py-2"
                    :class="selectedRoleId === 'all' ? 'btn-teal text-white shadow-sm' : 'btn-outline-secondary'"
                    @click="selectedRoleId = 'all'"
                  >
                    <i class="bi bi-table"></i>
                    <span class="fw-bold">Bảng ma trận tổng hợp</span>
                  </button>
                </div>
              </div>

              <div class="col-lg-6 text-lg-end">
                <div v-if="selectedRoleId !== 'all'" class="d-flex flex-wrap align-items-center justify-content-lg-end gap-2">
                  <button
                    type="button"
                    class="btn btn-sm btn-outline-secondary rounded-3"
                    :disabled="isSaving || isRoleManager(selectedRole)"
                    @click="selectAllPermissions"
                  >
                    <i class="bi bi-check-all me-1"></i> Chọn tất cả
                  </button>
                  <button
                    type="button"
                    class="btn btn-sm btn-outline-secondary rounded-3"
                    :disabled="isSaving || isRoleManager(selectedRole)"
                    @click="deselectAllPermissions"
                  >
                    <i class="bi bi-dash-circle me-1"></i> Bỏ chọn tất cả
                  </button>
                  <button
                    type="button"
                    class="btn btn-sm btn-outline-danger rounded-3"
                    :disabled="!hasUnsavedChanges || isSaving"
                    @click="resetRolePermissions"
                  >
                    <i class="bi bi-arrow-counterclockwise me-1"></i> Hủy thay đổi
                  </button>
                  <button
                    type="button"
                    class="btn btn-teal text-white rounded-3 fw-semibold px-3 py-2 shadow-sm d-flex align-items-center gap-1.5"
                    :disabled="!hasUnsavedChanges || isSaving"
                    @click="openConfirmModal"
                  >
                    <span v-if="isSaving" class="spinner-border spinner-border-sm me-1"></span>
                    <i v-else class="bi bi-check-circle-fill me-1"></i>
                    Lưu cấu hình quyền
                  </button>
                </div>
              </div>
            </div>

            <!-- Notice for Quản lý Role Protection -->
            <div v-if="isRoleManager(selectedRole)" class="alert alert-info border-0 rounded-3 mt-3 mb-0 py-2 px-3 small d-flex align-items-center gap-2">
              <i class="bi bi-shield-fill-check fs-5 text-primary"></i>
              <div>
                <strong>Quy tắc bảo mật (BR08.14):</strong> Vai trò <strong>Quản lý</strong> là quyền quản trị tối cao, không được gỡ bỏ quyền <code>AUTH_MANAGE</code> hoặc để rỗng danh sách quyền nhằm ngăn chặn tự hạ quyền hoặc vô hiệu hóa hệ thống.
              </div>
            </div>
          </div>
        </div>

        <!-- Single Role Permission Config View -->
        <div v-if="selectedRoleId !== 'all' && selectedRole" class="card border-0 shadow-sm rounded-4 mb-4 bg-white overflow-hidden">
          <div class="card-header bg-white border-bottom p-3 px-md-4 d-flex flex-wrap align-items-center justify-content-between gap-2">
            <div>
              <div class="d-flex align-items-center gap-2">
                <h5 class="fw-bold text-navy mb-0">
                  <i :class="getRoleIcon(selectedRole.tenVaiTro)" class="text-teal me-1"></i>
                  Cấu Hình Quyền: {{ selectedRole.tenVaiTro }}
                </h5>
                <span class="badge bg-teal-subtle text-teal fw-semibold">
                  {{ editedPermissions[selectedRole.id]?.length || 0 }} / {{ permissions.length }} quyền được cấp
                </span>
                <span v-if="hasUnsavedChanges" class="badge bg-warning text-dark fw-semibold">
                  <i class="bi bi-clock-history me-1"></i> Chưa lưu thay đổi
                </span>
              </div>
              <small class="text-muted">{{ selectedRole.moTa || 'Chưa có mô tả vai trò.' }}</small>
            </div>

            <div class="d-flex align-items-center gap-2">
              <div class="input-group input-group-sm" style="max-width: 240px;">
                <span class="input-group-text bg-light border-end-0">
                  <i class="bi bi-search text-muted"></i>
                </span>
                <input
                  v-model="permSearchQuery"
                  type="text"
                  class="form-control bg-light border-start-0"
                  placeholder="Lọc tên hoặc mô tả quyền..."
                />
              </div>
            </div>
          </div>

          <div class="card-body p-0">
            <!-- Loading state -->
            <div v-if="isLoading" class="text-center py-5">
              <div class="spinner-border text-teal mb-2" role="status"></div>
              <div class="text-muted small">Đang tải cấu hình phân quyền...</div>
            </div>

            <!-- Permission Groups Accordion / List -->
            <div v-else class="p-3 p-md-4">
              <div class="row g-3">
                <div
                  v-for="(group, gIdx) in filteredPermissionGroups"
                  :key="gIdx"
                  class="col-12"
                >
                  <div class="card border rounded-3 overflow-hidden">
                    <div class="card-header bg-light-subtle py-2.5 px-3 d-flex align-items-center justify-content-between">
                      <div class="d-flex align-items-center gap-2">
                        <i :class="group.icon" class="text-navy"></i>
                        <span class="fw-bold text-navy small">{{ group.name }}</span>
                        <span class="badge bg-secondary-subtle text-secondary small">
                          {{ countActiveInGroup(group) }} / {{ group.permissions.length }}
                        </span>
                      </div>
                      <div class="d-flex align-items-center gap-2">
                        <button
                          type="button"
                          class="btn btn-link btn-sm text-decoration-none p-0 text-teal small fw-semibold"
                          :disabled="isRoleManager(selectedRole) && group.hasAuthManage"
                          @click="toggleGroupPermissions(group, true)"
                        >
                          Chọn nhóm
                        </button>
                        <span class="text-muted">|</span>
                        <button
                          type="button"
                          class="btn btn-link btn-sm text-decoration-none p-0 text-muted small"
                          :disabled="isRoleManager(selectedRole) && group.hasAuthManage"
                          @click="toggleGroupPermissions(group, false)"
                        >
                          Bỏ chọn nhóm
                        </button>
                      </div>
                    </div>

                    <div class="card-body p-3">
                      <div class="row g-2">
                        <div
                          v-for="perm in group.permissions"
                          :key="perm.id"
                          class="col-md-6 col-xl-4"
                        >
                          <label
                            class="perm-checkbox-item p-2.5 rounded-3 border d-flex align-items-start gap-2.5 h-100 transition-all cursor-pointer"
                            :class="{
                              'border-teal bg-teal-subtle-50': isPermSelected(perm.id),
                              'bg-light opacity-75': isPermLocked(perm.id),
                            }"
                          >
                            <input
                              type="checkbox"
                              class="form-check-input mt-1 flex-shrink-0"
                              :checked="isPermSelected(perm.id)"
                              :disabled="isPermLocked(perm.id) || isSaving"
                              @change="togglePerm(perm.id)"
                            />
                            <div class="flex-grow-1 min-w-0">
                              <div class="d-flex align-items-center gap-1.5 flex-wrap">
                                <span class="fw-bold small text-navy font-monospace">{{ perm.tenQuyen }}</span>
                                <span
                                  v-if="isPermLocked(perm.id)"
                                  class="badge bg-danger-subtle text-danger py-0 px-1.5"
                                  style="font-size: 0.65rem;"
                                >
                                  Bắt buộc
                                </span>
                              </div>
                              <div class="text-muted small text-truncate-2 lh-sm mt-0.5" style="font-size: 0.78rem;">
                                {{ perm.moTa || 'Chưa có mô tả' }}
                              </div>
                            </div>
                          </label>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>

                <div v-if="filteredPermissionGroups.length === 0" class="col-12 text-center py-4 text-muted">
                  <i class="bi bi-search fs-3 d-block mb-1"></i>
                  Không tìm thấy quyền phù hợp với từ khóa "{{ permSearchQuery }}".
                </div>
              </div>
            </div>
          </div>
        </div>

        <!-- All Roles Matrix Table View -->
        <div v-else class="card border-0 shadow-sm rounded-4 mb-4 bg-white overflow-hidden">
          <div class="card-header bg-white border-bottom p-3 px-md-4 d-flex align-items-center justify-content-between flex-wrap gap-2">
            <div>
              <h5 class="fw-bold text-navy mb-0">
                <i class="bi bi-table text-teal me-1"></i>
                Ma Trận Phân Quyền Tổng Hợp
              </h5>
              <small class="text-muted">Đối chiếu quyền của toàn bộ các vai trò trong hệ thống khách sạn CDIO4.</small>
            </div>
            <div class="d-flex align-items-center gap-2">
              <span class="badge bg-teal-subtle text-teal">
                <i class="bi bi-check2-circle me-1"></i> Áp dụng tức thời (BR08.15)
              </span>
            </div>
          </div>

          <div class="table-responsive">
            <table class="table table-hover align-middle mb-0 matrix-table">
              <thead class="bg-light">
                <tr>
                  <th style="width: 50px;" class="text-center">#</th>
                  <th style="min-width: 200px;">Quyền Chức Năng</th>
                  <th style="min-width: 250px;">Mô Tả Quyền</th>
                  <th
                    v-for="role in roles"
                    :key="role.id"
                    class="text-center"
                    style="min-width: 130px;"
                  >
                    <div class="fw-bold text-navy">{{ role.tenVaiTro }}</div>
                    <small class="badge bg-secondary-subtle text-secondary" style="font-size: 0.68rem;">
                      {{ getRoleCurrentPermsCount(role.id) }} quyền
                    </small>
                  </th>
                </tr>
              </thead>
              <tbody>
                <tr v-for="(perm, pIdx) in permissions" :key="perm.id">
                  <td class="text-center text-muted small">{{ pIdx + 1 }}</td>
                  <td>
                    <div class="fw-bold font-monospace text-navy small">{{ perm.tenQuyen }}</div>
                  </td>
                  <td>
                    <div class="small text-muted">{{ perm.moTa }}</div>
                  </td>
                  <td
                    v-for="role in roles"
                    :key="role.id"
                    class="text-center"
                  >
                    <span
                      v-if="roleHasPermission(role.id, perm.id)"
                      class="badge bg-success-subtle text-teal px-2 py-1 rounded-pill"
                    >
                      <i class="bi bi-check-circle-fill me-1"></i> Có
                    </span>
                    <span
                      v-else
                      class="badge bg-light text-muted px-2 py-1 rounded-pill"
                    >
                      <i class="bi bi-dash"></i>
                    </span>
                  </td>
                </tr>
              </tbody>
            </table>
          </div>
        </div>
      </div>

      <!-- ======================================================== -->
      <!-- TAB 2: NGƯỜI DÙNG & GÁN VAI TRÒ (UC11 / UC12)           -->
      <!-- ======================================================== -->
      <div v-show="activeTab === 'users'">
        <div class="card border-0 shadow-sm rounded-4 mb-4 bg-white overflow-hidden">
          <div class="card-header bg-white border-bottom p-3 px-md-4">
            <div class="row align-items-center g-3">
              <div class="col-md-5">
                <div class="input-group">
                  <span class="input-group-text bg-light border-end-0">
                    <i class="bi bi-search text-muted"></i>
                  </span>
                  <input
                    v-model="userSearchQuery"
                    type="text"
                    class="form-control bg-light border-start-0"
                    placeholder="Tìm tên đăng nhập, họ tên, email, CCCD, SĐT..."
                    @keyup.enter="handleUserSearch"
                  />
                  <button
                    class="btn btn-navy text-white px-3"
                    type="button"
                    :disabled="isSearchingUsers"
                    @click="handleUserSearch"
                  >
                    <span v-if="isSearchingUsers" class="spinner-border spinner-border-sm"></span>
                    <span v-else>Tìm</span>
                  </button>
                </div>
              </div>

              <div class="col-md-7">
                <div class="d-flex flex-wrap align-items-center justify-content-md-end gap-2">
                  <select
                    v-model="userRoleFilter"
                    class="form-select form-select-sm w-auto"
                    @change="handleUserSearch"
                  >
                    <option value="">-- Tất cả vai trò --</option>
                    <option v-for="role in roles" :key="role.id" :value="role.tenVaiTro">
                      {{ role.tenVaiTro }}
                    </option>
                  </select>

                  <select
                    v-model="userStatusFilter"
                    class="form-select form-select-sm w-auto"
                    @change="handleUserSearch"
                  >
                    <option value="">-- Trạng thái --</option>
                    <option value="Hoạt động">Hoạt động</option>
                    <option value="Khóa">Đã khóa</option>
                  </select>

                  <button
                    type="button"
                    class="btn btn-sm btn-outline-secondary rounded-3"
                    @click="resetUserFilters"
                  >
                    <i class="bi bi-x-circle me-1"></i> Xóa lọc
                  </button>
                </div>
              </div>
            </div>
          </div>

          <div class="table-responsive">
            <table class="table table-hover align-middle mb-0 user-table">
              <thead class="bg-light">
                <tr>
                  <th style="width: 60px;" class="text-center">ID</th>
                  <th style="min-width: 180px;">Tài Khoản</th>
                  <th style="min-width: 180px;">Họ & Tên</th>
                  <th style="min-width: 140px;">Vai Trò Hiện Tại</th>
                  <th style="min-width: 120px;">Trạng Thái</th>
                  <th style="min-width: 160px;">Quyền Hạn Thừa Kế</th>
                  <th style="min-width: 140px;" class="text-end">Thao Tác</th>
                </tr>
              </thead>
              <tbody>
                <tr v-if="isSearchingUsers">
                  <td colspan="7" class="text-center py-5">
                    <div class="spinner-border text-teal mb-2" role="status"></div>
                    <div class="text-muted small">Đang nạp danh sách tài khoản...</div>
                  </td>
                </tr>

                <tr v-else-if="accounts.length === 0">
                  <td colspan="7" class="text-center py-5 text-muted">
                    <i class="bi bi-person-x fs-1 d-block mb-2 text-secondary"></i>
                    Không tìm thấy tài khoản nào phù hợp với điều kiện tìm kiếm.
                  </td>
                </tr>

                <tr v-for="acc in accounts" :key="acc.id">
                  <td class="text-center text-muted small fw-semibold">#{{ acc.id }}</td>
                  <td>
                    <div class="d-flex align-items-center gap-2">
                      <div
                        class="avatar-circle rounded-circle d-flex align-items-center justify-content-center text-white fw-bold shadow-sm"
                        :class="getRoleColorClass(acc.vaiTro)"
                        style="width: 36px; height: 36px; font-size: 0.85rem;"
                      >
                        {{ (acc.tenDangNhap || 'U').substring(0, 2).toUpperCase() }}
                      </div>
                      <div>
                        <div class="fw-bold text-navy small">{{ acc.tenDangNhap }}</div>
                        <small class="text-muted" style="font-size: 0.72rem;">
                          {{ acc.nhanVien?.soDienThoai || acc.khachHang?.soDienThoai || acc.khachHang?.email || 'N/A' }}
                        </small>
                      </div>
                    </div>
                  </td>
                  <td>
                    <div class="fw-semibold text-navy small">
                      {{ acc.nhanVien?.hoTen || acc.khachHang?.hoTen || 'Chưa cập nhật' }}
                    </div>
                    <small class="text-muted" style="font-size: 0.72rem;">
                      CCCD: {{ acc.nhanVien?.cccd || acc.khachHang?.cccd || '---' }}
                    </small>
                  </td>
                  <td>
                    <span
                      class="badge px-2.5 py-1.5 rounded-pill d-inline-flex align-items-center gap-1"
                      :class="getRoleBadgeClass(acc.vaiTro)"
                    >
                      <i :class="getRoleIcon(acc.vaiTro)"></i>
                      {{ acc.vaiTro }}
                    </span>
                  </td>
                  <td>
                    <span
                      class="badge rounded-pill px-2.5 py-1"
                      :class="acc.trangThai === 'Hoạt động' ? 'bg-success-subtle text-teal' : 'bg-danger-subtle text-danger'"
                    >
                      <i :class="acc.trangThai === 'Hoạt động' ? 'bi bi-check-circle-fill' : 'bi bi-lock-fill'" class="me-1"></i>
                      {{ acc.trangThai }}
                    </span>
                  </td>
                  <td>
                    <div class="d-flex align-items-center gap-1.5 flex-wrap">
                      <span class="badge bg-teal-subtle text-teal small">
                        {{ getPermsCountByRoleName(acc.vaiTro) }} quyền
                      </span>
                      <button
                        type="button"
                        class="btn btn-link btn-sm text-decoration-none p-0 small text-navy"
                        @click="openViewUserPermsModal(acc)"
                      >
                        Xem tập quyền
                      </button>
                    </div>
                  </td>
                  <td class="text-end">
                    <button
                      type="button"
                      class="btn btn-sm btn-outline-navy rounded-3 d-inline-flex align-items-center gap-1"
                      :disabled="isUpdatingUserRole"
                      @click="openAssignRoleModal(acc)"
                    >
                      <i class="bi bi-shield-shaded"></i>
                      Đổi vai trò
                    </button>
                  </td>
                </tr>
              </tbody>
            </table>
          </div>

          <!-- Pagination Bar -->
          <div v-if="accountsPagination.lastPage > 1" class="card-footer bg-white border-top p-3 d-flex flex-wrap align-items-center justify-content-between gap-2">
            <div class="small text-muted">
              Hiển thị {{ accounts.length }} / {{ accountsPagination.total }} tài khoản
            </div>
            <ul class="pagination pagination-sm mb-0">
              <li class="page-item" :class="{ disabled: accountsPagination.currentPage <= 1 }">
                <button class="page-link" @click="fetchAccounts(accountsPagination.currentPage - 1)">
                  Trước
                </button>
              </li>
              <li
                v-for="page in accountsPagination.lastPage"
                :key="page"
                class="page-item"
                :class="{ active: page === accountsPagination.currentPage }"
              >
                <button class="page-link" @click="fetchAccounts(page)">
                  {{ page }}
                </button>
              </li>
              <li class="page-item" :class="{ disabled: accountsPagination.currentPage >= accountsPagination.lastPage }">
                <button class="page-link" @click="fetchAccounts(accountsPagination.currentPage + 1)">
                  Sau
                </button>
              </li>
            </ul>
          </div>
        </div>
      </div>
    </div>

    <!-- ======================================================== -->
    <!-- MODAL 1: XÁC NHẬN LƯU CẤU HÌNH PHÂN QUYỀN (UC12)         -->
    <!-- ======================================================== -->
    <div
      v-if="showConfirmModal"
      class="modal-backdrop fade show"
      style="z-index: 1040;"
    ></div>
    <div
      v-if="showConfirmModal"
      class="modal fade show d-block"
      tabindex="-1"
      style="z-index: 1050;"
    >
      <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg rounded-4 overflow-hidden">
          <div class="modal-header bg-navy text-white px-4 py-3">
            <div class="d-flex align-items-center gap-2">
              <i class="bi bi-shield-check fs-5"></i>
              <h5 class="modal-title fw-bold mb-0">Xác Nhận Lưu Phân Quyền</h5>
            </div>
            <button
              type="button"
              class="btn-close btn-close-white"
              :disabled="isSaving"
              @click="showConfirmModal = false"
            ></button>
          </div>

          <div class="modal-body p-4">
            <div class="mb-3">
              <p class="mb-2">
                Bạn đang chuẩn bị cập nhật danh sách quyền chức năng cho vai trò:
              </p>
              <div class="p-3 bg-light rounded-3 d-flex align-items-center justify-content-between">
                <div class="d-flex align-items-center gap-2">
                  <i :class="getRoleIcon(selectedRole?.tenVaiTro)" class="fs-4 text-teal"></i>
                  <div>
                    <h6 class="fw-bold text-navy mb-0">{{ selectedRole?.tenVaiTro }}</h6>
                    <small class="text-muted">{{ selectedRole?.moTa }}</small>
                  </div>
                </div>
                <span class="badge bg-teal text-white fs-6">
                  {{ editedPermissions[selectedRole?.id]?.length || 0 }} quyền
                </span>
              </div>
            </div>

            <!-- Tóm tắt thay đổi quyền -->
            <div class="mb-3 small">
              <div class="fw-bold text-navy mb-1.5">Chi tiết phân quyền mới:</div>
              <div class="p-2 border rounded-3 bg-light max-h-150 overflow-y-auto">
                <div class="d-flex flex-wrap gap-1">
                  <span
                    v-for="permId in (editedPermissions[selectedRole?.id] || [])"
                    :key="permId"
                    class="badge bg-teal-subtle text-teal font-monospace"
                  >
                    {{ getPermNameById(permId) }}
                  </span>
                  <span v-if="(editedPermissions[selectedRole?.id] || []).length === 0" class="text-danger">
                    Không có quyền nào được chọn
                  </span>
                </div>
              </div>
            </div>

            <div class="alert alert-warning border-0 rounded-3 mb-0 small d-flex align-items-center gap-2">
              <i class="bi bi-exclamation-triangle-fill fs-5 text-warning flex-shrink-0"></i>
              <div>
                <strong>Lưu ý quan trọng (BR08.15):</strong> Thay đổi này sẽ được ghi vào Security Audit Log và có hiệu lực tức thời đối với toàn bộ người dùng mang vai trò này.
              </div>
            </div>
          </div>

          <div class="modal-footer bg-light px-4 py-3 border-top">
            <button
              type="button"
              class="btn btn-outline-secondary rounded-3"
              :disabled="isSaving"
              @click="showConfirmModal = false"
            >
              Hủy bỏ
            </button>
            <button
              type="button"
              class="btn btn-teal text-white rounded-3 fw-semibold px-4 d-flex align-items-center gap-1.5 shadow-sm"
              :disabled="isSaving"
              @click="saveRolePermissions"
            >
              <span v-if="isSaving" class="spinner-border spinner-border-sm me-1"></span>
              <i v-else class="bi bi-check-lg me-1"></i>
              Xác nhận lưu
            </button>
          </div>
        </div>
      </div>
    </div>

    <!-- ======================================================== -->
    <!-- MODAL 2: GÁN VAI TRÒ CHO TÀI KHOẢN (UC11 / UC12)         -->
    <!-- ======================================================== -->
    <div
      v-if="showAssignRoleModal"
      class="modal-backdrop fade show"
      style="z-index: 1040;"
    ></div>
    <div
      v-if="showAssignRoleModal"
      class="modal fade show d-block"
      tabindex="-1"
      style="z-index: 1050;"
    >
      <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg rounded-4 overflow-hidden">
          <div class="modal-header bg-navy text-white px-4 py-3">
            <div class="d-flex align-items-center gap-2">
              <i class="bi bi-person-gear fs-5"></i>
              <h5 class="modal-title fw-bold mb-0">Thay Đổi Vai Trò Người Dùng</h5>
            </div>
            <button
              type="button"
              class="btn-close btn-close-white"
              :disabled="isUpdatingUserRole"
              @click="closeAssignRoleModal"
            ></button>
          </div>

          <div class="modal-body p-4">
            <div class="mb-3">
              <div class="p-3 bg-light rounded-3 d-flex align-items-center gap-3">
                <div
                  class="avatar-circle rounded-circle d-flex align-items-center justify-content-center text-white fw-bold shadow-sm"
                  :class="getRoleColorClass(targetAccount?.vaiTro)"
                  style="width: 44px; height: 44px; font-size: 1rem;"
                >
                  {{ (targetAccount?.tenDangNhap || 'U').substring(0, 2).toUpperCase() }}
                </div>
                <div>
                  <h6 class="fw-bold text-navy mb-0">{{ targetAccount?.tenDangNhap }}</h6>
                  <small class="text-muted">
                    {{ targetAccount?.nhanVien?.hoTen || targetAccount?.khachHang?.hoTen || 'Người dùng hệ thống' }}
                  </small>
                </div>
              </div>
            </div>

            <div class="mb-3">
              <label class="form-label small fw-bold text-navy">
                Chọn vai trò mới: <span class="text-danger">*</span>
              </label>
              <div class="d-flex flex-column gap-2">
                <label
                  v-for="role in roles"
                  :key="role.id"
                  class="p-2.5 rounded-3 border d-flex align-items-center justify-content-between cursor-pointer transition-all"
                  :class="{
                    'border-teal bg-teal-subtle-50': newSelectedRole === role.tenVaiTro,
                    'border-light-subtle': newSelectedRole !== role.tenVaiTro,
                  }"
                >
                  <div class="d-flex align-items-center gap-2.5">
                    <input
                      v-model="newSelectedRole"
                      type="radio"
                      name="roleOption"
                      class="form-check-input mt-0"
                      :value="role.tenVaiTro"
                    />
                    <div>
                      <div class="fw-bold small text-navy">{{ role.tenVaiTro }}</div>
                      <small class="text-muted" style="font-size: 0.72rem;">{{ role.moTa }}</small>
                    </div>
                  </div>
                  <span class="badge bg-secondary-subtle text-secondary small">
                    {{ getRoleCurrentPermsCount(role.id) }} quyền
                  </span>
                </label>
              </div>
            </div>

            <div class="alert alert-warning border-0 rounded-3 mb-0 small d-flex align-items-center gap-2">
              <i class="bi bi-info-circle-fill fs-5 text-warning flex-shrink-0"></i>
              <div>
                <strong>Lưu ý phiên đăng nhập (BR08.15):</strong> Khi đổi vai trò, toàn bộ Token truy cập hiện tại của tài khoản sẽ lập tức bị thu hồi để buộc đăng nhập lại theo vai trò mới.
              </div>
            </div>
          </div>

          <div class="modal-footer bg-light px-4 py-3 border-top">
            <button
              type="button"
              class="btn btn-outline-secondary rounded-3"
              :disabled="isUpdatingUserRole"
              @click="closeAssignRoleModal"
            >
              Hủy bỏ
            </button>
            <button
              type="button"
              class="btn btn-navy text-white rounded-3 fw-semibold px-4 d-flex align-items-center gap-1.5 shadow-sm"
              :disabled="isUpdatingUserRole || newSelectedRole === targetAccount?.vaiTro"
              @click="submitAssignRole"
            >
              <span v-if="isUpdatingUserRole" class="spinner-border spinner-border-sm me-1"></span>
              <i v-else class="bi bi-check2-circle me-1"></i>
              Cập nhật vai trò
            </button>
          </div>
        </div>
      </div>
    </div>

    <!-- ======================================================== -->
    <!-- MODAL 3: XEM CHI TIẾT TẬP QUYỀN CỦA TÀI KHOẢN            -->
    <!-- ======================================================== -->
    <div
      v-if="showUserPermsModal"
      class="modal-backdrop fade show"
      style="z-index: 1040;"
    ></div>
    <div
      v-if="showUserPermsModal"
      class="modal fade show d-block"
      tabindex="-1"
      style="z-index: 1050;"
    >
      <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content border-0 shadow-lg rounded-4 overflow-hidden">
          <div class="modal-header bg-navy text-white px-4 py-3">
            <div class="d-flex align-items-center gap-2">
              <i class="bi bi-key-fill fs-5"></i>
              <h5 class="modal-title fw-bold mb-0">
                Tập Quyền Thừa Kế: {{ targetAccount?.tenDangNhap }}
              </h5>
            </div>
            <button
              type="button"
              class="btn-close btn-close-white"
              @click="showUserPermsModal = false"
            ></button>
          </div>

          <div class="modal-body p-4">
            <div class="d-flex align-items-center justify-content-between p-3 bg-light rounded-3 mb-3">
              <div>
                <div class="fw-bold text-navy">
                  {{ targetAccount?.nhanVien?.hoTen || targetAccount?.khachHang?.hoTen || targetAccount?.tenDangNhap }}
                </div>
                <small class="text-muted">Vai trò: <span class="badge bg-teal text-white">{{ targetAccount?.vaiTro }}</span></small>
              </div>
              <div class="text-end">
                <span class="badge bg-primary fs-6">
                  {{ getUserPermissions(targetAccount?.vaiTro).length }} quyền
                </span>
              </div>
            </div>

            <div class="row g-2">
              <div
                v-for="perm in getUserPermissions(targetAccount?.vaiTro)"
                :key="perm.id"
                class="col-md-6"
              >
                <div class="p-2.5 border rounded-3 bg-white h-100">
                  <div class="fw-bold small font-monospace text-teal">{{ perm.tenQuyen }}</div>
                  <div class="small text-muted" style="font-size: 0.78rem;">{{ perm.moTa }}</div>
                </div>
              </div>
              <div v-if="getUserPermissions(targetAccount?.vaiTro).length === 0" class="col-12 text-center text-muted py-3">
                Không có quyền nào được gán cho vai trò này.
              </div>
            </div>
          </div>

          <div class="modal-footer bg-light px-4 py-3 border-top">
            <button
              type="button"
              class="btn btn-secondary rounded-3"
              @click="showUserPermsModal = false"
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
const activeTab = ref('matrix')
const isLoading = ref(false)
const isSaving = ref(false)
const isSearchingUsers = ref(false)
const isUpdatingUserRole = ref(false)

const currentUser = ref({})
const roles = ref([])
const permissions = ref([])
const selectedRoleId = ref(1) // Mặc định chọn Quản lý (ID 1)
const editedPermissions = reactive({}) // Map: roleId -> array of perm IDs
const originalPermissions = reactive({}) // Map: roleId -> array of perm IDs ban đầu

const permSearchQuery = ref('')

// Dữ liệu Người dùng (UC11)
const accounts = ref([])
const userSearchQuery = ref('')
const userRoleFilter = ref('')
const userStatusFilter = ref('')
const accountsPagination = reactive({
  currentPage: 1,
  lastPage: 1,
  perPage: 10,
  total: 0,
})

// Modals State
const showConfirmModal = ref(false)
const showAssignRoleModal = ref(false)
const showUserPermsModal = ref(false)
const targetAccount = ref(null)
const newSelectedRole = ref('')

// Toast state
const toast = reactive({
  show: false,
  message: '',
  type: 'success',
})

const showToast = (message, type = 'success') => {
  toast.message = message
  toast.type = type
  toast.show = true
  setTimeout(() => {
    toast.show = false
  }, 4000)
}

// 2. Computed Properties
const selectedRole = computed(() => {
  if (selectedRoleId.value === 'all') return null
  return roles.value.find((r) => r.id === Number(selectedRoleId.value)) || null
})

const totalRolePermissionCount = computed(() => {
  let count = 0
  roles.value.forEach((r) => {
    count += (r.maQuyen || []).length
  })
  return count
})

const hasUnsavedChanges = computed(() => {
  if (selectedRoleId.value === 'all' || !selectedRole.value) return false
  const rId = selectedRole.value.id
  const current = (editedPermissions[rId] || []).slice().sort()
  const orig = (originalPermissions[rId] || []).slice().sort()
  if (current.length !== orig.length) return true
  for (let i = 0; i < current.length; i++) {
    if (current[i] !== orig[i]) return true
  }
  return false
})

const hasUnsavedChangesForRole = (roleId) => {
  const current = (editedPermissions[roleId] || []).slice().sort()
  const orig = (originalPermissions[roleId] || []).slice().sort()
  if (current.length !== orig.length) return true
  for (let i = 0; i < current.length; i++) {
    if (current[i] !== orig[i]) return true
  }
  return false
}

// Phân nhóm quyền chức năng hệ thống theo phân hệ
const permissionGroupsDefinition = [
  {
    name: '1. Phân hệ Tài khoản & Phân quyền',
    icon: 'bi bi-shield-lock-fill',
    codes: ['AUTH_MANAGE'],
    hasAuthManage: true,
  },
  {
    name: '2. Phân hệ Phòng & Sơ đồ phòng',
    icon: 'bi bi-door-open-fill',
    codes: ['ROOM_VIEW', 'ROOM_MANAGE'],
    hasAuthManage: false,
  },
  {
    name: '3. Phân hệ Đặt phòng & Tiền sảnh',
    icon: 'bi bi-calendar-check-fill',
    codes: ['BOOKING_CREATE', 'BOOKING_MANAGE', 'FRONT_DESK_OPERATIONS'],
    hasAuthManage: false,
  },
  {
    name: '4. Phân hệ Buồng phòng & Tài sản',
    icon: 'bi bi-house-door-fill',
    codes: ['HOUSEKEEPING_OPERATIONS', 'MINIBAR_ASSET_MANAGE'],
    hasAuthManage: false,
  },
  {
    name: '5. Phân hệ Khách hàng & Nhân viên',
    icon: 'bi bi-people-fill',
    codes: ['CUSTOMER_PROFILE_MANAGE', 'EMPLOYEE_MANAGE'],
    hasAuthManage: false,
  },
  {
    name: '6. Phân hệ Hóa đơn & Dịch vụ',
    icon: 'bi bi-receipt-cutoff',
    codes: ['INVOICE_PAYMENT_MANAGE', 'SERVICE_MANAGE', 'PROMOTION_MANAGE'],
    hasAuthManage: false,
  },
  {
    name: '7. Phân hệ Báo cáo & Đánh giá',
    icon: 'bi bi-bar-chart-fill',
    codes: ['REPORT_VIEW', 'REVIEW_MANAGE', 'CUSTOMER_REVIEW'],
    hasAuthManage: false,
  },
]

const permissionGroups = computed(() => {
  const codeToPerm = {}
  permissions.value.forEach((p) => {
    codeToPerm[p.tenQuyen] = p
  })

  return permissionGroupsDefinition.map((g) => {
    const list = []
    g.codes.forEach((code) => {
      if (codeToPerm[code]) {
        list.push(codeToPerm[code])
      }
    })
    return {
      name: g.name,
      icon: g.icon,
      hasAuthManage: g.hasAuthManage,
      permissions: list,
    }
  }).filter((g) => g.permissions.length > 0)
})

const filteredPermissionGroups = computed(() => {
  const query = permSearchQuery.value.trim().toLowerCase()
  if (!query) return permissionGroups.value

  return permissionGroups.value.map((g) => {
    const filtered = g.permissions.filter((p) => {
      return (
        p.tenQuyen.toLowerCase().includes(query) ||
        (p.moTa && p.moTa.toLowerCase().includes(query))
      )
    })
    return {
      ...g,
      permissions: filtered,
    }
  }).filter((g) => g.permissions.length > 0)
})

// 3. API Calls
const fetchRolesAndPermissions = async () => {
  isLoading.value = true
  try {
    const token = localStorage.getItem('access_token')
    const response = await axios.get('/api/v1/roles-permissions', {
      headers: { Authorization: `Bearer ${token}` },
    })

    if (response.data && response.data.success) {
      roles.value = response.data.data.roles || []
      permissions.value = response.data.data.permissions || []

      // Đồng bộ state chỉnh sửa
      roles.value.forEach((role) => {
        const pIds = (role.quyen || []).map((q) => q.id)
        editedPermissions[role.id] = [...pIds]
        originalPermissions[role.id] = [...pIds]
      })

      // Giữ vai trò đang chọn nếu có
      if (!roles.value.find((r) => r.id === Number(selectedRoleId.value)) && selectedRoleId.value !== 'all') {
        if (roles.value.length > 0) {
          selectedRoleId.value = roles.value[0].id
        }
      }
    }
  } catch (err) {
    handleApiError(err, 'Không thể tải danh sách vai trò và phân quyền.')
  } finally {
    isLoading.value = false
  }
}

const fetchAccounts = async (page = 1) => {
  isSearchingUsers.value = true
  try {
    const token = localStorage.getItem('access_token')
    const params = {
      page,
      per_page: accountsPagination.perPage,
    }
    if (userSearchQuery.value.trim()) params.keyword = userSearchQuery.value.trim()
    if (userRoleFilter.value) params.vaiTro = userRoleFilter.value
    if (userStatusFilter.value) params.trangThai = userStatusFilter.value

    const response = await axios.get('/api/v1/accounts', {
      params,
      headers: { Authorization: `Bearer ${token}` },
    })

    if (response.data && response.data.success) {
      accounts.value = response.data.data || []
      if (response.data.meta) {
        accountsPagination.currentPage = response.data.meta.current_page
        accountsPagination.lastPage = response.data.meta.last_page
        accountsPagination.total = response.data.meta.total
      }
    }
  } catch (err) {
    handleApiError(err, 'Không thể tải danh sách tài khoản người dùng.')
  } finally {
    isSearchingUsers.value = false
  }
}

const handleUserSearch = () => {
  accountsPagination.currentPage = 1
  fetchAccounts(1)
}

const resetUserFilters = () => {
  userSearchQuery.value = ''
  userRoleFilter.value = ''
  userStatusFilter.value = ''
  handleUserSearch()
}

const refreshAllData = async () => {
  await Promise.all([fetchRolesAndPermissions(), fetchAccounts(1)])
  showToast('Đã làm mới dữ liệu vai trò và phân quyền thành công.', 'success')
}

// 4. Role Permission Edit Actions
const selectRole = (roleId) => {
  selectedRoleId.value = roleId
}

const isPermSelected = (permId) => {
  if (!selectedRole.value) return false
  const list = editedPermissions[selectedRole.value.id] || []
  return list.includes(permId)
}

const isPermLocked = (permId) => {
  if (!isRoleManager(selectedRole.value)) return false
  const authManage = permissions.value.find((p) => p.tenQuyen === 'AUTH_MANAGE')
  return authManage && authManage.id === permId
}

const isRoleManager = (role) => {
  if (!role) return false
  return role.tenVaiTro === 'Quản lý' || role.id === 1
}

const togglePerm = (permId) => {
  if (!selectedRole.value) return
  if (isPermLocked(permId)) {
    showToast('Không thể gỡ bỏ quyền AUTH_MANAGE của vai trò Quản lý (BR08.14).', 'warning')
    return
  }

  const roleId = selectedRole.value.id
  const list = editedPermissions[roleId] || []
  const idx = list.indexOf(permId)

  if (idx > -1) {
    list.splice(idx, 1)
  } else {
    list.push(permId)
  }
  editedPermissions[roleId] = [...list]
}

const selectAllPermissions = () => {
  if (!selectedRole.value) return
  const roleId = selectedRole.value.id
  editedPermissions[roleId] = permissions.value.map((p) => p.id)
}

const deselectAllPermissions = () => {
  if (!selectedRole.value) return
  const roleId = selectedRole.value.id
  if (isRoleManager(selectedRole.value)) {
    const authManage = permissions.value.find((p) => p.tenQuyen === 'AUTH_MANAGE')
    editedPermissions[roleId] = authManage ? [authManage.id] : []
    showToast('Đã giữ lại quyền AUTH_MANAGE bắt buộc cho vai trò Quản lý.', 'info')
  } else {
    editedPermissions[roleId] = []
  }
}

const resetRolePermissions = () => {
  if (!selectedRole.value) return
  const roleId = selectedRole.value.id
  editedPermissions[roleId] = [...(originalPermissions[roleId] || [])]
  showToast('Đã khôi phục lại cấu hình phân quyền ban đầu.', 'info')
}

const countActiveInGroup = (group) => {
  let count = 0
  group.permissions.forEach((p) => {
    if (isPermSelected(p.id)) count++
  })
  return count
}

const toggleGroupPermissions = (group, select) => {
  if (!selectedRole.value) return
  const roleId = selectedRole.value.id
  const current = new Set(editedPermissions[roleId] || [])

  group.permissions.forEach((p) => {
    if (select) {
      current.add(p.id)
    } else {
      if (!isPermLocked(p.id)) {
        current.delete(p.id)
      }
    }
  })

  editedPermissions[roleId] = Array.from(current)
}

const openConfirmModal = () => {
  if (!selectedRole.value) return

  // Kiểm tra tính hợp lệ trước khi mở modal
  const roleId = selectedRole.value.id
  const perms = editedPermissions[roleId] || []

  if (isRoleManager(selectedRole.value)) {
    if (perms.length === 0) {
      showToast('Không thể để tập quyền rỗng cho vai trò Quản lý.', 'danger')
      return
    }
    const authManage = permissions.value.find((p) => p.tenQuyen === 'AUTH_MANAGE')
    if (authManage && !perms.includes(authManage.id)) {
      showToast('Không thể gỡ bỏ quyền quản trị AUTH_MANAGE khỏi vai trò Quản lý.', 'danger')
      return
    }
  }

  showConfirmModal.value = true
}

const saveRolePermissions = async () => {
  if (!selectedRole.value) return
  isSaving.value = true

  const roleId = selectedRole.value.id
  const payload = {
    maVaiTro: roleId,
    maQuyen: editedPermissions[roleId] || [],
  }

  try {
    const token = localStorage.getItem('access_token')
    const response = await axios.put('/api/v1/roles-permissions', payload, {
      headers: { Authorization: `Bearer ${token}` },
    })

    if (response.data && response.data.success) {
      showToast(response.data.message || 'Cập nhật phân quyền vai trò thành công!', 'success')
      showConfirmModal.value = false

      // Cập nhật lại original state
      originalPermissions[roleId] = [...payload.maQuyen]

      // Cập nhật lại danh sách role
      const targetRole = roles.value.find((r) => r.id === roleId)
      if (targetRole) {
        targetRole.maQuyen = [...payload.maQuyen]
      }
    }
  } catch (err) {
    if (err.response?.status === 409) {
      showToast(err.response?.data?.message || 'Xung đột phân quyền: Không thể tự hạ quyền quản trị.', 'danger')
    } else {
      handleApiError(err, 'Lỗi khi lưu phân quyền cho vai trò.')
    }
  } finally {
    isSaving.value = false
  }
}

// 5. User Role Assignment Actions (UC11)
const openAssignRoleModal = (acc) => {
  targetAccount.value = acc
  newSelectedRole.value = acc.vaiTro
  showAssignRoleModal.value = true
}

const closeAssignRoleModal = () => {
  showAssignRoleModal.value = false
  targetAccount.value = null
  newSelectedRole.value = ''
}

const submitAssignRole = async () => {
  if (!targetAccount.value || !newSelectedRole.value) return
  isUpdatingUserRole.value = true

  try {
    const token = localStorage.getItem('access_token')
    const accountId = targetAccount.value.id

    const response = await axios.put(
      `/api/v1/accounts/${accountId}`,
      { vaiTro: newSelectedRole.value },
      { headers: { Authorization: `Bearer ${token}` } }
    )

    if (response.data && response.data.success) {
      showToast(
        `Đã gán vai trò "${newSelectedRole.value}" cho tài khoản ${targetAccount.value.tenDangNhap} thành công. Các phiên truy cập cũ đã bị thu hồi.`,
        'success'
      )
      closeAssignRoleModal()
      await fetchAccounts(accountsPagination.currentPage)
    }
  } catch (err) {
    handleApiError(err, 'Không thể cập nhật vai trò người dùng.')
  } finally {
    isUpdatingUserRole.value = false
  }
}

// 6. User Permissions View
const openViewUserPermsModal = (acc) => {
  targetAccount.value = acc
  showUserPermsModal.value = true
}

const getUserPermissions = (roleName) => {
  if (!roleName) return []
  const role = roles.value.find((r) => r.tenVaiTro === roleName)
  if (!role) return []
  const permIds = role.maQuyen || []
  return permissions.value.filter((p) => permIds.includes(p.id))
}

const getPermsCountByRoleName = (roleName) => {
  const role = roles.value.find((r) => r.tenVaiTro === roleName)
  if (!role) return 0
  return (role.maQuyen || []).length
}

// 7. Matrix Helpers
const roleHasPermission = (roleId, permId) => {
  const list = editedPermissions[roleId] || []
  return list.includes(permId)
}

const getRoleCurrentPermsCount = (roleId) => {
  return (editedPermissions[roleId] || []).length
}

const getPermNameById = (permId) => {
  const p = permissions.value.find((x) => x.id === permId)
  return p ? p.tenQuyen : `#${permId}`
}

// 8. Visual / Badge Helpers
const getRoleIcon = (roleName) => {
  switch (roleName) {
    case 'Quản lý':
      return 'bi bi-shield-fill-check'
    case 'Lễ tân':
      return 'bi bi-person-workspace'
    case 'Buồng phòng':
      return 'bi bi-house-gear-fill'
    case 'Khách hàng':
      return 'bi bi-person-heart'
    default:
      return 'bi bi-person-fill'
  }
}

const getRoleBadgeClass = (roleName) => {
  switch (roleName) {
    case 'Quản lý':
      return 'bg-primary-subtle text-primary border border-primary-subtle'
    case 'Lễ tân':
      return 'bg-success-subtle text-teal border border-success-subtle'
    case 'Buồng phòng':
      return 'bg-warning-subtle text-dark border border-warning-subtle'
    case 'Khách hàng':
      return 'bg-secondary-subtle text-secondary border border-secondary-subtle'
    default:
      return 'bg-light text-dark'
  }
}

const getRoleColorClass = (roleName) => {
  switch (roleName) {
    case 'Quản lý':
      return 'bg-navy'
    case 'Lễ tân':
      return 'bg-teal'
    case 'Buồng phòng':
      return 'bg-warning text-dark'
    case 'Khách hàng':
      return 'bg-secondary'
    default:
      return 'bg-navy'
  }
}

// 9. Error Handler & Quick Switch User
const handleApiError = (err, defaultMsg) => {
  if (err.response?.status === 401) {
    localStorage.removeItem('access_token')
    localStorage.removeItem('user')
    showToast('Phiên làm việc đã hết hạn. Vui lòng đăng nhập lại.', 'danger')
    setTimeout(() => {
      window.location.href = '/dang-nhap'
    }, 1500)
  } else if (err.response?.status === 403) {
    showToast('Bạn không có quyền thực hiện chức năng này (Chỉ Quản lý mới có quyền).', 'danger')
  } else if (err.response?.status === 404) {
    showToast(err.response?.data?.message || 'Không tìm thấy dữ liệu yêu cầu.', 'danger')
  } else if (err.response?.status === 422) {
    const errors = err.response?.data?.errors
    let msg = err.response?.data?.message || 'Dữ liệu không hợp lệ.'
    if (errors) {
      const firstKey = Object.keys(errors)[0]
      if (firstKey && errors[firstKey][0]) {
        msg = errors[firstKey][0]
      }
    }
    showToast(msg, 'danger')
  } else {
    showToast(err.response?.data?.message || defaultMsg, 'danger')
  }
}

const quickSwitchUser = async (tenDangNhap, password, vaiTroMoi) => {
  isLoading.value = true
  try {
    const res = await axios.post('/api/v1/auth/login', {
      tenDangNhap,
      password,
    })

    if (res.data && res.data.success) {
      const token = res.data.data.token || res.data.data.access_token
      const userData = res.data.data.user || res.data.data

      localStorage.setItem('access_token', token)
      localStorage.setItem('user', JSON.stringify(userData))

      currentUser.value = userData
      showToast(`Đã chuyển sang tài khoản ${tenDangNhap} (${vaiTroMoi}).`, 'success')

      // Tải lại dữ liệu theo quyền tài khoản mới
      await refreshAllData()
    }
  } catch {
    // Nếu chưa seed tài khoản, fallback mock state
    currentUser.value = {
      tenDangNhap,
      vaiTro: vaiTroMoi,
      hoTen: `Kiểm thử ${vaiTroMoi}`,
    }
    localStorage.setItem('user', JSON.stringify(currentUser.value))
    showToast(`Đã chuyển nhanh quyền sang ${vaiTroMoi} (Chế độ giả lập).`, 'info')
  } finally {
    isLoading.value = false
  }
}

// 10. Lifecycle
onMounted(() => {
  // Lấy thông tin user hiện tại từ localStorage
  try {
    const userStr = localStorage.getItem('user')
    if (userStr) {
      currentUser.value = JSON.parse(userStr)
    }
  } catch {
    currentUser.value = {}
  }

  fetchRolesAndPermissions()
  fetchAccounts(1)
})
</script>

<style scoped>
/* Design Tokens */
.text-navy {
  color: #1E3A5F !important;
}

.bg-navy {
  background-color: #1E3A5F !important;
  color: #fff !important;
}

.btn-navy {
  background-color: #1E3A5F;
  border-color: #1E3A5F;
  color: #fff;
}

.btn-navy:hover {
  background-color: #152b47;
  border-color: #152b47;
  color: #fff;
}

.btn-outline-navy {
  color: #1E3A5F;
  border-color: #1E3A5F;
  background-color: transparent;
}

.btn-outline-navy:hover {
  background-color: #1E3A5F;
  color: #fff;
}

.text-teal {
  color: #0F766E !important;
}

.bg-teal {
  background-color: #0F766E !important;
  color: #fff !important;
}

.bg-teal-subtle {
  background-color: rgba(15, 118, 110, 0.12) !important;
}

.bg-teal-subtle-50 {
  background-color: rgba(15, 118, 110, 0.06) !important;
}

.border-teal {
  border-color: #0F766E !important;
}

.btn-teal {
  background-color: #0F766E;
  border-color: #0F766E;
  color: #fff;
}

.btn-teal:hover {
  background-color: #0d635c;
  border-color: #0d635c;
  color: #fff;
}

.btn-outline-teal {
  color: #0F766E;
  border-color: #0F766E;
}

.btn-outline-teal:hover {
  background-color: #0F766E;
  color: #fff;
}

/* Page Elements */
.role-permission-page {
  background-color: #F8FAFC;
  min-height: 100vh;
  font-family: 'Inter', sans-serif;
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

/* Nav Pills */
.custom-nav-pills .nav-link {
  color: #64748B;
  transition: all 0.2s ease;
}

.custom-nav-pills .nav-link:hover {
  color: #1E3A5F;
  background-color: #F1F5F9;
}

.custom-nav-pills .nav-link.active {
  background-color: #1E3A5F;
  color: #fff;
  box-shadow: 0 4px 6px -1px rgba(30, 58, 95, 0.2);
}

/* Checkbox item */
.perm-checkbox-item {
  transition: all 0.15s ease-in-out;
}

.perm-checkbox-item:hover {
  background-color: #F8FAFC;
  border-color: #CBD5E1;
}

.cursor-pointer {
  cursor: pointer;
}

.text-truncate-2 {
  display: -webkit-box;
  -webkit-line-clamp: 2;
  -webkit-box-orient: vertical;
  overflow: hidden;
}

.max-h-150 {
  max-height: 150px;
}

/* Matrix Table */
.matrix-table th,
.matrix-table td {
  padding: 0.75rem 1rem;
}

.user-table th,
.user-table td {
  padding: 0.85rem 1rem;
}

/* Spin animation */
.spin-icon {
  animation: spin 1s linear infinite;
}

@keyframes spin {
  100% {
    transform: rotate(360deg);
  }
}
</style>

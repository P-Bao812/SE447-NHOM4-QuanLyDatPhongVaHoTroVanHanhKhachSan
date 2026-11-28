<template>
  <div class="container py-5">
    <div class="text-center mb-5">
      <span class="badge bg-teal-subtle text-teal px-3 py-2 rounded-pill fw-semibold mb-2">
        <i class="bi bi-gift-fill me-1"></i> Đặc quyền thành viên
      </span>
      <h2 class="fw-bold text-navy mb-2">Ưu Đãi & Điểm Thưởng Khách Hàng</h2>
      <p class="text-muted mx-auto" style="max-width: 650px;">
        Khám phá các chương trình ưu đãi giảm giá độc quyền và tích lũy điểm thưởng khi đặt phòng tại RoomBook Hotel.
      </p>
    </div>

    <!-- 3 Promotional Highlights Cards -->
    <div class="row g-4 mb-5">
      <div class="col-md-4">
        <div class="card h-100 border-0 shadow-sm rounded-4 p-3 bg-white">
          <div class="card-body">
            <div class="rounded-3 bg-primary-subtle text-navy d-inline-flex p-3 mb-3">
              <i class="bi bi-calendar2-week fs-3"></i>
            </div>
            <h5 class="fw-bold text-navy">Ưu Đãi Cuối Tuần</h5>
            <p class="text-muted small">
              Giảm ngay 15% tổng giá trị tiền phòng khi đặt từ 2 đêm trở lên vào các ngày Thứ 6, Thứ 7 và Chủ Nhật.
            </p>
            <div class="badge bg-teal text-white">Giảm 15%</div>
          </div>
        </div>
      </div>

      <div class="col-md-4">
        <div class="card h-100 border-0 shadow-sm rounded-4 p-3 bg-white">
          <div class="card-body">
            <div class="rounded-3 bg-success-subtle text-teal d-inline-flex p-3 mb-3">
              <i class="bi bi-sun fs-3"></i>
            </div>
            <h5 class="fw-bold text-navy">Chào Hè Rực Rỡ</h5>
            <p class="text-muted small">
              Tặng voucher giảm trực tiếp 200.000 VNĐ cho các đơn đặt phòng nghỉ dưỡng mùa hè từ 3 đêm trở lên.
            </p>
            <div class="badge bg-primary text-white">-200.000 ₫</div>
          </div>
        </div>
      </div>

      <div class="col-md-4">
        <div class="card h-100 border-0 shadow-sm rounded-4 p-3 bg-white">
          <div class="card-body">
            <div class="rounded-3 bg-warning-subtle text-warning d-inline-flex p-3 mb-3">
              <i class="bi bi-gem fs-3"></i>
            </div>
            <h5 class="fw-bold text-navy">Tri Ân Khách Hàng Thân Thiết</h5>
            <p class="text-muted small">
              Đặc quyền giảm 10% trọn đời dành cho khách hàng thành viên có từ 2 lần lưu trú trở lên tại hệ thống.
            </p>
            <div class="badge bg-warning text-dark">VIP 10%</div>
          </div>
        </div>
      </div>
    </div>

    <!-- Booking CTA banner -->
    <div class="p-4 rounded-4 bg-navy text-white text-center shadow-sm">
      <h4 class="fw-bold mb-2">Sẵn sàng tận hưởng kỳ nghỉ mơ ước?</h4>
      <p class="text-white-50 small mb-3">
        Đặt phòng ngay hôm nay để nhận mức giá tốt nhất cùng các ưu đãi độc quyền.
      </p>
      <router-link to="/booking" class="btn btn-teal text-white rounded-3 px-4 fw-semibold">
        <i class="bi bi-calendar-check me-1"></i> Đặt phòng ngay
      </router-link>
    </div>
  </div>
</template>

<script setup>
</script>

<style scoped>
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
</style>

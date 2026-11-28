<?php

namespace Database\Seeders;

use App\Models\Quyen;
use Carbon\Carbon;
use Illuminate\Database\Seeder;

class QuyenSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $now = Carbon::now();

        $permissions = [
            ['id' => 1, 'tenQuyen' => 'AUTH_MANAGE', 'moTa' => 'Quản lý tài khoản và phân quyền người dùng', 'created_at' => $now, 'updated_at' => $now],
            ['id' => 2, 'tenQuyen' => 'ROOM_VIEW', 'moTa' => 'Tra cứu và xem thông tin chi tiết phòng', 'created_at' => $now, 'updated_at' => $now],
            ['id' => 3, 'tenQuyen' => 'ROOM_MANAGE', 'moTa' => 'Quản lý danh mục phòng và sơ đồ phòng', 'created_at' => $now, 'updated_at' => $now],
            ['id' => 4, 'tenQuyen' => 'BOOKING_CREATE', 'moTa' => 'Tạo yêu cầu đặt phòng khách sạn', 'created_at' => $now, 'updated_at' => $now],
            ['id' => 5, 'tenQuyen' => 'BOOKING_MANAGE', 'moTa' => 'Quản lý, điều phối và xử lý hủy đặt phòng', 'created_at' => $now, 'updated_at' => $now],
            ['id' => 6, 'tenQuyen' => 'FRONT_DESK_OPERATIONS', 'moTa' => 'Thực hiện thủ tục nhận và trả phòng', 'created_at' => $now, 'updated_at' => $now],
            ['id' => 7, 'tenQuyen' => 'HOUSEKEEPING_OPERATIONS', 'moTa' => 'Quản lý phân công và tiến độ buồng phòng', 'created_at' => $now, 'updated_at' => $now],
            ['id' => 8, 'tenQuyen' => 'CUSTOMER_PROFILE_MANAGE', 'moTa' => 'Quản lý hồ sơ và thông tin khách hàng', 'created_at' => $now, 'updated_at' => $now],
            ['id' => 9, 'tenQuyen' => 'EMPLOYEE_MANAGE', 'moTa' => 'Quản lý hồ sơ nhân viên và ca làm việc', 'created_at' => $now, 'updated_at' => $now],
            ['id' => 10, 'tenQuyen' => 'INVOICE_PAYMENT_MANAGE', 'moTa' => 'Quản lý hóa đơn và thanh toán giao dịch', 'created_at' => $now, 'updated_at' => $now],
            ['id' => 11, 'tenQuyen' => 'SERVICE_MANAGE', 'moTa' => 'Quản lý danh mục và yêu cầu dịch vụ phòng', 'created_at' => $now, 'updated_at' => $now],
            ['id' => 12, 'tenQuyen' => 'MINIBAR_ASSET_MANAGE', 'moTa' => 'Quản lý minibar và kiểm kê tài sản phòng', 'created_at' => $now, 'updated_at' => $now],
            ['id' => 13, 'tenQuyen' => 'PROMOTION_MANAGE', 'moTa' => 'Quản lý khuyến mãi, voucher và giảm giá', 'created_at' => $now, 'updated_at' => $now],
            ['id' => 14, 'tenQuyen' => 'REPORT_VIEW', 'moTa' => 'Xem báo cáo thống kê doanh thu và vận hành', 'created_at' => $now, 'updated_at' => $now],
            ['id' => 15, 'tenQuyen' => 'REVIEW_MANAGE', 'moTa' => 'Quản lý và phản hồi đánh giá của khách hàng', 'created_at' => $now, 'updated_at' => $now],
            ['id' => 16, 'tenQuyen' => 'CUSTOMER_REVIEW', 'moTa' => 'Khách hàng gửi đánh giá sau kỳ lưu trú', 'created_at' => $now, 'updated_at' => $now],
        ];

        foreach ($permissions as $perm) {
            Quyen::updateOrCreate(['id' => $perm['id']], $perm);
        }
    }
}

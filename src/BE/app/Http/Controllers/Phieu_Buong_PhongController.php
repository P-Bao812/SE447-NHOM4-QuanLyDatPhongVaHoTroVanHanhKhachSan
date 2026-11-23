<?php

namespace App\Http\Controllers;

use App\Http\Requests\Phieu_Buong_PhongRequest;
use App\Models\Chi_Tiet_Buong_Phong;
use App\Models\Phieu_Buong_Phong;
use App\Models\Phong;
use App\Traits\ApiResponseTrait;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class Phieu_Buong_PhongController extends Controller
{
    use ApiResponseTrait;

    /**
     * Lấy danh sách phiếu giao việc buồng phòng (UC10 / FR10 / FR18).
     *
     * @param Request $request
     * @return JsonResponse
     */
    public function index(Request $request): JsonResponse
    {
        $user = $request->user();
        if (!$user) {
            return $this->errorResponse('Chưa xác thực người dùng.', 401);
        }

        $vaiTro = $user->vaiTro;
        if (!in_array($vaiTro, ['Buồng phòng', 'Lễ tân', 'Quản lý'], true)) {
            return $this->errorResponse('Bạn không có quyền truy cập danh sách công việc buồng phòng.', 403);
        }

        $query = Phieu_Buong_Phong::with(['phong.loaiPhong', 'nhanVien', 'chiTietBuongPhong']);

        // Phân quyền dữ liệu: Nhân viên Buồng phòng chỉ xem các phiếu được giao cho mình
        if ($vaiTro === 'Buồng phòng') {
            $nhanVien = $user->relationLoaded('nhanVien') ? $user->nhanVien : $user->nhanVien()->first();
            if (!$nhanVien) {
                return $this->successResponse([], 'Hiện tại không có phòng nào cần vệ sinh.');
            }
            $query->where('maNhanVien', $nhanVien->id);
        }

        // Lễ tân và Quản lý có thể lọc theo nhân viên, phòng, tầng
        if (in_array($vaiTro, ['Lễ tân', 'Quản lý'], true)) {
            if ($request->filled('maNhanVien')) {
                $query->where('maNhanVien', (int) $request->input('maNhanVien'));
            }

            if ($request->filled('maPhong')) {
                $query->where('maPhong', (int) $request->input('maPhong'));
            }

            if ($request->filled('tang')) {
                $tang = (int) $request->input('tang');
                $query->whereHas('phong', function ($q) use ($tang) {
                    $q->where('tang', $tang);
                });
            }
        }

        // Lọc chung theo trạng thái phiếu
        if ($request->filled('trangThai')) {
            $query->where('trangThai', $request->input('trangThai'));
        }

        $tickets = $query->orderByDesc('id')->get();

        if ($tickets->isEmpty()) {
            return $this->successResponse([], 'Hiện tại không có phòng nào cần vệ sinh.');
        }

        $data = $tickets->map(function ($p) {
            return $this->formatTicketData($p);
        });

        return $this->successResponse($data, 'Lấy danh sách phiếu buồng phòng thành công.');
    }

    /**
     * Xem chi tiết một phiếu buồng phòng (UC10 / FR10).
     *
     * @param Request $request
     * @param int|string $id
     * @return JsonResponse
     */
    public function show(Request $request, $id): JsonResponse
    {
        $user = $request->user();
        if (!$user) {
            return $this->errorResponse('Chưa xác thực người dùng.', 401);
        }

        $vaiTro = $user->vaiTro;
        if (!in_array($vaiTro, ['Buồng phòng', 'Lễ tân', 'Quản lý'], true)) {
            return $this->errorResponse('Bạn không có quyền truy cập thông tin phiếu buồng phòng.', 403);
        }

        $phieu = Phieu_Buong_Phong::with(['phong.loaiPhong', 'nhanVien', 'chiTietBuongPhong'])->find($id);
        if (!$phieu) {
            return $this->errorResponse('Không tìm thấy phiếu buồng phòng.', 404);
        }

        // Nhân viên buồng phòng chỉ được xem phiếu của chính mình
        if ($vaiTro === 'Buồng phòng') {
            $nhanVien = $user->relationLoaded('nhanVien') ? $user->nhanVien : $user->nhanVien()->first();
            if (!$nhanVien || (int) $phieu->maNhanVien !== (int) $nhanVien->id) {
                return $this->errorResponse('Bạn không có quyền xem thông tin phiếu buồng phòng này.', 403);
            }
        }

        return $this->successResponse(
            $this->formatTicketData($phieu),
            'Lấy chi tiết phiếu buồng phòng thành công.'
        );
    }

    /**
     * Cập nhật tiến độ, báo cáo tình trạng hoặc hoàn thành công việc buồng phòng (UC10 / UC18 / FR18).
     *
     * @param Phieu_Buong_PhongRequest $request
     * @param int|string $id
     * @return JsonResponse
     */
    public function update(Phieu_Buong_PhongRequest $request, $id): JsonResponse
    {
        try {
            DB::beginTransaction();

            // Khóa bi quan (Pessimistic Locking) bản ghi phiếu và phòng liên quan
            $phieu = Phieu_Buong_Phong::where('id', $id)->lockForUpdate()->first();
            if (!$phieu) {
                DB::rollBack();
                return $this->errorResponse('Không tìm thấy phiếu buồng phòng.', 404);
            }

            $phong = Phong::where('id', $phieu->maPhong)->lockForUpdate()->first();
            if (!$phong) {
                DB::rollBack();
                return $this->errorResponse('Không tìm thấy thông tin phòng liên quan.', 404);
            }

            $inputTrangThai = $request->input('trangThai');
            $ticketStatus = $phieu->trangThai;
            $roomStatus = $phong->trangThai;

            // Ánh xạ trạng thái chuẩn giữa Phiếu buồng phòng và Trạng thái phòng (BR01.7, BR07.2)
            if (in_array($inputTrangThai, ['Đang làm', 'Đang dọn phòng', 'Đang dọn dẹp'], true)) {
                $ticketStatus = 'Đang làm';
                $roomStatus   = 'Đang dọn dẹp';
            } elseif (in_array($inputTrangThai, ['Hoàn thành', 'Đã hoàn thành'], true)) {
                $ticketStatus = 'Hoàn thành';
                $roomStatus   = 'Sẵn sàng';
            } elseif (in_array($inputTrangThai, ['Báo hỏng', 'Cần bảo trì', 'Bảo trì'], true)) {
                $ticketStatus = 'Báo hỏng';
                $roomStatus   = 'Bảo trì';
            }

            // 1. Cập nhật phiếu buồng phòng
            $phieu->trangThai = $ticketStatus;
            if ($request->has('ghiChu')) {
                $phieu->ghiChu = $request->input('ghiChu') ?? '';
            }
            $phieu->save();

            // 2. Đồng bộ trạng thái phòng tức thời cho sơ đồ phòng (BR01.7 / FR18)
            $phong->trangThai = $roomStatus;
            $phong->save();

            // 3. Cập nhật các hạng mục công việc chi tiết nếu client gửi kèm
            if ($request->has('chiTiet') && is_array($request->input('chiTiet'))) {
                foreach ($request->input('chiTiet') as $item) {
                    if (isset($item['id'])) {
                        $ct = Chi_Tiet_Buong_Phong::where('id', $item['id'])
                            ->where('maPhieu', $phieu->id)
                            ->first();

                        if ($ct) {
                            if (isset($item['trangThai'])) {
                                $ct->trangThai = $item['trangThai'];
                            }
                            if (isset($item['ghiChu'])) {
                                $ct->ghiChu = $item['ghiChu'] ?? '';
                            }
                            $ct->save();
                        }
                    }
                }
            }

            // 4. Lưu vết Audit Trail (BR08.10)
            $user = $request->user();
            $nhanVien = $user->relationLoaded('nhanVien') ? $user->nhanVien : $user->nhanVien()->first();
            $staffId = $nhanVien ? $nhanVien->id : $user->id;
            $staffName = $nhanVien ? $nhanVien->hoTen : $user->tenDangNhap;

            Log::info(sprintf(
                '[BR08.10 Audit] Nhân viên [%s - ID: %d] cập nhật phiếu buồng phòng [#%d] phòng [%s]: Trạng thái phiếu -> "%s", Trạng thái phòng -> "%s", Ghi chú: "%s"',
                $staffName,
                $staffId,
                $phieu->id,
                $phong->tenPhong,
                $ticketStatus,
                $roomStatus,
                $phieu->ghiChu
            ));

            DB::commit();

            // Tải lại các quan hệ để trả về dữ liệu mới nhất
            $phieu->load(['phong.loaiPhong', 'nhanVien', 'chiTietBuongPhong']);

            return $this->successResponse(
                $this->formatTicketData($phieu),
                'Cập nhật tiến độ buồng phòng thành công.'
            );
        } catch (\Exception $e) {
            DB::rollBack();

            Log::error('Lỗi khi cập nhật phiếu buồng phòng: ' . $e->getMessage(), [
                'ticket_id' => $id,
                'trace'     => $e->getTraceAsString(),
            ]);

            return $this->errorResponse('Lỗi hệ thống khi cập nhật tiến độ buồng phòng.', 500);
        }
    }

    /**
     * Chuẩn hóa cấu trúc dữ liệu phiếu buồng phòng cho phản hồi API JSON.
     *
     * @param Phieu_Buong_Phong $p
     * @return array<string, mixed>
     */
    private function formatTicketData(Phieu_Buong_Phong $p): array
    {
        return [
            'id'             => $p->id,
            'maPhong'        => $p->maPhong,
            'tenPhong'       => $p->phong ? $p->phong->tenPhong : null,
            'tang'           => $p->phong ? $p->phong->tang : null,
            'trangThaiPhong' => $p->phong ? $p->phong->trangThai : null,
            'maNhanVien'     => $p->maNhanVien,
            'tenNhanVien'    => $p->nhanVien ? $p->nhanVien->hoTen : null,
            'ngayTao'        => $p->ngayTao ? $p->ngayTao->format('Y-m-d H:i:s') : null,
            'trangThai'      => $p->trangThai,
            'ghiChu'         => $p->ghiChu,
            'chiTiet'        => $p->chiTietBuongPhong ? $p->chiTietBuongPhong->map(function ($ct) {
                return [
                    'id'              => $ct->id,
                    'noiDungCongViec' => $ct->noiDungCongViec,
                    'trangThai'       => $ct->trangThai,
                    'ghiChu'          => $ct->ghiChu,
                ];
            })->values() : [],
            'created_at'     => $p->created_at ? $p->created_at->format('Y-m-d H:i:s') : null,
            'updated_at'     => $p->updated_at ? $p->updated_at->format('Y-m-d H:i:s') : null,
        ];
    }
}

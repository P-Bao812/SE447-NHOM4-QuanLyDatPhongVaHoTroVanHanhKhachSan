<?php

namespace App\Http\Controllers;

use App\Events\ServiceRequestedEvent;
use App\Events\ServiceStatusUpdatedEvent;
use App\Http\Requests\UpdateYeu_Cau_Dich_VuStatusRequest;
use App\Http\Requests\Yeu_Cau_Dich_VuRequest;
use App\Models\Chi_Tiet_Hoa_Don;
use App\Models\Dich_Vu;
use App\Models\Hoa_Don;
use App\Models\Luu_Tru;
use App\Models\Yeu_Cau_Dich_Vu;
use App\Traits\ApiResponseTrait;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class Yeu_Cau_Dich_VuController extends Controller
{
    use ApiResponseTrait;

    /**
     * Danh sách trạng thái hợp lệ của đợt lưu trú đang hoạt động.
     *
     * @var list<string>
     */
    protected const ACTIVE_STAY_STATUSES = [
        'Đang ở',
        'Đang lưu trú',
        'Đang hoạt động',
        'Nhận phòng',
        'Checked-in',
    ];

    /**
     * Danh sách trạng thái ngưng hoạt động của dịch vụ.
     *
     * @var list<string>
     */
    protected const INACTIVE_SERVICE_STATUSES = [
        'Ngừng cung cấp',
        'Ngừng hoạt động',
        'Ngừng kinh doanh',
        'Tạm ngừng',
    ];

    /**
     * Bảng ánh xạ các luồng chuyển trạng thái hợp lệ theo đặc tả UC22.
     *
     * @var array<string, list<string>>
     */
    protected const VALID_TRANSITIONS = [
        'Chờ xử lý'    => ['Đã xác nhận', 'Từ chối', 'Đã hủy'],
        'Đã xác nhận'  => ['Đang xử lý', 'Từ chối', 'Đã hủy'],
        'Đang xử lý'   => ['Đã hoàn thành', 'Từ chối', 'Đã hủy'],
        'Đã hoàn thành'=> [],
        'Từ chối'      => [],
        'Đã hủy'       => [],
    ];

    /**
     * Lấy danh sách các đợt lưu trú đang hoạt động của khách hàng hoặc khách sạn (UC14).
     *
     * @param Request $request
     * @return JsonResponse
     */
    public function activeStays(Request $request): JsonResponse
    {
        $user = $request->user();
        if (!$user) {
            return $this->errorResponse('Chưa xác thực người dùng.', 401);
        }

        $vaiTro = $user->vaiTro;
        if (!in_array($vaiTro, ['Khách hàng', 'Lễ tân', 'Quản lý'], true)) {
            return $this->errorResponse('Bạn không có quyền truy cập danh sách lưu trú.', 403);
        }

        $query = Luu_Tru::with([
            'chiTietDatPhong.phong.loaiPhong',
            'chiTietDatPhong.datPhong.khachHang',
        ])->whereIn('trangThai', self::ACTIVE_STAY_STATUSES);

        if ($vaiTro === 'Khách hàng') {
            $khachHang = $user->khachHang;
            if (!$khachHang) {
                return $this->errorResponse('Tài khoản chưa có thông tin hồ sơ khách hàng.', 403);
            }

            $query->whereHas('chiTietDatPhong.datPhong', function ($q) use ($khachHang) {
                $q->where('maKhachHang', $khachHang->id);
            });
        }

        $stays = $query->orderBy('id', 'desc')->get()->map(function ($item) {
            $phong = $item->chiTietDatPhong?->phong;
            $loaiPhong = $phong?->loaiPhong;
            $datPhong = $item->chiTietDatPhong?->datPhong;
            $khachHang = $datPhong?->khachHang;

            return [
                'id'           => $item->id,
                'maChiTiet'    => $item->maChiTiet,
                'thoiGianNhan' => $item->thoiGianNhan,
                'thoiGianTra'  => $item->thoiGianTra,
                'trangThai'    => $item->trangThai,
                'phong'        => $phong ? [
                    'id'       => $phong->id,
                    'soPhong'  => $phong->soPhong ?? $phong->tenPhong ?? "Phòng {$phong->id}",
                    'tenPhong' => $phong->tenPhong ?? $phong->soPhong ?? "Phòng {$phong->id}",
                    'tang'     => $phong->tang ?? null,
                    'loaiPhong' => $loaiPhong ? [
                        'id'      => $loaiPhong->id,
                        'tenLoai' => $loaiPhong->tenLoai,
                    ] : null,
                ] : null,
                'datPhong'     => $datPhong ? [
                    'id'            => $datPhong->id,
                    'ngayDat'       => $datPhong->ngayDat,
                    'ngayNhanPhong' => $datPhong->ngayNhanPhong,
                    'ngayTraPhong'  => $datPhong->ngayTraPhong,
                    'trangThai'     => $datPhong->trangThai,
                ] : null,
                'khachHang'    => $khachHang ? [
                    'id'          => $khachHang->id,
                    'hoTen'       => $khachHang->hoTen,
                    'soDienThoai' => $khachHang->soDienThoai,
                ] : null,
            ];
        });

        return $this->successResponse($stays, 'Lấy danh sách đợt lưu trú đang hoạt động thành công.');
    }

    /**
     * Khởi tạo yêu cầu sử dụng dịch vụ phòng mới (UC14 / BR04.5, BR06.2, BR07.3).
     *
     * @param Yeu_Cau_Dich_VuRequest $request
     * @return JsonResponse
     */
    public function store(Yeu_Cau_Dich_VuRequest $request): JsonResponse
    {
        $user = $request->user();
        if (!$user) {
            return $this->errorResponse('Chưa xác thực người dùng.', 401);
        }

        $vaiTro = $user->vaiTro;
        if (!in_array($vaiTro, ['Khách hàng', 'Lễ tân', 'Quản lý'], true)) {
            return $this->errorResponse('Bạn không có quyền đăng ký sử dụng dịch vụ.', 403);
        }

        $maLuuTru = (int) $request->input('maLuuTru');
        $maDichVu = (int) $request->input('maDichVu');

        // 1. Kiểm tra tồn tại đợt lưu trú
        $luuTru = Luu_Tru::with(['chiTietDatPhong.datPhong'])->find($maLuuTru);
        if (!$luuTru) {
            return $this->errorResponse('Không tìm thấy thông tin đợt lưu trú.', 404);
        }

        // 2. Xác thực quyền sở hữu đối với Khách hàng
        if ($vaiTro === 'Khách hàng') {
            $khachHang = $user->khachHang;
            if (!$khachHang) {
                return $this->errorResponse('Tài khoản chưa có thông tin hồ sơ khách hàng.', 403);
            }

            $ownerKhachHangId = $luuTru->chiTietDatPhong?->datPhong?->maKhachHang;
            if ((int) $ownerKhachHangId !== (int) $khachHang->id) {
                return $this->errorResponse('Bạn không có quyền gửi yêu cầu dịch vụ cho đợt lưu trú này.', 403);
            }
        }

        // 3. Kiểm tra trạng thái hoạt động của đợt lưu trú
        if (!in_array($luuTru->trangThai, self::ACTIVE_STAY_STATUSES, true)) {
            return $this->errorResponse('Đợt lưu trú không còn hoạt động hoặc đã trả phòng.', 409);
        }

        // 4. Kiểm tra sự tồn tại và trạng thái của dịch vụ
        $dichVu = Dich_Vu::find($maDichVu);
        if (!$dichVu) {
            return $this->errorResponse('Không tìm thấy dịch vụ được chọn.', 404);
        }

        if (in_array($dichVu->trangThai, self::INACTIVE_SERVICE_STATUSES, true)) {
            return $this->errorResponse('Dịch vụ hiện đang tạm ngừng cung cấp, vui lòng chọn dịch vụ khác.', 409);
        }

        // 5. Khởi tạo bản ghi yêu cầu dịch vụ trong Database Transaction với Pessimistic Locking
        DB::beginTransaction();
        try {
            // Lock bản ghi đợt lưu trú và dịch vụ chống race conditions
            $lockedLuuTru = Luu_Tru::where('id', $luuTru->id)->lockForUpdate()->first();
            $lockedDichVu = Dich_Vu::where('id', $dichVu->id)->lockForUpdate()->first();

            if (!$lockedLuuTru || !in_array($lockedLuuTru->trangThai, self::ACTIVE_STAY_STATUSES, true)) {
                DB::rollBack();
                return $this->errorResponse('Đợt lưu trú không còn hoạt động hoặc đã trả phòng.', 409);
            }

            if (!$lockedDichVu || in_array($lockedDichVu->trangThai, self::INACTIVE_SERVICE_STATUSES, true)) {
                DB::rollBack();
                return $this->errorResponse('Dịch vụ hiện đang tạm ngừng cung cấp, vui lòng chọn dịch vụ khác.', 409);
            }

            $soLuong = (int) $request->input('soLuong');
            // BR04.5: Snapshot đơn giá dịch vụ lịch sử tại thời điểm gửi yêu cầu
            $donGiaApDung = (int) $lockedDichVu->donGia;
            $ngayYeuCau = Carbon::now();
            $trangThai = 'Chờ xử lý';

            // Schema cdio4.sql: ghiChu varchar(20) NOT NULL => chuẩn hóa thành chuỗi rỗng nếu không nhập
            $ghiChu = $request->filled('ghiChu') ? trim((string) $request->input('ghiChu')) : '';

            $yeuCau = Yeu_Cau_Dich_Vu::create([
                'maLuuTru'      => (int) $lockedLuuTru->id,
                'maDichVu'      => (int) $lockedDichVu->id,
                'soLuong'       => $soLuong,
                'donGiaApDung'  => $donGiaApDung,
                'ngayYeuCau'    => $ngayYeuCau,
                'trangThai'     => $trangThai,
                'ghiChu'        => $ghiChu,
            ]);

            DB::commit();

            // 6. Phát thông báo real-time tới Lễ tân theo BR06.2 sau khi commit thành công
            try {
                event(new ServiceRequestedEvent($yeuCau));
                Log::info(sprintf(
                    '[BR06.2 Service Request] Yêu cầu dịch vụ [#%d] đã tạo thành công cho đợt lưu trú [#%d], dịch vụ [#%d] (đơn giá: %d, số lượng: %d). Đã phát thông báo tới Lễ tân.',
                    $yeuCau->id,
                    $yeuCau->maLuuTru,
                    $yeuCau->maDichVu,
                    $yeuCau->donGiaApDung,
                    $yeuCau->soLuong
                ));
            } catch (\Throwable $eventException) {
                Log::error('Lỗi khi phát thông báo real-time yêu cầu dịch vụ tới Lễ tân: ' . $eventException->getMessage(), [
                    'exception' => $eventException,
                    'yeuCauId'  => $yeuCau->id,
                ]);
            }

            $yeuCau->load(['luuTru.chiTietDatPhong.phong', 'dichVu']);

            return $this->successResponse($yeuCau, 'Gửi yêu cầu dịch vụ thành công.', 201);
        } catch (\Throwable $e) {
            DB::rollBack();
            Log::error('Lỗi khi tạo yêu cầu dịch vụ phòng: ' . $e->getMessage(), ['exception' => $e]);

            return $this->errorResponse('Không thể tạo yêu cầu dịch vụ do lỗi hệ thống.', 500);
        }
    }

    /**
     * Xem danh sách các yêu cầu dịch vụ đã gửi (UC14 / UC22).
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
        if (!in_array($vaiTro, ['Khách hàng', 'Lễ tân', 'Quản lý'], true)) {
            return $this->errorResponse('Bạn không có quyền truy cập danh sách yêu cầu dịch vụ.', 403);
        }

        $query = Yeu_Cau_Dich_Vu::with([
            'luuTru.chiTietDatPhong.phong.loaiPhong',
            'luuTru.chiTietDatPhong.datPhong.khachHang',
            'luuTru.hoaDon',
            'dichVu',
        ]);

        if ($vaiTro === 'Khách hàng') {
            $khachHang = $user->khachHang;
            if (!$khachHang) {
                return $this->errorResponse('Tài khoản chưa có thông tin hồ sơ khách hàng.', 403);
            }

            $query->whereHas('luuTru.chiTietDatPhong.datPhong', function ($q) use ($khachHang) {
                $q->where('maKhachHang', $khachHang->id);
            });
        } else {
            // Lễ tân / Quản lý có thể lọc theo trạng thái, lưu trú, dịch vụ, ngày, từ khóa
            if ($request->filled('trangThai')) {
                $query->where('trangThai', $request->input('trangThai'));
            }
            if ($request->filled('maLuuTru')) {
                $query->where('maLuuTru', (int) $request->input('maLuuTru'));
            }
            if ($request->filled('maDichVu')) {
                $query->where('maDichVu', (int) $request->input('maDichVu'));
            }
            if ($request->filled('tuNgay')) {
                $query->whereDate('ngayYeuCau', '>=', $request->input('tuNgay'));
            }
            if ($request->filled('denNgay')) {
                $query->whereDate('ngayYeuCau', '<=', $request->input('denNgay'));
            }
            if ($request->filled('tuKhoa')) {
                $tuKhoa = trim((string) $request->input('tuKhoa'));
                $query->where(function ($q) use ($tuKhoa) {
                    $q->whereHas('dichVu', function ($d) use ($tuKhoa) {
                        $d->where('tenDichVu', 'like', "%{$tuKhoa}%");
                    })->orWhereHas('luuTru.chiTietDatPhong.phong', function ($p) use ($tuKhoa) {
                        $p->where('soPhong', 'like', "%{$tuKhoa}%")
                          ->orWhere('tenPhong', 'like', "%{$tuKhoa}%");
                    })->orWhereHas('luuTru.chiTietDatPhong.datPhong.khachHang', function ($k) use ($tuKhoa) {
                        $k->where('hoTen', 'like', "%{$tuKhoa}%")
                          ->orWhere('soDienThoai', 'like', "%{$tuKhoa}%");
                    });
                });
            }
        }

        $query->orderBy('id', 'desc');

        // Phân trang khi có query param page hoặc per_page
        if ($request->has('page') || $request->has('per_page')) {
            $perPage = max(1, min(100, (int) $request->input('per_page', 10)));
            $paginated = $query->paginate($perPage);

            return $this->successResponse($paginated, 'Lấy danh sách yêu cầu dịch vụ thành công.');
        }

        $data = $query->get();

        return $this->successResponse($data, 'Lấy danh sách yêu cầu dịch vụ thành công.');
    }

    /**
     * Xem chi tiết một yêu cầu dịch vụ (UC14 / UC22).
     *
     * @param Request $request
     * @param int|string $id
     * @return JsonResponse
     */
    public function show(Request $request, int|string $id): JsonResponse
    {
        $user = $request->user();
        if (!$user) {
            return $this->errorResponse('Chưa xác thực người dùng.', 401);
        }

        $vaiTro = $user->vaiTro;
        if (!in_array($vaiTro, ['Khách hàng', 'Lễ tân', 'Quản lý'], true)) {
            return $this->errorResponse('Bạn không có quyền truy cập chi tiết yêu cầu dịch vụ.', 403);
        }

        $yeuCau = Yeu_Cau_Dich_Vu::with([
            'luuTru.chiTietDatPhong.phong.loaiPhong',
            'luuTru.chiTietDatPhong.datPhong.khachHang',
            'luuTru.hoaDon',
            'dichVu',
        ])->find($id);

        if (!$yeuCau) {
            return $this->errorResponse('Không tìm thấy yêu cầu dịch vụ.', 404);
        }

        if ($vaiTro === 'Khách hàng') {
            $khachHang = $user->khachHang;
            if (!$khachHang) {
                return $this->errorResponse('Tài khoản chưa có thông tin hồ sơ khách hàng.', 403);
            }

            $ownerKhachHangId = $yeuCau->luuTru?->chiTietDatPhong?->datPhong?->maKhachHang;
            if ((int) $ownerKhachHangId !== (int) $khachHang->id) {
                return $this->errorResponse('Bạn không có quyền truy cập yêu cầu dịch vụ này.', 403);
            }
        }

        $yeuCau->thanhTien = (int) (($yeuCau->soLuong ?? 0) * ($yeuCau->donGiaApDung ?? 0));

        return $this->successResponse($yeuCau, 'Lấy thông tin chi tiết yêu cầu dịch vụ thành công.');
    }

    /**
     * Cập nhật trạng thái yêu cầu dịch vụ và cộng hóa đơn khi hoàn thành (UC22 / BR04.8, BR06.3).
     *
     * @param UpdateYeu_Cau_Dich_VuStatusRequest $request
     * @param int|string $id
     * @return JsonResponse
     */
    public function updateStatus(UpdateYeu_Cau_Dich_VuStatusRequest $request, int|string $id): JsonResponse
    {
        $newStatus = (string) $request->input('trangThai');

        DB::beginTransaction();
        try {
            // 1. Pessimistic Locking yêu cầu dịch vụ
            $yeuCau = Yeu_Cau_Dich_Vu::with(['dichVu'])->where('id', $id)->lockForUpdate()->first();
            if (!$yeuCau) {
                DB::rollBack();
                return $this->errorResponse('Không tìm thấy yêu cầu dịch vụ.', 404);
            }

            $currentStatus = $yeuCau->trangThai;

            // 2. Kiểm tra luồng chuyển trạng thái hợp lệ theo đặc tả UC22
            $allowedNext = self::VALID_TRANSITIONS[$currentStatus] ?? [];
            if (!in_array($newStatus, $allowedNext, true)) {
                DB::rollBack();
                return response()->json([
                    'success' => false,
                    'status'  => 409,
                    'message' => "Không thể chuyển trạng thái từ '{$currentStatus}' sang '{$newStatus}'.",
                    'data'    => [
                        'id'               => $yeuCau->id,
                        'trangThaiHienTai' => $currentStatus,
                    ],
                ], 409);
            }

            $daCongHoaDon = false;
            $thanhTien = (int) ($yeuCau->soLuong * $yeuCau->donGiaApDung);

            // 3. Nếu chuyển sang 'Đã hoàn thành', thực hiện kiểm tra và cộng dòng chi tiết hóa đơn (BR04.8)
            if ($newStatus === 'Đã hoàn thành') {
                $luuTru = Luu_Tru::where('id', $yeuCau->maLuuTru)->lockForUpdate()->first();
                if (!$luuTru) {
                    DB::rollBack();
                    return $this->errorResponse('Không tìm thấy thông tin đợt lưu trú liên quan.', 404);
                }

                // Kiểm tra đợt lưu trú còn hoạt động
                if (!in_array($luuTru->trangThai, self::ACTIVE_STAY_STATUSES, true)) {
                    DB::rollBack();
                    return response()->json([
                        'success' => false,
                        'status'  => 409,
                        'message' => 'Đợt lưu trú không còn hoạt động hoặc đã trả phòng, không thể hoàn thành yêu cầu dịch vụ.',
                    ], 409);
                }

                // Tìm và lock hóa đơn liên kết với đợt lưu trú
                $hoaDon = Hoa_Don::where('maLuuTru', $luuTru->id)->lockForUpdate()->first();
                if (!$hoaDon) {
                    DB::rollBack();
                    return response()->json([
                        'success' => false,
                        'status'  => 409,
                        'message' => 'Chưa có hóa đơn cho đợt lưu trú này. Vui lòng kiểm tra lại thủ tục nhận phòng hoặc lập hóa đơn.',
                    ], 409);
                }

                if ($hoaDon->trangThai === 'Đã thanh toán') {
                    DB::rollBack();
                    return response()->json([
                        'success' => false,
                        'status'  => 409,
                        'message' => 'Hóa đơn của đợt lưu trú đã thanh toán, không thể hoàn thành và cộng phí dịch vụ.',
                    ], 409);
                }

                // Kiểm tra không tồn tại dòng chi tiết trùng (Idempotency)
                $existingDetail = Chi_Tiet_Hoa_Don::where('maHoaDon', $hoaDon->id)
                    ->where('noiDung', 'like', "%(YC#{$yeuCau->id})%")
                    ->lockForUpdate()
                    ->first();

                if ($existingDetail) {
                    DB::rollBack();
                    return response()->json([
                        'success' => false,
                        'status'  => 409,
                        'message' => 'Yêu cầu dịch vụ này đã được cộng vào hóa đơn trước đó.',
                    ], 409);
                }

                $dichVu = $yeuCau->dichVu;
                $tenDichVu = $dichVu ? $dichVu->tenDichVu : "Dịch vụ #{$yeuCau->maDichVu}";
                $noiDung = mb_substr("Dịch vụ: {$tenDichVu} (YC#{$yeuCau->id})", 0, 100);
                $donGia = (int) $yeuCau->donGiaApDung;
                $soLuong = (int) $yeuCau->soLuong;
                $thanhTien = (int) ($soLuong * $donGia);

                // Tạo dòng chi tiết hóa đơn với đơn giá lịch sử snapshot
                Chi_Tiet_Hoa_Don::create([
                    'maHoaDon'  => $hoaDon->id,
                    'noiDung'   => $noiDung,
                    'soLuong'   => $soLuong,
                    'donGia'    => $donGia,
                    'thanhTien' => $thanhTien,
                ]);

                // Cộng dồn tổng tiền hóa đơn lưu trú
                $hoaDon->tongTien = (int) $hoaDon->tongTien + $thanhTien;
                $hoaDon->save();

                $daCongHoaDon = true;
            }

            // 4. Cập nhật trạng thái bản ghi yêu cầu dịch vụ
            $yeuCau->trangThai = $newStatus;
            $yeuCau->save();

            DB::commit();

            // 5. Phát thông báo real-time tới Khách hàng và Lễ tân theo BR06.3 sau commit thành công
            try {
                event(new ServiceStatusUpdatedEvent($yeuCau, $currentStatus));
                Log::info(sprintf(
                    '[BR06.3 Service Status Updated] Yêu cầu dịch vụ [#%d] đã chuyển từ "%s" sang "%s". Đã phát thông báo đồng bộ.',
                    $yeuCau->id,
                    $currentStatus,
                    $newStatus
                ));
            } catch (\Throwable $eventException) {
                Log::error('Lỗi khi phát thông báo real-time cập nhật trạng thái yêu cầu dịch vụ: ' . $eventException->getMessage(), [
                    'exception' => $eventException,
                    'yeuCauId'  => $yeuCau->id,
                ]);
            }

            $yeuCau->load([
                'luuTru.chiTietDatPhong.phong.loaiPhong',
                'luuTru.chiTietDatPhong.datPhong.khachHang',
                'luuTru.hoaDon',
                'dichVu',
            ]);

            return response()->json([
                'success' => true,
                'status'  => 200,
                'message' => 'Cập nhật trạng thái yêu cầu dịch vụ thành công.',
                'data'    => [
                    'id'           => $yeuCau->id,
                    'maLuuTru'     => $yeuCau->maLuuTru,
                    'maDichVu'     => $yeuCau->maDichVu,
                    'soLuong'      => $yeuCau->soLuong,
                    'donGiaApDung' => $yeuCau->donGiaApDung,
                    'thanhTien'    => $thanhTien,
                    'trangThai'    => $yeuCau->trangThai,
                    'daCongHoaDon' => $daCongHoaDon,
                    'ngayYeuCau'   => $yeuCau->ngayYeuCau,
                    'ghiChu'       => $yeuCau->ghiChu,
                    'dichVu'       => $yeuCau->dichVu,
                    'luuTru'       => $yeuCau->luuTru,
                ],
            ], 200);
        } catch (\Throwable $e) {
            DB::rollBack();
            Log::error('Lỗi khi cập nhật trạng thái yêu cầu dịch vụ: ' . $e->getMessage(), ['exception' => $e]);

            return $this->errorResponse('Không thể cập nhật trạng thái yêu cầu dịch vụ do lỗi hệ thống.', 500);
        }
    }
}

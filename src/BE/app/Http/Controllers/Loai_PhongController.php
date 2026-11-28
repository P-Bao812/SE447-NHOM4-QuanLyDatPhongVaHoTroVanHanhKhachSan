<?php

namespace App\Http\Controllers;


use App\Http\Requests\Loai_PhongRequest;
use App\Models\Chi_Tiet_Dat_Phong;
use App\Models\Loai_Phong;
use App\Models\Luu_Tru;
use App\Models\Phong;
use App\Models\Tien_Nghi;



use App\Traits\ApiResponseTrait;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class Loai_PhongController extends Controller
{
    use ApiResponseTrait;

    /**

     * Định dạng dữ liệu loại phòng chuẩn JSON API cho Frontend.
     *
     * @param Loai_Phong $loaiPhong
     * @return array<string, mixed>
     */
    protected function formatRoomType(Loai_Phong $loaiPhong): array
    {
        return [
            'id'           => $loaiPhong->id,
            'tenLoai'      => $loaiPhong->tenLoai,
            'moTa'         => $loaiPhong->moTa,
            'giaTieuChuan' => (int) $loaiPhong->giaTieuChuan,
            'sucChuaToiDa' => (int) $loaiPhong->sucChuaToiDa,
            'trangThai'    => $loaiPhong->trangThai,
            'soLuongPhong' => (int) ($loaiPhong->soLuongPhong ?? $loaiPhong->phong()->count()),
            'tienNghi'     => $loaiPhong->tienNghi ? $loaiPhong->tienNghi->map(function ($tn) {
                return [
                    'id'          => $tn->id,
                    'tenTienNghi' => $tn->tenTienNghi,
                    'moTa'        => $tn->moTa,
                ];
            })->values()->all() : [],
            'created_at'   => $loaiPhong->created_at?->toISOString() ?? (string) $loaiPhong->created_at,
            'updated_at'   => $loaiPhong->updated_at?->toISOString() ?? (string) $loaiPhong->updated_at,
        ];
    }

    /**
     * Tra cứu danh sách loại phòng kèm tiện nghi và số lượng phòng (UC13).
     * Hỗ trợ tìm kiếm theo từ khóa, lọc theo trạng thái kinh doanh, sức chứa, khoảng giá và phân trang.

     * Lấy danh sách loại phòng.

     *
     * @param Request $request
     * @return JsonResponse
     */
    public function index(Request $request): JsonResponse
    {

        $query = Loai_Phong::with('tienNghi')->withCount('phong as soLuongPhong');

        // 1. Lọc theo trạng thái kinh doanh (Kinh doanh, Ngừng kinh doanh)
        if ($request->filled('trangThai')) {
            $query->where('trangThai', $request->input('trangThai'));
        }

        // 2. Tìm kiếm theo từ khóa (tên loại hoặc mô tả)
        $keyword = trim($request->input('search') ?? $request->input('keyword') ?? '');
        if (!empty($keyword)) {
            $query->where(function ($q) use ($keyword) {
                $q->where('tenLoai', 'like', "%{$keyword}%")
                    ->orWhere('moTa', 'like', "%{$keyword}%");
            });
        }

        // 3. Lọc theo sức chứa tối thiểu
        if ($request->filled('sucChua') || $request->filled('sucChuaToiDa')) {
            $sucChua = (int) ($request->input('sucChua') ?? $request->input('sucChuaToiDa'));
            $query->where('sucChuaToiDa', '>=', $sucChua);
        }

        // 4. Lọc theo khoảng giá tiêu chuẩn
        if ($request->filled('giaMin')) {
            $query->where('giaTieuChuan', '>=', (int) $request->input('giaMin'));
        }
        if ($request->filled('giaMax')) {
            $query->where('giaTieuChuan', '<=', (int) $request->input('giaMax'));
        }

        $query->orderBy('id', 'asc');

        // 5. Phân trang nếu có chỉ định per_page
        if ($request->filled('per_page')) {
            $perPage = max(1, (int) $request->input('per_page', 10));
            $paginated = $query->paginate($perPage);

            $formatted = collect($paginated->items())->map(fn($item) => $this->formatRoomType($item))->all();

            $meta = [
                'pagination' => [
                    'total'        => $paginated->total(),
                    'per_page'     => $paginated->perPage(),
                    'current_page' => $paginated->currentPage(),
                    'last_page'    => $paginated->lastPage(),
                ],
            ];

            return $this->successResponse($formatted, 'Lấy danh sách loại phòng thành công.', 200, $meta);
        }

        $data = $query->get()->map(fn($item) => $this->formatRoomType($item))->all();

        return $this->successResponse($data, 'Lấy danh sách loại phòng thành công.');
    }

    /**
     * Xem thông tin chi tiết một loại phòng (UC13).
     *
     * @param int|string $id
     * @return JsonResponse
     */
    public function show(int|string $id): JsonResponse
    {
        $loaiPhong = Loai_Phong::with(['tienNghi', 'phong'])
            ->withCount('phong as soLuongPhong')
            ->find($id);

        if (!$loaiPhong) {
            return $this->errorResponse('Không tìm thấy loại phòng.', 404);
        }

        return $this->successResponse($this->formatRoomType($loaiPhong), 'Lấy thông tin chi tiết loại phòng thành công.');
    }

    /**
     * Tạo mới loại phòng kèm tiện nghi đi kèm (UC13).
     * Chỉ dành cho vai trò Quản lý (đã xác thực qua Loai_PhongRequest).
     *
     * @param Loai_PhongRequest $request
     * @return JsonResponse
     */
    public function store(Loai_PhongRequest $request): JsonResponse
    {
        DB::beginTransaction();
        try {
            $loaiPhong = Loai_Phong::create([
                'tenLoai'      => trim($request->input('tenLoai')),
                'moTa'         => trim($request->input('moTa')),
                'giaTieuChuan' => (int) $request->input('giaTieuChuan'),
                'sucChuaToiDa' => (int) $request->input('sucChuaToiDa'),
                'trangThai'    => $request->input('trangThai', 'Kinh doanh'),
            ]);

            // Đồng bộ danh sách tiện nghi nếu có gửi lên
            if ($request->has('maTienNghi') && is_array($request->input('maTienNghi'))) {
                $loaiPhong->tienNghi()->sync($request->input('maTienNghi'));
            }

            DB::commit();

            $loaiPhong->load('tienNghi')->loadCount('phong as soLuongPhong');

            return $this->successResponse($this->formatRoomType($loaiPhong), 'Tạo loại phòng mới thành công.', 201);
        } catch (\Throwable $e) {
            DB::rollBack();
            Log::error('Lỗi khi tạo loại phòng: ' . $e->getMessage(), ['exception' => $e]);

            return $this->errorResponse('Không thể tạo loại phòng do lỗi hệ thống.', 500);
        }
    }

    /**
     * Cập nhật thông tin loại phòng, giá, sức chứa, tiện nghi hoặc trạng thái kinh doanh (UC13).
     * Chỉ dành cho vai trò Quản lý (đã xác thực qua Loai_PhongRequest).
     * Áp dụng Pessimistic Locking và kiểm tra ràng buộc ngừng kinh doanh theo BR01.9.
     *
     * @param Loai_PhongRequest $request
     * @param int|string $id
     * @return JsonResponse
     */
    public function update(Loai_PhongRequest $request, int|string $id): JsonResponse
    {
        $loaiPhong = Loai_Phong::find($id);
        if (!$loaiPhong) {
            return $this->errorResponse('Không tìm thấy loại phòng.', 404);
        }

        // BR01.9: Kiểm tra điều kiện khi chuyển sang 'Ngừng kinh doanh'
        if ($request->has('trangThai') && $request->input('trangThai') === 'Ngừng kinh doanh' && $loaiPhong->trangThai !== 'Ngừng kinh doanh') {
            $roomIds = Phong::where('maLoaiPhong', $loaiPhong->id)->pluck('id')->all();

            if (!empty($roomIds)) {
                // 1. Kiểm tra phòng vật lý đang ở trạng thái 'Đang ở' hoặc 'Đã đặt'
                $hasActiveRoom = Phong::whereIn('id', $roomIds)
                    ->whereIn('trangThai', ['Đang ở', 'Đã đặt'])
                    ->exists();

                // 2. Kiểm tra đơn đặt phòng chưa hoàn tất gắn với các phòng này
                $hasActiveBooking = Chi_Tiet_Dat_Phong::whereIn('maPhong', $roomIds)
                    ->whereHas('datPhong', function ($q) {
                        $q->whereNotIn('trangThai', ['Đã hủy', 'Đã trả', 'Đã hoàn thành']);
                    })
                    ->exists();

                // 3. Kiểm tra lưu trú đang diễn ra ('Đang ở')
                $hasActiveStay = Luu_Tru::whereHas('chiTietDatPhong', function ($q) use ($roomIds) {
                    $q->whereIn('maPhong', $roomIds);
                })->where('trangThai', 'Đang ở')->exists();

                if ($hasActiveRoom || $hasActiveBooking || $hasActiveStay) {
                    return $this->errorResponse(
                        'Không thể ngừng kinh doanh loại phòng do vẫn còn phòng đang có khách lưu trú hoặc đơn đặt phòng chưa hoàn tất.',
                        409
                    );
                }
            }
        }

        DB::beginTransaction();
        try {
            $locked = Loai_Phong::lockForUpdate()->find($id);
            if (!$locked) {
                DB::rollBack();
                return $this->errorResponse('Không tìm thấy loại phòng.', 404);
            }

            $dataToUpdate = [];
            if ($request->has('tenLoai')) {
                $dataToUpdate['tenLoai'] = trim($request->input('tenLoai'));
            }
            if ($request->has('moTa')) {
                $dataToUpdate['moTa'] = trim($request->input('moTa'));
            }
            if ($request->has('giaTieuChuan')) {
                $dataToUpdate['giaTieuChuan'] = (int) $request->input('giaTieuChuan');
            }
            if ($request->has('sucChuaToiDa')) {
                $dataToUpdate['sucChuaToiDa'] = (int) $request->input('sucChuaToiDa');
            }
            if ($request->has('trangThai')) {
                $dataToUpdate['trangThai'] = $request->input('trangThai');
            }

            if (!empty($dataToUpdate)) {
                $locked->update($dataToUpdate);
            }

            // Cập nhật danh sách tiện nghi nếu có truyền lên
            if ($request->has('maTienNghi')) {
                $locked->tienNghi()->sync($request->input('maTienNghi') ?? []);
            }

            DB::commit();

            $locked->load('tienNghi')->loadCount('phong as soLuongPhong');

            return $this->successResponse($this->formatRoomType($locked), 'Cập nhật loại phòng thành công.');
        } catch (\Throwable $e) {
            DB::rollBack();
            Log::error('Lỗi khi cập nhật loại phòng: ' . $e->getMessage(), ['exception' => $e]);

            return $this->errorResponse('Không thể cập nhật loại phòng do lỗi hệ thống.', 500);
        }
    }

    /**
     * Lấy danh mục tiện nghi khách sạn để phục vụ giao diện chọn tiện nghi (UC13).
     *
     * @return JsonResponse
     */
    public function amenities(): JsonResponse
    {
        $amenities = Tien_Nghi::orderBy('id', 'asc')->get();

        return $this->successResponse($amenities, 'Lấy danh mục tiện nghi thành công.');
    }

    /**
     * Tra cứu danh sách loại phòng công khai phục vụ bộ lọc tìm kiếm (UC03).
     * Không yêu cầu Bearer Token, chỉ trả các trường an toàn của loại phòng đang kinh doanh.
     *
     * @param Request $request
     * @return JsonResponse
     */
    public function publicIndex(Request $request): JsonResponse
    {
        $query = Loai_Phong::with('tienNghi')
            ->whereNotIn('trangThai', ['Ngừng kinh doanh', 'Ngưng kinh doanh', 'Ngưng khai thác']);

        if ($request->filled('keyword')) {
            $kw = trim($request->input('keyword'));
            $query->where('tenLoai', 'like', "%{$kw}%");
        }

        if ($request->filled('sucChua')) {
            $query->where('sucChuaToiDa', '>=', (int) $request->input('sucChua'));
        }

        $roomTypes = $query->orderBy('giaTieuChuan', 'asc')->get();

        $data = $roomTypes->map(function (Loai_Phong $lt) {
            return [
                'id'           => $lt->id,
                'tenLoai'      => $lt->tenLoai,
                'moTa'         => $lt->moTa,
                'giaTieuChuan' => (int) $lt->giaTieuChuan,
                'sucChuaToiDa' => (int) $lt->sucChuaToiDa,
                'tienNghi'     => $lt->tienNghi ? $lt->tienNghi->map(fn($tn) => [
                    'id'          => $tn->id,
                    'tenTienNghi' => $tn->tenTienNghi,
                    'moTa'        => $tn->moTa,
                ])->values()->all() : [],
            ];
        })->values();

        return $this->successResponse($data, 'Lấy danh sách loại phòng thành công.', 200);
    }
}

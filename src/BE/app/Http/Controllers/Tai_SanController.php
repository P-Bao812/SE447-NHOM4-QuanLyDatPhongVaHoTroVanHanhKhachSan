<?php

namespace App\Http\Controllers;

use App\Http\Requests\Tai_SanRequest;
use App\Models\Tai_San;
use App\Traits\ApiResponseTrait;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Throwable;

class Tai_SanController extends Controller
{
    use ApiResponseTrait;

    /**
     * Lấy danh sách tài sản phòng có lọc theo phòng và tình trạng (UC24).
     *
     * @param Request $request
     * @return JsonResponse
     */
    public function index(Request $request): JsonResponse
    {
        $query = Tai_San::with('phong');

        if ($request->filled('maPhong')) {
            $query->where('maPhong', (int)$request->input('maPhong'));
        }

        if ($request->filled('tinhTrang')) {
            $query->where('tinhTrang', $request->input('tinhTrang'));
        }

        if ($request->filled('search')) {
            $keyword = trim($request->input('search'));
            $query->where('tenTaiSan', 'like', "%{$keyword}%");
        }

        if ($request->boolean('all', false)) {
            $items = $query->orderBy('id', 'asc')->get();
            return $this->successResponse($items, 'Lấy toàn bộ danh sách tài sản thành công.', 200);
        }

        $perPage = (int)$request->input('per_page', 15);
        $paginator = $query->orderBy('id', 'asc')->paginate($perPage);

        return $this->successResponse($paginator->items(), 'Lấy danh sách tài sản thành công.', 200, [
            'current_page' => $paginator->currentPage(),
            'per_page'     => $paginator->perPage(),
            'total'        => $paginator->total(),
            'last_page'    => $paginator->lastPage(),
        ]);
    }

    /**
     * Xem chi tiết một tài sản.
     *
     * @param int $id
     * @return JsonResponse
     */
    public function show(int $id): JsonResponse
    {
        $item = Tai_San::with(['phong', 'ghiNhanTaiSans'])->find($id);
        if (!$item) {
            return $this->errorResponse('Không tìm thấy tài sản.', 404);
        }

        return $this->successResponse($item, 'Lấy thông tin tài sản thành công.', 200);
    }

    /**
     * Tạo mới tài sản (Dành cho Quản lý).
     *
     * @param Tai_SanRequest $request
     * @return JsonResponse
     */
    public function store(Tai_SanRequest $request): JsonResponse
    {
        try {
            $item = Tai_San::create([
                'maPhong'   => (int)$request->input('maPhong'),
                'tenTaiSan' => $request->input('tenTaiSan'),
                'tinhTrang' => $request->input('tinhTrang', 'Tốt'),
                'giaTri'    => (int)$request->input('giaTri', 0),
            ]);

            return $this->successResponse($item, 'Tạo tài sản mới thành công.', 201);
        } catch (Throwable $e) {
            Log::error('Lỗi khi tạo tài sản: ' . $e->getMessage());
            return $this->errorResponse('Đã có lỗi hệ thống xảy ra khi tạo tài sản.', 500);
        }
    }

    /**
     * Cập nhật thông tin tài sản (Dành cho Quản lý).
     *
     * @param Tai_SanRequest $request
     * @param int $id
     * @return JsonResponse
     */
    public function update(Tai_SanRequest $request, int $id): JsonResponse
    {
        $item = Tai_San::find($id);
        if (!$item) {
            return $this->errorResponse('Không tìm thấy tài sản.', 404);
        }

        try {
            $item->update([
                'maPhong'   => (int)$request->input('maPhong', $item->maPhong),
                'tenTaiSan' => $request->input('tenTaiSan', $item->tenTaiSan),
                'tinhTrang' => $request->input('tinhTrang', $item->tinhTrang),
                'giaTri'    => (int)$request->input('giaTri', $item->giaTri),
            ]);

            return $this->successResponse($item, 'Cập nhật tài sản thành công.', 200);
        } catch (Throwable $e) {
            Log::error('Lỗi khi cập nhật tài sản: ' . $e->getMessage());
            return $this->errorResponse('Đã có lỗi hệ thống xảy ra khi cập nhật tài sản.', 500);
        }
    }
}

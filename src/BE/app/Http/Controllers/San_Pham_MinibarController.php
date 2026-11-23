<?php

namespace App\Http\Controllers;

use App\Http\Requests\San_Pham_MinibarRequest;
use App\Models\San_Pham_Minibar;
use App\Traits\ApiResponseTrait;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Throwable;

class San_Pham_MinibarController extends Controller
{
    use ApiResponseTrait;

    /**
     * Lấy danh sách sản phẩm minibar (UC24).
     *
     * @param Request $request
     * @return JsonResponse
     */
    public function index(Request $request): JsonResponse
    {
        $query = San_Pham_Minibar::query();

        // Lọc theo trạng thái kinh doanh
        if ($request->filled('trangThai')) {
            $query->where('trangThai', $request->input('trangThai'));
        }

        // Tìm kiếm theo tên sản phẩm
        if ($request->filled('search')) {
            $keyword = trim($request->input('search'));
            $query->where('tenSanPham', 'like', "%{$keyword}%");
        }

        // Lấy tất cả hoặc phân trang
        if ($request->boolean('all', false)) {
            $items = $query->orderBy('id', 'asc')->get();
            return $this->successResponse($items, 'Lấy toàn bộ danh mục sản phẩm minibar thành công.', 200);
        }

        $perPage = (int)$request->input('per_page', 15);
        $paginator = $query->orderBy('id', 'asc')->paginate($perPage);

        return $this->successResponse($paginator->items(), 'Lấy danh mục sản phẩm minibar thành công.', 200, [
            'current_page' => $paginator->currentPage(),
            'per_page'     => $paginator->perPage(),
            'total'        => $paginator->total(),
            'last_page'    => $paginator->lastPage(),
        ]);
    }

    /**
     * Xem chi tiết sản phẩm minibar.
     *
     * @param int $id
     * @return JsonResponse
     */
    public function show(int $id): JsonResponse
    {
        $item = San_Pham_Minibar::find($id);
        if (!$item) {
            return $this->errorResponse('Không tìm thấy sản phẩm minibar.', 404);
        }

        return $this->successResponse($item, 'Lấy thông tin sản phẩm minibar thành công.', 200);
    }

    /**
     * Tạo mới sản phẩm minibar (Dành cho Quản lý).
     *
     * @param San_Pham_MinibarRequest $request
     * @return JsonResponse
     */
    public function store(San_Pham_MinibarRequest $request): JsonResponse
    {
        try {
            $item = San_Pham_Minibar::create([
                'tenSanPham' => $request->input('tenSanPham'),
                'donGia'     => (int)$request->input('donGia'),
                'donViTinh'  => $request->input('donViTinh'),
                'trangThai'  => $request->input('trangThai', 'Kinh doanh'),
            ]);

            return $this->successResponse($item, 'Tạo sản phẩm minibar mới thành công.', 201);
        } catch (Throwable $e) {
            Log::error('Lỗi khi tạo sản phẩm minibar: ' . $e->getMessage());
            return $this->errorResponse('Đã có lỗi hệ thống xảy ra khi tạo sản phẩm minibar.', 500);
        }
    }

    /**
     * Cập nhật thông tin sản phẩm minibar (Dành cho Quản lý).
     *
     * @param San_Pham_MinibarRequest $request
     * @param int $id
     * @return JsonResponse
     */
    public function update(San_Pham_MinibarRequest $request, int $id): JsonResponse
    {
        $item = San_Pham_Minibar::find($id);
        if (!$item) {
            return $this->errorResponse('Không tìm thấy sản phẩm minibar.', 404);
        }

        try {
            $item->update([
                'tenSanPham' => $request->input('tenSanPham'),
                'donGia'     => (int)$request->input('donGia'),
                'donViTinh'  => $request->input('donViTinh'),
                'trangThai'  => $request->input('trangThai', $item->trangThai),
            ]);

            return $this->successResponse($item, 'Cập nhật sản phẩm minibar thành công.', 200);
        } catch (Throwable $e) {
            Log::error('Lỗi khi cập nhật sản phẩm minibar: ' . $e->getMessage());
            return $this->errorResponse('Đã có lỗi hệ thống xảy ra khi cập nhật sản phẩm minibar.', 500);
        }
    }
}

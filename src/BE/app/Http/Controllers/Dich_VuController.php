<?php

namespace App\Http\Controllers;

use App\Models\Dich_Vu;
use App\Traits\ApiResponseTrait;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class Dich_VuController extends Controller
{
    use ApiResponseTrait;

    /**
     * Lấy danh mục dịch vụ bổ sung của khách sạn (UC14 / UC17).
     *
     * @param Request $request
     * @return JsonResponse
     */
    public function index(Request $request): JsonResponse
    {
        $query = Dich_Vu::query();

        // Lọc theo trạng thái nếu có yêu cầu (ví dụ: 'Đang hoạt động', 'Ngừng cung cấp')
        if ($request->filled('trangThai')) {
            $query->where('trangThai', $request->input('trangThai'));
        }

        if ($request->filled('search')) {
            $keyword = trim((string) $request->input('search'));
            $query->where('tenDichVu', 'like', "%{$keyword}%");
        }

        $services = $query->orderBy('id', 'asc')->get();

        return $this->successResponse($services, 'Lấy danh mục dịch vụ thành công.');
    }

    /**
     * Xem thông tin chi tiết một dịch vụ (UC14 / UC17).
     *
     * @param int|string $id
     * @return JsonResponse
     */
    public function show(int|string $id): JsonResponse
    {
        $dichVu = Dich_Vu::find($id);

        if (!$dichVu) {
            return $this->errorResponse('Không tìm thấy dịch vụ.', 404);
        }

        return $this->successResponse($dichVu, 'Lấy thông tin chi tiết dịch vụ thành công.');
    }
}

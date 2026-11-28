<?php

namespace App\Events;

use App\Models\Yeu_Cau_Dich_Vu;
use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class ServiceStatusUpdatedEvent implements ShouldBroadcast
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    /**
     * Bản ghi yêu cầu dịch vụ phòng vừa được cập nhật trạng thái.
     *
     * @var Yeu_Cau_Dich_Vu
     */
    public Yeu_Cau_Dich_Vu $yeuCauDichVu;

    /**
     * Trạng thái trước khi cập nhật.
     *
     * @var string
     */
    public string $trangThaiCu;

    /**
     * Khởi tạo sự kiện.
     *
     * @param Yeu_Cau_Dich_Vu $yeuCauDichVu
     * @param string $trangThaiCu
     */
    public function __construct(Yeu_Cau_Dich_Vu $yeuCauDichVu, string $trangThaiCu = '')
    {
        $this->yeuCauDichVu = $yeuCauDichVu;
        $this->trangThaiCu = $trangThaiCu;
    }

    /**
     * Các kênh broadcast đồng bộ thông báo trạng thái tới Lễ tân và Khách hàng (BR06.3).
     *
     * @return array<int, \Illuminate\Broadcasting\Channel>
     */
    public function broadcastOn(): array
    {
        return [
            new Channel('receptionist-notifications'),
            new Channel('customer-notifications'),
        ];
    }

    /**
     * Tên sự kiện broadcast.
     *
     * @return string
     */
    public function broadcastAs(): string
    {
        return 'service.status_updated';
    }

    /**
     * Dữ liệu đính kèm khi broadcast.
     *
     * @return array<string, mixed>
     */
    public function broadcastWith(): array
    {
        return [
            'id'           => $this->yeuCauDichVu->id,
            'maLuuTru'     => $this->yeuCauDichVu->maLuuTru,
            'maDichVu'     => $this->yeuCauDichVu->maDichVu,
            'trangThaiCu'  => $this->trangThaiCu,
            'trangThaiMoi' => $this->yeuCauDichVu->trangThai,
            'thoiGian'     => now()->toIso8601String(),
        ];
    }
}

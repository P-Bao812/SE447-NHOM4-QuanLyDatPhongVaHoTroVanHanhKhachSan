<?php

namespace App\Events;

use App\Models\Yeu_Cau_Dich_Vu;
use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class ServiceRequestedEvent implements ShouldBroadcast
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    /**
     * Bản ghi yêu cầu dịch vụ phòng vừa được tạo.
     *
     * @var Yeu_Cau_Dich_Vu
     */
    public Yeu_Cau_Dich_Vu $yeuCauDichVu;

    /**
     * Khởi tạo sự kiện.
     *
     * @param Yeu_Cau_Dich_Vu $yeuCauDichVu
     */
    public function __construct(Yeu_Cau_Dich_Vu $yeuCauDichVu)
    {
        $this->yeuCauDichVu = $yeuCauDichVu;
    }

    /**
     * Tên kênh broadcast thông báo cho bộ phận Lễ tân (BR06.2).
     *
     * @return array<int, \Illuminate\Broadcasting\Channel>
     */
    public function broadcastOn(): array
    {
        return [
            new Channel('receptionist-notifications'),
        ];
    }

    /**
     * Tên sự kiện broadcast.
     *
     * @return string
     */
    public function broadcastAs(): string
    {
        return 'service.requested';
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
            'soLuong'      => $this->yeuCauDichVu->soLuong,
            'donGiaApDung' => $this->yeuCauDichVu->donGiaApDung,
            'ngayYeuCau'   => $this->yeuCauDichVu->ngayYeuCau?->toIso8601String(),
            'trangThai'    => $this->yeuCauDichVu->trangThai,
            'ghiChu'       => $this->yeuCauDichVu->ghiChu,
        ];
    }
}

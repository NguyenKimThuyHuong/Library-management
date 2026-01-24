<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Phat extends Model
{
    use HasFactory;

    protected $table = 'phat';

    protected $primaryKey = 'idPhat';

    protected $fillable = [
        'idPhieuTra',
        'idPhieuMuonChiTiet',
        'idNguoiDung',
        'soNgayTre',
        'soTienPhat',
        'trangThaiThanhToan',
        'ghiChu',
    ];

    public $timestamps = true;

    public function phieuTra()
    {
        return $this->belongsTo(PhieuTra::class, 'idPhieuTra', 'idPhieuTra');
    }

    public function phieuMuonChiTiet()
    {
        return $this->belongsTo(PhieuMuonChiTiet::class, 'idPhieuMuonChiTiet', 'idPhieuMuonChiTiet');
    }

    public function nguoiDung()
    {
        return $this->belongsTo(NguoiDung::class, 'idNguoiDung', 'idNguoiDung');
    }

    /**
     * Calculate fine amount based on overdue days
     * Business logic moved from BorrowController
     *
     * @param \Carbon\Carbon $dueDate
     * @param \Carbon\Carbon $returnDate
     * @return array{soNgayTre: int, soTienPhat: int}
     */
    public static function calculateFine(\Carbon\Carbon $dueDate, \Carbon\Carbon $returnDate): array
    {
        $daysLate = 0;
        
        if ($returnDate->gt($dueDate)) {
            $daysLate = (int) ceil($dueDate->diffInHours($returnDate) / 24);
        }

        return [
            'soNgayTre' => $daysLate,
            'soTienPhat' => $daysLate * config('library.fine_per_day', 5000)
        ];
    }
}

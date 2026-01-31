<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;

class PhieuMuonChiTiet extends Model
{
    protected $table = 'phieu_muon_chi_tiet';
    protected $primaryKey = 'idPhieuMuonChiTiet';
    protected $fillable = [
        'idPhieuMuon',
        'idSach',
        'borrow_date',
        'due_date',
        'trangThaiCT',
        'return_date',
        'ghiChu',
    ];

    /**
     * Casts for date attributes
     */
    protected $casts = [
        'borrow_date' => 'date',
        'due_date' => 'date',
        'return_date' => 'date',
    ];

    /*
    |--------------------------------------------------------------------------
    | Computed Accessors for View Layer
    |--------------------------------------------------------------------------
    */

    /**
     * Check if the book was returned late
     */
    public function getIsReturnedLateAttribute(): bool
    {
        if ($this->trangThaiCT !== 'approved' || $this->ghiChu !== 'return') {
            return false;
        }

        if (!$this->return_date || !$this->due_date) {
            return false;
        }

        return Carbon::parse($this->return_date)->gt(Carbon::parse($this->due_date));
    }

    /**
     * Check if the book is currently overdue (not yet returned)
     */
    public function getIsOverdueAttribute(): bool
    {
        if ($this->trangThaiCT !== 'approved' || $this->ghiChu !== 'borrow') {
            return false;
        }

        return Carbon::today()->gt(Carbon::parse($this->due_date));
    }

    /**
     * Get number of days late (for returned items)
     */
    public function getSoNgayTreAttribute(): int
    {
        if (!$this->is_returned_late) {
            return 0;
        }

        $dueDate = Carbon::parse($this->due_date);
        $returnDate = Carbon::parse($this->return_date);

        return (int) ceil($dueDate->diffInHours($returnDate) / 24);
    }

    /**
     * Get number of days remaining until due date (for borrowed items)
     */
    public function getDaysRemainingAttribute(): int
    {
        $dueDate = Carbon::parse($this->due_date);
        return (int) Carbon::today()->diffInDays($dueDate, false);
    }

    /**
     * Get total fine amount for this borrow detail
     */
    public function getTongTienPhatAttribute(): int
    {
        return (int) $this->phats->sum('soTienPhat');
    }

    /**
     * Get formatted borrow date
     */
    public function getFormattedBorrowDateAttribute(): string
    {
        return $this->borrow_date 
            ? Carbon::parse($this->borrow_date)->format('d/m/Y') 
            : '';
    }

    /**
     * Get formatted due date
     */
    public function getFormattedDueDateAttribute(): string
    {
        return $this->due_date 
            ? Carbon::parse($this->due_date)->format('d/m/Y') 
            : '';
    }

    /**
     * Get formatted return date
     */
    public function getFormattedReturnDateAttribute(): string
    {
        return $this->return_date 
            ? Carbon::parse($this->return_date)->format('d/m/Y') 
            : '';
    }

    /**
     * Get status key for badge component
     * Returns: 'da-tra', 'dang-muon', 'cho-duyet', 'tra-tre', 'qua-han'
     */
    public function getStatusKeyAttribute(): string
    {
        if ($this->trangThaiCT === 'approved' && $this->ghiChu === 'return') {
            return $this->is_returned_late ? 'tra-tre' : 'da-tra';
        }

        if ($this->trangThaiCT === 'approved' && $this->ghiChu === 'borrow') {
            return $this->is_overdue ? 'qua-han' : 'dang-muon';
        }

        if ($this->trangThaiCT === 'pending') {
            return 'cho-duyet';
        }

        return '';
    }


    public function phieuMuon()
    {
        return $this->belongsTo(PhieuMuon::class, 'idPhieuMuon', 'idPhieuMuon');
    }

    public function sach()
    {
        return $this->belongsTo(Sach::class, 'idSach', 'idSach');
    }

    public function getTrangThaiAttribute()
    {
        return $this->trangThaiCT; // hoặc tên cột trạng thái thực tế
    }

    public function getTenSachAttribute()
    {
        return $this->sach ? $this->sach->tenSach : null;
    }

    public function getNguoiMuonAttribute()
    {
        return $this->phieuMuon ? $this->phieuMuon->nguoiDung->hoTen : null;
    }

    /**
     * Xác định loại yêu cầu dựa trên ghiChu field
     * Valid values: 'borrow' hoặc 'return'
     */
    public function getLoaiYeuCauAttribute()
    {
        return $this->ghiChu === 'return' ? 'return' : 'borrow';
    }

    public function scopeBorrowedReaders($query)
    {
        return $query->where('ghiChu', 'borrow')
            ->whereHas('phieuMuon.nguoiDung', function ($q) {
                $q->where('vaiTro', 'reader');
            });
    }

    public function phats()
    {
        return $this->hasMany(Phat::class, 'idPhieuMuonChiTiet', 'idPhieuMuonChiTiet');
    }
}

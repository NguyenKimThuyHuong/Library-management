{{--
    Book Card Component - SEMANTIC VERSION
    
    Uses BEM naming convention with semantic CSS classes.
    See public/css/components.css for styles.
    
    Usage:
    <x-book-card :chiTiet="$chiTiet" />
    <x-book-card :chiTiet="$chiTiet" :showFine="true" />
    <x-book-card :chiTiet="$chiTiet" :showReturnButton="true" />
--}}

@props([
    'chiTiet',
    'showFine' => false,
    'showReturnButton' => false,
    'showDaysRemaining' => false,
])

<article class="book-card">
    <div class="book-card__image-wrapper">
        <img class="book-card__image" 
            src="{{ $chiTiet->sach && $chiTiet->sach->anhBia ? asset($chiTiet->sach->anhBia) : asset('images/default-book.jpg') }}" 
            alt="{{ $chiTiet->sach->tenSach ?? 'Sách' }}">
    </div>
    <div class="book-card__content">
        <h3 class="book-card__title">{{ $chiTiet->sach->tenSach ?? 'Sách' }}</h3>
        <p class="book-card__author">Tác giả: {{ $chiTiet->sach->tacGia ?? '' }}</p>
        
        <div class="date-info">
            <div class="date-info__item">
                <span class="date-info__label">Ngày mượn:</span>
                <span class="date-info__value">{{ $chiTiet->formatted_borrow_date }}</span>
            </div>
            <div class="date-info__item">
                <span class="date-info__label">Hạn trả:</span>
                <span class="date-info__value">{{ $chiTiet->formatted_due_date }}</span>
            </div>
            @if($chiTiet->return_date)
            <div class="date-info__item">
                <span class="date-info__label">Ngày trả:</span>
                <span class="date-info__value">{{ $chiTiet->formatted_return_date }}</span>
            </div>
            @endif
        </div>
        
        {{-- Status Badge using computed accessor --}}
        <x-status-badge 
            :status="$chiTiet->status_key" 
            :fine="$chiTiet->tong_tien_phat"
            :days="abs($chiTiet->days_remaining)"
        />
        
        @if($showDaysRemaining && $chiTiet->ghiChu === 'borrow' && $chiTiet->trangThaiCT === 'approved')
            @if($chiTiet->days_remaining >= 0)
            <span class="days-badge days-badge--remaining">Còn {{ $chiTiet->days_remaining }} ngày</span>
            @else
            <span class="days-badge days-badge--overdue">Quá hạn {{ abs($chiTiet->days_remaining) }} ngày</span>
            @endif
        @endif
        
        @if($showFine && $chiTiet->tong_tien_phat > 0)
        <span class="fine-amount">
            Phạt: {{ number_format($chiTiet->tong_tien_phat, 0, ',', '.') }}đ
        </span>
        @endif
        
        @if($showReturnButton && $chiTiet->ghiChu === 'borrow' && $chiTiet->trangThaiCT === 'approved')
        <div class="book-card__actions">
            <button class="btn btn--success return-book-btn" data-id="{{ $chiTiet->idPhieuMuonChiTiet }}">
                <img class="btn__icon" src="{{ asset('images/iconstack.io - (Book) - white.png') }}" alt="Trả sách" />
                <span>Trả sách</span>
            </button>
        </div>
        @endif
    </div>
</article>

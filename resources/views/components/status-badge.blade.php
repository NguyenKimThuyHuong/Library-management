{{--
    Status Badge Component - SEMANTIC VERSION
    
    Uses BEM naming convention with semantic CSS classes.
    See public/css/components.css for styles.
    
    Usage:
    <x-status-badge status="da-tra" />
    <x-status-badge status="dang-muon" />
    <x-status-badge status="cho-duyet" />
    <x-status-badge status="tra-tre" :fine="5000" />
    <x-status-badge status="qua-han" :days="3" />
    
    Or with model accessor:
    <x-status-badge :status="$chiTiet->status_key" :fine="$chiTiet->tong_tien_phat" />
--}}

@props([
    'status' => '',
    'fine' => 0,
    'days' => 0,
])

@php
$config = match($status) {
    'da-tra' => [
        'class' => 'status-badge status-badge--returned',
        'text' => 'Đã trả',
    ],
    'dang-muon' => [
        'class' => 'status-badge status-badge--borrowed',
        'text' => 'Đang mượn',
    ],
    'cho-duyet' => [
        'class' => 'status-badge status-badge--pending',
        'text' => 'Chờ duyệt',
    ],
    'tra-tre' => [
        'class' => 'status-badge status-badge--late',
        'text' => 'Trả trễ',
    ],
    'qua-han' => [
        'class' => 'status-badge status-badge--overdue',
        'text' => 'Quá hạn',
    ],
    'con-han' => [
        'class' => 'status-badge status-badge--remaining',
        'text' => "Còn {$days} ngày",
    ],
    default => [
        'class' => '',
        'text' => '',
    ],
};
@endphp

@if($config['text'])
<div class="status-badge-wrapper">
    <span class="{{ $config['class'] }}">{{ $config['text'] }}</span>
    
    @if($status === 'tra-tre' && $fine > 0)
    <span class="fine-amount">
        Phạt: {{ number_format($fine, 0, ',', '.') }}đ
    </span>
    @endif
    
    @if($status === 'qua-han' && $days > 0)
    <span class="days-badge days-badge--overdue">Quá hạn {{ $days }} ngày</span>
    @endif
</div>
@endif

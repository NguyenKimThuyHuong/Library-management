{{-- trangphat.blade.php - Migrated to Master Layout --}}
@extends('user.layouts.master')

@section('title', 'Thanh toán tiền phạt')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/tranglichsumuontra-v2.css') }}">
<link rel="stylesheet" href="{{ asset('css/trangphat.css') }}">
@endpush

@section('content')
<div class="trang-pht">
    {{-- Vùng chứa nội dung động --}}
    <div id="main-content-4"></div>
</div>
@endsection

@push('scripts')
<script>
const csrfToken = document.querySelector('meta[name="csrf-token"]').content;

function loadContent(route) {
    fetch(route)
        .then(response => response.text())
        .then(html => {
            document.getElementById('main-content-4').innerHTML = html;
        });
}

window.onload = () => loadContent("{{ route('user.content-trangphat') }}");

document.addEventListener('click', function(e) {
    const thanhToanBtn = e.target.closest('.rectangle-thanh-toan');
    if (thanhToanBtn) {
        e.preventDefault();

        const activeMethod = document.querySelector('.khung-chung-sach-lch.thanh-toan.active');
        const phuongThuc = activeMethod.querySelector('.text-wrapper-8').textContent.includes('tiền mặt') ?
            'tienmat' : 'chuyenkhoan';

        fetch("{{ route('user.xac-nhan-thanh-toan') }}", {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': csrfToken
            },
            body: JSON.stringify({
                phuongThuc: phuongThuc
            })
        })
        .then(res => res.json())
        .then(data => {
            alert(data.message);
            loadContent("{{ route('user.content-trangphat') }}");
        });
    }
});

document.addEventListener('click', function(e) {
    const method = e.target.closest('.khung-chung-sach-lch.thanh-toan');
    if (method) {
        const allMethods = document.querySelectorAll('.khung-chung-sach-lch.thanh-toan');
        allMethods.forEach(m => {
            m.classList.remove('active');
            const img = m.querySelector('.circle-pick');
            if (img) img.src = "{{ asset('images/circle-gray.png') }}";
        });

        method.classList.add('active');
        const imgActive = method.querySelector('.circle-pick');
        if (imgActive) imgActive.src = "{{ asset('images/circle-active.png') }}";
    }
});
</script>
@endpush

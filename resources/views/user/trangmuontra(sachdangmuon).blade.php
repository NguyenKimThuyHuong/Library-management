{{-- trangmuontra(sachdangmuon).blade.php - Migrated to Master Layout --}}
@extends('user.layouts.master')

@section('title', 'Mượn trả sách')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/tranglichsumuontra.css') }}" />
<link rel="stylesheet" href="{{ asset('css/datchosach.css') }}" />
<link rel="stylesheet" href="{{ asset('css/trangmuontra(sachdangmuon).css') }}" />
@endpush

@section('content')
<div class="trang-lch-s-mn-tr">
    <div class="body">
        <div class="group">
            <div class="group-2">
                <div class="text-wrapper">Quản lý Mượn/ Trả sách</div>
                <p class="p">Theo dõi và quản lý các cuốn sách bạn đang mượn</p>
            </div>
        </div>

        <!-- Đây là nơi sẽ load content tab -->
        <div id="main-content-3"></div>
    </div>
</div>
@endsection

@push('scripts')
<script>
const csrfToken = document.querySelector('meta[name="csrf-token"]').content;

document.addEventListener('DOMContentLoaded', () => {
    const mainContent = document.getElementById("main-content-3");

    // Load tab mặc định
    fetch("{{ url('user/content-mtra-sachdangmuon') }}", { credentials: 'same-origin' })
        .then(res => res.text())
        .then(html => mainContent.innerHTML = html);

    // Event delegation cho tab
    document.addEventListener('click', function(e) {
        const tab = e.target.closest('a[data-url]');
        if (!tab) return;
        e.preventDefault();
        const url = tab.dataset.url;

        fetch(url, { credentials: 'same-origin' })
            .then(res => res.text())
            .then(html => mainContent.innerHTML = html);

        document.querySelectorAll('a[data-url]').forEach(el => el.classList.remove('active'));
        tab.classList.add('active');
    });
});

document.addEventListener('click', function(e) {
    const btn = e.target.closest('.return-book-btn');
    if (!btn) return;

    e.preventDefault();

    const chiTietId = btn.dataset.id;
    if (!chiTietId) return;

    btn.disabled = true;
    const originalHTML = btn.innerHTML;
    btn.innerHTML = 'Đang gửi...';

    const returnBookUrl = "{{ route('user.return-book', ['idChiTiet' => '__ID__']) }}".replace('__ID__', chiTietId);
    fetch(returnBookUrl, {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': csrfToken,
            'Accept': 'application/json',
            'Content-Type': 'application/json'
        }
    })
    .then(res => {
        if (!res.ok) throw new Error('Server lỗi');
        return res.json();
    })
    .then(data => {
        alert(data.message);
        btn.innerHTML = '<img class="icon-thoi-gian" src="{{ asset("images/iconstack.io - (Book) - white.png") }}" alt="Trả sách icon"><div class="text-wrapper-23"><p class="text-wrapper-dang-cho">Yêu cầu đã gửi</p></div>';
        btn.disabled = true;
        btn.classList.add('disabled');
    })
    .catch(err => {
        console.error(err);
        alert('Có lỗi xảy ra, vui lòng thử lại!');
        btn.disabled = false;
        btn.innerHTML = originalHTML;
    });
});

// Script mượn sách mới
const borrowBookBaseUrl = "{{ route('borrow.book', ['id' => '__ID__']) }}";
const reserveBookBaseUrl = "{{ route('reserve.book', ['id' => '__ID__']) }}";

function borrowBook(bookId) {
    fetch(borrowBookBaseUrl.replace('__ID__', bookId), {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': csrfToken,
            'Accept': 'application/json'
        }
    })
    .then(res => res.json())
    .then(data => alert(data.message))
    .catch(err => alert('Đã có lỗi xảy ra!'));
}

function reserveBook(bookId) {
    fetch(reserveBookBaseUrl.replace('__ID__', bookId), {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': csrfToken,
            'Accept': 'application/json'
        }
    })
    .then(res => res.json())
    .then(data => alert(data.message))
    .catch(err => alert('Đã có lỗi xảy ra!'));
}
</script>
@endpush

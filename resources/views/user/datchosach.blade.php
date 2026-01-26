{{-- datchosach.blade.php - Migrated to Master Layout --}}
@extends('user.layouts.master')

@section('title', 'Đặt chỗ sách')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/tranglichsumuontra.css') }}" />
<link rel="stylesheet" href="{{ asset('css/datchosach.css') }}" />
@endpush

@section('content')
<div class="trang-lch-s-mn-tr">
    <div class="body">
        <div class="group">
            <div class="group-2">
                <div class="text-wrapper">Đặt chỗ sách</div>
                <p class="p">Đặt trước những cuốn sách yêu thích khi chúng đang được mượn</p>
            </div>
        </div>

        <div id="main-content-2"></div>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', () => {
    const mainContent = document.getElementById('main-content-2');
    const csrfToken = document.querySelector('meta[name="csrf-token"]').content;
    const cancelDatChoUrl = "{{ route('user.datcho.cancel', ['idDatCho' => '__ID__']) }}";
    const reserveSachUrl = "{{ route('user.datcho.reserve', ['idSach' => '__ID__']) }}";

    function cancelDatCho(e) {
        const btn = e.target.closest('.rectangle-huy-dat-cho');
        if (!btn) return;

        const khung = btn.closest('.khung-chung-sach-lch');
        const datChoId = khung.dataset.idDatcho;

        if (!confirm("Bạn có chắc muốn hủy đặt chỗ này?")) return;

        fetch(cancelDatChoUrl.replace('__ID__', datChoId), {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': csrfToken,
                'Accept': 'application/json',
                'Content-Type': 'application/json'
            }
        })
        .then(res => res.json())
        .then(data => {
            alert(data.message);
            khung.remove();
        })
        .catch(err => {
            console.error(err);
            alert("Có lỗi xảy ra, vui lòng thử lại.");
        });
    }

    function reserveSach(e) {
        const btn = e.target.closest('.rectangle-muon-ngay');
        if (!btn) return;

        const khung = btn.closest('.khung-chung-sach-lch');
        const sachId = khung.dataset.idSach;

        fetch(reserveSachUrl.replace('__ID__', sachId), {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': csrfToken,
                'Accept': 'application/json',
                'Content-Type': 'application/json'
            }
        })
        .then(res => res.json())
        .then(data => {
            alert(data.message);
        })
        .catch(err => {
            console.error(err);
            alert("Có lỗi xảy ra, vui lòng thử lại.");
        });
    }

    // Event delegation
    mainContent.addEventListener('click', (e) => {
        cancelDatCho(e);
        reserveSach(e);
    });

    // Tab switching
    document.addEventListener('click', function(e) {
        const tab = e.target.closest('a[data-url]');
        if (!tab) return;
        e.preventDefault();

        fetch(tab.dataset.url, { credentials: 'same-origin' })
            .then(res => res.text())
            .then(html => mainContent.innerHTML = html);

        document.querySelectorAll('a[data-url]').forEach(el => el.classList.remove('active'));
        tab.classList.add('active');
    });

    // Load default content
    fetch("{{ url('user/content-datchosach') }}", { credentials: 'same-origin' })
        .then(res => res.text())
        .then(html => mainContent.innerHTML = html);
});
</script>
@endpush

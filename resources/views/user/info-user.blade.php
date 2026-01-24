{{-- info-user.blade.php - Migrated to Master Layout --}}
@extends('user.layouts.master')

@section('title', 'Thông tin cá nhân')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/info-user.css') }}">
<link rel="stylesheet" href="{{ asset('css/header-info-user.css') }}">
@endpush

@section('content')
<div class="title-box">
    <h2 class="main-title">Thông tin tài khoản</h2>
    <p class="sub-title">Quản lý thông tin cá nhân</p>
</div>

<div class="profile-card">
    <div class="profile-header">
        <h2>Thông tin cá nhân</h2>
        <button class="edit-btn" onclick="enableEdit()">
            <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="#ffffff" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M12 20h9" />
                <path d="M16.5 3.5a2.121 2.121 0 1 1 3 3L7 19l-4 1 1-4 12.5-12.5z" />
            </svg>
            Chỉnh sửa
        </button>
        <button class="save-btn" onclick="saveInfo()">
            <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="#ffffff" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2z"></path>
                <polyline points="17 21 17 13 7 13 7 21"></polyline>
                <polyline points="7 3 7 8 15 8"></polyline>
            </svg>
            Lưu
        </button>
    </div>

    <form id="userInfoForm">
        @csrf
        <div class="form-group">
            <label>Họ và tên</label>
            <div class="form-input">
                <input type="text" id="hoTen" name="hoTen" value="{{ $user->hoTen }}" disabled>
            </div>
        </div>

        <div class="form-group">
            <label>Số điện thoại</label>
            <div class="form-input">
                <input type="text" id="soDienThoai" name="soDienThoai" value="{{ $user->soDienThoai }}" disabled>
            </div>
        </div>

        <div class="form-group">
            <label>Email</label>
            <div class="form-input">
                <input type="email" id="email" name="email" value="{{ $user->email }}" disabled>
            </div>
        </div>

        <div class="form-group">
            <label>Địa chỉ</label>
            <div class="form-input">
                <input type="text" id="diaChi" name="diaChi" value="{{ $user->diaChi }}" disabled>
            </div>
        </div>
    </form>
</div>
@endsection

@push('scripts')
<script>
window.onload = function() {
    document.querySelector(".save-btn").style.display = "none";
};

function enableEdit() {
    document.querySelectorAll("#userInfoForm input").forEach(input => input.disabled = false);
    document.querySelector(".edit-btn").style.display = "none";
    document.querySelector(".save-btn").style.display = "inline-block";
}

async function saveInfo() {
    const form = document.getElementById("userInfoForm");
    document.querySelectorAll("#userInfoForm input").forEach(i => i.disabled = false);

    const formData = new FormData(form);

    try {
        const res = await fetch("{{ route('user.info.update') }}", {
            method: "POST",
            headers: {
                "X-CSRF-TOKEN": document.querySelector('meta[name="csrf-token"]').content,
                "Accept": "application/json"
            },
            body: formData
        });

        const data = await res.json().catch(() => ({}));

        if (!res.ok) {
            const msg = data.message || "❌ Có lỗi xảy ra. Vui lòng thử lại.";
            alert(msg);
            return;
        }

        alert(data.message || "✅ Cập nhật thông tin thành công!");

        document.querySelectorAll("#userInfoForm input").forEach(i => i.disabled = true);
        document.querySelector(".edit-btn").style.display = "inline-block";
        document.querySelector(".save-btn").style.display = "none";

    } catch (error) {
        console.error("Lỗi khi gửi yêu cầu:", error);
        alert("❌ Không thể kết nối đến máy chủ. Vui lòng thử lại.");
    }
}
</script>
@endpush

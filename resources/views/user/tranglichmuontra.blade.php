@extends('user.layouts.master')

@section('title', 'Lịch sử mượn trả')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/tranglichsumuontra.css') }}">
@endpush

@section('content')
<div class="trang-lch-s-mn-tr">
    <div class="body">
      <div class="group">
        <div class="group-2">
          <div class="text-wrapper">Lịch sử mượn trả</div>
          <p class="p">Xem lại toàn bộ lịch sử mượn trả và đặt chỗ của bạn</p>
        </div>
      </div>

      <div class="khoi-group3-4-14">
        <div class="max-group3-4-14">
          <div class="group-3">
            <div class="rectangle-2"></div>
            <div class="rectangle-3"></div>
            <div class="iconstack-io-book">
              <img src="{{ asset('images/iconstack.io - (Book 2) - white.png') }}" />
            </div>
            <div class="text-wrapper-2">{{ $tongMuon }}</div>
            <div class="text-wrapper-3">Tổng số lần mượn</div>
          </div>

          <div class="group-4">
            <div class="rectangle-4"></div>
            <div class="rectangle-5"></div>
            <div class="iconstack-io-book">
              <img src="{{ asset('images/iconstack.io - (Book 2) - white.png') }}" />
            </div>
            <div class="text-wrapper-2">{{ $daTra }}</div>
            <div class="text-wrapper-4">Đã trả</div>
          </div>

          <div class="group-14">
            <div class="rectangle-18"></div>
            <div class="rectangle-19"></div>
            <div class="text-wrapper-39">{{ number_format($tongPhat, 0, ',', '.') }}đ</div>
            <div class="text-wrapper-40">Tổng phạt</div>
            <div class="dollar-sign">
              <img class="icon" src="{{ asset('images/Dollar sign.png') }}" />
            </div>
          </div>
        </div>
      </div>

      <div id="main-content"></div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    function loadPage(page) {
      fetch(page)
        .then(response => response.text())
        .then(html => {
          document.getElementById("main-content").innerHTML = html;
        })
        .catch(error => console.error('Lỗi khi tải trang:', error));
    }

    window.onload = () => loadPage("{{ url('user/content-all-lsmn') }}");

    document.addEventListener("click", function(e) {
      if (e.target.closest(".group-6")) { // Lịch sử mượn trả
        e.preventDefault();
        loadPage("{{ url('user/content-all-lsmn') }}");
      }
      if (e.target.closest(".group-7")) { // Lịch sử đặt chỗ
        e.preventDefault();
        loadPage("{{ url('user/content-datcho') }}");
      }
    });

    document.addEventListener("click", function(e) {
      if (e.target.closest(".group-8")) { // Tất cả
        e.preventDefault();
        loadPage("{{ url('user/content-all-lsmn') }}");
      }
      if (e.target.closest(".group-9")) { // Đã trả
        e.preventDefault();
        loadPage("{{ url('user/content-datra-lsmn') }}");
      }
      if (e.target.closest(".group-10")) { // Đang mượn
        e.preventDefault();
        loadPage("{{ url('user/content-dangmuon-lsmn') }}");
      }
      if (e.target.closest(".group-11")) { // Trả trễ
        e.preventDefault();
        loadPage("{{ url('user/content-tratre-lsmn') }}");
      }
    });
</script>
@endpush